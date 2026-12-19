<?php $e=static fn($v)=>esc((string)($v??'')); $url=static fn($p)=>site_url($p); ?>
<div class="split">
<section class="panel">
    <div class="panel-head"><h2>Pengumuman portal</h2><span class="muted"><?= count($rows) ?> pengumuman</span></div>
    <?php foreach($rows as $a): ?>
    <article class="announcement">
        <div class="announcement-meta"><span class="pill blue"><?= $e($a['kategori']) ?></span><span class="muted mini"><?= $e($a['tanggal']) ?></span>
            <span class="pill <?= $a['status']==='Terbit'?'green':'amber' ?>"><?= $e($a['status']) ?></span>
        </div>
        <h3><?= $e($a['judul']) ?></h3><p class="announcement-body"><?= $e($a['isi']) ?></p>
        <div class="actions">
            <a class="btn" href="<?= $url('informasi-kampus/edit/'.$a['id_pengumuman']) ?>">Edit</a>
            <form method="post" action="<?= $url('informasi-kampus/delete') ?>" data-confirm="Hapus pengumuman ini?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $e($a['id_pengumuman']) ?>"><button type="submit" class="danger">Hapus</button></form>
        </div>
    </article>
    <?php endforeach ?>
    <?php if(!$rows): ?><p class="empty">Belum ada pengumuman.</p><?php endif ?>
</section>

<section class="panel side-form"><div class="panel-head"><h2><?= $edit?'Edit pengumuman':'Buat pengumuman' ?></h2><?php if($edit): ?><a href="<?= $url('informasi-kampus') ?>">Batal</a><?php endif ?></div>
    <form class="stack pad" method="post" action="<?= $url('informasi-kampus/save') ?>">
        <?= csrf_field() ?><input type="hidden" name="_id" value="<?= $e($edit['id_pengumuman']??'') ?>">
        <label>Judul<input name="judul" maxlength="180" required value="<?= $e($edit['judul']??'') ?>"></label>
        <label>Kategori<select name="kategori"><?php foreach(['Akademik','Kemahasiswaan','Umum'] as $cat): ?><option value="<?= $e($cat) ?>" <?= ($edit['kategori']??'')===$cat?'selected':'' ?>><?= $e($cat) ?></option><?php endforeach ?></select></label>
        <label>Isi pengumuman<textarea name="isi" rows="6" maxlength="10000" required><?= $e($edit['isi']??'') ?></textarea></label>
        <label>Status<select name="status"><?php foreach(['Draf','Terbit'] as $status): ?><option value="<?= $e($status) ?>" <?= ($edit['status']??'Draf')===$status?'selected':'' ?>><?= $e($status) ?></option><?php endforeach ?></select></label>
        <p class="muted mini">Gunakan status Draf atau Terbit untuk menandai kesiapan informasi. Semua pengumuman dikelola dan dilihat di halaman admin.</p>
        <button class="primary" type="submit">Simpan pengumuman</button>
    </form>
</section>

</div>
<section class="panel">
    <div class="panel-head"><h2>Informasi resmi ITS</h2></div>
    <div class="campus-grid pad">
        <a class="resource-card" href="https://www.its.ac.id/" target="_blank" rel="noopener noreferrer"><strong>Situs utama ITS ↗</strong><span>Berita dan informasi institusi</span></a>
        <a class="resource-card" href="https://my.its.ac.id/" target="_blank" rel="noopener noreferrer"><strong>myITS ↗</strong><span>Portal layanan digital resmi</span></a>
        <a class="resource-card" href="https://www.its.ac.id/admission/" target="_blank" rel="noopener noreferrer"><strong>Admisi ITS ↗</strong><span>Informasi penerimaan mahasiswa</span></a>
    </div>
</section>
