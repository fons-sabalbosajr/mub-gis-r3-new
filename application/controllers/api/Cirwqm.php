<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header("Access-Control-Allow-Origin: *");

require './application/libraries/REST_Controller.php';
use Restserver\Libraries\REST_Controller;

class Cirwqm extends Rest_Controller {

	public function index_get() {
		$data = array(
				'status' => 'error',
				'description' => 'request not available'
			);

		$this->response($data);
	}

    public function getjson_get() {
		// $data[] = (object)array(
		// 	'sources' => 'Surface water (rivers, lakes, etc.)',
        //     'daily' => '',
        //     'annual' => '',
        //     'others' => ''
		// );
        // $data[] = (object)array(
		// 	'sources' => 'Groundwater',
        //     'daily' => '100',
        //     'annual' => '2400',
        //     'others' => ''
		// );
        // $data[] = (object)array(
		// 	'sources' => 'Water Utilities',
        //     'daily' => '',
        //     'annual' => '',
        //     'others' => ''
		// );
        // $data[] = (object)array(
		// 	'sources' => 'Others (specify)',
        //     'daily' => '',
        //     'annual' => '',
        //     'others' => ''
		// );
        // $result = json_encode($data);

        // $data[] = (object)array(
		// 	'sources' => 'Process water',
        //     'consumed' => '56',
        //     'generated' => '',
        //     'others' => ''
		// );
        // $data[] = (object)array(
		// 	'sources' => 'Domestic wastewater',
        //     'consumed' => '8',
        //     'generated' => '',
        //     'others' => ''
		// );
        // $data[] = (object)array(
		// 	'sources' => 'Cooling water',
        //     'consumed' => '4',
        //     'generated' => '',
        //     'others' => ''
		// );
        // $data[] = (object)array(
		// 	'sources' => 'Maintenance',
        //     'consumed' => '',
        //     'generated' => '',
        //     'others' => ''
		// );
        // $data[] = (object)array(
		// 	'sources' => 'Storm drain',
        //     'consumed' => '',
        //     'generated' => '',
        //     'others' => ''
		// );
        // $data[] = (object)array(
		// 	'sources' => 'Others (specify)',
        //     'consumed' => '',
        //     'generated' => '',
        //     'others' => ''
		// );
        // $result = json_encode($data);

        // $data[] = (object)array(
		// 	'sources' => 'N/A',
        //     'bod_cod' => '',
        //     'tss' => '',
        //     'avfp' => '',
        //     'heavy_metals1' => '',
        //     'heavy_metals2' => '',
        //     'heavy_metals3' => '',
        //     'others' => ''
		// );
        //$result = json_encode($data);

        $data[] = (object)array(
			'law_id' => '8',
            'legal_reference' => 'DAO 2005-10 Rule 13.1',
            'requirements' => '1. Does the establishment pay the
            required wastewater charge?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '9',
			'legal_reference' => 'DAO 2005-10 Rule 14.1',
            'requirements' => '2. Does the establishment have a
            discharge permit?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '10',
			'legal_reference' => 'DAO 2005 – 10 Rule 14.5',
            'requirements' => '3. Does the establishment pay the
            required discharge permit fee?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '11',
			'legal_reference' => 'DAO 2005- 10 Rule 14.9',
            'requirements' => '4. Is the permit available and valid?',
            'compliant' => '1',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '12',
			'legal_reference' => 'DAO 2005- 10 Rule 14.11',
            'requirements' => '5. Do the discharge points
            correspond to those declared in
            the discharge permit?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '12',
			'legal_reference' => 'DAO 2005- 10 Rule 14.11',
            'requirements' => '6. Is the volume discharged within
            the allowable volume declared in
            the discharge permit?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '13',
			'legal_reference' => 'DAO 2005- 10 Rule 14.11',
            'requirements' => '7. Is the permit posted in a proper
            area?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '14',
			'legal_reference' => 'DAO 2005- 10 Rule 14.16',
            'requirements' => '8. Are the SMRs submitted quarterly
            and on time?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '15',
			'legal_reference' => 'DAO 1990- 35 Sec. 4-6',
            'requirements' => '9. Are the effluent parameters
            compliant with the standards in
            DENR existing effluent
            standards?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '15',
			'legal_reference' => 'DAO 1990- 25 Sec. 8',
            'requirements' => '10. Does the establishment comply
            with the additional requirements
            started in DAO 1990-35?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '16',
			'legal_reference' => 'DAO 1990- 35 Sec. 9',
            'requirements' => '11. Are the pollution control facilities
            properly and continuously
            operated?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '17',
			'legal_reference' => 'DAO 1990- 35 Sec. 10',
            'requirements' => '12. Are the methods of analysis used
            for effluent samples in accordance
            with the prescribed methods of
            the Department?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '18',
			'legal_reference' => 'Other Requirements',
            'requirements' => '13. Are the copies of water analysis
            reports available?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '18',
			'legal_reference' => 'Other Requirements',
            'requirements' => '14. Are the correspondences between
            the establishments and EMB
            documented?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '18',
			'legal_reference' => 'Other Requirements',
            'requirements' => '15. Are the establishment’s
            compliance violations and
            exceedances documented?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '18',
			'legal_reference' => 'Other Requirements',
            'requirements' => '16. Are there any pending litigation/
            PAB cases?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '18',
			'legal_reference' => 'Other Requirements',
            'requirements' => '17. Are there spill prevention
            contingency plan?',
            'compliant' => '2',
            'remarks' => '',
		);
        $data[] = (object)array(
            'law_id' => '18',
			'legal_reference' => 'Other Requirements',
            'requirements' => '18. Are there spill containment
            facilities available?',
            'compliant' => '2',
            'remarks' => '',
		);
        $result = json_encode($data);


		echo "<pre>";
        print_r($result);
        exit();

		//$this->response($result);
	}

