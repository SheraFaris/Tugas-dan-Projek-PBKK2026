<?php $e=static fn($v)=>esc((string)($v??'—')); ?>
<div class="split">
    <section class="panel">
        <div class="panel-head"><h2>Profil dosen</h2><a class="btn" href="<?= site_url('master/dosen') ?>">Kembali</a></div>
        <dl class="profile pad">
            <dt>NIDN</dt><dd><?= $e($lecturer['nidn']) ?></dd>
            <dt>Nama</dt><dd><?= $e($lecturer['nama_dosen']) ?></dd>
            <dt>Program studi</dt><dd><?= $e($lecturer['nama_prodi']) ?></dd>
            <dt>Email</dt><dd><?= $e($lecturer['email']) ?></dd>
        </dl>
        <div class="actions pad"><a href="<?= site_url('master/dosen/edit/'.$lecturer['id_dosen']) ?>" class="btn">Edit data</a></div>
    </section>
    <section class="panel"><div class="panel-head"><h2>Penugasan</h2></div><div class="pad"><p class="muted">Total periode/mata kuliah</p><h1><?= count($offers) ?></h1><p style="margin-top:12px"><a class="text-link" href="<?= site_url('penugasan') ?>">Kelola penugasan →</a></p></div></section>
</div>
<section class="panel"><div class="panel-head"><h2>Riwayat mengajar</h2></div>
    <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Mata kuliah</th><th>SKS</th><th>Periode</th><th>Status</th></tr></thead><tbody>
        <?php foreach($offers as $o): ?><tr><td><?= $e($o['kode_matakuliah']) ?></td><td><?= $e($o['nama_matakuliah']) ?></td><td><?= $e($o['sks']) ?></td><td><?= $e($o['tahun_akademik'].' '.$o['semester']) ?></td><td><span class="pill <?= $o['status']==='Aktif'?'green':'red' ?>"><?= $e($o['status']) ?></span></td></tr><?php endforeach ?>
        <?php if(!$offers): ?><tr><td colspan="5" class="empty">Belum ada penugasan.</td></tr><?php endif ?>
    </tbody></table></div>
</section>
