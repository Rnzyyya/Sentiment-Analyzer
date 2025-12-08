    </main>
    <footer>
        <div class="container">
            <div class="footer-content">
                <p>&copy; <?php echo date('Y'); ?> Sentiment Analyzer. All rights reserved.</p>
                <p>Powered by Machine Learning</p>
            </div>
        </div>
    </footer>
    <?php
    // Use the same ASSETS_BASE constant from header
    if (defined('ASSETS_BASE')) {
        $jsPath = ASSETS_BASE . (ASSETS_BASE === '' ? '' : '/') . 'assets/js/script.js';
        $jsPath = str_replace('//', '/', $jsPath);
    } else {
        $jsPath = 'assets/js/script.js';
    }
    ?>
    <script src="<?php echo $jsPath; ?>"></script>
</body>
</html>
