<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Report_dak_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
    }

    // get all dash
    function report($tahun_default)
    {
        //$satker = $this->session->userdata('id_satker');
        $sql='select a.id_satker, a.kode_satker, a.nama as nama_satker, b.nama_satker_jenis, c.file_ba, e.nama as nama_jenis_dak, f.nama as nama_kelompok_dak, d.nilai_alokasi, coalesce(d.tahun,0) as tahun from m_satker a  left join m_satker_jenis b on a.id_satker_jenis = b.id_satker_jenis left join (select * from m_dak_alokasi where tahun in ("'.$tahun_default.'")) d on a.id_satker = d.id_satker left join m_dak_alokasi d on a.id_satker = d.id_satker left join m_dak_jenis e on d.id_dak_jenis = e.id_dak_jenis left join m_dak_kelompok f on d.id_dak_kelompok = f.id_dak_kelompok left join t_upload_ba c on a.id_satker = c.id_satker';    
        $query = $this->db->query('select * from m_dak_alokasi');
        return $query->result_array();
    }

    function get_tahun_row()
    {
        //$satker = $this->session->userdata('id_satker');
        $this->db->select('tahun');
        $this->db->from('m_dak_alokasi');
        $this->db->order_by('tahun', 'DESC');
        $this->db->group_by('tahun');
        $query = $this->db->get();
        return $query->result();
    }

}
