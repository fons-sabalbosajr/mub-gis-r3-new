<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header("Access-Control-Allow-Origin: *");

require './application/libraries/REST_Controller.php';
use Restserver\Libraries\REST_Controller;

class Main extends Rest_Controller {

	public function index_get() {
		$data = array(
				'status' => 'error',
				'description' => 'request not available'
			);

		$this->response($data);
	}

    public function test_get() {
        echo "test";
    }

	public function list_post() {

		$courier_id = $this->post('courier_id');
		$datefrom = $this->input->post('datefrom');
		$dateto = $this->input->post('dateto');
		$status = $this->input->post('status');
		$purpose_id = $this->input->post('purpose_id');
		$category_id = $this->input->post('category_id');
		if($category_id == null) {
			$category_id = 1;
		}

		$getAPIRecipientsLists = $this->recipients_model->getAPIRecipientsListsCount($courier_id, $datefrom, $dateto, $status, $purpose_id, $category_id);//count
		// echo $getAPIRecipientsLists;
		// exit();
		
		$limit_deploy = $this->recipients_model->countAllReleasedDeployByCourierId($courier_id, $datefrom, $dateto);//count

		//set pagination	
        $page = ( $this->post('page') )? $this->post('page') : 1;
        $per_page = ( $this->post('per_page') )? $this->post('per_page') : 10;
        $config = array(
            'base_url'            => 'javascript:;',
            'total_rows'          => $getAPIRecipientsLists[0]->count,
            'per_page'            => $per_page,
            'next_link'           => 'Next',
            'prev_link'           => 'Previous',
            'uri_segment'         => 4,
            'use_page_numbers'    => TRUE,
            'num_links'           => 1
        );

        $start = ($page - 1) * $per_page;
        $this->pagination->initialize($config);
		//end set pagination

		$result = array(
			'page' => $page,
			'per_page' => $per_page,
			'total' => $getAPIRecipientsLists[0]->count,
			'limit_deploy' => $limit_deploy[0]->sc_count,
			'lists' => $this->recipients_model->getAPIRecipientsLists($courier_id, $datefrom, $dateto, $status, $per_page, $start, $purpose_id, $category_id)
		);

		$this->response($result);
	}

}
