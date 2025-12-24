<style>
    .dataTables_wrapper .dataTables_filter{
        float: right;
    }
    .dataTables_wrapper .dataTables_length{
        float: left;
    }
</style>
<main id="js-page-content" role="main" class="page-content">
    <?php echo $this->session->userdata('message') <> '' ? $this->session->userdata('message') : ''; ?>
    <div class="row">
        <div class="col-xl-12">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>RINCIAN</h2>
                    <div class="panel-toolbar">
                        <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                        <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                        <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                    </div>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table table-striped">
                                    <tr>
                                        <th width="20%">Satker</th>
                                        <td width="5%">:</td>
                                        <td style="text-align: left;"><?= $satker ?></td>
                                    </tr>
                                    <tr>
                                        <th width="20%">Total Usulan Kegiatan (Ribuan)</th>
                                        <td width="5%">:</td>
                                        <td style="text-align: left;"><?= ($total_usulan != null || $total_usulan != 0) ? "Rp " . number_format("$total_usulan", 2, ",", ".") : "Rp. 0,00"; ?></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                              <!--<?php echo anchor(site_url('usulan_2023/tambah_rincian/' . $id_usulan), '<i class="fal fa-plus-square" aria-hidden="true"></i> Tambah Data', 'class="btn btn-primary btn-sm waves-effect waves-themed"'); ?>-->
                                <a href="<?php echo site_url('usulan_2023/download_rincian/') . $id_usulan ?>" class="btn btn-secondary btn-sm waves-effect waves-themed" target="blank">
                                    <i class="fal fa-download" aria-hidden="true"></i> Download PDF
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="<?php echo site_url('usulan_2023/') ?>" class="btn btn-info btn-sm waves-effect waves-themed float-right"><i class="fal fa-sign-out"></i> Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <table id="rincian" class="table table-bordered table-striped display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">No</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">Program</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">Kegiatan</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">KRO</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">RO</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">Komponen</th>
                                    <th style=" text-align: center; vertical-align: middle;" colspan="4">Target</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">Satuan</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">Lokasi</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">Alokasi Anggaran (Ribuan)</th>
                                    <th style=" text-align: center; vertical-align: middle;" colspan="4">Kebutuhan Anggaran (Ribuan)</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">TOR</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">RAB</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">Tanggal</th>
                                    <th style=" text-align: center; vertical-align: middle;" rowspan="2">Aksi</th>
                                </tr>
                                <tr>
                                    <th style=" text-align: center; vertical-align: middle;">2023</th>
                                    <th style=" text-align: center; vertical-align: middle;">2024</th>
                                    <th style=" text-align: center; vertical-align: middle;">2025</th>
                                    <th style=" text-align: center; vertical-align: middle;">2026</th>
                                    <th style=" text-align: center; vertical-align: middle;">2023</th>
                                    <th style=" text-align: center; vertical-align: middle;">2024</th>
                                    <th style=" text-align: center; vertical-align: middle;">2025</th>
                                    <th style=" text-align: center; vertical-align: middle;">2026</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($data_rincian) > 0) {
                                    $i = 1;
                                    foreach ($data_rincian as $data) { ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><?php echo $data->nama_program; ?></td>
                                            <td><?php echo $data->nama_kegiatan; ?></td>
                                            <td><?php echo $data->nama_kro; ?></td>
                                            <td><?php echo $data->nama_ro; ?></td>
                                            <td><?php echo $data->nama_komponen; ?> <?php if($data->sarana): ?>
                                                (<?= $data->sarana ?>)
                                            <?php endif; ?></td>
                                            <td><?php echo $data->target_23; ?></td>
                                            <td><?php echo $data->target_24; ?></td>
                                            <td><?php echo $data->target_25; ?></td>
                                            <td><?php echo $data->target_26; ?></td>
                                            <td><?php echo $data->nama_satuan; ?></td>
                                            <td><?php echo $data->nama_lokus; ?></td>
                                            <td><?php echo $data->nama_pembiayaan; ?></td>
                                            <td><?php echo "Rp " . number_format("$data->pembiayaan_23", 2, ",", "."); ?></td>
                                            <td><?php echo "Rp " . number_format("$data->pembiayaan_24", 2, ",", "."); ?></td>
                                            <td><?php echo "Rp " . number_format("$data->pembiayaan_25", 2, ",", "."); ?></td>
                                            <td><?php echo "Rp " . number_format("$data->pembiayaan_26", 2, ",", "."); ?></td>
                                            <td style=" text-align: center; vertical-align: middle;">
                                                <?php if ($data->tor != NULL) { ?>
                                                    <a href="<?php echo base_url(); ?>usulan_2023/download_tor/<?php echo $data->id; ?>">Download TOR</a>
                                                <?php } else { ?>
                                                    -
                                                <?php } ?>
                                            </td>
                                            <td style=" text-align: center; vertical-align: middle;">
                                                <?php if ($data->rab != NULL) { ?>
                                                    <a href="<?php echo base_url(); ?>usulan_2023/download_rab/<?php echo $data->id; ?>">Download RAB</a>
                                                <?php } else { ?>
                                                    -
                                                <?php } ?>
                                            </td>
                                            <td><?= date('d M Y, H:i', strtotime($data->last_updated)); ?></td>
                                            <td style="text-align: center;">
                                                <?php
                                                $deleteUrl = base_url();
                                                $deleteUrl.= sprintf("usulan_2023/hapus_rincian/%s?id_usulan=%s", $data->id, $data->id_usulan);
                                                echo anchor(site_url('usulan_2023/detail_rincian/' . $data->id), '<i class="fal fa-eye" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Detail"></i>', 'class="btn btn-secondary btn-xs waves-effect waves-themed"');
                                                echo ' ';
                                             //   echo anchor(site_url('usulan_2023/edit_rincian/' . $data->id), '<i class="fal fa-pencil" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Edit"></i>', 'class="btn btn-warning btn-xs waves-effect waves-themed"');
                                             //   echo ' ';
                                             //   echo
                                             //   '<button type="button" class="btn btn-danger btn-xs waves-effect waves-themed" data-toggle="modal" data-target="#default-example-modal-sm' . $data->id . '"><i class="fal fa-trash" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Hapus"></i></button>
                                             //       <div class="modal fade" id="default-example-modal-sm' . $data->id . '" tabindex="-1" role="dialog" aria-hidden="true">
                                             //           <div class="modal-dialog modal-sm" role="document">
                                             //	             <div class="modal-content">
                                             //                   <div class="modal-header bg-info">
                                             //                       <h5 class="modal-title">INFO!</h5>
                                             //                       <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                             //                           <span aria-hidden="true"><i class="fal fa-times"></i></span>
                                             //                       </button>
                                             //                   </div>
                                             //                  <div class="modal-body">
                                             //                       <p>Apakah Anda Yakin Ingin Menghapus?</p>
                                             //                   </div>
                                             //                   <div class="modal-footer">
                                             //                       <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>' .
                                             //       anchor($deleteUrl, 'Ya, Hapus', 'class="btn btn-warning"');
                                             //   '</div>
                                             //               </div>
                                             //          </div>
                                             //       </div>';
                                                ?>
                                            </td>
                                        </tr>
                                <?php }
                                } ?>
                            </tbody>
                        </table>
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
        $('#rincian').DataTable({
            "sScrollY": "600",
            "sScrollX": "100%",
            "sScrollXInner": "100%",
            "bScrollCollapse": true,
        });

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