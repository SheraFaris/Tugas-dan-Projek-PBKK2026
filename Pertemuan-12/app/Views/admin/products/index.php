<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<section class="account-page">
    <?= $this->include('admin/menu') ?>
    <?= $this->include('partials/flash') ?>
    <div class="account-heading">
        <h1>Kelola produk</h1>
        <a class="primary-button" href="<?= site_url('admin/products/new') ?>">+ Tambah produk</a>
    </div>
    <div class="crud-table-wrap">
        <table class="crud-table">
            <thead><tr><th>Foto</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><div class="crud-thumbnail"><?= view('partials/product_image', ['product' => $product]) ?></div></td>
                        <td><strong><?= esc($product['name']) ?></strong><small>ID: <?= esc($product['id']) ?></small></td>
                        <td><?= esc($product['category_name']) ?></td>
                        <td class="crud-nowrap">Rp <?= number_format((float) $product['price'], 2, ',', '.') ?></td>
                        <td><?= esc($product['stock']) ?></td>
                        <td><span class="crud-status <?= $product['status'] === 'active' ? 'active' : 'inactive' ?>"><?= $product['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?></span></td>
                        <td><div class="crud-actions">
                            <a class="crud-edit" href="<?= site_url('admin/products/' . $product['id'] . '/edit') ?>">Edit</a>
                            <form method="post" action="<?= site_url('admin/products/' . $product['id'] . '/delete') ?>" onsubmit="return confirm('Hapus produk ini secara permanen?')">
                                <?= csrf_field() ?>
                                <button class="crud-delete" type="submit">Hapus</button>
                            </form>
                        </div></td>
                    </tr>
                <?php endforeach ?>
                <?php if (!$products): ?><tr><td colspan="7">Belum ada produk.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
    <div class="pager-wrap"><?= $pager->links() ?></div>
</section>
<?= $this->endSection() ?>
