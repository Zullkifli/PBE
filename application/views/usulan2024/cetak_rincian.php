<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?php echo base_url('assets/adminlte/bower_components/font-awesome/css/font-awesome.min.css') ?>">
<style type="text/css">
    * {
        box-sizing: border-box;
        -moz-box-sizing: border-box;
    }

    body {
        width: 100%;
        height: 100%;
        margin: 0;
        padding: 0;
        background-color: #FAFAFA;
        font: 12pt "Arial";
    }

    .page {
        width: 280mm;
        min-height: 240mm;
        padding: 10mm;
        margin: 5mm auto;
        border: 1px #D3D3D3 solid;
        border-radius: 5px;
        background: white;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }

    .header {
        text-align: center;
    }

    .details {
        padding-bottom: 10px;
    }

    .table-detail {
        font-size: 12px;
        width: 100%;
    }

    .table-detail tr {
        height: 15px;
    }

    .table-dana {
        font-size: 12px;
        margin: 10 10 10 0px;
        width: 100%;
    }

    .table-sumber {
        font-size: 12px;
        margin: 30 10 10 0px;
        width: 100%;
    }

    .table-rincian {
        font-size: 12px;
        margin: 30 10 10 0px;
        width: 100%;
    }

    .table-total {
        font-size: 12px;
        margin: 30 10 10 0px;
        width: 100%;
    }

    .table-border>thead>.real>td {
        border: solid 1px #333;
        text-align: center;
        vertical-align: middle;
    }

    .table-border>tbody>tr>td {
        border: solid 1px #333;
        text-align: center;
        vertical-align: middle;
    }

    .table-border>tfoot>tr>td {
        border: solid 1px #333;
        text-align: center;
        vertical-align: middle;
    }

    .real td {
        background-color: #abacb0 !important;
        font-weight: 550;
        -webkit-print-color-adjust: exact;
    }

    .total td {
        font-weight: bold;
    }

    .program td {
        background-color: #b7bec4 !important;
        font-weight: 500;
        -webkit-print-color-adjust: exact;
    }

    .kro td {
        background-color: #dce0e3 !important;
        -webkit-print-color-adjust: exact;
    }

    .table-total tr td {
        text-align: center;
        vertical-align: middle;
    }

    tr .real {
        background-color: #abacb0 !important;
        font-weight: 550;
        -webkit-print-color-adjust: exact;
    }

    .ttd {
        float: right;
        width: 25%;
        text-align: center;
        margin-top: 20px;
        font-size: 12px;
    }

    .box-ttd {
        width: 100%;
        height: 50px;
    }

    .ttd-line {
        display: block;
        height: 1px;
        background: transparent;
        width: 100%;
        border: none;
        border-top: solid 1px #333;
        margin: 2px 0;
    }

    hr.garis {
        display: block;
        height: 1px;
        background: transparent;
        width: 100%;
        border: none;
        border-top: solid 1px #333;
    }

    @page {
        size: A4 landscape;
        margin: 0;
    }

    @media print {

        html,
        body {
            width: 297mm;
            height: 210mm;
        }

        .page {
            border: initial;
            border-radius: initial;
            width: initial;
            min-height: initial;
            box-shadow: initial;
            background: initial;
            display: block;
            page-break-after: always;
            page-break-before: always;
        }
    }
</style>

