<style>
    .dataTables_wrapper .dataTables_filter {
        float: right;
    }

    .dataTables_wrapper .dataTables_length {
        float: left;
    }
</style>
<main id="js-page-content" role="main" class="page-content">
    <?php echo $this->session->userdata('message') <> '' ? $this->session->userdata('message') : ''; ?>
    <div class="row">
        <div class="col-xl-12">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>Detail Data e-Sakip (<?= $satker ?>)</h2>
                    <div class="panel-toolbar">
                        <?php echo anchor(site_url('e_sakip'), '<i class="fal fa-arrow-left" aria-hidden="true"></i> Kembali', 'class="btn btn-primary btn-sm waves-effect waves-themed"'); ?>
                        <!-- <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                        <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button> -->
                    </div>
                </div>
                
                <div class="panel-container show">
                    <div class="panel-content">
                        <table id="sakip" class="table table-bordered table-striped display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th style=" text-align: center; vertical-align: middle;">No</th>
                                    <th style=" text-align: center; vertical-align: middle;">Jenis Dokumen</th>
                                    <th style=" text-align: center; vertical-align: middle;">Tahun</th>
                                    <th style=" text-align: center; vertical-align: middle;">Tgl Upload</th>
                                    <th style=" text-align: center; vertical-align: middle;">Dokumen</th>
                                    <th style=" text-align: center; vertical-align: middle;">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($datas) > 0) {
                                    $i = 1;
                                    foreach ($datas as $data) { ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= $data->jenis ?></td>
                                        <td><?= $data->tahun ?></td>
                                        <td><?= date('d-m-Y H:i', strtotime($data->tanggal_upload)) ?></td>
                                        <td><button type="button" class="btn btn-sm btn-info btn-preview" data-toggle="modal" data-srcfile="<?= base_url('sakip/' . $data->dokumen) ?>" data-target="#previewModal">Preview</button></td>
                                        <td><?= $data->keterangan ?></td>
                                    </tr>
                                <?php
                                        }
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="pdfModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="pdfModalLabel">Preview Dokumen</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <iframe src="" id="srcfile" width="100%" height="600"></iframe>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/vendors.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/app.bundle.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/responsive.bootstrap4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#sakip').DataTable({
            "sScrollY": "600",
            "sScrollX": "100%",
            "sScrollXInner": "100%",
            "bScrollCollapse": true,
        });

        $(".btn-preview").click(function() {
            const srcfile = $(this).data('srcfile')

            var iframe = document.getElementById("srcfile");
            iframe.src = srcfile;
        })
    });
</script>