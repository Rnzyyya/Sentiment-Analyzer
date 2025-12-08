<?php
/**
 * Admin Dashboard
 * View analytics and manage the sentiment analysis system
 */

require_once __DIR__ . '/../views/header.php';

// TODO: Add authentication check here
// if (!isset($_SESSION['admin_logged_in'])) {
//     header('Location: login.php');
//     exit;
// }

?>

<div class="container">
    <h1>Admin Dashboard</h1>
    
    <div class="dashboard-section">
        <h2>System Statistics</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Analyses</h3>
                <p class="stat-number">0</p>
            </div>
            <div class="stat-card">
                <h3>Positive Results</h3>
                <p class="stat-number">0</p>
            </div>
            <div class="stat-card">
                <h3>Negative Results</h3>
                <p class="stat-number">0</p>
            </div>
            <div class="stat-card">
                <h3>Neutral Results</h3>
                <p class="stat-number">0</p>
            </div>
        </div>
    </div>
    
    <div class="dashboard-section">
        <h2>Model Management</h2>
        <div class="model-info">
            <p><strong>Classifier:</strong> classifier.ser</p>
            <p><strong>Vectorizer:</strong> vectorizer.ser</p>
            <p><strong>TF-IDF:</strong> tfidf.ser</p>
        </div>
        <button class="btn btn-warning">Retrain Model</button>
    </div>
    
    <div class="dashboard-section">
        <h2>Recent Analyses</h2>
        <table class="analysis-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Text Preview</th>
                    <th>Result</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="3" class="text-center">No data available</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../views/footer.php'; ?>
