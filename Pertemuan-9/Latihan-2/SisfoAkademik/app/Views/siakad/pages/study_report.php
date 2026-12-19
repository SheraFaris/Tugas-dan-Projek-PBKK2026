<?php
$e=static fn($v)=>esc((string)($v??'—'));
$url=static fn($p)=>site_url($p);
$f=static fn($n)=>$n===null?'—':number_format($n,2,',','.');
?>
<section class="panel no-print">
    <form method="get" action="<?= $url($page) ?>" class="query-form pad">
        
            <label>Mahasiswa<select name="nim" required><option value="">Pilih mahasiswa</option>
            <?php foreach($students as $s): ?><option value="<?= $e($s['nim']) ?>" <?= $s['nim']===$nim?'selected':'' ?>><?= $e($s['nim'].' — '.$s['nama_lengkap']) ?></option><?php endforeach ?>
            </select></label>
        
        <?php if(!$cumulative): ?>
            <label>Tahun akademik<select name="periode" required><option value="">Pilih periode</option>
            <?php foreach($periods as $p): ?><option value="<?= $e($p['id_thn_akad']) ?>" <?= (string)$p['id_thn_akad']===$periodId?'selected':'' ?>><?= $e($p['tahun_akademik'].' · '.$p['semester']) ?></option><?php endforeach ?>
            </select></label>
        <?php endif ?>
        <button class="primary" type="submit">Tampilkan</button>
        <?php if($profile&&($cumulative||$period)): ?><button type="button" class="btn" data-print>Cetak / PDF</button><?php endif ?>
    </form>
</section>
<?php if(!$profile||(!$cumulative&&!$period)): ?>
<section class="panel"><p class="empty"><?= !$profile?'Pilih mahasiswa untuk melihat hasil studi.':'Belum ada tahun akademik.' ?></p></section>
<?php else: ?>
<section class="panel report-sheet">
    <div class="report-heading">
        <div><p class="muted mini">INSTITUT TEKNOLOGI SEPULUH NOPEMBER · SIMULASI AKADEMIK</p>
            <h2><?= $cumulative?'TRANSKRIP NILAI SEMENTARA':'KARTU HASIL STUDI (KHS)' ?></h2>
            <p class="muted"><?= $cumulative?'Seluruh periode studi':$e($period['tahun_akademik'].' · Semester '.$period['semester']) ?></p>
        </div>
        <span class="pill amber">Tidak resmi</span>
    </div>
    <dl class="report-profile">
        <dt>NIM</dt><dd><?= $e($profile['nim']) ?></dd>
        <dt>Nama mahasiswa</dt><dd><?= $e($profile['nama_lengkap']) ?></dd>
        <dt>Program studi</dt><dd><?= $e($profile['nama_prodi']) ?></dd>
    </dl>
    <div class="report-stats">
        <div><span><?= $cumulative?'SKS nilai terakhir':'SKS KRS disetujui' ?></span><strong><?= $e($summary['sks_total']) ?></strong></div>
        <div><span>SKS dinilai</span><strong><?= $e($summary['sks_dinilai']) ?></strong></div>
        <div><span>SKS lulus</span><strong><?= $e($summary['sks_lulus']) ?></strong></div>
        <div class="report-ip"><span><?= $cumulative?'IPK sementara':'IPS sementara' ?></span><strong><?= $f($summary['ip']) ?></strong></div>
    </div>
    <div class="table-wrap"><table>
        <thead><tr><th>No.</th><th>Kode</th><th>Mata kuliah</th><?php if($cumulative): ?><th>Periode terakhir</th><?php endif ?><th>SKS</th><th>Angka</th><th>Huruf</th><th>Bobot</th><th>Mutu</th><th>Status</th></tr></thead>
        <tbody><?php foreach($rows as $i=>$k): ?>
        <tr>
            <td><?= $i+1 ?></td><td><?= $e($k['kode_matakuliah']) ?></td><td><?= $e($k['nama_matakuliah']) ?></td>
            <?php if($cumulative): ?><td><?= $e($k['tahun_akademik'].' '.$k['periode']) ?></td><?php endif ?>
            <td><?= $e($k['sks']) ?></td><td><?= $f($k['nilai']) ?></td>
            <td><?= $e($k['grade']['huruf']??'—') ?></td><td><?= $f($k['grade']['bobot']??null) ?></td><td><?= $f($k['mutu']) ?></td>
            <td><span class="pill <?= $k['grade']===null?'amber':($k['grade']['lulus']?'green':'red') ?>"><?= $k['grade']===null?'Belum dinilai':($k['grade']['lulus']?'Lulus':'Belum lulus') ?></span></td>
        </tr>
        <?php endforeach ?>
        <?php if(!$rows): ?><tr><td colspan="<?= $cumulative?10:9 ?>" class="empty">Belum ada <?= $cumulative?'nilai yang diinput':'KRS disetujui pada periode ini' ?>.</td></tr><?php endif ?>
        </tbody>
    </table></div>
    <div class="pad report-notes">
        <p><strong>Jumlah mutu mata kuliah lulus:</strong> <?= $f($summary['mutu']) ?></p>
        <?php if(!$cumulative&&$summary['pending']): ?><p class="muted"><?= $e($summary['pending']) ?> mata kuliah belum dinilai; tidak masuk perhitungan IPS.</p><?php endif ?>
        <p class="muted">IPS/IPK = jumlah (SKS × bobot) mata kuliah lulus ÷ SKS lulus. Asumsi prototipe S1: nilai minimal C. <?= $cumulative?'Pengulangan memakai nilai terakhir yang sudah terisi per kode.':'Mata kuliah belum lulus tetap tercatat pada KHS.' ?></p>
        <p class="muted mini">Dokumen simulasi, bukan dokumen akademik resmi ITS. Skala nilai merujuk <a href="https://www.its.ac.id/pwk/wp-content/uploads/sites/35/2026/06/SALINAN_Peraturan-Rektor-Nomor-33-Tahun-2025-Peraturan-Akademik-ITS_organized.pdf#page=43" target="_blank" rel="noopener noreferrer">Peraturan Rektor ITS No. 33 Tahun 2025, Pasal 68</a>.</p>
    </div>
</section>
<?php endif ?>
