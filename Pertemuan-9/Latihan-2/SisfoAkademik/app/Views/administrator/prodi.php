<div class="container-fluid">

        <!-- Judul Dashboard -->
    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i>
        Program Studi
    </div>

    <?php if ($pesan = session()->getFlashdata('pesan')) : ?>

        <div class="alert alert-success alert-dismissible fade show"
            role="alert">

            <?= esc($pesan) ?>

            <button type="button" class="close"
                    data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>

        </div>

    <?php endif; ?>

    <?php echo anchor('administrator/prodi/tambah_prodi', 
    '<button class="btn btn-sm btn-primary mb-3">
    <i class="fas fa-plus fa-sm"></i> Tambah Prodi</button>') ?>

    <table class="table table-striped table-bordered table-hover">
        <tr class="">
            <th class="">NO</th>
            <th class="">KODE PRODI</th>
            <th class="">NAMA PRODI</th>
            <th class="">NAMA JURUSAN</th>
            <th colspan="2">AKSI</th>
        </tr>

        <?php
        $no=1;
        foreach($prodi as $prd): ?>
            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $prd->kode_prodi ?></td>
                <td><?php echo $prd->nama_prodi ?></td>
                <td><?php echo $prd->nama_jurusan ?></td>
                <td width="20px"><?= anchor('administrator/prodi/update/'.$prd->id_prodi,
                    '<div class="btn btn-sm btn-primary">
                        <i class="fa fa-edit"></i>
                    </div>') ?>   
                </td>
                <td width="20px"><?= anchor('administrator/prodi/delete/'.$prd->id_prodi,
                    '<div class="btn btn-sm btn-danger">
                        <i class="fa fa-trash"></i>
                    </div>') ?>   
                </td>
            </tr>
        <?php endforeach;?>
    </table>
</div>