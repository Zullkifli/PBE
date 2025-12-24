<main id="js-page-content" role="main" class="page-content">
    <div class="row">
        <div class="col-xl-12">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>Detail Data Usulan</h2>
                    <div class="panel-toolbar">
                        <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                        <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                        <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                    </div>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <table class="table table-striped">
                            <tr>
                                <td>Kode Satker</td>
                                <td><?php echo $kode_satker; ?></td>
                            </tr>
                            <tr>
                                <td>Satker</td>
                                <td><?php echo $satker; ?></td>
                            </tr>
                            <tr>
                                <td>No. Surat</td>
                                <td><?php echo $no_surat; ?></td>
                            </tr>
                            <tr>
                                <td>Tanggal Surat</td>
                                <td><?= date('d M Y', strtotime($tgl_surat)) ?></td>
                            </tr>
                            <tr>
                                <td>Perihal Surat</td>
                                <td><?php echo $asal_surat; ?></td>
                            </tr>
                            <!-- <tr>
                                <td>Surat Usulan</td>
                                <td>
                                    <?= $surat_usulan ?>
                                    <a href="<?php echo base_url(); ?>usulan/download_surat_usulan/<?= $id; ?>">Download</a>
                                </td>
                            </tr> -->
                            <tr>
                                <td colspan="2" align="right"><a href="<?php echo site_url('usulan_2022') ?>" class="btn btn-primary waves-effect waves-themed">Kembali</a></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>2
<script src="<?php echo base_url() ?>assets/smartadmin/js/vendors.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/app.bundle.js"></script>