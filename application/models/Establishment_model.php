<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Establishment_model extends CI_Model {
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
    const __TABLE_DEPARTMENT = 'users_department';


	public function getDistinctEstablishments($filter) {
		$tbl_establishment = self::__TABLE_ESTABLISHMENT;
		switch ($filter) {
			case "province":
				$sql = "SELECT * FROM $filter";
				$query = $this->db->query($sql);
				return $query->result();
			break;
			case "municipality":
				$sql = "SELECT * FROM $filter";
				$query = $this->db->query($sql);
				return $query->result();
			break;
			case "district":
				$sql = "SELECT $filter FROM municipality WHERE district != '' GROUP BY $filter ORDER BY district ASC";
				$query = $this->db->query($sql);
				return $query->result();
			break;
			case "nb_subtype":
				$sql = "SELECT * FROM nature_business_subtype AS nbs ORDER BY nbs.subtype ASC";
				$query = $this->db->query($sql);
				return $query->result();
			break;
			case "environmental_law":
				$sql = "SELECT * FROM $filter LIMIT 5";
				$query = $this->db->query($sql);
				return $query->result();
			break;
			case "status":
				$sql = "SELECT DISTINCT(status) FROM icir";
				$query = $this->db->query($sql);
				return $query->result();
			break;
			case "inspector":
				$sql = "SELECT * FROM users WHERE position_id = '1' ORDER BY lastname ASC";
				$query = $this->db->query($sql);
				return $query->result();
			default:
				return null;
		}
	}

	public function getEstablishmentby($filter, $id) {
		$tbl_establishment = self::__TABLE_ESTABLISHMENT;
		switch ($filter) {
			case "province":
				$sql = "SELECT
							*
						FROM $filter
						WHERE id = $id";
				$query = $this->db->query($sql);
				return $query->result();
			break;
			case "municipality":
				$sql = "SELECT
							*
						FROM $filter
						WHERE id = $id";
				$query = $this->db->query($sql);
				return $query->result();
			break;
			case "status":
				return null;
			break;
			default:
				return null;
		}
	}


	public function getMunicipalityByID($province_id) {
		$tbl_establishment = self::__TABLE_ESTABLISHMENT;

		$sql = "SELECT
					*
				FROM municipality
				WHERE province = $province_id";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getEstablishmentByID($establishment_id) {
		$this->db->select('
			est.*,
			u.firstname as inspector_firstname,
			u.lastname as inspector_lastname,
			p.province as province_name,
			m.municipality as municipality_name,
			m.district,
			nb_t.id as type_id,
			nb_t.type_code as type_code,
			nb_t.type as type_name,
			nb_st.id as subtype_id,
			nb_st.subtype_code as subtype_code,
			nb_st.subtype as subtype_name,
			nb_ss.id as specific_subtype_id,
			nb_ss.specific_subtype_code as specific_subtype_code,
			nb_ss.specific_subtype as specific_subtype_name
		'); // icir.inspector_id, icir.inspector2_id
		$this->db->from("establishment est");

		$this->db->join('province p', 'est.province = p.id');
		$this->db->join('municipality m', 'est.municipality = m.id');

		$this->db->join('nature_business_spec_subtype as nb_ss', 'est.nature_business = nb_ss.id');
		$this->db->join('nature_business_subtype as nb_st', 'nb_ss.subtype_id = nb_st.id');
		$this->db->join('nature_business_type as nb_t', 'nb_ss.type_id = nb_t.id');

		$this->db->join('icir','est.establishment_id = icir.establishment_id', 'left');
		$this->db->join('survey','est.establishment_id = survey.establishment_id', 'left');
		$this->db->join('cir_wqm','est.establishment_id = cir_wqm.establishment_id', 'left');
		$this->db->join('cir_eia','est.establishment_id = cir_eia.establishment_id', 'left');
		$this->db->join('cir_aqm','est.establishment_id = cir_aqm.establishment_id', 'left');
		$this->db->join('cir_hwm','est.establishment_id = cir_hwm.establishment_id', 'left');
		$this->db->join('users u', 'est.assigned_inspector_id = u.user_id','left');

		$this->db->where('est.status', '1');
        $this->db->where('est.establishment_id', $establishment_id);

		$this->db->group_by("est.establishment_id");
		$query = $this->db->get();

		// return $query->result();
		foreach ($query->result_array() as $row) {
			return $row;
		}
		// return $this->db->last_query();

		// $data = $query->result_array();
		// return $data;

	}

	public function getEstablishmentLists($limit = null, $start = null, $filter = array()) {

		foreach ($filter as $key => $value) { if (empty($value)) { unset($filter[$key]); } }

		$user_id = $this->session->userdata('user_id');
		$user_position = $this->session->userdata('user_position_name');
		$user_position_id = $this->session->userdata('user_position_id');
		$user_department = $this->session->userdata('user_department_id');

		// echo"<pre>"; print_r($user_position); echo"</pre>"; // exit();

		if (!empty($filter)) { // FILTERED LIST
			$this->db->select('
				est.*,
				p.province as province_name,
				m.municipality as municipality_name,
				m.district,
				nb_t.id as type_id,
				nb_t.type_code as type_code,
				nb_t.type as type_name,
				nb_st.id as subtype_id,
				nb_st.subtype_code as subtype_code,
				nb_st.subtype as subtype_name,
				nb_ss.id as specific_subtype_id,
				nb_ss.specific_subtype_code as specific_subtype_code,
				nb_ss.specific_subtype as specific_subtype_name,
				icir.status
			'); // icir.inspector_id, icir.inspector2_id
			$this->db->from('establishment est');

			$this->db->join('province p', 'est.province = p.id');
			$this->db->join('municipality m', 'est.municipality = m.id');

			$this->db->join('nature_business_spec_subtype as nb_ss', 'est.nature_business = nb_ss.id');
			$this->db->join('nature_business_subtype as nb_st', 'nb_ss.subtype_id = nb_st.id');
			$this->db->join('nature_business_type as nb_t', 'nb_ss.type_id = nb_t.id');

			$this->db->join('icir','est.establishment_id = icir.establishment_id', 'left');
			$this->db->join('survey','est.establishment_id = survey.establishment_id', 'left');
			// $this->db->join('cir_wqm','est.establishment_id = cir_wqm.establishment_id', 'left');
			// $this->db->join('cir_eia','est.establishment_id = cir_eia.establishment_id', 'left');
			// $this->db->join('cir_aqm','est.establishment_id = cir_aqm.establishment_id', 'left');
			// $this->db->join('cir_hwm','est.establishment_id = cir_hwm.establishment_id', 'left');

			$this->db->where('est.status', '1');

			if(array_key_exists('date_from', $filter) || array_key_exists('date_to', $filter)) { // Date Filter
				$this->db->where('est.date_created BETWEEN "'. date('Y-m-d', strtotime($filter['date_from'])). '" and "'. date('Y-m-d', strtotime($filter['date_to'])).'"');
			}
			if(array_key_exists('province', $filter)) { // Province Filter
				$this->db->where('est.province', $filter['province']);
			}
			if(array_key_exists('municipality', $filter)) { // Municipality Filter
				$this->db->where('est.municipality', $filter['municipality']);
			}
			if(array_key_exists('district', $filter)) { // District Filter
				$this->db->where('m.district', $filter['district']);
			}
			if(array_key_exists('nb_subtype', $filter)) { // NB Filter
				$this->db->where('nb_st.id', $filter['nb_subtype']);
			}
			if(array_key_exists('applicable_law', $filter)) { // App Law Filter
				// $this->db->where('est.applicable_law', $filter['applicable_law']);
				switch($filter['applicable_law']) {
					case "1":
						$law = "app_law_PD_1586";
						break;
					case "2":
						$law = "app_law_RA_6969";
						break;
					case "3":
						$law = "app_law_RA_8749";
						break;
					case "4":
						$law = "app_law_RA_9275";
						break;
					case "5":
						$law = "app_law_RA_9003";
						break;
				}
				$this->db->group_start();
					$this->db->or_where('icir.'.$law, '1');
					$this->db->or_where('survey.'.$law, '1');
				$this->db->group_end();
			}
			if(array_key_exists('status', $filter)) { // NB Filter
				$this->db->where('icir.status', $filter['status']);
			}
			if(array_key_exists('name', $filter)) { // NB Filter
				$this->db->like('est.name', $filter['name']);
			}
			// array_key_exists('applicable_law', $filter) ? $filter_data['est.applicable_law'] = $filter['applicable_law'] : '';
			// array_key_exists('status', $filter) ? $filter_data['status'] = $filter['status'] : '';


			// ESTABLISHMENT LIST FOR INSPECTORS - FILTERED LIST
			if ($user_position_id == '1') { /// Inspector
				$this->db->group_start();
					// $this->db->or_where("icir.inspector_id", $user_id);
					// $this->db->or_where("survey.inspector_id", $user_id);
					// $this->db->or_where("cir_wqm.inspector_id", $user_id);
					// $this->db->or_where("cir_eia.inspector_id", $user_id);
					// $this->db->or_where("cir_aqm.inspector_id", $user_id);
					// $this->db->or_where("cir_hwm.inspector_id", $user_id);
				$this->db->where('est.assigned_inspector_id', $user_id);
				$this->db->group_end();

				$this->db->limit($limit, $start);
				$this->db->group_by("est.establishment_id");
				$this->db->order_by("est.establishment_id", "asc");
				$query = $this->db->get();

			} elseif ($user_position_id == '3') { /// Pemu Head

				$this->db->limit($limit, $start);
				$this->db->group_by("est.establishment_id");
				$this->db->order_by("est.establishment_id", "asc");
				$query = $this->db->get();

			} else { // ESTABLISHMENT LIST FOR CHIEFS - FILTERED LIST

				$this->db->limit($limit, $start);
				$this->db->group_by("est.establishment_id");
				$this->db->order_by("est.establishment_id", "asc");
				$query = $this->db->get();

			}

		} else { // UNFILTERED LIST
			$this->db->select('
				est.*,
				p.province as province_name,
				m.municipality as municipality_name,
				m.district,
				nb_t.id as type_id,
				nb_t.type_code as type_code,
				nb_t.type as type_name,
				nb_st.id as subtype_id,
				nb_st.subtype_code as subtype_code,
				nb_st.subtype as subtype_name,
				nb_ss.id as specific_subtype_id,
				nb_ss.specific_subtype_code as specific_subtype_code,
				nb_ss.specific_subtype as specific_subtype_name,
				icir.status
			'); // icir.inspector_id, icir.inspector2_id
			$this->db->from('establishment est');

			$this->db->join('province p', 'est.province = p.id');
			$this->db->join('municipality m', 'est.municipality = m.id');

			$this->db->join('nature_business_spec_subtype as nb_ss', 'est.nature_business = nb_ss.id');
			$this->db->join('nature_business_subtype as nb_st', 'nb_ss.subtype_id = nb_st.id');
			$this->db->join('nature_business_type as nb_t', 'nb_ss.type_id = nb_t.id');

			$this->db->join('icir','est.establishment_id = icir.establishment_id', 'left');
			$this->db->join('survey','est.establishment_id = survey.establishment_id', 'left');
			// $this->db->join('cir_wqm','est.establishment_id = cir_wqm.establishment_id', 'left');
			// $this->db->join('cir_eia','est.establishment_id = cir_eia.establishment_id', 'left');
			// $this->db->join('cir_aqm','est.establishment_id = cir_aqm.establishment_id', 'left');
			// $this->db->join('cir_hwm','est.establishment_id = cir_hwm.establishment_id', 'left');

			$this->db->where('est.status', '1');

			// ESTABLISHMENT LIST FOR INSPECTORS - UNFILTERED LIST
			if ($user_position_id == '1') { /// Inspector
				$this->db->group_start();
					// $this->db->or_where("icir.inspector_id", $user_id);
					// $this->db->or_where("survey.inspector_id", $user_id);
					// $this->db->or_where("cir_wqm.inspector_id", $user_id);
					// $this->db->or_where("cir_eia.inspector_id", $user_id);
					// $this->db->or_where("cir_aqm.inspector_id", $user_id);
					// $this->db->or_where("cir_hwm.inspector_id", $user_id);
					$this->db->where('est.assigned_inspector_id', $user_id);

				$this->db->group_end();

				$this->db->limit($limit, $start);
				$this->db->group_by("est.establishment_id");
				$this->db->order_by("est.establishment_id", "asc");
				$query = $this->db->get();

			} elseif ($user_position_id == '3') { /// Pemu Head

				$this->db->limit($limit, $start);
				$this->db->group_by("est.establishment_id");
				$this->db->order_by("est.establishment_id", "asc");
				$query = $this->db->get();

			} else { // ESTABLISHMENT LIST FOR CHIEFS - UNFILTERED LIST

				$this->db->limit($limit, $start);
				$this->db->group_by("est.establishment_id");
				$this->db->order_by("est.establishment_id", "asc");
				$query = $this->db->get();

			}

		}


		// --- get total rows --- //
		if(array_key_exists("return_type", $filter) && $filter['return_type'] == 'count') {
			$data = $query->num_rows();
			return $data;
		}
		// --- get data results --- //
		else {
			$data = $query->result_array();
			// return $this->db->last_query();
			return $data;
		}

    }

	// public function getEstablishmentNB($establishment_id, $nb_filter = null) {
	public function getEstablishmentNB($filter=null, $est_id=null, $nb_filter=null) {

		$this->db->select('
			est.establishment_id,
			est.name as establishment_name,
			nb_t.id as type_id,
			nb_t.type_code as type_code,
			nb_t.type as type_name,
			nb_st.id as subtype_id,
			nb_st.subtype_code as subtype_code,
			nb_st.subtype as subtype_name,
			nb_ss.id as specific_subtype_id,
			nb_ss.specific_subtype_code as specific_subtype_code,
			nb_ss.specific_subtype as specific_subtype_name
		');
		$this->db->from('establishment as est');
		$this->db->join('nature_business_spec_subtype as nb_ss', 'est.nature_business = nb_ss.id');
		$this->db->join('nature_business_subtype as nb_st', 'nb_ss.type_id = nb_st.id');
		$this->db->join('nature_business_type as nb_t', 'nb_st.type_id = nb_t.id');

		switch($filter) {
			case 'nb_filter':
				$this->db->where('nb_st.id', $nb_filter);
				// $this->db->where('est.establishment_id', $nb_filter);
				// $this->db->get_where('est', array(
				// 	'establishment_id' => $est_id,
				// 	'subtype_id' => $nb_filter,
				// ));
				$query = $this->db->get();

		        // return $this->db->last_query();
				return $query->result_array();
				break;

			case 'est_id':
				$this->db->where('est.establishment_id', $est_id);
				$query = $this->db->get();
				return $query->result_array();
				break;

			default:
				# code...
				break;
		}

		// return $this->db->last_query();
	}

	public function filtered_establishment($province, $municipality, $status, $date_from, $date_to) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$icir = self::__TABLE_ICIR;
		$tbl_province = self::__TABLE_PROVINCE;
		$tbl_municipality = self::__TABLE_MUNICIPALITY;

		$sql = '';
		$sql .= "SELECT
				e.*,
				e.province as province_id,
				e.municipality as municipality_id,
				p.province as province_name,
				m.municipality as municipality_name,
				i.status,
                i.date_created as last_inspection
			FROM $tbl_name e
			LEFT JOIN $tbl_province p ON p.id = e.province
			LEFT JOIN $tbl_municipality m ON m.id = e.municipality
			LEFT JOIN $icir i ON i.establishment_id = e.establishment_id
			WHERE e.establishment_id IS NOT NULL";

		if($province) {
			$sql .= " AND p.province = '$province'";
		}
		if($municipality) {
			$sql .= " AND m.municipality = '$municipality'";
		}
		if($date_from || $date_to) {
			$sql .= " AND MONTH(i.date_created) BETWEEN MONTH('$date_from') AND MONTH('$date_to')
			AND DAY(i.date_created) BETWEEN DAY('$date_from') AND DAY('$date_to')";
		}
		$sql .= " ORDER BY i.date_created DESC";
		$query = $this->db->query($sql);
		// return $this->db->last_query($sql);
		return $query->result();
	}

    public function getICIRCount($id) {
		$tbl_icir = self::__TABLE_ICIR;
        $this->db->count_all_results($tbl_icir);
        $this->db->where('establishment_id',$id);
        $this->db->from($tbl_icir);
        return $this->db->count_all_results();
    }

    public function getICIRByEstablishment($limit, $start, $establishment_id) {
        $this->db->select('i.*, e.name, e.status');
        $this->db->from('icir as i');
        $this->db->join('establishment as e', 'e.establishment_id = i.establishment_id', 'left');
        $this->db->where('i.establishment_id', $establishment_id);
        $this->db->group_by("i.icir_id");
        $this->db->order_by('i.establishment_id', 'ASC');
        $this->db->limit($limit, $start);
        $query = $this->db->get();

        // return $this->db->last_query();
        return $query->result();
    }

	public function getAllInspectors($inspector_id=null) {
		if ($inspector_id) {
			$this->db->select('*');
			$this->db->from('users');
			$this->db->where('users.user_id', $inspector_id);
			$query = $this->db->get();

			// return $query->result();
			foreach ($query->result_array() as $row) {
				return $row;
			}
		} else {
			$this->db->select('*');
			$this->db->from('users');
			$this->db->where('users.position_id', 1);
			$query = $this->db->get();

			return $query->result();
		}
	}

	public function getFormInspectors($inspector_id=null) {
		// print_r($inspector_id);
		if ($inspector_id) {
			$this->db->select('*');
			$this->db->from('users');
			$this->db->where('users.user_id', $inspector_id);
			$query = $this->db->get();

			// return $query->result();
			foreach ($query->result_array() as $row) {
				return $row;
			}
		} else {
			return false;
		}
	}

	public function getFormInfo($form_type, $est_id) {
		$exists = $this->db->get_where($form_type, array('establishment_id' => $est_id));

		if($exists->num_rows() > 0 ) {
			$this->db->select('*');
			$this->db->from($form_type.' as ft');
			$this->db->where('ft.establishment_id', $est_id);
			$query = $this->db->get();

			// return $this->db->last_query();
			// return $query->result_array();
			foreach ($query->result_array() as $row) {
				return $row;
			}

		} else {
			return $exists->num_rows();
		}
	}

	public function getFormPIOByID($form_type, $est_id) {
		$exists = $this->db->get_where($form_type, array('establishment_id' => $est_id));

		if($exists->num_rows() > 0 ) {

			$this->db->select('ft.*, e.name, e.status');
			$this->db->from($form_type.' as ft');
			$this->db->join('establishment as e', 'e.establishment_id = ft.establishment_id', 'left');
			$this->db->where('ft.establishment_id', $est_id);
			$this->db->group_by("ft.establishment_id");
			$this->db->order_by('ft.establishment_id', 'ASC');
			$query = $this->db->get();

			// return $this->db->last_query();
			return $query->result();

		} else {
			return false;
		}
	}

	public function getFormTypes() {
		$this->db->select('*');
		$this->db->from('form_type');
        $query = $this->db->get();
        return $query->result_array();
	}

	// public function getpsic() {
	// 	$this->db->select('id,psic_code,industry_category');
	// 	$this->db->from('psic_code');
    //     $query = $this->db->get();
    //     return $query->result_array();
	// }

	public function getpsic() {
		$this->db->select('id,psic_code');
		$this->db->from('psic_code');
        $query = $this->db->get();
        return $query->result_array();
	}

	public function getFormStatus($logs, $status = null) {

		if(isset($status)) {
			foreach ($logs as $item) {
				$this->db->select('
						u.user_id, u.username, u.username,
						up.id as position_id, up.position_name,
						ud.department_id, ud.department_name
					');
				$this->db->from('users as u');
				$this->db->join('users_department as ud', 'ud.department_id = u.department_id', 'left');
				$this->db->join('users_positions as up', 'up.id = u.position_id', 'left');
				$this->db->where('u.user_id', $item['user']);
				$this->db->group_by('u.user_id');

				$res = $this->db->get()->row_array();

				$data = array (
					'status'						=> $item['status'],
					'comment'						=> $item['comment'],
					'date'							=> $item['date'],
					'user_id'						=> $item['user'],
					'username'						=> $res['username'],
					'position_id'					=> $res['position_id'],
					'position_name'					=> $res['position_name'],
					'department_id'					=> $res['department_id'],
					'department_name'				=> $res['department_name'],
					'inspector_id'					=> $status['inspector_id'],
					'inspector_id'					=> $status['inspector_id'],
					'inspector_approved'			=> $status['inspector_approved'],
					'awecmes_chief_approved' 		=> $status['awecmes_chief_approved'],
					'awecmes_chief_emed_approved'	=> $status['awecmes_chief_emed_approved']
				);

				return $data;
			}

		} else {
			return false;
		}
	}

	// ICIR
	public function getICIRPermitsInfo($form_type, $est_id) {
		$exists = $this->db->get_where($form_type, array('establishment_id' => $est_id));

		if($exists->num_rows() > 0 ) {

			$this->db->select('
				i.*,
				ip.permit_name,
				ip.date_issue,
				ip.expiry_date,
				p.permits,
				p.environmental_law_id,
				env_law.law
			');
			$this->db->from('icir as i');
			$this->db->join('icir_permits ip', 'i.icir_id = ip.icir_id');
			$this->db->join('permits p', 'ip.permit_id = p.id');
			$this->db->join('environmental_law env_law', 'p.environmental_law_id = env_law.id');
			$this->db->where('i.establishment_id', $est_id);
			$query = $this->db->get();

			// return $this->db->last_query();
			return $query->result();

		} else {
			return $exists->num_rows();
		}
	}

	// CIR
	public function getCIRPermitsInfo($form_type, $est_id) {
		$exists = $this->db->get_where($form_type, array('establishment_id' => $est_id));

		if($exists->num_rows() > 0 ) {

			$this->db->select('
				ft.*,
				ip.permit_name,
				ip.date_issue,
				ip.expiry_date,
				p.permits,
				p.environmental_law_id,
				env_law.law
			');
			$this->db->from($form_type.' as ft');
			$this->db->join($form_type.'_permits ip', 'ft.cir_id = ip.'.$form_type.'_id');
			$this->db->join('permits p', 'ip.permit_id = p.id');
			$this->db->join('environmental_law env_law', 'p.environmental_law_id = env_law.id');
			$this->db->where('ft.establishment_id', $est_id);
			$query = $this->db->get();

			// return $this->db->last_query();
			return $query->result();

		} else {
			return $exists->num_rows();
		}
	}

	// ICIR
	public function getICIRSummaryCompliance($form_type, $est_id) {
		$exists = $this->db->get_where($form_type, array('establishment_id' => $est_id));

		if($exists->num_rows() > 0 ) {

			$this->db->select('sc.*');
			$this->db->from('icir as i');
			$this->db->join('icir_summary_compliance sc', 'i.icir_id = sc.icir_id');
			$this->db->join('establishment as e', 'e.establishment_id = i.establishment_id', 'left');
			$this->db->where('i.establishment_id', $est_id);
			$this->db->group_by("i.establishment_id");
			$this->db->order_by('i.establishment_id', 'ASC');
			$query = $this->db->get();

			// return $this->db->last_query();
			return $query->result_array();

		} else {
			return false;
		}
	}

	public function getICIRNewSummaryCompliance($form_type, $est_id) {
		$this->db->select('sc.*');
		$this->db->from('icir as i');
		$this->db->join('icir_summary_compliance sc', 'i.icir_id = sc.icir_id');
		$this->db->join('establishment as e', 'e.establishment_id = i.establishment_id', 'left');
		$this->db->where('i.establishment_id', $est_id);
		$query = $this->db->get();

		return $query->result();
	}

	public function getICIRSCRequirements($requirements) {
		$condition_id = $requirements['condition_id'];
		$requirements_name = $requirements['requirements_name'];
		$requirements_id = $requirements['requirements_id'];

		if(empty($condition_id) && empty($requirements_name)) {
			$this->db->select('
				scr.id as sc_requirements_id,
				scr.requirements as sc_requirements_name,
				scr.citation_id as sc_citation_id,
				scc.citation as sc_citation_name,
				env_law.id as app_law_id,
                env_law.law as app_law
			');
			$this->db->from('sc_requirements as scr');
			$this->db->join('sc_citation as scc', 'scr.citation_id = scc.id');
			$this->db->join('environmental_law as env_law', 'scc.environmental_law_id = env_law.id');
			$this->db->where('scr.id', $requirements_id);
			$query = $this->db->get();

			// return $this->db->last_query();
			// return $query->result_array();
			$data = array();
			foreach($query->result() as $item) {
				$data = $item;
			}
		} else {
			// echo"<pre>"; print_r("Condition No.: ".$condition_id." - ".$requirements_name); echo"</pre>";
			$data = (object) array(
				'sc_requirements_id' => '0',
				'sc_requirements_name' => $requirements_name,
				'sc_citation_id' => '0',
				'sc_citation_name' => 'Condition No. '.$condition_id, // temp
				'app_law_id' => '1', // temp
				'app_law' => 'PD 1586' // temp
			);
		}
		return $data;
	}

	// CIR
	public function getCIRSummaryCompliance($form_type, $est_id) {
		$exists = $this->db->get_where($form_type, array('establishment_id' => $est_id));

		if($exists->num_rows() > 0 ) {

			$this->db->select('sc.table_content');
			$this->db->from($form_type.' as ft');
			$this->db->join($form_type.'_compliance sc', 'ft.cir_id = sc.'.$form_type.'_id');
			$this->db->join('establishment as e', 'e.establishment_id = ft.establishment_id', 'left');
			$this->db->where('ft.establishment_id', $est_id);
			$this->db->group_by("ft.establishment_id");
			$this->db->order_by('ft.establishment_id', 'ASC');
			$query = $this->db->get();

			// return $this->db->last_query();
			return $query->result();

		} else {
			return false;
		}
	}

	public function getCIRSCRequirements($form_type, $est_id, $requirements_id) {
		$exists = $this->db->get_where($form_type, array('establishment_id' => $est_id));

		if($exists->num_rows() > 0 ) {

			$this->db->select('
				scr.id as sc_requirements_id,
				scr.requirements as sc_requirements_name,
				scr.section as sc_section,
				env_law.law
			');
			$this->db->from($form_type.'_requirements as scr');
			$this->db->join('environmental_law as env_law', 'scr.law_id = env_law.id');
			$this->db->where('scr.id', $requirements_id);
			$query = $this->db->get();

			// return $this->db->last_query();
			// return $query->result();
			$data = array();
			foreach($query->result() as $item) {
				$data = $item;
			}
			return $data;

		} else {
			return false;
		}
	}

	public function getCIRECC($form_type, $est_id) {
		$exists = $this->db->get_where($form_type, array('establishment_id' => $est_id));

		if($exists->num_rows() > 0 ) {

			$this->db->select('sc.table_content');
			$this->db->from($form_type.' as ft');
			$this->db->join($form_type.'_compliance_ecc sc', 'ft.cir_id = sc.'.$form_type.'_id');
			$this->db->join('establishment as e', 'e.establishment_id = ft.establishment_id', 'left');
			$this->db->where('ft.establishment_id', $est_id);
			$this->db->group_by("ft.establishment_id");
			$this->db->order_by('ft.establishment_id', 'ASC');
			$query = $this->db->get();

			// return $this->db->last_query();
			return $query->result();

		} else {
			return $exists->num_rows();
		}
	}

	public function getCIREmissionInfo($form_type, $est_id) {
		$exists = $this->db->get_where($form_type, array('establishment_id' => $est_id));

		if($exists->num_rows() > 0 ) {

			$this->db->select('
				ft.cir_id,
				ft.establishment_id,
				em.source_no,
				em.type,
				em.rated_capacity,
				em.fuel,
				em.operating_capacity,
				em.control_facility,
				em.notes
			');
			$this->db->from($form_type.' as ft');
			$this->db->join($form_type.'_emission em', 'ft.cir_id = em.cir_id');
			$this->db->where('ft.establishment_id', $est_id);
			$query = $this->db->get();

			// return $this->db->last_query();
			return $query->result();

		} else {
			return $exists->num_rows();
		}
	}

	public function getHistoryLogs($form_type, $est_id){
		$exists = $this->db->get_where($form_type, array('establishment_id' => $est_id));

		if($exists->num_rows() > 0 ) {
			$this->db->select('
					e.status, ft.history_logs, ft.inspector_id,
					ft.inspector_approved, ft.awecmes_chief_approved, ft.awecmes_chief_emed_approved
				');
			$this->db->from($form_type.' as ft');
			$this->db->join('establishment as e', 'e.establishment_id = ft.establishment_id', 'left');
			$this->db->where('ft.establishment_id', $est_id);
			$this->db->group_by("ft.establishment_id");
			$this->db->order_by('ft.establishment_id', 'ASC');
			$query = $this->db->get();

			// return $this->db->last_query();
			return $query->result_array();

		} else {
			return false;
		}
	}

	public function getUserDetails($user_id) {
        $this->db->select('u.*, up.position_name, ud.department_name');
        $this->db->from('users as u');
        $this->db->join('users_positions as up', 'up.id = u.position_id', 'left');
        $this->db->join('users_department as ud', 'ud.department_id = u.department_id', 'left');
        $this->db->where('u.user_id', $user_id);
        $this->db->group_by("u.user_id");
        $query = $this->db->get();

        // return $query->result_array();
		foreach ($query->result_array() as $row)
		{
        	return $row;
		}
	}

	public function getUserPositions(){
		$this->db->select('*');
        $this->db->from('users_positions');
        $query = $this->db->get();
		return $query->result_array();
	}

	public function udpateHistoryLogs($form_type, $data) {
		$sql = "UPDATE $form_type
			SET
			`history_logs` = CONCAT(`history_logs`, CONCAT(',',?) )
			WHERE `establishment_id` = ?";
		$this->db->query($sql, $data);
		$affected_rows = $this->db->affected_rows();
		$action = 'update';
		$result = array(
			'action' => $action,
			'affected_rows' => $affected_rows
		);
		return $result;
	}

	public function getDeptTypeByID($inspector_id) {
		$this->db->select('u.user_id, u.username, u.position_id, u.department_id, ud.department_name');
		$this->db->from('users as u');
		$this->db->join('users_department as ud', 'ud.department_id = u.department_id', 'left');
		$this->db->where('u.user_id', $inspector_id);
		$this->db->group_by("u.user_id");
		$query = $this->db->get();

		foreach ($query->result_array() as $row) {
			// return $row;
			if ($row['department_id'] == '1' || $row['department_id'] == '2' || $row['department_id'] == '12' || $row['department_id'] == '13') { return 'EMED'; } // EMED DEPT.
			elseif ($row['department_id'] == '11') { return 'MANILA BAY UNIT'; } // MANILA BAY UNIT DEPT.
			elseif ($row['department_id'] == '14') { return 'NOV'; } // NOV DEPT.
			else { return 'PEMU'; } // PEMU DEPT.
		}
	}


	// public function approve($form_type, $est_id, $status, $approved_by) {
	public function approve($approval_data) {

		// echo"<pre>"; print_r($approval_data); echo"</pre>"; exit();
		if ($approval_data['status'] == 'pending' || 'Pending') { $approval_status = 0; }
		elseif ($approval_data['status'] == 'approved' || 'Approved') { $approval_status = 1; }
		elseif ($approval_data['status'] == 'returned' || 'Returned') { $approval_status = 2; }
		else { $approval_status = null; }

		if ($approval_data['user_position'] == 2 || $approval_data['user_position'] == 3) {
			$this->db->set('approval_1', $approval_data['user_id']);
			$this->db->set('awecmes_chief_approved', $approval_status);

			$head_approved = $this->session->userdata('head_approved');
		}
		elseif ($approval_data['user_position'] == 5) {
			$this->db->set('approval_2', $approval_data['user_id']);
			$this->db->set('awecmes_chief_emed_approved', $approval_status);

			$chief_approved = $this->session->userdata('chief_approved');
		}
		else {
			// Approval Restricted ...
		}

		$this->db->set('status', $approval_data['status']);
		$this->db->set('date_updated', date("Y-m-d H:i:s"));
		$this->db->where('establishment_id', $approval_data['establishment_id']);
		$query = $this->db->update($approval_data['form_type']);
        // return $this->db->last_query();
		return $query;
	}

	public function get_external_link($form_type, $est_id) {
		$this->db->select('*');
		$this->db->from($form_type);
		$this->db->where('establishment_id',$est_id);
		$query = $this->db->get();

		foreach ($query->result_array() as $row) {
			return $row;
		}
	}

	public function set_additional_data($form_type, $est_id, $co_inspector, $external_link, $additional_links) {

		if($form_type == 'icir') {
			$this->db->set('external_link', $external_link);
		}
		$this->db->set('additional_links', $additional_links);
		$this->db->set('inspector2_id', $co_inspector);
		$this->db->set('inspector_approved', 1);
		$this->db->set('date_updated', date("Y-m-d H:i:s"));
		$this->db->where('establishment_id', $est_id);
		$query = $this->db->update($form_type);

        // return $this->db->last_query();
		return $query;
	}

	public function status_update($form_type, $est_id) {
		$this->db->set('status', 'pending');
		$this->db->set('date_updated', date("Y-m-d H:i:s"));
		$this->db->where('establishment_id', $est_id);

		$this->db->group_start();
			$this->db->or_where('status !=', 'approved');
			// $this->db->or_where('inspector_approved !=', 1);
			// $this->db->or_where('inspector_approved IS NULL');
		$this->db->group_end();
		$this->db->update($form_type);

		$affected_rows = $this->db->affected_rows();
		$action = 'update';
		$result = array(
			'action' => $action,
			'affected_rows' => $affected_rows
		);

        // return $this->db->last_query();
		return $result;
	}


	public function create($establishment_name, $proponent, $establishment_brgy, $establishment_province, $establishment_municipality,$assigned_inspector) {
		$tbl_establishment = self::__TABLE_ESTABLISHMENT;
		$data[] = $establishment_name;
		$data[] = $assigned_inspector;
		$data[] = $proponent;
		$data[] = $establishment_brgy;
		$data[] = $establishment_province;
		$data[] = $establishment_municipality;
		$sql = "INSERT INTO `$tbl_establishment`
			(
				`name`,
				`assigned_inspector_id`,
				`proponent`,
				`barangay`,
				`province`,
				`municipality`,
				`status`,
				`date_created`
			) VALUES(?, ?, ?, ?, ?, ?, 1, NOW() )";
		$this->db->query($sql, $data);
		$id = $this->db->insert_id();
		$action = 'insert';
		$result = array(
				'action' => $action,
				'id' => $id
			);
		return $result;
	}

	// public function delete_establishment($establishment_id) {
	// 	$tbl_establishment = self::__TABLE_ESTABLISHMENT;
	// 	$this->db->delete($tbl_establishment, array('establishment_id' => $establishment_id));
	// 	$affected_rows = $this->db->affected_rows();
	// 	$action = 'delete';
	// 	$result = array(
	// 		'action' => $action,
	// 		'affected_rows' => $affected_rows
	// 	);
	// 	return $result;
	// }

	public function delete_establishment($establishment_id) {
		$this->db->set('status', 0);
		$this->db->set('date_updated', date("Y-m-d H:i:s"));
		$this->db->where('establishment_id', $establishment_id);
		$this->db->update('establishment');

		$affected_rows = $this->db->affected_rows();
		$action = 'archive';
		$result = array(
			'action' => $action,
			'affected_rows' => $affected_rows
		);
        return $this->db->last_query();
		// return $result;
	}



	/*
	*  START API
	*/
	public function getlists_area($department,$province_id, $municipality_id, $month_id, $status, $user_id, $per_page=null, $start=null) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$users_assigned_area = self::__USERS_ASSIGNED_AREA;
		$sql = '';
		$sql .= "SELECT
				e.establishment_id,
				e.name,
				users_department.department_name,
                p.province,
                m.municipality,
                e.barangay,
				e.longitude,
				e.latitude,
                i.status,
				s.status as survey_status,
				aqm.status as aqm_status,
				eia.status as eia_status,
				hwm.status as hwm_status,
				wqm.status as wqm_status,
                i.date_created as date_last_inspection
			FROM $tbl_name e
			LEFT JOIN province p ON p.id = e.province
			LEFT JOIN municipality m ON m.id = e.municipality
			LEFT JOIN icir i ON i.establishment_id = e.establishment_id
			LEFT JOIN survey s ON s.establishment_id = e.establishment_id
			LEFT JOIN cir_aqm aqm ON aqm.establishment_id = e.establishment_id
			LEFT JOIN cir_eia eia ON eia.establishment_id = e.establishment_id
			LEFT JOIN cir_wqm wqm ON wqm.establishment_id = e.establishment_id
			LEFT JOIN cir_hwm hwm ON hwm.establishment_id = e.establishment_id
			/*LEFT JOIN (
				SELECT `establishment_id`,`status`,`date_created`
				FROM `icir`
				ORDER BY `date_created` DESC LIMIT 1
			) i ON i.establishment_id = e.establishment_id
			LEFT JOIN (
				SELECT `establishment_id`,`status`
				FROM `survey`
				ORDER BY `date_created` DESC LIMIT 1
			) s ON s.establishment_id = e.establishment_id
			LEFT JOIN (
				SELECT `establishment_id`,`status`
				FROM `cir_aqm`
				ORDER BY `date_created` DESC LIMIT 1
			) aqm ON aqm.establishment_id = e.establishment_id
			LEFT JOIN (
				SELECT `establishment_id`,`status`
				FROM `cir_eia`
				ORDER BY `date_created` DESC LIMIT 1
			) eia ON eia.establishment_id = e.establishment_id
			LEFT JOIN (
				SELECT `establishment_id`,`status`
				FROM `cir_wqm`
				ORDER BY `date_created` DESC LIMIT 1
			) wqm ON wqm.establishment_id = e.establishment_id
			LEFT JOIN (
				SELECT `establishment_id`,`status`
				FROM `cir_hwm`
				ORDER BY `date_created` DESC LIMIT 1
			) hwm ON hwm.establishment_id = e.establishment_id*/
			LEFT JOIN users_department ON e.department_id = users_department.department_id
			WHERE e.department_id = $department AND e.municipality IN (
					SELECT `municipality_id`
					FROM $users_assigned_area
					WHERE `inspector_id` = $user_id
			)";
			if($province_id) {
				$sql .= " AND e.province = $province_id";
			}
			if($province_id) {
				$sql .= " AND e.municipality = $municipality_id";
			}
			if($month_id) {
				$sql .= " AND MONTH(i.`date_created`) = $month_id";
			}
			if($status) {
				$sql .= " AND i.status = '$status'";
			}
		$sql .=" GROUP BY e.establishment_id
			ORDER BY e.name ASC, i.date_created DESC
			LIMIT $per_page OFFSET $start";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getlists_nb($department,$province_id, $municipality_id, $month_id, $status, $user_id, $per_page=null, $start=null) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$users_assigned_nb = self::__USERS_ASSIGNED_NB;
		$sql = '';
		$sql .= "SELECT
				e.establishment_id,
				e.name,
				users_department.department_name,
                p.province,
                m.municipality,
                e.barangay,
				e.longitude,
				e.latitude,
                i.status,
				s.status as survey_status,
				aqm.status as aqm_status,
				eia.status as eia_status,
				hwm.status as hwm_status,
				wqm.status as wqm_status,
				i.date_created as date_last_inspection
			FROM $tbl_name e
			LEFT JOIN province p ON p.id = e.province
			LEFT JOIN municipality m ON m.id = e.municipality
			LEFT JOIN icir i ON i.establishment_id = e.establishment_id
			LEFT JOIN survey s ON s.establishment_id = e.establishment_id
			LEFT JOIN cir_aqm aqm ON aqm.establishment_id = e.establishment_id
			LEFT JOIN cir_eia eia ON eia.establishment_id = e.establishment_id
			LEFT JOIN cir_wqm wqm ON wqm.establishment_id = e.establishment_id
			LEFT JOIN cir_hwm hwm ON hwm.establishment_id = e.establishment_id
			/*LEFT JOIN (
				SELECT `establishment_id`,`status`,`date_created`
				FROM `icir`
				ORDER BY `date_created` DESC LIMIT 1
			) i ON i.establishment_id = e.establishment_id
			LEFT JOIN (
				SELECT `establishment_id`,`status`
				FROM `survey`
				ORDER BY `date_created` DESC LIMIT 1
			) s ON s.establishment_id = e.establishment_id
			LEFT JOIN (
				SELECT `establishment_id`,`status`
				FROM `cir_aqm`
				ORDER BY `date_created` DESC LIMIT 1
			) aqm ON aqm.establishment_id = e.establishment_id
			LEFT JOIN (
				SELECT `establishment_id`,`status`
				FROM `cir_eia`
				ORDER BY `date_created` DESC LIMIT 1
			) eia ON eia.establishment_id = e.establishment_id
			LEFT JOIN (
				SELECT `establishment_id`,`status`
				FROM `cir_wqm`
				ORDER BY `date_created` DESC LIMIT 1
			) wqm ON wqm.establishment_id = e.establishment_id
			LEFT JOIN (
				SELECT `establishment_id`,`status`
				FROM `cir_hwm`
				ORDER BY `date_created` DESC LIMIT 1
			) hwm ON hwm.establishment_id = e.establishment_id*/
			LEFT JOIN users_department ON e.department_id = users_department.department_id
			WHERE e.department_id = $department AND e.nature_business IN (
					SELECT `nb_specsubtype_id`
					FROM $users_assigned_nb
					WHERE `inspector_id` = $user_id
			)";
			if($province_id) {
				$sql .= " AND e.province = $province_id";
			}
			if($province_id) {
				$sql .= " AND e.municipality = $municipality_id";
			}
			if($month_id) {
				$sql .= " AND MONTH(i.date_created) = $month_id";
			}
			if($status) {
				$sql .= " AND i.status = '$status'";
			}
		$sql .=" GROUP BY e.establishment_id
			ORDER BY e.name ASC, i.date_created DESC
			LIMIT $per_page OFFSET $start";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getlists($department, $province_id, $municipality_id, $month_id, $status, $user_id, $per_page=null, $start=null) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$users_assigned_nb = self::__USERS_ASSIGNED_NB;
		$sql = '';
		$sql .= "SELECT
				e.establishment_id,
				e.name,
				users_department.department_name,
                p.province,
                m.municipality,
                e.barangay,
				e.longitude,
				e.latitude,
                i.status,
				s.status as survey_status,
				aqm.status as aqm_status,
				eia.status as eia_status,
				hwm.status as hwm_status,
				wqm.status as wqm_status,
				i.date_created as date_last_inspection
			FROM $tbl_name e
			LEFT JOIN province p ON p.id = e.province
			LEFT JOIN municipality m ON m.id = e.municipality
			LEFT JOIN icir i ON i.establishment_id = e.establishment_id
			LEFT JOIN survey s ON s.establishment_id = e.establishment_id
			LEFT JOIN cir_aqm aqm ON aqm.establishment_id = e.establishment_id
			LEFT JOIN cir_eia eia ON eia.establishment_id = e.establishment_id
			LEFT JOIN cir_wqm wqm ON wqm.establishment_id = e.establishment_id
			LEFT JOIN cir_hwm hwm ON hwm.establishment_id = e.establishment_id
			LEFT JOIN users_department ON e.department_id = users_department.department_id
			WHERE e.department_id = $department
			AND e.assigned_inspector_id = $user_id";
			if($province_id) {
				$sql .= " AND e.province = $province_id";
			}
			if($municipality_id) {
				$sql .= " AND e.municipality = $municipality_id";
			}
			if($month_id) {
				$sql .= " AND MONTH(i.date_created) = $month_id";
			}
			if($status) {
				$sql .= " AND i.status = '$status'";
			}
		$sql .=" GROUP BY e.establishment_id
			ORDER BY e.name ASC, i.date_created DESC
			LIMIT $per_page OFFSET $start";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getlistscount($department, $province_id, $municipality_id, $month_id, $status, $user_id) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$users_assigned_area = self::__USERS_ASSIGNED_AREA;
		$sql = '';
		$sql .= "SELECT COUNT(*) as count
			FROM $tbl_name e
			LEFT JOIN (
				SELECT `establishment_id`,`status`,`date_created`
				FROM `icir`
				ORDER BY `date_created` DESC LIMIT 1
			) i ON i.establishment_id = e.establishment_id
			WHERE e.department_id = $department AND e.assigned_inspector_id = $user_id";
			if($province_id) {
				$sql .= " AND e.province = $province_id";
			}
			if($province_id) {
				$sql .= " AND e.municipality = $municipality_id";
			}
			if($month_id) {
				$sql .= " AND MONTH(i.date_created) = $month_id";
			}
			if($status) {
				$sql .= " AND i.status = '$status'";
			};
			$sql .=" GROUP BY e.establishment_id";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getlistscount_area($department, $province_id, $municipality_id, $month_id, $status, $user_id) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$users_assigned_area = self::__USERS_ASSIGNED_AREA;
		$sql = '';
		$sql .= "SELECT COUNT(*) as count
			FROM $tbl_name e
			LEFT JOIN (
				SELECT `establishment_id`,`status`,`date_created`
				FROM `icir`
				ORDER BY `date_created` DESC LIMIT 1
			) i ON i.establishment_id = e.establishment_id
			WHERE e.department_id = $department AND e.municipality IN (
				SELECT `municipality_id`
				FROM $users_assigned_area
				WHERE `inspector_id` = $user_id
			)";
			if($province_id) {
				$sql .= " AND e.province = $province_id";
			}
			if($province_id) {
				$sql .= " AND e.municipality = $municipality_id";
			}
			if($month_id) {
				$sql .= " AND MONTH(i.date_created) = $month_id";
			}
			if($status) {
				$sql .= " AND i.status = '$status'";
			};
			$sql .=" GROUP BY e.establishment_id";
		$query = $this->db->query($sql);
		return $query->result();
	}

    public function getlistscount_nb($department, $province_id, $municipality_id, $month_id, $status, $user_id) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$users_assigned_nb = self::__USERS_ASSIGNED_NB;
		$sql = '';
		$sql .= "SELECT COUNT(*) as count
			FROM $tbl_name e
			LEFT JOIN (
				SELECT `establishment_id`,`status`,`date_created`
				FROM `icir`
				ORDER BY `date_created` DESC LIMIT 1
			) i ON i.establishment_id = e.establishment_id
			WHERE e.department_id = $department AND e.nature_business IN (
				SELECT `nb_specsubtype_id`
				FROM $users_assigned_nb
				WHERE `inspector_id` = $user_id
			)";
			if($province_id) {
				$sql .= " AND e.province = $province_id";
			}
			if($province_id) {
				$sql .= " AND e.municipality = $municipality_id";
			}
			if($month_id) {
				$sql .= " AND MONTH(i.date_created) = $month_id";
			}
			if($status) {
				$sql .= " AND i.status = '$status'";
			};
			$sql .=" GROUP BY e.establishment_id";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_user_nb($user_id) {
		$nature_business = self::__NB_SPEC_SUBTYPE;
		$users_assigned_nb = self::__USERS_ASSIGNED_NB;
		$sql = '';
		$sql .= "SELECT
				nb.id,
				nb.specific_subtype
			FROM $users_assigned_nb u
			LEFT JOIN $nature_business nb ON nb.id = u.nb_specsubtype_id
			WHERE u.inspector_id = $user_id";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function get_user_area($user_id) {
		$municipality = self::__TABLE_MUNICIPALITY;
		$users_assigned_area = self::__USERS_ASSIGNED_AREA;
		$sql = '';
		$sql .= "SELECT
				m.id,
				m.municipality
			FROM $users_assigned_area u
			LEFT JOIN $municipality m ON m.id = u.municipality_id
			WHERE u.inspector_id = $user_id";
		$query = $this->db->query($sql);
		return $query->result();
	}

    public function getprovinces() {
		$tbl_name = self::__TABLE_PROVINCE;
		$sql = "SELECT
                p.id,
                p.province
			FROM $tbl_name p";
		$query = $this->db->query($sql);
		return $query->result();
	}

    public function getmunicipality($province_id) {
		$tbl_name = self::__TABLE_MUNICIPALITY;
		$sql = "SELECT
                m.id as municipality_id,
                m.province as province_id,
                p.province as province_name,
                m.municipality as municipality_name
			FROM $tbl_name m
			LEFT JOIN province p ON p.id = m.province
			WHERE m.province = $province_id";
		$query = $this->db->query($sql);
		return $query->result();
	}

    public function get_establishment($data) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$sql = "SELECT
                e.establishment_id,
				e.name,
				e.proponent,
				e.province,
				e.municipality,
				e.barangay,
				e.psic_code,
				e.product_name,
				e.longitude,
				e.latitude,
				e.nature_business as nb_spec_subtype,
				st.id as nb_subtype,
				t.id as nb_type,
				e.year_stablished,
				e.operating_hours_hour,
				e.operating_days_week,
				e.operating_days_year,
				e.name_contact_person,
				e.position_contact_person,
				e.name_managing_head,
				e.name_pco,
				e.pco_accreditation_no,
				e.no_personnel,
				e.pco_effectivity_date,
				e.phone_no,
				e.email_address,
				e.status
			FROM $tbl_name e
			LEFT JOIN nature_business_spec_subtype sst ON sst.id = e.nature_business
			LEFT JOIN nature_business_subtype st ON st.id = sst.subtype_id
			LEFT JOIN nature_business_type t ON t.id = sst.type_id
            WHERE e.establishment_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function add_establishment($data) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$sql = '';
		$sql .= "INSERT INTO `$tbl_name`
            (
                `name`,
				`province`,
				`municipality`,
				`barangay`,
				`psic_code`,
				`longitude`,
				`latitude`,
				`nature_business`,
				`year_stablished`,
				`operating_hours_hour`,
				`operating_days_week`,
				`operating_days_year`,
				`name_contact_person`,
				`position_contact_person`,
				`name_managing_head`,
				`name_pco`,
				`pco_accreditation_no`,
				`no_personnel`,
				`pco_effectivity_date`,
				`phone_no`,
				`email_address`,
				`date_created`
            ) VALUES( ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW() )";
		$this->db->query($sql, $data);
		$result_id = $this->db->insert_id();
		return $result_id;
	}

    public function update_establishment($establishment_id, $data) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$sql = '';
		$sql .= "UPDATE $tbl_name e
            SET e.name = ?,
                e.province = ?,
                e.municipality = ?,
                e.barangay = ?,
                e.psic_code = ?,
                e.product_name = ?,
                e.longitude = ?,
                e.latitude = ?,
                e.nature_business = ?,
                e.year_stablished = ?,
                e.operating_hours_hour = ?,
                e.operating_days_week = ?,
                e.operating_days_year = ?,
                e.name_contact_person = ?,
                e.position_contact_person = ?,
                e.name_managing_head = ?,
                e.name_pco = ?,
                e.pco_accreditation_no = ?,
                e.no_personnel = ?,
                e.pco_effectivity_date = ?,
                e.phone_no = ?,
                e.email_address = ?,
                e.date_updated = NOW()
            WHERE e.establishment_id = $establishment_id";
		$this->db->query($sql, $data);
		$affected_rows = $this->db->affected_rows();
		$action = 'update';
		$result = array(
				'action' => $action,
				'affected_rows' => $affected_rows
			);

		return $result;
	}

    public function get_establishment_products($data) {
		$tbl_name = self::__TABLE_ESTABLISHMENT_PRODUCTS;
		$sql = "SELECT
                *
			FROM $tbl_name ep
            WHERE ep.establishment_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

    public function add_establishment_products($data) {
		$tbl_name = self::__TABLE_ESTABLISHMENT_PRODUCTS;
		$sql = '';
		$sql .= "INSERT INTO `$tbl_name`
            (
                `establishment_id`,
                `fom_type`,
                `product_lines`,
                `production_rate`,
                `actual_production_rate`,
                `date_updated`
            ) VALUES( ?, ?, ?, ?, ?, NOW() )";
		$this->db->query($sql, $data);
		$result_id = $this->db->insert_id();
		return $result_id;
	}

    public function update_establishment_products($data) {
		$tbl_name = self::__TABLE_ESTABLISHMENT_PRODUCTS;
		$sql = '';
		$sql .= "UPDATE $tbl_name ep
            SET ep.establishment_id = ?,
                ep.fom_type = ?,
                ep.product_lines = ?,
                ep.production_rate = ?,
                ep.actual_production_rate = ?,
                ep.date_updated = NOW()
            WHERE ep.product_id = ?";
		$this->db->query($sql, $data);
		$affected_rows = $this->db->affected_rows();
		$action = 'update';
		$result = array(
				'action' => $action,
				'affected_rows' => $affected_rows
			);

		return $result;
	}

	public function delete_establishment_products($data) {
		$tbl_name = self::__TABLE_ESTABLISHMENT_PRODUCTS;
		$sql = '';
		$sql = "DELETE FROM `$tbl_name`
			WHERE `product_id` = ?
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

	public function check_exist_nov($data) {
		$tbl_name = self::__TABLE_NOV;
		$sql = "SELECT
                n.nov_id
			FROM $tbl_name n
            WHERE n.establishment_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function addnov($data) {
		$tbl_name = self::__TABLE_NOV;
		$sql = '';
		$sql .= "INSERT INTO `$tbl_name`
            (
                `establishment_id`,
				`form_type_id`,
                `status_staff`,
                `date_created`
            ) VALUES( ?, ?, ?, NOW() )";
		$this->db->query($sql, $data);
		$result_id = $this->db->insert_id();
		return $result_id;
	}

	public function getformtype() {
		$tbl_name = self::__USERS_FORM_TYPE;
		$sql = "SELECT
				`form_id`,
                `form_codename`,
				`form_name`
			FROM $tbl_name";
		$query = $this->db->query($sql);
		return $query->result();
	}
    /*
	*  END API
	*/

	// const __NB_SPEC_SUBTYPE = 'nature_business_spec_subtype';
	// const __NB_SUBTYPE = 'nature_business_subtype';
    // const __NB_TYPE = 'nature_business_type';

	public function getnbtype() {
		$tbl_name = self::__NB_TYPE;
		$sql = "SELECT
				`id`,
                `type`
			FROM $tbl_name";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getnbsubtype($data) {
		$tbl_name = self::__NB_SUBTYPE;
		$sql = "";
		$sql .= "SELECT
				`id`,
                `subtype`
			FROM $tbl_name";
			if(isset($data[0])) {
				$sql .= " WHERE `type_id` = ?";
			}

		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function getnbsubtype_new($data) {
		$tbl_name = self::__NB_SUBTYPE;
		$sql = "";
		$sql .= "SELECT
				`id`,
                `subtype`
			FROM $tbl_name
			WHERE `type_id` = ?";

		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function getnbspecsubtype($data) {
		$tbl_name_specsubtype = self::__NB_SPEC_SUBTYPE;
		$tbl_name_subtype = self::__NB_SUBTYPE;
		$tbl_name_type = self::__NB_TYPE;
		$sql = "";
		$sql .= "SELECT
				ss.id,
				ss.specific_subtype,
                ss.type_id,
				t.type,
				ss.subtype_id,
				st.subtype
			FROM $tbl_name_specsubtype ss
			LEFT JOIN $tbl_name_subtype st ON st.id = ss.subtype_id
			LEFT JOIN $tbl_name_type t ON t.id = ss.type_id";
		if(isset($data[0])) {
			$sql .= " WHERE ss.`subtype_id` = ?";
		} else {
			$sql .= " GROUP BY ss.id";
		}
		$query = $this->db->query($sql, $data);
		return $query->result();
		//return $this->db->last_query();
	}

	public function getnbspecsubtype_new($data) {
		$tbl_name_specsubtype = self::__NB_SPEC_SUBTYPE;
		$tbl_name_subtype = self::__NB_SUBTYPE;
		$tbl_name_type = self::__NB_TYPE;
		$sql = "";
		$sql .= "SELECT
				ss.id,
				ss.specific_subtype,
                ss.type_id,
				t.type,
				ss.subtype_id,
				st.subtype
			FROM $tbl_name_specsubtype ss
			LEFT JOIN $tbl_name_subtype st ON st.id = ss.subtype_id
			LEFT JOIN $tbl_name_type t ON t.id = ss.type_id
			WHERE ss.`subtype_id` = ?
			GROUP BY ss.id";
		/*if(isset($data[0])) {
			$sql .= " WHERE ss.`subtype_id` = ?";
		} else {
			$sql .= " GROUP BY ss.id";
		}*/
		$query = $this->db->query($sql, $data);
		return $query->result();
		//return $this->db->last_query();
	}

	public function getestablishment_report($province, $municipality, $status, $inspector, $date_from, $date_to) {
		$tbl_name = self::__TABLE_ESTABLISHMENT;
		$icir = self::__TABLE_ICIR;
		$tbl_province = self::__TABLE_PROVINCE;
		$tbl_municipality = self::__TABLE_MUNICIPALITY;
		$sql = '';
		$sql .= "SELECT
				e.name,
				p.province,
				m.municipality,
				e.barangay,
				i.status,
                i.date_created as last_inspection
			FROM $tbl_name e
			LEFT JOIN $tbl_province p ON p.id = e.province
			LEFT JOIN $tbl_municipality m ON m.id = e.municipality
			LEFT JOIN $icir i ON i.establishment_id = e.establishment_id
			WHERE e.establishment_id IS NOT NULL";
		if($status != 'no-icir' && $status != null) {
			$sql .= " AND i.status = '$status'";
		}
		if($status == 'no-icir') {
			$sql .= " AND e.establishment_id NOT IN (
					SELECT ee.establishment_id
					FROM $icir ee
				)";
		}
		if($province) {
			$sql .= " AND e.province = '$province'";
		}
		if($municipality) {
			$sql .= " AND e.municipality = '$municipality'";
		}
		if($inspector) {
			$sql .= " AND i.inspector_id = '$inspector'";
		}
		if($date_from || $date_to) {
			$sql .= " AND MONTH(i.date_created) BETWEEN MONTH('$date_from') AND MONTH('$date_to')
			AND DAY(i.date_created) BETWEEN DAY('$date_from') AND DAY('$date_to')";
		}
		$sql .= " ORDER BY i.date_created DESC";
		$query = $this->db->query($sql);
		//return $this->db->last_query($sql);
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
}
