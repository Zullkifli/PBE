<style>
    .dataTables_wrapper .dataTables_filter {
        float: right;
    }

    .dataTables_wrapper .dataTables_length {
        float: left;
    }

    td.dt-center {
        text-align: center;
    }
</style>
<main id="js-page-content" role="main" class="page-content">
    <div id="panel-1" class="panel">
        <div class="panel-hdr">
            <h2>Rekap Data Realisasi</h2>
            <div class="panel-toolbar">
                <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
            </div>
        </div>

        <div class="panel-container show">
            <div class="panel-content">
                <table id="rekap" class="table table-bordered table-striped">
                    <thead class="thead-themed">
                        <tr>
                            <th style="text-align:center; vertical-align:middle;">No</th>
                            <th style="text-align:center; vertical-align:middle;">Kode Satker</th>
                            <th style="text-align:center; vertical-align:middle;">Nama Satker</th>
                            <th style="text-align:center; vertical-align:middle;">Rata-rata<br>Persentase Output</th>
                            <th style="text-align:center; vertical-align:middle;">Rata-rata<br>Persentase Anggaran</th>
                            <th style="text-align:center; vertical-align:middle;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($data_realisasi) > 0) {
                            $i = 1;
                            foreach ($data_realisasi as $data) { ?>
                            <tr>
                                <td style="text-align:center; vertical-align:middle;"><?= $i++ ?></td>
                                <td style="text-align:center; vertical-align:middle;"><?= $data->kode_satker ?></td>
                                <td style="text-align:center; vertical-align:middle;"><?= $data->nama_satker ?></td>
                                <td style="text-align:center; vertical-align:middle;">
                                    <?php
                                        $persentase_output = $this->RealisasiModel->get_avg_output($data->kode_satker);

                                        echo number_format($persentase_output->avg, 2, ',', '') . '%';
                                    ?>
                                </td>
                                <td style="text-align:center; vertical-align:middle;">
                                    <?php
                                        $persentase_anggaran = $this->RealisasiModel->get_avg_anggaran($data->kode_satker);

                                        echo number_format($persentase_anggaran->avg, 2, ',', '') . '%';
                                    ?>
                                </td>
                                <td style="text-align:center; vertical-align:middle;"><a href="<?= base_url('realisasi/detail/' . $data->kode_satker) ?>" class="btn btn-sm btn-primary"><i class="fal fa-eye"></i> Detail</a></td>
                            </tr>
                        <?php 
                            }
                        }?>
                    </tbody>
                </table>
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
    $(document).ready(function(){
        $('#rekap').DataTable({
            "sScrollY": "600",
            "sScrollX": "100%",
            "sScrollXInner": "100%",
            "bScrollCollapse": true,
        });
    })
</script>