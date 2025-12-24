<main id="js-page-content" role="main" class="page-content">
    <div class="row">
        <div class="col-xl-12">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2><?= ($button == 'Update') ? 'UPDATE' : 'TAMBAH'; ?> DATA REALISASI</h2>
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
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Output</th>
                                    <td>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Target</span>
                                                    </div>
                                                    <input type="number" min="0" class="form-control" aria-label="Target" aria-describedby="target" id="target" name="target" value="<?= $target ?>" onchange="calculateOutputPercentage('target', this.value)">
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" >Capaian</span>
                                                    </div>
                                                    <input type="number" min="0" class="form-control" aria-label="Capaian" aria-describedby="capaian" id="capaian" name="capaian" value="<?= $capaian ?>" onchange="calculateOutputPercentage('capaian', this.value)">
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                    <input type="text" class="form-control" aria-label="persentase_output" aria-describedby="persentase_output" id="persentase_output" name="persentase_output" value="<?= $persentase_output ?>" required readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Anggaran (Ribuan)</th>
                                    <td>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Alokasi</span>
                                                    </div>
                                                    <input type="text" class="form-control" aria-label="Alokasi" aria-describedby="alokasi" id="alokasi" name="alokasi" value="<?= $alokasi ?>" onchange="calculateAnggaranPercentage('alokasi', this.value)">
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Realisasi</span>
                                                    </div>
                                                    <input type="text" class="form-control" aria-label="Realisasi" aria-describedby="realisasi" id="realisasi" name="realisasi" value="<?= $realisasi ?>" onchange="calculateAnggaranPercentage('realisasi', this.value)">
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                    <input type="text" class="form-control" aria-label="persentase_anggaran" aria-describedby="persentase_anggaran" id="persentase_anggaran" name="persentase_anggaran" value="<?= $persentase_anggaran ?>" required readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <th width="20%" style="vertical-align:middle;">Keterangan</th>
                                    <td>
                                        <input type="text" class="form-control" name="keterangan" id="keterangan" value="<?= $keterangan ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" align="right">
                                        <?php if ($button == 'Update') { ?>
                                            <input type="hidden" name="id" id="id" value="<?= $id ?>">
                                        <?php } ?>
                                        <button type="submit" class="btn btn-warning waves-effect waves-themed"><i class="fal fa-save"></i> <?php echo $button ?></button>
                                        <a href="<?php echo site_url('realisasi') ?>" class="btn btn-info waves-effect waves-themed"><i class="fal fa-sign-out"></i> Kembali</a>
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/vendors.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/app.bundle.js"></script>
<script type="text/javascript">
    function getKegiatan(id) {
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'realisasi/get_kegiatan_option/' ?>" + id,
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
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'realisasi/get_kro_option/' ?>" + id,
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
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'realisasi/get_ro_option/' ?>" + id,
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
        $.ajax({
            type: "POST",
            url: "<?= base_url() . 'realisasi/get_komponen_option/' ?>" + id,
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

    function calculateAnggaranPercentage(type, value) {
        let valAlokasi = document.getElementById('alokasi').value
        let valRealisasi = document.getElementById('realisasi').value
        let alokasi = 0
        let realisasi = 0
        let percentage = 0;

        // if (valAlokasi) {
            // alokasi = valAlokasi.replace('.', '')
        // }

        // if (valRealisasi) {
            // realisasi = valRealisasi.replace('.', '')
        // }
        if (valAlokasi != '') {
        alokasi += parseInt(valAlokasi.replace('.',''))
        }

        if (valRealisasi != '') {
        realisasi += parseInt(valRealisasi.replace('.',''))
        }

        percentage = ((realisasi / alokasi) * 100).toFixed(2);
        // percentage = (realisasi / alokasi) * 100
        // percentage = ((realisasi - alokasi) / alokasi) * 100;
        
        $("#persentase_anggaran").val(percentage)
    }

    function calculateOutputPercentage(type, value) {
        let valTarget = document.getElementById('target').value
        let valCapaian = document.getElementById('capaian').value
        let target = 0
        let capaian = 0
        let percentage = 0;

        if (valTarget) {
            target = valTarget.replace('.', '')
        }

        if (valCapaian) {
            capaian = valCapaian.replace('.', '')
        }

        percentage = (capaian / target) * 100
        
        $("#persentase_output").val(percentage)
    }

    <?php if ($button == 'Update') { ?>
        $(document).ready(function() {
            $('#program').val(<?= $program ?>).change()
            $('#kegiatan').val(<?= $kegiatan ?>).change(getKRO(<?= $kegiatan ?>))
            $('#kro').val(<?= $kro ?>).change(getRO(<?= $kro ?>))
            $('#ro').val(<?= $ro ?>).change(getKomponen(<?= $ro ?>))
            $('#komponen').val(<?= $komponen ?>)
        })
    <?php } ?>
</script>