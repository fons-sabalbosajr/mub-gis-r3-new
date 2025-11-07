<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header("Access-Control-Allow-Origin: *");

require './application/libraries/REST_Controller.php';
use Restserver\Libraries\REST_Controller;

class Icir extends Rest_Controller {

	public function index_get() {
		$data = array(
				'status' => 'error',
				'description' => 'request not available'
			);

		$this->response($data);
	}

	public function geticir_post() {
		$data = array(
			'establishment_id' => $this->post('establishment_id'),
		);
		$icir = $this->icir_model->geticir($data);
		// echo "<pre>";
		// print_r($icir);
		// exit();
		if($icir) {
			$permit_summary = $this->icir_model->getpermitsummary($icir[0]->icir_id);
			$summary_compliance_obj = $this->icir_model->getsummarycompliance($icir[0]->icir_id);
			if($summary_compliance_obj) {
				$summary_compliance_id = $summary_compliance_obj[0]->id;
				$summary_compliance = json_decode($summary_compliance_obj[0]->table_content);
				$remarks_quarter = $summary_compliance_obj[0]->remarks_quarter;
				$ra6969_registration = $summary_compliance_obj[0]->ra6969_registration;
				$ra6969_amount = $summary_compliance_obj[0]->ra6969_amount;
				$ra6969_permittransport_refno = $summary_compliance_obj[0]->ra6969_permittransport_refno;
				$ra6969_registrationtransport_name = $summary_compliance_obj[0]->ra6969_registrationtransport_name;
				$ra6969_registrationtransport_refno = $summary_compliance_obj[0]->ra6969_registrationtransport_refno;
				$ra6969_registrationtreaters_name = $summary_compliance_obj[0]->ra6969_registrationtreaters_name;
				$ra6969_registrationtreaters_refno = $summary_compliance_obj[0]->ra6969_registrationtreaters_refno;
				$ra6969_manifestsystem_refno = $summary_compliance_obj[0]->ra6969_manifestsystem_refno;
				$ra6969_certtreament_refno = $summary_compliance_obj[0]->ra6969_certtreament_refno;
				$ra8749_cga_conducted = $summary_compliance_obj[0]->ra8749_cga_conducted;
				$ra9275_dischargepermit_point = $summary_compliance_obj[0]->ra9275_dischargepermit_point;
				$ra9275_dischargepermit_volume = $summary_compliance_obj[0]->ra9275_dischargepermit_volume;
				$ra9275_dischargepermit_loading = $summary_compliance_obj[0]->ra9275_dischargepermit_loading;
				$ra9275_nodischargepermit = $summary_compliance_obj[0]->ra9275_nodischargepermit;
				$ra9275_septage_provider = $summary_compliance_obj[0]->ra9275_septage_provider;
				$ra9275_septage_order = $summary_compliance_obj[0]->ra9275_septage_order;
				$ra9275_septage_date = $summary_compliance_obj[0]->ra9275_septage_date;
				$ra9275_septage_volume = $summary_compliance_obj[0]->ra9275_septage_volume;
				$ra9275_watersupply_provided = $summary_compliance_obj[0]->ra9275_watersupply_provided;
				$ra9275_watersupply_provided_wd = $summary_compliance_obj[0]->ra9275_watersupply_provided_wd;
				$ra9275_watersupply_consumption = $summary_compliance_obj[0]->ra9275_watersupply_consumption;
				$ra9003_segregation_amount = $summary_compliance_obj[0]->ra9003_segregation_amount;
				$ra9003_segregation_collected = $summary_compliance_obj[0]->ra9003_segregation_collected;
				$ra9003_segregation_collected_contractor = $summary_compliance_obj[0]->ra9003_segregation_collected_contractor;
				$ra9003_segregation_collected_amount = $summary_compliance_obj[0]->ra9003_segregation_collected_amount;
				$ra9003_segregation_facility_amount = $summary_compliance_obj[0]->ra9003_segregation_facility_amount;
				$ra9003_disposal_amount = $summary_compliance_obj[0]->ra9003_disposal_amount;
				$smreport_quarter_lastsubmit = $summary_compliance_obj[0]->smreport_quarter_lastsubmit;
				$smreport_quarter_failedsubmit = $summary_compliance_obj[0]->smreport_quarter_failedsubmit;
				$smreport_submission_semiannual = $summary_compliance_obj[0]->smreport_submission_semiannual;

				if(!$summary_compliance) {
					$summary_compliance = array();
					$summary_compliance_result = [];
				}
				// echo "<pre>";
				// print_r($summary_compliance);
				// exit();
				foreach ($summary_compliance as $item) {
					if($item->requirements_id) {
						$requirement = $this->icir_model->getrequirement(array((int)$item->requirements_id));
						if($requirement) {
							$law = $requirement[0]->law;
							$citation = $requirement[0]->citation;
							$sc_requirements = $requirement[0]->requirements;
						} else {
							$citation = null;
							$sc_requirements = null;
							$law = null;
						}
					} else {
						$condition = $this->icir_model->getcondition(array($item->condition_id));
						$citation = ($condition) ? $condition[0]->condition_no : null;
						$sc_requirements = $item->requirements_name;
						$law = 'PD 1586';
					}
					
					// if($requirement) {
					// 	$citation = $requirement[0]->citation;
					// 	if($citation == null) {
					// 		$condition = $this->icir_model->getcondition(array($requirement[0]->condition_id));
					// 		$citation = ($condition) ? $condition[0]->condition_no : null;
					// 	}
					// 	$sc_requirements = $requirement[0]->requirements;
					// 	if($sc_requirements == null) {
					// 		$sc_requirements = $requirement[0]->requirements_name;
					// 	}
					// } else {
					// 	$citation = null;
					// 	$sc_requirements = null;
					// }
					$summary_compliance_result[] = array(
						'law' => $law,
						'citation' => $citation,
						'requirements' => $sc_requirements,
						'compliant' => $item->compliant,
						'remarks' => $item->remarks,
						'requirements_id' => $item->requirements_id,
					);
				}
			} else {
				$summary_compliance_id = null;
				$summary_compliance_result = [];
				$remarks_quarter = null;
				$ra6969_registration = null;
				$ra6969_amount = null;
				$ra6969_permittransport_refno = null;
				$ra6969_registrationtransport_name = null;
				$ra6969_registrationtransport_refno = null;
				$ra6969_registrationtreaters_name = null;
				$ra6969_registrationtreaters_refno = null;
				$ra6969_manifestsystem_refno = null;
				$ra6969_certtreament_refno = null;
				$ra8749_cga_conducted = null;
				$ra9275_dischargepermit_point = null;
				$ra9275_dischargepermit_volume = null;
				$ra9275_dischargepermit_loading = null;
				$ra9275_nodischargepermit = null;
				$ra9275_septage_provider = null;
				$ra9275_septage_order = null;
				$ra9275_septage_date = null;
				$ra9275_septage_volume = null;
				$ra9275_watersupply_provided = null;
				$ra9275_watersupply_provided_wd = null;
				$ra9275_watersupply_consumption = null;
				$ra9003_segregation_amount = null;
				$ra9003_segregation_collected = null;
				$ra9003_segregation_collected_contractor = null;
				$ra9003_segregation_collected_amount = null;
				$ra9003_segregation_facility_amount = null;
				$ra9003_disposal_amount = null;
				$smreport_quarter_lastsubmit = null;
				$smreport_quarter_failedsubmit = null;
				$smreport_submission_semiannual = null;
			}
			
			$permit_summary_arr = [];
			if($permit_summary) {
				foreach ($permit_summary as $item) {
					$isexpired = 0;
					if($item->expiry_date <= date("Y-m-d")) {
						$isexpired = 1;
					}
					if($item->expiry_date == null) {
						$isexpired = null;
					}
					$permit_summary_arr[] = array(
						'id' => $item->icir_permit_id,
						'law' => $item->law,
						'permits' => $item->permits,
						'permit_name' => $item->permit_name,
						'date_issue' => $item->date_issue,
						'expiry_date' => $item->expiry_date,
						'isexpired' => $isexpired
					);
				}
			}

			$result = (array) $icir[0];
			$result['permit_summary'] = $permit_summary_arr;
			$result['summary_compliance_id'] = $summary_compliance_id;
			$result['summary_compliance'] = $summary_compliance_result;
			$result['remarks_quarter'] = $remarks_quarter;
			$result['ra6969_registration'] = $ra6969_registration;
			$result['ra6969_amount'] = $ra6969_amount;
			$result['ra6969_permittransport_refno'] = $ra6969_permittransport_refno;
			$result['ra6969_registrationtransport_name'] = $ra6969_registrationtransport_name;
			$result['ra6969_registrationtransport_refno'] = $ra6969_registrationtransport_refno;
			$result['ra6969_registrationtreaters_name'] = $ra6969_registrationtreaters_name;
			$result['ra6969_registrationtreaters_refno'] = $ra6969_registrationtreaters_refno;
			$result['ra6969_manifestsystem_refno'] = $ra6969_manifestsystem_refno;
			$result['ra6969_certtreament_refno'] = $ra6969_certtreament_refno;
			$result['ra8749_cga_conducted'] = $ra8749_cga_conducted;
			$result['ra9275_dischargepermit_point'] = $ra9275_dischargepermit_point;
			$result['ra9275_dischargepermit_volume'] = $ra9275_dischargepermit_volume;
			$result['ra9275_dischargepermit_loading'] = $ra9275_dischargepermit_loading;
			$result['ra9275_nodischargepermit'] = $ra9275_nodischargepermit;
			$result['ra9275_septage_provider'] = $ra9275_septage_provider;
			$result['ra9275_septage_order'] = $ra9275_septage_order;
			$result['ra9275_septage_date'] = $ra9275_septage_date;
			$result['ra9275_septage_volume'] = $ra9275_septage_volume;
			$result['ra9275_watersupply_provided'] = $ra9275_watersupply_provided;
			$result['ra9275_watersupply_provided_wd'] = $ra9275_watersupply_provided_wd;
			$result['ra9275_watersupply_consumption'] = $ra9275_watersupply_consumption;
			$result['ra9003_segregation_amount'] = $ra9003_segregation_amount;
			$result['ra9003_segregation_collected'] = $ra9003_segregation_collected;
			$result['ra9003_segregation_collected_contractor'] = $ra9003_segregation_collected_contractor;
			$result['ra9003_segregation_collected_amount'] = $ra9003_segregation_collected_amount;
			$result['ra9003_segregation_facility_amount'] = $ra9003_segregation_facility_amount;
			$result['ra9003_disposal_amount'] = $ra9003_disposal_amount;
			$result['smreport_quarter_lastsubmit'] = $smreport_quarter_lastsubmit;
			$result['smreport_quarter_failedsubmit'] = $smreport_quarter_failedsubmit;
			$result['smreport_submission_semiannual'] = $smreport_submission_semiannual;

		} else {
			$result = [];
		}

		$this->response($result);
	}

