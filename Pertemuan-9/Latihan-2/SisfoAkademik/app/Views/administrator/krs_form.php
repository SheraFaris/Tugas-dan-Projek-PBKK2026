<div class="container-fluid">
    <div class="alert alert-success" role="alert">
        <i class="fas fa-plus"></i>
        Form Tambah Data KRS
    </div>    


    <?php if ($pesan = session()->getFlashdata('pesan_error')) : ?>

        <div class="alert alert-danger">
            <?= esc($pesan) ?>
        </div>

    <?php endif; ?>

    <form action="<?= site_url('administrator/krs/tambah_krs_aksi') ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="form-group">

            <label>Tahun Akademik</label>
            <input type="hidden" name="id_thn_akad"  class="form-control" 
            value="<?= esc($id_thn_akad) ?>">

            <input type="hidden" name="id_krs"  class="form-control"
            value="<?= esc($id_krs) ?>">

            <input type="text" name="thn_akad_smt"  class="form-control"
            value="<?= esc($thn_akad_smt.'/'.$semester) ?>"readonly>
        </div>
        

        <div class="form-group">
            <label>NIM Mahasiswa </label>
            <input type="text" name="nim"  class="form-control"
            value="<?= esc($nim) ?>"readonly>
        </div>

        <div class="form-group">
            <label>Mata Kuliah</label>

            <?= form_dropdown(
                'kode_matakuliah',
                $dropDownList,
                $kode_matakuliah,
                'class="form-control" id="kode_matakuliah"'
            ) ?>

            <div class="text-danger small">
                <?= validation_show_error('kode_matakuliah') ?>
            </div>
        </div>


        <button type="submit" class="btn btn-primary">
            Simpan
        </button>
        
        <button type="submit"
                formaction="<?= site_url('administrator/krs/krs_aksi') ?>"
                class="btn btn-danger"
                formnovalidate>
            Cancel
        </button>

    </form>    
</div>