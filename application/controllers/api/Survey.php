<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header("Access-Control-Allow-Origin: *");

require './application/libraries/REST_Controller.php';
use Restserver\Libraries\REST_Controller;

class Survey extends Rest_Controller {

	public function index_get() {
		$data = array(
				'status' => 'error',
				'description' => 'request not available'
			);

		$this->response($data);
	}

    public function test_get() {
        $test = array();
        $test['raw_material'][] = (object)array(
            "quantity" => "40 m3/day",
            "description" => "Dry Sludge"
        );
        $test['finished_product'][] =  (object) array(
            "quantity" => "10 m3/day",
            "description" => "Treated Dry Sludge"
        );
        $json = '{"raw_material":[{"quantity":"40 m3\/day","description":"Dry Sludge"}],"finished_product":[{"quantity":"10 m3\/day","description":"Treated Dry Sludge"}]}';
        $result = json_decode($json);
        echo "<pre>";
        print_r($result);
        $this->response($test);
    }

	public function getsurvey_post() {
		$data = array(
			'establishment_id' => $this->post('establishment_id'),
		);
		$result = $this->survey_model->getsurvey($data);
		$this->response($result);
	}

    public function addsurvey_post() {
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
			'datetime_survey' => $this->post('datetime_survey'),
			'capitalization' => $this->post('capitalization'),
			'authorized' => $this->post('authorized'),
			'paid_up' => $this->post('paid_up'),
			'po_average_hrs_day' => $this->post('po_average_hrs_day'),
			'po_average_days_week' => $this->post('po_average_days_week'),
			'po_maximun_hrs_day' => $this->post('po_maximun_hrs_day'),
			'po_maximun_hrs_week' => $this->post('po_maximun_hrs_week'),
			'seasonal_variation' => $this->post('seasonal_variation'),
			'plant_empolyees_regular' => $this->post('plant_empolyees_regular'),
			'plant_empolyees_contcasual' => $this->post('plant_empolyees_contcasual'),
			'plant_empolyees_others' => $this->post('plant_empolyees_others'),
			'primary_lua_areas' => $this->post('primary_lua_areas'),
			'source_water_supply' => $this->post('source_water_supply'),
			'source_wastewater' => $this->post('source_wastewater'),
			'points_discharge' => $this->post('points_discharge'),
			'name_receiveing_body_water' => $this->post('name_receiveing_body_water'),
			'production_info_capacity' => $this->post('production_info_capacity'),
			'process_flow' => $this->post('process_flow'),
			'process_description' => $this->post('process_description'),
			'mass_balance' => $this->post('mass_balance'),
			'findings_observations' => $this->post('findings_observations'),
			'remarks_recommendations' => $this->post('remarks_recommendations'),
			'status' => 'saved',
			'user_id'	=> $this->post('user_id'),
			'history_logs' =>  json_encode($history_log)
		);
		$result = $this->survey_model->addsurvey($data);
		$this->response($result);
	}

    public function updatesurvey_post() {
		$data = array(
			'establishment_id' => $this->post('establishment_id'),
            'department' => $this->post('department'),
            'app_law_PD_1586' => $this->post('app_law_PD_1586'),
			'app_law_RA_6969' => $this->post('app_law_RA_6969'),
			'app_law_RA_8749' => $this->post('app_law_RA_8749'),
			'app_law_RA_9275' => $this->post('app_law_RA_9275'),
			'app_law_RA_9003' => $this->post('app_law_RA_9003'),
			'datetime_survey' => $this->post('datetime_survey'),
			'capitalization' => $this->post('capitalization'),
			'authorized' => $this->post('authorized'),
			'paid_up' => $this->post('paid_up'),
			'po_average_hrs_day' => $this->post('po_average_hrs_day'),
			'po_average_days_week' => $this->post('po_average_days_week'),
			'po_maximun_hrs_day' => $this->post('po_maximun_hrs_day'),
			'po_maximun_hrs_week' => $this->post('po_maximun_hrs_week'),
			'seasonal_variation' => $this->post('seasonal_variation'),
			'plant_empolyees_regular' => $this->post('plant_empolyees_regular'),
			'plant_empolyees_contcasual' => $this->post('plant_empolyees_contcasual'),
			'plant_empolyees_others' => $this->post('plant_empolyees_others'),
			'primary_lua_areas' => $this->post('primary_lua_areas'),
			'source_water_supply' => $this->post('source_water_supply'),
			'source_wastewater' => $this->post('source_wastewater'),
			'points_discharge' => $this->post('points_discharge'),
			'name_receiveing_body_water' => $this->post('name_receiveing_body_water'),
			'production_info_capacity' => $this->post('production_info_capacity'),
			'process_flow' => $this->post('process_flow'),
			'process_description' => $this->post('process_description'),
			'mass_balance' => $this->post('mass_balance'),
			'findings_observations' => $this->post('findings_observations'),
			'remarks_recommendations' => $this->post('remarks_recommendations'),
            'survey_id' => $this->post('survey_id')
		);
		$result = $this->survey_model->updatesurvey($data);
		$this->response($result);
	}
	
	public function jsonaddsurvey_post(){
		$data = array(
			'establishment_id' => $this->post('establishment_id'),
            'department' => $this->post('department'),
            'app_law_PD_1586' => $this->post('app_law_PD_1586'),
			'app_law_RA_6969' => $this->post('app_law_RA_6969'),
			'app_law_RA_8749' => $this->post('app_law_RA_8749'),
			'app_law_RA_9275' => $this->post('app_law_RA_9275'),
			'app_law_RA_9003' => $this->post('app_law_RA_9003'),
			'datetime_survey' => $this->post('datetime_survey'),
			'capitalization' => $this->post('capitalization'),
			'authorized' => $this->post('authorized'),
			'paid_up' => $this->post('paid_up'),
			'po_average_hrs_day' => $this->post('po_average_hrs_day'),
			'po_average_days_week' => $this->post('po_average_days_week'),
			'po_maximun_hrs_day' => $this->post('po_maximun_hrs_day'),
			'po_maximun_hrs_week' => $this->post('po_maximun_hrs_week'),
			'seasonal_variation' => $this->post('seasonal_variation'),
			'plant_empolyees_regular' => $this->post('plant_empolyees_regular'),
			'plant_empolyees_contcasual' => $this->post('plant_empolyees_contcasual'),
			'plant_empolyees_others' => $this->post('plant_empolyees_others'),
			'primary_lua_areas' => $this->post('primary_lua_areas'),
			'source_water_supply' => $this->post('source_water_supply'),
			'source_wastewater' => $this->post('source_wastewater'),
			'points_discharge' => $this->post('points_discharge'),
			'name_receiveing_body_water' => $this->post('name_receiveing_body_water'),
			'production_info_capacity' => $this->post('production_info_capacity'),
			'process_flow' => $this->post('process_flow'),
			'process_description' => $this->post('process_description'),
			'mass_balance' => $this->post('mass_balance'),
			'findings_observations' => $this->post('findings_observations'),
			'remarks_recommendations' => $this->post('remarks_recommendations'),
			'status' => 'pending',
            'inspector_approved' => 'pending'
		);

		echo json_encode($data);
	}
}
