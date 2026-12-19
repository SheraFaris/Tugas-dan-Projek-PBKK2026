<?php $e=static fn($v)=>esc((string)($v??'—')); $url=static fn($p)=>site_url($p); ?>
<section class="panel">
    <form class="query-form pad" method="get" action="<?= $url('nilai') ?>">
        <label>Periode<select name="periode"><option value="">Semua periode</option>
        <?php foreach($periods as $p): ?><option value="<?= $e($p['id_thn_akad']) ?>" <?= (string)$p['id_thn_akad']===$period?'selected':'' ?>><?= $e($p['tahun_akademik'].' · '.$p['semester']) ?></option><?php endforeach ?></select></label>
        <label>Mata kuliah<select name="mk"><option value="">Semua mata kuliah</option><?php foreach($courses as $code=>$name): ?><option value="<?= $e($code) ?>" <?= (string)$code===$course?'selected':'' ?>><?= $e($code.' — '.$name) ?></option><?php endforeach ?></select></label>
        <label>Mahasiswa<select name="nim"><option value="">Semua mahasiswa</option><?php foreach($students as $id=>$name): ?><option value="<?= $e($id) ?>" <?= (string)$id===$nim?'selected':'' ?>><?= $e($id.' — '.$name) ?></option><?php endforeach ?></select></label>
        <button type="submit" class="primary">Terapkan</button><a class="btn" href="<?= $url('nilai') ?>">Reset</a>
    </form>
</section>
<div class="stats">
    <?php foreach(['KRS disetujui'=>count($rows),'Sudah dinilai'=>count(array_filter($rows,fn($k)=>$k['grade']!==null)),'Belum dinilai'=>count(array_filter($rows,fn($k)=>$k['grade']===null))] as $label=>$value): ?><div class="stat"><span><?= $e($label) ?></span><strong><?= $e($value) ?></strong></div><?php endforeach ?>
</div>
<section class="panel">
    <div class="panel-head"><h2>Daftar nilai</h2><span class="muted">Periode nonaktif terkunci</span></div>
    <div class="table-wrap"><table>
    <thead><tr><th>Mahasiswa</th><th>Mata kuliah</th><th>SKS</th><th>Periode</th><th>Nilai (0–100)</th><th>Huruf</th><th>Bobot</th></tr></thead>
    <tbody>
    <?php foreach($rows as $k): ?>
    <tr>
        <td><strong><?= $e($k['nama_lengkap']) ?></strong><small><?= $e($k['nim']) ?></small></td>
        <td><?= $e($k['nama_matakuliah']) ?><small><?= $e($k['kode_matakuliah']) ?></small></td>
        <td><?= $e($k['sks']) ?></td><td><?= $e($k['tahun_akademik'].' '.$k['periode']) ?></td>
        <td><?php if($k['periode_status']==='Aktif'): ?>
            <form class="inline" method="post" action="<?= $url('nilai/save') ?>">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $e($k['id_krs']) ?>">
                <input type="hidden" name="periode" value="<?= $e($period) ?>"><input type="hidden" name="mk" value="<?= $e($course) ?>"><input type="hidden" name="nim" value="<?= $e($nim) ?>">
                <input class="grade" aria-label="Nilai <?= $e($k['nama_lengkap'].' '.$k['kode_matakuliah']) ?>" name="nilai" type="number" min="0" max="100" step="0.01" required value="<?= $e($k['nilai']??'') ?>">
                <button class="primary" type="submit">Simpan</button>
            </form>
        <?php else: ?><?= $e($k['nilai']??'Belum dinilai') ?><small>Periode ditutup</small><?php endif ?></td>
        <td><span class="pill <?= $k['grade']===null?'amber':($k['grade']['lulus']?'green':'red') ?>"><?= $e($k['grade']['huruf']??'—') ?></span></td>
        <td><?= $k['grade']===null?'—':number_format($k['grade']['bobot'],1,',','.') ?></td>
    </tr>
    <?php endforeach ?>
    <?php if(!$rows): ?><tr><td colspan="7" class="empty">Tidak ada KRS disetujui yang sesuai filter.</td></tr><?php endif ?>
    </tbody></table></div>
    <p class="pad mini muted">Skala ITS: A (86–100), AB (76–85), B (66–75), BC (61–65), C (56–60), D (41–55), E (0–40). Nilai desimal dibulatkan ke angka bulat untuk konversi huruf.</p>
</section>
