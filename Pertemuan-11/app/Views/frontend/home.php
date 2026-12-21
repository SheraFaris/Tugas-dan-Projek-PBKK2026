<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>

<section class="hero">
    <div class="hero-copy">
        <span class="hero-kicker">Belanja lebih praktis</span>
        <h1>Belanja online<br>mudah &amp; nyaman.</h1>
        <p>Temukan produk pilihan untuk memenuhi kebutuhan sehari-hari, dalam satu tempat.</p>
        <a class="primary-button" href="<?= site_url('products') ?>">Belanja sekarang <span aria-hidden="true">→</span></a>
    </div>
    <div class="hero-photo" role="img" aria-label="Headphone wireless pilihan ShopEase"></div>
</section>

<section class="section" id="kategori">
    <div class="section-heading"><h2>Kategori pilihan</h2><a href="<?= site_url('products') ?>">Semua kategori →</a></div>
    <div class="category-grid">
        <?php
        $icons = ['elektronik' => '🎧', 'fashion' => '👟', 'aksesori' => '⌚', 'rumah-tangga' => '💡', 'kecantikan' => '🧴'];
        ?>
        <?php foreach ($categories as $cat): ?>
            <a class="category-card" href="<?= site_url('products') . '?' . http_build_query(['category' => $cat['slug']]) ?>">
                <span class="category-icon" aria-hidden="true"><?= $icons[$cat['slug']] ?? '📦' ?></span>
                <strong><?= esc($cat['name']) ?></strong><small><?= (int) $cat['product_count'] ?> produk</small>
            </a>
        <?php endforeach ?>
        <?php if (!$categories): ?><p>Belum ada kategori.</p><?php endif ?>
    </div>
</section>

<section class="section">
    <div class="section-heading"><h2>Produk terbaru</h2><a href="<?= site_url('products') ?>">Lihat semua →</a></div>
    <div class="product-grid">
        <?php foreach ($latestProducts as $product): ?>
            <?= view('partials/product_card', ['product' => $product]) ?>
        <?php endforeach ?>
        <?php if (!$latestProducts): ?><p>Belum ada produk terbaru.</p><?php endif ?>
    </div>
</section>

<section class="section">
    <div class="section-heading"><h2>Produk terlaris</h2><a href="<?= site_url('products') ?>?sort=popular">Lihat semua →</a></div>
    <div class="product-grid">
        <?php foreach ($bestSellers as $product): ?>
            <?= view('partials/product_card', ['product' => $product]) ?>
        <?php endforeach ?>
        <?php if (!$bestSellers): ?><p>Belum ada data penjualan.</p><?php endif ?>
    </div>
</section>
<?= $this->endSection() ?>
