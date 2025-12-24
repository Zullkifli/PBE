<?php //print_r($data);

$total_akumulasi_akhir = ($this->router->fetch_method() == 'update') ? ($total_akumulasi_akhir - $inputan_nilai) : $total_akumulasi_akhir ?>
<main id="js-page-content" role="main" class="page-content">
<div id="load_data"></div>
<div class="row">
    <div class="col-xl-12">
        <div id="panel-1" class="panel">
            <div class="panel-hdr">
                <h2>INPUT DATA REALISASI <?php echo ($jenis_input == 'kontrak') ? 'KONTRAK' : 'PEMBAYARAN'; ?></h2>
                <div class="panel-toolbar">
                    <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                    <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                    <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                </div>
            </div>
            <div class="panel-container show">
                <div class="panel-content">
            <form action="<?php echo $action; ?>" method="post">
            <input  type="hidden" value="<?php echo $this->router->fetch_method(); ?>" id="nm_aksi" name="nm_aksi">
            <input type="hidden" class="form-control" name="id_alokasi_covid" id="id_alokasi_covid" placeholder="Id Alokasi Covid" value="<?php echo $id_alokasi_covid; ?>" />
            <input type="hidden" class="form-control" name="jenis_input" id="jenis_input" placeholder="Jenis Input" value="<?php echo $jenis_input; ?>" />
