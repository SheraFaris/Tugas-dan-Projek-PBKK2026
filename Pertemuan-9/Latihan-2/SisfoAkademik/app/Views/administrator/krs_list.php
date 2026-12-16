<div class="container-fluid">
    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i>
        Kartu Rencana Studi (KRS)
    </div>

    <center>
        <legend class="mt-3"><strong>KARTU RENCANA STUDI</strong></legend>

        <table>
            <tr>
                <td><strong>NIM</strong></td>
                <td>&nbsp;:<?= $nim ?></td>
            </tr>

            <tr>
                <td><strong>Nama Lengkap</strong></td>
                <td>&nbsp;:<?= $nama_lengkap ?></td>
            </tr>
            
            <tr>
                <td><strong>Program Studi</strong></td>
                <td>&nbsp;:<?= $prodi ?></td>
            </tr>

            <tr>
                <td><strong>Tahun Akademik (Semester)</strong></td>
                <td>&nbsp;:<?= $tahun_akademik.'&nbsp;('.$semester.')'; ?></td>
            </tr>
        </table>
    </center>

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

    <?php echo anchor('administrator/krs/tambah_krs/'.$nim.'/'.$id_thn_akad, 
    '<button class="btn btn-sm btn-primary mb-3">
    <i class="fas fa-plus fa-sm"></i> Tambah Data KRS</button>') ?>

    <?php echo anchor('administrator/krs/print', 
    '<button class="btn btn-sm btn-info mb-3">
    <i class="fas fa-plus fa-sm"></i> Print</button>') ?>

    <table class="table table-border table-hover table-striped mt-4">
        <tr>
            <th>NO</th>
            <th>KODE MATA KULIAH</th>
            <th>NAMA MATA KULIAH</th>
            <th>SKS</th>
            <th colspan="2">AKSI</th>
        </tr>

        <?php
        $no = 1;
        $jumlahSks = 0;
        foreach($krs_data as $krs):?>
            <tr>
                <td width="20px"><?php echo $no++ ?></td>
                <td><?php echo $krs->kode_matakuliah; ?></td>
                <td><?php echo $krs->nama_matakuliah; ?></td>
                <td><?php echo $krs->sks; 
                                    $jumlahSks+=$krs->sks; ?></td>

                <td width="20px"><?= anchor('administrator/krs/update/'.$krs->id_krs,
                    '<div class="btn btn-sm btn-primary">
                        <i class="fa fa-edit"></i>
                    </div>') ?>   
                </td>
                <td width="20px">

                    <form action="<?= site_url(
                        'administrator/krs/delete/'.$krs->id_krs
                    ) ?>"
                        method="post"
                        onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?');">

                        <?= csrf_field() ?>

                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fa fa-trash"></i>
                        </button>

                    </form>

                </td>
            </tr>
            

            
        <?php endforeach;?>
        <tr>
            <td colspan="3" align="right">
                <strong>Jumlah SKS</strong>
            </td>
            <td><strong><?= $jumlahSks; ?></strong></td>
            <td colspan="2"></td>
        </tr>
    </table>
</div>