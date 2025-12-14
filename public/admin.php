<?php
/**
 * Admin Dashboard
 * View analytics and manage the sentiment analysis system
 */

// Include PHP-ML classes or fallback to keyword-based if not available
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
    define('HAVE_PHPML', true);
} else {
    define('HAVE_PHPML', false);
    // Will use keyword fallback in MLProcessor
}

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../views/header.php';
// Choose database: Database (SQLite) or DatabaseMySQL (MySQL)
require_once __DIR__ . '/../src/Database.php';
// require_once __DIR__ . '/../src/DatabaseMySQL.php'; // Uncomment to use MySQL instead
require_once __DIR__ . '/../src/MLProcessor.php';

use App\Database;
// use App\DatabaseMySQL; // Uncomment to use MySQL instead
use App\MLProcessor;

// TODO: Add authentication check here
// if (!isset($_SESSION['admin_logged_in'])) {
//     header('Location: login.php');
//     exit;
// }

// Handle model retraining
$retrainMessage = '';
$retrainSuccess = false;
if (isset($_POST['retrain_model'])) {
    try {
        // Check if PHP-ML is available
        $phpmlAvailable = defined('HAVE_PHPML') && HAVE_PHPML && class_exists('Phpml\\Classification\\NaiveBayes');
        
        if (!$phpmlAvailable) {
            $retrainMessage = 'Error: PHP-ML is not available. Please run "composer install" in the project root directory to install dependencies.';
        } else {
            $mlProcessor = new MLProcessor();
            $trainingPath = __DIR__ . '/../dataset/training.csv';
            
            if (!file_exists($trainingPath)) {
                $retrainMessage = 'Error: Training dataset not found at ' . htmlspecialchars($trainingPath) . '. Please ensure the file exists.';
            } else {
                // Clear old models and train new ones
                if ($mlProcessor->trainModels($trainingPath, true)) {
                    $retrainMessage = 'Model retrained successfully!';
                    $retrainSuccess = true;
                    
                    // Evaluate model
                    $testPath = __DIR__ . '/../dataset/test.csv';
                    if (file_exists($testPath)) {
                        try {
                            $evaluation = $mlProcessor->evaluateModel($testPath);
                            if (isset($evaluation['accuracy']) && !isset($evaluation['error'])) {
                                $retrainMessage .= ' Model accuracy: ' . round($evaluation['accuracy'] * 100, 1) . '%';
                                if (isset($evaluation['total_samples'])) {
                                    $retrainMessage .= ' (tested on ' . $evaluation['total_samples'] . ' samples)';
                                }
                            }
                        } catch (Exception $e) {
                            // Evaluation failed, but training succeeded
                            $retrainMessage .= ' (Note: Could not evaluate model: ' . htmlspecialchars($e->getMessage()) . ')';
                        }
                    }
                } else {
                    $modelsPath = __DIR__ . '/../models/';
                    $isWritable = is_dir($modelsPath) ? is_writable($modelsPath) : false;
                    
                    $retrainMessage = 'Failed to retrain model. ';
                    $issues = [];
                    
                    if (!defined('HAVE_PHPML') || !HAVE_PHPML) {
                        $issues[] = 'PHP-ML autoloader not loaded';
                    }
                    if (!class_exists('Phpml\\Classification\\NaiveBayes')) {
                        $issues[] = 'PHP-ML classes not found (run: composer install)';
                    }
                    if (!is_readable($trainingPath)) {
                        $issues[] = 'Training dataset is not readable';
                    }
                    if (!$isWritable) {
                        $issues[] = 'Models directory is not writable: ' . htmlspecialchars($modelsPath);
                    }
                    
                    if (empty($issues)) {
                        $retrainMessage .= 'Unknown error. Check PHP error logs for details.';
                    } else {
                        $retrainMessage .= 'Issues found: ' . implode(', ', $issues);
                    }
                }
            }
        }
    } catch (Exception $e) {
        $retrainMessage = 'Error during retraining: ' . htmlspecialchars($e->getMessage());
        error_log('Model retraining error: ' . $e->getMessage());
    }
}

// Get statistics
$db = new Database();
$stats = $db->getStatistics();
$recentAnalyses = $db->getRecentAnalyses(20);
$confidenceStats = $db->getAverageConfidence();

// Check model files
$modelsPath = __DIR__ . '/../models/';
$modelFiles = [
    'classifier' => file_exists($modelsPath . 'classifier.ser'),
    'vectorizer' => file_exists($modelsPath . 'vectorizer.ser'),
    'tfidf' => file_exists($modelsPath . 'tfidf.ser')
];

// Evaluate model if available
$modelEvaluation = null;
if ($modelFiles['classifier'] && $modelFiles['vectorizer'] && $modelFiles['tfidf']) {
    try {
        $mlProcessor = new MLProcessor();
        $testPath = __DIR__ . '/../dataset/test.csv';
        if (file_exists($testPath)) {
            $modelEvaluation = $mlProcessor->evaluateModel($testPath);
        }
    } catch (Exception $e) {
        // Model evaluation failed
    }
}

?>

