<?php
/**
 * User Interface - Sentiment Analyzer
 * Main page for users to submit text for sentiment analysis
 */

$pageTitle = 'Home';
require_once __DIR__ . '/views/header.php';
?>

<div class="container">
    <h1>Sentiment Analyzer</h1>
    <p style="text-align: center; margin-bottom: 2rem;">Enter your text below to analyze its sentiment using advanced machine learning</p>
    
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <form action="public/submit.php" method="POST" id="sentimentForm">
            <div class="form-group">
                <label for="text_input">Text to Analyze</label>
                <textarea 
                    name="text_input" 
                    id="text_input" 
                    rows="8" 
                    class="form-control" 
                    placeholder="Enter your text here... (e.g., 'I love this product! It's amazing!')"
                    required
                ></textarea>
                <div id="char-count" style="text-align: right; margin-top: 0.5rem; font-size: 0.875rem; color: var(--text-secondary);"></div>
            </div>
            
            <button type="submit" class="btn btn-primary" id="submitBtn">
                <span id="btnText">Analyze Sentiment</span>
                <span id="btnLoader" class="loading" style="display: none;"></span>
            </button>
        </form>
    </div>
    
    <?php if (isset($_GET['result'])): 
        $result = htmlspecialchars($_GET['result']);
        $confidence = isset($_GET['confidence']) ? floatval($_GET['confidence']) : 0.5;
        $method = isset($_GET['method']) ? htmlspecialchars($_GET['method']) : 'unknown';
        $resultLower = strtolower($result);
        $sentimentClass = 'neutral';
        $sentimentIcon = '😐';
        
        if (strpos($resultLower, 'positive') !== false) {
            $sentimentClass = 'positive';
            $sentimentIcon = '😊';
        } elseif (strpos($resultLower, 'negative') !== false) {
            $sentimentClass = 'negative';
            $sentimentIcon = '😞';
        }
        
        $confidencePercent = round($confidence * 100);
    ?>
        <div class="result-box" style="max-width: 800px; margin: 2rem auto 0;">
            <div class="result-header">
                <span class="sentiment-badge <?php echo $sentimentClass; ?>">
                    <span class="sentiment-icon"><?php echo $sentimentIcon; ?></span>
                    <?php echo $result; ?>
                </span>
            </div>
            
            <div class="confidence-meter">
                <div class="confidence-label">
                    <span>Confidence Level</span>
                    <span><strong><?php echo $confidencePercent; ?>%</strong></span>
                </div>
                <div class="confidence-bar">
                    <div class="confidence-fill <?php echo $sentimentClass; ?>" style="width: <?php echo $confidencePercent; ?>%;"></div>
                </div>
            </div>
            
            <div class="method-badge">
                Method: <?php echo ucfirst($method); ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/views/footer.php'; ?>
