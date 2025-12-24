<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<script src="https://code.jquery.com/jquery-2.2.4.js" integrity="sha256-iT6Q9iMJYuQiMWNd9lDyBUStIq/8PuOW33aOqmvFpqI=" crossorigin="anonymous"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
</head>
<body>

<input type="button" value="+" id="add_row" class="btn-primary" style="font-size: 14px;">
<table id="tbldet" class="table table-bordered table-striped table-hover" style="width:100%;margin:0 auto;">
  <thead>
    <tr>
      <th><p>Nama Barang</p></th>
      <th><p>Harga</p></th>
      <th><p>Qty</p></th>
      <th><p>Total</p></th>
      <th style="width:50px"><p>Aksi</p></th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>
          <select class="select2" name="det_brg" style="width:100%;">
          </select>
      </td>
      <td>10000</td>
      <td>4</td>
      <td>930000</td>
      <td><span class="btn btn-danger"><i class="fa fa-remove"></i></span></td>
    </tr>
  </tbody>
</table>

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
    $(".select2").each(function() {
      initializeSelect2($(this));
    });

//create new row
$("#add_row").click(function(e) {
  //new row
  $("#tbldet").append(
    '<tr>\
        <td>\
            <select class="select2" name="det_brg" style="width:100%;">\
            </select>\
        </td>\
        <td>10000</td>\
        <td>4</td>\
        <td>930000</td>\
        <td><span class="btn btn-danger"><i class="fa fa-remove"></i></span></td>\
    </tr>'
  );
  var newSelect=$("#tbldet").find(".select2").last();
  initializeSelect2(newSelect);
})
</script>

</body>
</html>
