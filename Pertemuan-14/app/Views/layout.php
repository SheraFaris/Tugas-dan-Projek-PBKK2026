<?php
$e=static fn($v)=>esc((string)$v);
$url=static fn($v='')=>site_url($v);
$money=static fn($v)=>'Rp '.number_format((float)$v,0,',','.');
$dt=static fn($v)=>date('d M Y • H:i',strtotime($v));
$labels=['pending'=>'Menunggu bayar','review'=>'Menunggu verifikasi','paid'=>'Lunas','rejected'=>'Ditolak','cancelled'=>'Dibatalkan'];
$statusBadge=static function($v)use($e,$labels){return '<span class="status '.$e($v).'">'.$e($labels[$v]??$v).'</span>';};
$admin=($user['role']??'')==='admin';
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= $e($title) ?> | BusTiket</title><link rel="stylesheet" href="<?= $e(base_url('assets/style.css')) ?>"></head>
<body><header><nav class="nav"><a class="brand" href="<?= $e($url()) ?>">BusTiket<span style="color:#13a58e">.</span></a><a href="<?= $e($url()) ?>">Cari perjalanan</a><a href="<?= $e($url('check')) ?>">Cek tiket</a><span class="spacer"></span>
<?php if($user): ?><a href="<?= $e($url($admin?'admin':'account')) ?>"><?= $admin?'Panel admin':'Pesanan saya' ?></a><a href="<?= $e($url('profile')) ?>"><?= $e($user['name']) ?></a><form class="inline" method="post" action="<?= $e($url('logout')) ?>"><?= csrf_field() ?><button class="secondary small">Keluar</button></form>
<?php else: ?><a href="<?= $e($url('login')) ?>">Masuk</a><a class="btn small" href="<?= $e($url('register')) ?>">Daftar</a><?php endif; ?></nav></header>
<main class="shell <?= $admin?'admin-shell':'' ?>">
<?php if($admin): ?><aside class="sidebar"><strong>ADMIN</strong>
<?php foreach(['admin'=>'Dashboard','admin/manage/buses'=>'Bus','admin/manage/routes'=>'Rute','admin/manage/schedules'=>'Jadwal','admin/bookings'=>'Pemesanan','admin/bookings?status=paid'=>'Tiket lunas','admin/payments'=>'Pembayaran','admin/manage/banks'=>'Rekening bank','admin/report'=>'Laporan penjualan','admin/manage/users'=>'Pengguna','admin/manage/users?role=customer'=>'Pelanggan'] as $path=>$label): ?><a href="<?= $e($url(explode('?',$path)[0]).(str_contains($path,'?')?'?'.explode('?',$path)[1]:'')) ?>"><?= $e($label) ?></a><?php endforeach; ?></aside><?php endif ?>
<section>
<?php foreach(['error','success'] as $kind): if($msg=session()->getFlashdata($kind)): ?><div role="alert" class="alert <?= $kind ?>"><?= $e($msg) ?></div><?php endif; endforeach; ?>
<?= view('screens/'.$screen, array_merge($payload,compact('e','url','money','dt','labels','statusBadge','admin','user','title')), ['saveData'=>false]) ?>
</section></main><footer class="footer">BusTiket • Aplikasi reservasi bus</footer></body></html>
