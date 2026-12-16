<div class="container-fluid">

    <div class="alert alert-success" role="alert">
        <i class="fas fa-university"></i>
        Form Masuk Halaman KRS
    </div>

    <?= form_open('administrator/krs/krs_aksi') ?>

        <div class="form-group">

            <label>NIM Mahasiswa</label>

            <input type="text"
                   name="nim"
                   placeholder="Masukkan NIM Mahasiswa"
                   class="form-control"
                   value="<?= esc($nim) ?>">

            <div class="text-danger small ml-2">
                <?= validation_show_error('nim') ?>
            </div>

        </div>

        <div class="form-group">

            <label>Tahun Akademik / Semester</label>

            <?php
            $dropDownList = [
                '' => '-- Pilih Tahun Akademik / Semester --'
            ];

            foreach ($tahun_akademik as $ta) {

                $dropDownList[$ta->id_thn_akad] =
                    $ta->tahun_akademik . ' / ' . $ta->semester;

            }

            echo form_dropdown(
                'id_thn_akad',
                $dropDownList,
                $id_thn_akad,
                'class="form-control" id="id_thn_akad"'
            );
            ?>

            <div class="text-danger small ml-2">
                <?= validation_show_error('id_thn_akad') ?>
            </div>

        </div>
        <button type="submit" class="btn btn-primary">Proses</button>
    <?= form_close() ?>

</div>