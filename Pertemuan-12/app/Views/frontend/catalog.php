<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<section class="section">
    <div class="breadcrumbs"><a href="<?= site_url('/') ?>">Beranda</a> / Katalog</div>
    <h1 class="page-title">Katalog produk</h1>
    <form action="<?= site_url('products') ?>" method="get" class="filter-bar">
        <label>Kata kunci<input type="search" name="q" value="<?= esc($q) ?>" placeholder="Nama produk"></label>
        <label>Kategori<select name="category"><option value="">Semua kategori</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= esc($cat['slug']) ?>" <?= $category === $cat['slug'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
            <?php endforeach ?>
        </select></label>
        <label>Urutkan<select name="sort">
            <?php foreach (['' => 'Terbaru', 'price-low' => 'Harga terendah', 'price-high' => 'Harga tertinggi', 'popular' => 'Terlaris'] as $key => $label): ?>
            <option value="<?= esc($key) ?>" <?= $sort === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
            <?php endforeach ?>
        </select></label>
        <button class="primary-button" type="submit">Terapkan</button>
        <a href="<?= site_url('products') ?>">Reset</a>
    </form>
    <div class="product-grid">
        <?php foreach ($products as $product): ?><?= view('partials/product_card', ['product' => $product]) ?><?php endforeach ?>
    </div>
    <?php if (!$products): ?><div class="empty-state"><h2>Produk tidak ditemukan</h2><p>Coba kata kunci atau kategori lain.</p><a href="<?= site_url('products') ?>">Lihat semua produk</a></div><?php endif ?>
    <div class="pager-wrap"><?= $pager->only(['q', 'category', 'sort'])->links() ?></div>
</section>
<?= $this->endSection() ?>
