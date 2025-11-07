<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {
	const __TABLE_ESTABLISHMENT = 'establishment';
	const __TABLE_ICIR = 'icir';
	const __TABLE_ESTABLISHMENT_PRODUCTS = 'establishment_products';
	const __TABLE_PROVINCE = 'province';
	const __TABLE_MUNICIPALITY = 'municipality';
	const __TABLE_NOV = 'notice_violation';
	const __NB_SPEC_SUBTYPE = 'nature_business_spec_subtype';
	const __NB_SUBTYPE = 'nature_business_subtype';
    const __NB_TYPE = 'nature_business_type';
    const __USERS_ASSIGNED_AREA = 'users_assigned_area';
    const __USERS_ASSIGNED_NB = 'users_assigned_nb';
    const __USERS_FORM_TYPE = 'form_type';
    const __USERS = 'users';
    const __USERS_DEPARTMENT = 'users_department';

	// Dashboard
	public function total_establishment($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$icir = self::__TABLE_ICIR;
		$users_assigned_area = self::__USERS_ASSIGNED_AREA;
		$users_assigned_nb = self::__USERS_ASSIGNED_NB;
		$sql = "";
		$sql .= "SELECT 
                COUNT(*) as total
			FROM $tbl_name e
			LEFT JOIN $icir i ON i.establishment_id = e.establishment_id
			WHERE e.establishment_id != 0";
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
		if($user_province) {
			if($user_position_id != 1) { // inspector
				$sql .= " AND e.province = $user_province";		
			} else {
				if($user_department == 'EMED-HAZ-AWECMES') {
					$sql .= " AND e.nature_business IN (
						SELECT `nb_specsubtype_id`
						FROM $users_assigned_nb
						WHERE `inspector_id` = $user_id
					)";
				} else if($user_department != 'Administrator') {
					$sql .= " AND e.municipality IN (
						SELECT `municipality_id`
						FROM $users_assigned_area
						WHERE `inspector_id` = $user_id
					)";
				}	
			}
		}
		$query = $this->db->query($sql);
		return $query->result();
		//return $this->db->last_query();
	}

	public function total_icir($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id) {
		$tbl_name = self::__TABLE_ICIR;
		$establishment = self::__TABLE_ESTABLISHMENT;
		$users_assigned_area = self::__USERS_ASSIGNED_AREA;
		$users_assigned_nb = self::__USERS_ASSIGNED_NB;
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
		if($user_province) {
			if($user_position_id != 1) { // inspector
				$sql .= " AND e.province = $user_province";		
			} else {
				if($user_department == 'EMED-HAZ-AWECMES') {
					$sql .= " AND e.nature_business IN (
						SELECT `nb_specsubtype_id`
						FROM $users_assigned_nb
						WHERE `inspector_id` = $user_id
					)";
				} else if($user_department != 'Administrator') {
					$sql .= " AND e.municipality IN (
						SELECT `municipality_id`
						FROM $users_assigned_area
						WHERE `inspector_id` = $user_id
					)";
				}	
			}
		}
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function total_nov($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id) {
		$tbl_name = self::__TABLE_NOV;
		$establishment = self::__TABLE_ESTABLISHMENT;
		$icir = self::__TABLE_ICIR;
		$users_assigned_area = self::__USERS_ASSIGNED_AREA;
		$users_assigned_nb = self::__USERS_ASSIGNED_NB;
		$sql = "";
		$sql .= "SELECT 
                n.nov_id
			FROM $tbl_name n
			LEFT JOIN $establishment e ON e.establishment_id = n.establishment_id
			LEFT JOIN $icir i ON i.establishment_id = n.establishment_id
			WHERE n.establishment_id != 0";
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
		if($user_province) {
			if($user_position_id != 1) { // inspector
				$sql .= " AND e.province = $user_province";		
			} else {
				if($user_department == 'EMED-HAZ-AWECMES') {
					$sql .= " AND e.nature_business IN (
						SELECT `nb_specsubtype_id`
						FROM $users_assigned_nb
						WHERE `inspector_id` = $user_id
					)";
				} else if($user_department != 'Administrator') {
					$sql .= " AND e.municipality IN (
						SELECT `municipality_id`
						FROM $users_assigned_area
						WHERE `inspector_id` = $user_id
					)";
				}	
			}
		}
		$sql .= " GROUP BY n.nov_id";
		$query = $this->db->query($sql);
		return $query->result();
		//return $this->db->last_query($sql);
	}

	public function total_nov_approved($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id) {
		$tbl_name = self::__TABLE_NOV;
		$establishment = self::__TABLE_ESTABLISHMENT;
		$icir = self::__TABLE_ICIR;
		$users_assigned_area = self::__USERS_ASSIGNED_AREA;
		$users_assigned_nb = self::__USERS_ASSIGNED_NB;
		$sql = "";
		$sql .= "SELECT 
                COUNT(*) as total
			FROM $tbl_name n
			LEFT JOIN $establishment e ON e.establishment_id = n.establishment_id
			LEFT JOIN $icir i ON i.establishment_id = n.establishment_id
			WHERE n.status_director = 'approved'";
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
		if($user_province) {
			if($user_position_id != 1) { // inspector
				$sql .= " AND e.province = $user_province";		
			} else {
				if($user_department == 'EMED-HAZ-AWECMES') {
					$sql .= " AND e.nature_business IN (
						SELECT `nb_specsubtype_id`
						FROM $users_assigned_nb
						WHERE `inspector_id` = $user_id
					)";
				} else if($user_department != 'Administrator') {
					$sql .= " AND e.municipality IN (
						SELECT `municipality_id`
						FROM $users_assigned_area
						WHERE `inspector_id` = $user_id
					)";
				}	
			}
		}
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function total_nov_pending($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id) {
		$tbl_name = self::__TABLE_NOV;
		$establishment = self::__TABLE_ESTABLISHMENT;
		$icir = self::__TABLE_ICIR;
		$tbl_name = self::__TABLE_NOV;
		$users_assigned_area = self::__USERS_ASSIGNED_AREA;
		$users_assigned_nb = self::__USERS_ASSIGNED_NB;
		$sql = "";
		$sql .= "SELECT 
                COUNT(*) as total
			FROM $tbl_name n
			LEFT JOIN $establishment e ON e.establishment_id = n.establishment_id
			LEFT JOIN $icir i ON i.establishment_id = n.establishment_id
			WHERE n.status_staff = 'pending'";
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
		if($user_province) {
			if($user_position_id != 1) { // inspector
				$sql .= " AND e.province = $user_province";		
			} else {
				if($user_department == 'EMED-HAZ-AWECMES') {
					$sql .= " AND e.nature_business IN (
						SELECT `nb_specsubtype_id`
						FROM $users_assigned_nb
						WHERE `inspector_id` = $user_id
					)";
				} else if($user_department != 'Administrator') {
					$sql .= " AND e.municipality IN (
						SELECT `municipality_id`
						FROM $users_assigned_area
						WHERE `inspector_id` = $user_id
					)";
				}	
			}
		}
		$query = $this->db->query($sql);
		return $query->result();
	}

    public function monthly_icir($month, $province, $municipality, $district, $nb_subtype, $applicable_law){
        $tbl_name = self::__TABLE_ICIR;
		$establishment = self::__TABLE_ESTABLISHMENT;
		$sql = "";
		$sql .= "SELECT 
                COUNT(*) as total
			FROM $tbl_name i
			LEFT JOIN $establishment e ON e.establishment_id = i.establishment_id
			WHERE MONTH(date_inspection) = $month";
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

    public function status_icir($status, $province, $municipality, $district, $nb_subtype, $applicable_law){
        $tbl_name = self::__TABLE_ICIR;
		$establishment = self::__TABLE_ESTABLISHMENT;
		$sql = "";
		$sql .= "SELECT 
                COUNT(*) as total
			FROM $tbl_name i
			LEFT JOIN $establishment e ON e.establishment_id = i.establishment_id
			WHERE i.`status` = '$status'";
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

    public function list_inspector(){
        $tbl_name = self::__USERS;
		$sql = "SELECT 
                u.user_id,
                u.firstname,
                u.lastname
			FROM $tbl_name u
			WHERE u.position_id = 1";
		$query = $this->db->query($sql);
		return $query->result();
    }

    public function top_inspector_target_nb($data){
        $tbl_name = self::__TABLE_ICIR;
        $users_assigned_nb = self::__USERS_ASSIGNED_NB;
        $establishment = self::__TABLE_ESTABLISHMENT;
		$sql = "SELECT 
                COUNT(*) as total
			FROM $tbl_name i
            LEFT JOIN $establishment e ON e.establishment_id = i.establishment_id
			WHERE e.nature_business IN (
				SELECT `nb_specsubtype_id`
				FROM $users_assigned_nb
				WHERE `inspector_id` = ?
			)";
		$query = $this->db->query($sql, $data);
		return $query->result();
        //return $this->db->last_query();
    }

    public function top_inspector_target_area($data){
        $tbl_name = self::__TABLE_ICIR;
        $users_assigned_area = self::__USERS_ASSIGNED_AREA;
        $establishment = self::__TABLE_ESTABLISHMENT;
		$sql = "SELECT 
                COUNT(*) as total
			FROM $tbl_name i
            LEFT JOIN $establishment e ON e.establishment_id = i.establishment_id
			WHERE e.municipality IN (
				SELECT `municipality_id`
				FROM $users_assigned_area
				WHERE `inspector_id` = ?
			)";
		$query = $this->db->query($sql, $data);
		return $query->result();
    }

    public function top_inspector_accomplishment($data){
        $tbl_name = self::__TABLE_ICIR;
        $users_assigned_area = self::__USERS_ASSIGNED_AREA;
        $establishment = self::__TABLE_ESTABLISHMENT;
		$sql = "SELECT 
                COUNT(*) as total
			FROM $tbl_name i
			WHERE i.inspector_id = ?
            AND i.status = 'approved'";
		$query = $this->db->query($sql, $data);
		return $query->result();
    }

    public function all_users($data){
        $tbl_name = self::__USERS;
        $users_department = self::__USERS_DEPARTMENT;
        $sql = "";
		$sql .= "SELECT 
                u.user_id,
                u.department_id
			FROM $tbl_name u
            LEFT JOIN $users_department ud ON ud.department_id = u.department_id
            WHERE u.department_id != 14";
        if($data == 'PEMU') {
            $sql .= " AND u.department_id = 3 
                    OR u.department_id = 4
                    OR u.department_id = 5
                    OR u.department_id = 6
                    OR u.department_id = 7
                    OR u.department_id = 8
                    OR u.department_id = 9
                    OR u.department_id = 10";
        } else {
            $sql .= " AND ud.department_name = ?";
        }
		$query = $this->db->query($sql, $data);
		return $query->result();
    }

    public function division_target($data){
        $tbl_name = self::__TABLE_ESTABLISHMENT;
        $users_assigned_area = self::__USERS_ASSIGNED_AREA;
		$sql = "SELECT 
                COUNT(*) as total
			FROM $tbl_name e
			WHERE e.municipality IN (
				SELECT `municipality_id`
				FROM $users_assigned_area
				WHERE `inspector_id` = ?
			)";
		$query = $this->db->query($sql, $data);
		return $query->result();
    }

    public function division_accomplishment($data){
        $tbl_name = self::__TABLE_ESTABLISHMENT;
        $users_assigned_area = self::__USERS_ASSIGNED_AREA;
        $icir = self::__TABLE_ICIR;
		$sql = "SELECT 
                COUNT(*) as total
			FROM $tbl_name e
            LEFT JOIN $icir i ON i.establishment_id = e.establishment_id
			WHERE e.municipality IN (
				SELECT `municipality_id`
				FROM $users_assigned_area
				WHERE `inspector_id` = ?
			)
            AND i.status = 'approved'";
		$query = $this->db->query($sql, $data);
		return $query->result();
    }

    public function nb_target($data){
        $tbl_name = self::__TABLE_ESTABLISHMENT;
		$tbl_name_specsubtype = self::__NB_SPEC_SUBTYPE;
		$tbl_name_subtype = self::__NB_SUBTYPE;
		$tbl_name_type = self::__NB_TYPE;
		$sql = "SELECT
                COUNT(*) as total
			FROM $tbl_name e
            LEFT JOIN $tbl_name_specsubtype ss ON ss.id = e.nature_business
            LEFT JOIN $tbl_name_subtype st ON st.id = ss.subtype_id
			LEFT JOIN $tbl_name_type t ON t.id = st.type_id
			WHERE t.id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
    }

    public function nb_accomplishment($data){
        $tbl_name = self::__TABLE_ESTABLISHMENT;
		$tbl_name_specsubtype = self::__NB_SPEC_SUBTYPE;
		$tbl_name_subtype = self::__NB_SUBTYPE;
		$tbl_name_type = self::__NB_TYPE;        
        $icir = self::__TABLE_ICIR;
		$sql = "SELECT
                COUNT(*) as total
			FROM $tbl_name e
            LEFT JOIN $tbl_name_specsubtype ss ON ss.id = e.nature_business
            LEFT JOIN $tbl_name_subtype st ON st.id = ss.subtype_id
			LEFT JOIN $tbl_name_type t ON t.id = st.type_id
            LEFT JOIN $icir i ON i.establishment_id = e.establishment_id
			WHERE t.id = ?
            AND i.status = 'approved'";
		$query = $this->db->query($sql, $data);
		return $query->result();
    }
	public function getExpiredLists($limit, $start) {
        $sql = "SELECT
                    a.*,
                    b.*,
                    c.*
                FROM icir_permits a
                INNER JOIN icir b ON b.icir_id = a.icir_id
                INNER JOIN establishment c ON b.establishment_id = c.establishment_id
                WHERE a.expiry_date <= CURDATE()
                GROUP BY a.id
                ORDER BY a.date_created DESC
            ";
        $sql.="LIMIT $limit OFFSET $start";
        
        $query = $this->db->query($sql);

        return $query->result();
    }
}