<div class="container-fluid">

    <!-- Judul Dashboard -->
    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i>
        Form Input Tahun Akademik
    </div>   

    <form method="post" action="<?= site_url('administrator/tahun_akademik/tambah_tahun_akademik_aksi') ?>">
        <div class="form-group">
            <label for="" class="">
                Tahun Akademik
            </label>
            <input type="text" name="tahun_akademik" 
            placeholder="Masukkan Tahun Akademik" class="form-control">
            <div class="text-danger small ml-3">
                <?= validation_show_error('tahun_akademik') ?>
            </div>
        </div>

        <div class="form-group">
            <label for="" class="">
                Semester
            </label>
            <select name="semester" class="form-control">
                <option value="">-- Pilih Semester --</option>
                <option value="Ganjil">Ganjil</option>
                <option value="Genap">Genap</option>
            </select>
            <div class="text-danger small ml-3">
                <?= validation_show_error('semester') ?>
            </div>
        </div>

        <div class="form-group">
            <label for="" class="">
                Status
            </label>
            <select name="status" class="form-control">
                <option value="">-- Pilih Status --</option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>
            <div class="text-danger small ml-3">
                <?= validation_show_error('status') ?>
            </div>
        </div>        
   

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>