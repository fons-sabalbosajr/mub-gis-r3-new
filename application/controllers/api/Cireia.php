<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header("Access-Control-Allow-Origin: *");

require './application/libraries/REST_Controller.php';
use Restserver\Libraries\REST_Controller;

class Cireia extends Rest_Controller {

	public function index_get() {
		$data = array(
				'status' => 'error',
				'description' => 'request not available'
			);

		$this->response($data);
	}

	// public function testcireia_post(){
	// 	$data = array(
	// 		'establishment_id' => $this->post('establishment_id'),
	// 	);
	// 	$cireia = $this->cireia_model->getcireia($data);
	// 	$compliance_ecc = $this->cireia_model->getcomplianceecc($cireia[0]->cir_id);
	// 	if($compliance_ecc) {
	// 		$compliance_ecc_id = $compliance_ecc[0]->id;
	// 		$compliance_ecc = $compliance_ecc[0]->table_content;
	// 	} else {
	// 		$compliance_ecc_id = null;
	// 		$compliance_ecc = [];
	// 	}
	// 	$this->response($compliance_ecc_id);
	// }

	public function getcireia_post() {
		$data = array(
			'establishment_id' => $this->post('establishment_id'),
		);
		$cireia = $this->cireia_model->getcireia($data);
		$result = array();
		if($cireia) {
			$permit_summary = $this->cireia_model->getpermitsummary($cireia[0]->cir_id);
			$compliance_ecc = $this->cireia_model->getcomplianceecc($cireia[0]->cir_id);
			if($compliance_ecc) {
				$compliance_ecc_id = $compliance_ecc[0]->id;
				$compliance_ecc = $compliance_ecc[0]->table_content;
			} else {
				$compliance_ecc_id = null;
				$compliance_ecc = [];
			}
			$compliance = $this->cireia_model->getcompliance($cireia[0]->cir_id);
			if($compliance) {
				$compliance_table = json_decode($compliance[0]->table_content);
				foreach ($compliance_table as $item) {
					$requirement = $this->cireia_model->getrequirement(array($item->requirements_id));
					$compliance_result[] = array(
						'law' => $requirement[0]->law,
						'section' => $requirement[0]->section,
						'requirements' => $requirement[0]->requirements,
						'compliant' => $item->compliant,
						'remarks' => $item->remarks,
						'requirements_id' => $item->requirements_id,
					);
				}
				$compliance_id = $compliance[0]->id;
			} else {
				$compliance_id = null;
				$compliance_result = [];
			}


			$permit_summary_arr = [];
			foreach ($permit_summary as $item) {
				$isexpired = 0;
				if($item->expiry_date <= date("Y-m-d")) {
					$isexpired = 1;
				}
				if($item->expiry_date == null) {
					$isexpired = null;
				}
				$permit_summary_arr[] = array(
					'id' => $item->id,
					'law' => $item->law,
					'permits' => $item->permits,
					'permit_name' => $item->permit_name,
					'date_issue' => $item->date_issue,
					'expiry_date' => $item->expiry_date,
					'isexpired' => $isexpired
				);
			}

			$result = (array) $cireia[0];
			$result['permit_summary'] = $permit_summary_arr;
			$result['compliance'] = $compliance_result;
			$result['compliance_id'] = $compliance_id;
			$result['compliance_ecc_id'] = $compliance_ecc_id;
			$result['compliance_ecc'] = $compliance_ecc;
		
		}
		$this->response($result);
	}

