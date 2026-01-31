<?php if (defined('IS_ADMIN_PANEL')): ?>
    </div> <!-- Close Main Content Wrapper (opened in sidebar.php) -->
<?php endif; ?>

<!-- Main JS -->
<script src="<?= BASE_URL ?>assets/js/main.js"></script>

<!-- Global Config -->
<script src="<?= BASE_URL ?>assets/js/config.js"></script>

<?php if (isset($extra_js)): ?>
    <?= $extra_js ?>
<?php endif; ?>
</body>
</html>
