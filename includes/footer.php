<?php $area = $area ?? 'public'; ?>
<?php if ($area !== 'public' && $area !== 'auth'): ?>
    </main>
</div>
<?php endif; ?>
<?php if ($area === 'public'): ?>
<footer class="foot">
    <div class="container py-4 d-flex flex-wrap justify-content-between gap-2 small">
        <span>&copy; <?= date('Y') ?> SMK Nusantara. PPDB tahun ajaran <?= e(TAHUN_AJARAN) ?>.</span>
        <span><?= e(KONTAK_ALAMAT) ?></span>
    </div>
</footer>
<?php endif; ?>
<script src="<?= url('assets/js/app.js') ?>"></script>
</body>
</html>
