<div class="container-fluid">

    <!-- Judul Dashboard -->
    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i>
        Form Input Program Studi
    </div>   

    <form method="post" action="<?= site_url('administrator/prodi/tambah_prodi_aksi') ?>">
        <div class="form-group">
            <label for="" class="">
                Kode Prodi
            </label>
            <input type="text" name="kode_prodi" 
            placeholder="Masukkan Kode Prodi" class="form-control">
            <div class="text-danger small ml-3">
                <?= validation_show_error('kode_prodi') ?>
            </div>
        </div>

        <div class="form-group">
            <label for="" class="">
                Nama Prodi 
            </label>
            <input type="text" name="nama_prodi" 
            placeholder="Masukkan Nama Prodi" class="form-control">
            <div class="text-danger small ml-3">
                <?= validation_show_error('nama_prodi') ?>
            </div>
        </div>

        <div class="form-group">
            <label for="nama_jurusan" class="">
                Nama Jurusan 
            </label>

            <select name="nama_jurusan" class="form_control">
                <option value="" class="">--Pilih Jurusan--</option>
                
                <?php foreach($jurusan as $jrs): ?>
                    <option value="<?= esc($jrs->nama_jurusan) ?>">
                        <?= esc($jrs->nama_jurusan); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="text-danger small ml-3">
                <?= validation_show_error('nama_jurusan') ?>
            </div>
        </div>        

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>