	public function getcirwqm_post() {
		$data = array(
			'establishment_id' => $this->post('establishment_id'),
		);
		$cirwqm = $this->cirwqm_model->getcirwqm($data);
		$result = array();
		if($cirwqm) {
			$permit_summary = $this->cirwqm_model->getpermitsummary($cirwqm[0]->cir_id);
			$result = (array) $cirwqm[0];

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

			$result['permit_summary'] = $permit_summary_arr;
		}
        // foreach ($result as $item) {
        //     if($water_sources) {
                
        //     }
        //     $result_arr[] = $item;
        // }

		$this->response($result);
	}

	public function addcirwqm_post() {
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
			'water_sources' => $this->post('water_sources'),
			'wastewater_sources' => $this->post('wastewater_sources'),
			'quality_abstracted' => $this->post('quality_abstracted'),
			'have_wwtp' => $this->post('have_wwtp'),
			'wwtp_type' => $this->post('wwtp_type'),
			'wwtp_installed_date' => $this->post('wwtp_installed_date'),
			'wwtp_capacity' => $this->post('wwtp_capacity'),
			'wwtp_cost' => $this->post('wwtp_cost'),
			'wwtp_annual_cost' => $this->post('wwtp_annual_cost'),
			'wwtp_discharge_location' => $this->post('wwtp_discharge_location'),
			'wwtp_device_used' => $this->post('wwtp_device_used'),
			'wwtp_device_used_others' => $this->post('wwtp_device_used_others'),
			'wwtp_fr_influent' => $this->post('wwtp_fr_influent'), 
			'wwtp_fr_effluent' => $this->post('wwtp_fr_effluent'),
			'wwtp_fr_others' => $this->post('wwtp_fr_others'),
			'components_primary' => $this->post('components_primary'),
			'components_biological' => $this->post('components_biological'),
			'components_chemical' => $this->post('components_chemical'),
			'components_others' => $this->post('components_others'),
			'wwtp_condition' => $this->post('wwtp_condition'),
			'wwtp_under_construction' => $this->post('wwtp_under_construction'),
			'condition_reported' => $this->post('condition_reported'),
			'system_under_construction' => $this->post('system_under_construction'),
			'system_estimated_date' => $this->post('system_estimated_date'),
			'system_treatment' => $this->post('system_treatment'),
			'no1_sampling_station' => $this->post('no1_sampling_station'),
			'no1_sampling_time' => $this->post('no1_sampling_time'),
			'no1_sample_type' => $this->post('no1_sample_type'),
			'no1_result_analysis' => $this->post('no1_result_analysis'),
			'no2_sampling_station' => $this->post('no2_sampling_station'),
			'no2_sampling_time' => $this->post('no2_sampling_time'),
			'no2_sample_type' => $this->post('no2_sample_type'),
			'no2_result_analysis' => $this->post('no2_result_analysis'),
			'info_date_sampling' => $this->post('info_date_sampling'),
			'info_sampling_station' => $this->post('info_sampling_station'),
			'info_sampling_time' => $this->post('info_sampling_time'),
			'info_sample_type' => $this->post('info_sample_type'),
			'info_result_analysis' => $this->post('info_result_analysis'),
			'summary_findings' => $this->post('summary_findings'),
			'other_observations' => $this->post('other_observations'),
			'attachements' => $this->post('attachements'),
			'remarks' => $this->post('remarks'),
			'documents_reviewed' => $this->post('documents_reviewed'),
			'status' => 'saved',
			'history_logs' =>  json_encode($history_log)
		);
		// echo json_encode($data);
		// exit();
		$cir_id = $this->cirwqm_model->addcirwqm($data);
		$return = array(
			"cir_id" => $cir_id,
		);
		$this->response($return);
	}

	public function updatecirwqm_post() {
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
			'water_sources' => $this->post('water_sources'),
			'wastewater_sources' => $this->post('wastewater_sources'),
			'quality_abstracted' => $this->post('quality_abstracted'),
			'have_wwtp' => $this->post('have_wwtp'),
			'wwtp_type' => $this->post('wwtp_type'),
			'wwtp_installed_date' => $this->post('wwtp_installed_date'),
			'wwtp_capacity' => $this->post('wwtp_capacity'),
			'wwtp_cost' => $this->post('wwtp_cost'),
			'wwtp_annual_cost' => $this->post('wwtp_annual_cost'),
			'wwtp_discharge_location' => $this->post('wwtp_discharge_location'),
			'wwtp_device_used' => $this->post('wwtp_device_used'),
			'wwtp_device_used_others' => $this->post('wwtp_device_used_others'),
			'wwtp_fr_influent' => $this->post('wwtp_fr_influent'), 
			'wwtp_fr_effluent' => $this->post('wwtp_fr_effluent'),
			'wwtp_fr_others' => $this->post('wwtp_fr_others'),
			'components_primary' => $this->post('components_primary'),
			'components_biological' => $this->post('components_biological'),
			'components_chemical' => $this->post('components_chemical'),
			'components_others' => $this->post('components_others'),
			'wwtp_condition' => $this->post('wwtp_condition'),
			'wwtp_under_construction' => $this->post('wwtp_under_construction'),
			'condition_reported' => $this->post('condition_reported'),
			'system_under_construction' => $this->post('system_under_construction'),
			'system_estimated_date' => $this->post('system_estimated_date'),
			'system_treatment' => $this->post('system_treatment'),
			'no1_sampling_station' => $this->post('no1_sampling_station'),
			'no1_sampling_time' => $this->post('no1_sampling_time'),
			'no1_sample_type' => $this->post('no1_sample_type'),
			'no1_result_analysis' => $this->post('no1_result_analysis'),
			'no2_sampling_station' => $this->post('no2_sampling_station'),
			'no2_sampling_time' => $this->post('no2_sampling_time'),
			'no2_sample_type' => $this->post('no2_sample_type'),
			'no2_result_analysis' => $this->post('no2_result_analysis'),
			'info_date_sampling' => $this->post('info_date_sampling'),
			'info_sampling_station' => $this->post('info_sampling_station'),
			'info_sampling_time' => $this->post('info_sampling_time'),
			'info_sample_type' => $this->post('info_sample_type'),
			'info_result_analysis' => $this->post('info_result_analysis'),
			'summary_findings' => $this->post('summary_findings'),
			'other_observations' => $this->post('other_observations'),
			'attachements' => $this->post('attachements'),
			'remarks' => $this->post('remarks'),
			'documents_reviewed' => $this->post('documents_reviewed'),
			'cir_id' => $cir_id
		);
		$result = $this->cirwqm_model->updatecirwqm($data);
		$this->response($result);
	}

	public function getpermits_get() {
		$result = $this->icir_model->getpermits();
		$this->response($result);
	}

	public function addpermits_post() {
		$data = array(
			'cir_wqm_id' => $this->post('cir_wqm_id'),
			'permit_id' => $this->post('permit_id'),
			'permit_name' => $this->post('permit_name'),
			'date_issue' => $this->post('date_issue'),
			'expiry_date' => $this->post('expiry_date')
		);
		$permit_summary_id = $this->cirwqm_model->addpermitsummary($data);
		$this->response($permit_summary_id);
	}

	public function updatepermits_post() {
		$data = array(
			'cir_wqm_id' => $this->post('cir_wqm_id'),
			'permit_id' => $this->post('permit_id'),
			'permit_name' => $this->post('permit_name'),
			'date_issue' => $this->post('date_issue'),
			'expiry_date' => $this->post('expiry_date'),
			'id' =>  $this->post('id')
		);
		$permit_summary_id = $this->cirwqm_model->updatepermitsummary($data);
		$this->response($permit_summary_id);
	}

	public function deletepermit_post() {
		$data = array(
			'id'				=> $this->post('permit_id'),
		);
		$result = $this->cirwqm_model->delete_permit($data);
		$this->response($result);
	}
}
