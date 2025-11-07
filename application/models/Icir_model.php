<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Icir_model extends CI_Model {
	const __TABLE_ESTABLISHMENT = 'establishment';
    const __TABLE_ICIR = 'icir';
	const __TABLE_PERMITS_SUMMARY = 'icir_permits';
	const __TABLE_SUMMARY_COMPLIANCE = 'icir_summary_compliance';
	const __TABLE_CITATION = 'sc_citation';
	const __TABLE_CITATION_CONDITION = 'sc_citation_condition';
	const __TABLE_REQUIREMENTS = 'sc_requirements';
    const __TABLE_ENVIRONTMENTAL = 'environmental_law';
    const __TABLE_PERMITS = 'permits';

	/*
	*  START API
	*/ 

	public function getlists($per_page=null, $start=null) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$sql = "SELECT
				e.establishment_id ,
				e.name,
                p.province,
                m.municipality,
                e.barangay,
                e.status,
                e.date_created
			FROM $tbl_name e
			LEFT JOIN province p ON p.id = e.province
			LEFT JOIN municipality m ON m.id = e.municipality
            ORDER BY e.name ASC LIMIT $per_page OFFSET $start";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function geticir($data) {
		$tbl_name = self::__TABLE_ICIR;
		$sql = "SELECT
					i.*
				FROM $tbl_name i
            	WHERE establishment_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function getpermitsummary($data) {
		$tbl_name = self::__TABLE_PERMITS_SUMMARY;
		$tbl_environmental = self::__TABLE_ENVIRONTMENTAL;
		$tbl_permits = self::__TABLE_PERMITS;
		$sql = "SELECT
					ps.id as icir_permit_id,
					e.law,
					p.id as permit_id,
					p.permits,
					ps.permit_name,
					ps.date_issue,
					ps.expiry_date
				FROM $tbl_name ps
				LEFT JOIN $tbl_permits p ON p.id = ps.permit_id
				LEFT JOIN $tbl_environmental e ON e.id = p.environmental_law_id
            	WHERE ps.icir_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function getsummarycompliance($data) {
		$tbl_name = self::__TABLE_SUMMARY_COMPLIANCE;
		$sql = "SELECT
					c.*
				FROM $tbl_name c
            	WHERE c.icir_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function addicir($data) { 
        $tbl_name = self::__TABLE_ICIR;
		$sql = "INSERT INTO `$tbl_name`
        (
			`establishment_id`,
			`department`,
            `app_law_PD_1586`,
            `app_law_RA_6969`,
            `app_law_RA_8749`,
            `app_law_RA_9275`,
            `app_law_RA_9003`,
            `date_inspection`,
            `poi_verify_accuracy`,
            `poi_verify_pmpin_app`,
            `poi_verify_waste_id_reg`,
            `poi_verify_waste_transport_reg`,
            `poi_verify_waste_tsd_reg`,
            `poi_verify_operate`,
            `poi_verify_dis_permit`,
            `poi_verify_others`,
            `poi_verify_others_name`,
            `poi_determine_comp_stat`,
            `poi_investigate_comm_comp`,
            `poi_status_vol_commt`,
            `poi_status_industrial_ecowatch`,
            `poi_status_pepp`,
			`poi_status_pab`,
            `poi_status_others`,
			`poi_status_others_name`,
            `poi_ncp`,
            `poi_position`,
            `poi_others`,
            `poi_others_name`,
            `fo_impact`,
			`fo_impact_details`,
            `fo_chemicals`,
            `fo_chemicals_details`,
            `fo_hazardous_waste`,
            `fo_hazardous_waste_details`,
            `fo_air_quality`,
            `fo_air_quality_details`,
            `fo_water_quality`,
            `fo_water_quality_details`,
            `fo_solid_waste`,
            `fo_solid_waste_details`,
            `fo_commitment`,
            `fo_commitment_details`,
            `remarks`,
			`refusal_entry`,
            `recommendations`,
            `attachements`,
			`status`,
			`inspector_id`,
			`history_logs`,
            `date_created`
        ) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $this->db->query($sql, $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }

    public function updateicir($data) { 
        $tbl_name = self::__TABLE_ICIR;
		$sql = "UPDATE `$tbl_name`
			SET `establishment_id` = ?,
				`department` = ?,
				`app_law_PD_1586` = ?,
				`app_law_RA_6969` = ?,
				`app_law_RA_8749` = ?,
				`app_law_RA_9275` = ?,
				`app_law_RA_9003` = ?,
				`date_inspection` = ?,
				`poi_verify_accuracy` = ?,
				`poi_verify_pmpin_app` = ?,
				`poi_verify_waste_id_reg` = ?,
				`poi_verify_waste_transport_reg` = ?,
				`poi_verify_waste_tsd_reg` = ?,
				`poi_verify_operate` = ?,
				`poi_verify_dis_permit` = ?,
				`poi_verify_others` = ?,
				`poi_verify_others_name` = ?,
				`poi_determine_comp_stat` = ?,
				`poi_investigate_comm_comp` = ?,
				`poi_status_vol_commt` = ?,
				`poi_status_industrial_ecowatch` = ?,
				`poi_status_pepp` = ?,
				`poi_status_pab` = ?,
				`poi_status_others` = ?,
				`poi_status_others_name` = ?,
				`poi_ncp` = ?,
				`poi_position` = ?,
				`poi_others` = ?,
				`poi_others_name` = ?,
				`fo_impact` = ?,
				`fo_impact_details` = ?,
				`fo_chemicals` = ?,
				`fo_chemicals_details` = ?,
				`fo_hazardous_waste` = ?,
				`fo_hazardous_waste_details` = ?,
				`fo_air_quality` = ?,
				`fo_air_quality_details` = ?,
				`fo_water_quality` = ?,
				`fo_water_quality_details` = ?,
				`fo_solid_waste` = ?,
				`fo_solid_waste_details` = ?,
				`fo_commitment` = ?,
				`fo_commitment_details` = ?,
				`remarks` = ?,
				`refusal_entry` = ?,
				`recommendations` = ?,
				`attachements` = ?,
				`date_updated` = NOW()
			WHERE `icir_id` = ?";
		$this->db->query($sql, $data);
		$affected_rows = $this->db->affected_rows();
		$action = 'update';
		$result = array(
				'action' => $action,
				'affected_rows' => $affected_rows
			);
		return $result;
    }

	public function addpermitsummary($data) { 
        $tbl_name = self::__TABLE_PERMITS_SUMMARY;
		$sql = "INSERT INTO `$tbl_name`
        (
			`icir_id`,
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
			SET `permit_id` = ?,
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

	public function addsummarycompliance($data) { 
        $tbl_name = self::__TABLE_SUMMARY_COMPLIANCE;
		$sql = "INSERT INTO `$tbl_name`
        (
			`icir_id`,
            `table_content`,
			`remarks_quarter`,
			`ra6969_registration`,
			`ra6969_amount`,
			`ra6969_permittransport_refno`,
			`ra6969_registrationtransport_name`,
			`ra6969_registrationtransport_refno`,
			`ra6969_registrationtreaters_name`,
			`ra6969_registrationtreaters_refno`,
			`ra6969_manifestsystem_refno`,
			`ra6969_certtreament_refno`,
			`ra8749_cga_conducted`,
			`ra9275_dischargepermit_point`,
			`ra9275_dischargepermit_volume`,
			`ra9275_dischargepermit_loading`,
			`ra9275_nodischargepermit`,
			`ra9275_septage_provider`,
			`ra9275_septage_order`,
			`ra9275_septage_date`,
			`ra9275_septage_volume`,
			`ra9275_watersupply_provided`,
			`ra9275_watersupply_provided_wd`,
			`ra9275_watersupply_consumption`,
			`ra9003_segregation_amount`,
			`ra9003_segregation_collected`,
			`ra9003_segregation_collected_contractor`,
			`ra9003_segregation_collected_amount`,
			`ra9003_segregation_facility_amount`,
			`ra9003_disposal_amount`,
			`smreport_quarter_lastsubmit`,
			`smreport_quarter_failedsubmit`,
			`smreport_submission_semiannual`,
            `date_created`
        ) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $this->db->query($sql, $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }

	public function updatesummarycompliance($data) { 
        $tbl_name = self::__TABLE_SUMMARY_COMPLIANCE;
		$sql = "UPDATE `$tbl_name`
			SET `icir_id` = ?,
				`table_content` = ?,
				`remarks_quarter` = ?,
				`ra6969_registration` = ?,
				`ra6969_amount` = ?,
				`ra6969_permittransport_refno` = ?,
				`ra6969_registrationtransport_name` = ?,
				`ra6969_registrationtransport_refno` = ?,
				`ra6969_registrationtreaters_name` = ?,
				`ra6969_registrationtreaters_refno` = ?,
				`ra6969_manifestsystem_refno` = ?,
				`ra6969_certtreament_refno` = ?,
				`ra8749_cga_conducted` = ?,
				`ra9275_dischargepermit_point` = ?,
				`ra9275_dischargepermit_volume` = ?,
				`ra9275_dischargepermit_loading` = ?,
				`ra9275_nodischargepermit` = ?,
				`ra9275_septage_provider` = ?,
				`ra9275_septage_order` = ?,
				`ra9275_septage_date` = ?,
				`ra9275_septage_volume` = ?,
				`ra9275_watersupply_provided` = ?,
				`ra9275_watersupply_provided_wd` = ?,
				`ra9275_watersupply_consumption` = ?,
				`ra9003_segregation_amount` = ?,
				`ra9003_segregation_collected` = ?,
				`ra9003_segregation_collected_contractor` = ?,
				`ra9003_segregation_collected_amount` = ?,
				`ra9003_segregation_facility_amount` = ?,
				`ra9003_disposal_amount` = ?,
				`smreport_quarter_lastsubmit` = ?,
				`smreport_quarter_failedsubmit` = ?,
				`smreport_submission_semiannual` = ?,
				`date_updated` = NOW()
			WHERE `id` = ?";
        $this->db->query($sql, $data);
        $affected_rows = $this->db->affected_rows();
		$action = 'update';
		$result = array(
				'action' => $action,
				'affected_rows' => $affected_rows
			);
        return $result;
    }

	public function getsummary() {
        $tbl_environmental = self::__TABLE_ENVIRONTMENTAL;
        $tbl_citation = self::__TABLE_CITATION;
		$tbl_requirements = self::__TABLE_REQUIREMENTS;
		$sql = "SELECT
                c.id as citation_id,
                c.citation,
                e.id as environmental_law_id,
                e.law,
                r.id as requirements_id,
				r.requirements
			FROM $tbl_requirements r
            LEFT JOIN $tbl_citation c on r.citation_id = c.id
            LEFT JOIN $tbl_environmental e on c.environmental_law_id = e.id";
		$query = $this->db->query($sql);
		return $query->result();	
	}

    public function getcitation() {
        $tbl_name = self::__TABLE_CITATION;
        $tbl_environmental = self::__TABLE_ENVIRONTMENTAL;
		$sql = "SELECT
                c.id as citation_id,
                c.citation,
                c.environmental_law_id,
				e.law
			FROM $tbl_name c
            LEFT JOIN $tbl_environmental e on c.environmental_law_id = e.id";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getcitationcondition() {
		$tbl_name = self::__TABLE_CITATION_CONDITION;
		$sql = "SELECT
                cc.id as condition_id,
                cc.condition_no,
                cc.condition_name
			FROM $tbl_name cc";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getlaw() {
        $tbl_name = self::__TABLE_ENVIRONTMENTAL;
		$sql = "SELECT
                e.id,
				e.law
			FROM $tbl_name e";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getpermits() {
        $tbl_name = self::__TABLE_PERMITS;
        $tbl_environmental = self::__TABLE_ENVIRONTMENTAL;
		$sql = "SELECT
                p.id as permit_id,
                p.permits as permit_name,
                p.environmental_law_id,
				e.law as law_name
			FROM $tbl_name p
            LEFT JOIN $tbl_environmental e on p.environmental_law_id = e.id";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getcondition($data) {
		$tbl_name = self::__TABLE_CITATION_CONDITION;
		$sql = "SELECT
                cc.condition_no
			FROM $tbl_name cc
			WHERE cc.id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function getrequirement($data) {
		$tbl_name = self::__TABLE_REQUIREMENTS;
        $tbl_citation = self::__TABLE_CITATION;
		$tbl_citation_condition = self::__TABLE_CITATION_CONDITION;
        $tbl_environmental = self::__TABLE_ENVIRONTMENTAL;
		$sql = "SELECT
					e.law,
					c.citation,
					r.requirements
				FROM $tbl_name r
				LEFT JOIN $tbl_citation c on c.id = r.citation_id
				LEFT JOIN $tbl_environmental e on e.id = c.environmental_law_id
            	WHERE r.id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

    /*
	*  END API
	*/ 	
	
	// Dashboard
	public function total_icir($province, $municipality, $district, $nb_subtype, $applicable_law) {
		$tbl_name = self::__TABLE_ICIR;
		$establishment = self::__TABLE_ESTABLISHMENT;
		$sql = "";
		$sql .= "SELECT 
                COUNT(*) as total
			FROM $tbl_name i
			LEFT JOIN $establishment e ON e.establishment_id = i.establishment_id
			WHERE i.establishment_id != 0";
		if($province) {
			$sql .= " AND e.province = $province";
		}
		if($municipality) {
			$sql .= " AND e.municipality = $municipality";
		}
		if($district) {
			$sql .= " AND e.district = '$district'";
		}
		if($nb_subtype) {
			$sql .= " AND e.nature_business = $nb_subtype";
		}
		if($applicable_law) {
			$sql .= " AND i.".$applicable_law." = 1";
		}
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function total_expired_permits() {
		$tbl_establishment = self::__TABLE_ESTABLISHMENT;
		$tbl_icir = self::__TABLE_ICIR;
		$tbl_icir_permits = self::__TABLE_PERMITS_SUMMARY;
		$sql = "SELECT 
				COUNT(id) as total
			FROM $tbl_establishment e
			LEFT JOIN $tbl_icir i ON i.establishment_id = e.establishment_id
			LEFT JOIN $tbl_icir_permits p ON p.icir_id  = i.icir_id
			WHERE p.expiry_date IS NOT NULL
			GROUP BY e.establishment_id";
		$query = $this->db->query($sql);
		return $query->result();
	}

}