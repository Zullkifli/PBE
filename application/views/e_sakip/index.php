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
                    <h2>Renstra</h2>
                    <div class="panel-toolbar">
                        <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                        <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                    </div>
                </div>
                
                <div class="panel-container show">
                    <div class="panel-content">
                        <?php echo anchor(site_url('e_sakip/form'), '<i class="fal fa-plus-square" aria-hidden="true"></i> Upload Dokumen', 'class="mb-3 btn btn-primary btn-sm waves-effect waves-themed"'); ?>
                        <table id="sakip" class="table table-bordered table-striped display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th style=" text-align: center; vertical-align: middle;">No</th>
                                    <th style=" text-align: center; vertical-align: middle;">Unit Kerja</th>
                                    <th style=" text-align: center; vertical-align: middle;">Jenis Dokumen</th>
                                    <th style=" text-align: center; vertical-align: middle;">Tahun</th>
                                    <th style=" text-align: center; vertical-align: middle;">Tgl Upload</th>
                                    <th style=" text-align: center; vertical-align: middle;">Dokumen</th>
                                    <th style=" text-align: center; vertical-align: middle;">Keterangan</th>
                                    <th style=" text-align: center; vertical-align: middle;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($datas) > 0) {
                                    $i = 1;
                                    foreach ($datas as $data) { ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= $data->nama_satker ?></td>
                                        <td><?= $data->jenis ?></td>
                                        <td><?= $data->tahun ?></td>
                                        <td><?= date('d-m-Y H:i', strtotime($data->tanggal_upload)) ?></td>
                                        <td><button type="button" class="btn btn-sm btn-info btn-preview" data-toggle="modal" data-srcfile="<?= base_url('sakip/' . $data->dokumen) ?>" data-target="#previewModal">Preview</button></td>
                                        <td><?= $data->keterangan ?></td>
                                        <td>
                                            <?php
                                                echo
                                                '<button type="button" class="btn btn-danger btn-xs waves-effect waves-themed" data-toggle="modal" data-target="#default-example-modal-sm' . $data->id . '"><i class="fal fa-trash" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Hapus"></i></button>
                                                <div class="modal fade" id="default-example-modal-sm' . $data->id . '" tabindex="-1" role="dialog" aria-hidden="true">
                                                    <div class="modal-dialog modal-sm" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-info">
                                                                <h5 class="modal-title">INFO!</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true"><i class="fal fa-times"></i></span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Apakah Anda Yakin Ingin Menghapus?</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>' .
                                                                anchor(base_url() . "e_sakip/delete/" . $data->id, 'Ya, Hapus', 'class="btn btn-warning"');
                                                            '</div>
                                                        </div>
                                                    </div>
                                                </div>';
                                            ?>
                                        </td>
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

        $("#alert_create").fadeTo(2000, 500).slideUp(500, function() {
            $("#alert_create").slideUp(500);
        });

        $("#alert_update").fadeTo(2000, 500).slideUp(500, function() {
            $("#alert_update").slideUp(500);
        });

        $("#alert_delete").fadeTo(2000, 500).slideUp(500, function() {
            $("#alert_delete").slideUp(500);
        });

        $("#alert_status").fadeTo(2000, 500).slideUp(500, function() {
            $("#alert_status").slideUp(500);
        });
    });
</script>