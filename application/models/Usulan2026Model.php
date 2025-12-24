<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Usulan2026Model extends CI_Model
{

    public $table = 'usulan_2026';
    public $id = 'id';
    public $satker = 'kode_satker';
    public $order = 'DESC';
    public $orderable = array();
    public $default_order = array('total' => 'ASC');

    function __construct()
    {
        parent::__construct();
    }

    public function _datarekap_query($program, $kegiatan, $kro, $ro, $komponen)
    {
        if ($program == 0 && $kegiatan == 0 && $kro == 0 && $ro == 0 && $komponen == 0) {
            $this->db->select('SUM(a.pembiayaan_26) as total');
        }

        if ($program != 0 && $kegiatan == 0) {
            $this->orderable = ['d.kode_kegiatan', 'd.nama_kegiatan', 'total'];
            $this->db->select('d.kode_kegiatan as kode, d.nama_kegiatan as nama, SUM(a.pembiayaan_26) as total');
            $this->db->where('a.program', $program);
            $this->db->group_by('a.kegiatan');
        }

        if ($kegiatan != 0 && $kro == 0) {
            $this->orderable = ['d.kode_kro', 'd.nama_kro', 'total'];
            $this->db->select('e.kode_kro as kode, e.nama_kro as nama, SUM(a.pembiayaan_26) as total');
            $this->db->where('a.program', $program);
            $this->db->where('a.kegiatan', $kegiatan);
            $this->db->group_by('a.kro');
        }

        if ($kro != 0 && $ro == 0) {
            $this->orderable = ['d.kode_ro', 'd.nama_ro', 'total'];
            $this->db->select('f.kode_ro as kode, f.nama_ro as nama, SUM(a.pembiayaan_26) as total');
            $this->db->where('a.program', $program);
            $this->db->where('a.kegiatan', $kegiatan);
            $this->db->where('a.kro', $kro);
            $this->db->group_by('a.ro');
        }

        if ($ro != 0 && $komponen == 0) {
            $this->orderable = ['d.kode_komponen', 'd.nama_komponen', 'total'];
            $this->db->select('g.kode_komponen as kode, g.nama_komponen as nama, SUM(a.pembiayaan_26) as total');
            $this->db->where('a.program', $program);
            $this->db->where('a.kegiatan', $kegiatan);
            $this->db->where('a.kro', $kro);
            $this->db->where('a.ro', $ro);
            $this->db->group_by('a.komponen');
        }

        $this->db->from('usulan_2026_rincian a');
        $this->db->join('m_satker b', 'a.kode_satker = b.kode_satker');
        $this->db->join('u_program c', 'a.program=c.no_program');
        $this->db->join('u_kegiatan d', 'a.kegiatan=d.no_kegiatan');
        $this->db->join('u_kro26 e', 'a.kro=e.no_kro');
        $this->db->join('u_ro26 f', 'a.ro=f.no_ro');
        $this->db->join('u_komponen26 g', 'a.komponen=g.no_komponen');

        if (isset($_POST['order'])) {
            $this->db->order_by($this->orderable[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->default_order)) {
            $order = $this->default_order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_datatables($program, $kegiatan, $kro, $ro, $komponen)
    {
        $this->_datarekap_query($program, $kegiatan, $kro, $ro, $komponen);
        if ($_POST['length'] != -1) $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered($program, $kegiatan, $kro, $ro, $komponen)
    {
        $this->_datarekap_query($program, $kegiatan, $kro, $ro, $komponen);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    //! Get All
    function get_all()
    {
        $kode_satker = $this->session->userdata('kode_satker');
        $user_role = $this->session->userdata('id_user_level');

        $this->db->select('a.*, SUM(b.pembiayaan_26) as total_rincian');
        $this->db->from('usulan_2026 a');
        $this->db->join('usulan_2026_rincian b', 'a.id = b.id_usulan', 'left');
        $this->db->order_by($this->id, $this->order);
        $this->db->group_by('a.id');

        if ($user_role == 4) {
            $this->db->where('a.kode_satker', $kode_satker);
            return $this->db->get()->result();
        } else if ($user_role == 2) {
            return $this->db->get()->result();
        }
    }

    //! Get Data by ID
    function get_by_id($id)
    {
        $this->db->where($this->id, $id);
        return $this->db->get($this->table)->row();
    }

    function get_by_kode_satker($kode_satker)
    {
        $this->db->where('kode_satker', $kode_satker);
        return $this->db->get($this->table)->row();
    }

    //! Insert Data
    function insert($data)
    {
        $this->db->insert($this->table, $data);
    }

    public function changeAkses($data)
    {
        $this->db->where('id_setting', 2);
        $this->db->update('tbl_setting', $data);
    }

    public function getAkses()
    {
        $this->db->where('id_setting', 2);
        $akses = $this->db->get('tbl_setting');

        return $akses->result_array();
    }

    //! Update Data
    function update($id, $data)
    {
        $this->db->where($this->id, $id);
        $this->db->update($this->table, $data);
    }

    //! Delete Data
    function delete($id)
    {
        $this->db->where($this->id, $id);
        $this->db->delete($this->table);
    }

    public function get_rincian($id_usulan)
    {
        $user_role = $this->session->userdata('id_user_level');
        $kode_satker    = $this->session->userdata('kode_satker');

        $this->db->select('a.*, b.nama_program, c.nama_kegiatan, d.nama_kro, e.nama_ro, f.nama_komponen, g.nama_satuan, h.nama_lokus, i.nama_pembiayaan');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->join('u_kegiatan26 c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_kro26 d', ' a.kro = d.no_kro');
        $this->db->join('u_ro26 e', ' a.ro = e.no_ro');
        $this->db->join('u_komponen26 f', 'a.komponen = f.no_komponen');
        $this->db->join('u_satuan g', ' a.satuan = g.no_satuan');
        $this->db->join('u_lokus h', 'a.lokus = h.no_lokus');
        $this->db->join('u_pembiayaan i', 'a.pembiayaan = i.no_pembiayaan');
        $this->db->where('a.id_usulan', $id_usulan);

        if ($user_role == 4) {
            $this->db->where('a.kode_satker', $kode_satker);
            $this->db->order_by('a.id', 'ASC');
            return $this->db->get()->result();
        } else if ($user_role == 2) {
            return $this->db->get()->result();
        }
    }

    public function get_sum_pembiayaan_26($id_usulan)
    {
        $this->db->select('SUM(pembiayaan_26) as total');
        $this->db->from('usulan_2026_rincian');
        $this->db->where('id_usulan', $id_usulan);

        $datas = $this->db->get()->row();
        return $datas;
    }

    public function get_limit_lokus($id_usulan)
    {
        $this->db->select('a.*, b.nama_lokus');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_lokus b', 'a.lokus = b.no_lokus');
        $this->db->where('a.id_usulan', $id_usulan);
        $this->db->limit(1);
        return $this->db->get('usulan_2026_rincian')->row();
    }

    public function cetak_rincian($id_usulan)
    {
        $this->db->select('a.*, b.kode_program, b.nama_program, c.kode_kegiatan, c.nama_kegiatan, d.kode_kro, d.nama_kro, e.kode_ro, e.nama_ro, f.kode_komponen, f.nama_komponen, g.nama_satuan, h.nama_lokus, i.nama_pembiayaan');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->join('u_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_kro26 d', ' a.kro = d.no_kro');
        $this->db->join('u_ro26 e', ' a.ro = e.no_ro');
        $this->db->join('u_komponen26 f', 'a.komponen = f.no_komponen');
        $this->db->join('u_satuan g', ' a.satuan = g.no_satuan');
        $this->db->join('u_lokus h', 'a.lokus = h.no_lokus');
        $this->db->join('u_pembiayaan i', 'a.pembiayaan = i.no_pembiayaan');
        $this->db->where('a.id_usulan', $id_usulan);

        $datas = $this->db->get()->result_array();

        return $datas;
    }

    public function program($id_usulan)
    {
        $this->db->select('a.program, b.kode_program, b.nama_program');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->where('a.id_usulan', $id_usulan);
        $this->db->group_by('a.program');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function rekapProgram($kode_satker = null)
    {
        $this->db->select('a.program, b.kode_program, b.nama_program, SUM(a.pembiayaan_26) as total_program');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        if ($kode_satker != null) {
            $this->db->where('a.kode_satker', $kode_satker);
        }
        $this->db->group_by('a.program');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function kegiatan($id_usulan, $program)
    {
        $this->db->select('a.*, b.kode_program, b.nama_program, c.kode_kegiatan, c.nama_kegiatan');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->join('u_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->where('a.id_usulan', $id_usulan);
        $this->db->where('a.program', $program);
        $this->db->group_by('a.kegiatan');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function rekapKegiatan($program, $kode_satker = null)
    {
        $this->db->select('a.kegiatan, c.kode_kegiatan, c.nama_kegiatan, SUM(a.pembiayaan_26) as total_kegiatan');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->join('u_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->where('a.program', $program);
        if ($kode_satker != null) {
            $this->db->where('a.kode_satker', $kode_satker);
        }
        $this->db->group_by('a.kegiatan');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function kro($id_usulan, $program, $kegiatan)
    {
        $this->db->select('a.*, b.kode_program, b.nama_program, c.kode_kegiatan, c.nama_kegiatan, d.kode_kro, d.nama_kro,
            SUM(target_26) as sum_target_26, SUM(target_27) as sum_target_27, SUM(target_28) as sum_target_28, SUM(target_29) as sum_target_29,
            SUM(pembiayaan_26) as sum_pem_26, SUM(pembiayaan_27) as sum_pem_27, SUM(pembiayaan_28) as sum_pem_28, SUM(pembiayaan_29) as sum_pem_29,
        ');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->join('u_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_kro26 d', ' a.kro = d.no_kro');
        $this->db->where('a.id_usulan', $id_usulan);
        $this->db->where('a.program', $program);
        $this->db->where('a.kegiatan', $kegiatan);
        $this->db->group_by('a.kro');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function rekapKro($program, $kegiatan, $kode_satker = null)
    {
        $this->db->select('a.kro, d.kode_kro, d.nama_kro, SUM(a.pembiayaan_26) as total_kro');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->join('u_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_kro26 d', ' a.kro = d.no_kro');
        $this->db->where('a.program', $program);
        $this->db->where('a.kegiatan', $kegiatan);
        if ($kode_satker != null) {
            $this->db->where('a.kode_satker', $kode_satker);
        }
        $this->db->group_by('a.kro');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function ro($id_usulan, $program, $kegiatan, $kro)
    {
        $this->db->select('a.*, b.kode_program, b.nama_program, c.kode_kegiatan, c.nama_kegiatan, d.kode_kro, d.nama_kro, e.kode_ro, e.nama_ro,
            SUM(target_26) as sum_target_26, SUM(target_27) as sum_target_27, SUM(target_28) as sum_target_28, SUM(target_29) as sum_target_29,
            SUM(pembiayaan_26) as sum_pem_26, SUM(pembiayaan_27) as sum_pem_27, SUM(pembiayaan_28) as sum_pem_28, SUM(pembiayaan_29) as sum_pem_29,
        ');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->join('u_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_kro26 d', ' a.kro = d.no_kro');
        $this->db->join('u_ro26 e', ' a.ro = e.no_ro');
        $this->db->where('a.id_usulan', $id_usulan);
        $this->db->where('a.program', $program);
        $this->db->where('a.kegiatan', $kegiatan);
        $this->db->where('a.kro', $kro);
        $this->db->group_by('a.ro');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function rekapRo($program, $kegiatan, $kro, $kode_satker = null)
    {
        $this->db->select('a.ro, e.kode_ro, e.nama_ro, SUM(a.pembiayaan_26) as total_ro');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->join('u_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_kro26 d', ' a.kro = d.no_kro');
        $this->db->join('u_ro26 e', ' a.ro = e.no_ro');
        $this->db->where('a.program', $program);
        $this->db->where('a.kegiatan', $kegiatan);
        $this->db->where('a.kro', $kro);
        if ($kode_satker != null) {
            $this->db->where('a.kode_satker', $kode_satker);
        }
        $this->db->group_by('a.ro');

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function komponen($id_usulan, $program, $kegiatan, $kro, $ro)
    {
        $this->db->select('a.*, b.kode_program, b.nama_program, c.kode_kegiatan, c.nama_kegiatan, d.kode_kro, d.nama_kro, e.kode_ro, e.nama_ro, f.kode_komponen, f.nama_komponen, g.nama_satuan,');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->join('u_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_kro26 d', ' a.kro = d.no_kro');
        $this->db->join('u_ro26 e', ' a.ro = e.no_ro');
        $this->db->join('u_komponen26 f', 'a.komponen = f.no_komponen');
        $this->db->join('u_satuan g', ' a.satuan = g.no_satuan');
        $this->db->where('a.id_usulan', $id_usulan);
        $this->db->where('a.program', $program);
        $this->db->where('a.kegiatan', $kegiatan);
        $this->db->where('a.kro', $kro);
        $this->db->where('a.ro', $ro);

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function rekapKomponen($program, $kegiatan, $kro, $ro, $kode_satker = null)
    {
        $this->db->select('a.komponen, f.kode_komponen, f.nama_komponen, SUM(a.pembiayaan_26) as total_komponen');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->join('u_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_kro26 d', ' a.kro = d.no_kro');
        $this->db->join('u_ro26 e', ' a.ro = e.no_ro');
        $this->db->join('u_komponen26 f', 'a.komponen = f.no_komponen');
        $this->db->join('u_satuan g', ' a.satuan = g.no_satuan');
        $this->db->where('a.program', $program);
        $this->db->where('a.kegiatan', $kegiatan);
        $this->db->where('a.kro', $kro);
        $this->db->where('a.ro', $ro);
        if ($kode_satker != null) {
            $this->db->where('a.kode_satker', $kode_satker);
        }

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function sub_total($id_usulan)
    {
        $this->db->select('SUM(pembiayaan_26) as total_pembiayaan_26, SUM(pembiayaan_27) as total_pembiayaan_27, SUM(pembiayaan_28) as total_pembiayaan_28, SUM(pembiayaan_29) as total_pembiayaan_29');
        $this->db->from('usulan_2026_rincian');
        $this->db->where('id_usulan', $id_usulan);

        $datas = $this->db->get()->result();
        return $datas;
    }

    public function rekapTotalPembiayaan26($kode_satker = null)
    {
        $this->db->select('SUM(pembiayaan_26) as total_keseluruhan');
        $this->db->from('usulan_2026_rincian');
        if ($kode_satker != null) {
            $this->db->where('kode_satker', $kode_satker);
        }

        $datas = $this->db->get()->row();
        return $datas;
    }

    public function sub_total_sumber($id_usulan, $sumber)
    {
        $this->db->select('SUM(pembiayaan_26) as total_pembiayaan_26');
        $this->db->from('usulan_2026_rincian');
        $this->db->where('id_usulan', $id_usulan);
        $this->db->where('pembiayaan', $sumber);

        $datas = $this->db->get()->row();
        return $datas;
    }

    public function get_rincian_by_id($id)
    {
        $this->db->select('a.*, b.nama_program, c.nama_kegiatan, d.nama_kro, e.nama_ro, f.nama_komponen, f.kode_komponen, g.nama_satuan, h.nama_lokus, i.nama_pembiayaan');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('u_program b', 'a.program = b.no_program');
        $this->db->join('u_kegiatan c', ' a.kegiatan = c.no_kegiatan');
        $this->db->join('u_kro26 d', ' a.kro = d.no_kro');
        $this->db->join('u_ro26 e', ' a.ro = e.no_ro');
        $this->db->join('u_komponen26 f', 'a.komponen = f.no_komponen');
        $this->db->join('u_satuan g', ' a.satuan = g.no_satuan');
        $this->db->join('u_lokus h', 'a.lokus = h.no_lokus');
        $this->db->join('u_pembiayaan i', 'a.pembiayaan = i.no_pembiayaan');
        $this->db->where('a.id', $id);
        return $this->db->get('usulan_2026_rincian')->row();
    }

    public function insert_rincian($data, $table)
    {
        $this->db->insert($table, $data);
    }

    function update_rincian($id, $data)
    {
        $this->db->where($this->id, $id);
        $this->db->update('usulan_2026_rincian', $data);
    }

    function delete_rincian($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }

    public function download($id, $table)
    {
        $data = $this->db->get_where($table, ['id' => $id])->row();
        return $data;
    }

    public function getProgram()
    {
        $user_role = $this->session->userdata('id_user_level');
        if ($user_role == 4) $this->db->where('role', $user_role);
        $this->db->order_by('no_program', 'asc');
        $program = $this->db->get('u_program');

        return $program->result_array();
    }

    public function getSatker()
    {
        $this->db->where('id_satker_jenis', 3);
        $satker = $this->db->get('m_satker');

        return $satker->result_array();
    }

    public function getKegiatanOpt($programId)
    {
        $this->db->where('no_program', $programId);
        $this->db->order_by('kode_kegiatan', 'asc');

        $data_kegiatan = $this->db->get('u_kegiatan26');
        return $data_kegiatan->result_array();
    }

    public function getKroOpt($kegiatanId)
    {
        $this->db->where('no_kegiatan', $kegiatanId);
        $this->db->order_by('kode_kro', 'asc');

        $data_kro = $this->db->get('u_kro26');
        return $data_kro->result_array();
    }

    public function getRoOpt($kroId)
    {
        $this->db->where('no_kro', $kroId);
        $this->db->order_by('kode_ro', 'asc');

        $data_ro = $this->db->get('u_ro26');
        return $data_ro->result_array();
    }

    public function getKomponenOpt($roId)
    {
        $this->db->where('no_ro', $roId);
        $this->db->order_by('kode_komponen', 'asc');

        $data_komponen = $this->db->get('u_komponen26');
        return $data_komponen->result_array();
    }

    public function getSatuan()
    {
        $this->db->order_by('no_satuan', 'asc');
        $satuans = $this->db->get('u_satuan');

        return $satuans->result_array();
    }

    public function getPembiayaan()
    {
        $this->db->order_by('no_pembiayaan', 'asc');
        $pembiayaan = $this->db->get('u_pembiayaan');

        return $pembiayaan->result_array();
    }

    public function getLokus()
    {
        $user_role = $this->session->userdata('id_user_level');
        $this->db->where('role', $user_role);
        $this->db->order_by('no_lokus', 'ASC');
        $lokus = $this->db->get('u_lokus');

        return $lokus->result_array();
    }

    public function getSaranaAlkes()
    {
        $this->db->order_by('id_rs_sarana', 'asc');
        $sarana = $this->db->get('m_rs_sarana');

        return $sarana->result();
    }

    public function getAlkes($sarana)
    {
        // $this->db->where('id_faskes', 1);
        $this->db->where('kode_sarana', $sarana);
        $this->db->order_by('nama_alkes', 'ASC');

        $alkes = $this->db->get('m_alkes_aspak');
        return $alkes->result();
    }

    public function getAllAlkes()
    {
        $this->db->where('id_faskes', 1);
        $this->db->order_by('nama_alkes', 'ASC');

        $alkes = $this->db->get('m_alkes');
        return $alkes->result();
    }

    public function getPerkantoran($komponen)
    {
        $this->db->where('komponen', $komponen);
        $this->db->order_by('kode', 'ASC');
        $program = $this->db->get('u_perkantoran');

        return $program->result();
    }

    public function lastID()
    {
        $lastID = $this->db->query('SELECT MAX(id) as max_id FROM usulan_2026_rincian')->row();
        $id = $lastID->max_id + 1;

        return $id;
    }

    public function verifikasi_rincian($data)
    {
        $this->db->insert('usulan_2026_verif', $data);
    }

    public function get_usulan_rincian_alkes($kode_satker = NULL)
    {
        $this->db->select('a.kode_satker, b.nama, REPLACE(GROUP_CONCAT(a.alkes SEPARATOR "%SEP_ARRAY%"), "]%SEP_ARRAY%[", ", ") as alkes, REPLACE(GROUP_CONCAT(a.alkes_lainnya SEPARATOR "%SEP_ARRAY%"), "]%SEP_ARRAY%[", ", ") as alkes_lainnya, COUNT(a.alkes) as total_alkes, COUNT(a.alkes_lainnya) as total_alkes_lainnya');
        $this->db->from('usulan_2026_rincian a');
        $this->db->join('m_satker b', 'a.kode_satker = b.kode_satker');
        if ($kode_satker != null) {
            $this->db->where('a.kode_satker', $kode_satker);
        }
        $this->db->group_by('a.kode_satker');

        $datas = $this->db->get()->result();
        return $datas;
    }
}
