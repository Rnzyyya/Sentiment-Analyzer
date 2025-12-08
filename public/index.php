<?php
/**
 * User Interface - Sentiment Analyzer
 * Main page for users to submit text for sentiment analysis
 */

require_once __DIR__ . '/../views/header.php';
?>

<div class="container">
    <h1>Sentiment Analyzer</h1>
    <p>Enter your text below to analyze its sentiment</p>
    
    <form action="submit.php" method="POST" id="sentimentForm">
        <div class="form-group">
            <label for="text_input">Text to Analyze:</label>
            <textarea 
                name="text_input" 
                id="text_input" 
                rows="6" 
                class="form-control" 
                placeholder="Enter your text here..."
                required
            ></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Analyze Sentiment</button>
    </form>
    
    <?php if (isset($_GET['result'])): ?>
        <div class="result-box">
            <h3>Analysis Result:</h3>
            <p class="sentiment-result"><?php echo htmlspecialchars($_GET['result']); ?></p>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../views/footer.php'; ?>