<div class="page">
    <div class="subpage">
        <div class="box-body">
            <div class="header">
                RENCANA KERJA <br>
                TAHUN ANGGARAN 2024
            </div>
            <hr class="garis">
            <div class="details">
                <table class="table-detail">
                    <tr>
                        <td width="20%">No. Surat</td>
                        <td width="2%">:</td>
                        <td><?= $no_surat ?></td>
                    </tr>
                    <tr>
                        <td width="20%">Satuan Kerja</td>
                        <td width="2%">:</td>
                        <td><?= $satker ?></td>
                    </tr>
                </table>
            </div>

            <div class="box-body no-padding">
                <table class="table-dana table-condensed table-border treetable">
                    <thead>
                        <tr>
                            <td colspan="11"><strong>A. Perhitungan Pendanaan Tahun 2024 dan Prakiraan Maju</strong></td>
                        </tr>
                        <tr class="real">
                            <td rowspan="3" width="10%">Kode</td>
                            <td rowspan="3" width="20%">Program/Kegiatan/KRO/RO/Komponen</td>
                            <td colspan="3">Tahun 2024</td>
                            <td colspan="6">Prakiraan Maju</td>
                        </tr>
                        <tr class="real">
                            <td rowspan="2">Volume Target</td>
                            <td rowspan="2" width="10%">Satuan Target</td>
                            <td rowspan="2">Alokasi Anggaran (ribuan)</td>
                            <td colspan="3" width="5%">Volume Target</td>
                            <td colspan="3" width="10%">Alokasi Anggaran (ribuan)</td>
                        </tr>
                        <tr class="real">
                            <td width="5%">2025</td>
                            <td width="5%">2026</td>
                            <td width="5%">2027</td>
                            <td width="10%">2025</td>
                            <td width="10%">2026</td>
                            <td width="10%">2027</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php print_r($tbody_a) ?>
                        <tr class="total">
                            <td class="real" colspan="4">Total</td>
                            <?php foreach ($total as $data) { ?>
                                <td>
                                    <div class="pull-left">Rp.</div><?= number_format($data->total_pembiayaan_24, 0, ',', '.') ?>
                                </td>
                                <td colspan="3" style="border-bottom: none;"></td>
                                <td>
                                    <div class="pull-left">Rp.</div><?= number_format($data->total_pembiayaan_25, 0, ',', '.') ?>
                                </td>
                                <td>
                                    <div class="pull-left">Rp.</div><?= number_format($data->total_pembiayaan_26, 0, ',', '.') ?>
                                </td>
                                <td>
                                    <div class="pull-left">Rp.</div><?= number_format($data->total_pembiayaan_27, 0, ',', '.') ?>
                                </td>
                            <?php } ?>
                        </tr>
                    </tbody>
                </table>

                <table class="table-sumber table-condensed table-border">
                    <thead>
                        <tr>
                            <td colspan="6"><strong>B. Sumber Pendanaan</strong></td>
                        </tr>
                        <tr class="real">
                            <td rowspan="2">Kode</td>
                            <td rowspan="2">Program/Kegiatan/KRO/RO/Komponen</td>
                            <td colspan="4">Indikasi Pendanaan Tahun 2024 (dalam ribuan)</td>
                            <td rowspan="2">Total</td>
                        </tr>
                        <tr class="real">
                            <td>RM</td>
                            <td>BLU</td>
                            <td>PNBP</td>
                            <td>PLN</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php print_r($tbody_b) ?>
                        <?php print_r($tbody_total_b) ?>
                    </tbody>
                </table>

                <?php if ($count_alkes_lainnya != 0 || $count_alkes != 0 || $count_perkantoran != 0) { ?>
                    <table class="table-rincian table-condensed table-border">
                        <thead>
                            <tr>
                                <td colspan="6"><strong>C. Rincian</strong></td>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Alkes -->
                            <?php if ($count_alkes != 0) { ?>
                                <tr class="real">
                                    <td style="vertical-align:middle; text-align:center;" colspan="6">Alat Kesehatan</td>
                                </tr>
                                <tr class="real">
                                    <td style="vertical-align:middle; text-align:center;">Kode</td>
                                    <td style="vertical-align:middle; text-align:center;">Sarana</td>
                                    <td style="vertical-align:middle; text-align:center;">Nama Alat Kesehatan</td>
                                    <td style="vertical-align:middle; text-align:center;">Harga</td>
                                    <td style="vertical-align:middle; text-align:center;">Volume</td>
                                    <td style="vertical-align:middle; text-align:center;">Total</td>
                                </tr>
                                <?php
                                $total_alkes = 0;
                                for ($i = 0; $i < count($data_rincian); $i++) {
                                    $alkes = json_decode($data_rincian[$i]['alkes']);
                                    if ($alkes != null) { ?>
                                        <?php foreach ($alkes as $dt) {
                                            $total_alkes += $dt->total; ?>
                                            <tr>
                                                <td><?= $dt->kode ?></td>
                                                <td><?= $data_rincian[$i]['sarana'] ?></td>
                                                <td><?= $dt->nama ?></td>
                                                <td style="text-align:center;"><?php echo "Rp. " . number_format($dt->harga, 2, ",", "."); ?></td>
                                                <td style="text-align:center;"><?= $dt->qty ?></td>
                                                <td style="text-align:center;"><?php echo "Rp. " . number_format($dt->total, 2, ",", "."); ?></td>
                                            </tr>
                                <?php }
                                    }
                                }
                                ?>
                                <tr class="total">
                                    <td class="real" colspan="5">Total</td>
                                    <td>
                                        <div class="pull-left">Rp.</div> <?= number_format($total_alkes, 2, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php } ?>

                            <!-- Alkes Diluar Standar -->
                            <?php if ($count_alkes_lainnya != 0) { ?>
                                <tr>
                                    <td colspan="6"></td>
                                </tr>
                                <tr class="real">
                                    <td style="vertical-align:middle; text-align:center;" colspan="6">Alat Kesehatan (diluar standar)</td>
                                </tr>
                                <tr class="real">
                                    <td style="vertical-align:middle; text-align:center;">Kode</td>
                                    <td style="vertical-align:middle; text-align:center;">Sarana</td>
                                    <td style="vertical-align:middle; text-align:center;">Nama Alat Kesehatan</td>
                                    <td style="vertical-align:middle; text-align:center;">Harga</td>
                                    <td style="vertical-align:middle; text-align:center;">Volume</td>
                                    <td style="vertical-align:middle; text-align:center;">Total</td>
                                </tr>
                                <?php
                                $total_alkes_lainnya = 0;
                                for ($i = 0; $i < count($data_rincian); $i++) {
                                    $alkes_lainnya = json_decode($data_rincian[$i]['alkes_lainnya']);
                                    if ($alkes_lainnya != null) { ?>
                                        <?php foreach ($alkes_lainnya as $dt) {
                                            $total_alkes_lainnya += $dt->total; ?>
                                            <tr>
                                                <td><?= $dt->kode ?></td>
                                                <td><?= $data_rincian[$i]['sarana'] ?></td>
                                                <td><?= $dt->nama ?></td>
                                                <td style="text-align:center;"><?php echo "Rp. " . number_format($dt->harga, 2, ",", "."); ?></td>
                                                <td style="text-align:center;"><?= $dt->qty ?></td>
                                                <td style="text-align:center;"><?php echo "Rp. " . number_format($dt->total, 2, ",", "."); ?></td>
                                            </tr>
                                <?php }
                                    }
                                }
                                ?>
                                <tr class="total">
                                    <td class="real" colspan="5">Total</td>
                                    <td>
                                        <div class="pull-left">Rp.</div> <?= number_format($total_alkes_lainnya, 2, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php } ?>

                            <!-- Perkantoran -->
                            <?php if ($count_perkantoran != 0) { ?>
                                <tr>
                                    <td colspan="6"></td>
                                </tr>
                                <tr class="real">
                                    <td style="vertical-align:middle; text-align:center;" colspan="6">Layanan Perkantoran</td>
                                </tr>
                                <tr class="real">
                                    <td style="vertical-align:middle; text-align:center;" colspan="2">Kode</td>
                                    <td style="vertical-align:middle; text-align:center;" colspan="2">Nama Layanan</td>
                                    <td style="vertical-align:middle; text-align:center;" colspan="2">Alokasi Anggaran</td>
                                </tr>
                                <?php
                                $total_perkantoran = 0;
                                for ($i = 0; $i < count($data_rincian); $i++) {
                                    $perkantoran = json_decode($data_rincian[$i]['perkantoran']);
                                    if ($perkantoran != null) { ?>
                                        <?php foreach ($perkantoran as $dt) {
                                            $total_perkantoran += $dt->total; ?>
                                            <tr>
                                                <td colspan="2"><?= $dt->kode ?></td>
                                                <td colspan="2"><?= $dt->nama ?></td>
                                                <td style="text-align:center;" colspan="2"><?php echo "Rp. " . number_format($dt->total, 2, ",", "."); ?></td>
                                            </tr>
                                <?php }
                                    }
                                }
                                ?>
                                <tr class="total">
                                    <td class="real" colspan="4">Total</td>
                                    <td>
                                        <div class="pull-left">Rp.</div> <?= number_format($total_perkantoran, 2, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } ?>

                <!-- <table class="table-total table-condensed table-border">
                    <tr>
                        <td class="real" width="70%">Total</td>
                        <td width="30%">123</td>
                    </tr>
                </table> -->
            </div>
            <div class="ttd">
                <div class="inf">
                    <?= $lokasi ?>, <?= $tanggal ?> <br>
                    <?= $jabatan ?>
                </div>
                <div class="box-ttd"></div>
                <?= $nama ?>
                <hr class="ttd-line">
                <?= $nip ?>
            </div>
        </div>
    </div>
</div>

<!-- <script type="text/javascript" src="<?php echo base_url('assets/jquery/jquery.min.js')?>"></script> -->
<script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>
<script>
    $(document).ready(function() {
        let dateObj = Date.now()
        let today = new Date(dateObj)

        const dayNames = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']
        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']

        const day = dayNames[today.getDay()]
        const date = today.getDate()
        const month = monthNames[today.getMonth()]
        const year = today.getFullYear()

        const hours = (today.getHours() < 10) ? '0' + today.getHours() : today.getHours()
        const minutes = (today.getMinutes() < 10) ? '0' + today.getMinutes() : today.getMinutes()

        document.title = `${day}, ${date} ${month} ${year} Pukul ${hours}-${minutes}`
        window.print()

        window.onfocus = function() {
            setTimeout(function() {
                window.close()
            }, 500)
        }
    });
</script>