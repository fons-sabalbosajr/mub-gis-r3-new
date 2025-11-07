<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header("Access-Control-Allow-Origin: *");

require './application/libraries/REST_Controller.php';
use Restserver\Libraries\REST_Controller;

class Cirhwm extends Rest_Controller {

	public function index_get() {
		$data = array(
				'status' => 'error',
				'description' => 'request not available'
			);

		$this->response($data);
	}

	public function getcirhwm_post() {
		$data = array(
			'establishment_id' => $this->post('establishment_id'),
		);
		$cirhqm = $this->cirhqm_model->getcirhqm($data);
		$result = array();
		if($cirhqm) {
			$permit_summary = $this->cirhqm_model->getpermitsummary($cirhqm[0]->cir_id);
			$types = $this->cirhqm_model->gettypes($cirhqm[0]->cir_id);
			$compliance = $this->cirhqm_model->getcompliance($cirhqm[0]->cir_id);
			$compliance_result = [];
			if($compliance) {
				$compliance_table = json_decode($compliance[0]->table_content);
				foreach ($compliance_table as $item) {
					$requirement = $this->cirhqm_model->getrequirement(array($item->requirements_id));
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
				$compliance_denr_id_no = $compliance[0]->denr_id_no;
				$category = $compliance[0]->category;
				$compliance_category_remarks = $compliance[0]->category_remarks;
				$compliance_pco_name = $compliance[0]->pco_name;
				$compliance_pco_accreditation_no = $compliance[0]->pco_accreditation_no;
			} else {
				$compliance_id = null;
				$compliance_denr_id_no = null;
				$category = null;
				$compliance_category_remarks = null;
				$compliance_pco_name = null;
				$compliance_pco_accreditation_no = null;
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
			
			$result = (array) $cirhqm[0];
			$result['permit_summary'] = $permit_summary_arr;
			$result['types'] = $types;
			$result['compliance_id'] = $compliance_id;
			$result['compliance'] = $compliance_result;
			$result['compliance_denr_id_no'] = $compliance_denr_id_no;
			$result['compliance_category'] = $category;
			$result['compliance_category_remarks'] = $compliance_category_remarks;
			$result['compliance_pco_name'] = $compliance_pco_name;
			$result['compliance_pco_accreditation_no'] = $compliance_pco_accreditation_no;
		}

		$this->response($result);
	}

	public function getcirhwmrequiments_get() {
		$result = $this->cirhqm_model->getrequirementall();
		$this->response($result);
	}

	public function addcirhwm_post() {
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
			'hazwaste_gen_id' => $this->post('hazwaste_gen_id'),
			'hazwaste_gen_date_issue' => $this->post('hazwaste_gen_date_issue'),
			'other_observations' => $this->post('other_observations'),
			'attachements' => $this->post('attachements'),
			'remarks' => $this->post('remarks'),
			'documents_reviewed' => $this->post('documents_reviewed'),
			'status' => 'saved',
			'history_logs' =>  json_encode($history_log)
		);
		$cir_id = $this->cirhqm_model->addcirhqm($data);
		$return = array(
			"cir_id" => $cir_id,
		);
		$this->response($return);
	}

    public function addpermits_post() {
		$data = array(
			'cir_hqm_id' => $this->post('cir_hqm_id'),
			'permit_id' => $this->post('permit_id'),
			'permit_name' => $this->post('permit_name'),
			'date_issue' => $this->post('date_issue'),
			'expiry_date' => $this->post('expiry_date')
		);
		$permit_summary_id = $this->cirhqm_model->addpermitsummary($data);
		$this->response($permit_summary_id);
	}

    public function addtypes_post() {
		$data = array(
			'cir_hqm_id' => $this->post('cir_hqm_id'),
			'waste_generating' => $this->post('waste_generating'),
			'type_hazwaste' => $this->post('type_hazwaste'),
			'quantity' => $this->post('quantity'),
			'unit' => $this->post('unit')
		);
		$permit_summary_id = $this->cirhqm_model->addtypes($data);
		$this->response($permit_summary_id);
	}

    public function addcompliance_post() {
		$data = array(
			'cir_hwm_id' => $this->post('cir_hwm_id'),
			'table_content' => $this->post('table_content'),
			'denr_id_no' => $this->post('denr_id_no'),
			'category' => $this->post('category'),
			'category_remarks' => $this->post('category_remarks'),
			'pco_name' => $this->post('pco_name'),
			'pco_accreditation_no' => $this->post('pco_accreditation_no')
		);
		$compliance_id = $this->cirhqm_model->addsummarycompliance($data);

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

	public function updatecirhwm_post() {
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
			'hazwaste_gen_id' => $this->post('hazwaste_gen_id'),
			'hazwaste_gen_date_issue' => $this->post('hazwaste_gen_date_issue'),
			'other_observations' => $this->post('other_observations'),
			'attachements' => $this->post('attachements'),
			'remarks' => $this->post('remarks'),
			'documents_reviewed' => $this->post('documents_reviewed'),
			'cir_id' => $cir_id
		);
		$result = $this->cirhqm_model->updatecirhqm($data);
		$this->response($result);
	}

    public function updatepermits_post() {
		$data = array(
			'cir_hqm_id' => $this->post('cir_hqm_id'),
			'permit_id' => $this->post('permit_id'),
			'permit_name' => $this->post('permit_name'),
			'date_issue' => $this->post('date_issue'),
			'expiry_date' => $this->post('expiry_date'),
			'id' =>  $this->post('id')
		);
		$permit_summary_id = $this->cirhqm_model->updatepermitsummary($data);
		$this->response($permit_summary_id);
	}

    public function updatetypes_post() {
		$data = array(
			'cir_hqm_id' => $this->post('cir_hqm_id'),
			'waste_generating' => $this->post('waste_generating'),
			'type_hazwaste' => $this->post('type_hazwaste'),
			'quantity' => $this->post('quantity'),
			'unit' => $this->post('unit'),
			'id' =>  $this->post('id')
		);
		$permit_summary_id = $this->cirhqm_model->updatetypes($data);
		$this->response($permit_summary_id);
	}
    
    public function updatecompliance_post() {
		$data = array(
			'cir_hwm_id' => $this->post('cir_hwm_id'),
			'table_content' =>  $this->post('table_content'),
			'denr_id_no' => $this->post('denr_id_no'),
			'category' => $this->post('category'),
			'category_remarks' => $this->post('category_remarks'),
			'pco_name' => $this->post('pco_name'),
			'pco_accreditation_no' => $this->post('pco_accreditation_no'),
            'id' => $this->post('compliance_id'),
		);
		$permit_summary_id = $this->cirhqm_model->updatesummarycompliance($data);
		$this->response($permit_summary_id);
	}

	public function deletepermit_post() {
		$data = array(
			'id'				=> $this->post('permit_id'),
		);
		$result = $this->cirhqm_model->delete_permit($data);
		$this->response($result);
	}

	public function deletetypes_post() {
		$data = array(
			'id'				=> $this->post('types_id'),
		);
		$result = $this->cirhqm_model->delete_types($data);
		$this->response($result);
	}
}
