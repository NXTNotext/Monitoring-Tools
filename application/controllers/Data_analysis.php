<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_analysis extends CI_Controller {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Makassar');

        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model('M_Analysis');
        $this->load->helper(array('url', 'form'));
    }

    public function index() {
        $days = (int)($this->input->get('days') ?? 7);
        $year = (int)($this->input->get('year') ?? date('Y'));

        $data['title']          = 'Data Analysis';
        $data['selected_days']  = $days;
        $data['selected_year']  = $year;
        $data['kpi']            = $this->M_Analysis->get_kpi_summary($days, $year);
        $data['top_tools']      = $this->M_Analysis->get_top_borrowed_tools($days, 5);
        $data['categories']     = $this->M_Analysis->get_category_breakdown($days);
        $data['recommendations']= $this->M_Analysis->get_procurement_recommendations(10);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('data_analysis', $data);
        $this->load->view('templates/footer');
    }
}