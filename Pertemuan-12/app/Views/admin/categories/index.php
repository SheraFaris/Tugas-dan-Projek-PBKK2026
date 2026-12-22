<?= $this->extend('layouts/frontend') ?>
<?= $this->section('content') ?>
<section class="account-page">
    <?= $this->include('admin/menu') ?>
    <?= $this->include('partials/flash') ?>
    <div class="account-heading">
        <h1>Kelola kategori</h1>
        <a class="primary-button" href="<?= site_url('admin/categories/new') ?>">+ Tambah kategori</a>
    </div>
    <div class="crud-table-wrap">
        <table class="crud-table">
            <thead><tr><th>ID</th><th>Nama kategori</th><th>Slug</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?= esc($category['id']) ?></td>
                        <td><?= esc($category['name']) ?></td>
                        <td><?= esc($category['slug']) ?></td>
                        <td><div class="crud-actions">
                            <a class="crud-edit" href="<?= site_url('admin/categories/' . $category['id'] . '/edit') ?>">Edit</a>
                            <form method="post" action="<?= site_url('admin/categories/' . $category['id'] . '/delete') ?>" onsubmit="return confirm('Hapus kategori ini?')">
                                <?= csrf_field() ?>
                                <button class="crud-delete" type="submit">Hapus</button>
                            </form>
                        </div></td>
                    </tr>
                <?php endforeach ?>
                <?php if (!$categories): ?><tr><td colspan="4">Belum ada kategori.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>
