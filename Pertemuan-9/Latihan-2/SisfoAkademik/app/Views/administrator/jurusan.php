<div class="container-fluid">

    <!-- Judul Dashboard -->
    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i>
        Jurusan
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

    <?php echo anchor('administrator/jurusan/input', 
    '<button class="btn btn-sm btn-primary mb-3">
    <i class="fas fa-plus fa-sm"></i> Tambah Jurusan</button>') ?>
    

    <table class="table table-bordered table-striped table-hover">
        <tr class="">
            <th class="">NO</th>
            <th class="">KODE JURUSAN</th>
            <th class="">NAMA JURUSAN</th>
            <th colspan="2">AKSI</th>            
        </tr>
        
        <?php
            $no = 1;
            foreach($jurusan as $jrs) : ?>
            <tr class="">
                <td class="" width="20px">
                    <?php echo $no++ ?>
                </td>
                <td class="">
                    <?php echo $jrs->kode_jurusan ?>
                </td>
                <td class="">
                    <?php echo $jrs->nama_jurusan ?>
                </td>
                <td class="" width="20px"><?= anchor('administrator/jurusan/update/'.$jrs->id_jurusan,
                    '<div class="btn btn-sm btn-primary">
                        <i class="fa fa-edit"></i>
                    </div>') ?>   
                </td>
                <td class="" width="20px"><?= anchor('administrator/jurusan/delete/'.$jrs->id_jurusan,
                    '<div class="btn btn-sm btn-danger">
                        <i class="fa fa-trash"></i>
                    </div>') ?>   
                </td>
            </tr>
            <?php endforeach?>

    </table>
</div>