<table class='table table-striped'>
        <?php /*
        <tr><td width='200'>Sub Kegiatan <?php echo form_error('id_sub_kegiatan') ?></td><td><?php echo select2_dinamis('id_sub_kegiatan', 'm_sub_kegiatan_anggaran_covid', 'nama_sub_kegiatan', 'id',(!empty($id_sub_kegiatan)) ? $id_sub_kegiatan : '' ); ?></td></tr>
        */ ?>
        <tr>
            <td>Kegiatan</td>
            <td><?php echo $record[0]['nama_kegiatan']; ?>
                <input type="hidden" name="id_sub_kegiatan" value="0">
            </td>
        </tr>
        <?php /*
        <tr>
            <td>Output</td>
            <td><?php echo $record[0]['nama_sub_kegiatan']; ?></td>
        </tr>
        <tr>
            <td>Akun Belanja</td>
            <td><?php echo $record[0]['nama_output']; ?></td>
        </tr>
        */ ?>
        <?php if($jenis_input == 'pembayaran'){ ?>
        <tr>
            <td>Kategori Kontrak</td>
            <td>
                <select name="kategori_kontrak" class="form-control">
                    <option value="kontraktual" <?php echo ($kategori_kontrak == 'kontraktual') ? 'selected' : '' ?>>Kontraktual</option>
                    <option value="non-kontraktual" <?php echo ($kategori_kontrak == 'non-kontraktual') ? 'selected' : '' ?>> Non Kontraktual</option>
                </select>
            </td>
        </tr>
        <?php }else{ echo '<input type="hidden" name="kategori_kontrak" value="kontraktual">'; } ?>
        <tr>
            <td width='200'>Total Akumulasi Akhir <?php echo form_error('total_akumulasi_akhir') ?></td>
            <td><input type="text" class="form-control" name="total_akumulasi_akhir" id="total_akumulasi_akhir" placeholder="Total Akumulasi Akhir" readonly="readonly" value="<?php echo (empty($total_akumulasi_akhir)) ? 0 : $total_akumulasi_akhir ; ?>" /></td>
        </tr>
	    <tr>
            <td width='200'>Inputan Nilai <?php echo form_error('inputan_nilai') ?></td>
            <td><input type="text" required="required" onchange="kalkulasi()" autocomplete="off" onkeyup="kalkulasi()" class="form-control" name="inputan_nilai" id="inputan_nilai" placeholder="Inputan Nilai" value="<?php echo $inputan_nilai; ?>" /></td>
        </tr>
	    <tr style="pointer-events: none; opacity: 0.8;">
            <td width='200'>Alokasi Akhir <?php echo form_error('alokasi_akhir') ?></td>
            <td><input type="text" class="form-control" name="alokasi_akhir" id="alokasi_akhir" readonly="readonly" placeholder="Alokasi Akhir" value="<?php echo $alokasi_akhir; ?>" /></td>
        </tr style="pointer-events: none; opacity: 0.8;">
	    <tr style="pointer-events: none; opacity: 0.8;"><td width='200'>Total Akumulasi Rp <?php echo form_error('total_akumulasi_rp') ?></td><td><input type="text" class="form-control" name="total_akumulasi_rp" readonly="readonly" id="total_akumulasi_rp" placeholder="Total Akumulasi Rp" value="<?php echo $total_akumulasi_rp; ?>" /></td></tr>
	    <tr style="pointer-events: none; opacity: 0.8;"><td width='200'>Total Akumulasi Percen <?php echo form_error('total_akumulasi_percen') ?></td><td><input type="text" class="form-control" name="total_akumulasi_percen" readonly="readonly" id="total_akumulasi_percen" placeholder="Total Akumulasi Percen" value="<?php echo $total_akumulasi_percen; ?>" /></td></tr>
	    
        <tr>
            <td colspan="2">
                <table class="table table-condensed" id="tbldet">
                    <tr style="background-color: #0075EA; font-weight: bold;color: #fff;">
                        <td colspan="3">Tambahkan alkes jika ada</td>
                    </tr>
                    <tr>
                        <td colspan="3"><input type="button" value="Tambah Item" id="add_row" class="btn-primary" style="font-size: 14px;"></td>
                    </tr>
                    <tr>
                        <td width="80%">Alkes <?php ///print_r($detail_alkes); ?></td>
                        <td>Volume</td>
                        <td>Aksi</td>
                    </tr>
                    <?php if(empty($detail_alkes)){ ?>
                    <!-- <tr>
                        <td><select class="select2" name="nama_item_alkes[]" style="width:100%;"> </select></td>
                        <td><input type="text"  class="form-control" name="qty[]" id="qty"></td>
                        <td><input type="button" value="+" id="add_row" class="btn-primary" style="font-size: 14px;"></td>
                    </tr> -->
                    <?php }else{
                     foreach ($detail_alkes as $key => $vl) {
                    ?>
                    <tr id="<?php echo $key ?>">
                        <td><input type="hidden" readonly="readonly"  class="form-control" name="nama_item_alkes[]" id="nama_item_alkes" value="<?php echo $vl->id_barang;  ?>">
                            <input type="text" readonly="readonly"  class="form-control" name="nama_item_alkes_v[]" id="nama_item_alkes_v" value="<?php echo $vl->nama_alkes;  ?>">
                        </td>
                        <td><input type="text" readonly="readonly"  class="form-control" name="qty[]" id="qty" value="<?php echo $vl->volume;  ?>"></td>
                        <td><input type="button" value="-" onclick="delete_row(<?php echo $key ?>);" class="btn-danger" style="font-size: 14px;"></td>
                    </tr>
                    <?php } } ?>
                    <tbody id="list_row_alkes">
                        
                    </tbody>
                </table>
            </td>
        </tr>
	    <tr><td></td><td><input type="hidden" name="id" value="<?php echo $id; ?>" /> 
	    <button type="submit" class="btn btn-warning waves-effect waves-themed"><i class="fal fa-save"></i> <?php echo $button ?></button> 
	    <a href="<?php echo site_url('realisasi_anggaran_covid_alkes') ?>" class="btn btn-info waves-effect waves-themed"><i class="fal fa-sign-out"></i> Kembali</a></td></tr>
	</table></form>        </div>
</div>

            </div>
        </div>
    </div>
