<?php
class E_sakip extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        is_login();
        $this->load->model('EsakipModel');
        $this->load->library('form_validation');
        $this->load->helper('download');
        $this->load->library('upload');
    }

    public function index()
    {
        $role = $this->session->userdata('id_user_level');

        if ($role == 8) {
            $data['datas'] = $this->EsakipModel->get();
    
            $this->template->load('template', 'e_sakip/index', $data);
        } else if ($role == 2) {
            $data['option_satker'] = $this->EsakipModel->get_option_satker();
            $data['option_tahun'] = $this->EsakipModel->get_option_tahun();

            $this->template->load('template', 'e_sakip/index_admin', $data);
        } else {
            redirect('blokir');
        }
    }
    
    public function form() {
        $data['action'] = site_url('e_sakip/upload');
        $data['jenis_dokumen'] = $this->EsakipModel->get_jenis_dokumen();

        $this->template->load('template', 'e_sakip/form', $data);
    }

    public function upload() {
        $filename = '';
        $config['upload_path']          = './sakip/';
        $config['allowed_types']        = 'pdf|application/pdf|xls|xlsx';
        $config['max_size']             = 10250;
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('dokumen')) {
            $error = array('error' => $this->upload->display_errors());

            echo "<pre>";
            print_r($error);
            echo "</pre>";
        } else {
            $dt = $this->upload->data();
            $filename = $dt['file_name'];
        }

        $data = [
            'nama_satker' => $this->session->userdata('nama'),
            'jenis_dokumen' => $this->input->post('jenis_dokumen'),
            'tahun' => $this->input->post('tahun'),
            'dokumen' => $filename,
            'keterangan' => $this->input->post('keterangan'),
            'tanggal_upload' => date('Y-m-d H:i:s')
        ];
        
        $this->EsakipModel->insert($data);
        $this->session->set_flashdata(
            'message',
            '<div class="alert bg-info-500" role="alert" id="alert_create">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true"><i class="fal fa-times"></i></span>
                </button><strong> Create Record Success</strong>
            </div>'
        );
        redirect(site_url('e_sakip'));
    }

    public function delete($id) {
        $row = $this->EsakipModel->get_by_id($id);
        if ($row) {
            $dokumen = './sakip/' . $row->dokumen;
            if ($row->dokumen != '' && file_exists($dokumen)) unlink($dokumen);
            $this->EsakipModel->delete($id);
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-info-500" role="alert" id="alert_delete">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button><strong>Dokumen berhasil di hapus</strong>
                </div>'
            );
            redirect(site_url('e_sakip'));
        } else {
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-warning-500" role="alert" id="alert_delete">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button><strong> Record Not Found</strong>
                </div>'
            );
            redirect(site_url('e_sakip'));
        }
    }

    public function get_rekap_data() {
        $index = 1;
        $data = array();
        $no = $_POST['start'];
        $satker = $_POST['satker'] != null ? $_POST['satker'] : 0;
        $datalist = $this->EsakipModel->get_datatables($satker);

        foreach ($datalist as $list) {
            $no++;
            $row = array();
            $dokumen = $this->EsakipModel->countDokumen($list->nama_satker);

            $row[] = $index++;
            $row[] = $list->nama_satker;
            $row[] = $dokumen[0]->total;
            $row[] = '<a href="' . base_url('e_sakip/detail/' . $list->nama_satker) .'" class="btn btn-sm btn-primary"><i class="fal fa-eye"></i> Detail</a>';

            $data[] = $row;
        }

        $output = array(
            'draw' => $_POST['draw'],
            "recordsTotal" => $this->EsakipModel->count_all(),
            "recordsFiltered" => $this->EsakipModel->count_filtered($satker),
            "data" => $data,
        );

        echo json_encode($output);
    }

    public function detail($nama_satker) {
        $satker = str_replace('%20', ' ', $nama_satker);
        $data['satker'] = $satker;
        $data['datas'] = $this->EsakipModel->get_by_satker($satker);

        $this->template->load('template', 'e_sakip/detail', $data);
    }
}