<main id="js-page-content" role="main" class="page-content">
    <div class="row">
        <div class="col-xl-12">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>TAMBAH DOKUMEN e-SAKIP</h2>
                    <div class="panel-toolbar">
                        <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                        <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                        <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                    </div>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <form action="<?= $action; ?>" method="post" enctype="multipart/form-data" autocomplete="off">
                            <table class='table table-striped'>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Jenis Dokumen</th>
                                    <td>
                                        <select class="form-control" id="jenis_dokumen" name="jenis_dokumen" required>
                                            <option value='0'>-- Pilih Jenis Dokumen --</option>
                                            <?php foreach ($jenis_dokumen as $data) { ?>
                                                <option value='<?= $data->id ?>'><?= $data->jenis_dokumen ?></option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Dokumen</th>
                                    <td>
                                        <input type="file" class="form-control" name="dokumen" id="dokumen">
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Tahun</th>
                                    <td>
                                        <input type="number" class="form-control" name="tahun" id="tahun" min="2000" minlength="4" maxlength="4">
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Keterangan</th>
                                    <td>
                                        <input type="text" class="form-control" name="keterangan" id="keterangan">
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" align="right">
                                        <button type="submit" class="btn btn-warning waves-effect waves-themed"><i class="fal fa-save"></i> Simpan</button>
                                        <a href="<?php echo site_url('e_sakip') ?>" class="btn btn-info waves-effect waves-themed"><i class="fal fa-sign-out"></i> Kembali</a>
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