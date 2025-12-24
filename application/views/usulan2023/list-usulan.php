<style>
    .dataTables_wrapper .dataTables_filter{
        float: right;
    }
    .dataTables_wrapper .dataTables_length{
        float: left;
    }
</style>
<main id="js-page-content" role="main" class="page-content">
    <style>
        td.dt-center {
            text-align: center;
        }
    </style>
    <?php echo $this->session->userdata('message') <> '' ? $this->session->userdata('message') : ''; ?>

    <?php if ($role == 2) { ?>
        <div id="panel-1" class="panel">
            <div class="panel-hdr">
                <h2>Rekap Usulan Kegiatan 2023</h2>
                <div class="panel-toolbar">
                    <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                    <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                    <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                </div>
            </div>

            <!-- Filter Form -->
            <div class="panel-container show">
                <div class="panel-content">
                    <form id="form-filter">
                        <div class="row pb-2">
                            <div class="col-6">
                                <select class="form-control" id="program" name="program" onChange="getKegiatan(this.value)">
                                    <option value='0'>-- Pilih Program --</option>
                                    <?php foreach ($list_program as $data) { ?>
                                        <option value='<?= $data['no_program'] ?>'>
                                            <?= $data['kode_program'] ?>-<?= $data['nama_program'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <select class="form-control" id="kegiatan" name="kegiatan" onChange="getKRO(this.value)">
                                    <option value='0'>-- Pilih Kegiatan --</option>
                                </select>
                            </div>
                        </div>
                        <div class="row pb-2">
                            <div class="col-6">
                                <select class="form-control" id="kro" name="kro" onChange="getRO(this.value)">
                                    <option value='0'>-- Pilih KRO --</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <select class="form-control" id="ro" name="ro" onChange="getKomponen(this.value)">
                                    <option value='0'>-- Pilih RO --</option>
                                </select>
                            </div>
                        </div>
                        <div class="row pb-2">
                            <div class="col-12">
                                <select class="form-control" id="komponen" name="komponen">
                                    <option value='0'>-- Pilih Komponen --</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <button type="button" id="btn-filter" class="btn btn-block btn-primary">Filter Data Rekap</button>
                            </div>
                            <div class="col-6">
                                <button type="button" id="btn-reset" class="btn btn-block btn-secondary">Hapus Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel Rekap -->
            <div class="panel-container show">
                <div class="panel-content">
                    <table id="rekap" class="table table-bordered table-striped">
                        <thead class="thead-themed">
                            <tr>
                                <th style="text-align:center; vertical-align:middle;">Kode</th>
                                <th style="text-align:center; vertical-align:middle;">Program/Kegiatan/KRO/RO/Komponen</th>
                                <th style="text-align:center; vertical-align:middle;">Total</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    <?php } ?>


    <div id="panel-1" class="panel">
        <div class="panel-hdr">
            <h2>KELOLA DATA USULAN</h2>
            <div class="panel-toolbar">
                <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
            </div>
        </div>
        <div class="panel-container show">
            <div class="panel-content">
                <div class="row">
                    <div class="col-md-6">
                        <?php
                        if ($role == 4) {
                            if ($akses == 'y') {
                                if (count($data_usulan) == 0) {
                                    echo anchor(site_url('usulan_2023/create'), '<i class="fal fa-plus-square" aria-hidden="true"></i> Tambah Data', 'class="btn btn-primary btn-sm waves-effect waves-themed"');
                                } else {
                                    echo '
                                                <button type="button" class="btn btn-primary btn-sm waves-effect waves-themed" data-toggle="modal" data-target="#modal-akses">
                                                    <i class="fal fa-plus-square" aria-hidden="true"></i> Tambah Data
                                                </button>
                                                <div class="modal fade" id="modal-akses" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-warning">
                                                                <h5 class="modal-title" id="exampleModalLabel">Info Pengusulan Data</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <h3 class="text-center"><strong>Anda telah membuat usulan sebelumnya. Silahkan hapus usulan sebelumnya terlebih dahulu jika ingin menambah data baru.</strong></h3>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Ok</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            ';
                                }
                            } else {
                                echo '
                                            <button type="button" class="btn btn-primary btn-sm waves-effect waves-themed" data-toggle="modal" data-target="#modal-akses">
                                                <i class="fal fa-plus-square" aria-hidden="true"></i> Tambah Data
                                            </button>
                                            <div class="modal fade" id="modal-akses" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-warning">
                                                            <h5 class="modal-title" id="exampleModalLabel">Info Pengusulan Data</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <h3 class="text-center"><strong>Masa Penginputan Data Usulan Belum Bisa Diakses.</strong></h3>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Ok</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        ';
                            }
                        }
                        ?>

                        <?php if ($role == 2) {
                            if ($akses == 'y') {
                                echo anchor(site_url('usulan_2023/change_akses/1'), '<i class="fal fa-lock" aria-hidden="true"></i> Tutup Akses', 'class="btn btn-danger btn-sm waves-effect waves-themed"');
                            } else {
                                echo anchor(site_url('usulan_2023/change_akses/2'), '<i class="fal fa-unlock-alt" aria-hidden="true"></i> Buka Akses', 'class="btn btn-success btn-sm waves-effect waves-themed"');
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel-container show">
            <div class="panel-content">
                <table id="usulan" class="table table-bordered table-striped">
                    <thead class="thead-themed">
                        <tr>
                            <th style="text-align:center; vertical-align:middle;">Kode Satker</th>
                            <th style="text-align:center; vertical-align:middle;">Satker</th>
                            <th style="text-align:center; vertical-align:middle;">No. Surat</th>
                            <th style="text-align:center; vertical-align:middle;">Tgl Surat</th>
                            <th style="text-align:center; vertical-align:middle;">Total Usulan Kegiatan Tahun 2023</th>
                            <th style="text-align:center; vertical-align:middle;">Perihal Surat</th>
                            <th style="text-align:center; vertical-align:middle;">Status</th>
                            <th style="text-align:center; vertical-align:middle;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($data_usulan) > 0) {
                            foreach ($data_usulan as $data) { ?>
                                <tr>
                                    <td style="text-align:center; vertical-align:middle;"><?php echo $data->kode_satker ?></td>
                                    <td style="text-align:center; vertical-align:middle;"><?php echo $data->satker ?></td>
                                    <td style="text-align:center; vertical-align:middle;"><?php echo $data->no_surat ?></td>
                                    <td style="text-align:center; vertical-align:middle;"><?= date('d M Y', strtotime($data->tgl_surat)) ?></td>
                                    <td style="text-align:center; vertical-align:middle;"><?= ($data->total_rincian != null || $data->total_rincian != 0) ? "Rp " . number_format("$data->total_rincian", 2, ",", ".") : "Rp. 0,00"; ?></td>
                                    <td style="text-align:center; vertical-align:middle;"><?php echo $data->asal_surat ?></td>
                                    <td style="text-align:center; vertical-align:middle;">
                                        <?php if ($data->status == 0) { ?>
                                            <span class="badge badge-secondary">Belum Terkirim</span>
                                        <?php } else if ($data->status == 1) { ?>
                                            <span class="badge badge-primary">Terkirim, Butuh Konfirmasi</span>
                                        <?php } else if ($data->status == 2) { ?>
                                            <span class="badge badge-warning" type="button" data-toggle="modal" data-target="#lihat-catatan">Lihat Catatan</span>
                                            <div class="modal fade" id="lihat-catatan" tabindex="-1" role="dialog" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Catatan Admin</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <textarea class="form-control" id="catatan" name="catatan" rows="3" readonly><?= $data->catatan_admin ?></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } else if ($data->status == 3) { ?>
                                            <span class="badge badge-success">Telah Verifikasi</span>
                                        <?php } ?>
                                    </td>
                                    <td style="text-align:center; vertical-align:middle; width:300px;">
                                        <?php
                                        if ($role == 2) {
                                            if ($data->status != 3 && $data->status != 2) {
                                                echo '
                                                            <button type="button" class="btn btn-outline-info btn-xs waves-effect waves-themed" data-toggle="modal" data-target="#modal-catatan">Kembalikan</button>
                                                            <div class="modal fade" id="modal-catatan" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header bg-primary">
                                                                            <h5 class="modal-title" id="exampleModalLabel">Catatan Untuk Satker</h5>
                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>
                                                                        <form action="' . site_url("usulan_2023/set_catatan/" . $data->id) . '" method="POST" autocomplete="off">
                                                                            <div class="modal-body">
                                                                                <div class="form-group">
                                                                                    <label for="catatan"><strong>Catatan</strong></label>
                                                                                    <textarea class="form-control" id="catatan" name="catatan" rows="3"></textarea>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                                <button type="submit" class="btn btn-warning waves-effect waves-themed">Update</button> 
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        ';
                                                echo ' ';
                                            } ?>

                                            <?php if ($data->total_rincian > 0) { ?>
                                                <a href="<?php echo site_url('usulan_2023/download_rincian/') . $data->id ?>" class="btn btn-secondary btn-xs waves-effect waves-themed" target="blank">
                                                    <i class="fal fa-print" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Download"></i>
                                                </a>

                                        <?php }
                                        }
                                        echo ' ';
                                        echo anchor(site_url('usulan_2023/rincian/' . $data->id), '<i class="fal fa-file" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Rincian"></i>', 'class="btn btn-success btn-xs waves-effect waves-themed"');
                                        echo ' ';
                                        if ($role == 4) {
                                            if ($data->status == 0 || $data->status == 2) {
                                                echo anchor(site_url('usulan_2023/kirim/' . $data->id), '<i class="fal fa-paper-plane" aria-hidden="true"></i> Kirim', 'class="btn btn-outline-danger btn-xs waves-effect waves-themed"');
                                                echo ' ';
                                            }

                                            if ($data->status != 3) {
                                               // echo anchor(site_url('usulan_2023/update/' . $data->id), '<i class="fal fa-pencil" aria-hidden="true"></i>', 'class="btn btn-warning btn-xs waves-effect waves-themed"');
                                              //  echo ' ';
                                            }
                                        }

                                        echo anchor(site_url('usulan_2023/read/' . $data->id), '<i class="fal fa-eye" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Detail"></i>', 'class="btn btn-info btn-xs waves-effect waves-themed"');
                                        echo ' ';
                                    //    echo '
                                    //        <button type="button" class="btn btn-danger btn-xs waves-effect waves-themed" data-toggle="modal" data-target="#default-example-modal-sm' . $data->id . '"><i class="fal fa-trash" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Hapus"></i></button>
                                    //        <div class="modal fade" id="default-example-modal-sm' . $data->id . '" tabindex="-1" role="dialog" aria-hidden="true">
                                      //          <div class="modal-dialog modal-sm" role="document">
                                        //            <div class="modal-content">
                                          //              <div class="modal-header bg-info">
                                            //                <h5 class="modal-title">INFO!</h5>
                                              //              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                //                <span aria-hidden="true"><i class="fal fa-times"></i></span>
                                                  //          </button>
                                                    //    </div>
                                                    //<div class="modal-body">
                                                 //       <p>Apakah Anda Yakin Ingin Menghapus Data Ini?</p>
                                                 //   </div>
                                                 //   <div class="modal-footer">
                                                   //     <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                 //           <a href="' . site_url('usulan_2023/delete/' . $data->id) . '" class="btn btn-primary">Ya, Hapus</a>
                                               //         </div>
                                             //       </div>
                                           //     </div>
                                         //   </div>
                                         //   ';
                                        ?>
                                    </td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="7" align="center">No data available.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if ($role == 2) { ?>
        <div id="panel-1" class="panel">
            <div class="panel-hdr">
                <h2>Cetak Rekap Usulan Kegiatan 2023</h2>
                <div class="panel-toolbar">
                    <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                    <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                    <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                </div>
            </div>

            <!-- Filter Form -->
            <div class="panel-container show">
                <div class="panel-content">
                    <form id="form-filter-cetak">
                        <div class="row pb-2">
                            <div class="col-12">
                                <select class="form-control" id="opsi" name="opsi" onchange="cekOpsiCetak(this.value)">
                                    <option value='0'>-- Pilih Opsi --</option>
                                    <option value='1'>Nasional</option>
                                    <option value='2'>Satuan Kerja</option>
                                </select>
                            </div>
                        </div>
                        <div class="row pb-2" id="satkerOpt" style="display: none;">
                            <div class="col-12">
                                <select class="form-control" id="satker" name="satker" onchange="cekKodeSatker(this.value)">
                                    <option value='0'>-- Pilih Satker --</option>
                                    <?php foreach ($list_satker as $data) { ?>
                                        <option value='<?= $data['kode_satker'] ?>'>
                                            <?= $data['kode_satker'] ?> - <?= $data['nama'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </form>
                    <div class="panel-footer p-3 float-right">
                        <div class="row">
                            <div class="col-12">
                                <a href="" class="btn btn-outline-success" target="blank">
                                    <i class="fal fa-file-excel" aria-hidden="true"></i> Download Excel
                                </a>
                                <a id="linkCetakRekap" href="#" class="btn btn-outline-danger" target="">
                                    <i class="fal fa-file-pdf" aria-hidden="true"></i> Download PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="panel-1" class="panel">
            <div class="panel-hdr">
                <h2>Cetak Rincian Usulan Alkes 2023</h2>
                <div class="panel-toolbar">
                    <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                    <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                    <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                </div>
            </div>

            <!-- Filter Form -->
            <div class="panel-container show">
                <div class="panel-content">
                    <form id="form-filter-cetak-alkes">
                        <div class="row pb-2">
                            <div class="col-12">
                                <select class="form-control" id="opsi-alkes" name="opsi" onchange="cekOpsiCetakAlkes(this.value)">
                                    <option value='0'>-- Pilih Opsi --</option>
                                    <option value='1'>Nasional</option>
                                    <option value='2'>Satuan Kerja</option>
                                </select>
                            </div>
                        </div>
                        <div class="row pb-2" id="satkerOptAlkes" style="display: none;">
                            <div class="col-12">
                                <select class="form-control" id="satkerAlkes" name="satker" onchange="cekKodeSatkerAlkes(this.value)">
                                    <option value='0'>-- Pilih Satker --</option>
                                    <?php foreach ($list_satker as $data) { ?>
                                        <option value='<?= $data['kode_satker'] ?>'>
                                            <?= $data['kode_satker'] ?> - <?= $data['nama'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </form>
                    <div class="panel-footer p-3 float-right">
                        <div class="row">
                            <div class="col-12">
                                <a href="" class="btn btn-outline-success" target="blank">
                                    <i class="fal fa-file-excel" aria-hidden="true"></i> Download Excel
                                </a>
                                <a id="linkCetakRekapAlkes" href="#" class="btn btn-outline-danger" target="">
                                    <i class="fal fa-file-pdf" aria-hidden="true"></i> Download PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</main>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/vendors.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/app.bundle.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/responsive.bootstrap4.min.js"></script>
<script>
    var urlCetakRekap = "<?= site_url('usulan_2023/download_rekap') ?>"
    var urlCetakRincianUsulanAlkes = "<?= site_url('usulan_2023/download_rincian_usulan_alkes') ?>"

    function getKegiatan(id) {
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'usulan_2023/get_kegiatan_option/' ?>" + id,
            success: function(result) {
                var res = JSON.parse(result)
                // console.log(res)
                $("#kegiatan").empty()
                $("#kegiatan").append("<option value='0'>-- Pilih Kegiatan --</option>")

                for (var i = 0; i < res.length; i++) {
                    $("#kegiatan").append(`<option value='${res[i].no_kegiatan}'> ${res[i].kode_kegiatan} - ${res[i].nama_kegiatan} </option>`)
                }
            }
        })
    }

    function getKRO(id) {
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'usulan_2023/get_kro_option/' ?>" + id,
            success: function(result) {
                var res = JSON.parse(result)
                // console.log(res)
                $("#kro").empty()
                $("#kro").append("<option value='0'>-- Pilih KRO --</option>")

                for (var i = 0; i < res.length; i++) {
                    $("#kro").append(`<option value='${res[i].no_kro}'> ${res[i].kode_kro} - ${res[i].nama_kro} </option>`)
                }
            }
        })
    }

    function getRO(id) {
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'usulan_2023/get_ro_option/' ?>" + id,
            success: function(result) {
                var res = JSON.parse(result)
                // console.log(res)
                $("#ro").empty()
                $("#ro").append("<option value='0'>-- Pilih RO --</option>")

                for (var i = 0; i < res.length; i++) {
                    $("#ro").append(`<option value='${res[i].no_ro}'> ${res[i].kode_ro} - ${res[i].nama_ro} </option>`)
                }
            }
        })
    }

    function getKomponen(id) {
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'usulan_2023/get_komponen_option/' ?>" + id,
            success: function(result) {
                var res = JSON.parse(result)
                // console.log(res)
                $("#komponen").empty()
                $("#komponen").append("<option value='0'>-- Pilih Komponen --</option>")

                for (var i = 0; i < res.length; i++) {
                    $("#komponen").append(`<option value='${res[i].no_komponen}'> ${res[i].kode_komponen} - ${res[i].nama_komponen} </option>`)
                }
            }
        })
    }

    function cekOpsiCetak(id) {
        if (id == 2) {
            $('#satkerOpt').show()
        } else if (id == 1) {
            $('#satkerOpt').hide()
            $('#linkCetakRekap').attr("href", urlCetakRekap)
            $('#linkCetakRekap').attr("target", "blank")
        } else {
            $('#satkerOpt').hide()
        }
    }

    function cekKodeSatker(kode_satker) {
        if (kode_satker != 0) {
            $('#linkCetakRekap').attr("href", urlCetakRekap + '/' + kode_satker)
            $('#linkCetakRekap').attr("target", "blank")
        }
    }

    function cekOpsiCetakAlkes(id) {
        if (id == 2) {
            $('#satkerOptAlkes').show()
        } else if (id == 1) {
            $('#satkerOptAlkes').hide()
            $('#linkCetakRekapAlkes').attr("href", urlCetakRincianUsulanAlkes)
            $('#linkCetakRekapAlkes').attr("target", "blank")
        } else {
            $('#satkerOptAlkes').hide()
        }
    }

    function cekKodeSatkerAlkes(kode_satker) {
        if (kode_satker != 0) {
            $('#linkCetakRekapAlkes').attr("href", urlCetakRekap + '/' + kode_satker)
            $('#linkCetakRekapAlkes').attr("target", "blank")
        }
    }

    $(document).ready(function() {
        let visibleTarget;
        var base_url = "<?= base_url() ?>"
        var table;

        filterRekap();

        <?php if ($role == 2) { ?>
            visibleTarget = [2, 3]
        <?php } else if ($role == 4) { ?>
            visibleTarget = [4]
        <?php } ?>

        function filterRekap(program = 0, kegiatan = 0, kro = 0, ro = 0, komponen = 0) {
            table = $('#rekap').DataTable({
                "order": [],
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Maaf, tidak ada data yang ditemukan",
                    "processing": "Sedang mengambil data...",
                    "paginate": {
                        "sPrevious": "<",
                        "sNext": ">"
                    }
                },
                "searching": false,
                "info": false,
                "scrollX": true,
                "scrollXInner": "100%",
                "scrollCollapse": true,
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": base_url + 'usulan_2023/get_rekap_data',
                    "type": "POST",
                    "data": {
                        program: program,
                        kegiatan: kegiatan,
                        kro: kro,
                        ro: ro,
                        komponen: komponen
                    },
                    error: function(xhr, ajaxOptions, thrownError) {
                        console.log(xhr.status);
                        console.log(xhr.responseText);
                        console.log(thrownError);
                    },
                },
                "deferRender": true,
                "columnDefs": [{
                    "className": "dt-center",
                    "targets": "_all"
                }]
            });
        }

        $('#btn-filter').click(function() {
            var program = $('#program').val()
            var kegiatan = $('#kegiatan').val()
            var kro = $('#kro').val()
            var ro = $('#ro').val()
            var komponen = $('#komponen').val()

            if (program != 0 || kegiatan != 0 || kro != 0 || ro != 0 || komponen != 0) {
                $('#rekap').DataTable().destroy();
                filterRekap(program, kegiatan, kro, ro, komponen)
            }
        });

        $('#btn-reset').click(function() {
            $('#form-filter')[0].reset()
            // table.ajax.reload()
            $('#rekap').DataTable().destroy();
            filterRekap()
        });

        $('#close-access').click(function() {
            $.ajax({
                url: "<?= base_url() . 'usulan_2023/change_akses' ?>",
                method: "POST",
                data: {
                    akses: 'n'
                },
                async: true,
                success: function(data) {},
                error: function(xhr, ajaxOptions, thrownError) {
                    console.log(xhr.status);
                    console.log(xhr.responseText);
                    console.log(thrownError);
                },
            })
        })

        $('#usulan').DataTable({
            "responsive": true,
            "autoWidth": false,
            columnDefs: [{
                targets: visibleTarget,
                visible: false,
                searchable: false,
                orderable: false
            }, {
                targets: 7,
                orderable: false
            }]
        });

        $('#program').change(function() {
            $('#kegiatan').val(0)
            $('#kro').val(0)
            $('#ro').val(0)
            $('#komponen').val(0)
        })

        $('#kegiatan').change(function() {
            $('#kro').val(0)
            $('#ro').val(0)
            $('#komponen').val(0)
        })

        $('#kro').change(function() {
            $('#ro').val(0)
            $('#komponen').val(0)
        })

        $('#ro').change(function() {
            $('#komponen').val(0)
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