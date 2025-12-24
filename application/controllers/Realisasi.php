<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Realisasi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        is_login();
        $this->load->model('RealisasiModel');
        $this->load->library('form_validation');
        $this->load->helper('download');
    }

    public function index() {
        $role = $this->session->userdata('id_user_level');

        if ($role == 4) {
            $kode_satker = $this->session->userdata('kode_satker');

            $data['data_realisasi'] = $this->RealisasiModel->get($kode_satker);
            $data['satker'] = $this->session->userdata('nama');
            $data['persentase_output'] = $this->RealisasiModel->get_avg_output($kode_satker);
            $data['persentase_anggaran'] = $this->RealisasiModel->get_avg_anggaran($kode_satker);
    
            $this->template->load('template', 'realisasi/index', $data);
        } else if ($role == 2) {
            $data['data_realisasi'] = $this->RealisasiModel->get_list_satker();

            $this->template->load('template', 'realisasi/index_admin', $data);
        } else {
            redirect('blokir');
        }
    }

    public function create() {
        $data = array(
            'button'            => 'Simpan',
            'action'            => site_url('realisasi/create_action'),
            'list_program'      => $this->RealisasiModel->getProgram(),
            'program'           => set_value('program'),
            'kegiatan'          => set_value('kegiatan'),
            'kro'               => set_value('kro'),
            'ro'                => set_value('ro'),
            'komponen'          => set_value('komponen'),
            'target'            => set_value('target'),
            'capaian'           => set_value('capaian'),
            'persentase_output' => set_value('persentase_output'),
            'alokasi'           => set_value('alokasi'),
            'realisasi'         => set_value('realisasi'),
            'persentase_anggaran' => set_value('persentase_anggaran'),
            'keterangan'        => set_value('keterangan')
        );

        $this->template->load('template', 'realisasi/form', $data);
    }

    public function edit($id) {
        $row = $this->RealisasiModel->get_by_id($id);
        if ($row) {
            $data = array(
                'id'                => $id,
                'button'            => 'Update',
                'action'            => site_url('realisasi/edit_action'),
                'list_program'      => $this->RealisasiModel->getProgram(),
                'program'           => set_value('program', $row->program),
                'kegiatan'          => set_value('kegiatan', $row->kegiatan),
                'kro'               => set_value('kro', $row->kro),
                'ro'                => set_value('ro', $row->ro),
                'komponen'          => set_value('komponen', $row->komponen),
                'target'            => set_value('target', $row->target),
                'capaian'           => set_value('capaian', $row->capaian),
                'persentase_output' => set_value('persentase_output', $row->persentase_output),
                'alokasi'           => set_value('alokasi', $row->alokasi),
                'realisasi'         => set_value('realisasi', $row->realisasi),
                'persentase_anggaran' => set_value('persentase_anggaran', $row->persentase_anggaran),
                'keterangan'        => set_value('keterangan', $row->ket)
            );

            $this->template->load('template', 'realisasi/form', $data);
        } else {
            $this->session->set_flashdata(
                'message',
                '<div class="alert bg-warning-500" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true"><i class="fal fa-times"></i></span>
                    </button><strong> Record Not Found</strong>
                </div>'
            );
            redirect(site_url('realisasi'));
        }
    }

    public function delete($id) {
        $where = array('id' => $id);
        $this->RealisasiModel->delete($where);
        redirect(site_url('realisasi'));
    }

    public function create_action() {
        $data = [
            'kode_satker'   => $this->session->userdata('kode_satker'),
            'nama_satker'   => $this->session->userdata('nama'),
            'program'       => $this->input->post('program'),
            'kegiatan'      => $this->input->post('kegiatan'),
            'kro'           => $this->input->post('kro'),
            'ro'            => $this->input->post('ro'),
            'komponen'      => $this->input->post('komponen'),
            'target'        => $this->input->post('target'),
            'capaian'       => $this->input->post('capaian'),
            'alokasi'       => str_replace('.', '', $this->input->post('alokasi')),
            'realisasi'     => str_replace('.', '', $this->input->post('realisasi')),
            'ket'           => $this->input->post('keterangan'),
            'persentase_output'     => $this->input->post('persentase_output'),
            'persentase_anggaran'   => $this->input->post('persentase_anggaran')
        ];
        
        $this->RealisasiModel->insert($data);
        redirect(site_url('realisasi'));
    }

    public function edit_action() {
        $data = [
            'program'       => $this->input->post('program'),
            'kegiatan'      => $this->input->post('kegiatan'),
            'kro'           => $this->input->post('kro'),
            'ro'            => $this->input->post('ro'),
            'komponen'      => $this->input->post('komponen'),
            'target'        => $this->input->post('target'),
            'capaian'       => $this->input->post('capaian'),
            'alokasi'       => str_replace('.', '', $this->input->post('alokasi')),
            'realisasi'     => str_replace('.', '', $this->input->post('realisasi')),
            'ket'           => $this->input->post('keterangan'),
            'persentase_output'     => $this->input->post('persentase_output'),
            'persentase_anggaran'   => $this->input->post('persentase_anggaran')
        ];

        $this->RealisasiModel->update($this->input->post('id'), $data);
        $this->session->set_flashdata(
            'message',
            '<div class="alert bg-info-500" role="alert" id="alert_update">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true"><i class="fal fa-times"></i></span>
                </button><strong> Update Record Success</strong>
            </div>'
        );
        redirect(site_url('realisasi'));
    }

    public function get_kegiatan_option($programId = NULL)
    {
        $get_option = $this->RealisasiModel->getKegiatanOpt($programId);
        echo json_encode($get_option);
    }

    public function get_kro_option($kegiatanId = NULL)
    {
        $get_option = $this->RealisasiModel->getKroOpt($kegiatanId);
        echo json_encode($get_option);
    }

    public function get_ro_option($kroId = NULL)
    {
        $get_option = $this->RealisasiModel->getRoOpt($kroId);
        echo json_encode($get_option);
    }

    public function get_komponen_option($roId = NULL)
    {
        $get_option = $this->RealisasiModel->getKomponenOpt($roId);
        echo json_encode($get_option);
    }

    public function download_pdf($kode_satker) {
        setlocale(LC_ALL, 'IND');
        date_default_timezone_set('Asia/Jakarta');
        $date = strftime('%d %m %Y');
        $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $arr_date = explode(' ', $date);
        $tanggal = $arr_date[0] . ' ' . $bulan[(int)$arr_date[1] - 1] . ' ' . $arr_date[2];

        $program = $this->RealisasiModel->program($kode_satker);
        $tbody = '';

        foreach ($program as $key1 => $val1) {
            if (!empty($program)) {
                $branch = 'true';
            } else {
                $branch = 'false';
            }

            $kegiatan = $this->RealisasiModel->kegiatan($kode_satker, $val1->program);
            foreach ($kegiatan as $key2 => $val2) {

                $kro = $this->RealisasiModel->kro($kode_satker, $val1->program, $val2->kegiatan);
                foreach ($kro as $key3 => $val3) {

                    $ro = $this->RealisasiModel->ro($kode_satker, $val1->program, $val2->kegiatan, $val3->kro);
                    foreach ($ro as $key4 => $val4) {

                        $komponen = $this->RealisasiModel->komponen($kode_satker, $val1->program, $val2->kegiatan, $val3->kro, $val4->ro);
                        foreach ($komponen as $key5 => $val5) {
                            $tbody .= '
                                <tr level="4" atrval="' . $val5->komponen . '" data-tt-parent-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key4 + 1), 2, "0", STR_PAD_LEFT)  . '" data-tt-id="' . (string) str_pad(($key1 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key2 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key3 + 1), 2, "0", STR_PAD_LEFT) . (string) str_pad(($key4 + 1), 2, "0", STR_PAD_LEFT)  . ($key5 + 1) . '" data-tt-branch="false" >
                                    <td style="text-align:left;">' . $val5->kode_komponen . '</td>
                                    <td style="text-align:left;">' . $val5->nama_komponen . '</td>
                                    <td>' . $val5->target . '</td>
                                    <td>' . $val5->capaian . '</td>
                                    <td>' . $val5->persentase_output . '%</td>
                                    <td><div class="pull-left">Rp.</div>' . number_format($val5->alokasi, 0, ',', '.') . '</td>
                                    <td><div class="pull-left">Rp.</div>' . number_format($val5->realisasi, 0, ',', '.') . '</td>
                                    <td>' . $val5->persentase_anggaran . '%</td>
                                    <td>' . $val5->ket . '</td>
                                </tr>
                            ';
                        }
                    }
                }
            }
        }

        $data['tbody'] = $tbody;
        $data['output'] = $this->RealisasiModel->get_avg_output($kode_satker);
        $data['anggaran'] = $this->RealisasiModel->get_avg_anggaran($kode_satker);
        $data['satker'] = $program[0]->nama_satker;
        $data['kode_satker'] = $kode_satker;
        $this->load->view('realisasi/pdf', $data);
    }

    public function detail($kode_satker) {
        $data['data_realisasi'] = $this->RealisasiModel->get($kode_satker);
        $data['nama_satker'] = $data['data_realisasi'][0]->nama_satker;
        $data['kode_satker'] = $kode_satker;
        $data['RealisasiModel'] = $this->RealisasiModel();
        $data['persentase_output'] = $this->RealisasiModel->get_avg_output($kode_satker);
        $data['persentase_anggaran'] = $this->RealisasiModel->get_avg_anggaran($kode_satker);

        $this->template->load('template', 'realisasi/detail', $data);
    }
}