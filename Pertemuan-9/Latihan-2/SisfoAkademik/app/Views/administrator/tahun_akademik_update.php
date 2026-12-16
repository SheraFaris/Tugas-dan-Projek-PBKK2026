<div class="container-fluid">

    <!-- Judul Dashboard -->
    <div class="alert alert-success" role="alert">
        <i class="fas fa-edit"></i>
        Form Update Tahun Akademik
    </div>   

    <?php foreach($tahun_akademik as $ta):?>
    
    <form method="post" action="<?= site_url('administrator/tahun_akademik/update_aksi') ?>">
        <div class="form-group">
            <label for="" class="">
                Tahun Akademik
            </label>
            <input type="hidden" name="id_thn_akad"
            class="form-control" value="<?php echo $ta->id_thn_akad ?>">
            <input type="text" name="tahun_akademik" class="form-control"
            value="<?php echo $ta->id_thn_akad ?>">
            <div class="text-danger small ml-3">
                <?= validation_show_error('tahun_akademik') ?>
            </div>
        </div>

        <div class="form-group">
            <label for="" class="">
                Semester
            </label>
            <select name="semester" class="form-control">
                <option><?php echo $ta->semester ?></option>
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
                <option><?php echo $ta->status ?></option>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>
            <div class="text-danger small ml-3">
                <?= validation_show_error('status') ?>
            </div>
        </div>        
        
        <?php endforeach;?>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>