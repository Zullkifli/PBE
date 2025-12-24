<style>
    .dataTables_wrapper .dataTables_filter {
        float: right;
    }

    .dataTables_wrapper .dataTables_length {
        float: left;
    }

    td.dt-center {
        text-align: center;
    }
</style>
<main id="js-page-content" role="main" class="page-content">
    <?php echo $this->session->userdata('message') <> '' ? $this->session->userdata('message') : ''; ?>
    <div id="panel-1" class="panel">
        <div class="panel-hdr">
            <h2>Rekap Data e-SAKIP</h2>
            <div class="panel-toolbar">
                <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
            </div>
        </div>

        <!-- Filter Form -->
        <div class="panel-container show">
            <div class="panel-content">
                <form id="form-filter">
                    <!-- <div class="row pb-2">
                        <div class="col-md-3 col-sm-12">
                            <label for="filterBy">Filter Berdasarkan:</label>
                        </div>
                        <div class="col-md-9 col-sm-12">
                            <select class="form-control" id="filterBy" name="filterBy" onChange="checkFilter(this.value)">
                                <option value='0'>-- Semua Data --</option>
                                <option value='1'>Satuan Kerja</option>
                                <option value='2'>Tahun Dokumen</option>
                            </select>
                        </div>
                    </div> -->
                    <div class="row pb-2" id="filter_satker">
                        <div class="col-md-3 col-sm-12">
                            <label for="filterSatker">Pilih Satuan Kerja:</label>
                        </div>
                        <div class="col-md-9 col-sm-12">
                            <select class="form-control" id="filterSatker" name="filterSatker">
                                <option value='0'>-- Semua Data --</option>
                                <?php foreach ($option_satker as $opt) { ?>
                                    <option value="<?= $opt->nama_satker ?>"><?= $opt->nama_satker ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <!-- <div class="row pb-2" id="filter_tahun" style="display: none;">
                        <div class="col-md-3 col-sm-12">
                            <label for="filterTahun">Pilih Tahun:</label>
                        </div>
                        <div class="col-md-9 col-sm-12">
                            <select class="form-control" id="filterTahun" name="filterTahun">
                                <?php foreach ($option_tahun as $opt) { ?>
                                    <option value="<?= $opt->tahun ?>"><?= $opt->tahun ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div> -->
                    <div class="row">
                        <div class="col-6">
                            <button type="button" id="btn-filter" class="btn btn-block btn-primary">Filter Data</button>
                        </div>
                        <div class="col-6">
                            <button type="button" id="btn-reset" class="btn btn-block btn-secondary">Hapus Filter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Rekap -->
        <div class="panel-container show">
            <div class="panel-content">
                <table id="rekap" class="table table-bordered table-striped">
                    <thead class="thead-themed">
                        <tr>
                            <th style="text-align:center; vertical-align:middle;">No</th>
                            <th style="text-align:center; vertical-align:middle;">Nama Satuan Kerja</th>
                            <th style="text-align:center; vertical-align:middle;">Total Dokumen</th>
                            <th style="text-align:center; vertical-align:middle;"></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/vendors.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/app.bundle.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.7/js/responsive.bootstrap4.min.js"></script>
<script>
    // function checkFilter(value) {
    //     const rowFilterSatker = document.getElementById("filter_satker")
    //     const rowFilterTahun = document.getElementById("filter_tahun")

    //     if (value == 1) {
    //         rowFilterSatker.style.display = 'flex'
    //         rowFilterTahun.style.display = 'none'
    //     } else if (value == 2) {
    //         rowFilterSatker.style.display = 'none'
    //         rowFilterTahun.style.display = 'flex'
    //     } else {
    //         rowFilterSatker.style.display = 'none'
    //         rowFilterTahun.style.display = 'none'
    //     }
    // }

    $(document).ready(function() {
        filterRekap()

        var base_url = "<?= base_url() ?>"
        var table;

        function filterRekap(satker = 0) {
            table = $('#rekap').DataTable({
                "order": [],
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Maaf, tidak ada data yang ditemukan",
                    "processing": "Sedang mengambil data...",
                    "paginate": {
                        "sPrevious": "<",
                        "sNext": ">"
                    }
                },
                "info": false,
                "scrollX": true,
                "scrollXInner": "100%",
                "scrollCollapse": true,
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": '<?= site_url("e_sakip/get_rekap_data") ?>',
                    "type": "POST",
                    "data": {
                        satker: satker,
                    },
                    error: function(xhr, ajaxOptions, thrownError) {
                        console.log(xhr.status);
                        console.log(xhr.responseText);
                        console.log(thrownError);
                    },
                },
                "deferRender": true,
                "columnDefs": [{
                    "className": "dt-center",
                    "targets": "_all"
                }]
            });
        }

        $('#btn-filter').click(function() {
            var filterSatker = $('#filterSatker').val()

            if (filterSatker != 0) {
                $('#rekap').DataTable().destroy();
                filterRekap(filterSatker)
            }
        });

        $('#btn-reset').click(function() {
            $('#form-filter')[0].reset()
            // table.ajax.reload()
            $('#rekap').DataTable().destroy();
            filterRekap()
        });
    })
</script>