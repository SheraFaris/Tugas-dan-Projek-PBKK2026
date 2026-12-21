<?php
$image = basename((string) ($product['image'] ?? ''));
$demoPositions = [
    'headphone-wireless' => '0% 0%', 'sneakers-casual' => '50% 0%',
    'smartwatch' => '100% 0%', 'tas-kanvas' => '0% 100%',
    'lampu-meja' => '50% 100%', 'skincare-set' => '100% 100%',
];
$position = $demoPositions[$product['slug']] ?? null;
?>
<?php if ($image === 'catalog.png' && $position !== null): ?>
    <div class="product-image demo-photo" role="img" aria-label="<?= esc($product['name']) ?>"
        style="background-image:url('<?= esc(base_url('assets/img/catalog.png'), 'attr') ?>'); background-position:<?= esc($position, 'attr') ?>"></div>
<?php elseif ($image !== '' && is_file(FCPATH . 'uploads/products/' . $image)): ?>
    <img class="product-image" loading="lazy" src="<?= esc(base_url('uploads/products/' . rawurlencode($image)), 'attr') ?>" alt="<?= esc($product['name']) ?>">
<?php else: ?>
    <div class="product-image placeholder-photo" role="img" aria-label="Gambar belum tersedia">Gambar belum tersedia</div>
<?php endif ?>
