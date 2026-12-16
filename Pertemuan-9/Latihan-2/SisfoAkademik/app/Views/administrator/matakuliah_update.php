<div class="container-fluid">
    
    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i> Form Edit Mata Kuliah
    </div>   


    <?php foreach($matakuliah as $mk) : ?>
        <form action="<?= site_url('administrator/matakuliah/update_aksi'); ?>" method="post">
            
        <?= csrf_field() ?>
        
        <?php if (validation_errors()) : ?>
            <div class="alert alert-danger">
                <?= validation_list_errors() ?>
            </div>
        <?php endif; ?>

            <div class="form-group">
                <label>Nama Mata Kuliah</label>
                <input type="hidden" name="kode_matakuliah" class="form-control"
                value="<?= esc($mk->kode_matakuliah)?>">                
                <input type="text" name="nama_matakuliah" class="form-control"
                value="<?= esc($mk->nama_matakuliah)?>">
            </div>

            <div class="form-group">
                <label>SKS</label>
                <select name="sks" class="form-control">
                    <?php for ($i = 1; $i <= 6; $i++) : ?>
                        <option value="<?= $i ?>"
                            <?= $mk->sks == $i ? 'selected' : '' ?>>
                            <?= $i ?>
                        </option>
                    <?php endfor; ?>
                </select>

                <div class="text-danger small ml-3">
                    <?= validation_show_error('sks') ?>
                </div>
            </div>

            <div class="form-group">
                <label>Semester</label>
                <select name="semester" class="form-control">
                    <option><?php echo $mk->semester ?></option>
                    <option>1</option>
                    <option>2</option>
                    <option>3</option>
                    <option>4</option>
                    <option>5</option>
                    <option>6</option>
                </select>
            </div>   
            
            <div class="form-group">
                <label>Program Studi</label>

                <select name="nama_prodi" class="form-control">

                    <?php foreach ($prodi as $prd) : ?>

                        <option value="<?= esc($prd->nama_prodi) ?>"
                            <?= $mk->nama_prodi == $prd->nama_prodi
                                ? 'selected' : '' ?>>

                            <?= esc($prd->nama_prodi) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <div class="text-danger small ml-3">
                    <?= validation_show_error('nama_prodi') ?>
                </div>
            </div>

            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
        </form>
    <?php endforeach; ?>


</div>