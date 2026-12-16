<div class="container-fluid">

    <div class="alert alert-success" role="alert">
        <i class="fas fa-eye"></i>
        Detail Mahasiswa
    </div>

    <table class="table table hover table-bordered table-striped">

        

        <?php foreach($detail as $dt): ?>

            <img class="mb-5" src="<?= site_url('assets/uploads/').$dt->photo ?>" style="width: 20%">

            <tr>
                <td>NIM</td>
                <td><?= esc($dt->nim); ?></td>
            </tr>

            <tr>
                <td>NAMA LENGKAP</td>
                <td><?= esc($dt->nama_lengkap); ?></td>
            </tr>

            <tr>
                <td>ALAMAT</td>
                <td><?= esc($dt->alamat); ?></td>
            </tr>

            <tr>
                <td>EMAIL</td>
                <td><?= esc($dt->email); ?></td>
            </tr>

            <tr>
                <td>TELEPON</td>
                <td><?= esc($dt->telpon); ?></td>
            </tr>

            <tr>
                <td>TEMPAT LAHIR</td>
                <td><?= esc($dt->tempat_lahir); ?></td>
            </tr>

            <tr>
                <td>TANGGAL LAHIR</td>
                <td><?= esc($dt->tanggal_lahir); ?></td>
            </tr>

            <tr>
                <td>JENIS KELAMIN</td>
                <td><?= esc($dt->jenis_kelamin); ?></td>
            </tr>

            <tr>
                <td>NAMA PRODI</td>
                <td><?= esc($dt->nama_prodi); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php echo anchor('administrator/mahasiswa', 
    '<div class="btn btn-sm btn-primary">Kembali</div>')?>
    <br><br><br>
</div>