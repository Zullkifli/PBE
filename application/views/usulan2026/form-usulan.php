<main id="js-page-content" role="main" class="page-content">
    <div class="row">
        <div class="col-xl-12">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>INPUT DATA USULAN</h2>
                    <div class="panel-toolbar">
                        <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                        <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                        <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                    </div>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <!-- Pastikan action dan method sudah sesuai dengan controller Anda -->
                        <form action="<?php echo $action; ?>" method="post" autocomplete="off">
                            <table class='table table-striped'>
                                <tr>
                                    <th width='200' style="vertical-align:middle;">No Surat <?php echo form_error('no_surat') ?></th>
                                    <td colspan="3">
                                        <!-- No Surat: Hanya huruf besar, huruf kecil, angka, titik, dan garis miring -->
                                        <input type="text" class="form-control" name="no_surat" id="no_surat" placeholder="No Surat (Contoh: ABC/123.XYZ/2024)" value="<?php echo $no_surat; ?>" pattern="^[a-zA-Z0-9./]+$" title="Hanya huruf besar, huruf kecil, angka, titik, dan garis miring" required />
                                    </td>
                                </tr>
                                <tr>
                                    <th width='200' style="vertical-align:middle;">Tanggal Surat <?php echo form_error('tgl_surat') ?></th>
                                    <td colspan="3">
                                        <div class="input-group date">
                                            <!-- Tanggal Surat: Hanya format tanggal DD-MM-YYYY -->
                                            <!-- Pattern ini untuk validasi format DD-MM-YYYY, datepicker akan membantu input -->
                                            <input type="text" class="form-control datepicker" name="tgl_surat" placeholder="DD-MM-YYYY" value="<?= ($button == 'Update') ? date('d-m-Y', strtotime($tgl_surat)) : ''; ?>" pattern="^(0[1-9]|[12][0-9]|3[01])-(0[1-9]|1[012])-(19|20)\d\d$" title="Format tanggal harus DD-MM-YYYY" required>
                                            <div class="input-group-addon">
                                                <span class="glyphicon glyphicon-th"></span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width='200' style="vertical-align:middle;">Perihal Surat<?php echo form_error('asal_surat') ?></th>
                                    <td colspan="3">
                                        <!-- Perihal Surat: Hanya teks (huruf, angka, spasi, dan beberapa tanda baca umum) -->
                                        <input type="text" class="form-control" name="asal_surat" id="asal_surat" placeholder="Perihal Surat" value="<?php echo $asal_surat; ?>" pattern="^[a-zA-Z0-9\s.,!?_()-]+$" title="Hanya teks, angka, spasi, dan tanda baca umum" required />
                                    </td>
                                </tr>
                                <tr>
                                    <th width='200' style="vertical-align:middle;">Surat Usulan (Link Google Drive) <?php echo form_error('surat_usulan') ?></th>
                                    <td colspan="3">
                                        <?php if ($surat_usulan != NULL) { ?>
                                            <!-- Jika sudah ada link, tampilkan sebagai link yang bisa diklik -->
                                            <p>Link saat ini: <a href="<?php echo $surat_usulan; ?>" target="_blank" rel="noopener noreferrer"><?php echo $surat_usulan; ?></a></p>
                                            <p>Jika ingin mengubah link, masukkan link baru di bawah.</p>
                                        <?php } ?>
                                        <!-- Surat Usulan: Mengubah dari upload file menjadi input link Google Drive -->
                                        <input type="url" class="form-control" name="surat_usulan" id="surat_usulan" placeholder="Masukkan Link Google Drive Surat Usulan" value="<?php echo $surat_usulan; ?>" title="Masukkan URL yang valid untuk Google Drive" required />
                                        <small class="form-text text-muted">Pastikan link Google Drive dapat diakses publik atau dibagikan dengan izin yang sesuai.</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th width='200' style="vertical-align:middle;">Yang Bertanda Tangan:</th>
                                    <td width="25%">
                                        <!-- NIP: Hanya angka -->
                                        <input type="text" class="form-control" name="nip_ttd" id="nip_ttd" placeholder="NIP (Hanya Angka)" value="<?php echo $nip_ttd; ?>" pattern="^[0-9]+$" title="Hanya angka" required />
                                    </td>
                                    <td>
                                        <!-- Nama: Hanya huruf besar, huruf kecil, titik, koma, dan spasi -->
                                        <input type="text" class="form-control" name="nama_ttd" id="nama_ttd" placeholder="Nama" value="<?php echo $nama_ttd; ?>" pattern="^[a-zA-Z.,\s]+$" title="Hanya huruf, titik, koma, dan spasi" required />
                                    </td>
                                    <td width="25%">
                                        <!-- Jabatan: Hanya teks (huruf, angka, spasi, dan beberapa tanda baca umum) -->
                                        <input type="text" class="form-control" name="jabatan_ttd" id="jabatan_ttd" placeholder="Jabatan" value="<?php echo $jabatan_ttd; ?>" pattern="^[a-zA-Z0-9\s.,!?_()-]+$" title="Hanya teks, angka, spasi, dan tanda baca umum" required />
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4" align="right">
                                        <?php if ($button == 'Update') { ?>
                                            <input type="hidden" name="id_usulan" value="<?= $id_usulan ?>">
                                        <?php } ?>
                                        <button type="submit" class="btn btn-warning waves-effect waves-themed"><i class="fal fa-save"></i> <?php echo $button ?></button>
                                        <a href="<?php echo site_url('usulan_2026') ?>" class="btn btn-info waves-effect waves-themed"><i class="fal fa-sign-out"></i> Kembali</a>
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script src="<?php echo base_url() ?>assets/smartadmin/js/vendors.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/app.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/formplugins/select2/select2.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/formplugins/bootstrap-datepicker/bootstrap-datepicker.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/kostum.js"></script>
<script>
    // Pastikan jQuery sudah dimuat sebelum kode ini dijalankan
    $(document).ready(function() {
        $.fn.datepicker.defaults.format = "dd-mm-yyyy";
        $('.datepicker').datepicker({
            todayHighlight: true,
            "autoclose": true,
            // Menambahkan opsi untuk memastikan format output sesuai pattern
            format: 'dd-mm-yyyy',
            orientation: "bottom auto"
        });

        // Event listener untuk memastikan input tanggal sesuai pattern saat diisi manual
        $('.datepicker').on('changeDate', function(e) {
            const date = e.format('dd-mm-yyyy');
            $(this).val(date);
        });
    });
</script>
