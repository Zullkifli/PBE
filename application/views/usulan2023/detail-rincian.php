<main id="js-page-content" role="main" class="page-content">
    <div class="row">
        <div class="col-xl-12">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>Detail Data Rincian</h2>
                    <div class="panel-toolbar">
                        <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                        <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                        <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                    </div>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <table class="table">
                            <tr>
                                <th>Tanggal Input</th>
                                <td colspan="4"><?= date('d M Y, H:i', strtotime($last_updated)); ?></td>
                            </tr>

                            <tr>
                                <th>Program</th>
                                <td colspan="4"><?php echo $nama_program; ?></td>
                            </tr>

                            <tr>
                                <th>Kegiatan</th>
                                <td colspan="4"><?php echo $nama_kegiatan; ?></td>
                            </tr>

                            <tr>
                                <th>KRO</th>
                                <td colspan="4"><?php echo $nama_kro; ?></td>
                            </tr>

                            <tr>
                                <th>RO</th>
                                <td colspan="4"><?php echo $nama_ro; ?></td>
                            </tr>

                            <tr>
                                <th>Komponen</th>
                                <td colspan="4"><?php echo $nama_komponen; ?></td>
                            </tr>

                            <tr>
                                <th>Satuan</th>
                                <td colspan="4"><?php echo $nama_satuan; ?></td>
                            </tr>

                            <?php if (!empty($alkes)) {
                                $sub_total = 0; ?>
                                <tr>
                                    <th rowspan="<?php echo count($alkes) + 1; ?>" style="vertical-align:middle;">Alat Kesehatan</th>
                                    <th>Nama Alat Kesehatan</th>
                                    <th style="text-align:center;">Harga</th>
                                    <th style="text-align:center;">Volume</th>
                                    <th style="text-align:center;">Total</th>
                                </tr>
                                <?php for ($i = 0; $i < count($alkes); $i++) {
                                    $sub_total += $alkes[$i]['total']; ?>
                                    <tr>
                                        <td><?php echo $alkes[$i]['nama']; ?></td>
                                        <td style="text-align:center;"><?php echo "Rp. " . number_format($alkes[$i]['harga'], 2, ",", "."); ?></td>
                                        <td style="text-align:center;"><?php echo $alkes[$i]['qty']; ?></td>
                                        <td style="text-align:center;"><?php echo "Rp. " . number_format($alkes[$i]['total'], 2, ",", "."); ?></td>
                                    </tr>
                                <?php } ?>
                                <tr>
                                    <th colspan="4" style="text-align:right;">Sub Total</th>
                                    <td style="text-align:center;"><?php echo "Rp. " . number_format("$sub_total", 2, ",", "."); ?></td>
                                </tr>
                            <?php } ?>

                            <?php if (!empty($alkes_lainnya)) {
                                $sub_total = 0; ?>
                                <tr>
                                    <th rowspan="<?php echo count($alkes_lainnya) + 1; ?>" style="vertical-align:middle;">Alat Kesehatan (diluar standar)</th>
                                    <th>Nama Alat Kesehatan</th>
                                    <th style="text-align:center;">Harga</th>
                                    <th style="text-align:center;">Volume</th>
                                    <th style="text-align:center;">Total</th>
                                </tr>
                                <?php for ($i = 0; $i < count($alkes_lainnya); $i++) {
                                    $sub_total += $alkes_lainnya[$i]['total']; ?>
                                    <tr>
                                        <td><?php echo $alkes_lainnya[$i]['nama']; ?></td>
                                        <td style="text-align:center;"><?php echo "Rp. " . number_format($alkes_lainnya[$i]['harga'], 2, ",", "."); ?></td>
                                        <td style="text-align:center;"><?php echo $alkes_lainnya[$i]['qty']; ?></td>
                                        <td style="text-align:center;"><?php echo "Rp. " . number_format($alkes_lainnya[$i]['total'], 2, ",", "."); ?></td>
                                    </tr>
                                <?php } ?>
                                <tr>
                                    <th colspan="4" style="text-align:right;">Sub Total</th>
                                    <td style="text-align:center;"><?php echo "Rp. " . number_format("$sub_total", 2, ",", "."); ?></td>
                                </tr>
                                <tr>
                                    <th>Justifikasi</th>
                                    <td colspan="4">
                                        <?php if ($justifikasi != '') : ?>
                                            <?= $justifikasi ?>
                                            <a href="<?php echo base_url(); ?>usulan_2023/download_justifikasi/<?= $id; ?>">Download</a>
                                        <?php else : ?>
                                            <span>File Justifikasi tidak ditambahkan.</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php } ?>

                            <?php if (!empty($perkantoran)) {
                                $sub_total = 0; ?>
                                <tr>
                                    <th rowspan="<?php echo count($perkantoran) + 1; ?>" style="vertical-align:middle;">Layanan Perkantoran</th>
                                    <th colspan="3">Nama Layanan</th>
                                    <th style="text-align:center;">Alokasi Anggaran</th>
                                </tr>
                                <?php for ($i = 0; $i < count($perkantoran); $i++) {
                                    $sub_total += $perkantoran[$i]['total']; ?>
                                    <tr>
                                        <td colspan="3"><?php echo $perkantoran[$i]['nama']; ?></td>
                                        <td style="text-align:center;"><?php echo "Rp. " . number_format($perkantoran[$i]['total'], 2, ",", "."); ?></td>
                                    </tr>
                                <?php } ?>
                                <tr>
                                    <th colspan="4" style="text-align:right;">Sub Total</th>
                                    <td style="text-align:center;"><?php echo "Rp. " . number_format("$sub_total", 2, ",", "."); ?></td>
                                </tr>
                            <?php } ?>

                            <tr>
                                <th rowspan="2" style="vertical-align:middle;">Target</th>
                                <th style="text-align:center;">2023</th>
                                <th style="text-align:center;">2024</th>
                                <th style="text-align:center;">2025</th>
                                <th style="text-align:center;">2026</th>
                            </tr>
                            <tr>
                                <td style="text-align:center;"><?php echo $target_23 ?></td>
                                <td style="text-align:center;"><?php echo $target_24 ?></td>
                                <td style="text-align:center;"><?php echo $target_25 ?></td>
                                <td style="text-align:center;"><?php echo $target_26 ?></td>
                            </tr>

                            <tr>
                                <th>Pembiayaan</th>
                                <td colspan="4"><?php echo $nama_pembiayaan; ?></td>
                            </tr>

                            <tr>
                                <th rowspan="2" style="vertical-align:middle;">Alokasi Anggaran</th>
                                <th style="text-align:center;">2023</th>
                                <th style="text-align:center;">2024</th>
                                <th style="text-align:center;">2025</th>
                                <th style="text-align:center;">2026</th>
                            </tr>
                            <tr>
                                <td style="text-align:center;">Rp. <?= number_format($pembiayaan_23, 2, ",", "."); ?></td>
                                <td style="text-align:center;">Rp. <?= number_format($pembiayaan_24, 2, ",", "."); ?></td>
                                <td style="text-align:center;">Rp. <?= number_format($pembiayaan_25, 2, ",", "."); ?></td>
                                <td style="text-align:center;">Rp. <?= number_format($pembiayaan_26, 2, ",", "."); ?></td>
                            </tr>

                            <tr>
                                <th>TOR</th>
                                <td colspan="4">
                                    <?php if ($tor != '') : ?>
                                        <?= $tor ?>
                                        <a href="<?php echo base_url(); ?>usulan_2023/download_tor/<?= $id; ?>">Download</a>
                                    <?php else : ?>
                                        <span>File TOR tidak ditambahkan.</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <tr>
                                <th>RAB</th>
                                <td colspan="4">
                                    <?php if ($rab != '') : ?>
                                        <?= $rab ?>
                                        <a href="<?php echo base_url(); ?>usulan_2023/download_rab/<?= $id; ?>">Download</a>
                                    <?php else : ?>
                                        <span>File RAB tidak ditambahkan.</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="5" align="right">
                                    <!--<?php if ($this->session->userdata('id_user_level') == 2 && $status == 0) { ?>
                                        <button type="button" class="btn btn-outline-success waves-effect waves-themed" data-toggle="modal" data-target="#modal-verifikasi">Verifikasi</button>
                                    <?php } ?>-->
                                    <a href="<?php echo site_url('usulan_2023/rincian/' . $id_usulan) ?>" class="btn btn-primary waves-effect waves-themed">Kembali</a>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-verifikasi" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title" id="exampleModalLabel">Data Verifikasi Rincian</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?php site_url("usulan_2023/verifikasi_rincian/" . $id) ?>" method="POST" autocomplete="off">
                    <div class="modal-body">
                        <table class="table table-striped">
                            <tr>
                                <th width="30%" style="vertical-align:middle;">Surat Usulan</th>
                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="surat" id="" value="1" checked>
                                        <label class="form-check-label" for="">
                                            Tersedia
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="surat" id="" value="0">
                                        <label class="form-check-label" for="">
                                            Tidak Tersedia
                                        </label>
                                    </div>
                                    <input type="text" class="form-control" name="catatan_surat" placeholder="Catatan Surat Usulan" value="" />
                                </td>
                            </tr>
                            <tr>
                                <th width="30%" style="vertical-align:middle;">TOR</th>
                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="tor" id="" value="1" checked>
                                        <label class="form-check-label" for="">
                                            Tersedia
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="tor" id="" value="0">
                                        <label class="form-check-label" for="">
                                            Tidak Tersedia
                                        </label>
                                    </div>
                                    <input type="text" class="form-control" name="catatan_tor" placeholder="Catatan TOR" value="" />
                                </td>
                            </tr>
                            <tr>
                                <th width="30%" style="vertical-align:middle;">RAB</th>
                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rab" id="" value="1" checked>
                                        <label class="form-check-label" for="">
                                            Tersedia
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rab" id="" value="0">
                                        <label class="form-check-label" for="">
                                            Tidak Tersedia
                                        </label>
                                    </div>
                                    <input type="text" class="form-control" name="catatan_rab" placeholder="Catatan RAB" value="" />
                                </td>
                            </tr>
                            <tr>
                                <th width="30%" style="vertical-align:middle;">Data Dukung Lain yang Tersedia</th>
                                <td><input type="text" class="form-control" name="data_dukung" placeholder="Data Pendukung" value="" /></td>
                            </tr>
                            <tr>
                                <th width="30%" style="vertical-align:middle;">Justifikasi Kebutuhan</th>
                                <td>
                                    <div class="form-group">
                                        <textarea class="form-control" name="justifikasi_kebutuhan" rows="5"></textarea>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th width="30%" style="vertical-align:middle;">Rasionalisasi Volume</th>
                                <td><input type="number" class="form-control" name="rasionalisasi_volume" placeholder="Rasionalisasi Volume" value="" /></td>
                            </tr>
                            <tr>
                                <th width="30%" style="vertical-align:middle;">Rasionalisasi Nilai Usulan</th>
                                <td><input type="number" class="form-control" name="rasionalisasi_nilai" placeholder="Rasionalisasi Nilai Usulan" value="" /></td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning waves-effect waves-themed">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<script src="<?php echo base_url() ?>assets/smartadmin/js/vendors.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/app.bundle.js"></script>