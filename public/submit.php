<?php
/**
 * Form Submission Handler
 * Processes sentiment analysis requests
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\MLProcessor;

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Get the input text
$text = $_POST['text_input'] ?? '';

if (empty($text)) {
    header('Location: index.php?error=empty');
    exit;
}

try {
    // Initialize ML Processor
    $mlProcessor = new MLProcessor();
    
    // Analyze sentiment
    $result = $mlProcessor->analyzeSentiment($text);
    
    // Redirect back with result
    header('Location: index.php?result=' . urlencode($result));
    exit;
    
} catch (Exception $e) {
    // Log error and redirect
    error_log('Sentiment Analysis Error: ' . $e->getMessage());
    header('Location: index.php?error=analysis_failed');
    exit;
}
