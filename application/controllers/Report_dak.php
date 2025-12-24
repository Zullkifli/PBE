<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Report_dak extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        is_login();
        $this->load->model('Report_dak_model');
        $this->load->library('form_validation');
    }

    public function index()
    {

        $this->template->load('template', 'report_dak');
    }

}
