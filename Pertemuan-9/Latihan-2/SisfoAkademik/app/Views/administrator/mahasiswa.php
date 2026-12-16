<div class="container-fluid">

    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i>
        Mahasiswa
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

    <?php echo anchor('administrator/mahasiswa/tambah_mahasiswa', 
    '<button class="btn btn-sm btn-primary mb-3">
    <i class="fas fa-plus fa-sm"></i> Tambah Mahasiswa</button>') ?>


    <table class="table table-striped table-hover table-bordered">
        <tr>
            <th>NO</th>
            <th>NAMA LENGKAP</th>
            <th>ALAMAT</th>
            <th>EMAIL</th>
            <th colspan="3">AKSI</th>
        </tr>

        <?php

        $no=1;
        foreach ($mahasiswa as $mhs): ?>
            <tr>
                <td><?= esc($no++) ?></td>
                <td><?= esc($mhs->nama_lengkap) ?></td>
                <td><?= esc($mhs->alamat) ?></td>
                <td><?= esc($mhs->email) ?></td>
                <td width="20px"><?= anchor('administrator/mahasiswa/detail/'.$mhs->id,
                    '<div class="btn btn-sm btn-info">
                        <i class="fa fa-eye"></i>
                    </div>') ?>   
                </td>
                <td width="20px"><?= anchor('administrator/mahasiswa/update/'.$mhs->id,
                    '<div class="btn btn-sm btn-primary">
                        <i class="fa fa-edit"></i>
                    </div>') ?>   
                </td>
                <td width="20px"><?= anchor('administrator/mahasiswa/delete/'.$mhs->id,
                    '<div class="btn btn-sm btn-danger">
                        <i class="fa fa-trash"></i>
                    </div>') ?>   
                </td>            
            </tr>
        <?php endforeach; ?>
    </table>
</div>