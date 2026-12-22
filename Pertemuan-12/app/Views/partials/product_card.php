<article class="product-card">
    <a class="photo-link" href="<?= site_url('products/' . rawurlencode($product['slug'])) ?>" aria-label="<?= esc($product['name']) ?>">
        <?= view('partials/product_image', ['product' => $product]) ?>
    </a>
    <div class="product-body">
        <div class="product-category"><?= esc($product['category_name']) ?></div>
        <h3><a href="<?= site_url('products/' . rawurlencode($product['slug'])) ?>"><?= esc($product['name']) ?></a></h3>
        <p class="price">Rp<?= number_format((float) $product['price'], 0, ',', '.') ?></p>
        <div class="product-meta"><span class="<?= $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>"><?= $product['stock'] > 0 ? 'Stok tersedia' : 'Stok habis' ?></span><span><?= (int) $product['sold_count'] ?> terjual</span></div>
        <a class="detail-link" href="<?= site_url('products/' . rawurlencode($product['slug'])) ?>">Lihat detail <span aria-hidden="true">→</span></a>
    </div>
</article>