</main>
<script src="<?php echo base_url() ?>assets/smartadmin/js/vendors.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/app.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/formplugins/select2/select2.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/formplugins/bootstrap-datepicker/bootstrap-datepicker.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/kostum.js"></script>
 <script src="<?php echo base_url() ?>assets/smartadmin/js/bootstrap3-typeahead.js"></script>
<script src="https://cdn.jsdelivr.net/npm/autonumeric@4.1.0"></script>
<script type="text/javascript">
    const total_akumulasi_akhir =  new AutoNumeric('#total_akumulasi_akhir', 'commaDecimalCharDotSeparator');
    const inputan_nilai =  new AutoNumeric('#inputan_nilai', 'commaDecimalCharDotSeparator');
    const alokasi_akhir =  new AutoNumeric('#alokasi_akhir', 'commaDecimalCharDotSeparator');
    const total_akumulasi_rp_auto =  new AutoNumeric('#total_akumulasi_rp', 'commaDecimalCharDotSeparator');
    

    $('#load_data').load('<?php echo base_url('Realisasi_anggaran_covid_alkes/index_child/'.$id_alokasi_covid.'/'.$jenis_input.'') ?>');
    function kalkulasi() {
        //var total_akumulasi_rp = Number($('#total_akumulasi_akhir').val()) + Number($('#inputan_nilai').val()); 
        const total_akumulasi_rp = Number(total_akumulasi_akhir.rawValue) + Number(inputan_nilai.rawValue);
        // var total_akumulasi_percen = ( (total_akumulasi_rp / Number($('#alokasi_akhir').val())) * 100 );
        const total_akumulasi_percen = ((Number(total_akumulasi_rp) / Number(alokasi_akhir.rawValue)) * 100);

        if(Number(total_akumulasi_rp) <= Number(alokasi_akhir.rawValue)){
         if($('#nm_aksi').val() == 'create'){
         new AutoNumeric('#total_akumulasi_rp', Number(total_akumulasi_rp),'commaDecimalCharDotSeparator');
         }else{
         $('#total_akumulasi_rp').val(total_akumulasi_rp);
         }
         $('#total_akumulasi_percen').val(total_akumulasi_percen.toFixed(2));
        }else{
        	//alert('nominal inputan melebih alokasi akhir');
        	$('#total_akumulasi_rp').val('');
            $('#total_akumulasi_percen').val('');
            $('#inputan_nilai').val('');
        }
    }
</script>
<script type="text/javascript">

 function initializeSelect2(selectElementObj) {
  selectElementObj.select2({
    ajax: {
        url: "<?php echo base_url('m_alokasi_anggaran_covid_alkes/m_alkes_api') ?>",
        dataType: "json",
        type:"GET",
        delay: 250,
        data: function (params) {
            return {
                q: params.term
            }
        },
        processResults: function (data) {
            return {
                results: $.map(data, function (item) {
                  return {
                    id:item.kode_alkes,
                    text:item.nama_alkes
                  }
                })
            };
        },
        cache: false
    }
  });
};
$( document ).ready(function() {
    $(".select22").each(function() {
      initializeSelect2($(this));
    });
});
    

//create new row
$("#add_row").click(function(e) {
   var nomor = parseInt($("#tbldet tr:last").attr("id"));
   if(!isNaN(nomor) && nomor !="" && nomor !=undefined)
    nomor=nomor;
  else
    nomor=0;
  //new row
  nomor++;
  $("#tbldet").append(
    '<tr id="'+nomor+'">\
        <td>\
            <select class="select22" name="nama_item_alkes[]" style="width:100%;">\
            </select>\
        </td>\
        <td><input type="text"  class="form-control" name="qty[]" id="qty"></td>\
        <td><input type="button" value="-" onclick="delete_row('+nomor+');" class="btn-danger" style="font-size: 14px;"></td>\
    </tr>'
  );
  var newSelect=$("#tbldet").find(".select22").last();
  initializeSelect2(newSelect);
})

function delete_row(x)
{
    $('#'+x).remove();
}
</script>