	public function addicir_post() {
		$history_log = array(
			'status' => 'saved',
			'user'	=> $this->post('user_id'),
			'comment' => 'Submitted',
			'date'	=> date("Y-m-d H:i:s")
		);
		$data = array(
			'establishment_id' => $this->post('establishment_id'),
			'department' => $this->post('department'),
			'app_law_PD_1586' => $this->post('app_law_PD_1586'),
			'app_law_RA_6969' => $this->post('app_law_RA_6969'),
			'app_law_RA_8749' => $this->post('app_law_RA_8749'),
			'app_law_RA_9275' => $this->post('app_law_RA_9275'),
			'app_law_RA_9003' => $this->post('app_law_RA_9003'),
			'date_inspection' => $this->post('date_inspection'),
			'poi_verify_accuracy' => $this->post('poi_verify_accuracy'),
			'poi_verify_pmpin_app' => $this->post('poi_verify_pmpin_app'),
			'poi_verify_waste_id_reg' => $this->post('poi_verify_waste_id_reg'),
			'poi_verify_waste_transport_reg' => $this->post('poi_verify_waste_transport_reg'),
			'poi_verify_waste_tsd_reg' => $this->post('poi_verify_waste_tsd_reg'),
			'poi_verify_operate' => $this->post('poi_verify_operate'),
			'poi_verify_dis_permit' => $this->post('poi_verify_dis_permit'),
			'poi_verify_others' => $this->post('poi_verify_others'),
			'poi_verify_others_name' => $this->post('poi_verify_others_name'),
			'poi_determine_comp_stat' => $this->post('poi_determine_comp_stat'),
			'poi_investigate_comm_comp' => $this->post('poi_investigate_comm_comp'),
			'poi_status_vol_commt' => $this->post('poi_status_vol_commt'),
			'poi_status_industrial_ecowatch' => $this->post('poi_status_industrial_ecowatch'),
			'poi_status_pepp' => $this->post('poi_status_pepp'),
			'poi_status_pab' => $this->post('poi_status_pab'),
			'poi_status_others' => $this->post('poi_status_others'),
			'poi_status_others_name' => $this->post('poi_status_others_name'),
			'poi_ncp' => $this->post('poi_ncp'),
			'poi_position' => $this->post('poi_position'),
			'poi_others' => $this->post('poi_others'),
			'poi_others_name' => $this->post('poi_others_name'),
			'fo_impact' => $this->post('fo_impact'),
			'fo_impact_details' => $this->post('fo_impact_details'),
			'fo_chemicals' => $this->post('fo_chemicals'),
			'fo_chemicals_details' => $this->post('fo_chemicals_details'),
			'fo_hazardous_waste' => $this->post('fo_hazardous_waste'),
			'fo_hazardous_waste_details' => $this->post('fo_hazardous_waste_details'),
			'fo_air_quality' => $this->post('fo_air_quality'),
			'fo_air_quality_details' => $this->post('fo_air_quality_details'),
			'fo_water_quality' => $this->post('fo_water_quality'),
			'fo_water_quality_details' => $this->post('fo_water_quality_details'),
			'fo_solid_waste' => $this->post('fo_solid_waste'),
			'fo_solid_waste_details' => $this->post('fo_solid_waste_details'),
			'fo_commitment' => $this->post('fo_commitment'),
			'fo_commitment_details' => $this->post('fo_commitment_details'),
			'remarks' => $this->post('remarks'),
			'refusal_entry' => $this->post('refusal_entry'),
			'recommendations' => $this->post('recommendations'),
			'attachements' => $this->post('attachements'),
			'status' => 'saved',
			'user_id'	=> $this->post('user_id'),
			'history_logs' =>  json_encode($history_log)
		);
		$icir_id = $this->icir_model->addicir($data);
		$this->response($icir_id);
	}

