<?php if (defined('IS_ADMIN_PANEL')): ?>
    </div>
<?php endif; ?>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>

<script src="<?= BASE_URL ?>assets/js/config.js"></script>

<?php if (isset($extra_js)): ?>
    <?= $extra_js ?>
<?php endif; ?>
</body>
</html>
