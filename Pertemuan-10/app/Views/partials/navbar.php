<header class="site-header">
    <div class="shop-container nav-inner">
        <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark" aria-hidden="true">&#128717;</span><span>Shop<span class="brand-accent">Ease</span></span></a>
        <nav aria-label="Navigasi utama">
            <a href="<?= site_url('/') ?>">Beranda</a>
            <a href="<?= site_url('products') ?>">Katalog</a>
            <a href="<?= site_url('/') ?>#kategori">Kategori</a>
        </nav>
        <form class="search-box" role="search" action="<?= site_url('products') ?>" method="get">
            <input type="search" name="q" aria-label="Cari produk" placeholder="Cari produk..." value="<?= esc($q ?? '') ?>">
            <button type="submit" aria-label="Cari">Cari</button>
        </form>
    </div>
</header>
