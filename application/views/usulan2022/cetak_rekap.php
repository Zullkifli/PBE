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
        width: 210mm;
        min-height: 280mm;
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
        size: A4;
        margin: 0;
    }

    @media print {

        html,
        body {
            width: 210mm;
            height: 280mm;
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
                REKAP DATA RENCANA KERJA <br>
                TAHUN ANGGARAN 2022
            </div>
            <hr class="garis">
            <div class="details">
                <table class="table-detail">
                    <tr>
                        <td width="20%">Jenis Data</td>
                        <td width="2%">:</td>
                        <td><?= (isset($satker)) ? 'Per Satuan Kerja' : 'Nasional' ?></td>
                    </tr>
                    <?php if (isset($satker)) { ?>
                        <tr>
                            <td width="20%">Satuan Kerja</td>
                            <td width="2%">:</td>
                            <td><?= $satker ?></td>
                        </tr>
                        <tr>
                            <td width="20%">No. Surat</td>
                            <td width="2%">:</td>
                            <td><?= $no_surat ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>

            <div class="box-body no-padding">
                <table class="table-dana table-condensed table-border treetable">
                    <thead>
                        <tr class="real">
                            <td width="10%">Kode</td>
                            <td width="60%">Program/Kegiatan/KRO/RO/Komponen</td>
                            <td width="30%">Total</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php print_r($tbody) ?>
                    </tbody>
                </table>

                <table class="table-total table-condensed table-border">
                    <tr>
                        <td class="real" width="70%">Total Keseluruhan</td>
                        <td width="30%">
                            <div class="pull-left">Rp.</div> <?= number_format($total->total_keseluruhan, 0, ',', '.') ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script>
    $(document).ready(function() {
        let dateObj = Date.now()
        let today = new Date(dateObj)

        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']

        const date = today.getDate()
        const month = monthNames[today.getMonth()]
        const year = today.getFullYear()

        const hours = (today.getHours() < 10) ? '0' + today.getHours() : today.getHours()
        const minutes = (today.getMinutes() < 10) ? '0' + today.getMinutes() : today.getMinutes()

        document.title = `Rekap Data per Tanggal ${date} ${month} ${year} Pukul ${hours}-${minutes}`
        window.print()

        window.onfocus = function() {
            setTimeout(function() {
                window.close()
            }, 500)
        }
    });
</script>