<div class="container">
    <h1>Admin Dashboard</h1>
    
    <?php if ($retrainMessage): ?>
        <div class="result-box" style="background: <?php echo $retrainSuccess ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)'; ?>; border-color: <?php echo $retrainSuccess ? 'var(--success-color)' : 'var(--danger-color)'; ?>; border-left: 4px solid <?php echo $retrainSuccess ? 'var(--success-color)' : 'var(--danger-color)'; ?>;">
            <p style="margin: 0; color: <?php echo $retrainSuccess ? 'var(--success-color)' : 'var(--danger-color)'; ?>; font-weight: 600;"><?php echo $retrainMessage; ?></p>
        </div>
    <?php endif; ?>
    
    <div class="dashboard-section">
        <h2>System Statistics</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Analyses</h3>
                <p class="stat-number"><?php echo number_format($stats['total']); ?></p>
            </div>
            <div class="stat-card">
                <h3>Positive Results</h3>
                <p class="stat-number" style="background: var(--gradient-success); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    <?php echo number_format($stats['positive']); ?>
                </p>
                <?php if ($stats['total'] > 0): ?>
                    <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.5rem;">
                        <?php echo round(($stats['positive'] / $stats['total']) * 100, 1); ?>%
                    </p>
                <?php endif; ?>
            </div>
            <div class="stat-card">
                <h3>Negative Results</h3>
                <p class="stat-number" style="background: var(--gradient-danger); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    <?php echo number_format($stats['negative']); ?>
                </p>
                <?php if ($stats['total'] > 0): ?>
                    <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.5rem;">
                        <?php echo round(($stats['negative'] / $stats['total']) * 100, 1); ?>%
                    </p>
                <?php endif; ?>
            </div>
            <div class="stat-card">
                <h3>Neutral Results</h3>
                <p class="stat-number" style="background: var(--gradient-neutral); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    <?php echo number_format($stats['neutral']); ?>
                </p>
                <?php if ($stats['total'] > 0): ?>
                    <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.5rem;">
                        <?php echo round(($stats['neutral'] / $stats['total']) * 100, 1); ?>%
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="dashboard-section">
        <h2>Model Management</h2>
        <div class="model-info">
            <p><strong>Classifier:</strong> <?php echo $modelFiles['classifier'] ? '✓ Available' : '✗ Missing'; ?></p>
            <p><strong>Vectorizer:</strong> <?php echo $modelFiles['vectorizer'] ? '✓ Available' : '✗ Missing'; ?></p>
            <p><strong>TF-IDF:</strong> <?php echo $modelFiles['tfidf'] ? '✓ Available' : '✗ Missing'; ?></p>
            
            <?php if ($modelEvaluation && !isset($modelEvaluation['error'])): ?>
                <div style="margin-top: 1rem; padding: 1rem; background: rgba(16, 185, 129, 0.1); border-radius: 8px; border-left: 4px solid var(--success-color);">
                    <p style="margin: 0.25rem 0;"><strong>Model Accuracy:</strong> <?php echo round($modelEvaluation['accuracy'] * 100, 1); ?>%</p>
                    <p style="margin: 0.25rem 0;"><strong>Total Test Samples:</strong> <?php echo $modelEvaluation['total_samples'] ?? 'N/A'; ?></p>
                    <?php if (isset($modelEvaluation['metrics'])): ?>
                        <div style="margin-top: 0.5rem;">
                            <strong>Per-Class Metrics:</strong>
                            <?php foreach ($modelEvaluation['metrics'] as $class => $metrics): ?>
                                <p style="margin: 0.25rem 0; font-size: 0.875rem;">
                                    <?php echo ucfirst($class); ?>: 
                                    Precision: <?php echo $metrics['precision']; ?>, 
                                    Recall: <?php echo $metrics['recall']; ?>, 
                                    F1: <?php echo $metrics['f1']; ?>
                                </p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <form method="POST" style="margin-top: 1rem;">
            <button type="submit" name="retrain_model" class="btn btn-warning">Retrain Model</button>
        </form>
    </div>
    
    <div class="dashboard-section">
        <h2>Recent Analyses</h2>
        <?php if (empty($recentAnalyses)): ?>
            <p class="text-center">No analyses recorded yet.</p>
        <?php else: ?>
            <table class="analysis-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Text Preview</th>
                        <th>Sentiment</th>
                        <th>Confidence</th>
                        <th>Method</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentAnalyses as $analysis): 
                        $sentimentClass = 'neutral';
                        if (stripos($analysis['sentiment'], 'positive') !== false) $sentimentClass = 'positive';
                        elseif (stripos($analysis['sentiment'], 'negative') !== false) $sentimentClass = 'negative';
                    ?>
                        <tr>
                            <td><?php echo date('Y-m-d H:i', strtotime($analysis['created_at'])); ?></td>
                            <td><?php echo htmlspecialchars(substr($analysis['text'], 0, 50)) . (strlen($analysis['text']) > 50 ? '...' : ''); ?></td>
                            <td>
                                <span class="sentiment-badge <?php echo $sentimentClass; ?>" style="font-size: 0.75rem; padding: 0.25rem 0.5rem;">
                                    <?php echo htmlspecialchars($analysis['sentiment']); ?>
                                </span>
                            </td>
                            <td><?php echo round($analysis['confidence'] * 100, 1); ?>%</td>
                            <td><?php echo htmlspecialchars(ucfirst($analysis['method'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../views/footer.php'; ?>
