<?php

class Agenda extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!isset($_SESSION['logged_in'])) {
            $url = base_url('administrator');
            redirect($url);
        };
        $this->load->model('m_pengguna');


    }

    public function index()
    {
        $this->load->view('admin/v_agenda');
    }

}
