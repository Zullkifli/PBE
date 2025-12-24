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
        width: 320mm;
        min-height: 200mm;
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
                RINCIAN USULAN ALKES <br>
                TAHUN ANGGARAN 2026
            </div>

            <div class="box-body no-padding">
                <table class="table-dana table-condensed table-border treetable" width="100%">
                    <thead>
                        <tr class="real">
                            <td width="5%">No.</td>
                            <td width="10%">Kode Satker</td>
                            <td width="20%">Nama Satker</td>
                            <td width="10%">Kode Alat</td>
                            <td width="20%">Nama Alat</td>
                            <td width="10%">Harga (dalam ribuan)</td>
                            <td width="5%">Volume</td>
                            <td width="10%">Total (dalam ribuan)</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datas as $data) { ?>
                            <?php $row_alkes = $data->total_alkes != 0 ? count(json_decode($data->alkes)) : 0 ?>
                            <?php $row_alkes_lainnya = $data->total_alkes_lainnya != 0 ? count(json_decode($data->alkes_lainnya)) : 0 ?>
                            <?php $rows = $row_alkes + $row_alkes_lainnya + 1; ?>
                            <tr>
                                <td rowspan="<?= $rows ?>" width="5%"><?= $start++; ?></td>
                                <td rowspan="<?= $rows ?>" width="10%"><?= $data->kode_satker; ?></td>
                                <td rowspan="<?= $rows ?>" width="20%"><?= $data->nama; ?></td>
                                <?php if ($data->total_alkes == 0 && $data->total_alkes_lainnya == 0) { ?>
                                    <td style="text-align:center;" colspan="5">-</td>
                                <?php } ?>
                            </tr>
                            <?php if ($data->total_alkes != 0) { ?>
                                <?php foreach (json_decode($data->alkes) as $alkes) { ?>
                                    <tr>
                                        <td width="10%"><?= $alkes->kode; ?></td>
                                        <td width="20%"><?= $alkes->nama; ?></td>
                                        <td width="10%">
                                            Rp. <?= $alkes->harga != '' && $alkes->harga != 'null' ? number_format(intval($alkes->harga), 0, ',', '.') : 0; ?>
                                        </td>
                                        <td width="5%"><?= $alkes->qty != '' ? $alkes->qty : 0; ?></td>
                                        <td width="10%">
                                            Rp. <?= number_format($alkes->total, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } ?>

                            <?php if ($data->total_alkes_lainnya != 0) { ?>
                                <?php foreach (json_decode($data->alkes_lainnya) as $alkes) { ?>
                                    <tr>
                                        <td width="10%"><?= $alkes->kode; ?></td>
                                        <td width="20%"><?= $alkes->nama; ?></td>
                                        <td width="10%">
                                            Rp. <?= $alkes->harga != '' && $alkes->harga != 'null' ? number_format(intval($alkes->harga), 0, ',', '.') : 0; ?>
                                        </td>
                                        <td width="5%"><?= $alkes->qty != '' ? $alkes->qty : 0; ?></td>
                                        <td width="10%">
                                            Rp. <?= number_format($alkes->total, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> -->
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

        document.title = `Rincian Usulan Alkes per Tanggal ${date} ${month} ${year} Pukul ${hours}-${minutes}`
        window.print()

        window.onfocus = function() {
            setTimeout(function() {
                window.close()
            }, 500)
        }
    });
</script>