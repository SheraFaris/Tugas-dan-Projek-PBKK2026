<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<section class="account-page">
    <?= $this->include('partials/flash') ?>
    <div class="account-heading">
        <div><p class="auth-muted">Akun customer</p><h1>Halo, <?= esc(session()->get('user_name')) ?>!</h1></div>
        <a class="primary-button" href="<?= site_url('products') ?>">Lihat katalog</a>
    </div>
    <section class="account-panel">
        <h2>Informasi akun</h2>
        <dl class="account-details">
            <dt>Nama lengkap</dt><dd><?= esc(session()->get('user_name')) ?></dd>
            <dt>Email</dt><dd><?= esc(session()->get('user_email')) ?></dd>
            <dt>Role</dt><dd><span class="role-label">Customer</span></dd>
        </dl>
    </section>
</section>
<?= $this->endSection() ?>
