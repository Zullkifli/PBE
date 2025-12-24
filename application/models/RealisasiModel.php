<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class RealisasiModel extends CI_Model
{
    public $table = 'realisasi';
    public $id = 'id';
    public $satker = 'kode_satker';
    public $order = 'DESC';
    public $orderable = array();
    public $default_order = array('total' => 'ASC');

    function __construct()
    {
        parent::__construct();
    }

    public function get_list_satker() {
        $this->db->select('a.nama_satker, a.kode_satker');
        $this->db->from('realisasi_23_24_detail a');
        $this->db->group_by('a.kode_satker');

        return $this->db->get()->result();
    }

    public function get($kode_satker) {
        // $user_role = $this->session->userdata('id_user_level');
        // $kode_satker    = $this->session->userdata('kode_satker');

        $this->db->select('a.*, b.nama_program, c.nama_kegiatan, d.nama_kro, e.nama_ro, f.nama_komponen');
        $this->db->from('realisasi_23_24_detail a');
        $this->db->join('u_realisasi_program b', 'a.program = b.no_program');
        $this->db->join('u_realisasi_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_realisasi_kro d', ' a.kro = d.no_kro');
        $this->db->join('u_realisasi_ro e', ' a.ro = e.no_ro');
        $this->db->join('u_realisasi_komponen f', 'a.komponen = f.no_komponen');

        // if ($user_role == 4) {
            $this->db->where('a.kode_satker', $kode_satker);
            $this->db->order_by('a.id', 'ASC');
            return $this->db->get()->result();
        // } else if ($user_role == 2) {
        //     return $this->db->get()->result();
        // }
    }

    public function get_by_id($id) {
        $this->db->select('a.*, b.nama_program, c.nama_kegiatan, d.nama_kro, e.nama_ro, f.nama_komponen, f.kode_komponen');
        $this->db->from('realisasi_23_24_detail a');
        $this->db->join('u_realisasi_program b', 'a.program = b.no_program');
        $this->db->join('u_realisasi_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_realisasi_kro d', ' a.kro = d.no_kro');
        $this->db->join('u_realisasi_ro e', ' a.ro = e.no_ro');
        $this->db->join('u_realisasi_komponen f', 'a.komponen = f.no_komponen');
        $this->db->where('a.id', $id);
        return $this->db->get('realisasi_23_24_detail')->row();
    }

    public function get_avg_output($kode_satker) {
        // $kode_satker    = $this->session->userdata('kode_satker');

        $this->db->select('AVG(persentase_output) as avg');
        $this->db->from('realisasi_23_24_detail');
        $this->db->where('kode_satker', $kode_satker);

        $datas = $this->db->get()->row();
        return $datas;
    }

    public function get_avg_anggaran($kode_satker) {
        // $kode_satker    = $this->session->userdata('kode_satker');

        $this->db->select('AVG(persentase_anggaran) as avg');
        $this->db->from('realisasi_23_24_detail');
        $this->db->where('kode_satker', $kode_satker);

        $datas = $this->db->get()->row();
        return $datas;
    }

    public function insert($data)
    {
        $this->db->insert('realisasi_23_24_detail', $data);
    }

    function update($id, $data)
    {
        $this->db->where($this->id, $id);
        $this->db->update('realisasi_23_24_detail', $data);
    }

    function delete($where)
    {
        $this->db->where($where);
        $this->db->delete('realisasi_23_24_detail');
    }

    public function getProgram()
    {
        $this->db->order_by('no_program', 'asc');
        $program = $this->db->get('u_realisasi_program');

        return $program->result_array();
    }

    public function getKegiatanOpt($programId)
    {
        $this->db->where('no_program', $programId);
        $this->db->order_by('kode_kegiatan', 'asc');

        $data_kegiatan = $this->db->get('u_realisasi_kegiatan');
        return $data_kegiatan->result_array();
    }

    public function getKroOpt($kegiatanId)
    {
        $this->db->where('no_kegiatan', $kegiatanId);
        $this->db->order_by('kode_kro', 'asc');

        $data_kro = $this->db->get('u_realisasi_kro');
        return $data_kro->result_array();
    }

    public function getRoOpt($kroId)
    {
        $this->db->where('no_kro', $kroId);
        $this->db->order_by('kode_ro', 'asc');

        $data_ro = $this->db->get('u_realisasi_ro');
        return $data_ro->result_array();
    }

    public function getKomponenOpt($roId)
    {
        $this->db->where('no_ro', $roId);
        $this->db->order_by('kode_komponen', 'asc');

        $data_komponen = $this->db->get('u_realisasi_komponen');
        return $data_komponen->result_array();
    }

    public function program($kode_satker)
    {
        $this->db->select('a.nama_satker, a.program, b.kode_program, b.nama_program');
        $this->db->from('realisasi_23_24_detail a');
        $this->db->join('u_realisasi_program b', 'a.program = b.no_program');
        $this->db->where('a.kode_satker', $kode_satker);
        $this->db->group_by('a.program');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function kegiatan($kode_satker, $program)
    {
        $this->db->select('a.*, b.kode_program, b.nama_program, c.kode_kegiatan, c.nama_kegiatan');
        $this->db->from('realisasi_23_24_detail a');
        $this->db->join('u_realisasi_program b', 'a.program = b.no_program');
        $this->db->join('u_realisasi_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->where('a.kode_satker', $kode_satker);
        $this->db->where('a.program', $program);
        $this->db->group_by('a.kegiatan');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function kro($kode_satker, $program, $kegiatan)
    {
        $this->db->select('a.*, b.kode_program, b.nama_program, c.kode_kegiatan, c.nama_kegiatan, d.kode_kro, d.nama_kro');
        $this->db->from('realisasi_23_24_detail a');
        $this->db->join('u_realisasi_program b', 'a.program = b.no_program');
        $this->db->join('u_realisasi_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_realisasi_kro d', ' a.kro = d.no_kro');
        $this->db->where('a.kode_satker', $kode_satker);
        $this->db->where('a.program', $program);
        $this->db->where('a.kegiatan', $kegiatan);
        $this->db->group_by('a.kro');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function ro($kode_satker, $program, $kegiatan, $kro)
    {
        $this->db->select('a.*, b.kode_program, b.nama_program, c.kode_kegiatan, c.nama_kegiatan, d.kode_kro, d.nama_kro, e.kode_ro, e.nama_ro');
        $this->db->from('realisasi_23_24_detail a');
        $this->db->join('u_realisasi_program b', 'a.program = b.no_program');
        $this->db->join('u_realisasi_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_realisasi_kro d', ' a.kro = d.no_kro');
        $this->db->join('u_realisasi_ro e', ' a.ro = e.no_ro');
        $this->db->where('a.kode_satker', $kode_satker);
        $this->db->where('a.program', $program);
        $this->db->where('a.kegiatan', $kegiatan);
        $this->db->where('a.kro', $kro);
        $this->db->group_by('a.ro');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function komponen($kode_satker, $program, $kegiatan, $kro, $ro)
    {
        $this->db->select('a.*, b.kode_program, b.nama_program, c.kode_kegiatan, c.nama_kegiatan, d.kode_kro, d.nama_kro, e.kode_ro, e.nama_ro, f.kode_komponen, f.nama_komponen');
        $this->db->from('realisasi_23_24_detail a');
        $this->db->join('u_realisasi_program b', 'a.program = b.no_program');
        $this->db->join('u_realisasi_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_realisasi_kro d', ' a.kro = d.no_kro');
        $this->db->join('u_realisasi_ro e', ' a.ro = e.no_ro');
        $this->db->join('u_realisasi_komponen f', 'a.komponen = f.no_komponen');
        $this->db->where('a.kode_satker', $kode_satker);
        $this->db->where('a.program', $program);
        $this->db->where('a.kegiatan', $kegiatan);
        $this->db->where('a.kro', $kro);
        $this->db->where('a.ro', $ro);

        $datas = $this->db->get()->result();
        return $datas;
    }
}