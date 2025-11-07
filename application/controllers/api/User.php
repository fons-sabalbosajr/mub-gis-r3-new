<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header("Access-Control-Allow-Origin: *");

require './application/libraries/REST_Controller.php';
use Restserver\Libraries\REST_Controller;

class User extends Rest_Controller {
	
	const __SALT = 'npM579vQ';

	public function index_get() {
		$data = array(
				'status' => 'error',
				'description' => 'request not available'
			);

		$this->response($data);
	}

	public function login_post() {
		$data = array(
			'username'	=> $this->post('username'),
			'password'	=> sha1($this->post('password') . self::__SALT)
		);
		
		$result = $this->user_model->login($data);
		$result_array = (array)$result[0];
		// if($result[0]->department_name == "EMED-HAZ-AWECMES") { // nature of business assignment
		// 	$result_array['assigned_nature_business'] = $this->establishment_model->get_user_nb($result[0]->user_id);
		// } else { // area assignment
		// 	$result_array['assigned_area'] = $this->establishment_model->get_user_area($result[0]->user_id);
		// }
		//echo $result;
		if(!$result) {
			$result = 0;
		}
		$this->response($result_array);
	}

	
}
