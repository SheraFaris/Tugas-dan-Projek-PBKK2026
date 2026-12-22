<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<section class="section">
    <div class="breadcrumbs"><a href="<?= site_url('/') ?>">Beranda</a> / <a href="<?= site_url('products') ?>">Katalog</a> / <?= esc($product['name']) ?></div>
    <div class="detail-layout">
        <?= view('partials/product_image', ['product' => $product]) ?>
        <div class="detail-info">
            <p class="product-category"><?= esc($product['category_name']) ?></p>
            <h1 class="page-title"><?= esc($product['name']) ?></h1>
            <p class="price">Rp<?= number_format((float) $product['price'], 0, ',', '.') ?></p>
            <p><?= (int) $product['stock'] ?> stok tersedia · <?= (int) $product['sold_count'] ?> terjual</p>
            <hr><h2>Deskripsi produk</h2><p><?= nl2br(esc($product['description'])) ?></p>
            <a class="primary-button" href="<?= site_url('products') ?>">Kembali ke katalog</a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
