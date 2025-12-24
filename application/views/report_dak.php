<main id="js-page-content" role="main" class="page-content">
    <div class="subheader">
        <h1 class="subheader-title">
            <?php
            if (!empty($_POST['th'])) {
                $tahun_default = $_POST['th'];
            } else {
                $tahun_default=date('Y');
            }
            ?>
            <i class='subheader-icon fal fa-chart-area'></i> Report DAK Alokasi Tahun <?php echo $tahun_default ?>
        </h1>

    </div>
    <?php 
    $jenis_satkerx = $this->session->userdata('id_jenis_satker');
    if($jenis_satkerx==1 || $jenis_satkerx==2 || $jenis_satkerx==4){ ?>
    <div class="row">
        <div class="col-xl-12">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>KELOLA DATA DAK ALOKASI</h2>
                    <div class="panel-toolbar">
                        <button class="btn btn-panel" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
                        <button class="btn btn-panel" data-action="panel-fullscreen" data-toggle="tooltip" data-offset="0,10" data-original-title="Fullscreen"></button>
                        <button class="btn btn-panel" data-action="panel-close" data-toggle="tooltip" data-offset="0,10" data-original-title="Close"></button>
                    </div>
                </div>

                <div class="panel-container show">
                    <div class="panel-content">
                        
                        <form method="POST" action="">
                        <div class="row mb-2">
                            <?php if($this->session->userdata('id_jenis_satker')==2){ ?>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Tahun</label>
                                    <select name="th" class="select2 form-control w-100" id="th">
                                        <?php 
                                        $this->db->where('tahun >','2018');
                                        $this->db->group_by('tahun');
                                        $query=$this->db->get('m_dak_alokasi');
                                        foreach ($query->result() as $dt) { ?>
                                            echo '<option value="<?php echo $dt->tahun ?>"<?php if($dt->tahun == $tahun_default) echo " selected"?>><?php echo $dt->tahun ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        <?php }elseif($this->session->userdata('id_jenis_satker')==1){?>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Tahun</label>
                                    <select name="th" class="select2 form-control w-100" id="th">
                                        <?php 
                                        $this->db->where('tahun >','2018');
                                        $this->db->group_by('tahun');
                                        $query=$this->db->get('m_dak_alokasi');
                                        foreach ($query->result() as $dt) { ?>
                                            echo '<option value="<?php echo $dt->tahun ?>"<?php if($dt->tahun == $tahun_default) echo " selected"?>><?php echo $dt->tahun ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Jenis Satker</label>
                                    <select name="jenis_satker" class="select2 form-control w-100" id="jenis_satker">
                                        <option value="">All</option>
                                        <?php 
                                        if (!empty($_POST['jenis_satker'])) {
                                            $jenis_satker = $_POST['jenis_satker'];
                                        } else {
                                            $jenis_satker='';
                                        }

                                        $this->db->where('isdeleted is null');
                                        $query=$this->db->get('m_satker_jenis');
                                        foreach ($query->result() as $dt) { ?>
                                            echo '<option value="<?php echo $dt->id_satker_jenis ?>"<?php if($dt->id_satker_jenis == $jenis_satker) echo " selected"?>><?php echo $dt->nama_satker_jenis ?></option>
                                        <?php } ?>
                                    </select>
                                </div>                                
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Kabupaten/Kota</label>
                                    <select name="kab" class="select2 form-control w-100" id="kab">
                                        <option value="">All</option>
                                        <?php 
                                        if (!empty($_POST['kab'])) {
                                            $kab = $_POST['kab'];
                                        } else {
                                            $kab='';
                                        }
                                        $id_prop=$this->session->userdata('id_provinsi');
                                        $this->db->where('id_provinsi',$id_prop);
                                        $query=$this->db->get('m_kota');
                                        foreach ($query->result() as $dt) { ?>
                                            echo '<option value="<?php echo $dt->id_kota ?>"<?php if($dt->id_kota == $kab) echo " selected"?>><?php echo $dt->nama_kota ?></option>
                                        <?php } ?>
                                    </select>
                                </div>                                
                            </div>
                            <?php }else{ ?>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Tahun</label>
                                    <select name="th" class="select2 form-control w-100" id="th">
                                        <?php 
                                        $this->db->where('tahun >','2018');
                                        $this->db->group_by('tahun');
                                        $query=$this->db->get('m_dak_alokasi');
                                        foreach ($query->result() as $dt) { ?>
                                            echo '<option value="<?php echo $dt->tahun ?>"<?php if($dt->tahun == $tahun_default) echo " selected"?>><?php echo $dt->tahun ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Jenis Satker</label>
                                    <select name="jenis_satker" class="select2 form-control w-100" id="jenis_satker">
                                        <option value="">All</option>
                                        <?php 
                                        if (!empty($_POST['jenis_satker'])) {
                                            $jenis_satker = $_POST['jenis_satker'];
                                        } else {
                                            $jenis_satker='';
                                        }

                                        $this->db->where('isdeleted is null');
                                        $query=$this->db->get('m_satker_jenis');
                                        foreach ($query->result() as $dt) { ?>
                                            echo '<option value="<?php echo $dt->id_satker_jenis ?>"<?php if($dt->id_satker_jenis == $jenis_satker) echo " selected"?>><?php echo $dt->nama_satker_jenis ?></option>
                                        <?php } ?>
                                    </select>
                                </div>                                
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Propinsi</label>
                                    <select name="prop" class="select2 form-control w-100" id="prop">
                                        <option value="">All</option>
                                        <?php 
                                        if (!empty($_POST['prop'])) {
                                            $prop = $_POST['prop'];
                                        } else {
                                            $prop='';
                                        }
                                        $query=$this->db->get('m_provinsi');
                                        foreach ($query->result() as $dt) { ?>
                                            echo '<option value="<?php echo $dt->id_provinsi ?>"<?php if($dt->id_provinsi == $prop) echo " selected"?>><?php echo $dt->nama_provinsi ?></option>
                                        <?php } ?>
                                    </select>
                                </div>                                
                            </div>
                            <!-- <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label" for="simpleinput">Kabupaten/Kota</label>
                                    <select name="kab" class="select2 form-control w-100" id="kab">
                                        <option value="">All</option>
                                        <?php 
                                        if (!empty($_POST['kab'])) {
                                            $kab = $_POST['kab'];
                                        } else {
                                            $kab='';
                                        }
                                        $query=$this->db->get('m_kota');
                                        foreach ($query->result() as $dt) { ?>
                                            echo '<option value="<?php echo $dt->id_kota ?>"<?php if($dt->id_kota == $kab) echo " selected"?>><?php echo $dt->nama_kota ?></option>
                                        <?php } ?>
                                    </select>
                                </div>                                
                            </div> -->
                            <?php } ?>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-sm btn-info mt-4">Submit</button>
                            </div>
                        </div>
                    </form>
                
<?php if($_SERVER['REQUEST_METHOD'] == 'POST'){ ?>
                        <table id="example" class="table table-bordered table-hover table-striped w-100">
                            <thead>
                                <tr>
                                    <th>Provinsi</th>
                                    <th>Kabupaten/Kota</th>
                                    <th>Jenis Satker</th>
                                    <th>Nama Satker</th>
                                    <th>Jenis DAK</th>
                                    <th>Kelompok DAK</th>
                                    <th>Upload BA</th>
                                    <th>Alokasi</th>
                                    <th>Persentase Kegiatan</th>
                                    <th>Persentase Realisasi</th>
                                </tr>
                            </thead>
<tbody>
    <?php 
if($this->session->userdata('id_jenis_satker')==1){
    $prop=$this->session->userdata('id_provinsi');
    $this->db->where('id_provinsi', $prop);
    $query=$this->db->get('m_provinsi');
    $ret = $query->row();
    $judul2=' Provinsi '.$ret->nama_provinsi;

    $where=" WHERE a.id_satker_jenis !=4 AND a.id_provinsi='".$prop."'";
        $jenis_satker=$_POST['jenis_satker'];
        if($jenis_satker != ''){
            $this->db->where('id_satker_jenis', $jenis_satker);
            $query=$this->db->get('m_satker_jenis');
            $ret = $query->row();
            //return $jenis_satkerx=$ret->nama_satker_jenis;
            $cari1=" AND a.id_satker_jenis='".$jenis_satker."'";
            $judul1= ' '.$ret->nama_satker_jenis;
        }else{
            $cari1="";
            $judul1="";
        }
            $kab=$_POST['kab'];
        if($kab != ''){
            $this->db->where('id_kota', $kab);
            $query=$this->db->get('m_kota');
            $ret = $query->row();
            //return $nama_kota=$ret->nama_kota;
            $cari3=" AND a.id_kota_kabupaten='".$kab."'";
            $judul3=' Kabupaten/Kota '.$ret->nama_kota;
        }else{
            $cari3="";
            $judul3="";
        }
    
    $kondisi=$where.$cari1.$cari3;
    $judul=$judul1.$judul2.$judul3;

}elseif($this->session->userdata('id_jenis_satker')==2){
    $jenis_satker=$this->session->userdata('id_jenis_satker');
    $kab=$this->session->userdata('id_kota_kabupaten');

    $this->db->where('id_kota', $kab);
    $query=$this->db->get('m_kota');
    $ret = $query->row();
    $cari3=" AND a.id_kota_kabupaten='".$kab."'";
    $judul3=' Kabupaten/Kota '.$ret->nama_kota;
    $kondisi="WHERE a.id_kota_kabupaten='".$kab."'";
    $judul=$judul3;
}else{
$where=" WHERE a.id_satker_jenis !=4";
    $jenis_satker=$_POST['jenis_satker'];
        if($jenis_satker != ''){
            $this->db->where('id_satker_jenis', $jenis_satker);
            $query=$this->db->get('m_satker_jenis');
            $ret = $query->row();
            //return $jenis_satkerx=$ret->nama_satker_jenis;
            $cari1=" AND a.id_satker_jenis='".$jenis_satker."'";
            $judul1= ' '.$ret->nama_satker_jenis;
        }else{
            $cari1="";
            $judul1="";
        }
    $prop=$_POST['prop'];
        if($prop != ''){
            $this->db->where('id_provinsi', $prop);
            $query=$this->db->get('m_provinsi');
            $ret = $query->row();
            //return $nama_provinsi=$ret->nama_provinsi;
            $cari2=" AND a.id_provinsi='".$prop."'";
            $judul2=' Provinsi '.$ret->nama_provinsi;
        }else{
            $cari2="";
            $judul2="";
        }
    // $kab=$_POST['kab'];
    //     if($kab != ''){
    //         $this->db->where('id_kota', $kab);
    //         $query=$this->db->get('m_kota');
    //         $ret = $query->row();
    //         //return $nama_kota=$ret->nama_kota;
    //         $cari3=" AND a.id_kota_kabupaten='".$kab."'";
    //         $judul3=' Kabupaten/Kota '.$ret->nama_kota;
    //     }else{
    //         $cari3="";
    //         $judul3="";
    //     }
        $kondisi=$where.$cari1.$cari2;
        $judul=$judul1.$judul2;

    }

        $sql="select a.id_satker,
        a.id_provinsi,
        aa.nama_provinsi,
        a.id_kota_kabupaten,
        aaa.nama_kota,
    a.kode_satker,
    a.nama as nama_satker,
        b.id_satker_jenis,
    b.nama_satker_jenis,
        d.id_dak_alokasi,
        d.id_dak_sub_bidang,
        d.tahun,
    e.nama as nama_jenis_dak,
    f.nama as nama_kelompok_dak,
        coalesce(d.nilai_alokasi,0) as nilai_alokasi
from m_satker a 
left join m_satker_jenis b on a.id_satker_jenis = b.id_satker_jenis
LEFT JOIN m_provinsi aa on a.id_provinsi=aa.id_provinsi
LEFT JOIN m_kota aaa on a.id_kota_kabupaten=aaa.id_kota
LEFT JOIN m_dak_alokasi d on a.id_satker=d.id_satker and d.tahun='".$tahun_default."' AND d.isdeleted=0
left join m_dak_jenis e on d.id_dak_jenis = e.id_dak_jenis
left join m_dak_kelompok f on d.id_dak_kelompok = f.id_dak_kelompok
".$kondisi."";
//var_dump($sql);
$query = $this->db->query($sql);
// foreach($query->result() as $report){
//     if(!empty($report->id_dak_alokasi)){
//     $qttl = $this->db->query("select id_rincian,COALESCE (SUM(total),0) as ttl from t_dak_rincian where id_dak_alokasi=".$report->id_dak_alokasi." and isdeleted=0")->row();
//     $did=$qttl->id_rincian;
//     $dttl=$qttl->ttl;
//     if($dttl > 0){
//     $persen_kegiatan=round($dttl/$report->nilai_alokasi*100,2);
// }else{
// $persen_kegiatan=0;
// }
//     }else{
//         $dttl=0;
//         $persen_kegiatan=0;
//     }
//     if($did != 0){
//         $qttl_real = $this->db->query("select COALESCE (SUM(a.realisasi_nilai),0) as ttl_real from t_realisasi a LEFT JOIN t_dak_rincian b on a.id_rincian=b.id_rincian where b.id_dak_alokasi='".$report->id_dak_alokasi."' and a.isdeleted=0")->row();
//         $dttl_real=$qttl_real->ttl_real;
//         if($dttl_real >0){
//         $persen_realisasi=round($dttl_real/$dttl*100,2);
//     }else{
//     	$persen_realisasi=0;
//     }
//     }else{
//         $persen_realisasi=0;
//     }
//    $qfile = $this->db->query("SELECT file_ba FROM t_upload_ba WHERE id_dak_alokasi = '".$report->id_dak_alokasi."'");

//     if ($qfile->num_rows() > 0) {
//         $rfile=$qfile->row();
//         $dfile=$rfile->file_ba;
//     }else{
//         $dfile='';
//     }


foreach($query->result() as $report){
    if(!empty($report->id_dak_alokasi) || $report->id_dak_alokasi > 0){
        $qttl = $this->db->query("select id_rincian,COALESCE (SUM(total),0) as ttl from t_dak_rincian where id_dak_alokasi=".$report->id_dak_alokasi." and isdeleted=0")->row();
        $did=$qttl->id_rincian;
        $dttl=$qttl->ttl;
    }else{
        $dttl=0;
        $did=0;
    }
        if($dttl > 0 && $report->nilai_alokasi > 0){
            $persen_kegiatan=round($dttl/$report->nilai_alokasi*100,2);
        }else{
            $persen_kegiatan=0;
        }

    if($did != 0){
        $qttl_real = $this->db->query("select COALESCE (SUM(a.realisasi_nilai),0) as ttl_real from t_realisasi a LEFT JOIN t_dak_rincian b on a.id_rincian=b.id_rincian where b.id_dak_alokasi='".$report->id_dak_alokasi."' and a.isdeleted=0")->row();
        $dttl_real=$qttl_real->ttl_real;
        if($dttl_real >0 && $dttl >0){
            $persen_realisasi=round($dttl_real/$dttl*100,2);
        }else{
            $persen_realisasi=0;
        }
    }else{
        $persen_realisasi=0;
    }
   $qfile = $this->db->query("SELECT file_ba FROM t_upload_ba WHERE id_dak_alokasi = '".$report->id_dak_alokasi."'");

    if ($qfile->num_rows() > 0) {
        $rfile=$qfile->row();
        $dfile=$rfile->file_ba;
    }else{
        $dfile='';
    }
 ?>
    <tr>
        <td><?php echo $report->nama_provinsi ?></td>
        <td><?php echo $report->nama_kota ?></td>
        <td><?php echo $report->nama_satker_jenis ?></td>
        <td><?php echo $report->nama_satker ?></td>
        <td><?php echo $report->nama_jenis_dak ?></td>
        <td><?php echo $report->nama_kelompok_dak ?></td>
        <td class="text-center"><?php 
                if($dfile==''){ 
                    echo '<div class="alert bg-danger-800 text-white p-1 m-0" role="alert">Belum</div>';
                }else{
                    echo '<div class="alert bg-success text-white p-1 m-0" role="alert"><a target="_blank" href="'.site_url('/upload_ba/'.$dfile).'">Sudah</a></div>';
                } ?>
        </td>
        <td class="text-right">Rp. <?php echo angka($report->nilai_alokasi) ?></td>
        <td class="text-center">
            <?php
                if($persen_kegiatan >=100){ 
                    echo '<div class="alert bg-success text-white p-1 m-0" role="alert">'.$persen_kegiatan.' %</div>';
                }elseif($persen_kegiatan < 100 && $persen_kegiatan >0){ 
                    echo '<div class="alert bg-warning text-white p-1 m-0" role="alert">'.$persen_kegiatan.' %</div>';
                }else{
                    echo '<div class="alert bg-danger-800 text-white p-1 m-0" role="alert">'.$persen_kegiatan.' %</div>';
                } ?>
        </td>  
        <td class="text-center">
            <?php
                if($persen_realisasi >=100){ 
                    echo '<div class="alert bg-success text-white p-1 m-0" role="alert">'.$persen_realisasi.' %</div>';
                }elseif($persen_realisasi < 100 && $persen_realisasi >0){ 
                    echo '<div class="alert bg-warning text-white p-1 m-0" role="alert">'.$persen_realisasi.' %</div>';
                }else{
                    echo '<div class="alert bg-danger-800 text-white p-1 m-0" role="alert">'.$persen_realisasi.' %</div>';
                } ?>
        </td>      
    </tr>
<?php } ?>
</tbody>
                        </table>
<?php } ?>
            </div>
        </div>
    
    </div>
    <?php } ?>
</main>
<script src="<?php echo base_url() ?>assets/smartadmin/js/vendors.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/app.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/datagrid/datatables/datatables.bundle.js"></script>
<script src="<?php echo base_url() ?>assets/smartadmin/js/datagrid/datatables/datatables.export.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        var tahun='<?php echo $tahun_default ?>';
        var judul='<?php echo $judul ?>';
    $('#example').DataTable({
        
                    responsive: true,
                    lengthChange: false,
                    dom:
                        /*  --- Layout Structure 
                            --- Options
                            l   -   length changing input control
                            f   -   filtering input
                            t   -   The table!
                            i   -   Table information summary
                            p   -   pagination control
                            r   -   processing display element
                            B   -   buttons
                            R   -   ColReorder
                            S   -   Select

                            --- Markup
                            < and >             - div element
                            <"class" and >      - div with a class
                            <"#id" and >        - div with an ID
                            <"#id.class" and >  - div with an ID and a class

                            --- Further reading
                            https://datatables.net/reference/option/dom
                            --------------------------------------
                         */
                        "<'row mb-3'<'col-sm-12 col-md-6 d-flex align-items-center justify-content-start'f><'col-sm-12 col-md-6 d-flex align-items-center justify-content-end'lB>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                    buttons: [
                        /*{
                            extend:    'colvis',
                            text:      'Column Visibility',
                            titleAttr: 'Col visibility',
                            className: 'mr-sm-3'
                        },*/
                        {
                            extend: 'pdfHtml5',
                            text: 'PDF',
                            titleAttr: 'Generate PDF',
                            className: 'btn-outline-danger btn-sm mr-1',
                            messageTop: 'Report DAK Alokasi Tahun '+tahun+' '+judul+''
                        },
                        {
                            extend: 'excelHtml5',
                            text: 'Excel',
                            titleAttr: 'Generate Excel',
                            className: 'btn-outline-success btn-sm mr-1',
                            messageTop: 'Report DAK Alokasi Tahun '+tahun+' '+judul+''
                        },
                        {
                            extend: 'print',
                            text: 'Print',
                            titleAttr: 'Print Table',
                            className: 'btn-outline-primary btn-sm',
                            messageTop: 'Report DAK Alokasi Tahun '+tahun+' '+judul+''
                        }
                    ]
    });
} );
</script>