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
        <div class="nav-auth">
            <?php if (session()->get('logged_in') === true): ?>
                <?php if (session()->get('role') === 'admin'): ?>
                    <a class="nav-account" href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
                <?php else: ?>
                    <a class="nav-account" href="<?= site_url('account') ?>">Akun saya</a>
                <?php endif; ?>
                <form action="<?= site_url('logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="nav-outline" type="submit">Keluar</button>
                </form>
            <?php else: ?>
                <a class="nav-account" href="<?= site_url('login') ?>">Masuk</a>
                <a class="nav-outline nav-register" href="<?= site_url('register') ?>">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</header>