	public function addcireia_post() {
		$history_log = array(
			'status' => 'pending',
			'user'	=> $this->post('user_id'),
			'comment' => 'Submitted',
			'date'	=> date("Y-m-d H:i:s")
		);
		$data = array(
			'establishment_id' => $this->post('establishment_id'),
			'date_inspection' => $this->post('date_inspection'),
			'poi_verify_accuracy' => $this->post('poi_verify_accuracy'),
			'poi_verify_pmpin_app' => $this->post('poi_verify_pmpin_app'),
			'poi_verify_pmpin_app_status' => $this->post('poi_verify_pmpin_app_status'),
			'poi_verify_waste_id_reg' => $this->post('poi_verify_waste_id_reg'),
			'poi_verify_waste_id_reg_status' => $this->post('poi_verify_waste_id_reg_status'),
			'poi_verify_waste_transport_reg' => $this->post('poi_verify_waste_transport_reg'),
			'poi_verify_waste_transport_reg_status' => $this->post('poi_verify_waste_transport_reg_status'),
			'poi_verify_operate' => $this->post('poi_verify_operate'),
			'poi_verify_operate_status' => $this->post('poi_verify_operate_status'),
			'poi_verify_waste_tsd_reg' => $this->post('poi_verify_waste_tsd_reg'),
			'poi_verify_waste_tsd_reg_status' => $this->post('poi_verify_waste_tsd_reg_status'),
			'poi_verify_dis_permit' => $this->post('poi_verify_dis_permit'),
			'poi_verify_dis_permit_status' => $this->post('poi_verify_dis_permit_status'),
			'poi_verify_others' => $this->post('poi_verify_others'),
			'poi_verify_others_name' => $this->post('poi_verify_others_name'),
			'poi_verify_others_status' => $this->post('poi_verify_others_status'),
			'poi_determine_comp_stat' => $this->post('poi_determine_comp_stat'),
			'poi_investigate_comm_comp' => $this->post('poi_investigate_comm_comp'),
			'poi_status_vol_commt' => $this->post('poi_status_vol_commt'),
			'poi_status_industrial_ecowatch' => $this->post('poi_status_industrial_ecowatch'),
			'poi_status_pepp' => $this->post('poi_status_pepp'),
			'poi_status_pab' => $this->post('poi_status_pab'),
			'poi_status_others' => $this->post('poi_status_others'),
			'poi_status_others_name' => $this->post('poi_status_others_name'),
			'poi_others' => $this->post('poi_others'),
			'poi_others_name' => $this->post('poi_others_name'),
			'poi_ncp' => $this->post('poi_ncp'),
			'poi_position' => $this->post('poi_position'),
			'other_observations' => $this->post('other_observations'),
			'attachements' => $this->post('attachements'),
			'remarks' => $this->post('remarks'),
			'documents_reviewed' => $this->post('documents_reviewed'),
			'status' => 'saved',
			'history_logs' =>  json_encode($history_log)
		);
		$cir_id = $this->cireia_model->addcireia($data);
		$this->response($cir_id);
	}

    public function addpermits_post() {
		$data = array(
			'cir_eia_id' => $this->post('cir_eia_id'),
			'permit_id' => $this->post('permit_id'),
			'permit_name' => $this->post('permit_name'),
			'date_issue' => $this->post('date_issue'),
			'expiry_date' => $this->post('expiry_date')
		);
		$permit_summary_id = $this->cireia_model->addpermitsummary($data);
		$this->response($permit_summary_id);
	}

    public function addcompliance_post() {
		$data = array(
			'cir_eia_id' => $this->post('cir_eia_id'),
			'table_content' => $this->post('table_content')
		);
		$compliance_id = $this->cireia_model->addsummarycompliance($data);

        /*
        * Notice of Violation
        */
		// if($complaint = 1) { // NO = not compliant
		// 	$establishment_id = $this->post('establishment_id');
		// 	$check_exist_nov = $this->establishment_model->check_exist_nov(array($establishment_id));
		// 	if($check_exist_nov) {
		// 		$data_nov = array(
		// 			'establishment_id' => $this->post('establishment_id'),
		// 			'status' => 'pending'
		// 		);
		// 		$nov_id = $this->icir_model->addnov($data_nov);
		// 	}
			
		// }

		$this->response($compliance_id);
	}

    public function addcomplianceecc_post() {
		$data = array(
			'cir_eia_id' => $this->post('cir_eia_id'),
			'table_content' => $this->post('table_content')
		);
		$permit_summary_id = $this->cireia_model->addcomplianceecc($data);
		$this->response($permit_summary_id);
	}

