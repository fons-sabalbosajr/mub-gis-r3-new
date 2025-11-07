<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if(!$this->__user->is_authenticated()) { redirect('secure/login', 'refresh'); exit(); }
    }

    public function index() {
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data = array(
            'pageId'          => 'report',
            'title'           => 'Establishment Report',
            'all_provinces'		=> $this->establishment_model->getDistinctEstablishments($filter="province"),
            'all_municipality'	=> $this->establishment_model->getDistinctEstablishments($filter="municipality"),
            'all_status'		=> $this->establishment_model->getDistinctEstablishments($filter="status"),
            'all_inspector'		=> $this->establishment_model->getDistinctEstablishments($filter="inspector"),
            'exppermits'		=> $this->dashboard_model->getExpiredLists(10, $page)
        );


        $this->global_data->templater('reports/establishment', $data);
    }

}