	public function updateicir_post() {
		$icir_id = $this->post('icir_id');
		$data = array(
			'establishment_id' => $this->post('establishment_id'),
			'department' => $this->post('department'),
			'app_law_PD_1586' => $this->post('app_law_PD_1586'),
			'app_law_RA_6969' => $this->post('app_law_RA_6969'),
			'app_law_RA_8749' => $this->post('app_law_RA_8749'),
			'app_law_RA_9275' => $this->post('app_law_RA_9275'),
			'app_law_RA_9003' => $this->post('app_law_RA_9003'),
			'date_inspection' => $this->post('date_inspection'),
			'poi_verify_accuracy' => $this->post('poi_verify_accuracy'),
			'poi_verify_pmpin_app' => $this->post('poi_verify_pmpin_app'),
			'poi_verify_waste_id_reg' => $this->post('poi_verify_waste_id_reg'),
			'poi_verify_waste_transport_reg' => $this->post('poi_verify_waste_transport_reg'),
			'poi_verify_waste_tsd_reg' => $this->post('poi_verify_waste_tsd_reg'),
			'poi_verify_operate' => $this->post('poi_verify_operate'),
			'poi_verify_dis_permit' => $this->post('poi_verify_dis_permit'),
			'poi_verify_others' => $this->post('poi_verify_others'),
			'poi_verify_others_name' => $this->post('poi_verify_others_name'),
			'poi_determine_comp_stat' => $this->post('poi_determine_comp_stat'),
			'poi_investigate_comm_comp' => $this->post('poi_investigate_comm_comp'),
			'poi_status_vol_commt' => $this->post('poi_status_vol_commt'),
			'poi_status_industrial_ecowatch' => $this->post('poi_status_industrial_ecowatch'),
			'poi_status_pepp' => $this->post('poi_status_pepp'),
			'poi_status_pab' => $this->post('poi_status_pab'),
			'poi_status_others' => $this->post('poi_status_others'),
			'poi_status_others_name' => $this->post('poi_status_others_name'),
			'poi_ncp' => $this->post('poi_ncp'),
			'poi_position' => $this->post('poi_position'),
			'poi_others' => $this->post('poi_others'),
			'poi_others_name' => $this->post('poi_others_name'),
			'fo_impact' => $this->post('fo_impact'),
			'fo_impact_details' => $this->post('fo_impact_details'),
			'fo_chemicals' => $this->post('fo_chemicals'),
			'fo_chemicals_details' => $this->post('fo_chemicals_details'),
			'fo_hazardous_waste' => $this->post('fo_hazardous_waste'),
			'fo_hazardous_waste_details' => $this->post('fo_hazardous_waste_details'),
			'fo_air_quality' => $this->post('fo_air_quality'),
			'fo_air_quality_details' => $this->post('fo_air_quality_details'),
			'fo_water_quality' => $this->post('fo_water_quality'),
			'fo_water_quality_details' => $this->post('fo_water_quality_details'),
			'fo_solid_waste' => $this->post('fo_solid_waste'),
			'fo_solid_waste_details' => $this->post('fo_solid_waste_details'),
			'fo_commitment' => $this->post('fo_commitment'),
			'fo_commitment_details' => $this->post('fo_commitment_details'),
			'remarks' => $this->post('remarks'),
			'refusal_entry' => $this->post('refusal_entry'),
			'recommendations' => $this->post('recommendations'),
			'attachements' => $this->post('attachements'),
			'icir_id' => $icir_id
		);
		$icir_id = $this->icir_model->updateicir($data);
		$this->response($icir_id);
	}

