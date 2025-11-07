<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Survey_model extends CI_Model {
	const __TABLE_ESTABLISHMENT = 'establishment';
    const __TABLE_ICIR = 'icir';
    const __TABLE_SURVEY = 'survey';
    const __TABLE_ENVIRONTMENTAL = 'environmental_law';
    const __TABLE_PERMITS = 'permits';

	/*
	*  START API
	*/ 
	public function getsurvey($data) {
		$tbl_name = self::__TABLE_SURVEY;
		$sql = "SELECT
					s.*
				FROM $tbl_name s
            	WHERE s.establishment_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

    public function addsurvey($data) { 
        $tbl_name = self::__TABLE_SURVEY;
		$sql = "INSERT INTO `$tbl_name`
        (
			`establishment_id`,
            `department`,
            `app_law_PD_1586`,
            `app_law_RA_6969`,
            `app_law_RA_8749`,
            `app_law_RA_9275`,
            `app_law_RA_9003`,
            `datetime_survey`,
            `capitalization`,
            `authorized`,
            `paid_up`,
            `po_average_hrs_day`,
            `po_average_days_week`,
            `po_maximun_hrs_day`,
            `po_maximun_hrs_week`,
            `seasonal_variation`,
            `plant_empolyees_regular`,
            `plant_empolyees_contcasual`,
            `plant_empolyees_others`,
            `primary_lua_areas`,
            `source_water_supply`,
            `source_wastewater`,
            `points_discharge`,
            `name_receiveing_body_water`,
            `production_info_capacity`,
            `process_flow`,
            `process_description`,
            `mass_balance`,
            `findings_observations`,
            `remarks_recommendations`,
            `status`,
            `inspector_id`,
            `history_logs`,
            `date_created`
        ) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $this->db->query($sql, $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }

    public function updatesurvey($data) { 
        $tbl_name = self::__TABLE_SURVEY;
		$sql = "UPDATE `$tbl_name`
			SET `establishment_id` = ?,
                `department` = ?,
                `app_law_PD_1586` = ?,
                `app_law_RA_6969` = ?,
                `app_law_RA_8749` = ?,
                `app_law_RA_9275` = ?,
                `app_law_RA_9003` = ?,
                `datetime_survey` = ?,
                `capitalization` = ?,
                `authorized` = ?,
                `paid_up` = ?,
                `po_average_hrs_day` = ?,
                `po_average_days_week` = ?,
                `po_maximun_hrs_day` = ?,
                `po_maximun_hrs_week` = ?,
                `seasonal_variation` = ?,
                `plant_empolyees_regular` = ?,
                `plant_empolyees_contcasual` = ?,
                `plant_empolyees_others` = ?,
                `primary_lua_areas` = ?,
                `source_water_supply` = ?,
                `source_wastewater` = ?,
                `points_discharge` = ?,
                `name_receiveing_body_water` = ?,
                `production_info_capacity` = ?,
                `process_flow` = ?,
                `process_description` = ?,
                `mass_balance` = ?,
                `findings_observations` = ?,
                `remarks_recommendations` = ?,
				`date_updated` = NOW()
			WHERE `survey_id` = ?";
		$this->db->query($sql, $data);
		$affected_rows = $this->db->affected_rows();
		$action = 'update';
		$result = array(
				'action' => $action,
				'affected_rows' => $affected_rows
			);
		return $result;
    }
    /*
	*  END API
	*/ 
}