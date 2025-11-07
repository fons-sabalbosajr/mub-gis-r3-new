<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Cirwqm_model extends CI_Model {
	const __TABLE_ESTABLISHMENT = 'establishment';
    const __TABLE_CIR = 'cir_wqm';
	const __TABLE_PERMITS_SUMMARY = 'cir_wqm_permits';
    const __TABLE_ENVIRONTMENTAL = 'environmental_law';
    const __TABLE_PERMITS = 'permits';

	/*
	*  START API
	*/ 

	public function getcirwqm($data) {
		$tbl_name = self::__TABLE_CIR;
		$sql = "SELECT
					i.*
				FROM $tbl_name i
            	WHERE establishment_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function addcirwqm($data) { 
        $tbl_name = self::__TABLE_CIR;
		$sql = "INSERT INTO `$tbl_name`
        (
			`establishment_id`,
			`date_inspection`,
			`poi_verify_accuracy`,
			`poi_verify_pmpin_app`,
			`poi_verify_pmpin_app_status`,
			`poi_verify_waste_id_reg`,
			`poi_verify_waste_id_reg_status`,
			`poi_verify_waste_transport_reg`,
			`poi_verify_waste_transport_reg_status`,
			`poi_verify_waste_tsd_reg`,
			`poi_verify_waste_tsd_reg_status`,
			`poi_verify_operate`,
			`poi_verify_operate_status`,
			`poi_verify_dis_permit`,
			`poi_verify_dis_permit_status`,
			`poi_verify_others`,
			`poi_verify_others_name`,
			`poi_verify_others_status`,
			`poi_determine_comp_stat`,
			`poi_investigate_comm_comp`,
			`poi_status_vol_commt`,
			`poi_status_industrial_ecowatch`,
			`poi_status_pepp`,
			`poi_status_pab`,
			`poi_status_others`,
			`poi_status_others_name`,
			`poi_others`,
			`poi_others_name`,
			`poi_ncp`,
			`poi_position`,
			`water_sources`,
			`wastewater_sources`,
			`quality_abstracted`,
			`have_wwtp`,
			`wwtp_type`,
			`wwtp_installed_date`,
			`wwtp_capacity`,
			`wwtp_cost`,
			`wwtp_annual_cost`,
			`wwtp_discharge_location`,
			`wwtp_device_used`,
			`wwtp_device_used_others`,
			`wwtp_fr_influent`, 
			`wwtp_fr_effluent`,
			`wwtp_fr_others`,
			`components_primary`,
			`components_biological`,
			`components_chemical`,
			`components_others`,
			`wwtp_condition`,
			`wwtp_under_construction`,
			`condition_reported`,
			`system_under_construction`,
			`system_estimated_date`,
			`system_treatment`,
			`no1_sampling_station`,
			`no1_sampling_time`,
			`no1_sample_type`,
			`no1_result_analysis`,
			`no2_sampling_station`,
			`no2_sampling_time`,
			`no2_sample_type`,
			`no2_result_analysis`,
			`info_date_sampling`,
			`info_sampling_station`,
			`info_sampling_time`,
			`info_sample_type`,
			`info_result_analysis`,
			`summary_findings`,
			`other_observations`,
			`attachements`,
			`remarks`,
			`documents_reviewed`,
			`status`,
			`history_logs`,
            `date_created`
        ) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $this->db->query($sql, $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }

	public function updatecirwqm($data) { 
        $tbl_name = self::__TABLE_CIR;
		$sql = "UPDATE `$tbl_name`
			SET `establishment_id` = ?,
				`date_inspection` = ?,
				`poi_verify_accuracy` = ?,
				`poi_verify_pmpin_app` = ?,
				`poi_verify_pmpin_app_status` = ?,
				`poi_verify_waste_id_reg` = ?,
				`poi_verify_waste_id_reg_status` = ?,
				`poi_verify_waste_transport_reg` = ?,
				`poi_verify_waste_transport_reg_status` = ?,
				`poi_verify_waste_tsd_reg` = ?,
				`poi_verify_waste_tsd_reg_status` = ?,
				`poi_verify_operate` = ?,
				`poi_verify_operate_status` = ?,
				`poi_verify_dis_permit` = ?,
				`poi_verify_dis_permit_status` = ?,
				`poi_verify_others` = ?,
				`poi_verify_others_name` = ?,
				`poi_verify_others_status` = ?,
				`poi_determine_comp_stat` = ?,
				`poi_investigate_comm_comp` = ?,
				`poi_status_vol_commt` = ?,
				`poi_status_industrial_ecowatch` = ?,
				`poi_status_pepp` = ?,
				`poi_status_pab` = ?,
				`poi_status_others` = ?,
				`poi_status_others_name` = ?,
				`poi_others` = ?,
				`poi_others_name` = ?,
				`poi_ncp` = ?,
				`poi_position` = ?,
				`water_sources` = ?,
				`wastewater_sources` = ?,
				`quality_abstracted` = ?,
				`have_wwtp` = ?,
				`wwtp_type` = ?,
				`wwtp_installed_date` = ?,
				`wwtp_capacity` = ?,
				`wwtp_cost` = ?,
				`wwtp_annual_cost` = ?,
				`wwtp_discharge_location` = ?,
				`wwtp_device_used` = ?,
				`wwtp_device_used_others` = ?,
				`wwtp_fr_influent` = ?, 
				`wwtp_fr_effluent` = ?,
				`wwtp_fr_others` = ?,
				`components_primary` = ?,
				`components_biological` = ?,
				`components_chemical` = ?,
				`components_others` = ?,
				`wwtp_condition` = ?,
				`wwtp_under_construction` = ?,
				`condition_reported` = ?,
				`system_under_construction` = ?,
				`system_estimated_date` = ?,
				`system_treatment` = ?,
				`no1_sampling_station` = ?,
				`no1_sampling_time` = ?,
				`no1_sample_type` = ?,
				`no1_result_analysis` = ?,
				`no2_sampling_station` = ?,
				`no2_sampling_time` = ?,
				`no2_sample_type` = ?,
				`no2_result_analysis` = ?,
				`info_date_sampling` = ?,
				`info_sampling_station` = ?,
				`info_sampling_time` = ?,
				`info_sample_type` = ?,
				`info_result_analysis` = ?,
				`summary_findings` = ?,
				`other_observations` = ?,
				`attachements` = ?,
				`remarks` = ?,
				`documents_reviewed` = ?,
				`date_updated` = NOW()
			WHERE `cir_id` = ?";
		$this->db->query($sql, $data);
		$affected_rows = $this->db->affected_rows();
		$action = 'update';
		$result = array(
				'action' => $action,
				'affected_rows' => $affected_rows
			);
		return $result;
    }

	public function getpermitsummary($data) {
		$tbl_name = self::__TABLE_PERMITS_SUMMARY;
		$tbl_environmental = self::__TABLE_ENVIRONTMENTAL;
		$tbl_permits = self::__TABLE_PERMITS;
		$sql = "SELECT
					ps.id,
					e.law,
					p.permits,
					ps.permit_name,
					ps.date_issue,
					ps.expiry_date
				FROM $tbl_name ps
				LEFT JOIN $tbl_permits p ON p.id = ps.permit_id
				LEFT JOIN $tbl_environmental e ON e.id = p.environmental_law_id
            	WHERE ps.cir_wqm_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function addpermitsummary($data) { 
        $tbl_name = self::__TABLE_PERMITS_SUMMARY;
		$sql = "INSERT INTO `$tbl_name`
        (
			`cir_wqm_id`,
            `permit_id`,
            `permit_name`,
            `date_issue`,
            `expiry_date`,
            `date_created`
        ) VALUES(?, ?, ?, ?, ?, NOW())";
        $this->db->query($sql, $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }

	public function updatepermitsummary($data) { 
        $tbl_name = self::__TABLE_PERMITS_SUMMARY;
		$sql = "UPDATE `$tbl_name`
			SET `cir_wqm_id` = ?,
				`permit_id` = ?,
				`permit_name` = ?,
				`date_issue` = ?,
				`expiry_date` = ?
			WHERE `id` = ?";
        $this->db->query($sql, $data);
		$action = 'update';
		$affected_rows = $this->db->affected_rows();
		$action = 'update';
		$result = array(
				'action' => $action,
				'affected_rows' => $affected_rows
			);
		return $result;
    }

	public function delete_permit($data) {
		$tbl_name = self::__TABLE_PERMITS_SUMMARY;
		$sql = '';
		$sql = "DELETE FROM `$tbl_name`
			WHERE `id` = ? 
			LIMIT 1";
		$this->db->query($sql, $data);
		$affected_rows = $this->db->affected_rows();
		$action = 'delete';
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