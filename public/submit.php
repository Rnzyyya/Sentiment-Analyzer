<?php
/**
 * Form Submission Handler
 * Processes sentiment analysis requests
 */

// Include PHP-ML classes or fallback to keyword-based if not available
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
    define('HAVE_PHPML', true);
} else {
    define('HAVE_PHPML', false);
    // Will use keyword fallback in MLProcessor
}

require_once __DIR__ . '/../src/MLProcessor.php';
// Choose database: Database (SQLite) or DatabaseMySQL (MySQL)
require_once __DIR__ . '/../src/Database.php';
// require_once __DIR__ . '/../src/DatabaseMySQL.php'; // Uncomment to use MySQL instead

use App\MLProcessor;
use App\Database;
// use App\DatabaseMySQL; // Uncomment to use MySQL instead

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Get the input text
$text = $_POST['text_input'] ?? '';

if (empty($text)) {
    header('Location: ../index.php?error=empty');
    exit;
}

try {
    // Initialize ML Processor
    $mlProcessor = new MLProcessor();
    
    // Analyze sentiment with confidence
    $result = $mlProcessor->analyzeSentiment($text, true);
    
    // Handle both old string format and new array format
    if (is_array($result)) {
        $sentiment = $result['sentiment'];
        $confidence = $result['confidence'] ?? 0.5;
        $method = $result['method'] ?? 'unknown';
        
        // Save to database
        try {
            $db = new Database();
            $db->saveAnalysis($text, $sentiment, $confidence, $method);
        } catch (Exception $e) {
            error_log('Database save error: ' . $e->getMessage());
        }
        
        // Redirect back with result data
        header('Location: ../index.php?result=' . urlencode($sentiment) . 
               '&confidence=' . urlencode($confidence) . 
               '&method=' . urlencode($method));
    } else {
        // Fallback for old format
        try {
            $db = new Database();
            $db->saveAnalysis($text, $result, 0.5, 'fallback');
        } catch (Exception $e) {
            error_log('Database save error: ' . $e->getMessage());
        }
        
        header('Location: ../index.php?result=' . urlencode($result));
    }
    exit;
    
} catch (Exception $e) {
    // Log error and redirect
    error_log('Sentiment Analysis Error: ' . $e->getMessage());
    header('Location: ../index.php?error=analysis_failed');
    exit;
}
