<?php $e=static fn($v)=>esc((string)($v??'')); ?>
<div class="split">
    <section class="panel">
        <div class="panel-head"><h2>Profil administrator</h2><span class="pill blue">Admin</span></div>
        <form method="post" action="<?= site_url('profil/save') ?>" class="stack pad">
            <?= csrf_field() ?>
            <label>Username<input name="username" value="<?= $e($me['username']) ?>" required minlength="3" maxlength="80" autocomplete="username"></label>
            <label>Email<input name="email" type="email" value="<?= $e($me['email']) ?>" maxlength="150"></label>
            <label>Konfirmasi kata sandi saat ini<input name="current_password" type="password" autocomplete="current-password" required></label>
            <button class="primary" type="submit">Simpan profil</button>
        </form>
    </section>
    <section class="panel side-form">
        <div class="panel-head"><h2>Ubah kata sandi</h2></div>
        <form class="stack pad" method="post" action="<?= site_url('profil/password') ?>">
            <?= csrf_field() ?>
            <label>Kata sandi lama<input name="old" type="password" autocomplete="current-password" required></label>
            <label>Kata sandi baru<input name="new" type="password" minlength="10" maxlength="72" required autocomplete="new-password"></label>
            <label>Konfirmasi<input name="confirm" type="password" minlength="10" maxlength="72" required autocomplete="new-password"></label>
            <button class="primary" type="submit">Ubah kata sandi</button>
        </form>
    </section>
</div>
