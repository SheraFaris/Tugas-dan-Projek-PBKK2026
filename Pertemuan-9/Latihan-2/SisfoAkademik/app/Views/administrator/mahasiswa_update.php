<div class="container-fluid">
    
    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i>
        Form Update Matakuliah
    </div>   

    <?php if ($pesan = session()->getFlashdata('pesan_error')) : ?>
        <div class="alert alert-danger">
            <?= esc($pesan) ?>
        </div>
    <?php endif; ?>
    
    <?php foreach ($mahasiswa as $mhs):?>
    <?php echo form_open_multipart('administrator/mahasiswa/update_mahasiswa_aksi')?>
        <div class="form-group">
            <label>NIM Mahasiswa</label>
            <input type="hidden" name="id" class="form-control" 
            value="<?php echo $mhs->id ?>">
            <input type="text" name="nim" class="form-control" 
            value="<?php echo $mhs->nim ?>">

            <div class="text-danger small ml-3">
                <?= validation_show_error('nim') ?>
            </div>        
        </div>

        <div class="form-group">
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama_lengkap" class="form-control" 
            value="<?php echo $mhs->nama_lengkap ?>">
            <div class="text-danger small ml-3">
                <?= validation_show_error('nama_lengkap') ?>
            </div>        
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control"
            value="<?php echo $mhs->alamat ?>">
            <div class="text-danger small ml-3">
                <?= validation_show_error('alamat') ?>
            </div>      
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" class="form-control"
            value="<?php echo $mhs->email ?>">
            <div class="text-danger small ml-3">
                <?= validation_show_error('email') ?>
            </div>   
        </div>        

        <div class="form-group">
            <label>Telpon</label>
            <input type="text" name="telpon" class="form-control"
            value="<?php echo $mhs->telpon ?>">

            <div class="text-danger small ml-3">
                <?= validation_show_error('telpon') ?>
            </div>
        </div>  

        <div class="form-group">
            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" class="form-control"
            value="<?php echo $mhs->tempat_lahir ?>">

            <div class="text-danger small ml-3">
                <?= validation_show_error('tempat_lahir') ?>
            </div>
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control"
            value="<?php echo $mhs->tanggal_lahir ?>">

            <div class="text-danger small ml-3">
                <?= validation_show_error('tanggal_lahir') ?>
            </div>
        </div>      
        
        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control">
                <option value="Laki-laki" <?= $mhs->jenis_kelamin == 'Laki-laki' ? 'selected' : '' ?>>
                    Laki-laki
                </option>

                <option value="Perempuan"
                    <?= $mhs->jenis_kelamin == 'Perempuan' ? 'selected' : '' ?>>
                    Perempuan
                </option>

            </select>

            <div class="text-danger small ml-3">
                <?= validation_show_error('jenis_kelamin') ?>
            </div>
        </div>    
        
        <div class="form-group">
            <label>Program Studi</label>
            <select name="nama_prodi" class="form-control" 
            value="<?php echo $mhs->nama_prodi ?>">
                

                <?php foreach($prodi as $prd) : ?>

                    <option value="<?php echo $prd->nama_prodi ?>">
                        <?php echo $prd->nama_prodi?>
                    </option>
                <?php endforeach;?>
            </select>

            <div class="text-danger small ml-3">
                <?= validation_show_error('nama_prodi') ?>
            </div> 
        </div>          

        <div class="form-group">

            <?php foreach($detail as $dt):?>
                <img src="<?= site_url().'assets/uploads/'.$mhs->photo ?>" alt="">
            <?php endforeach;?><br>
            <label>Foto</label><br>
            <input type="file" name="userfile" value="<?php echo $mhs->photo ?>">

            <div class="text-danger small ml-3">
                <?= validation_show_error('photo') ?>
            </div>
        </div>
    <?php endforeach;?>
        <button type="submit" class="btn btn-primary">Simpan</button>
    <?= form_close(); ?>

</div>