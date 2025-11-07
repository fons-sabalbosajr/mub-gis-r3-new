<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Signin extends CI_Controller {

	public function __construct() {

		parent::__construct();
		$this->load->model('Expiredpermits_model');

	}

	public function index() {

		$usr = $this->input->post('username');

		$pwd = $this->input->post('password');

		$this->__user->signin($usr, $pwd);

		$page = $this->__user->is_authenticated();

		if (!$page) {

		    $msg = 'Invalid Login, Please try again!';
		    $this->session->set_flashdata('invalid_msg', $msg);

			redirect('secure/login','refresh');
		}else{
			$model = new Expiredpermits_model;
			$result = $model->countAllExpired();
			$this->session->set_userdata('notifCount', $result[0]->total);
			redirect('/');
		}

	}

}

