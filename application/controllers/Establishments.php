<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Establishments extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if(!$this->__user->is_authenticated()) { redirect('secure/login', 'refresh'); exit(); }
    }

	// Establishment Index Page
  public function index() {

		$data = array(
			'pageId'			=> 'establishments-page',
			'title'				=> 'Establishments Record',
			'all_provinces'		=> $this->establishment_model->getDistinctEstablishments($filter="province"),
			'all_municipality'	=> $this->establishment_model->getDistinctEstablishments($filter="municipality"),
			'all_district'		=> $this->establishment_model->getDistinctEstablishments($filter="district"),
			'all_nb_subtype'	=> $this->establishment_model->getDistinctEstablishments($filter="nb_subtype"),
			'all_applicable_law'=> $this->establishment_model->getDistinctEstablishments($filter="environmental_law"),
      'all_status'  => $this->establishment_model->getDistinctEstablishments($filter="status"),
			'inspectors_lists'	=> $this->user_model->getinspectorslists()
		);

		if($this->input->post('submitFilter')) {
			$date = $this->input->post('date');
			if ($date) {
				$date_split = explode(" to ", $date);
				$date_from = $date_split[0];
				$date_to = $date_split[1];
			} else {
				$date_from = null;
				$date_to = null;
			}

			$province_id	 = $this->input->post('province');
			$municipality_id = $this->input->post('municipality');
			$district_id 	 = $this->input->post('district');
			$nb_subtype_id 	 = $this->input->post('nb_subtype');
			$applicable_law_id = $this->input->post('applicable_law');
      $status_value = $this->input->post('status');
      $establishment_name = $this->input->post('name');

			if( !empty($province_id) || !empty($municipality_id) || !empty($district_id) || !empty($date) || !empty($nb_subtype_id) ||
				!empty($applicable_law_id) || !empty($status_value) || !empty($establishment_name) ) { /* || !empty($status) */
				$this->session->set_userdata('province_filter', $province_id);
				$this->session->set_userdata('municipality_filter', $municipality_id);
				$this->session->set_userdata('district_filter', $district_id);
				$this->session->set_userdata('nb_filter', $nb_subtype_id);
				$this->session->set_userdata('applicable_law_filter', $applicable_law_id);
				$this->session->set_userdata('date_from_filter', $date_from);
				$this->session->set_userdata('date_to_filter', $date_to);
        $this->session->set_userdata('status_filter', $status_value);
        $this->session->set_userdata('name_filter', $establishment_name);
			}else{
				$this->session->unset_userdata('province_filter');
				$this->session->unset_userdata('municipality_filter');
				$this->session->unset_userdata('district_filter');
				$this->session->unset_userdata('nb_filter');
				$this->session->unset_userdata('applicable_law_filter');
				$this->session->unset_userdata('date_from_filter');
				$this->session->unset_userdata('date_to_filter');
        $this->session->unset_userdata('status_filter');
        $this->session->unset_userdata('name_filter');
			}
			redirect('/establishments/');
		}
		if($this->input->post('submitFilterReset')) {
			$this->session->unset_userdata('province_filter');
			$this->session->unset_userdata('municipality_filter');
			$this->session->unset_userdata('district_filter');
			$this->session->unset_userdata('nb_filter');
			$this->session->unset_userdata('applicable_law_filter');
			$this->session->unset_userdata('date_from_filter');
			$this->session->unset_userdata('date_to_filter');
      $this->session->unset_userdata('status_filter');
      $this->session->unset_userdata('name_filter');
			redirect('/establishments/');
		}

		$data['province']		= $this->session->userdata('province_filter');
		$data['municipality']	= $this->session->userdata('municipality_filter');
		$data['district']		= $this->session->userdata('district_filter');
		$data['nb_subtype']		= $this->session->userdata('nb_filter');
		$data['applicable_law'] = $this->session->userdata('applicable_law_filter');
		$data['date_from']		= $this->session->userdata('date_from_filter');
		$data['date_to']		= $this->session->userdata('date_to_filter');
    $data['status']		= $this->session->userdata('status_filter');
    $data['name']		= $this->session->userdata('name_filter');

		$filtered = array();
		$filtered['province']	  = $data['province'];
		$filtered['municipality']	= $data['municipality'];
		$filtered['district']		= $data['district'];
		$filtered['nb_subtype']   = $data['nb_subtype'];
		$filtered['applicable_law'] = $data['applicable_law'];
		$filtered['date_from']		= $data['date_from'];
		$filtered['date_to']		= $data['date_to'];
    $filtered['status']   = $data['status'];
    $filtered['name']   = $data['name'];

		$filtered['return_type']	= 'count';

		$config = array();
        $config["base_url"]		= base_url() . "establishments";
        $config["total_rows"]	= $this->establishment_model->getEstablishmentLists('','',$filtered);
        $config["per_page"]		= 10;
        $config["uri_segment"]	= 2;

		// Bootstrap Pagination Class Integration
        $config['full_tag_open']	= '<ul class="pagination pull-right">';
        $config['full_tag_close']	= '</ul>';
		$config['first_link']		= 'First'; //&laquo
		$config['first_tag_open']	= '<li>';
		$config['first_tag_close']	= '</li>';
        $config['prev_link']		= 'Previous'; //&#8249
        $config['prev_tag_open']	= '<li class="prev">';
        $config['prev_tag_close']	= '</li>';
        $config['next_link']		= 'Next'; //&#8250
        $config['next_tag_open']	= '<li>';
        $config['next_tag_close']	= '</li>';
		$config['last_link']		= 'Last'; //&raquo
		$config['last_tag_open']	= '<li>';
		$config['last_tag_close']	= '</li>';
        $config['cur_tag_open']		= '<li class="active"><a href="#">';
        $config['cur_tag_close']	= '</a></li>';
        $config['num_tag_open']		= '<li>';
        $config['num_tag_close']	= '</li>';

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data["pagination"] = $this->pagination->create_links();

		$filtered['return_type'] = '';

        $data['establishments']	= $this->establishment_model->getEstablishmentLists($config["per_page"], $page, $filtered);

        $data['exppermits']		= $this->dashboard_model->getExpiredLists($config["per_page"], $page);

    	$this->global_data->templater('establishments/all', $data);
	}

    // Establishment View Page
	public function view() {
		$establishment_id = $this->uri->segment(3);
		$data = array(
			'pageId'		=> 'establishments-page',
			'est_id'		=> $establishment_id,
			'establishment'	=> $this->establishment_model->getEstablishmentByID($establishment_id),
			'form_types'	=> $this->establishment_model->getFormTypes(),
			'inspectors_lists'	=> $this->user_model->getinspectorslists()
        );


		$config = array();
        $config["base_url"]		= base_url() . "establishments/view/" .$establishment_id;
        $config["total_rows"]	= $this->establishment_model->getICIRCount($establishment_id);
        $config["per_page"]		= 10;
        $config["uri_segment"]	= 4;

		// Bootstrap Pagination Class Integration
        $config['full_tag_open']	= '<ul class="pagination pull-right">';
        $config['full_tag_close']	= '</ul>';
		$config['first_link']		= 'First'; //&laquo
		$config['first_tag_open']	= '<li>';
		$config['first_tag_close']	= '</li>';
        $config['prev_link']		= 'Previous'; //&#8249
        $config['prev_tag_open']	= '<li class="prev">';
        $config['prev_tag_close']	= '</li>';
        $config['next_link']		= 'Next'; //&#8250
        $config['next_tag_open']	= '<li>';
        $config['next_tag_close']	= '</li>';
		$config['last_link']		= 'Last'; //&raquo
		$config['last_tag_open']	= '<li>';
		$config['last_tag_close']	= '</li>';
        $config['cur_tag_open']		= '<li class="active"><a href="#">';
        $config['cur_tag_close']	= '</a></li>';
        $config['num_tag_open']		= '<li>';
        $config['num_tag_close']	= '</li>';

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

        $data["pagination"] = $this->pagination->create_links();

        $data['icir_list']	= $this->establishment_model->getICIRByEstablishment($config["per_page"], $page, $establishment_id);

    	$data['exppermits']		= $this->dashboard_model->getExpiredLists(10, $page);

    	$this->global_data->templater('establishments/view', $data);
	}

	// Establishment Forms Page -------
	public function forms($form_type = false, $est_id = false) {
		$user_id = $this->session->userdata('user_id');

		$data = array(
			'pageId'		=> 'establishments-page',
			'title'			=> 'Establishments',
			'form_details'	=> $this->establishment_model->getFormInfo($form_type, $est_id),
		);
		$inspector_id	= $data['form_details']['inspector_id'];
		$inspector2_id	= $data['form_details']['inspector2_id'];
		$data['form_inspector']	= $this->establishment_model->getFormInspectors($inspector_id);
		$data['form_inspector2']	= $this->establishment_model->getFormInspectors($inspector2_id);
		$data['all_inspectors']	= $this->establishment_model->getAllInspectors();;
		$page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;

    	$data['exppermits']		= $this->dashboard_model->getExpiredLists(10, $page);

		$logs_details = array();
		$logs = $this->establishment_model->getHistoryLogs($form_type, $est_id);
		if($logs > 0 ) {
			foreach ($logs as $key => $val) {
				// echo "<pre>"; print_r($val['history_logs']); echo "</pre>";

				$logs_json = json_decode("[".$val['history_logs']."]", true);
				$data['logs'] = array_slice(array_reverse($logs_json), 0, 20);

				// echo "<pre>"; print_r($data['logs']); echo "</pre>";

				$status['inspector_id'] = $val['inspector_id'];
				$status['inspector_approved'] = $val['inspector_approved'];
				$status['awecmes_chief_approved'] = $val['awecmes_chief_approved'];
				$status['awecmes_chief_emed_approved'] = $val['awecmes_chief_emed_approved'];
			}
			$data['form_status'] = $this->establishment_model->getFormStatus($data['logs'], $status); // $data['logs'][0];
		} else {
			$data['logs'] = null;
			$data['form_status'] = null;
		}


		switch ($form_type) {
			case "icir":
				$data['permits']	= $this->establishment_model->getICIRPermitsInfo($form_type, $est_id);
				$data['form_poi']	= $this->establishment_model->getFormPIOByID($form_type, $est_id);
				$attachements	= json_decode("[".$data['form_details']['attachements']."]", true);
				foreach ($attachements as $key => $val) { $data['attachements'] = $val; }

				$sc_details = array();
				$sc_details_by_law = array();
				$summary_compliance = $this->establishment_model->getICIRSummaryCompliance($form_type, $est_id);

        $data['summary_compliance'] = $this->establishment_model->getICIRNewSummaryCompliance($form_type, $est_id);
        /*
				if($summary_compliance > 0 ) {
					foreach ($summary_compliance as $key => $val) {
						$json = json_decode($val['table_content'], true);
						// echo "<pre>"; print_r($json); echo "</pre>";

						$ra6969_registration				= $val['ra6969_registration'];
                        $ra6969_amount						= $val['ra6969_amount'];
                        $ra6969_permittransport_refno		= $val['ra6969_permittransport_refno'];
                        $ra6969_registrationtransport_name	= $val['ra6969_registrationtransport_name'];
                        $ra6969_registrationtransport_refno	= $val['ra6969_registrationtransport_refno'];
                        $ra6969_registrationtreaters_name	= $val['ra6969_registrationtreaters_name'];
                        $ra6969_registrationtreaters_refno	= $val['ra6969_registrationtreaters_refno'];
                        $ra6969_manifestsystem_refno		= $val['ra6969_manifestsystem_refno'];
                        $ra6969_certtreament_refno			= $val['ra6969_certtreament_refno'];
                        $ra8749_cga_conducted				= $val['ra8749_cga_conducted'];
                        $ra9275_dischargepermit_point		= $val['ra9275_dischargepermit_point'];
                        $ra9275_dischargepermit_volume		= $val['ra9275_dischargepermit_volume'];
                        $ra9275_dischargepermit_loading		= $val['ra9275_dischargepermit_loading'];
                        $ra9275_nodischargepermit			= $val['ra9275_nodischargepermit'];
                        $ra9275_septage_provider			= $val['ra9275_septage_provider'];
                        $ra9275_septage_order				= $val['ra9275_septage_order'];
                        $ra9275_septage_date				= $val['ra9275_septage_date'];
                        $ra9275_septage_volume				= $val['ra9275_septage_volume'];
                        $ra9275_watersupply_provided		= $val['ra9275_watersupply_provided'];
                        $ra9275_watersupply_provided_wd		= $val['ra9275_watersupply_provided_wd'];
                        $ra9275_watersupply_consumption		= $val['ra9275_watersupply_consumption'];
                        $ra9003_segregation_amount					= $val['ra9003_segregation_amount'];
                        $ra9003_segregation_collected				= $val['ra9003_segregation_collected'];
                        $ra9003_segregation_collected_contractor	= $val['ra9003_segregation_collected_contractor'];
                        $ra9003_segregation_collected_amount		= $val['ra9003_segregation_collected_amount'];
                        $ra9003_segregation_facility_amount			= $val['ra9003_segregation_facility_amount'];
                        $ra9003_disposal_amount						= $val['ra9003_disposal_amount'];
                        $smreport_quarter_lastsubmit		= $val['smreport_quarter_lastsubmit'];
                        $smreport_quarter_failedsubmit		= $val['smreport_quarter_failedsubmit'];
                        $smreport_submission_semiannual		= $val['smreport_submission_semiannual'];

						foreach ($json as $key => $val) {
							$requirements = array();
							$requirements['condition_id'] = $val['condition_id'];
							$requirements['requirements_id'] = $val['requirements_id'];
							$requirements['requirements_name'] = $val['requirements_name'];

							switch ($val['compliant']) {
								case "1":
									$sc_details[$key]['compliant'] = 'Yes';
									break;
								case "2":
									$sc_details[$key]['compliant'] = 'No';
									break;
								default:
									$sc_details[$key]['compliant'] = 'N/A';
							}

							$sc_details[$key]['remarks'] = $val['remarks'];
							$sc_details[$key]['requirements'] = $this->establishment_model->getICIRSCRequirements($requirements);
							// echo "<pre>"; print_r($sc_details[$key]['requirements']); echo "</pre>";
						}

						foreach ($sc_details as $key => $val) {
							// $tmp[$arg['type']][] = $arg['label_id'];
							// echo "<pre>"; print_r($val); echo "</pre>";

							$sc_requirements_id		= (isset($val['requirements']->sc_requirements_id)) ? $val['requirements']->sc_requirements_id : null;
							$sc_requirements_name	= (isset($val['requirements']->sc_requirements_name)) ? $val['requirements']->sc_requirements_name : null;
							$sc_citation_id			= (isset($val['requirements']->sc_citation_id)) ? $val['requirements']->sc_citation_id : null;
							$sc_citation_name		= (isset($val['requirements']->sc_citation_name)) ? $val['requirements']->sc_citation_name : null;
							$app_law_id				= (isset($val['requirements']->app_law_id)) ? $val['requirements']->app_law_id : null;
							$app_law				= (isset($val['requirements']->app_law)) ? $val['requirements']->app_law : null;

							$compliant	= $sc_details[$key]['compliant'];
							$remarks	= $sc_details[$key]['remarks'];
							$condition	= array();

							switch ($app_law) {
								case "RA 6969":
									$condition = array(
										'ra6969_registration'				=> $ra6969_registration,
										'ra6969_amount'						=> $ra6969_amount,
										'ra6969_permittransport_refno'		=> $ra6969_permittransport_refno,
										'ra6969_registrationtransport_name'	=> $ra6969_registrationtransport_name,
										'ra6969_registrationtransport_refno'=> $ra6969_registrationtransport_refno,
										'ra6969_registrationtreaters_name'	=> $ra6969_registrationtreaters_name,
										'ra6969_registrationtreaters_refno'	=> $ra6969_registrationtreaters_refno,
										'ra6969_manifestsystem_refno'		=> $ra6969_manifestsystem_refno,
										'ra6969_certtreament_refno'			=> $ra6969_certtreament_refno
									);
									break;
								case "RA 8749":
									$condition = array(
										'ra8749_cga_conducted'	=> $ra8749_cga_conducted
									);
									break;

								case "RA 9275":
									$condition = array(
										'ra9275_dischargepermit_point'		=> $ra9275_dischargepermit_point,
										'ra9275_dischargepermit_volume'		=> $ra9275_dischargepermit_volume,
										'ra9275_dischargepermit_loading'	=> $ra9275_dischargepermit_loading,
										'ra9275_nodischargepermit'			=> $ra9275_nodischargepermit,
										'ra9275_septage_provider'			=> $ra9275_septage_provider,
										'ra9275_septage_order'				=> $ra9275_septage_order,
										'ra9275_septage_date'				=> $ra9275_septage_date,
										'ra9275_septage_volume'				=> $ra9275_septage_volume,
										'ra9275_watersupply_provided'		=> $ra9275_watersupply_provided,
										'ra9275_watersupply_provided_wd'	=> $ra9275_watersupply_provided_wd,
										'ra9275_watersupply_consumption'	=> $ra9275_watersupply_consumption
									);
									break;

								case "RA 9003":
									$condition = array(
										'ra9003_segregation_amount'					=> $ra9003_segregation_amount,
										'ra9003_segregation_collected'				=> $ra9003_segregation_collected,
										'ra9003_segregation_collected_contractor'	=> $ra9003_segregation_collected_contractor,
										'ra9003_segregation_collected_amount'		=> $ra9003_segregation_collected_amount,
										'ra9003_segregation_facility_amount'		=> $ra9003_segregation_facility_amount,
										'ra9003_disposal_amount'					=> $ra9003_disposal_amount
									);
									break;

								case "Self-Monitoring":
									$condition = array(
										'smreport_quarter_lastsubmit'	=> $smreport_quarter_lastsubmit,
										'smreport_quarter_failedsubmit'	=> $smreport_quarter_failedsubmit,
										'smreport_submission_semiannual'=> $smreport_submission_semiannual
									);
									break;
								default:
									$condition = array();
							}

							$sc_details_by_law[$app_law][$sc_citation_name][] = array (
								'sc_requirements_id'	=> $sc_requirements_id,
								'sc_requirements_name'	=> $sc_requirements_name,
								'sc_citation_id'		=> $sc_citation_id,
								'sc_citation_name'		=> $sc_citation_name,
								'app_law_id'			=> $app_law_id,
								'app_law'				=> $app_law,
								'compliant'				=> $compliant,
								'remarks'				=> $remarks,
								'sc_condition'			=> $condition
							);
						}
						// echo "<pre>"; print_r($sc_details_by_law); echo "</pre>";
					}
					$data['icir_sc'] = $sc_details_by_law;
				} else {
					$data['icir_sc'] = null;
				}
        */
				break;
			// End of ICIR ---

			case "survey":
				$data['production_info_capacity'] = json_decode("[".$data['form_details']['production_info_capacity']."]", true);

				foreach ($data['production_info_capacity'] as $item) {
					foreach($item as $key => $val) {
						$data[$key] = $val;
					}
				}
				break;
			// End of Survey ---

			case "cir_wqm":
				$data['permits']	= $this->establishment_model->getCIRPermitsInfo($form_type, $est_id);
				$data['form_poi']	= $this->establishment_model->getFormPIOByID($form_type, $est_id);
				$water_sources		= json_decode("[".$data['form_details']['water_sources']."]", true);
				$wastewater_sources	= json_decode("[".$data['form_details']['wastewater_sources']."]", true);
				$quality_abstracted	= json_decode("[".$data['form_details']['quality_abstracted']."]", true);
				$discharge_location = json_decode("[".$data['form_details']['wwtp_discharge_location']."]", true);
				$no1_result_analysis = json_decode("[".$data['form_details']['no1_result_analysis']."]", true);
				$no2_result_analysis = json_decode("[".$data['form_details']['no2_result_analysis']."]", true);
				$info_result_analysis = json_decode("[".$data['form_details']['info_result_analysis']."]", true);
				$summary_findings	= json_decode("[".$data['form_details']['summary_findings']."]", true);
				$attachements	= json_decode("[".$data['form_details']['attachements']."]", true);

				foreach ($water_sources as $key => $val) { $data['water_sources'] = $val; }
				foreach ($wastewater_sources as $key => $val) { $data['wastewater_sources'] = $val; }
				foreach ($quality_abstracted as $key => $val) { $data['quality_abstracted'] = $val; }
				foreach ($discharge_location as $key => $val) { $data['discharge_location'] = $val; }
				foreach ($no1_result_analysis as $key => $val) { $data['no1_result_analysis'] = $val; }
				foreach ($no2_result_analysis as $key => $val) { $data['no2_result_analysis'] = $val; }
				foreach ($info_result_analysis as $key => $val) { $data['info_result_analysis'] = $val; }
				foreach ($summary_findings as $key => $val) { $data['summary_findings'] = $val; }
				foreach ($attachements as $key => $val) { $data['attachements'] = $val; }
				break;
			// End of CIR WQM ---

			case "cir_eia":
				$data['permits']	= $this->establishment_model->getCIRPermitsInfo($form_type, $est_id);
				$data['form_poi']	= $this->establishment_model->getFormPIOByID($form_type, $est_id);
				$attachements	= json_decode("[".$data['form_details']['attachements']."]", true);
				foreach ($attachements as $key => $val) { $data['attachements'] = $val; }

				$sc_ecc	= $this->establishment_model->getCIRECC($form_type, $est_id);
				if($sc_ecc > 0) {
					foreach ($sc_ecc as $key => $val) {
						$data['sc_ecc'] = json_decode($val->table_content, true);
					}
				} else {
					$data['sc_ecc'] = null;
				}

				$sc_details = array();
				$sc_details_by_law = array();
				$summary_compliance = $this->establishment_model->getCIRSummaryCompliance($form_type, $est_id);

				if($summary_compliance > 0 ) {
					foreach ($summary_compliance as $key => $val) {
						$json = json_decode($val->table_content, true);
						// echo "<pre>"; print_r($json); echo "</pre>";

						foreach ($json as $key => $val) {
							$sc_details[$key]['key'] = $key;
							$sc_details[$key]['requirements'] = $this->establishment_model->getCIRSCRequirements($form_type, $est_id, $val['requirements_id']);
							$sc_details[$key]['compliant'] = $val['compliant'];
							$sc_details[$key]['remarks'] = $val['remarks'];
						}

						foreach ($sc_details as $key => $val) {
							// $tmp[$arg['type']][] = $arg['label_id'];
							switch ($val['compliant']) {
								case "1":
									$compliant = 'Yes';
									break;
								case "2":
									$compliant = 'No';
									break;
								default:
									$compliant = 'N/A';
							}
							$sc_requirements_id 	= $val['requirements']->sc_requirements_id;
							$sc_requirements_name	= $val['requirements']->sc_requirements_name;
							$sc_section				= $val['requirements']->sc_section;
							$law 					= $val['requirements']->law;
							$remarks				= $val['remarks'];

							$sc_details_by_law[$law][$sc_section][] = array (
								'compliant'				=> $compliant,
								'sc_requirements_id'	=> $sc_requirements_id,
								'sc_requirements_name'  => $sc_requirements_name,
								'sc_section'			=> $sc_section,
								'remarks'				=> $remarks,
								'law'					=> $law
							);
						}
						// echo "<pre>"; print_r($sc_details_by_law); echo "</pre>";
					}
					$data['cir_sc'] = $sc_details_by_law;
				} else {
					$data['cir_sc'] = null;
				}
				break;
			// End of CIR EIA ---

			case "cir_aqm":
				$data['permits']	= $this->establishment_model->getCIRPermitsInfo($form_type, $est_id);
				$data['form_poi']	= $this->establishment_model->getFormPIOByID($form_type, $est_id);
				$data['emission']	= $this->establishment_model->getCIREmissionInfo($form_type, $est_id);
				$attachements	= json_decode("[".$data['form_details']['attachements']."]", true);
				foreach ($attachements as $key => $val) { $data['attachements'] = $val; }

				$sc_details = array();
				$sc_details_by_law = array();
				$summary_compliance = $this->establishment_model->getCIRSummaryCompliance($form_type, $est_id);

				if($summary_compliance > 0 ) {
					foreach ($summary_compliance as $key => $val) {
						$json = json_decode($val->table_content, true);
						// echo "<pre>"; print_r($json); echo "</pre>";

						foreach ($json as $key => $val) {
							$sc_details[$key]['key'] = $key;
							$sc_details[$key]['requirements'] = $this->establishment_model->getCIRSCRequirements($form_type, $est_id, $val['requirements_id']);
							$sc_details[$key]['compliant'] = $val['compliant'];
							$sc_details[$key]['remarks'] = $val['remarks'];
						}

						foreach ($sc_details as $key => $val) {
							// $tmp[$arg['type']][] = $arg['label_id'];
							switch ($val['compliant']) {
								case "1":
									$compliant = 'Yes';
									break;
								case "2":
									$compliant = 'No';
									break;
								default:
									$compliant = 'N/A';
							}
							$sc_requirements_id 	= $val['requirements']->sc_requirements_id;
							$sc_requirements_name	= $val['requirements']->sc_requirements_name;
							$sc_section				= $val['requirements']->sc_section;
							$law 					= $val['requirements']->law;
							$remarks				= $val['remarks'];

							$sc_details_by_law[$law][$sc_section][] = array (
								'compliant'				=> $compliant,
								'sc_requirements_id'	=> $sc_requirements_id,
								'sc_requirements_name'  => $sc_requirements_name,
								'sc_section'			=> $sc_section,
								'remarks'				=> $remarks,
								'law'					=> $law
							);
						}
						// echo "<pre>"; print_r($sc_details_by_law); echo "</pre>";
					}
					$data['cir_sc'] = $sc_details_by_law;
				} else {
					$data['cir_sc'] = null;
				}
				break;
			// End of CIR AQM ---

			case "cir_hwm":
				$data['permits']	= $this->establishment_model->getCIRPermitsInfo($form_type, $est_id);
				$data['form_poi']	= $this->establishment_model->getFormPIOByID($form_type, $est_id);
				$attachements	= json_decode("[".$data['form_details']['attachements']."]", true);
				foreach ($attachements as $key => $val) { $data['attachements'] = $val; }

				$sc_details = array();
				$sc_details_by_law = array();
				$summary_compliance = $this->establishment_model->getCIRSummaryCompliance($form_type, $est_id);

				if($summary_compliance > 0 ) {
					foreach ($summary_compliance as $key => $val) {
						$json = json_decode($val->table_content, true);
						// echo "<pre>"; print_r($json); echo "</pre>";

						foreach ($json as $key => $val) {
							$sc_details[$key]['key'] = $key;
							$sc_details[$key]['requirements'] = $this->establishment_model->getCIRSCRequirements($form_type, $est_id, $val['requirements_id']);
							$sc_details[$key]['compliant'] = $val['compliant'];
							$sc_details[$key]['remarks'] = $val['remarks'];
						}

						foreach ($sc_details as $key => $val) {
							// $tmp[$arg['type']][] = $arg['label_id'];
							switch ($val['compliant']) {
								case "1":
									$compliant = 'Yes';
									break;
								case "2":
									$compliant = 'No';
									break;
								default:
									$compliant = 'N/A';
							}
							$sc_requirements_id 	= $val['requirements']->sc_requirements_id;
							$sc_requirements_name	= $val['requirements']->sc_requirements_name;
							$sc_section				= $val['requirements']->sc_section;
							$law 					= $val['requirements']->law;
							$remarks				= $val['remarks'];

							$sc_details_by_law[$law][$sc_section][] = array (
								'compliant'				=> $compliant,
								'sc_requirements_id'	=> $sc_requirements_id,
								'sc_requirements_name'  => $sc_requirements_name,
								'sc_section'			=> $sc_section,
								'remarks'				=> $remarks,
								'law'					=> $law
							);
						}
						// echo "<pre>"; print_r($sc_details_by_law); echo "</pre>";
					}
					$data['cir_sc'] = $sc_details_by_law;
				} else {
					$data['cir_sc'] = null;
				}
				break;
			// End of CIR HWM ---

			default:
		}

    	$this->global_data->templater('establishments/forms/'.$form_type, $data);
	}
	// End of Forms -------



    // Establishment Add Page --OLD <GO TO ADD PAGE>
	public function add() {
        $data = array(
            'pageId'    => 'establishments-page',
            'title'     => 'General Information'
        );

        $this->global_data->templater('establishments/add', $data);
	}



    // Add New Establishment
	public function create() {

		// if (condition here) { // check user permission

			$establishment_name			= $this->input->post('establishment_name');
			$proponent					= $this->input->post('proponent');
			$establishment_brgy			= $this->input->post('establishment_address_brgy');
			$establishment_province		= $this->input->post('establishment_address_province');
			$establishment_municipality	= $this->input->post('establishment_address_municipality');
			$assigned_inspector	= $this->input->post('assigned_inspector');

			$result = $this->establishment_model->create($establishment_name, $proponent, $establishment_brgy, $establishment_province, $establishment_municipality,$assigned_inspector);

			$msg = ($result['id'])?'success':'warning';
			if ($result['id']) {
				redirect('/establishments', 'refresh');
			}else{
				$this->session->set_flashdata('add_user_msg', $msg);
				redirect('/establishments', 'refresh');
			}
		// }else{
    		// $this->session->set_flashdata('password_msg', 'Password and confirm password are not match!');
			// redirect('/users/add', 'refresh');
		// }
	}

    // Delete/Archive Establishment
	public function delete($establishment_id) {
		$result = $this->establishment_model->delete_establishment($establishment_id);
		// echo "<pre>"; print_r($result); echo "</pre>";
		redirect('/establishments', 'refresh');
	}

    // Form Aproval
	public function approval() {
		$data = array();

		$form_type	= $this->input->post('form_type');
		$est_id		= $this->input->post('est_id');

		$data['form_type']	= $form_type;
		$data['est_id']		= $est_id;

		$data['approval_status']	= $this->input->post('approval_status');
		$data['approval_comments']	= $this->input->post('approval_comments');
		$data['user_id']			= $this->input->post('user_id');

		$user = $this->establishment_model->getUserDetails($data['user_id']);

		$data['user_id']		= $user['user_id'];
		$data['user_dept']		= $user['department_id'];
		$data['user_position']	= $this->session->userdata('user_position_id');

		// echo "<pre>"; print_r($data); echo "</pre>"; // exit();

		$user_positions = $this->establishment_model->getUserPositions();
		$pos = array();
		foreach($user_positions as $item) {
			$pos['position_id'] = $item['id'];
			$pos['position_name'] = $item['position_name'];
		}
		// echo "<pre>"; print_r($pos); echo "</pre>"; exit();

		$approval_data = array(
			'form_type' => $form_type,
			'establishment_id' => $est_id,
			'status' => $data['approval_status'],
			'user_id' => $data['user_id'],
			'user_position' => $data['user_position']
		);
		$result = $this->establishment_model->approve($approval_data);

		/// ------------------------------------------------------------
			// switch($data['user_position']){
			// 	case '1': // Inspector
			// 		// $result = $this->establishment_model->approve($form_type, $est_id, $data['approval_status'], $approved_by = "inspector_approved");
			// 		break;
			// 	case '2': // PEMU Head
			// 		$approval_data = array(
			// 			'form_type' => $form_type,
			// 			'establishment_id' => $est_id,
			// 			'approval_status' => $data['approval_status'],
			// 			'user_id' => $data['user_id'],
			// 			'user_position' => $data['user_position']
			// 		);
			// 		$result = $this->establishment_model->approve($form_type, $est_id, $data['approval_status'], $approved_by = "pemu_head_approved");
			// 		break;
			// 	case '3': // AWECMES Chief
			// 		$result = $this->establishment_model->approve($form_type, $est_id, $data['approval_status'], $approved_by = "awecmes_chief_approved");
			// 		break;
			// 	case '4': // BMU Focal
			// 		// $result = $this->establishment_model->approve($form_type, $est_id, $data['approval_status'], $approved_by = "");
			// 		$result = null;
			// 		break;
			// 	case '5': // EMED Chief
			// 		$result = $this->establishment_model->approve($form_type, $est_id, $data['approval_status'], $approved_by = "awecmes_chief_emed_approved");
			// 		break;
			// 	case '9': // Legal Staff
			// 		// $result = $this->establishment_model->approve($form_type, $est_id, $data['approval_status'], $approved_by = "");
			// 		$result = null;
			// 		break;
			// 	case '10': // Chief Legal
			// 		// $result = $this->establishment_model->approve($form_type, $est_id, $data['approval_status'], $approved_by = "");
			// 		$result = null;
			// 		break;
			// 	case '11': // Director
			// 		// $result = $this->establishment_model->approve($form_type, $est_id, $data['approval_status'], $approved_by = "");
			// 		$result = null;
			// 		break;
			// }
		/// ------------------------------------------------------------

		if (isset($result) || $result > 0) {
			$action = "Update Form Status";
			$status_arr = array(
				'status'	=> $data['approval_status'],
				'user'		=> $data['user_id'],
				'fullname'	=> $this->session->userdata('user_fullname'),
				'comment'	=> $data['approval_comments'],
				'date'		=> date("Y-m-d H:i:s")
			);
			$data = array(
				'history_logs'		=> json_encode($status_arr),
				'establishment_id'	=> $est_id
			);

			$result = $this->establishment_model->udpateHistoryLogs($form_type, $data);
			redirect('/establishments/'.$form_type.'/'.$est_id, 'refresh');

		} else {
			redirect('/establishments/'.$form_type.'/'.$est_id, 'refresh');
		}

	}

	// Add Additional Form Data
	public function additional_formdata() {

		$est_id			= $this->input->post('est_id');
		$user_id		= $this->input->post('user_id');
		$form_type		= $this->input->post('form_type');
		$co_inspector	= $this->input->post('co_inspector');

    $additional_links_array = array();
    foreach ($_POST['additional_links'] as $value) {
      array_push($additional_links_array, $value);
    }
    $additional_links = json_encode($additional_links_array);

		$status_arr = array(
			'status' => "pending",
			'user' => $user_id,
			'comment' => "Submitted",
			'date' => date("Y-m-d H:i:s")
		);
		$array = array(
			'history_logs'		=> json_encode($status_arr),
			'establishment_id'	=> $est_id
		);

		$status_update = $this->establishment_model->status_update($form_type, $est_id);
		// echo "<pre>"; print_r($status_update['affected_rows']); echo "</pre>"; // exit();
		if ($status_update['affected_rows'] > 0) {
			// update logs [status -> pending]
			$logs_update = $this->establishment_model->udpateHistoryLogs($form_type, $array);
		} else {
			// do nothing [status == approved]
		}

		$config['upload_path'] = './qr-images/';
		$config['allowed_types'] = 'gif|jpg|png';
		// $config['max_size'] = 2000;
		// $config['max_width'] = 1500;
		// $config['max_height'] = 1500;

		// $this->load->library('upload', $config);
		$this->load->library('upload');
		$this->upload->initialize($config);

		// echo "<pre>"; print_r($config); echo "</pre>";
		if (!$this->upload->do_upload('external_link')) {
			$data = array('error' => $this->upload->display_errors());
		} else {
			$data = array('image_metadata' => $this->upload->data());
		}

		if(array_key_exists('image_metadata', $data)) {
			$external_link	= $data['image_metadata']['file_name'];

			$result = $this->establishment_model->set_additional_data($form_type, $est_id, $co_inspector, $external_link);
			if ($result > 0) {
				$data = array('success' => "Additional Form Data Updated");
				$this->session->set_flashdata('success_response', $data['success']);
				redirect('/establishments/'.$form_type.'/'.$est_id, 'refresh');
			} else {
				redirect('/establishments/'.$form_type.'/'.$est_id, 'refresh');
			}
		} else {
			$est_data = $this->establishment_model->get_external_link($form_type,$est_id);
			if($form_type == 'icir') {
				$external_link = $est_data['external_link'];
			} else {
				$external_link = null;
			}

			$result = $this->establishment_model->set_additional_data($form_type, $est_id, $co_inspector, $external_link, $additional_links);
			if ($result > 0) {
				$data = array('success' => "Additional Form Data Updated");
				// $this->session->set_flashdata('success_response', $data['success']);
				redirect('/establishments/'.$form_type.'/'.$est_id, 'refresh');
			} else {
				redirect('/establishments/'.$form_type.'/'.$est_id, 'refresh');
			}
		}
	}

	// assigned inspector
	public function updateinspector(){
		$inspector_id = $this->input->post('inspector_id');
		$establishment_id = $this->input->post('establishment_id');

		$data = array(
			'inspector_id' 		=> $inspector_id,
			'establishment_id'	=> $establishment_id
		);

		$result = $this->establishment_model->updateinspector($data);
		if($result) {
			redirect(base_url().'establishments/view/'.$establishment_id, 'refresh');
		}
	}

	// remove later
	// public function save_psic(){
	// 	$psic_arr = [];
	// 	$all_psic = $this->establishment_model->all_psic();
	// 	foreach ($all_psic as $item) {
	// 		// print_r($item->psic_code);
	// 		// exit();
	// 		if(!in_array($item->psic_code,$psic_arr)) {
	// 			echo '1';
	// 			$this->establishment_model->save_psic(array($item->psic_code));
	// 			$psic_arr[] = $item->psic_code;
	// 		} else {
	// 			echo '2';
	// 		}
	// 	}
	// }
}
