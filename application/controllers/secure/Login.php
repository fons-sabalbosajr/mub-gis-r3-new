<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->session->sess_destroy();
	}

	public function index() {
		$template = 'login/index';
		$data[] = '';
		$this->load->view('login/index');
	}

}