	public function updatecireia_post() {
		$cir_id = $this->post('cir_id');
		$data = array(
			'establishment_id' => $this->post('establishment_id'),
			'date_inspection' => $this->post('date_inspection'),
			'poi_verify_accuracy' => $this->post('poi_verify_accuracy'),
			'poi_verify_pmpin_app' => $this->post('poi_verify_pmpin_app'),
			'poi_verify_pmpin_app_status' => $this->post('poi_verify_pmpin_app_status'),
			'poi_verify_waste_id_reg' => $this->post('poi_verify_waste_id_reg'),
			'poi_verify_waste_id_reg_status' => $this->post('poi_verify_waste_id_reg_status'),
			'poi_verify_waste_transport_reg' => $this->post('poi_verify_waste_transport_reg'),
			'poi_verify_waste_transport_reg_status' => $this->post('poi_verify_waste_transport_reg_status'),
			'poi_verify_operate' => $this->post('poi_verify_operate'),
			'poi_verify_operate_status' => $this->post('poi_verify_operate_status'),
			'poi_verify_waste_tsd_reg' => $this->post('poi_verify_waste_tsd_reg'),
			'poi_verify_waste_tsd_reg_status' => $this->post('poi_verify_waste_tsd_reg_status'),
			'poi_verify_dis_permit' => $this->post('poi_verify_dis_permit'),
			'poi_verify_dis_permit_status' => $this->post('poi_verify_dis_permit_status'),
			'poi_verify_others' => $this->post('poi_verify_others'),
			'poi_verify_others_name' => $this->post('poi_verify_others_name'),
			'poi_verify_others_status' => $this->post('poi_verify_others_status'),
			'poi_determine_comp_stat' => $this->post('poi_determine_comp_stat'),
			'poi_investigate_comm_comp' => $this->post('poi_investigate_comm_comp'),
			'poi_status_vol_commt' => $this->post('poi_status_vol_commt'),
			'poi_status_industrial_ecowatch' => $this->post('poi_status_industrial_ecowatch'),
			'poi_status_pepp' => $this->post('poi_status_pepp'),
			'poi_status_pab' => $this->post('poi_status_pab'),
			'poi_status_others' => $this->post('poi_status_others'),
			'poi_status_others_name' => $this->post('poi_status_others_name'),
			'poi_others' => $this->post('poi_others'),
			'poi_others_name' => $this->post('poi_others_name'),
			'poi_ncp' => $this->post('poi_ncp'),
			'poi_position' => $this->post('poi_position'),
			'other_observations' => $this->post('other_observations'),
			'attachements' => $this->post('attachements'),
			'remarks' => $this->post('remarks'),
			'documents_reviewed' => $this->post('documents_reviewed'),
			'cir_id' => $cir_id
		);
		$result = $this->cireia_model->updatecireia($data);
		$this->response($result);
	}

    public function updatepermits_post() {
		$data = array(
			'cir_eia_id' => $this->post('cir_eia_id'),
			'permit_id' => $this->post('permit_id'),
			'permit_name' => $this->post('permit_name'),
			'date_issue' => $this->post('date_issue'),
			'expiry_date' => $this->post('expiry_date'),
			'id' =>  $this->post('id')
		);
		$permit_summary_id = $this->cireia_model->updatepermitsummary($data);
		$this->response($permit_summary_id);
	}
    
    public function updatecompliance_post() {
		$data = array(
			'cir_eia_id' => $this->post('cir_eia_id'),
			'table_content' =>  $this->post('table_content'),
            'id' => $this->post('compliance_id'),
		);
		$permit_summary_id = $this->cireia_model->updatesummarycompliance($data);
		$this->response($permit_summary_id);
	}

    public function updatecomplianceecc_post() {
		$data = array(
			'cir_eia_id' => $this->post('cir_eia_id'),
			'table_content' => $this->post('table_content'),
            'id' =>  $this->post('compliance_id')
		);
		$permit_summary_id = $this->cireia_model->updatecomplianceecc($data);
		$this->response($permit_summary_id);
	}

	public function deletepermit_post() {
		$data = array(
			'id'				=> $this->post('permit_id'),
		);
		$result = $this->cireia_model->delete_permit($data);
		$this->response($result);
	}
}