	public function getpermits_get() {
		$result = $this->icir_model->getpermits();
		$this->response($result);
	}

	public function addpermits_post() {
		$data = array(
			'icir_id' => $this->post('icir_id'),
			'permit_id' => $this->post('permit_id'),
			'permit_name' => $this->post('permit_name'),
			'date_issue' => $this->post('date_issue'),
			'expiry_date' => $this->post('expiry_date')
		);
		$permit_summary_id = $this->icir_model->addpermitsummary($data);
		$this->response($permit_summary_id);
	}

	public function updatepermits_post() {
		$data = array(
			'permit_id' => $this->post('permit_id'),
			'permit_name' => $this->post('permit_name'),
			'date_issue' => $this->post('date_issue'),
			'expiry_date' => $this->post('expiry_date'),
			'id' =>  $this->post('icir_permit_id')
		);
		$permit_summary_id = $this->icir_model->updatepermitsummary($data);
		$this->response($permit_summary_id);
	}

	public function deletepermit_post() {
		$data = array(
			'id'				=> $this->post('permit_id'),
		);
		$result = $this->icir_model->delete_permit($data);
		$this->response($result);
	}

	public function addcompliance_post() {		
		$table_content = $this->post('table_content');
		$data = array(
			'icir_id' => $this->post('icir_id'),
			'table_content' => $table_content,
			'remarks_quarter' => $this->post('ra9003_remarks_quarter'),
			'ra6969_registration' => $this->post('ra6969_registration'),
			'ra6969_amount' => $this->post('ra6969_amount'),
			'ra6969_permittransport_refno' => $this->post('ra6969_permittransport_refno'),
			'ra6969_registrationtransport_name' => $this->post('ra6969_registrationtransport_name'),
			'ra6969_registrationtransport_refno' => $this->post('ra6969_registrationtransport_refno'),
			'ra6969_registrationtreaters_name' => $this->post('ra6969_registrationtreaters_name'),
			'ra6969_registrationtreaters_refno' => $this->post('ra6969_registrationtreaters_refno'),
			'ra6969_manifestsystem_refno' => $this->post('ra6969_manifestsystem_refno'),
			'ra6969_certtreament_refno' => $this->post('ra6969_certtreament_refno'),
			'ra8749_cga_conducted' => $this->post('ra8749_cga_conducted'),
			'ra9275_dischargepermit_point' => $this->post('ra9275_dischargepermit_point'),
			'ra9275_dischargepermit_volume' => $this->post('ra9275_dischargepermit_volume'),
			'ra9275_dischargepermit_loading' => $this->post('ra9275_dischargepermit_loading'),
			'ra9275_nodischargepermit' => $this->post('ra9275_nodischargepermit'),
			'ra9275_septage_provider' => $this->post('ra9275_septage_provider'),
			'ra9275_septage_order' => $this->post('ra9275_septage_order'),
			'ra9275_septage_date' => $this->post('ra9275_septage_date'),
			'ra9275_septage_volume' => $this->post('ra9275_septage_volume'),
			'ra9275_watersupply_provided' => $this->post('ra9275_watersupply_provided'),
			'ra9275_watersupply_provided_wd' => $this->post('ra9275_watersupply_provided_wd'),
			'ra9275_watersupply_consumption' => $this->post('ra9275_watersupply_consumption'),
			'ra9003_segregation_amount' => $this->post('ra9003_segregation_amount'),
			'ra9003_segregation_collected' => $this->post('ra9003_segregation_collected'),
			'ra9003_segregation_collected_contractor' => $this->post('ra9003_segregation_collected_contractor'),
			'ra9003_segregation_collected_amount' => $this->post('ra9003_segregation_collected_amount'),
			'ra9003_segregation_facility_amount' => $this->post('ra9003_segregation_facility_amount'),
			'ra9003_disposal_amount' => $this->post('ra9003_disposal_amount'),
			'smreport_quarter_lastsubmit' => $this->post('smreport_quarter_lastsubmit'),
			'smreport_quarter_failedsubmit' => $this->post('smreport_quarter_failedsubmit'),
			'smreport_submission_semiannual' => $this->post('smreport_submission_semiannual')
		);
		
		$permit_summary_id = $this->icir_model->addsummarycompliance($data);
		
		// START NOV
		foreach (json_decode($table_content) as $item) {
			if($complaint = 1) { // NO = not compliant
				$establishment_id = $this->post('establishment_id');
				$check_exist_nov = $this->establishment_model->check_exist_nov(array($establishment_id));
				if(!$check_exist_nov) {
					$data_nov = array(
						'establishment_id' => $this->post('establishment_id'),
						'form_type_id' => 1,
						'status_staff' => 'pending'
					);
					$nov_id = $this->establishment_model->addnov($data_nov);
				}
			}
		}
		// END NOV
		$this->response($permit_summary_id);
	}

