<?php
    // Mengambil nama pengguna dari session
    $userName = session()->get('user_name') ?? 'Pengguna';
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <!-- Nama Website -->
    <a
        class="navbar-brand"
        href="<?= site_url('admin/products') ?>">
        Toko Buah - Admin
    </a>

    <!-- Informasi User dan Logout -->
    <div class="ml-auto d-flex align-items-center">

        <span class="navbar-text text-white mr-3">
            Halo, <?= esc($userName) ?>
        </span>

        <!-- Form Logout -->
        <form
            action="<?= site_url('logout') ?>"
            method="post"
            class="mb-0">

            <?= csrf_field() ?>

            <button
                type="submit"
                class="btn btn-danger btn-sm">
                Logout
            </button>

        </form>

    </div>

</nav>
