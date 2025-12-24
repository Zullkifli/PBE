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
                        <form action="<?php echo $action; ?>" method="post" enctype="multipart/form-data" autocomplete="off">
                            <table class='table table-striped'>
                                <tr>
                                    <th width='200' style="vertical-align:middle;">No Surat <?php echo form_error('no_surat') ?></th>
                                    <td colspan="3"><input type="text" class="form-control" name="no_surat" id="no_surat" placeholder="No Surat" value="<?php echo $no_surat; ?>" /></td>
                                </tr>
                                <tr>
                                    <th width='200' style="vertical-align:middle;">Tanggal Surat <?php echo form_error('tgl_surat') ?></th>
                                    <td colspan="3">
                                        <div class="input-group date">
                                            <input type="text" class="form-control datepicker" name="tgl_surat" placeholder="DD/MM/YYYY" value="<?= ($button == 'Update') ? date('d-m-Y', strtotime($tgl_surat)) : ''; ?>">
                                            <div class="input-group-addon">
                                                <span class="glyphicon glyphicon-th"></span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width='200' style="vertical-align:middle;">Perihal Surat<?php echo form_error('asal_surat') ?></th>
                                    <td colspan="3"><input type="text" class="form-control" name="asal_surat" id="asal_surat" placeholder="Perihal Surat" value="<?php echo $asal_surat; ?>" /></td>
                                </tr>
                                <tr>
                                    <th width='200' style="vertical-align:middle;">Surat Usulan (Tanda Tangan Kepala Satker) <?php echo form_error('surat_usulan') ?></th>
                                    <td colspan="3">
                                        <?php if ($surat_usulan != NULL) {
                                        //     echo 'Please delete an existing file if you want to change it. <br>';
                                        //     echo anchor(site_url('usulan/delete_surat_usulan/' . $id_usulan), '<i class="fal fa-trash" aria-hidden="true"></i> Delete', 'class="btn btn-danger waves-effect waves-themed"');
                                        // } else { ?>
                                            <input type="file" class="form-control" name="surat_usulan" id="surat_usulan" placeholder="Surat Usulan"/>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th width='200' style="vertical-align:middle;">Yang Bertanda Tangan:</th>
                                    <td width="25%"><input type="text" class="form-control" name="nip_ttd" id="nip_ttd" placeholder="NIP" value="<?php echo $nip_ttd; ?>" /></td>
                                    <td><input type="text" class="form-control" name="nama_ttd" id="nama_ttd" placeholder="Nama" value="<?php echo $nama_ttd; ?>" /></td>
                                    <td width="25%"><input type="text" class="form-control" name="jabatan_ttd" id="jabatan_ttd" placeholder="Jabatan" value="<?php echo $jabatan_ttd; ?>" /></td>
                                </tr>
                                <tr>
                                    <td colspan="4" align="right">
                                        <?php if ($button == 'Update') { ?>
                                            <input type="hidden" name="id_usulan" value="<?= $id_usulan ?>">
                                        <?php } ?>
                                        <button type="submit" class="btn btn-warning waves-effect waves-themed"><i class="fal fa-save"></i> <?php echo $button ?></button>
                                        <a href="<?php echo site_url('usulan_2024') ?>" class="btn btn-info waves-effect waves-themed"><i class="fal fa-sign-out"></i> Kembali</a>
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
    $(document).ready(function() {
        $.fn.datepicker.defaults.format = "dd-mm-yyyy";
        $('.datepicker').datepicker({
            todayHighlight: true,
            "autoclose": true,
        });
    });
</script>