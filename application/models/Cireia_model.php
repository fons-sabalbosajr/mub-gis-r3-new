<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Cireia_model extends CI_Model {
    const __TABLE_CIR = 'cir_eia';
	const __TABLE_PERMITS_SUMMARY = 'cir_eia_permits';
	const __TABLE_REQUIREMENTS = 'cir_eia_requirements';
	const __TABLE_SUMMARY_COMPLIANCE = 'cir_eia_compliance';
	const __TABLE_COMPLIANCE_ECC = 'cir_eia_compliance_ecc';
    const __TABLE_PERMITS = 'permits';
    const __TABLE_ENVIRONTMENTAL = 'environmental_law';

	/*
	*  START API
	*/
	public function getcireia($data) {
		$tbl_name = self::__TABLE_CIR;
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
					ps.id,
					e.law,
					p.permits,
					ps.permit_name,
					ps.date_issue,
					ps.expiry_date
				FROM $tbl_name ps
				LEFT JOIN $tbl_permits p ON p.id = ps.permit_id
				LEFT JOIN $tbl_environmental e ON e.id = p.environmental_law_id
            	WHERE ps.cir_eia_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

    public function gettypes($data) {
		$tbl_name = self::__TABLE_TYPES;
		$sql = "SELECT
                    e.id as types_id,
					e.waste_generating,
                    e.type_hazwaste,
                    e.quantity,
                    e.unit,
                    e.date_updated,
                    e.date_created
				FROM $tbl_name e
            	WHERE e.cir_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function getcompliance($data) {
		$tbl_name = self::__TABLE_SUMMARY_COMPLIANCE;
		$sql = "SELECT
					c.id,
					c.table_content
				FROM $tbl_name c
            	WHERE c.cir_eia_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

    public function getcomplianceecc($data) {
		$tbl_name = self::__TABLE_COMPLIANCE_ECC;
		$sql = "SELECT
					c.*
				FROM $tbl_name c
            	WHERE c.cir_eia_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

    public function getrequirement($data) {
		$tbl_name = self::__TABLE_REQUIREMENTS;
        $tbl_environmental = self::__TABLE_ENVIRONTMENTAL;
		$sql = "SELECT
					e.law,
					r.section,
					r.requirements
				FROM $tbl_name r
				LEFT JOIN $tbl_environmental e on e.id = r.law_id
            	WHERE r.id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function addcireia($data) { 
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
			`other_observations`,
			`attachements`,
			`remarks`,
			`documents_reviewed`,
			`status`,
			`history_logs`,
            `date_created`
        ) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $this->db->query($sql, $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }

    public function addpermitsummary($data) { 
        $tbl_name = self::__TABLE_PERMITS_SUMMARY;
		$sql = "INSERT INTO `$tbl_name`
        (
			`cir_eia_id`,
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
    
	public function addsummarycompliance($data) { 
        $tbl_name = self::__TABLE_SUMMARY_COMPLIANCE;
		$sql = "INSERT INTO `$tbl_name`
        (
			`cir_eia_id`,
            `table_content`,
            `date_created`
        ) VALUES(?, ?, NOW())";
        $this->db->query($sql, $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    
    public function addcomplianceecc($data) { 
        $tbl_name = self::__TABLE_COMPLIANCE_ECC;
		$sql = "INSERT INTO `$tbl_name`
        (
			`cir_eia_id`,
            `table_content`,
            `date_created`
        ) VALUES(?, ?, NOW())";
        $this->db->query($sql, $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }

    public function updatecireia($data) { 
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
    public function updatepermitsummary($data) { 
        $tbl_name = self::__TABLE_PERMITS_SUMMARY;
		$sql = "UPDATE `$tbl_name`
			SET `permit_id = ?`,
				`permit_name = ?`,
				`date_issue = ?`,
				`expiry_date = ?`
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

	public function updatesummarycompliance($data) { 
        $tbl_name = self::__TABLE_SUMMARY_COMPLIANCE;
		$sql = "UPDATE `$tbl_name`
			SET `cir_eia_id` = ?, 
                `table_content` = ?,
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

    public function updatecomplianceecc($data) { 
        $tbl_name = self::__TABLE_COMPLIANCE_ECC;
		$sql = "UPDATE `$tbl_name`
			SET `cir_eia_id` = ?, 
                `table_content` = ?,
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