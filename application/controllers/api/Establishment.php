<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header("Access-Control-Allow-Origin: *");

require './application/libraries/REST_Controller.php';
use Restserver\Libraries\REST_Controller;

class Establishment extends Rest_Controller {

	public function index_get() {
		$data = array(
				'status' => 'error',
				'description' => 'request not available'
			);

		$this->response($data);
	}

	public function lists_post() {
		//set pagination
		$user_id = $this->post('user_id');
		$user_department = $this->post('department_name');
		$province_id = $this->post('province_id');
		$municipality_id = $this->post('municipality_id');
		$month_id = $this->post('month_id');
		$status = $this->post('status');

        $page = ( $this->post('page') )? $this->post('page') : 1;
        $per_page = ( $this->post('per_page') )? $this->post('per_page') : 10;
        $start = ($page - 1) * $per_page;
		$department = $this->establishment_model->get_department_id($user_department)[0]->department_id;

		// if($department == 2) { // nature of business assignment
		// 	$lists = $this->establishment_model->getlists_nb($department,$province_id, $municipality_id, $month_id, $status, $user_id, $per_page, $start);
		// 	$getlistcount = $this->establishment_model->getlistscount_nb($department,$province_id, $municipality_id, $month_id, $status, $user_id);//count
		// } else { // area assignment
		// 	$department = $this->establishment_model->get_department_id($user_department)[0]->department_id;
		// 	$lists = $this->establishment_model->getlists_area($department,$province_id, $municipality_id, $month_id, $status, $user_id, $per_page, $start);
		// 	$getlistcount = $this->establishment_model->getlistscount_area($department,$province_id, $municipality_id, $month_id, $status, $user_id);//count
		// }

		// assigned inspector
		$lists = $this->establishment_model->getlists($department, $province_id, $municipality_id, $month_id, $status, $user_id, $per_page, $start);
		$getlistcount = $this->establishment_model->getlistscount($department, $province_id, $municipality_id, $month_id, $status, $user_id);//count

        $config = array(
            'base_url'            => 'javascript:;',
            'total_rows'          => ($getlistcount) ? $getlistcount[0]->count : 0,
            'per_page'            => $per_page,
            'next_link'           => 'Next',
            'prev_link'           => 'Previous',
            'uri_segment'         => 4,
            'use_page_numbers'    => TRUE,
            'num_links'           => 1
        );
        $this->pagination->initialize($config);
		//end set pagination
		$result = array(
			'page' => (int)$page,
			'per_page' => (int)$per_page,
			'total' => (int)($getlistcount) ? $getlistcount[0]->count : 0,
			'lists' => $lists
		);

		if(!$result) {
			$result = 0;
		}
		$this->response($result);
	}

	public function province_get() {
		$result = $this->establishment_model->getprovinces();

		if(!$result) {
			$result = 0;
		}
		$this->response($result);
	}

	public function municipality_post() {
		$province_id = $this->post('province_id');
		$result = $this->establishment_model->getmunicipality($province_id);

		if(!$result) {
			$result = 0;
		}
		$this->response($result);
	}
	public function add_post() {
		$data = array(
			'name'						=> $this->post('name'),
			'province'					=> $this->post('province'),
			'municipality'				=> $this->post('municipality'),
			'barangay'					=> $this->post('barangay'),
			'psic_code'					=> $this->post('psic_code'),
			'longitude'					=> $this->post('longitude'),
			'latitude'					=> $this->post('latitude'),
			'nature_business'			=> $this->post('nature_business'),
			'year_stablished'			=> $this->post('year_stablished'),
			'operating_hours_hour'		=> $this->post('operating_hours_hour'),
			'operating_days_week'		=> $this->post('operating_days_week'),
			'operating_days_year'		=> $this->post('operating_days_year'),
			'name_contact_person'		=> $this->post('name_contact_person'),
			'position_contact_person'	=> $this->post('position_contact_person'),
			'name_managing_head'		=> $this->post('name_managing_head'),
			'name_pco'					=> $this->post('name_pco'),
			'pco_accreditation_no'		=> $this->post('pco_accreditation_no'),
			'no_personnel'				=> $this->post('no_personnel'),
			'pco_effectivity_date'		=> $this->post('pco_effectivity_date'),
			'phone_no'					=> $this->post('phone_no'),
			'email_address'				=> $this->post('email_address')
		);
		$result = $this->establishment_model->add_establishment($data);
		$this->response($result);
	}

