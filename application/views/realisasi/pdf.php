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
                REALISASI KANTOR DAERAH <br>
                TAHUN 2023
            </div>
            <hr class="garis">
            <div class="details">
                <table class="table-detail">
                    <tr>
                        <td width="20%">Kode Satker</td>
                        <td width="2%">:</td>
                        <td><?= $kode_satker ?></td>
                    </tr>
                    <tr>
                        <td width="20%">Satuan Kerja</td>
                        <td width="2%">:</td>
                        <td><?= $satker ?></td>
                    </tr>
                    <tr>
                        <td width="20%">Rata-rata Persentase Output</td>
                        <td width="2%">:</td>
                        <td><?= $output->avg ?>%</td>
                    </tr>
                    <tr>
                        <td width="20%">Rata-rata Persentase Anggaran</td>
                        <td width="2%">:</td>
                        <td><?= $anggaran->avg ?>%</td>
                    </tr>
                </table>
            </div>

            <div class="box-body no-padding">
                <table class="table-dana table-condensed table-border treetable">
                    <thead>
                        <tr class="real">
                            <td rowspan="2" width="10%">Kode</td>
                            <td rowspan="2" width="20%">Nama Komponen</td>
                            <td colspan="3">Output</td>
                            <td colspan="3">Anggaran</td>
                            <td rowspan="2" width="15%">Keterangan</td>
                        </tr>
                        <tr class="real">
                            <td width="5%">Target</td>
                            <td width="5%">Capaian</td>
                            <td width="5%">%</td>
                            <td width="10%">Alokasi</td>
                            <td width="10%">Realisasi</td>
                            <td width="10%">%</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php print_r($tbody) ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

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