<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Usulan_2025 extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        is_login();
        $this->load->model('Usulan2025Model');
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->helper('download');
    }

    public function index()
    {
        $data_akses = $this->Usulan2025Model->getAkses();
        $akses = '';
        foreach ($data_akses as $data) {
            $akses = $data['value'];
        }

        $data['data_usulan'] = $this->Usulan2025Model->get_all();
        $data['role'] = $this->session->userdata('id_user_level');
        $data['akses'] = $akses;
        $data['list_program'] = $this->Usulan2025Model->getProgram();
        $data['list_satker'] = $this->Usulan2025Model->getSatker();

        $this->template->load('template', 'usulan2025/list-usulan', $data);
    }

    public function change_akses($val)
    {
        if ($val == 1) {
            $data = array('value' => 'n');
            $this->Usulan2025Model->changeAkses($data);
        } else {
            $data = array('value' => 'y');
            $this->Usulan2025Model->changeAkses($data);
        }

        redirect('/usulan_2025');
    }

    public function read($id)
    {
        $row = $this->Usulan2025Model->get_by_id($id);
        if ($row) {
            $data = array(
                'id' => $id,
                'no_surat' => $row->no_surat,
                'tgl_surat' => $row->tgl_surat,
                'kode_satker' => $row->kode_satker,
                'satker' => $row->satker,
                'asal_surat' => $row->asal_surat,
                'surat_usulan' => $row->surat_usulan,
            );
            $this->template->load('template', 'usulan2025/detail-usulan', $data);
        } else {
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-warning-500" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button><strong> Record Not Found</strong>
                </div>'
            );
            redirect(site_url('usulan_2025'));
        }
    }

    public function create()
    {
        $data = array(
            'button'        => 'Tambah',
            'action'        => site_url('usulan_2025/create_action'),
            'no_surat'      => set_value('no_surat'),
            'tgl_surat'     => set_value('tgl_surat'),
            'asal_surat'    => set_value('asal_surat'),
            'surat_usulan'  => set_value('surat_usulan'),
            'nip_ttd'       => set_value('nip_ttd'),
            'nama_ttd'      => set_value('nama_ttd'),
            'jabatan_ttd'   => set_value('jabatan_ttd'),
        );

        $this->template->load('template', 'usulan2025/form-usulan', $data);
    }

    public function create_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $no_surat = $this->input->post('no_surat');
            $tgl_surat = $this->input->post('tgl_surat');
            $surat_usulan = '';

            $config_su['upload_path']          = './upload_usulan_2025/surat_usulan/';
            $config_su['allowed_types']        = 'pdf|application/pdf';
            $config_su['max_size']             = 10250;
            $config_su['file_name']            = str_replace('/', '-', $no_surat) . ' Surat Usulan';
            $this->upload->initialize($config_su);
            if (!$this->upload->do_upload('surat_usulan')) {
                // $this->upload->display_errors();
                $error = array('error' => $this->upload->display_errors());

                // echo "<pre>";
                // print_r($error);
                // echo "</pre>";
            } else {
                $dt = $this->upload->data();
                // echo "<pre>";
                // print_r($dt);
                // echo "</pre>";
                $surat_usulan = $dt['file_name'];
            }

            $data = array(
                'kode_satker'   => $this->session->userdata('kode_satker'),
                'satker'        => $this->session->userdata('nama'),
                'no_surat'      => $this->input->post('no_surat', TRUE),
                'tgl_surat'     => date('Y-m-d', strtotime($tgl_surat)),
                'asal_surat'    => $this->input->post('asal_surat', TRUE),
                'surat_usulan'  => $surat_usulan,
                'nip_ttd'       => $this->input->post('nip_ttd'),
                'nama_ttd'      => $this->input->post('nama_ttd'),
                'jabatan_ttd'   => $this->input->post('jabatan_ttd')
            );

            // echo "<pre>";
            // print_r($config_su);
            // echo "</pre>";
            // echo "<pre>";
            // print_r($data);
            // echo "</pre>";
            // exit;?

            $this->Usulan2025Model->insert($data);
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-info-500" role="alert" id="alert_create">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button><strong> Create Record Success</strong>
                </div>'
            );
            redirect(site_url('usulan_2025'));
        }
    }

    public function update($id)
    {
        $row = $this->Usulan2025Model->get_by_id($id);

        if ($row) {
            $data = array(
                'id_usulan'     => $id,
                'button'        => 'Update',
                'action'        => site_url('usulan_2025/update_action'),
                'no_surat'      => set_value('no_surat', $row->no_surat),
                'tgl_surat'     => set_value('tgl_surat', $row->tgl_surat),
                'asal_surat'    => set_value('asal_surat', $row->asal_surat),
                'surat_usulan'  => set_value('surat_usulan', $row->surat_usulan),
                'nip_ttd'       => set_value('nip_ttd', $row->nip_ttd),
                'nama_ttd'      => set_value('nama_ttd', $row->nama_ttd),
                'jabatan_ttd'   => set_value('jabatan_ttd', $row->jabatan_ttd),
            );
            $this->template->load('template', 'usulan2025/form-usulan', $data);
        } else {
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-warning-500" role="alert" id="alert_update">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button><strong> Record Not Found</strong>
                </div>'
            );
            redirect(site_url('usulan_2025'));
        }
    }

    public function update_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id_usulan', TRUE));
        } else {
            $row = $this->Usulan2025Model->get_by_id($this->input->post('id_usulan'));
            $tgl_surat = $this->input->post('tgl_surat');
            $no_surat = $this->input->post('no_surat');
            $surat_usulan = '';
            // echo '<pre>';
            // print_r($_FILES['surat_usulan']);
            // echo '</pre>';
            // exit;
            
            if ($_FILES['surat_usulan']['name'] != '') {
                $config_su['upload_path']          = './upload_usulan_2025/surat_usulan/';
                $config_su['allowed_types']        = 'pdf|application/pdf';
                $config_su['max_size']             = 10250;
                $config_su['file_name']            = preg_replace('~[\\\\/.]~', '-', $no_surat) . ' Surat Usulan';
                $this->upload->initialize($config_su);
                if (!$this->upload->do_upload('surat_usulan')) {
                    $surat_usulan = $row->surat_usulan;
                } else {
                    $dt = $this->upload->data();
                    $surat_usulan = $dt['file_name'];
                }
            }

            $data = array(
                'no_surat' => $this->input->post('no_surat', TRUE),
                'tgl_surat' => date('Y-m-d', strtotime($tgl_surat)),
                'asal_surat' => $this->input->post('asal_surat', TRUE),
                'surat_usulan' => $surat_usulan,
                'nip_ttd'       => $this->input->post('nip_ttd'),
                'nama_ttd'      => $this->input->post('nama_ttd'),
                'jabatan_ttd'   => $this->input->post('jabatan_ttd')
            );

            $this->Usulan2025Model->update($this->input->post('id_usulan'), $data);
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-info-500" role="alert" id="alert_update">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button><strong> Update Record Success</strong>
                </div>'
            );
            redirect(site_url('usulan_2025'));
        }
    }

    public function delete($id)
    {
        $row = $this->Usulan2025Model->get_by_id($id);
        $rincians = $this->Usulan2025Model->get_rincian($id);

        if ($row) {
            $where = array();
            $tor = '';
            $rab = '';
            $justifikasi = '';
            $surat_usulan = './upload_usulan_2025/surat_usulan/' . $row->surat_usulan;

            foreach ($rincians as $rincian) {
                $tor = './upload_usulan_2025/tor/' . $rincian->tor;
                $rab = './upload_usulan_2025/rab/' . $rincian->rab;
                $justifikasi = './upload_usulan_2025/justifikasi/' . $rincian->justifikasi;
                $where = array('id' => $rincian->id);
            }

            if (file_exists($tor)) unlink($tor);
            if (file_exists($rab)) unlink($rab);
            if (file_exists($justifikasi)) unlink($justifikasi);
            if ($row->surat_usulan != '' && file_exists($surat_usulan)) unlink($surat_usulan);

            $this->Usulan2025Model->delete($id);
            $this->Usulan2025Model->delete_rincian(['id_usulan'=>$id], 'usulan_2025_rincian');
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-info-500" role="alert" id="alert_delete">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button><strong>Data Usulan beserta rinciannya berhasil di hapus</strong>
                </div>'
            );
            redirect(site_url('usulan_2025'));
        } else {
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-warning-500" role="alert" id="alert_delete">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button><strong> Record Not Found</strong>
                </div>'
            );
            redirect(site_url('usulan_2025'));
        }
    }

    public function delete_surat_usulan($id)
    {
        $row = $this->Usulan2025Model->get_by_id($id);
        $file = './upload_usulan_2025/surat_usulan/' . $row->surat_usulan;
        unlink($file);

        $data = array('surat_usulan' => NULL);
        $this->Usulan2025Model->update($id, $data);
        redirect(site_url('usulan_2025/update/' . $id));
    }

    public function kirim($id)
    {
        $row = $this->Usulan2025Model->get_by_id($id);
        if ($row) {
            $data = array(
                'status'        => 1,
            );

            $this->Usulan2025Model->update($id, $data);
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-info-500" role="alert" id="alert_status">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button>
                    <strong> Usulan Berhasil Dikirim.</strong>
                </div>'
            );
            redirect(site_url('usulan_2025'));
        }
    }

    public function verifikasi_rincian($id)
    {
        $row = $this->Usulan2025Model->get_rincian_by_id($id);
        if ($row) {
            $status = array(
                'status_verifikasi' => 1
            );

            $data = array(
                'id_rincian'    => $id,
                'surat'         => $this->input->post('surat'),
                'tor'           => $this->input->post('tor'),
                'rab'           => $this->input->post('rab'),
                'catatan_surat' => $this->input->post('catatan_surat'),
                'catatan_tor'   => $this->input->post('catatan_tor'),
                'catatan_rab'   => $this->input->post('catatan_rab'),
                'data_dukung'   => $this->input->post('data_dukung'),
                'justifikasi_kebutuhan' => $this->input->post('justifikasi_kebutuhan'),
                'rasionalisasi_volume'  => $this->input->post('rasionalisasi_volume'),
                'rasionalisasi_nilai'   => $this->input->post('rasionalisasi_nilai'),
            );

            $this->Usulan2025Model->update_rincian($id, $status);
            $this->Usulan2025Model->verifikasi_rincian($data);
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-info-500" role="alert" id="alert_status">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button>
                    <strong>Rincian Berhasil Diverifikasi.</strong>
                </div>'
            );
            redirect(site_url('usulan_2025/rincian/' . $row->id_usulan));
        }
    }

    public function set_catatan($id)
    {
        $row = $this->Usulan2025Model->get_by_id($id);
        if ($row) {
            $data = array(
                'status'        => 2,
                'catatan_admin' => $this->input->post('catatan')
            );

            $this->Usulan2025Model->update($id, $data);
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-warning-500" role="alert" id="alert_status">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button>
                    <strong> Usulan Berhasil Dikembalikan.</strong>
                </div>'
            );
            redirect(site_url('usulan_2025'));
        }
    }

    public function _rules()
    {
        $this->form_validation->set_rules('no_surat', 'No. Surat', 'trim|required');
        $this->form_validation->set_rules('tgl_surat', 'Tanggal Surat', 'required');
        $this->form_validation->set_rules('asal_surat', 'Asal Surat', 'trim|required');
        $this->form_validation->set_rules('nip_ttd', 'NIP Penandatangan', 'trim|required');
        $this->form_validation->set_rules('nama_ttd', 'Nama Penandatangan', 'trim|required');
        $this->form_validation->set_rules('jabatan_ttd', 'Jabatan Penandatangan', 'trim|required');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

    public function rincian($id)
    {
        $row = $this->Usulan2025Model->get_by_id($id);

        if ($row) {
            $satker = $row->satker;
            $rincian = $this->Usulan2025Model->get_sum_pembiayaan_25($id);
            if ($rincian) {
                $total_usulan_kegiatan = $rincian->total;
            }
        }

        $data = array(
            'id_usulan'     => $id,
            'data_rincian'  => $this->Usulan2025Model->get_rincian($id),
            'role'          => $this->session->userdata('id_user_level'),
            'satker'        => $satker,
            'total_usulan'  => $total_usulan_kegiatan
        );

        $this->template->load('template', 'usulan2025/rincian', $data);
    }

    public function detail_rincian($id)
    {
        $row = $this->Usulan2025Model->get_rincian_by_id($id);
        $alkes = json_decode($row->alkes, true);
        $perkantoran = json_decode($row->perkantoran, true);
        $alkes_lainnya = json_decode($row->alkes_lainnya, true);

        $data = array(
            //  'status'         => $row->status_verifikasi,
            'id'             => $row->id,
            'id_usulan'      => $row->id_usulan,
            'nama_program'   => $row->nama_program,
            'nama_kegiatan'  => $row->nama_kegiatan,
            'nama_kro'       => $row->nama_kro,
            'nama_ro'        => $row->nama_ro,
            'nama_komponen'  => $row->nama_komponen,
            'alkes'          => $alkes,
            'alkes_lainnya'  => $alkes_lainnya,
            'perkantoran'    => $perkantoran,
            'nama_satuan'    => $row->nama_satuan,
            'nama_pembiayaan' => $row->nama_pembiayaan,
            'last_updated'   => $row->last_updated,
            'tor'            => $row->tor,
            'rab'            => $row->rab,
            'justifikasi'    => $row->justifikasi,
            'target_25'      => $row->target_25,
            'target_26'      => $row->target_26,
            'target_27'      => $row->target_27,
            'target_28'      => $row->target_28,
            'pembiayaan_28'  => $row->pembiayaan_28,
            'pembiayaan_25'  => $row->pembiayaan_25,
            'pembiayaan_26'  => $row->pembiayaan_26,
            'pembiayaan_27'  => $row->pembiayaan_27,
            'justifikasi_baru' => $row->justifikasi_baru,
        );

        $this->template->load('template', 'usulan2025/detail-rincian', $data);
    }

    public function tambah_rincian($id_usulan)
    {
        $data = array(
            'id'                => $this->Usulan2025Model->lastID(),
            'button'            => 'Simpan',
            'action'            => site_url('usulan_2025/rincian_action'),
            'id_usulan'         => $id_usulan,
            'list_program'      => $this->Usulan2025Model->getProgram(),
            'list_satuan'       => $this->Usulan2025Model->getSatuan(),
            'list_pembiayaan'   => $this->Usulan2025Model->getPembiayaan(),
            'list_lokus'        => $this->Usulan2025Model->getLokus(),
            'list_sarana_alkes' => $this->Usulan2025Model->getSaranaAlkes(),
            'program'           => set_value('program'),
            'kegiatan'          => set_value('kegiatan'),
            'kro'               => set_value('kro'),
            'ro'                => set_value('ro'),
            'komponen'          => set_value('komponen'),
            'satuan'            => set_value('satuan'),
            'pembiayaan'        => set_value('pembiayaan'),
            'lokus'             => set_value('lokus'),
            'tor'               => set_value('tor'),
            'rab'               => set_value('rab'),
            'target_28'         => set_value('target_28'),
            'target_25'         => set_value('target_25'),
            'target_26'         => set_value('target_26'),
            'target_27'         => set_value('target_27'),
            'pembiayaan_28'     => set_value('pembiayaan_28'),
            'pembiayaan_25'     => set_value('pembiayaan_25'),
            'pembiayaan_26'     => set_value('pembiayaan_26'),
            'pembiayaan_27'     => set_value('pembiayaan_27'),
            'justifikasi_baru'  => set_value('justifikasi_baru'),
        );

        $this->template->load('template', 'usulan2025/form-rincian', $data);
    }

    public function edit_rincian($id)
    {
        $row = $this->Usulan2025Model->get_rincian_by_id($id);

        if ($row) {
            $data = array(
                'id'                => $id,
                'button'            => 'Update',
                'action'            => site_url('usulan_2025/edit_rincian_action'),
                'list_program'      => $this->Usulan2025Model->getProgram(),
                'list_satuan'       => $this->Usulan2025Model->getSatuan(),
                'list_pembiayaan'   => $this->Usulan2025Model->getPembiayaan(),
                'list_lokus'        => $this->Usulan2025Model->getLokus(),
                'list_sarana_alkes' => $this->Usulan2025Model->getSaranaAlkes(),
                'id_usulan'         => set_value('id_usulan', $row->id_usulan),
                'program'           => set_value('program', $row->program),
                'kegiatan'          => set_value('kegiatan', $row->kegiatan),
                'kro'               => set_value('kro', $row->kro),
                'ro'                => set_value('ro', $row->ro),
                'komponen'          => set_value('komponen', $row->komponen),
                'satuan'            => set_value('satuan', $row->satuan),
                'pembiayaan'        => set_value('pembiayaan', $row->pembiayaan),
                'lokus'             => set_value('lokus', $row->lokus),
                'tor'               => set_value('tor', $row->tor),
                'rab'               => set_value('rab', $row->rab),
                'target_28'         => set_value('target_28', $row->target_28),
                'target_25'         => set_value('target_25', $row->target_25),
                'target_26'         => set_value('target_26', $row->target_26),
                'target_27'         => set_value('target_27', $row->target_27),
                'pembiayaan_28'     => set_value('pembiayaan_28', $row->pembiayaan_28),
                'pembiayaan_25'     => set_value('pembiayaan_25', $row->pembiayaan_25),
                'pembiayaan_26'     => set_value('pembiayaan_26', $row->pembiayaan_26),
                'pembiayaan_27'     => set_value('pembiayaan_27', $row->pembiayaan_27),
                'justifikasi_baru'  => set_value('justifikasi_baru', $row->justifikasi_baru)
            );

            // echo '<pre>';
            // print_r($data);
            // echo '</pre>';
            // exit;
            $this->template->load('template', 'usulan2025/form-rincian', $data);
        } else {
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-warning-500" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button><strong> Record Not Found</strong>
                </div>'
            );
            redirect(site_url('usulan_2025/form-rincian/' . $id));
        }
    }

    public function get_data_edit()
    {
        $id = $this->input->post('id');
        $row = $this->Usulan2025Model->get_rincian_by_id($id);

        echo json_encode($row);
    }

    public function edit_rincian_action()
    {
        $kode_satker    = $this->session->userdata('kode_satker');
        $kode_alkes     = $this->input->post('kode_alkes');
        $alkes          = $this->input->post('nama_alkes');
        $hagra_alkes    = $this->input->post('harga');
        $qty_alkes      = $this->input->post('qty');
        $kode_lainnya   = $this->input->post('kode_alkes_lainnya');
        $alkes_lainnya  = $this->input->post('nama_alkes_lainnya');
        $hagra_lainnya  = $this->input->post('harga_alkes_lainnya');
        $qty_lainnya    = $this->input->post('qty_alkes_lainnya');
        $perkantoran    = $this->input->post('nama_layanan');
        $kode_layanan   = $this->input->post('kode_layanan');
        $total_layanan  = $this->input->post('total');

        $row = $this->Usulan2025Model->get_rincian_by_id($this->input->post('id'));
        $tor = $row->tor;
        $rab = $row->rab;
        $justifikasi = $row->justifikasi;

        if ($alkes != null) {
            $alkes_arr = array();
        } else {
            $alkes_arr = json_decode($row->alkes);
        }

        if ($alkes_lainnya != null) {
            $alkes_lainnya_arr = array();
        } else {
            $alkes_lainnya_arr = json_decode($row->alkes_lainnya);
        }

        if ($perkantoran != null) {
            $perkantoran_arr = array();
        } else {
            $perkantoran_arr = json_decode($row->perkantoran);
        }

        if (isset($alkes)) {
            foreach ($alkes as $key => $nama) {
                $harga = str_replace('.', '', $hagra_alkes[$key]);
                $alkes_arr[] = array(
                    'kode' => $kode_alkes[$key],
                    'nama' => $alkes[$key],
                    'harga' => $harga,
                    'qty'  => $qty_alkes[$key],
                    'total' => $harga * $qty_alkes[$key]
                );
            }
        }

        if (isset($alkes_lainnya)) {
            foreach ($alkes_lainnya as $key => $nama) {
                $harga = str_replace('.', '', $hagra_lainnya[$key]);
                $alkes_lainnya_arr[] = array(
                    'kode' => $kode_lainnya[$key],
                    'nama' => $alkes_lainnya[$key],
                    'harga' => $harga,
                    'qty'  => $qty_lainnya[$key],
                    'total' => $harga * $qty_lainnya[$key]
                );
            }
        }

        if (isset($perkantoran)) {
            foreach ($perkantoran as $key => $nama) {
                $perkantoran_arr[] = array(
                    'kode' => $kode_layanan[$key],
                    'nama' => $perkantoran[$key],
                    'total' => $total_layanan[$key]
                );
            }
        }

        if ($_FILES['tor']['name'] != '') {
            $config_tor['upload_path']          = './upload_usulan_2025/tor/';
            $config_tor['allowed_types']        = 'pdf|application/pdf';
            $config_tor['max_size']             = 10250;
            $config_tor['file_name']            = str_replace('/', '-', $kode_satker) . ' TOR - ' . $row->id;
            $this->upload->initialize($config_tor);
            if (!$this->upload->do_upload('tor')) {
                $tor = $row->tor;
            } else {
                $dt = $this->upload->data();
                $tor = $dt['file_name'];
            }
            // unlink(FCPATH . 'upload_usulan_2025/tor/' . $row->tor);
        }

        if ($_FILES['rab']['name'] != '') {
            $config_rab['upload_path']          = './upload_usulan_2025/rab/';
            $config_rab['allowed_types']        = 'pdf|application/pdf';
            $config_rab['max_size']             = 10250;
            $config_rab['file_name']            = str_replace('/', '-', $kode_satker) . ' RAB - ' . $row->id;
            $this->upload->initialize($config_rab);
            if (!$this->upload->do_upload('rab')) {
                $rab = $row->rab;
            } else {
                $dt = $this->upload->data();
                $rab = $dt['file_name'];
            }
            // unlink(FCPATH . 'upload_usulan_2025/rab/' . $row->rab);
        }

        if ($_FILES['justifikasi']['name'] != '') {
            $config_jus['upload_path']          = './upload_usulan_2025/justifikasi/';
            $config_jus['allowed_types']        = 'pdf|application/pdf';
            $config_jus['max_size']             = 10250;
            $config_jus['file_name']            = str_replace('/', '-', $kode_satker) . ' Justifikasi - ' . $row->id;
            $this->upload->initialize($config_jus);
            if (!$this->upload->do_upload('justifikasi')) {
                $justifikasi = $row->justifikasi;
            } else {
                $dt = $this->upload->data();
                $justifikasi = $dt['file_name'];
            }
            // unlink(FCPATH . 'upload_usulan_2025/justifikasi/' . $row->justifikasi);
        }

        $data = array(
            'id_usulan'     => $this->input->post('id_usulan'),
            'kode_satker'   => $kode_satker,
            'program'       => $this->input->post('program'),
            'kegiatan'      => $this->input->post('kegiatan'),
            'kro'           => $this->input->post('kro'),
            'ro'            => $this->input->post('ro'),
            'komponen'      => $this->input->post('komponen'),
            'perkantoran'   => json_encode($perkantoran_arr),
            'alkes'         => json_encode($alkes_arr),
            'alkes_lainnya' => json_encode($alkes_lainnya_arr),
            'satuan'        => $this->input->post('satuan'),
            'pembiayaan'    => $this->input->post('pembiayaan'),
            'lokus'         => $this->input->post('lokus'),
            'tor'           => $tor,
            'rab'           => $rab,
            'justifikasi'   => $justifikasi,
            'target_28'     => $this->input->post('target_28'),
            'target_25'     => $this->input->post('target_25'),
            'target_26'     => $this->input->post('target_26'),
            'target_27'     => $this->input->post('target_27'),
            'pembiayaan_28' => str_replace('.', '', $this->input->post('pembiayaan_28')),
            'pembiayaan_25' => str_replace('.', '', $this->input->post('pembiayaan_25')),
            'pembiayaan_26' => str_replace('.', '', $this->input->post('pembiayaan_26')),
            'pembiayaan_27' => str_replace('.', '', $this->input->post('pembiayaan_27')),
            'justifikasi_baru' => $this->input->post('justifikasi_baru'),
        );

        $this->Usulan2025Model->update_rincian($this->input->post('id'), $data);
        $this->session->set_flashdata(
            'message',
            '<div class="alert bg-info-500" role="alert" id="alert_update">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true"><i class="fal fa-times"></i></span>
                </button><strong> Update Record Success</strong>
            </div>'
        );
        redirect(site_url('usulan_2025/rincian/' . $this->input->post('id_usulan')));
    }

    public function hapus_rincian($id)
    {
        $row = $this->Usulan2025Model->get_rincian_by_id($id);
        $where = array('id' => $id);
        $id_usulan = $row->id_usulan;

        if ($row) {
            $tor = './upload_usulan_2025/tor/' . $row->tor;
            $rab = './upload_usulan_2025/rab/' . $row->rab;

            unlink($tor);
            unlink($rab);
        }

        $this->Usulan2025Model->delete_rincian($where, 'usulan_2025_rincian');
        redirect(site_url('usulan_2025/rincian/' . $id_usulan));
    }

    public function get_kegiatan_option($programId = NULL)
    {
        $get_option = $this->Usulan2025Model->getKegiatanOpt($programId);
        echo json_encode($get_option);
    }

    public function get_kro_option($kegiatanId = NULL)
    {
        $get_option = $this->Usulan2025Model->getKroOpt($kegiatanId);
        echo json_encode($get_option);
    }

    public function get_ro_option($kroId = NULL)
    {
        $get_option = $this->Usulan2025Model->getRoOpt($kroId);
        echo json_encode($get_option);
    }

    public function get_komponen_option($roId = NULL)
    {
        $get_option = $this->Usulan2025Model->getKomponenOpt($roId);
        echo json_encode($get_option);
    }

    public function get_alkes($sarana = NULL)
    {
        $get_datas = $this->Usulan2025Model->getAlkes($sarana);
        echo json_encode($get_datas);
    }

    public function get_all_alkes()
    {
        $get_datas = $this->Usulan2025Model->getAllAlkes();
        echo json_encode($get_datas);
    }

    public function get_perkantoran($komponen = NULL)
    {
        $get_datas = $this->Usulan2025Model->getPerkantoran($komponen);
        echo json_encode($get_datas);
    }

    public function rincian_action()
    {
        $id             = $this->input->post('id');
        $id_usulan      = $this->input->post('id_usulan');
        $program        = $this->input->post('program');
        $kegiatan       = $this->input->post('kegiatan');
        $kro            = $this->input->post('kro');
        $ro             = $this->input->post('ro');
        $komponen       = $this->input->post('komponen');
        $kode_alkes     = $this->input->post('kode_alkes');
        $alkes          = $this->input->post('nama_alkes');
        $hagra_alkes    = $this->input->post('harga');
        $qty_alkes      = $this->input->post('qty');
        $kode_lainnya   = $this->input->post('kode_alkes_lainnya');
        $alkes_lainnya  = $this->input->post('nama_alkes_lainnya');
        $hagra_lainnya  = $this->input->post('harga_alkes_lainnya');
        $qty_lainnya    = $this->input->post('qty_alkes_lainnya');
        $perkantoran    = $this->input->post('nama_layanan');
        $kode_layanan   = $this->input->post('kode_layanan');
        $total_layanan  = $this->input->post('total');
        $satuan         = $this->input->post('satuan');
        $pembiayaan     = $this->input->post('pembiayaan');
        $lokus          = $this->input->post('lokus');
        $target_28      = $this->input->post('target_28');
        $target_25      = $this->input->post('target_25') != '' ? $this->input->post('target_25') : 0;
        $target_26      = $this->input->post('target_26') != '' ? $this->input->post('target_26') : 0;
        $target_27      = $this->input->post('target_27') != '' ? $this->input->post('target_27') : 0;
        $sarana         = $this->input->post('sarana');
        $pembiayaan_28  = str_replace('.', '', $this->input->post('pembiayaan_28'));
        $pembiayaan_25  = $this->input->post('pembiayaan_25') ? str_replace('.', '', $this->input->post('pembiayaan_25')) : 0;
        $pembiayaan_26  = $this->input->post('pembiayaan_26') ? str_replace('.', '', $this->input->post('pembiayaan_26')) : 0;
        $pembiayaan_27  = $this->input->post('pembiayaan_27') ? str_replace('.', '', $this->input->post('pembiayaan_27')) : 0;
        $kode_satker    = $this->session->userdata('kode_satker');
        $justifikasi_baru = $this->input->post('justifikasi_baru');
        $tor = '';
        $rab = '';
        $justifikasi = '';

        if ($alkes != null) {
            $alkes_arr = array();
        } else {
            $alkes_arr = null;
        }

        if ($alkes_lainnya != null) {
            $alkes_lainnya_arr = array();
        } else {
            $alkes_lainnya_arr = null;
        }

        if ($perkantoran != null) {
            $perkantoran_arr = array();
        } else {
            $perkantoran_arr = null;
        }

        if (isset($alkes)) {
            foreach ($alkes as $key => $nama) {
                $harga = str_replace('.', '', $hagra_alkes[$key]);
                $alkes_arr[] = array(
                    'kode' => $kode_alkes[$key],
                    'nama' => $alkes[$key],
                    'harga' => $harga,
                    'qty'  => $qty_alkes[$key],
                    'total' => $harga * $qty_alkes[$key]
                );
            }
        }


        if (isset($alkes_lainnya)) {
            foreach ($alkes_lainnya as $key => $nama) {
                $harga = str_replace('.', '', $hagra_lainnya[$key]);
                $alkes_lainnya_arr[] = array(
                    'kode' => $kode_lainnya[$key],
                    'nama' => $alkes_lainnya[$key],
                    'harga' => $harga,
                    'qty'  => $qty_lainnya[$key],
                    'total' => $harga * $qty_lainnya[$key]
                );
            }
        }

        if (isset($perkantoran)) {
            foreach ($perkantoran as $key => $nama) {
                $harga = str_replace('.', '', $total_layanan[$key]);
                $perkantoran_arr[] = array(
                    'kode' => $kode_layanan[$key],
                    'nama' => $perkantoran[$key],
                    'total' => $harga,
                );
            }
        }

        $config_tor['upload_path']          = FCPATH . 'upload_usulan_2025/tor/';
        $config_tor['allowed_types']        = 'pdf|application/pdf';
        $config_tor['max_size']             = 10250;
        $config_tor['file_name']            = str_replace('/', '-', $kode_satker) . ' TOR - ' . $id;
        $this->upload->initialize($config_tor);
        if (!$this->upload->do_upload('tor')) {
            // echo $this->upload->display_errors();exit;
        } else {
            $dt = $this->upload->data();
            $tor = $dt['file_name'];
        }

        $config_rab['upload_path']          = FCPATH . 'upload_usulan_2025/rab/';
        $config_rab['allowed_types']        = 'pdf|application/pdf';
        $config_rab['max_size']             = 10250;
        $config_rab['file_name']            = str_replace('/', '-', $kode_satker) . ' RAB - ' . $id;
        $this->upload->initialize($config_rab);
        if (!$this->upload->do_upload('rab')) {
            // echo $this->upload->display_errors();exit;
        } else {
            $dt = $this->upload->data();
            $rab = $dt['file_name'];
        }

        $config_jus['upload_path']          = './upload_usulan_2025/justifikasi/';
        $config_jus['allowed_types']        = 'pdf|application/pdf';
        $config_jus['max_size']             = 10250;
        $config_jus['file_name']            = str_replace('/', '-', $kode_satker) . ' Justifikasi - ' . $id;
        $this->upload->initialize($config_jus);
        if (!$this->upload->do_upload('justifikasi')) {
            // echo $this->upload->display_errors();exit;
        } else {
            $dt = $this->upload->data();
            $justifikasi = $dt['file_name'];
        }

        $data = array(
            'id'            => $id,
            'id_usulan'     => $id_usulan,
            'kode_satker'   => $kode_satker,
            'program'       => $program,
            'kegiatan'      => $kegiatan,
            'kro'           => $kro,
            'ro'            => $ro,
            'komponen'      => $komponen,
            'satuan'        => $satuan,
            'pembiayaan'    => $pembiayaan,
            'lokus'         => $lokus,
            'tor'           => $tor,
            'rab'           => $rab,
            'justifikasi'   => $justifikasi,
            'target_28'     => $target_28,
            'target_25'     => $target_25,
            'target_26'     => $target_26,
            'target_27'     => $target_27,
            'pembiayaan_28' => $pembiayaan_28,
            'pembiayaan_25' => $pembiayaan_25,
            'pembiayaan_26' => $pembiayaan_26,
            'pembiayaan_27' => $pembiayaan_27,
            'justifikasi_baru' => $justifikasi_baru,
            'sarana'        => $sarana,
        );

        if ($perkantoran_arr != array() && $perkantoran_arr != null) $data['perkantoran'] = json_encode($perkantoran_arr);
        if ($alkes_arr != array() && $alkes_arr != null) $data['alkes'] = json_encode($alkes_arr);
        if ($alkes_lainnya_arr != array() && $alkes_lainnya_arr != null) $data['alkes_lainnya'] = json_encode($alkes_lainnya_arr);

        // echo '<pre>';
        // print_r($data);
        // echo '</pre>';
        // exit();

        $this->Usulan2025Model->insert_rincian($data, 'usulan_2025_rincian');
        redirect(site_url('usulan_2025/rincian/' . $id_usulan));
    }

    public function delete_tor($id)
    {
        $row = $this->Usulan2025Model->get_rincian_by_id($id);
        $file = './upload_usulan_2025/tor/' . $row->tor;
        unlink($file);
        $data = array('tor' => NULL);
        $this->Usulan2025Model->update_rincian($id, $data);
        redirect(site_url('usulan_2025/edit_rincian/' . $id));
    }

    public function delete_rab($id)
    {
        $row = $this->Usulan2025Model->get_rincian_by_id($id);
        $file = './upload_usulan_2025/rab/' . $row->rab;
        unlink($file);
        $data = array('rab' => NULL);
        $this->Usulan2025Model->update_rincian($id, $data);
        redirect(site_url('usulan_2025/edit_rincian/' . $id));
    }

    public function delete_justifikasi($id)
    {
        $row = $this->Usulan2025Model->get_rincian_by_id($id);
        $file = './upload_usulan_2025/justifikasi/' . $row->justifikasi;
        unlink($file);
        $data = array('justifikasi' => NULL);
        $this->Usulan2025Model->update_rincian($id, $data);
        redirect(site_url('usulan_2025/edit_rincian/' . $id));
    }

    public function download_surat_usulan($id)
    {
        $data = $this->Usulan2025Model->download($id, 'usulan_2025');
        force_download('upload_usulan_2025/surat_usulan/' . $data->surat_usulan, NULL);
        return redirect()->back();
    }

    public function download_tor($id)
    {
        $data = $this->Usulan2025Model->download($id, 'usulan_2025_rincian');
        force_download('upload_usulan_2025/tor/' . $data->tor, NULL);
        return redirect()->back();
    }

    public function download_rab($id)
    {
        $data = $this->Usulan2025Model->download($id, 'usulan_2025_rincian');
        force_download('upload_usulan_2025/rab/' . $data->rab, NULL);
        return redirect()->back();
    }

    public function download_justifikasi($id)
    {
        $data = $this->Usulan2025Model->download($id, 'usulan_2025_rincian');
        force_download('upload_usulan_2025/justifikasi/' . $data->justifikasi, NULL);
        return redirect()->back();
    }

    public function download_rincian($id_usulan)
    {
        setlocale(LC_ALL, 'IND');
        date_default_timezone_set('Asia/Jakarta');
        $date = strftime('%d %m %Y');
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $arr_date = explode(' ', $date);
        $tanggal = $arr_date[0] . ' ' . $bulan[(int)$arr_date[1] - 1] . ' ' . $arr_date[2];

        $usulan = $this->Usulan2025Model->get_by_id($id_usulan);
        $rincian = $this->Usulan2025Model->get_limit_lokus($id_usulan);
        $total = $this->Usulan2025Model->sub_total($id_usulan);
        $base_data = $this->Usulan2025Model->cetak_rincian($id_usulan);

        $count_alkes = 0;
        $count_alkes_lainnya = 0;
        $count_perkantoran = 0;

        for ($i = 0; $i < count($base_data); $i++) {
            $alkes = json_decode($base_data[$i]['alkes']);
            $alkes_lainnya = json_decode($base_data[$i]['alkes_lainnya']);
            $perkantoran = json_decode($base_data[$i]['perkantoran']);

            if ($alkes != null) {
                $count_alkes += count($alkes);
            }
            if ($alkes_lainnya != null) {
                $count_alkes_lainnya += count($alkes_lainnya);
            }
            if ($perkantoran != null) {
                $count_perkantoran += count($perkantoran);
            }
        }

        $data = array(
            'no_surat'  => $usulan->no_surat,
            'nama'      => $usulan->nama_ttd,
            'nip'       => $usulan->nip_ttd,
            'jabatan'   => $usulan->jabatan_ttd,
            'satker'    => $usulan->satker,
            'lokasi'    => $rincian->nama_lokus,
            'tanggal'   => $tanggal,
            'total'     => $total,
            'data_rincian' => $this->Usulan2025Model->cetak_rincian($id_usulan),
            'count_alkes'  => $count_alkes,
            'count_perkantoran' => $count_perkantoran,
            'count_alkes_lainnya' => $count_alkes_lainnya,
        );

        $program = $this->Usulan2025Model->program($id_usulan);
        $tbody_a = '';
        $tbody_b = '';
        $tbody_total_b = '';

        foreach ($program as $key1 => $val1) {
            if (!empty($program)) {
                $branch = 'true';
            } else {
                $branch = 'false';
            }

            $tbody_a .= '
                <tr level="0" atrval="' . $val1->program . '" data-tt-parent-id="" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . '" data-tt-branch="' . $branch . '" class="program">
                    <td style="text-align:left;">' . $val1->kode_program . '</td>
                    <td style="text-align:left;">' . $val1->nama_program . '</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            ';

            $tbody_b .= '
                <tr level="0" atrval="' . $val1->program . '" data-tt-parent-id="" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . '" data-tt-branch="' . $branch . '" class="program">
                    <td style="text-align:left;">' . $val1->kode_program . '</td>
                    <td style="text-align:left;">' . $val1->nama_program . '</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            ';

            $kegiatan = $this->Usulan2025Model->kegiatan($id_usulan, $val1->program);
            foreach ($kegiatan as $key2 => $val2) {
                $tbody_a .= '
                    <tr level="1" atrval="' . $val2->kegiatan . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . '" data-tt-branch="' . $branch . '" class="program">
                        <td style="text-align:left;">' . $val2->kode_kegiatan . '</td>
                        <td style="text-align:left;">' . $val2->nama_kegiatan . '</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                ';

                $tbody_b .= '
                    <tr level="1" atrval="' . $val2->kegiatan . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . '" data-tt-branch="' . $branch . '" class="program">
                        <td style="text-align:left;">' . $val2->kode_kegiatan . '</td>
                        <td style="text-align:left;">' . $val2->nama_kegiatan . '</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                ';

                $kro = $this->Usulan2025Model->kro($id_usulan, $val1->program, $val2->kegiatan);
                foreach ($kro as $key3 => $val3) {
                    $tbody_a .= '
                        <tr level="2" atrval="' . $val3->kro . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-branch="' . $branch . '" class="kro">
                            <td style="text-align:left;">' . $val3->kode_kro . '</td>
                            <td style="text-align:left;">' . $val3->nama_kro . '</td>
                            <td>' . $val3->sum_target_25 . '</td>
                            <td></td>
                            <td><div class="pull-left">Rp.</div>' . number_format($val3->sum_pem_25, 0, ',', '.') . '</td>
                            <td>' . $val3->sum_target_26 . '</td>
                            <td>' . $val3->sum_target_27 . '</td>
                            <td>' . $val3->sum_target_28 . '</td>
                            <td><div class="pull-left">Rp.</div>' . number_format($val3->sum_pem_26, 0, ',', '.') . '</td>
                            <td><div class="pull-left">Rp.</div>' . number_format($val3->sum_pem_27, 0, ',', '.') . '</td>
                            <td><div class="pull-left">Rp.</div>' . number_format($val3->sum_pem_28, 0, ',', '.') . '</td>
                        </tr>
                    ';

                    $tbody_b .= '
                        <tr level="2" atrval="' . $val3->kro . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-branch="' . $branch . '" class="kro">
                            <td style="text-align:left;">' . $val3->kode_kro . '</td>
                            <td style="text-align:left;">' . $val3->nama_kro . '</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    ';

                    $ro = $this->Usulan2025Model->ro($id_usulan, $val1->program, $val2->kegiatan, $val3->kro);
                    foreach ($ro as $key4 => $val4) {
                        $tbody_a .= '
                            <tr level="3" atrval="' . $val4->ro . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key4 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-branch="' . $branch . '" >
                                <td style="text-align:left;">' . $val4->kode_ro . '</td>
                                <td style="text-align:left;">' . $val4->nama_ro . '</td>
                                <td>' . $val4->sum_target_25 . '</td>
                                <td></td>
                                <td><div class="pull-left">Rp.</div>' . number_format($val4->sum_pem_25, 0, ',', '.') . '</td>
                                <td>' . $val4->sum_target_26 . '</td>
                                <td>' . $val4->sum_target_27 . '</td>
                                <td>' . $val4->sum_target_28 . '</td>
                                <td><div class="pull-left">Rp.</div>' . number_format($val4->sum_pem_26, 0, ',', '.') . '</td>
                                <td><div class="pull-left">Rp.</div>' . number_format($val4->sum_pem_27, 0, ',', '.') . '</td>
                                <td><div class="pull-left">Rp.</div>' . number_format($val4->sum_pem_28, 0, ',', '.') . '</td>
                            </tr>
                        ';

                        $tbody_b .= '
                            <tr level="3" atrval="' . $val4->ro . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key4 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-branch="' . $branch . '" >
                                <td style="text-align:left;">' . $val4->kode_ro . '</td>
                                <td style="text-align:left;">' . $val4->nama_ro . '</td>
                                <td><div class="pull-left">Rp.</div>' . (($val4->pembiayaan == "1") ? number_format($val4->sum_pem_25, 0, ',', '.') : "0") . '</td>
                                <td><div class="pull-left">Rp.</div>' . (($val4->pembiayaan == "2") ? number_format($val4->sum_pem_25, 0, ',', '.') : "0") . '</td>
                                <td><div class="pull-left">Rp.</div>' . (($val4->pembiayaan == "3") ? number_format($val4->sum_pem_25, 0, ',', '.') : "0") . '</td>
                                <td><div class="pull-left">Rp.</div>' . (($val4->pembiayaan == "4") ? number_format($val4->sum_pem_25, 0, ',', '.') : "0") . '</td>
                                <td><div class="pull-left">Rp.</div>' . number_format($val4->sum_pem_25, 0, ',', '.') . '</td>
                            </tr>
                        ';

                        $komponen = $this->Usulan2025Model->komponen($id_usulan, $val1->program, $val2->kegiatan, $val3->kro, $val4->ro);
                        foreach ($komponen as $key5 => $val5) {
                            $tbody_a .= '
                                <tr level="4" atrval="' . $val5->komponen . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key4 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key4 + 1), 2, "0", STR_PAD_LEFT)  . ($key5 + 1) . '" data-tt-branch="false" >
                                    <td style="text-align:left;">' . $val5->kode_komponen . '</td>
                                    <td style="text-align:left;">' . $val5->nama_komponen . '</td>
                                    <td>' . $val5->target_25 . '</td>
                                    <td>' . $val5->nama_satuan . '</td>
                                    <td><div class="pull-left">Rp.</div>' . number_format($val5->pembiayaan_25, 0, ',', '.') . '</td>
                                    <td>' . $val5->target_26 . '</td>
                                    <td>' . $val5->target_27 . '</td>
                                    <td>' . $val5->target_28 . '</td>
                                    <td><div class="pull-left">Rp.</div>' . number_format($val5->pembiayaan_26, 0, ',', '.') . '</td>
                                    <td><div class="pull-left">Rp.</div>' . number_format($val5->pembiayaan_27, 0, ',', '.') . '</td>
                                    <td><div class="pull-left">Rp.</div>' . number_format($val5->pembiayaan_28, 0, ',', '.') . '</td>
                                </tr>
                            ';

                            $tbody_b .= '
                                <tr level="4" atrval="' . $val5->komponen . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key4 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key4 + 1), 2, "0", STR_PAD_LEFT)  . ($key5 + 1) . '" data-tt-branch="false" >
                                    <td style="text-align:left;">' . $val5->kode_komponen . '</td>
                                    <td style="text-align:left;">' . $val5->nama_komponen . '</td>
                                    <td><div class="pull-left">Rp.</div>' . (($val5->pembiayaan == "1") ? number_format($val5->pembiayaan_25, 0, ',', '.') : "0") . '</td>
                                    <td><div class="pull-left">Rp.</div>' . (($val5->pembiayaan == "2") ? number_format($val5->pembiayaan_25, 0, ',', '.') : "0") . '</td>
                                    <td><div class="pull-left">Rp.</div>' . (($val5->pembiayaan == "3") ? number_format($val5->pembiayaan_25, 0, ',', '.') : "0") . '</td>
                                    <td><div class="pull-left">Rp.</div>' . (($val5->pembiayaan == "4") ? number_format($val5->pembiayaan_25, 0, ',', '.') : "0") . '</td>
                                    <td><div class="pull-left">Rp.</div>' . number_format($val5->pembiayaan_25, 0, ',', '.') . '</td>
                                </tr>
                            ';
                        }
                    }
                }
            }
        }

        for ($i = 1; $i <= 4; $i++) {
            $total_sumber[$i] = $this->Usulan2025Model->sub_total_sumber($id_usulan, $i);
            // $sub_total += $total_sumber[$i]->total_pembiayaan_25;
        }
        
        $sub_total = $total_sumber[1]->total_pembiayaan_25 + $total_sumber[2]->total_pembiayaan_25 + $total_sumber[3]->total_pembiayaan_25 + $total_sumber[4]->total_pembiayaan_25;

        $tbody_total_b = '
            <tr class="total">
                <td class="real" colspan="2">Total</td>
                <td><div class="pull-left">Rp.</div>' . number_format($total_sumber[1]->total_pembiayaan_25, 0, ',', '.') . '</td>
                <td><div class="pull-left">Rp.</div>' . number_format($total_sumber[2]->total_pembiayaan_25, 0, ',', '.') . '</td>
                <td><div class="pull-left">Rp.</div>' . number_format($total_sumber[3]->total_pembiayaan_25, 0, ',', '.') . '</td>
                <td><div class="pull-left">Rp.</div>' . number_format($total_sumber[4]->total_pembiayaan_25, 0, ',', '.') . '</td>
                <td><div class="pull-left">Rp.</div>' . number_format($sub_total, 0, ',', '.') . '</td>
            </tr>
        ';

        $data['tbody_a'] = $tbody_a;
        $data['tbody_b'] = $tbody_b;
        $data['tbody_total_b'] = $tbody_total_b;

        $this->load->view('usulan2025/cetak_rincian', $data);
    }

    public function get_rekap_data()
    {
        $data = array();
        $no = $_POST['start'];
        $program = $_POST['program'] != null ? $_POST['program'] : 0;
        $kegiatan = $_POST['kegiatan'] != null ? $_POST['kegiatan'] : 0;
        $kro = $_POST['kro'] != null ? $_POST['kro'] : 0;
        $ro = $_POST['ro'] != null ? $_POST['ro'] : 0;
        $komponen = $_POST['komponen'] != null ? $_POST['komponen'] : 0;
        $datalist = $this->Usulan2025Model->get_datatables($program, $kegiatan, $kro, $ro, $komponen);

        foreach ($datalist as $list) {
            $no++;
            $row = array();

            $row[] = !isset($list->kode) ? '-' : $list->kode;
            $row[] = !isset($list->nama) ? 'Total Keseluruhan' : $list->nama;
            $row[] = !isset($list->total) ? "Rp. 0" : "Rp. " . number_format("$list->total", 2, ",", ".");;

            $data[] = $row;
        }

        $output = array(
            'draw' => $_POST['draw'],
            "recordsTotal" => $this->Usulan2025Model->count_all(),
            "recordsFiltered" => $this->Usulan2025Model->count_filtered($program, $kegiatan, $kro, $ro, $komponen),
            "data" => $data,
        );

        echo json_encode($output);
    }

    public function download_rekap($kode_satker = NULL)
    {
        $data = array();
        $tbody = '';

        ($kode_satker != null) ? $program = $this->Usulan2025Model->rekapProgram($kode_satker) : $program = $this->Usulan2025Model->rekapProgram();
        foreach ($program as $key1 => $val1) {
            if (!empty($program)) {
                $branch = 'true';
            } else {
                $branch = 'false';
            }

            $tbody .= '
                <tr level="0" atrval="' . $val1->program . '" data-tt-parent-id="" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . '" data-tt-branch="' . $branch . '" class="program">
                    <td style="text-align:left;">' . $val1->kode_program . '</td>
                    <td style="text-align:left;">' . $val1->nama_program . '</td>
                    <td><div class="pull-left">Rp.</div>' . number_format($val1->total_program, 0, ',', '.') . '</td>
                </tr>
            ';

            ($kode_satker != null) ? $kegiatan = $this->Usulan2025Model->rekapKegiatan($val1->program, $kode_satker) : $kegiatan = $this->Usulan2025Model->rekapKegiatan($val1->program);
            foreach ($kegiatan as $key2 => $val2) {
                $tbody .= '
                    <tr level="1" atrval="' . $val2->kegiatan . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . '" data-tt-branch="' . $branch . '" class="program">
                        <td style="text-align:left;">' . $val2->kode_kegiatan . '</td>
                        <td style="text-align:left;">' . $val2->nama_kegiatan . '</td>
                        <td><div class="pull-left">Rp.</div>' . number_format($val2->total_kegiatan, 0, ',', '.') . '</td>
                    </tr>
                ';

                ($kode_satker != null) ? $kro = $this->Usulan2025Model->rekapKro($val1->program, $val2->kegiatan, $kode_satker) : $kro = $this->Usulan2025Model->rekapKro($val1->program, $val2->kegiatan);
                foreach ($kro as $key3 => $val3) {
                    $tbody .= '
                        <tr level="2" atrval="' . $val3->kro . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-branch="' . $branch . '" class="kro">
                            <td style="text-align:left;">' . $val3->kode_kro . '</td>
                            <td style="text-align:left;">' . $val3->nama_kro . '</td>
                            <td><div class="pull-left">Rp.</div>' . number_format($val3->total_kro, 0, ',', '.') . '</td>
                        </tr>
                    ';

                    ($kode_satker != null) ? $ro = $this->Usulan2025Model->rekapRo($val1->program, $val2->kegiatan, $val3->kro, $kode_satker) : $ro = $this->Usulan2025Model->rekapRo($val1->program, $val2->kegiatan, $val3->kro);
                    foreach ($ro as $key4 => $val4) {
                        $tbody .= '
                            <tr level="3" atrval="' . $val4->ro . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key4 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-branch="' . $branch . '" >
                                <td style="text-align:left;">' . $val4->kode_ro . '</td>
                                <td style="text-align:left;">' . $val4->nama_ro . '</td>
                                <td><div class="pull-left">Rp.</div>' . number_format($val4->total_ro, 0, ',', '.') . '</td>
                            </tr>
                        ';

                        ($kode_satker != null) ? $komponen = $this->Usulan2025Model->rekapKomponen($val1->program, $val2->kegiatan, $val3->kro, $val4->ro, $kode_satker) : $komponen = $this->Usulan2025Model->rekapKomponen($val1->program, $val2->kegiatan, $val3->kro, $val4->ro);
                        foreach ($komponen as $key5 => $val5) {
                            $tbody .= '
                                <tr level="4" atrval="' . $val5->komponen . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key4 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key4 + 1), 2, "0", STR_PAD_LEFT)  . ($key5 + 1) . '" data-tt-branch="false" >
                                    <td style="text-align:left;">' . $val5->kode_komponen . '</td>
                                    <td style="text-align:left;">' . $val5->nama_komponen . '</td>
                                    <td><div class="pull-left">Rp.</div>' . number_format($val5->total_komponen, 0, ',', '.') . '</td>
                                </tr>
                            ';
                        }
                    }
                }
            }
        }

        if ($kode_satker != NULL) {
            $usulan = $this->Usulan2025Model->get_by_kode_satker($kode_satker);
            $data['satker'] = $usulan->satker;
            $data['no_surat'] = $usulan->no_surat;
        }

        $data['tbody'] = $tbody;
        ($kode_satker != null) ? $data['total'] = $this->Usulan2025Model->rekapTotalPembiayaan25($kode_satker) : $data['total'] = $this->Usulan2025Model->rekapTotalPembiayaan25();

        $this->load->view('usulan2025/cetak_rekap', $data);
    }

    public function download_rincian_usulan_alkes($kode_satker = NULL)
    {
        $data['start'] = 1;
        $data['datas'] = $kode_satker != null ? $this->Usulan2025Model->get_usulan_rincian_alkes($kode_satker) : $this->Usulan2025Model->get_usulan_rincian_alkes();

        echo '<pre>';
        print_r($data['datas']);
        echo '</pre>';
        exit;

        $this->load->view('usulan2025/cetak_rincian_usulan_alkes', $data);
    }
}
