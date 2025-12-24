<main id="js-page-content" role="main" class="page-content">
<div class="row">
    <div class="col-xl-12">
        <div id="panel-1" class="panel">
            <div class="panel-hdr">
                <h2>Realisasi anggaran covid Alkes</h2>
                <div class="panel-toolbar">
                    <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                    <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                    <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                </div>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
        <table class="table table-striped">
	    <tr><td>Id Alokasi Covid</td><td><?php echo $id_alokasi_covid; ?></td></tr>
	    <tr><td>Inputan Nilai</td><td><?php echo number_format($inputan_nilai,2,",","."); ?></td></tr>
	    <tr><td>Jenis Input</td><td><?php echo $jenis_input; ?></td></tr>
	    <tr><td>Alokasi Akhir</td><td><?php echo number_format($alokasi_akhir,2,",","."); ?></td></tr>
	    <tr><td>Total Akumulasi Rp</td><td><?php echo number_format($total_akumulasi_rp,2,",","."); ?></td></tr>
	    <tr><td>Total Akumulasi Percen</td><td><?php echo number_format($total_akumulasi_percen,2,",","."); ?></td></tr>
		<tr><td colspan='2'><table class="table table-condensed" id="tabelrow">
                    <tr style="background-color: #0075EA; font-weight: bold;color: #fff;">
                        <td colspan="3">Alkes</td>
                    </tr>
                    <tr>
                        <td width="80%">Alkes <?php ///print_r($detail_alkes); ?></td>
                        <td>Volume</td>
                    </tr>
                    <?php 
                     foreach ($detail_alkes as $key => $vl) {
                    ?>
                    <tr>
                        <td><?php echo $vl->nama_alkes;  ?></td>
                        <td><input type="text"  class="form-control" name="qty[]" id="qty" value="<?php echo $vl->volume;  ?>" disabled></td>
                    </tr>
                    <?php }  ?>
                </table> </td></tr>
	    <tr><td></td><td>
            <a href="<?php echo site_url('realisasi_anggaran_covid_alkes')//site_url('realisasi_anggaran_covid/create/'.$id_alokasi_covid.'/'.$jenis_input.'') ?>" class="btn btn-primary waves-effect waves-themed">Kembali</a>
        </td></tr>
	</table>
	
</div>
</div>

            </div>
        </div>
    </div>
</main>
<script src="<?php echo base_url() ?>assets/smartadmin/js/vendors.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/app.bundle.js"></script>