	public function update_post() {
		$establishment_id = $this->post('establishment_id');
		$data = array(
			'name'						=> $this->post('name'),
			'province'					=> $this->post('province'),
			'municipality'				=> $this->post('municipality'),
			'barangay'					=> $this->post('barangay'),
			'psic_code'					=> $this->post('psic_code'),
			'product_name'				=> $this->post('product_name'),
			'longitude'					=> $this->post('longitude'),
			'latitude'					=> $this->post('latitude'),
			'nature_business'			=> $this->post('nature_business'),
			'year_stablished'			=> $this->post('year_stablished'),
			'operating_hours_hour'		=> $this->post('operating_hours_hour'),
			'operating_days_week'		=> $this->post('operating_days_week'),
			'operating_days_year'		=> $this->post('operating_days_year'),
			'name_contact_person'		=> $this->post('name_contact_person'),
			'position_contact_person'	=> $this->post('position_contact_person'),
			'name_managing_head'		=> $this->post('name_managing_head'),
			'name_pco'					=> $this->post('name_pco'),
			'pco_accreditation_no'		=> $this->post('pco_accreditation_no'),
			'no_personnel'				=> $this->post('no_personnel'),
			'pco_effectivity_date'		=> $this->post('pco_effectivity_date'),
			'phone_no'					=> $this->post('phone_no'),
			'email_address'				=> $this->post('email_address')
		);
		$result = $this->establishment_model->update_establishment($establishment_id, $data);
		$this->response($result);
	}

	public function addproducts_post() {
		$data = array(
			'establishment_id'			=> $this->post('establishment_id'),
			'fom_type'					=> $this->post('fom_type_id'),
			'product_lines'				=> $this->post('product_lines'),
			'production_rate'			=> $this->post('production_rate'),
			'actual_production_rate'	=> $this->post('actual_production_rate')
		);
		$result = $this->establishment_model->add_establishment_products($data);
		$this->response($result);
	}

	public function updateproducts_post() {
		$data = array(
			'establishment_id'			=> $this->post('establishment_id'),
			'fom_type'					=> $this->post('fom_type_id'),
			'product_lines'				=> $this->post('product_lines'),
			'production_rate'			=> $this->post('production_rate'),
			'actual_production_rate'	=> $this->post('actual_production_rate'),
			'product_id'				=> $this->post('product_id'),
		);
		$result = $this->establishment_model->update_establishment_products($data);
		$this->response($result);
	}

	public function deleteproducts_post() {
		$data = array(
			'product_id'				=> $this->post('product_id'),
		);
		$result = $this->establishment_model->delete_establishment_products($data);
		$this->response($result);
	}

	public function general_post() {
		$data = array(
			'establishment_id'			=> $this->post('establishment_id'),
		);
		$establishment = $this->establishment_model->get_establishment($data);
		$result = (array) $establishment[0];
		$result['products'] = $this->establishment_model->get_establishment_products($data);
		$this->response($result);
	}

	public function getnbtype_get() {
		$result = $this->establishment_model->getnbtype();
		$this->response($result);
	}

	public function getnbsubtype_post() {
		$data = array(
			'type_id'			=> $this->post('type_id'),
		);
		$result = $this->establishment_model->getnbsubtype_new($data);
		$this->response($result);
	}

	public function getnbspecsubtype_post() {
		$data = array(
			'subtype_id'			=> $this->post('subtype_id'),
		);
		$result = $this->establishment_model->getnbspecsubtype_new($data);
		$this->response($result);
	}

	public function jsonadd_post() {
		$data = array(
			'name'						=> $this->post('name'),
			'province'					=> $this->post('province'),
			'municipality'				=> $this->post('municipality'),
			'barangay'					=> $this->post('barangay'),
			'psic_code'					=> $this->post('psic_code'),
			'longitude'					=> $this->post('longitude'),
			'latitude'					=> $this->post('latitude'),
			'nature_business'			=> $this->post('nature_business'),
			'year_stablished'			=> $this->post('year_stablished'),
			'operating_hours_hour'		=> $this->post('operating_hours_hour'),
			'operating_days_week'		=> $this->post('operating_days_week'),
			'operating_days_year'		=> $this->post('operating_days_year'),
			'name_contact_person'		=> $this->post('name_contact_person'),
			'position_contact_person'	=> $this->post('position_contact_person'),
			'name_managing_head'		=> $this->post('name_managing_head'),
			'name_pco'					=> $this->post('name_pco'),
			'pco_accreditation_no'		=> $this->post('pco_accreditation_no'),
			'pco_effectivity_date'		=> $this->post('pco_effectivity_date'),
			'phone_no'					=> $this->post('phone_no'),
			'email_address'				=> $this->post('email_address')
		);
		echo json_encode($data);
	}

	// Report
	public function getestablishment_post() {
        $date_from = $this->input->post('date_from');
        $date_to = $this->input->post('date_to');
        $province = $this->input->post('province');
        $municipality = $this->input->post('municipality');
        $status = $this->input->post('status');
				$inspector = $this->input->post('inspector');

        $result = $this->establishment_model->getestablishment_report($province, $municipality, $status, $inspector, $date_from, $date_to);
		//print_r($result);
        echo json_encode($result);
    }

	public function getpermits_get() {
		$result = $this->icir_model->getpermits();
		$this->response($result);
	}

	public function getformtype_get() {
		$result = $this->establishment_model->getformtype();
		$this->response($result);
	}

	public function getpsic_get() {
		$result = $this->establishment_model->getpsic();
		$this->response($result);
	}

}
