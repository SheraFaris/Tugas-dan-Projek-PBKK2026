<div class="container-fluid">

    <!-- Judul Dashboard -->
    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i>
        Form Input Jurusan
    </div>   

    <form method="post" action="<?= site_url('administrator/jurusan/input_aksi') ?>">
        <div class="form-group">
            <label for="" class="">
                Kode Jurusan
            </label>
            <input type="text" name="kode_jurusan" 
            placeholder="Masukkan Kode Jurusan" class="form-control">
            <div class="text-danger small ml-3">
                <?= validation_show_error('kode_jurusan') ?>
            </div>
        </div>

        <div class="form-group">
            <label for="" class="">
                Nama Jurusan 
            </label>
            <input type="text" name="nama_jurusan" 
            placeholder="Masukkan Nama Jurusan" class="form-control">
            <div class="text-danger small ml-3">
                <?= validation_show_error('nama_jurusan') ?>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>