<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Global_data {

	private $CI;

	public function __construct() {
		$this->CI =& get_instance();
        $this->action_level = $this->CI->session->userdata('user_action_level');
	}

	public function globalData($data = array()) {

		$global_data = array(
						'base_url' =>  base_url(),
						'app_name' => $this->CI->config->item('app_name'),
						'app_name_sub' => $this->CI->config->item('app_name_sub'),
						'app_version' => $this->CI->config->item('app_version')
					);
		$merged_data = array_merge($global_data, $data);
		return (array) $merged_data;
	}


	public function templater($view, $data = array()){

		$globalData = $this->globalData();
		$merged_data = array_merge($globalData, $data);		
	
		$this->CI->parser->parse('inc/header', $merged_data);
		$this->CI->parser->parse($view, $merged_data);
		$this->CI->parser->parse('inc/footer', $merged_data);
	}

	public function templater_lou($view, $data = array()){

		$globalData = $this->globalData();
		$merged_data = array_merge($globalData, $data);		
	
		$this->CI->parser->parse('inc/header', $merged_data);
		$this->CI->parser->parse($view, $merged_data);
		$this->CI->parser->parse('inc/footer_lou', $merged_data);
	}

	public function curlPostGetter($url= null, $id =null){

	    $param = "id=".$id."";
	    $ch = curl_init();
	    curl_setopt($ch, CURLOPT_URL,"$url");
	    curl_setopt($ch, CURLOPT_POST, 1);
	    curl_setopt($ch, CURLOPT_POSTFIELDS, $param );
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	    $result_json = curl_exec($ch);
	    curl_close ($ch);  

	    return json_decode($result_json);

	}

	public function curlPostUpdater($url= null,$params= null){

	    $param = $params;
	    $ch = curl_init();
	    curl_setopt($ch, CURLOPT_URL,"$url");
	    curl_setopt($ch, CURLOPT_POST, 1);
	    curl_setopt($ch, CURLOPT_POSTFIELDS, $param );
	    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	    $result = curl_exec($ch);
	    curl_close ($ch);  

	    return $result;

	}
}