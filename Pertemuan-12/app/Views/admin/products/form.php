<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<?php $value = static function ($key, $fallback = '') use ($product) {
    $v = old($key, $product[$key] ?? $fallback, false);
    return is_scalar($v) ? (string) $v : '';
}; ?>
<section class="account-page">
    <?= $this->include('admin/menu') ?>
    <div class="account-heading"><h1><?= esc($title) ?></h1></div>
    <div class="account-panel crud-form-panel">
        <?= $this->include('partials/flash') ?>
        <?php if (!$categories): ?><p>Belum ada kategori. <a href="<?= site_url('admin/categories/new') ?>">Buat kategori terlebih dahulu.</a></p><?php endif ?>
        <form method="post" enctype="multipart/form-data" class="crud-form" action="<?= site_url($product ? 'admin/products/' . $product['id'] . '/update' : 'admin/products') ?>">
            <?= csrf_field() ?>
            <label for="name">Nama produk</label>
            <input id="name" name="name" maxlength="150" required value="<?= esc($value('name'), 'attr') ?>">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required>
                <option value="">Pilih kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= esc($cat['id'], 'attr') ?>" <?= $value('category_id') === (string) $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                <?php endforeach ?>
            </select>
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="5" maxlength="10000" required><?= esc($value('description')) ?></textarea>
            <div class="crud-form-grid">
                <div><label for="price">Harga (Rp)</label>
                <input id="price" name="price" type="number" min="0" max="9999999999.99" step="0.01" required value="<?= esc($value('price'), 'attr') ?>"></div>
                <div><label for="stock">Stok</label>
                <input id="stock" name="stock" type="number" min="0" max="4294967295" step="1" required value="<?= esc($value('stock', '0'), 'attr') ?>"></div>
            </div>
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="active" <?= $value('status', 'active') === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="inactive" <?= $value('status', 'active') === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
            <label for="image">Foto produk (opsional)</label>
            <?php if ($product): ?><div class="crud-preview"><?= view('partials/product_image', ['product' => $product]) ?></div><?php endif ?>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
            <small>JPG, PNG, atau WebP. Maks. 2 MB. Kosongkan untuk mempertahankan foto lama.</small>
            <div class="crud-actions">
                <button type="submit" class="primary-button" <?= !$categories ? 'disabled' : '' ?>>Simpan</button>
                <a href="<?= site_url('admin/products') ?>">Batal</a>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
