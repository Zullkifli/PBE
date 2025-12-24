<main id="js-page-content" role="main" class="page-content">
    <div class="row">
        <div class="col-xl-12">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2><?= ($button == 'Update') ? 'UPDATE' : 'TAMBAH'; ?> DATA RINCIAN</h2>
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
                                    <th width="20%" style="vertical-align:middle;">Program</th>
                                    <td>
                                        <select class="form-control" id="program" name="program" onChange="getKegiatan(this.value)" required>
                                            <option value='0'>-- Pilih Program --</option>
                                            <?php foreach ($list_program as $data) { ?>
                                                <option value='<?= $data['no_program'] ?>'>
                                                    <?= $data['kode_program'] ?>-<?= $data['nama_program'] ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Kegiatan</th>
                                    <td>
                                        <select class="form-control" id="kegiatan" name="kegiatan" onChange="getKRO(this.value)" required>
                                            <option value=''>-- Pilih Kegiatan --</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">KRO</th>
                                    <td>
                                        <select class="form-control" id="kro" name="kro" onChange="getRO(this.value)" required>
                                            <option value=''>-- Pilih KRO --</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">RO</th>
                                    <td>
                                        <select class="form-control" id="ro" name="ro" onChange="getKomponen(this.value)" required>
                                            <option value=''>-- Pilih RO --</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Komponen</th>
                                    <td>
                                        <select class="form-control" id="komponen" name="komponen" required>
                                            <option value=''>-- Pilih Komponen --</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr id="alkes" style="display: none;">
                                    <th width="20%" style="vertical-align:middle;">Alat Kesehatan</th>
                                    <td>
                                        <?php if ($button == 'Update') : ?>
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#modal_alkes">Ubah Data</button>
                                        <?php else : ?>
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#modal_pilih_sarana">Pilih</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr id="perkantoran" style="display: none;">
                                    <th width="20%" style="vertical-align:middle;">Layanan Perkantoran</th>
                                    <td>
                                        <?php if ($button == 'Update') : ?>
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#modal_perkantoran">Ubah Data</button>
                                        <?php else : ?>
                                            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#modal_pilih_perkantoran">Pilih</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Satuan</th>
                                    <td>
                                        <select class="form-control" id="satuan" name="satuan" required>
                                            <option value=''>-- Pilih Satuan --</option>
                                            <?php foreach ($list_satuan as $data) { ?>
                                                <option value='<?= $data['no_satuan'] ?>' <?= ($satuan == $data['no_satuan']) ? 'selected' : ''; ?>> <?= $data['nama_satuan'] ?> </option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Sumber Dana</th>
                                    <td>
                                        <select class="form-control" id="pembiayaan" name="pembiayaan" required>
                                            <option value=''>-- Pilih Sumber Dana --</option>
                                            <?php foreach ($list_pembiayaan as $data) { ?>
                                                <option value='<?= $data['no_pembiayaan'] ?>' <?= ($pembiayaan == $data['no_pembiayaan']) ? 'selected' : ''; ?>> <?= $data['nama_pembiayaan'] ?> </option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Lokasi</th>
                                    <td>
                                        <select class="form-control" id="lokus" name="lokus" required>
                                            <option value=''>-- Pilih Lokasi --</option>
                                            <?php foreach ($list_lokus as $data) { ?>
                                                <option value='<?= $data['no_lokus'] ?>' <?= ($lokus == $data['no_lokus']) ? 'selected' : ''; ?>> <?= $data['nama_lokus'] ?> </option>
                                            <?php } ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">TOR(.pdf, Max. 2mb)</th>
                                    <td>
                                        <?php $torRequired = ''; if ($tor != NULL): $torRequired = ''; ?>
                                            <?php // echo 'Please delete an existing file if you want to change it. <br>';
                                            // echo anchor(site_url('usulan_2023/delete_tor/' . $id), '<i class="fal fa-trash" aria-hidden="true"></i> Delete', 'class="btn btn-danger waves-effect waves-themed deleted-file"'); ?>
                                            File TOR saat ini: <a href="<?= base_url('upload_usulan_2023/tor/' . $tor) ?>" target="_blank"><?= $tor ?></a> <br>                                
                                        <?php endif; ?>
                                        <input type="file" class="form-control" name="tor" id="tor" placeholder="TOR" <?= $torRequired ?>/>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">RAB(.pdf, Max. 2mb)</th>
                                    <td>
                                        <?php $rabRequired = ''; if ($rab != NULL): $rabRequired = ''; ?>
                                            <?php // echo 'Please delete an existing file if you want to change it. <br>';
                                            // echo anchor(site_url('usulan_2023/delete_tor/' . $id), '<i class="fal fa-trash" aria-hidden="true"></i> Delete', 'class="btn btn-danger waves-effect waves-themed deleted-file"'); ?>
                                            File RAB saat ini: <a href="<?= base_url('upload_usulan_2023/rab/' . $rab) ?>" target="_blank"><?= $rab ?></a> <br>                                
                                        <?php endif; ?>
                                        <input type="file" class="form-control" name="rab" id="rab" placeholder="RAB" <?= $rabRequired ?>/>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Target</th>
                                    <td>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="20231">2023</span>
                                                    </div>
                                                    <input type="text" class="form-control" aria-label="2023" aria-describedby="20231" id="target_23" name="target_23" value="<?= $target_23 ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="20241">2024</span>
                                                    </div>
                                                    <input type="text" class="form-control" aria-label="2024" aria-describedby="20241" id="target_24" name="target_24" value="<?= $target_24 ?>">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="20251">2025</span>
                                                    </div>
                                                    <input type="text" class="form-control" aria-label="2025" aria-describedby="20251" id="target_25" name="target_25" value="<?= $target_25 ?>">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="20261">2026</span>
                                                    </div>
                                                    <input type="text" class="form-control" aria-label="2026" aria-describedby="20261" id="target_26" name="target_26" value="<?= $target_26 ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Alokasi Anggaran (Ribuan)</th>
                                    <td>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="20232">2023</span>
                                                    </div>
                                                    <input type="text" class="form-control rupiah" aria-label="2023" aria-describedby="20232" id="pembiayaan_23" name="pembiayaan_23" value="<?= $pembiayaan_23 ?>" onkeyup="toRupiah(this)" required>
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="20242">2024</span>
                                                    </div>
                                                    <input type="text" class="form-control rupiah" aria-label="2024" aria-describedby="20242" id="pembiayaan_24" name="pembiayaan_24" value="<?= $pembiayaan_24 ?>" onkeyup="toRupiah(this)">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="20252">2025</span>
                                                    </div>
                                                    <input type="text" class="form-control rupiah" aria-label="2025" aria-describedby="20252" id="pembiayaan_25" name="pembiayaan_25" value="<?= $pembiayaan_25 ?>" onkeyup="toRupiah(this)">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="20262">2026</span>
                                                    </div>
                                                    <input type="text" class="form-control rupiah" aria-label="2026" aria-describedby="20262" id="pembiayaan_26" name="pembiayaan_26" value="<?= $pembiayaan_26 ?>" onkeyup="toRupiah(this)">
                                                </div>
                                            </div>
                                        </div>
                                <tr>
                                    <th width='200' style="vertical-align:middle;">Justifikasi<?php echo form_error('justifikasi_baru') ?></th>
                                    <td colspan="3"><input type="text" class="form-control" name="justifikasi_baru" id="justifikasi_baru" placeholder="Justifikasi" value="<?php echo $justifikasi_baru; ?>" /></td>
                                </tr>
                                <tr>
                                    <td colspan="2" align="right">
                                        <?php if ($button == 'Update') { ?>
                                            <input type="hidden" name="id" id="id" value="<?= $id ?>">
                                        <?php } ?>
                                        <input type="hidden" name="id_usulan" value="<?= $id_usulan ?>">
                                        <button type="submit" class="btn btn-warning waves-effect waves-themed"><i class="fal fa-save"></i> <?php echo $button ?></button>
                                        <input type="hidden" name="sarana" value="">
                                        <a href="<?php echo site_url('usulan_2023/rincian/' . $id_usulan) ?>" class="btn btn-info waves-effect waves-themed"><i class="fal fa-sign-out"></i> Kembali</a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Modal Form Data Alat Kesehatan -->
                            <div class="modal fade" id="modal_alkes" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Data Alat Kesehatan</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: center;">Nama Alat Kesehatan</th>
                                                        <th style="text-align: center;">Harga (Ribuan)</th>
                                                        <th style="text-align: center;">Volume</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="tbody_form_alkes"></tbody>
                                            </table>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" id="selected_alkes" class="btn btn-primary" data-dismiss="modal">Simpan</button>
                                            <?php if ($button == 'Update') : ?>
                                                <button type="button" class="btn btn-outline-warning" id="add_more_alkes">Tambah Alat Kesehatan</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
                                            <?php else : ?>
                                                <button type="button" class="btn btn-secondary" id="back_to_alkes">Kembali</button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Form Data Layanan Perkantoran -->
                            <div class="modal fade" id="modal_perkantoran" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Data Layanan Perkantoran</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-striped" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <td style="text-align: center;">Kode Layanan</td>
							                            <td style="text-align: center;">Nama Layanan</td>
                                                        <td style="text-align: center;">Alokasi Anggaran (Ribuan)</td>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                </thead>
                                                <tbody id="tbody_form_perkantoran"></tbody>
                                            </table>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" id="selected_layanan" class="btn btn-primary" data-dismiss="modal">Simpan</button>
                                            <?php if ($button == 'Update') : ?>
                                                <button type="button" class="btn btn-outline-warning" id="add_more_layanan">Tambah Layanan</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
                                            <?php else : ?>
                                                <button type="button" class="btn btn-secondary" id="back_to_perkantoran">Kembali</button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal Daftar Sarana -->
<div class="modal fade" id="modal_pilih_sarana" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Daftar Sarana Alat Kesehatan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table id="tabel_sarana" class="table table-bordered table-striped display" style="width:100%">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Kode</th>
                            <th>Nama Sarana</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($list_sarana_alkes as $data) { ?>
                            <tr data-nama-sarana="<?= $data->nama_rs_sarana ?>" onclick="setSarana(this)">
                                <td style="vertical-align: middle;"></td>
                                <td><?= $data->kode_rs_sarana ?></td>
                                <td style="vertical-align: middle;"> <?= $data->nama_rs_sarana ?> </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th></th>
                            <th>Kode</th>
                            <th>Nama Sarana</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="set_sarana">Pilih</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Daftar Layanan Perkantoran -->
<div class="modal fade" id="modal_pilih_perkantoran" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Daftar Layanan Perkantoran</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table id="tabel_perkantoran" class="table table-bordered table-striped display" style="width:100%">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Kode</th>
                            <th>Nama Layanan</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                        <tr>
                            <th></th>
                            <th>Kode</th>
                            <th>Nama Layanan</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="modal-footer">
                <?php if ($button == 'Update') : ?>
                    <button type="button" class="btn btn-primary" id="set_perkantoran_more">Pilih</button>
                    <button type="button" class="btn btn-secondary" id="back_to_layanan">Kembali</button>
                <?php else : ?>
                    <button type="button" class="btn btn-primary" id="set_perkantoran">Pilih</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Daftar Alat Kesehatan -->
<div class="modal fade" id="modal_pilih_alkes" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Daftar Alat Kesehatan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="tabel_alkes">
                    <table id="tabel_alkes_1" class="table table-bordered table-striped display" style="width:100%" style="display:none;">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Kode</th>
                                <th>Nama</th>
                            </tr>
                        </thead>
                        <tbody id="list_alkes_1"></tbody>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th>Kode</th>
                                <th>Nama</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div id="tabel_alkes_lainnya">
                    <table id="tabel_alkes_2" class="table table-bordered table-striped display" style="width:100%" style="display:none;">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Kode</th>
                                <th>Nama</th>
                            </tr>
                        </thead>
                        <tbody id="list_alkes"></tbody>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th>Kode</th>
                                <th>Nama</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <?php if ($button == 'Update') : ?>
                    <button type="button" class="btn btn-primary" id="set_alkes_more">Pilih</button>
                    <button type="button" class="btn btn-secondary" id="back_to_alkes">Kembali</button>
                <?php else : ?>
                    <button type="button" class="btn btn-primary" id="set_alkes">Pilih</button>
                    <button type="button" class="btn btn-secondary" id="back_to_sarana">Kembali</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/vendors.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/app.bundle.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.2.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/select/1.3.2/js/dataTables.select.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/responsive.bootstrap4.min.js"></script>

<script>
    var data_alkes_lainnya = null;
    var data_perkantoran = null;
    $(document).ready(() => {
        $(".rupiah").trigger('onkeyup');
    })
</script>

<?php if ($button == 'Update') { ?>
    <script>
        $(document).ready(function() {
            var id = $('#id').val();
            let tbody_perkantoran = ''
            let tbody_alkes = ''
            let new_alkes = ''
            let new_perkantoran = ''
            var more_alkes = ''
            var more_perkantoran = ''

            $('#set_alkes_more').click(function() {
                $('#modal_pilih_alkes').modal('hide')
                $('#modal_alkes').modal('show')

                more_alkes = $('#tabel_alkes_2').DataTable().rows({
                    selected: true
                }).data()

                if (more_alkes.length > 0) {
                    new_alkes += '<table class="table" style="width:100%">'
                    for (var i = 0; i < more_alkes.length; i++) {
                        new_alkes += `
                            <tr>
                                <input type="hidden" class="form-control" name="kode_alkes_lainnya[]" value="${more_alkes[i]['kode_alkes']}" readonly />
                                <td width="50%">
                                    <input type="text" class="form-control" name="nama_alkes_lainnya[]" value="${more_alkes[i]['nama_alkes']}" readonly />
                                </td>
                                <td width="25%">
                                    <input type="text" class="form-control rupiah" name="harga_alkes_lainnya[]" value="" onkeyup="toRupiah(this)" />
                                </td>
                                <td width="15%">
                                    <input type="text" class="form-control" name="qty_alkes_lainnya[]" value="" />
                                </td>
                                <td width="10%">
                                    <button class="btn btn-danger btn-sm" type="button" data-kode-alkes="${more_alkes[i]['kode_alkes']}" onclick="deleteAlkes(this)"><i class="fal fa-trash" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Hapus"></i></button>
                                </td>
                            </tr>
                        `
                    }

                    new_alkes += '</table>'

                    document.getElementById('more_alkes').innerHTML = new_alkes
                }
            })

            $('#set_perkantoran_more').click(function() {
                $('#modal_pilih_perkantoran').modal('hide')
                $('#modal_perkantoran').modal('show')

                more_perkantoran = $('#tabel_perkantoran').DataTable().rows({
                    selected: true
                }).data()

                // alert('set more')

                if (more_perkantoran.length > 0) {
                    new_perkantoran += '<table class="table" style="width:100%">'
                    for (var i = 0; i < more_perkantoran.length; i++) {
                        new_perkantoran += `
                            <tr>
                                <td width="15%">
                                    <input type="text" class="form-control" name="kode_layanan[]" value="${more_perkantoran[i]["kode"]}" readonly />
                                </td>
                                <td width="60%">
                                    <input type="text" class="form-control" name="nama_layanan[]" value="${more_perkantoran[i]["nama"]}" readonly />
                                </td>
                                <td width="15%">
                                    <input type="text" class="form-control rupiah" name="total[]" value="" onkeyup="toRupiah(this)" />
                                </td>
                                <td width="10%">
                                    <button class="btn btn-danger btn-sm" type="button" data-kode-perkantoran="${more_perkantoran[i]['kode']}" onclick="deletePerkantoran(this)"><i class="fal fa-trash" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Hapus"></i></button>
                                </td>
                            </tr>
                        `
                    }
                }

                document.getElementById('more_perkantoran').innerHTML = new_perkantoran
            })

            $.ajax({
                url: "<?= base_url() . 'usulan_2023/get_data_edit' ?>",
                method: "POST",
                data: {
                    id: id
                },
                async: true,
                success: function(data) {
                    var datas = JSON.parse(data)

                    $('#program').val(datas.program).change()
                    $('#kegiatan').val(datas.kegiatan).change(getKRO(datas.kegiatan))
                    $('#kro').val(datas.kro).change(getRO(datas.kro))
                    $('#ro').val(datas.ro).change(getKomponen(datas.ro))
                    $('#komponen').val(datas.komponen).change()

                    const alkes = JSON.parse(datas.alkes)
                    const alkes_lainnya = JSON.parse(datas.alkes_lainnya)
                    const perkantoran = JSON.parse(datas.perkantoran)

                    data_alkes_lainnya = alkes_lainnya

                    if (datas.kro == '2' && datas.ro == '3') {
                        if (datas.komponen == '6' || datas.komponen == '7' || datas.komponen == '8') {
                            $('#alkes').show()
                            if (alkes != null && alkes.length > 0) {
                                for (var i = 0; i < alkes.length; i++) {
                                    tbody_alkes += `
                                        <tr>
                                            <input type="hidden" class="form-control" name="kode_alkes[]" value="${alkes[i]['kode']}" readonly />
                                            <td width="60%">
                                                <input type="text" class="form-control" name="nama_alkes[]" value="${alkes[i]['nama']}" readonly />
                                            </td>
                                            <td width="25%">
                                                <input type="text" class="form-control" name="harga[]" value="${alkes[i]['harga']}" />
                                            </td>
                                            <td width="15%">
                                                <input type="text" class="form-control" name="qty[]" value="${alkes[i]['qty']}" />
                                            </td>
                                        </tr>
                                    `
                                }
                            } else {
                                tbody_alkes += `
                                    <tr>
                                        <td colspan="3" style="text-align: center;">Tidak ada alat kesehatan yang dipilih.</td>
                                    </tr>
                                `
                            }

                            if (alkes_lainnya != null && alkes_lainnya.length > 0) {
                                tbody_alkes += `
                                    <tr>
                                        <td colspan="3"></td>
                                    </tr>
                                    <tr>
                                        <th style="text-align: center;">Nama Alat Kesehatan (diluar standar)</th>
                                        <th style="text-align: center;">Harga (Ribuan)</th>
                                        <th style="text-align: center;">Volume</th>
                                        <th></th>
                                    </tr>
                                `

                                for (var i = 0; i < alkes_lainnya.length; i++) {
                                    tbody_alkes += `
                                        <tr>
                                            <input type="hidden" class="form-control" name="kode_alkes_lainnya[]" value="${alkes_lainnya[i]['kode']}" readonly />
                                            <td width="50%">
                                                <input type="text" class="form-control" name="nama_alkes_lainnya[]" value="${alkes_lainnya[i]['nama']}" readonly />
                                            </td>
                                            <td width="25%">
                                                <input type="text" class="form-control" name="harga_alkes_lainnya[]" value="${formatRupiah(alkes_lainnya[i]['harga'])}" />
                                            </td>
                                            <td width="15%">
                                                <input type="text" class="form-control" name="qty_alkes_lainnya[]" value="${alkes_lainnya[i]['qty']}" />
                                            </td>
                                            <td width="10%">
                                                <button class="btn btn-danger btn-sm" type="button" data-kode-alkes="${alkes_lainnya[i]['kode']}" onclick="deleteAlkes(this)"><i class="fal fa-trash" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Hapus"></i></button>
                                            </td>
                                        </tr>
                                    `
                                }
                            }

                            tbody_alkes += '<td id="more_alkes" colspan="4" class="p-0"></td>'

                            tbody_alkes += `
                                <tr>
                                    <td style="vertical-align:middle;" colspan="3">
                                        <div class="form-group row">
                                            <label for="justifikasi" class="col-sm-3 col-form-label"><strong>Upload Justifikasi</strong></label>
                                            <div class="col-sm-9">
                                                <input type="file" class="form-control" name="justifikasi" id="justifikasi" placeholder="Justifikasi"/>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            `

                            document.getElementById('tbody_form_alkes').innerHTML = tbody_alkes
                        }
                    }

                    // if (datas.kro == '2' && datas.ro == '3' && datas.komponen == '7') {
                    //     $('#alkes').show()
                    //     if (alkes != null && alkes.length > 0) {
                    //         for (var i = 0; i < alkes.length; i++) {
                    //             tbody_alkes += `
                    //                 <tr>
                    //                     <input type="hidden" class="form-control" name="kode_alkes[]" value="${alkes[i]['kode']}" readonly />
                    //                     <td width="60%">
                    //                         <input type="text" class="form-control" name="nama_alkes[]" value="${alkes[i]['nama']}" readonly />
                    //                     </td>
                    //                     <td width="25%">
                    //                         <input type="text" class="form-control" name="harga[]" value="${alkes[i]['harga']}" />
                    //                     </td>
                    //                     <td width="15%">
                    //                         <input type="text" class="form-control" name="qty[]" value="${alkes[i]['qty']}" />
                    //                     </td>
                    //                 </tr>
                    //             `
                    //         }
                    //     } else {
                    //         tbody_alkes += `
                    //             <tr>
                    //                 <td colspan="3" style="text-align: center;">Tidak ada alat kesehatan yang dipilih.</td>
                    //             </tr>
                    //         `
                    //     }

                    //     if (alkes_lainnya != null && alkes_lainnya.length > 0) {
                    //         tbody_alkes += `
                    //             <tr>
                    //                 <td colspan="3"></td>
                    //             </tr>
                    //             <tr>
                    //                 <th style="text-align: center;">Nama Alat Kesehatan (diluar standar)</th>
                    //                 <th style="text-align: center;">Harga (Ribuan)</th>
                    //                 <th style="text-align: center;">Volume</th>
                    //             </tr>
                    //         `

                    //         for (var i = 0; i < alkes_lainnya.length; i++) {
                    //             tbody_alkes += `
                    //                 <tr>
                    //                     <input type="hidden" class="form-control" name="kode_alkes_lainnya[]" value="${alkes_lainnya[i]['kode']}" readonly />
                    //                     <td width="60%">
                    //                         <input type="text" class="form-control" name="nama_alkes_lainnya[]" value="${alkes_lainnya[i]['nama']}" readonly />
                    //                     </td>
                    //                     <td width="25%">
                    //                         <input type="text" class="form-control" name="harga_alkes_lainnya[]" value="${alkes_lainnya[i]['harga']}" />
                    //                     </td>
                    //                     <td width="15%">
                    //                         <input type="text" class="form-control" name="qty_alkes_lainnya[]" value="${alkes_lainnya[i]['qty']}" />
                    //                     </td>
                    //                 </tr>
                    //             `
                    //         }
                    //     }

                    //     tbody_alkes += '<td id="more_alkes" colspan="3" class="p-0"></td>'

                    //     tbody_alkes += `
                    //         <tr>
                    //             <td style="vertical-align:middle;" colspan="3">
                    //                 <div class="form-group row">
                    //                     <label for="justifikasi" class="col-sm-3 col-form-label"><strong>Upload Justifikasi</strong></label>
                    //                     <div class="col-sm-9">
                    //                         <input type="file" class="form-control" name="justifikasi" id="justifikasi" placeholder="Justifikasi"/>
                    //                     </div>
                    //                 </div>
                    //             </td>
                    //         </tr>
                    //     `

                    //     document.getElementById('tbody_form_alkes').innerHTML = tbody_alkes
                    // }

                    if (datas.kro == '13' && datas.ro == '44' && datas.komponen == '119') {
                        $('#perkantoran').show()
                        $.ajax({
                            type: "POST",
                            url: "<?= base_url() . 'usulan_2023/get_perkantoran/' ?>" + datas.komponen,
                            success: function(result) {
                                var res = JSON.parse(result)
                                // console.log(res)
                                $('#tabel_perkantoran').DataTable().destroy();
                                $("#tabel_perkantoran").DataTable({
                                    data: res,
                                    columns: [{
                                        className: 'select-checkbox',
                                        orderable: false,
                                        data: null,
                                        defaultContent: ''
                                    }, {
                                        data: "kode"
                                    }, {
                                        data: "nama"
                                    }],
                                    select: {
                                        style: 'multi',
                                    },
                                    order: [
                                        [1, 'asc']
                                    ]
                                })
                            }
                        })

                        if (perkantoran != null && perkantoran.length > 0) {
                            data_perkantoran = perkantoran
                            for (var i = 0; i < perkantoran.length; i++) {
                                // alert('test')
                                tbody_perkantoran += `
                                    <tr>
                                        <td width="15%">
                                            <input type="text" class="form-control" name="kode_layanan[]" value="${perkantoran[i]["kode"]}" readonly />
                                        </td>
                                        <td width="60%">
                                            <input type="text" class="form-control" name="nama_layanan[]" value="${perkantoran[i]["nama"]}" readonly />
                                        </td>
                                        <td width="15%">
                                            <input type="text" class="form-control" name="total[]" value="${formatRupiah(perkantoran[i]["total"])}" onkeyup="toRupiah(this)" />
                                        </td>
                                        <td width="10%">
                                            <button class="btn btn-danger btn-sm" type="button" data-kode-perkantoran="${perkantoran[i]['kode']}" onclick="deletePerkantoran(this)"><i class="fal fa-trash" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Hapus"></i></button>
                                        </td>
                                    </tr>
                                `
                            }

                            tbody_perkantoran += '<td id="more_perkantoran" colspan="4" class="p-0"></td>'

                            document.getElementById('tbody_form_perkantoran').innerHTML = tbody_perkantoran
                        }
                    }

                    if (datas.kro == '13' && datas.ro == '44' && datas.komponen == '120') {
                        $('#perkantoran').show()

                        $.ajax({
                            type: "POST",
                            url: "<?= base_url() . 'usulan_2023/get_perkantoran/' ?>" + datas.komponen,
                            success: function(result) {
                                var res = JSON.parse(result)
                                // console.log(res)
                                $('#tabel_perkantoran').DataTable().destroy();
                                $("#tabel_perkantoran").DataTable({
                                    data: res,
                                    columns: [{
                                        className: 'select-checkbox',
                                        orderable: false,
                                        data: null,
                                        defaultContent: ''
                                    }, {
                                        data: "kode"
                                    }, {
                                        data: "nama"
                                    }],
                                    select: {
                                        style: 'multi',
                                    },
                                    order: [
                                        [1, 'asc']
                                    ]
                                })
                            }
                        })

                        if (perkantoran != null && perkantoran.length > 0) {
                            data_perkantoran = perkantoran
                            // operasional
                            for (var i = 0; i < perkantoran.length; i++) {
                                tbody_perkantoran += `
                                    <tr>
                                        <td width="15%">
                                            <input type="text" class="form-control" name="kode_layanan[]" value="${perkantoran[i]["kode"]}" readonly />
                                        </td>
                                        <td width="60%">
                                            <input type="text" class="form-control" name="nama_layanan[]" value="${perkantoran[i]["nama"]}" readonly />
                                        </td>
                                        <td width="15%">
                                            <input type="text" class="form-control" name="total[]" value="${formatRupiah(perkantoran[i]["total"])}" onkeyup="toRupiah(this)" />
                                        </td>
                                        <td width="10%">
                                            <button class="btn btn-danger btn-sm" type="button" data-kode-perkantoran="${perkantoran[i]['kode']}" onclick="deletePerkantoran(this)"><i class="fal fa-trash" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Hapus"></i></button>
                                        </td>
                                    </tr>
                                `
                            }

                            tbody_perkantoran += '<td id="more_perkantoran" colspan="4" class="p-0"></td>'

                            document.getElementById('tbody_form_perkantoran').innerHTML = tbody_perkantoran
                        }
                    }
                },
            })
        })
    </script>
<?php } ?>

<script type="text/javascript">
    function getKegiatan(id) {
        $('#alkes').hide()
        $('#perkantoran').hide()
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'usulan_2023/get_kegiatan_option/' ?>" + id,
            success: function(result) {
                var res = JSON.parse(result)
                // console.log(res)
                $("#kegiatan").empty()
                $("#kegiatan").append("<option value=''>-- Pilih Kegiatan --</option>")

                <?php if ($button == 'Update') { ?>
                    var kegiatan = <?= $kegiatan; ?>
                <?php } ?>

                for (var i = 0; i < res.length; i++) {
                    if (kegiatan == res[i].no_kegiatan) {
                        $("#kegiatan").append(`<option value='${res[i].no_kegiatan}' selected> ${res[i].kode_kegiatan} - ${res[i].nama_kegiatan} </option>`)
                    } else {
                        $("#kegiatan").append(`<option value='${res[i].no_kegiatan}'> ${res[i].kode_kegiatan} - ${res[i].nama_kegiatan} </option>`)
                    }
                }
            }
        })
    }

    function getKRO(id) {
        $('#alkes').hide()
        $('#perkantoran').hide()
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'usulan_2023/get_kro_option/' ?>" + id,
            success: function(result) {
                var res = JSON.parse(result)
                // console.log(res)
                $("#kro").empty()
                $("#kro").append("<option value=''>-- Pilih KRO --</option>")

                <?php if ($button == 'Update') { ?>
                    var kro = <?= $kro; ?>
                <?php } ?>

                for (var i = 0; i < res.length; i++) {
                    if (kro == res[i].no_kro) {
                        $("#kro").append(`<option value='${res[i].no_kro}' selected> ${res[i].kode_kro} - ${res[i].nama_kro} </option>`)
                    } else {
                        $("#kro").append(`<option value='${res[i].no_kro}'> ${res[i].kode_kro} - ${res[i].nama_kro} </option>`)
                    }
                }
            }
        })
    }

    function getRO(id) {
        $('#alkes').hide()
        $('#perkantoran').hide()
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'usulan_2023/get_ro_option/' ?>" + id,
            success: function(result) {
                var res = JSON.parse(result)
                // console.log(res)
                $("#ro").empty()
                $("#ro").append("<option value=''>-- Pilih RO --</option>")

                <?php if ($button == 'Update') { ?>
                    var ro = <?= $ro; ?>
                <?php } ?>

                for (var i = 0; i < res.length; i++) {
                    if (ro == res[i].no_ro) {
                        $("#ro").append(`<option value='${res[i].no_ro}' selected> ${res[i].kode_ro} - ${res[i].nama_ro} </option>`)
                    } else {
                        $("#ro").append(`<option value='${res[i].no_ro}'> ${res[i].kode_ro} - ${res[i].nama_ro} </option>`)
                    }
                }
            }
        })
    }

    function getKomponen(id) {
        $('#alkes').hide()
        $('#perkantoran').hide()
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'usulan_2023/get_komponen_option/' ?>" + id,
            success: function(result) {
                var res = JSON.parse(result)
                // console.log(res)
                $("#komponen").empty()
                $("#komponen").append("<option value=''>-- Pilih Komponen --</option>")

                <?php if ($button == 'Update') { ?>
                    var komponen = <?= $komponen; ?>
                <?php } ?>

                for (var i = 0; i < res.length; i++) {
                    if (komponen == res[i].no_komponen) {
                        $("#komponen").append(`<option value='${res[i].no_komponen}' selected> ${res[i].kode_komponen} - ${res[i].nama_komponen} </option>`)
                    } else {
                        $("#komponen").append(`<option value='${res[i].no_komponen}'> ${res[i].kode_komponen} - ${res[i].nama_komponen} </option>`)
                    }
                }
            }
        })
    }

    $(document).ready(function() {
        $('#tabel_sarana').DataTable({
            columnDefs: [{
                orderable: false,
                className: 'select-checkbox',
                targets: 0
            }, {
                targets: 1,
                visible: false
            }],
            select: true,
            order: [
                [2, 'asc']
            ]
        });

        $('#tabel_perkantoran').DataTable({
            columnDefs: [{
                orderable: false,
                className: 'select-checkbox',
                targets: 0
            }, {
                targets: 1,
                visible: false
            }],
            select: {
                style: 'multi',
            },
            order: [
                [1, 'asc']
            ]
        });

        $('#program').change(function() {
            $('#kegiatan').val(null)
            $('#kro').val(null)
            $('#ro').val(null)
            $('#komponen').val(null)
        })

        $('#kegiatan').change(function() {
            $('#kro').val(null)
            $('#ro').val(null)
            $('#komponen').val(null)
        })

        $('#kro').change(function() {
            $('#ro').val(null)
            $('#komponen').val(null)
        })

        $('#ro').change(function() {
            $('#komponen').val(null)
        })

        $('#komponen').change(function() {
            $('#alkes').hide()
            $('#perkantoran').hide()

            var val = $(this).val()
            var kro = $('#kro').val()
            var ro = $('#ro').val()

            if (kro == '2' && ro == '3' && val == '6') {
                $('#modal_pilih_sarana').modal('show')
                $('#alkes').show()
            }

            if (kro == '2' && ro == '3' && val == '7') {
                $('#modal_pilih_sarana').modal('show')
                $('#alkes').show()
            }

            if (kro == '2' && ro == '3' && val == '8') {
                $('#modal_pilih_sarana').modal('show')
                $('#alkes').show()
            }
		
	    if (kro == '42' && ro == '26' && val == '93') {
                $('#modal_pilih_sarana').modal('show')
                $('#alkes').show()
            }

	    if (kro == '42' && ro == '28' && val == '96') {
                $('#modal_pilih_sarana').modal('show')
                $('#alkes').show()
            }



            // if (kro == '13' && ro == '26' && val == '62') {
            //     $('#modal_pilih_sarana').modal('show')
            //     $('#alkes').show()
            // }

             if (kro == '13' && ro == '44' && val == '119') {
                 $('#modal_pilih_perkantoran').modal('show')
                 $('#perkantoran').show()

                 $.ajax({
                     type: "POST",
                    url: "<?= base_url() . 'usulan_2023/get_perkantoran/' ?>" + val,
                     success: function(result) {
                         var res = JSON.parse(result)
                         // console.log(res)
                         $('#tabel_perkantoran').DataTable().destroy();
                         $("#tabel_perkantoran").DataTable({
                             data: res,
                             columns: [{
                                 className: 'select-checkbox',
                                 orderable: false,
                                 data: null,
                                 defaultContent: ''
                             }, {
                                 data: "kode"
                             }, {
                                 data: "nama"
                             }],
                             select: {
                                 style: 'multi',
                             },
                             order: [
                                 [1, 'asc']
                             ]
                         })
                     }
                 })
             }

             if (kro == '13' && ro == '44' && val == '120') {
                 $('#modal_pilih_perkantoran').modal('show')
                 $('#perkantoran').show()

                 $.ajax({
                     type: "POST",
                     url: "<?= base_url() . 'usulan_2023/get_perkantoran/' ?>" + val,
                     success: function(result) {
                         var res = JSON.parse(result)
                         // console.log(res)
                         $('#tabel_perkantoran').DataTable().destroy();
                         $("#tabel_perkantoran").DataTable({
                             data: res,
                             columns: [{
                                 className: 'select-checkbox',
                                 orderable: false,
                                 data: null,
                                 defaultContent: ''
                             }, {
                                 data: "kode"
                             }, {
                                 data: "nama"
                             }],
                             select: {
                                 style: 'multi',
                             },
                             order: [
                                 [1, 'asc']
                             ]
                         })
                     }
                 })
             }
        })

        $('#set_sarana').click(function() {
            $('#modal_pilih_sarana').modal('hide')
            $('#modal_pilih_alkes').modal('show')

            let tbody = ''
            var datas = $('#tabel_sarana').DataTable().rows({
                selected: true
            }).data()

            $.ajax({
                type: "POST",
                url: "<?= base_url() . 'usulan_2023/get_alkes/' ?>" + datas[0][1],
                success: function(result) {
                    var res = JSON.parse(result)

                    $('#tabel_alkes_lainnya').hide();
                    $('#tabel_alkes').show();
                    $('#tabel_alkes_1').DataTable().destroy();
                    $("#tabel_alkes_1").DataTable({
                        dom: "Bfrtip",
                        data: res,
                        columns: [{
                            className: 'select-checkbox',
                            orderable: false,
                            data: null,
                            defaultContent: ''
                        }, {
                            data: "kode_alkes"
                        }, {
                            data: "nama_alkes"
                        }],
                        select: {
                            style: 'multi',
                        },
                        order: [
                            [1, 'asc']
                        ],
                        buttons: [{
                            text: 'Tambah Alat Kesehatan Lainnya',
                            action: function() {
                                $('#tabel_alkes').hide();
                                $('#tabel_alkes_lainnya').show();

                                $.ajax({
                                    type: "POST",
                                    url: "<?= base_url() . 'usulan_2023/get_all_alkes/' ?>",
                                    success: function(result) {
                                        var res_lainnya = JSON.parse(result)
                                        // $('#tabel_alkes_2').DataTable().destroy();
                                        $("#tabel_alkes_2").DataTable({
                                            // dom: "Bfrtip",
                                            data: res_lainnya,
                                            columns: [{
                                                className: 'select-checkbox',
                                                orderable: false,
                                                data: null,
                                                defaultContent: ''
                                            }, {
                                                data: "kode_alkes"
                                            }, {
                                                data: "nama_alkes"
                                            }],
                                            select: {
                                                style: 'multi',
                                            },
                                            order: [
                                                [1, 'asc']
                                            ]
                                        })

                                        // $("#tabel_alkes_2").button( 0 ).enable( false );
                                    }
                                })
                            }
                        }]
                    });
                }
            })
        })

        $('#add_more_alkes').click(function() {
            $('#modal_alkes').modal('hide')
            $('#modal_pilih_alkes').modal('show')
            $('#tabel_alkes').hide();
            $('#tabel_alkes_lainnya').show();

            $.ajax({
                type: "POST",
                url: "<?= base_url() . 'usulan_2023/get_all_alkes/' ?>",
                success: function(result) {
                    var res_lainnya = JSON.parse(result)
                    $('#tabel_alkes_2').DataTable().destroy();
                    $("#tabel_alkes_2").DataTable({
                        // dom: "Bfrtip",
                        data: res_lainnya,
                        columns: [{
                            className: 'select-checkbox',
                            orderable: false,
                            data: null,
                            defaultContent: ''
                        }, {
                            data: "kode_alkes"
                        }, {
                            data: "nama_alkes"
                        }],
                        select: {
                            style: 'multi',
                        },
                        order: [
                            [1, 'asc']
                        ]
                    })

                    // $("#tabel_alkes_2").button( 0 ).enable( false );
                }
            })
        })

        $('#add_more_layanan').click(function() {
            $('#modal_perkantoran').modal('hide')
            $('#modal_pilih_perkantoran').modal('show')
        })

        $('#back_to_alkes').click(function() {
            $('#modal_alkes').modal('show')
            $('#modal_pilih_alkes').modal('hide')
        })

        $('#back_to_sarana').click(function() {
            $('#modal_pilih_sarana').modal('show')
            $('#modal_pilih_alkes').modal('hide')
        })

        $('#set_alkes').click(function() {
            $('#modal_pilih_alkes').modal('hide')
            $('#modal_alkes').modal('show')

            let tbody = ''
            var datas = $('#tabel_alkes_1').DataTable().rows({
                selected: true
            }).data()
            var datas2 = $('#tabel_alkes_2').DataTable().rows({
                selected: true
            }).data()

            if (datas.length > 0) {
                for (var i = 0; i < datas.length; i++) {
                    tbody += `
                        <tr>
                            <input type="hidden" class="form-control" name="kode_alkes[]" value="${datas[i]['kode_alkes']}" readonly />
                            <td width="60%">
                                <input type="text" class="form-control" name="nama_alkes[]" value="${datas[i]['nama_alkes']}" readonly />
                            </td>
                            <td width="25%">
                                <input type="text" class="form-control" name="harga[]" value="" />
                            </td>
                            <td width="15%">
                                <input type="text" class="form-control" name="qty[]" value="" />
                            </td>
                        </tr>
                    `
                }
            } else {
                tbody += `
                    <tr>
                        <td colspan="3" style="text-align: center;">Tidak ada alat kesehatan yang dipilih.</td>
                    </tr>
                `
            }

            if (datas2.length > 0) {
                tbody += `
                    <tr>
                        <td colspan="3"></td>
                    </tr>
                    <tr>
                        <th style="text-align: center;">Nama Alat Kesehatan (diluar standar)</th>
                        <th style="text-align: center;">Harga (Ribuan)</th>
                        <th style="text-align: center;">Volume</th>
                        <th></th>
                    </tr>
                `
                for (var i = 0; i < datas2.length; i++) {
                    tbody += `
                        <tr>
                            <input type="hidden" class="form-control" name="kode_alkes_lainnya[]" value="${datas2[i]['kode_alkes']}" readonly />
                            <td width="50%">
                                <input type="text" class="form-control" name="nama_alkes_lainnya[]" value="${datas2[i]['nama_alkes']}" readonly />
                            </td>
                            <td width="25%">
                                <input type="text" class="form-control rupiah" onkeyup="toRupiah(this)" name="harga_alkes_lainnya[]" value="" />
                            </td>
                            <td width="15%">
                                <input type="text" class="form-control" name="qty_alkes_lainnya[]" value="" />
                            </td>
                            <td width="10%">
                                <button class="btn btn-danger btn-sm" type="button" data-kode-alkes="${datas2[i]['kode_alkes']}" onclick="deleteAlkes(this)"><i class="fal fa-trash" aria-hidden="true" data-toggle="tooltip" data-offset="0,10" data-original-title="Hapus"></i></button>
                            </td>
                        </tr>
                    `
                }

                tbody += `
                    <tr>
                        <td style="vertical-align:middle;" colspan="3">
                            <div class="form-group row">
                                <label for="justifikasi" class="col-sm-3 col-form-label"><strong>Upload Justifikasi</strong></label>
                                <div class="col-sm-9">
                                    <input type="file" class="form-control" name="justifikasi" id="justifikasi" placeholder="Justifikasi"/>
                                </div>
                            </div>
                        </td>
                    </tr>
                `
            }

            document.getElementById('tbody_form_alkes').innerHTML = tbody
        })

        $('#back_to_alkes').click(function() {
            $('#modal_pilih_alkes').modal('show')
            $('#modal_alkes').modal('hide')
        })

        $('#set_perkantoran').click(function() {
            $('#modal_pilih_perkantoran').modal('hide')
            $('#modal_perkantoran').modal('show')

            let tbody = ''
            var datas = $('#tabel_perkantoran').DataTable().rows({
                selected: true
            }).data()

            for (var i = 0; i < datas.length; i++) {
                tbody += `
                    <tr>
			<td width="15%">
                            <input type="text" class="form-control" name="kode_layanan[]" value="${datas[i]["kode"]}" readonly />
			</td>
                        <td width="60%">
                            <input type="text" class="form-control" name="nama_layanan[]" value="${datas[i]["nama"]}" readonly />
                        </td>
                        <td width="25%">
                            <input type="text" class="form-control rupiah" name="total[]" onkeyup="toRupiah(this)" value="" />
                        </td>
                    </tr>
                `
            }

            document.getElementById('tbody_form_perkantoran').innerHTML = tbody
        })

        $('#back_to_layanan').click(function() {
            $('#modal_pilih_perkantoran').modal('hide')
            $('#modal_perkantoran').modal('show')
        })

        $('#back_to_perkantoran').click(function() {
            $('#modal_pilih_perkantoran').modal('show')
            $('#modal_perkantoran').modal('hide')
        })

        $('#selected_alkes').click(function() {
            let harga_alkes = $("input[name='harga[]']").map(function() {
                return $(this).val();
            }).get();

            let qty_alkes = $("input[name='qty[]']").map(function() {
                return $(this).val();
            }).get();

            let harga_alkes_lainnya = $("input[name='harga_alkes_lainnya[]']").map(function() {
                return $(this).val();
            }).get();

            let qty_alkes_lainnya = $("input[name='qty_alkes_lainnya[]']").map(function() {
                return $(this).val();
            }).get();

            let target = 0;
            let pembiayaan = 0;

            if (harga_alkes.length > 0) {
                harga_alkes.forEach(function(harga, index, array) {
                    pembiayaan += Number(harga.replace(/\./g, '')) * qty_alkes[index]
                })

                qty_alkes.forEach(function(qty, index, array) {
                    target += Number(qty);
                })
            }

            if (harga_alkes_lainnya.length > 0) {
                harga_alkes_lainnya.forEach(function(harga, index, array) {
                    pembiayaan += Number(harga.replace(/\./g, '')) * qty_alkes_lainnya[index]
                })

                qty_alkes_lainnya.forEach(function(qty, index, array) {
                    target += Number(qty);
                })
            }

            $('#target_23').val(target)
            $('#pembiayaan_23').val(pembiayaan).trigger('keyup')
        })

        $('#selected_layanan').click(function() {
            let sub_total = 0

            let layanan = $("input[name='total[]']").map(function() {
                return $(this).val();
            }).get();

            layanan.forEach(function(total, index, array) {
                sub_total += Number(total.replace(/\./g, ''))
            })

            $('#pembiayaan_23').val(sub_total).trigger('keyup')
        })
    })

    function deleteAlkes(element)
    {
        var self = $(element),
            kodeAlkes = self.data('kode-alkes'),
            index = data_alkes_lainnya.findIndex(item => item.kode == kodeAlkes)
        
        if (index > -1) {
            data_alkes_lainnya.splice(index, 1)
        }

        self.closest('tr').remove()
    }

    function deletePerkantoran(element)
    {
        var self = $(element),
            kodePerkantoran = self.data('kode-perkantoran'),
            index = data_perkantoran.findIndex(item => item.kode == kodePerkantoran)
        
        if (index > -1) {
            data_perkantoran.splice(index, 1)
        }

        self.closest('tr').remove()   
    }

    function toRupiah(element)
    {
        var self = $(element)
        self.val(formatRupiah(self.val()));
    }

    function formatRupiah(angka) 
    {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
        split   		= number_string.split(','),
        sisa     		= split[0].length % 3,
        rupiah     		= split[0].substr(0, sisa),
        ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if(ribuan){
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        return split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    }

    function setSarana(element)
    {
        var self = $(element),
            namaSarana = self.data('nama-sarana')

        $('input[name=sarana]').val(namaSarana)
    }
</script>