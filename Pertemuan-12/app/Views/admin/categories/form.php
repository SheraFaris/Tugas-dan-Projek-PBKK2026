<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<?php $name = old('name', $category['name'] ?? '', false); ?>
<section class="account-page">
    <?= $this->include('admin/menu') ?>
    <div class="account-heading"><h1><?= esc($title) ?></h1></div>
    <div class="account-panel crud-form-panel">
        <?= $this->include('partials/flash') ?>
        <form method="post" class="crud-form" action="<?= site_url($category ? 'admin/categories/' . $category['id'] . '/update' : 'admin/categories') ?>">
            <?= csrf_field() ?>
            <label for="name">Nama kategori</label>
            <input id="name" name="name" maxlength="100" value="<?= esc(is_string($name) ? $name : '', 'attr') ?>" required>
            <?php if ($category): ?><small>Slug: <?= esc($category['slug']) ?> (tetap agar tautan lama berfungsi).</small><?php endif ?>
            <div class="crud-actions">
                <button type="submit" class="primary-button">Simpan</button>
                <a href="<?= site_url('admin/categories') ?>">Batal</a>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
