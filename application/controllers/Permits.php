<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Permits extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if(!$this->__user->is_authenticated()) { redirect('secure/login', 'refresh'); exit(); }
        $this->load->model('Expiredpermits_model');
    }
    public function index(){
        $model = new Expiredpermits_model;
        $data = array(
            'pageId'	=> 'permits-page',
            'title'		=> 'Expired Permits'
        );
        // $this->global_data->templater('establishments/all', $data);
		$config = array();
        $config["base_url"]		= base_url() . "permits";
        $config["total_rows"]	= $model->countAllExpired();
        $config["per_page"]		= 10;
        $config["uri_segment"]	= 2;

		// Bootstrap Pagination Class Integration
        $config['full_tag_open']	= '<ul class="pagination pull-right">';
        $config['full_tag_close']	= '</ul>';
		$config['first_link']		= 'First'; //&laquo
		$config['first_tag_open']	= '<li>';
		$config['first_tag_close']	= '</li>';
        $config['prev_link']		= 'Previous'; //&#8249
        $config['prev_tag_open']	= '<li class="prev">';
        $config['prev_tag_close']	= '</li>';
        $config['next_link']		= 'Next'; //&#8250
        $config['next_tag_open']	= '<li>';
        $config['next_tag_close']	= '</li>';
		$config['last_link']		= 'Last'; //&raquo
		$config['last_tag_open']	= '<li>';
		$config['last_tag_close']	= '</li>';
        $config['cur_tag_open']		= '<li class="active"><a href="#">';
        $config['cur_tag_close']	= '</a></li>';
        $config['num_tag_open']		= '<li>';
        $config['num_tag_close']	= '</li>';

        $this->pagination->initialize($config);

        $data["pagination"] = $this->pagination->create_links();

        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data['exppermits']		= $model->getExpiredLists($config["per_page"], $page);
		//$data['all_provinces']		= $model->getDistinctEstablishments($filter="province");
		//$data['all_municipality']	= $model->getDistinctEstablishments($filter="municipality");
		//$data['all_status']			= $model->getDistinctEstablishments($filter="status");

    	$this->global_data->templater('permits/all', $data);
    }
    public function testcount(){
        if($this->input->is_ajax_request()){
            $model = new Expiredpermits_model;
            if($posts = $model->countAllExpired()){
                $data= array('response' => 'success', 'posts' => $posts);
                }else{
                $data= array('response' => 'error', 'posts' => 'Failed to fetch data');
            }
           echo json_encode($data);
        }else{
            echo "No direct script access allowed";
        }
    }
}
?>