	public function updatecompliance_post() {
		$table_content = $this->post('table_content');
		$data = array(
			'icir_id' => $this->post('icir_id'),
			'table_content' =>  $table_content,
			'remarks_quarter' => $this->post('ra9003_remarks_quarter'),
			'ra6969_registration' => $this->post('ra6969_registration'),
			'ra6969_amount' => $this->post('ra6969_amount'),
			'ra6969_permittransport_refno' => $this->post('ra6969_permittransport_refno'),
			'ra6969_registrationtransport_name' => $this->post('ra6969_registrationtransport_name'),
			'ra6969_registrationtransport_refno' => $this->post('ra6969_registrationtransport_refno'),
			'ra6969_registrationtreaters_name' => $this->post('ra6969_registrationtreaters_name'),
			'ra6969_registrationtreaters_refno' => $this->post('ra6969_registrationtreaters_refno'),
			'ra6969_manifestsystem_refno' => $this->post('ra6969_manifestsystem_refno'),
			'ra6969_certtreament_refno' => $this->post('ra6969_certtreament_refno'),
			'ra8749_cga_conducted' => $this->post('ra8749_cga_conducted'),
			'ra9275_dischargepermit_point' => $this->post('ra9275_dischargepermit_point'),
			'ra9275_dischargepermit_volume' => $this->post('ra9275_dischargepermit_volume'),
			'ra9275_dischargepermit_loading' => $this->post('ra9275_dischargepermit_loading'),
			'ra9275_nodischargepermit' => $this->post('ra9275_nodischargepermit'),
			'ra9275_septage_provider' => $this->post('ra9275_septage_provider'),
			'ra9275_septage_order' => $this->post('ra9275_septage_order'),
			'ra9275_septage_date' => $this->post('ra9275_septage_date'),
			'ra9275_septage_volume' => $this->post('ra9275_septage_volume'),
			'ra9275_watersupply_provided' => $this->post('ra9275_watersupply_provided'),
			'ra9275_watersupply_provided_wd' => $this->post('ra9275_watersupply_provided_wd'),
			'ra9275_watersupply_consumption' => $this->post('ra9275_watersupply_consumption'),
			'ra9003_segregation_amount' => $this->post('ra9003_segregation_amount'),
			'ra9003_segregation_collected' => $this->post('ra9003_segregation_collected'),
			'ra9003_segregation_collected_contractor' => $this->post('ra9003_segregation_collected_contractor'),
			'ra9003_segregation_collected_amount' => $this->post('ra9003_segregation_collected_amount'),
			'ra9003_segregation_facility_amount' => $this->post('ra9003_segregation_facility_amount'),
			'ra9003_disposal_amount' => $this->post('ra9003_disposal_amount'),
			'smreport_quarter_lastsubmit' => $this->post('smreport_quarter_lastsubmit'),
			'smreport_quarter_failedsubmit' => $this->post('smreport_quarter_failedsubmit'),
			'smreport_submission_semiannual' => $this->post('smreport_submission_semiannual'),
			'id' => $this->post('compliance_id'),
		);
		$permit_summary_id = $this->icir_model->updatesummarycompliance($data);

		// START NOV
		foreach (json_decode($table_content) as $item) {
			if($complaint = 1) { // NO = not compliant
				$establishment_id = $this->post('establishment_id');
				$check_exist_nov = $this->establishment_model->check_exist_nov(array($establishment_id));
				if(!$check_exist_nov) {
					$data_nov = array(
						'establishment_id' => $this->post('establishment_id'),
						'form_type_id' => 1,
						'status_staff' => 'pending'
					);
					$nov_id = $this->establishment_model->addnov($data_nov);
				}
			}
		}
		// END NOV
		$this->response($permit_summary_id);
	}

	
	
	public function getsummary_get() {
		$result = $this->icir_model->getsummary();
		$this->response($result);
	}

	public function getcitation_get() {
		$result = $this->icir_model->getcitation();
		$this->response($result);
	}

	public function getcitationcondition_get() {
		$result = $this->icir_model->getcitationcondition();
		foreach ($result as $key => $value) {
			
		}
		$this->response($result);
	}
	public function getlaw_get() {
		$result = $this->icir_model->getlaw();
		$this->response($result);
	}
}
