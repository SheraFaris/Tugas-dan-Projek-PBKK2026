<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<?php $values = session()->getFlashdata('values') ?? []; ?>
<section class="auth-shell">
    <div class="auth-aside">
        <div class="auth-photo" aria-hidden="true"></div>
        <h2>Mulai belanja di ShopEase.</h2>
        <p>Buat akun customer untuk mengakses halaman akunmu.</p>
    </div>
    <div class="auth-card">
        <h1>Buat akun</h1>
        <p class="auth-muted">Lengkapi data untuk mendaftar.</p>
        <?= $this->include('partials/flash') ?>
        <form method="post" action="<?= site_url('register') ?>" class="auth-form">
            <?= csrf_field() ?>
            <label for="name">Nama lengkap</label>
            <input type="text" id="name" name="name" minlength="2" maxlength="100" autocomplete="name" placeholder="Nama lengkap" value="<?= esc($values['name'] ?? '', 'attr') ?>" required>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="191" autocomplete="email" placeholder="nama@email.com" value="<?= esc($values['email'] ?? '', 'attr') ?>" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="8" maxlength="72" aria-describedby="password-help" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
            <small id="password-help">Minimal 8 karakter dan maksimal 72 byte.</small>
            <label for="password_confirm">Konfirmasi password</label>
            <input type="password" id="password_confirm" name="password_confirm" minlength="8" maxlength="72" autocomplete="new-password" placeholder="Ulangi password" required>
            <button type="submit" class="primary-button auth-submit">Daftar</button>
        </form>
        <p class="auth-switch">Sudah memiliki akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
    </div>
</section>
<?= $this->endSection() ?>
