<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class EsakipModel extends CI_Model
{
    public $table = 'e_sakip';
    public $id = 'id';
    public $order = 'DESC';
    public $orderable = array();
    public $default_order = array('id' => 'ASC');

    function __construct()
    {
        parent::__construct();
    }

    public function get() {
        $satker    = $this->session->userdata('nama');

        $this->db->select('a.*, b.jenis_dokumen AS jenis');
        $this->db->from('e_sakip a');
        $this->db->join('m_jenis_dokumen b', 'a.jenis_dokumen = b.id');
        $this->db->where('a.nama_satker', $satker);

        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('a.*, b.jenis_dokumen AS jenis');
        $this->db->from('e_sakip a');
        $this->db->join('m_jenis_dokumen b', 'a.jenis_dokumen = b.id');
        $this->db->where('a.id', $id);

        return $this->db->get()->result();
    }

    public function get_by_satker($nama_satker) {
        $this->db->select('a.*, b.jenis_dokumen AS jenis');
        $this->db->from('e_sakip a');
        $this->db->join('m_jenis_dokumen b', 'a.jenis_dokumen = b.id');
        $this->db->where('a.nama_satker', $nama_satker);

        return $this->db->get()->result();
    }

    public function insert($data) {
        $this->db->insert('e_sakip', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        $this->db->delete('e_sakip');
    }

    public function get_jenis_dokumen() {
        $this->db->order_by('id', 'asc');
        $data = $this->db->get('m_jenis_dokumen');

        return $data->result();
    }

    public function get_option_satker() {
        $this->db->select('a.nama_satker');
        $this->db->from('e_sakip a');
        $this->db->group_by('a.nama_satker');
        
        return $this->db->get()->result();
    }

    public function get_option_tahun() {
        $this->db->select('a.tahun');
        $this->db->from('e_sakip a');
        $this->db->group_by('a.tahun');
        
        return $this->db->get()->result();
    }

    public function countDokumen($satker) {
        $this->db->select('COUNT(id) AS total');
        $this->db->from('e_sakip');
        $this->db->where('nama_satker', $satker);

        return $this->db->get()->result();
    }

    // Ajax Datatable
    public function _datarekap_query($satker)
    {
        $this->orderable = ['nama_satker'];
        $this->db->select('*');

        if ($satker != 0) {
            $this->db->where('nama_satker', $satker);
        }
        $this->db->from('e_sakip');
        $this->db->group_by('nama_satker');

        if (isset($_POST['order'])) {
            $this->db->order_by($this->orderable[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->default_order)) {
            $order = $this->default_order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_datatables($satker)
    {
        $this->_datarekap_query($satker);
        if ($_POST['length'] != -1) $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered($satker)
    {
        $this->_datarekap_query($satker);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
}