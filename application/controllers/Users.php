<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

	public function __construct() {
		parent::__construct();
		if(!$this->__user->is_authenticated()) { redirect('secure/login', 'refresh'); exit(); }
	}

	/*
	* index
	*/
	public function index() {
		$data = array(
			'pageId'	=> 'users-page',
			'title'		=> 'Users'
        );

		$config = array();
        $config["base_url"]		= base_url() . "users";
        $config["total_rows"]	= $this->user_model->user_count();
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

        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data["pagination"]			= $this->pagination->create_links();

        $data['users']				= $this->user_model->findall($config["per_page"], $page);
		$page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

    	$data['exppermits']		= $this->dashboard_model->getExpiredLists(10, $page);

    	$this->global_data->templater('users/all', $data);
	}

	/*
	* Page add user
	*/
	
	public function add() {
		$nbtype = $this->establishment_model->getnbtype();
		$data = array(
			'pageId'				=> 'users-page',
        	'title'					=> 'Add User',
			'department_lists'		=> $this->user_model->getDepartmentLists(),
			'municipality_lists' 	=> $this->user_model->getMunicipalities(),
			'position_lists'		=> $this->user_model->getPositionLists(),
			'nbtype'				=> $nbtype
        );
		$page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

    	$data['exppermits']		= $this->dashboard_model->getExpiredLists(10, $page);
    	$this->global_data->templater('users/add', $data);
	}

	/*
	* Page edit user
	*/
	public function edit() {
		//echo $this->establishment_model->getnbspecsubtype(array(null));
		//exit();
		$userid = $this->uri->segment(3);
		$result = $this->user_model->findbyid(array($userid));
		
		if($userid) {
			
			$data = array(
				'pageId' 				=> 'users-page',
				'user'					=> $result,
				'id'					=> $userid,
				'title' 				=> 'Update User Information',
				'department_lists'		=> $this->user_model->getDepartmentLists(),
				'municipality_lists' 	=> $this->user_model->getMunicipalities(),
				'position_lists'		=> $this->user_model->getPositionLists(),
				'nbtype'				=> $this->establishment_model->getnbtype(),	
				'nbsubtype'				=> $this->establishment_model->getnbsubtype(array(null)),	
				'nbspecsubtype'			=> $this->establishment_model->getnbspecsubtype(array(null)),
				'assigned_area' 		=> $this->user_model->get_assigned_area(array($userid)),
				'assigned_nb' 			=> $this->user_model->get_assigned_nb(array($userid)),
			);
			$page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

    		$data['exppermits']		= $this->dashboard_model->getExpiredLists(10, $page);
			$this->global_data->templater('users/edit', $data);	
		} else {
			redirect('/users', 'refresh');
		}
		
	}

	/*
	* Action create user
	*/
	public function create() {
		$pwd = $this->input->post('password');
		$cpassword = $this->input->post('cpassword');

		if ($pwd == $cpassword) {

            $is_upload = true;
			$config['upload_path'] = './signatures/';
			$config['allowed_types'] = 'gif|jpg|png';
			// $config['max_size'] = 2000;
			// $config['max_width'] = 1500;
			// $config['max_height'] = 1500;

			// $this->load->library('upload', $config);
			$this->load->library('upload'); 
			$this->upload->initialize($config);
			$img_data = array();
			if (!$this->upload->do_upload('signature')) {
				// Upload failed; continue gracefully without signature
				$error = array('error' => $this->upload->display_errors());
				$is_upload = false;
			} else {
				$img_data = array('image_metadata' => $this->upload->data());
				$is_upload = true;
			}

			$data = array(
				'signature' 		=> $is_upload && isset($img_data['image_metadata']['file_name']) ? $img_data['image_metadata']['file_name'] : null,
				'name_extension'	=> $this->input->post('name_extension'),
				'firstname'			=> $this->input->post('firstname'),
				'middlename_initial'=> $this->input->post('middlename_initial'),
				'lastname'			=> $this->input->post('lastname'),
				'suffix'			=> $this->input->post('suffix'),
				'position_id'		=> $this->input->post('position'),
				'department_id'		=> $this->input->post('department'),
				'email'				=> $this->input->post('email'),
				'username'			=> $this->input->post('username'),
				'date_created'		=> date( 'Y-m-d H:i:s', strtotime( 'now' ) )
			);
			$result = $this->user_model->create($data, $pwd);

			$assigned_area = $this->input->post('municipality');
			if($assigned_area) {
				foreach ($assigned_area as $item) {
					$data_area = array(
						'inspector_id' => $result['id'],
						'municipality_id' => $item
					);
					$result_area = $this->user_model->add_assigned_area($data_area);
				}
			}
			$assigned_nb = $this->input->post('nb_specsubtype');
			if($assigned_nb) {
			foreach ($assigned_nb as $item) {
					$data_nb = array(
						'inspector_id' => $result['id'],
						'nb_specsubtype_id' => $item
					);
					$result_nb = $this->user_model->add_assigned_nb($data_nb);
				}
			}

   			$msg = ($result['id'])?'success':'warning';
    		if ($result['id']) {
				redirect('/users', 'refresh');
    		}else{
    			$this->session->set_flashdata('add_user_msg', $msg);
				redirect('/users/add', 'refresh');
    		}

		}else{			
    		$this->session->set_flashdata('password_msg', 'Password and confirm password are not match!');
			redirect('/users/add', 'refresh');
		}
	}

	/*
	* Action update user info
	*/
	public function update() {

		$signature_val = $this->input->post('signature');
		if(!$signature_val) {
			$is_upload = true;
			$config['upload_path'] = './signatures/';
			$config['allowed_types'] = 'gif|jpg|png';
			// $config['max_size'] = 2000;
			// $config['max_width'] = 1500;
			// $config['max_height'] = 1500;
			
			// $this->load->library('upload', $config);
			$this->load->library('upload'); 
			$this->upload->initialize($config);
			$img_data = array();
			if (!$this->upload->do_upload('signature')) {
				// Upload failed; keep existing signature
				$error = array('error' => $this->upload->display_errors());
				$is_upload = false;
				$signature_val = $this->input->post('signature');
			} else {
				$img_data = array('image_metadata' => $this->upload->data());
				$is_upload = true;
			}

			if ($is_upload && isset($img_data['image_metadata']['file_name'])) {
				$signature_val = $img_data['image_metadata']['file_name'];
			}
		}		

		$pwd = $this->input->post('pwd');
		$npwd = $this->input->post('npassword');
		$userid = $this->input->post('userid');

		$data = array(
			'signature'			=> $signature_val,
			'name_extension'	=> $this->input->post('name_extension'),
			'firstname'			=> $this->input->post('firstname'),
			'middlename_initial'=> $this->input->post('middlename_initial'),
			'lastname'			=> $this->input->post('lastname'),
			'suffix'			=> $this->input->post('suffix'),
			'position_id'		=> $this->input->post('position'),
			'department_id'		=> $this->input->post('department'),
			'email'				=> $this->input->post('email'),
			'username'			=> $this->input->post('username')
		);
		$result = $this->user_model->update($data, $userid);
		if($npwd != "") {
			$updatePassword = $this->user_model->redoPass($userid);
			if($updatePassword['action'] == "update"){
				$updatePassword = $this->user_model->updatePassword($userid, $npwd);
			}
		}
		$assigned_area = $this->input->post('municipality');
		if($assigned_area) {
			foreach ($assigned_area as $item) {
				$data_area = array(
					'inspector_id' => $result['id'],
					'municipality_id' => $item
				);
				$result_area = $this->user_model->add_assigned_area($data_area);
			}
		}
		$assigned_nb = $this->input->post('nb_specsubtype');
		if($assigned_nb) {
		foreach ($assigned_nb as $item) {
				$data_nb = array(
					'inspector_id' => $result['id'],
					'nb_specsubtype_id' => $item
				);
				if(!$this->user_model->checknbexist($result['id'],$item)){
					$result_nb = $this->user_model->add_assigned_nb($data_nb);
				}
			}
		}

		$msg = ($result['id'])?'success':'warning';
		if ($result['id']) {
			redirect('/users', 'refresh');
		}else{
			$this->session->set_flashdata('add_user_msg', $msg);
			redirect('/users/add', 'refresh');
		}
		
		
		redirect('/users', 'refresh');
	}

	/*
	* Action
	*/
	public function delete() {
		$userid = $this->input->post('userid');
		$result = $this->user_model->delete($userid);

		redirect('/users', 'refresh');
	}

	public function importxx(){
    
		//open uploaded csv file with read only mode
		define('CSV_PATH',"C:\\xampp\\htdocs\\avinnovz\\icimesr3\\documents\\");
		// filename
		$csvFile = CSV_PATH . "users.csv"; 

		if (($csvFile = fopen($csvFile, "r")) !== FALSE) {
			
			//skip first line
			$handler = fgetcsv($csvFile);

			if (count($handler) == 9) {
			
				//parse data from csv file line by line
				while(($line = fgetcsv($csvFile)) !== FALSE){

					$data = array(
						'region'        => null,
						'username'        => $line[0],
						'password'        => sha1($line[1] . self::__SALT),
						'name_extension'  => $line[2],
						'firstname'       => $line[3],
						'middlename_initial' => $line[4],
						'lastname'        => $line[5],
						'suffix'          => $line[6],
						'department_id'   => $line[7],
						'position_id'     => $line[8],
						'email'           => null,
						'signature'       => null,
						'status'          => 1,
						'login_status'    => 0
					);

				   $results = $this->user_model->importusers( $data );
				   if ($results) {
						   $import_msg = 'true';
				   }else{
						   $import_msg = 'false';
				   }
				}
				
				//close opened csv file
				fclose($csvFile);

			}else{
				$import_msg = 'invalid';
			}
		}

}
}
