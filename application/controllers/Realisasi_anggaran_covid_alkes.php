<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Realisasi_anggaran_covid_alkes extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Realisasi_anggaran_covid_alkes_model');
        $this->load->library('form_validation');
    }


    public function index()
    {
        //print_r($_SESSION);
        $data['result']  = $this->Realisasi_anggaran_covid_alkes_model->data_parent();
        //echo $this->db->last_query();
        $this->template->load('template','realisasi_anggaran_covid_alkes/realisasi_parent', $data);

    }

    public function rekap()
    {
        //print_r($_SESSION);
        $data['result']  = $this->Realisasi_anggaran_covid_alkes_model->data_parent();
        //echo $this->db->last_query();
        $this->template->load('template','realisasi_anggaran_covid_alkes/rekap', $data);

    }

    public function index_child($id=null,$jenis=null)
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->uri->segment(3));

        if ($q <> '') {
            $config['base_url'] = base_url() . '.php/c_url/index.html?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'index.php/realisasi_anggaran_covid_alkes/index.html?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'index.php/realisasi_anggaran_covid_alkes/index/';
            $config['first_url'] = base_url() . 'index.php/realisasi_anggaran_covid_alkes/index/';
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = FALSE;
        $config['total_rows'] = $this->Realisasi_anggaran_covid_alkes_model->total_rows($q);
        $realisasi_anggaran_covid_alkes = $this->Realisasi_anggaran_covid_alkes_model->get_limit_data($config['per_page'], $start, $q,$id,$jenis);

        //print_r($realisasi_anggaran_covid_alkes);
        //echo $this->db->last_query();
        //exit();
        $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul>';
        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'realisasi_anggaran_covid_alkes_data' => $realisasi_anggaran_covid_alkes,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start
        );
        $this->load->view('realisasi_anggaran_covid_alkes/realisasi_anggaran_covid_alkes_list', $data,FALSE);
    }

    public function read($id)
    {
        $row = $this->Realisasi_anggaran_covid_alkes_model->get_by_id($id);
		 $detail_alkes = $this->Realisasi_anggaran_covid_alkes_model->detail_alkes($id);
        if ($row) {
            $data = array(
		'id' => $row->id,
		'id_alokasi_covid' => $row->id_alokasi_covid,
		'inputan_nilai' => $row->inputan_nilai,
		'jenis_input' => $row->jenis_input,
		'alokasi_akhir' => $row->alokasi_akhir,
		'total_akumulasi_rp' => $row->total_akumulasi_rp,
		'total_akumulasi_percen' => $row->total_akumulasi_percen,
		  'detail_alkes' => $detail_alkes,
	    );
            $this->template->load('template','realisasi_anggaran_covid_alkes/realisasi_anggaran_covid_alkes_read', $data);
        } else {
            $this->session->set_flashdata('message', '<div class="alert bg-warning-500" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"><i class="fal fa-times"></i></span>
            </button><strong> Record Not Found</strong></div>');
            redirect(site_url('realisasi_anggaran_covid_alkes'));
        }
    }

    public function create($id_alokasi_covid=null,$jenis=null)
    {
        $result  = $this->Realisasi_anggaran_covid_alkes_model->data_parent($id_alokasi_covid);
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('realisasi_anggaran_covid_alkes/create_action'),
	    'id' => set_value('id'),
	    'id_alokasi_covid' => $id_alokasi_covid,
        'total_akumulasi_akhir' => ($jenis == 'kontrak') ? $result[0]['r_kontrak'] : $result[0]['r_pembayaran'] ,
	    'inputan_nilai' => set_value('inputan_nilai'),
        'kategori_kontrak' => set_value('kategori_kontrak'),
	    'jenis_input' => $jenis,
	    'alokasi_akhir' => $result[0]['alokasi_akhir'],
	    'id_sub_kegiatan' => '',
	    'total_akumulasi_rp' => set_value('total_akumulasi_rp'),
	    'total_akumulasi_percen' => set_value('total_akumulasi_percen'),
        'record' => $result
	   );
        $this->template->load('template','realisasi_anggaran_covid_alkes/realisasi_anggaran_covid_alkes_form', $data);
        //$this->load->view('realisasi_anggaran_covid_alkes/realisasi_anggaran_covid_alkes_form', $data);
    }

    public function create_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
		'id_alokasi_covid' => $this->input->post('id_alokasi_covid',TRUE),
		'id_sub_kegiatan' => $this->input->post('id_sub_kegiatan',TRUE),
        'total_akumulasi_akhir' => save_auto_numeric($this->input->post('total_akumulasi_akhir',TRUE)),
		'inputan_nilai' => save_auto_numeric($this->input->post('inputan_nilai',TRUE)),
        'kategori_kontrak' => $this->input->post('kategori_kontrak',TRUE),
		'jenis_input' => $this->input->post('jenis_input',TRUE),
		'alokasi_akhir' => save_auto_numeric($this->input->post('alokasi_akhir',TRUE)),
		'total_akumulasi_rp' => save_auto_numeric($this->input->post('total_akumulasi_rp',TRUE)),
		'total_akumulasi_percen' => $this->input->post('total_akumulasi_percen',TRUE),
        'create_date' => date('Y-m-d H:i:s')
	    );

            $this->Realisasi_anggaran_covid_alkes_model->insert($data);
            if(!empty($this->input->post('nama_item_alkes'))){
                $last_id = $this->db->insert_id();
                for ($i=0; $i < count($this->input->post('nama_item_alkes')); $i++) { 
                   $ins_alkes = array('id_realisasi' =>$last_id ,
                                      'id_barang' => $this->input->post('nama_item_alkes')[$i],
                                      'nama_barang' => $this->input->post('nama_item_alkes')[$i],
									  'id_alokasi_covid' => $this->input->post('id_alokasi_covid',TRUE),
                                      'volume'=> $this->input->post('qty')[$i]
                                     );

                   $this->db->insert('realisasi_covid_detail_alkes',$ins_alkes);
                }
            }
            $this->session->set_flashdata('message', '<div class="alert bg-info-500" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"><i class="fal fa-times"></i></span>
            </button><strong> Create Record Success 2</strong></div>');
            redirect(site_url('realisasi_anggaran_covid_alkes'));
        }
    }

    public function update($id)
    {
        $row = $this->Realisasi_anggaran_covid_alkes_model->get_by_id($id);
        $result  = $this->Realisasi_anggaran_covid_alkes_model->data_parent($row->id_alokasi_covid);
        $detail_alkes = $this->Realisasi_anggaran_covid_alkes_model->detail_alkes($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('realisasi_anggaran_covid_alkes/update_action'),
		'id' => set_value('id', $row->id),
		'id_alokasi_covid' => set_value('id_alokasi_covid', $row->id_alokasi_covid),
		'id_sub_kegiatan' => set_value('id_sub_kegiatan', $row->id_sub_kegiatan),
        'total_akumulasi_akhir' => set_value('total_akumulasi_akhir', $row->total_akumulasi_rp),
        'kategori_kontrak' => set_value('kategori_kontrak', $row->kategori_kontrak),
		'inputan_nilai' => set_value('inputan_nilai', $row->inputan_nilai),
		'jenis_input' => set_value('jenis_input', $row->jenis_input),
		'alokasi_akhir' => set_value('alokasi_akhir', $row->alokasi_akhir),
		'total_akumulasi_rp' => set_value('total_akumulasi_rp', $row->total_akumulasi_rp),
		'total_akumulasi_percen' => set_value('total_akumulasi_percen', $row->total_akumulasi_percen),
        'record' => $result,
        'detail_alkes' => $detail_alkes
	    );
            $this->template->load('template','realisasi_anggaran_covid_alkes/realisasi_anggaran_covid_alkes_form', $data);
        } else {
            $this->session->set_flashdata('message', '<div class="alert bg-warning-500" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"><i class="fal fa-times"></i></span>
            </button><strong> Record Not Found</strong></div>');
            redirect(site_url('realisasi_anggaran_covid_alkes'));
        }
    }

    public function update_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id', TRUE));
        } else {
            $data = array(
		'id_alokasi_covid' => $this->input->post('id_alokasi_covid',TRUE),
		'id_sub_kegiatan' => $this->input->post('id_sub_kegiatan',TRUE),
        'total_akumulasi_akhir' => save_auto_numeric($this->input->post('total_akumulasi_akhir',TRUE)),
		'inputan_nilai' => save_auto_numeric($this->input->post('inputan_nilai',TRUE)),
        'kategori_kontrak' => $this->input->post('kategori_kontrak',TRUE),
		'jenis_input' => $this->input->post('jenis_input',TRUE),
		'alokasi_akhir' => save_auto_numeric($this->input->post('alokasi_akhir',TRUE)),
		'total_akumulasi_rp' => save_auto_numeric($this->input->post('total_akumulasi_rp',TRUE)),
		'total_akumulasi_percen' => $this->input->post('total_akumulasi_percen',TRUE),
	    );

            $this->Realisasi_anggaran_covid_alkes_model->update($this->input->post('id', TRUE), $data);
            if(!empty($this->input->post('nama_item_alkes'))){
                $this->db->delete('realisasi_covid_detail_alkes', array('id_realisasi' => $this->input->post('id')));
                $last_id = $this->input->post('id');
                for ($i=0; $i < count($this->input->post('nama_item_alkes')); $i++) { 
                   $ins_alkes = array('id_realisasi' =>$last_id ,
                                      'id_barang' => $this->input->post('nama_item_alkes')[$i],
                                      'nama_barang' => $this->input->post('nama_item_alkes')[$i],
									  'id_alokasi_covid' => $this->input->post('id_alokasi_covid',TRUE),
                                      'volume'=> $this->input->post('qty')[$i]
                                     );

                   $this->db->insert('realisasi_covid_detail_alkes',$ins_alkes);
                }
            }
            $this->session->set_flashdata('message', '<div class="alert bg-info-500" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"><i class="fal fa-times"></i></span>
            </button><strong> Update Record Success</strong></div>');
            redirect(site_url('realisasi_anggaran_covid_alkes'));
        }
    }

    public function delete($id)
    {
        $row = $this->Realisasi_anggaran_covid_alkes_model->get_by_id($id);

        if ($row) {
            $this->Realisasi_anggaran_covid_alkes_model->delete($id);
            $this->session->set_flashdata('message', '<div class="alert bg-info-500" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"><i class="fal fa-times"></i></span>
            </button><strong> Delete Record Success</strong></div>');
            redirect(site_url('realisasi_anggaran_covid_alkes'));
        } else {
            $this->session->set_flashdata('message', '<div class="alert bg-warning-500" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true"><i class="fal fa-times"></i></span>
            </button><strong> Record Not Found</strong></div>');
            redirect(site_url('realisasi_anggaran_covid_alkes'));
        }
    }

    public function _rules()
    {
	$this->form_validation->set_rules('id_alokasi_covid', 'id alokasi covid', 'trim|required');
	$this->form_validation->set_rules('inputan_nilai', 'inputan nilai', 'trim|required');
	$this->form_validation->set_rules('jenis_input', 'jenis input', 'trim|required');
	$this->form_validation->set_rules('alokasi_akhir', 'alokasi akhir', 'trim|required');
	$this->form_validation->set_rules('total_akumulasi_rp', 'total akumulasi rp', 'trim|required');
	$this->form_validation->set_rules('total_akumulasi_percen', 'total akumulasi percen', 'trim|required');

	$this->form_validation->set_rules('id', 'id', 'trim');
	$this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }


    public function saya(){
        $this->load->view('realisasi_anggaran_covid_alkes/saya');
    }
   public function cari_alkes()
	{
		 $q = $_POST['q'];
	   $query = $this->db->query("SELECT kode_alkes,nama_alkes from m_alkes where (kode_alkes like '%".$q."%' or nama_alkes like '%".$q."%')");
       $hint=$query->result_array();
	   $hasil='';
	   foreach($hint as $key => $value)
			{
				 $hasil=$hasil .','.'{"id":"200","topik":"'.$value['nama_alkes'].'","kode":"'.$value['kode_alkes'].'"}';
			}
	   if ($hasil=="") {
			$response='{"id":"401","kode":"","topik":"-"}';
		} else {
			$response="[".substr($hasil, 1)."]";
		}
		echo $response;
	}
   

}

/* End of file Realisasi_anggaran_covid_alkes.php */
/* Location: ./application/controllers/Realisasi_anggaran_covid_alkes.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2020-09-02 19:04:35 */
/* http://harviacode.com */