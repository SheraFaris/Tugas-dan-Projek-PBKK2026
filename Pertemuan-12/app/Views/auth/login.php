<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<?php $values = session()->getFlashdata('values') ?? []; ?>
<section class="auth-shell">
    <div class="auth-aside">
        <div class="auth-photo" aria-hidden="true"></div>
        <h2>Selamat datang kembali.</h2>
        <p>Masuk untuk mengakses akun ShopEase kamu.</p>
    </div>
    <div class="auth-card">
        <h1>Masuk</h1>
        <p class="auth-muted">Gunakan email dan password yang terdaftar.</p>
        <?= $this->include('partials/flash') ?>
        <form method="post" action="<?= site_url('login') ?>" class="auth-form">
            <?= csrf_field() ?>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="191" autocomplete="email" placeholder="nama@email.com" value="<?= esc($values['email'] ?? '', 'attr') ?>" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" placeholder="Masukkan password" required>
            <button type="submit" class="primary-button auth-submit">Masuk</button>
        </form>
        <p class="auth-switch">Belum memiliki akun? <a href="<?= site_url('register') ?>">Daftar sekarang</a></p>
    </div>
</section>
<?= $this->endSection() ?>
