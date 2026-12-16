<div class="container-fluid">
    <!-- Judul Dashboard -->
    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i>
        Form Update Prodi
    </div>
    
    <?php foreach($prodi as $prd) : ?>
        <form method="post" action="<?= site_url('administrator/prodi/update_aksi') ?>">
            <div class="form-group">
                <label for="">
                    Kode Prodi
                </label>
                <input type="hidden" name="id_prodi" value="<?= esc($prd->id_prodi) ?>">
                <input type="text" name="kode_prodi" 
                class="form-control" value="<?= esc($prd->kode_prodi) ?>">
            </div>

            <div class="form-group">
                <label for="">
                    Nama Prodi
                </label>
                <input type="text" name="nama_prodi" 
                class="form-control" value="<?= esc($prd->nama_prodi) ?>">
            </div>

            <div class="form-group">
                <label for="">
                    Nama Jurusan
                </label>
                <select name="nama_jurusan" class="form-control">
                    <option value="<?= esc($prd->nama_jurusan) ?>">
                        <?= esc($prd->nama_jurusan); ?>
                    </option>
                
                    <?php foreach($jurusan as $jrs) :?>
                        <option value="<?= esc($jrs->nama_jurusan) ?>">
                            <?= esc($jrs->nama_jurusan); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    <?php endforeach; ?>
</div>