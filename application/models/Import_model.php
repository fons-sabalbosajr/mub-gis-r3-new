<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Import_model extends CI_Model {
	const __NB_SPEC_SUBTYPE = 'nature_business_spec_subtype';
	const __NB_SUBTYPE = 'nature_business_subtype';
    const __NB_TYPE = 'nature_business_type';
    const __TABLE_ESTABLISHMENT = 'establishment';
    const __TABLE_PROVINCE = 'province';
    const __TABLE_MUNICIPALITY = 'municipality';
    const __TABLE_PSIC = 'psic';
    const __TABLE_DEPARTMENT = 'users_department';
	
	public function get_nb_subtype_id($data) {
		$tbl_name = self::__NB_SUBTYPE;
		$sql = "SELECT 
                id
			FROM $tbl_name
            WHERE subtype_code = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

    public function save_nb($data) { 
        $tbl_name = self::__NB_SPEC_SUBTYPE;
		$sql = "INSERT INTO `$tbl_name`
        (
			`type_id`,
            `subtype_id`,
            `specific_subtype_code`,
            `specific_subtype`,
            `date_created`
        ) VALUES(?, ?, ?, ?, NOW())";
        $this->db->query($sql, $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }

	public function add_establishment($data) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$sql = '';
		$sql .= "INSERT INTO `$tbl_name`
            (	
                `name`,
				`province`,
				`municipality`,
				`department_id`,
				`date_created`
            ) VALUES( ?, ?, ?, ?, NOW() )";
		$this->db->query($sql, $data);
		$result_id = $this->db->insert_id();
		return $result_id;
	}

    public function add_establishment_new($data) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$sql = '';
		$sql .= "INSERT INTO `$tbl_name`
            (	
                `name`,
				`province`,
				`municipality`,
				`barangay`,
				`nature_business`,
				`department_id`,
				`assigned_inspector_id`,
				`date_created`
            ) VALUES( ?, ?, ?, ?, ?, ?, ?, NOW() )";
		$this->db->query($sql, $data);
		$result_id = $this->db->insert_id();
		return $result_id;
	}

    public function get_province_id($province) {
		$tbl_name = self::__TABLE_PROVINCE;
		$sql = "SELECT 
                p.id
			FROM $tbl_name p
			WHERE p.province LIKE '%$province%'
            LIMIT 1";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_department_id($department) {
		$tbl_name = self::__TABLE_DEPARTMENT;
		$sql = "SELECT 
                d.department_id
			FROM $tbl_name d
			WHERE d.department_name LIKE '%$department%'
            LIMIT 1";
		$query = $this->db->query($sql);
		return $query->result();
	}

    public function get_municipality_id($municipality) {
		$tbl_name = self::__TABLE_MUNICIPALITY;
		$sql = "SELECT
                m.id
			FROM $tbl_name m
			WHERE m.municipality LIKE '%$municipality%'
            LIMIT 1";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function add_psic($data) {
		$tbl_name = self::__TABLE_PSIC;
		$sql = '';
		$sql .= "INSERT INTO `$tbl_name`
            (	
                `psic_code`,
				`industry_category`,
				`date_created`
            ) VALUES( ?, ?, NOW() )";
		$this->db->query($sql, $data);
		$result_id = $this->db->insert_id();
		return $result_id;
	}

	
}