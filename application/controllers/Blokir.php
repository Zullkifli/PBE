<?php
class Blokir extends CI_Controller
{


    function index()
    {
        //$this->load->view('auth/blokir_akses');
        $role = $this->session->userdata('id_user_level');
        if ($role == '1' || $role == '2') {
            return redirect('grafik/grafik_covid');
        } elseif ($role == '3') {
            return redirect('dash_satker');
        } elseif ($role == '4') {
            return redirect('welcome');
        }elseif($role == '5'){
            return redirect('welcome');
        }elseif($role == '6'){
            return redirect('Realisasi_anggaran_covid_alkes');
        }elseif($role == '7'){
            return redirect('grafik/grafik_covid');
        }elseif($role == '8'){
            return redirect('e_sakip');
        }
    }
}
