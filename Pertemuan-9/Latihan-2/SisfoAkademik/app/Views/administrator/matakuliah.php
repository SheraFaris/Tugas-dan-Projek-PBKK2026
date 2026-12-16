<div class="container-fluid">

    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i>
        Mata Kuliah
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

    <?php echo anchor('administrator/matakuliah/tambah_matakuliah', 
    '<button class="btn btn-sm btn-primary mb-3">
    <i class="fas fa-plus fa-sm"></i> Tambah Kuliah</button>') ?>


    <table class="table table-bordered table-hover table-striped">
        <tr>
            <th>NO</th>
            <th>KODE MATA KULIAH</th>
            <th>NAMA MATA KULIAH</th>
            <th>PROGRAM STUDI</th>
            <th colspan="3">AKSI</th>
        </tr>

        <?php
        $no = 1;
        foreach($matakuliah as $mk): ?>
            <tr>
                <td><?= esc($no++) ?></td>
                <td><?= esc($mk->kode_matakuliah) ?></td>
                <td><?= esc($mk->nama_matakuliah) ?></td>
                <td><?= esc($mk->nama_prodi) ?></td>
                <td width="20px"><?= anchor('administrator/matakuliah/detail/'.$mk->kode_matakuliah,
                    '<div class="btn btn-sm btn-info">
                        <i class="fa fa-eye"></i>
                    </div>') ?>   
                </td>
                <td width="20px"><?= anchor('administrator/matakuliah/update/'.$mk->kode_matakuliah,
                    '<div class="btn btn-sm btn-primary">
                        <i class="fa fa-edit"></i>
                    </div>') ?>   
                </td>
                <td width="20px"><?= anchor('administrator/matakuliah/delete/'.$mk->kode_matakuliah,
                    '<div class="btn btn-sm btn-danger">
                        <i class="fa fa-trash"></i>
                    </div>') ?>   
                </td>
                
            </tr>
        <?php endforeach; ?>

    </table>
</div>