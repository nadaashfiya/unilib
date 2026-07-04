<?php
// UniLib Layout Footer
?>
    <!-- Toast Container (Always present in DOM, populated by main.js) -->
    <div id="toast-container" class="toast-container"></div>

    <!-- Core Javascript Packages -->
    <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
    
    <?php if (isset($extraJs)): ?>
        <?php foreach ($extraJs as $jsFile): ?>
            <?php if (strpos($jsFile, 'http') === 0 || strpos($jsFile, '//') === 0): ?>
                <script src="<?= $jsFile ?>"></script>
            <?php else: ?>
                <script src="<?= BASE_URL ?>/assets/js/<?= $jsFile ?>"></script>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Display Flash Messages (Toasts) if any exist in session -->
    <?php display_flash(); ?>

</body>
</html>
