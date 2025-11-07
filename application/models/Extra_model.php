<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Extra_model extends CI_Model {


	public function get_all_est($ins_id) {
		// $this->db->select("est.*");
		// $this->db->from("establishment est");
		// $form_survey	= "SELECT DISTINCT(establishment_id) FROM survey WHERE inspector_id = $ins_id OR inspector2_id = $ins_id";
		// $form_icir		= "SELECT DISTINCT(establishment_id) FROM icir WHERE inspector_id = $ins_id OR inspector2_id = $ins_id";
		// $form_cir_wqm	= "SELECT DISTINCT(establishment_id) FROM cir_wqm WHERE inspector_id = $ins_id OR inspector2_id = $ins_id";
		// $form_cir_eia	= "SELECT DISTINCT(establishment_id) FROM cir_eia WHERE inspector_id = $ins_id OR inspector2_id = $ins_id";
		// $form_cir_aqm	= "SELECT DISTINCT(establishment_id) FROM cir_aqm WHERE inspector_id = $ins_id OR inspector2_id = $ins_id";
		// $form_cir_hwm	= "SELECT DISTINCT(establishment_id) FROM cir_hwm WHERE inspector_id = $ins_id OR inspector2_id = $ins_id";
		// $this->db->where("
		// 	est.establishment_id in
		// 		($form_survey) OR
		// 		($form_icir) OR
		// 		($form_cir_wqm) OR
		// 		($form_cir_eia) OR
		// 		($form_cir_aqm) OR
		// 		($form_cir_hwm)
		// 	", NULL);

		// // $this->db->select('*');
		// // $this->db->from('establishment');
		// // $this->db->where_in('(SELECT distinct(establishment_id) FROM icir WHERE inspector_id = "$ins_id")');
		// // select distinct (est.id) from forms where ins_id = $ins_id
		// $query = $this->db->get();

		// // print_r($this->db->last_query());
		// return $query->result_array();
	}

	public function get_all_est_assigned_to_ins($limit = null, $start = null, $filter = array()) {
		
		foreach ($filter as $key => $value) { if (empty($value)) { unset($filter[$key]); } }

		$user_id = $this->session->userdata('user_id');
		
		// echo"<pre>"; print_r($filter); echo"</pre>";

		if($this->session->userdata('user_position_name') == 'Inspector') {

			if (!empty($filter)) {
				$filter_data = array();
				
				$this->db->select('
					est.*,
					p.province as province_name,
					m.municipality as municipality_name,
					m.district,
					nb_t.id as type_id,
					nb_t.type_code as type_code,
					nb_t.type as type_code_type,
					nb_st.id as subtype_id,
					nb_st.subtype_code as subtype_code,
					nb_st.subtype as subtype_name,
					nb_ss.id as specific_subtype_id,
					nb_ss.specific_subtype_code as specific_subtype_code,
					nb_ss.specific_subtype as specific_subtype,
					icir.inspector_id,
					icir.inspector2_id
				');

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

				$this->db->group_start();
					$this->db->where("icir.inspector_id", $user_id);
					$this->db->or_where("survey.inspector_id", $user_id);
					$this->db->or_where("cir_wqm.inspector_id", $user_id);
					$this->db->or_where("cir_eia.inspector_id", $user_id);
					$this->db->or_where("cir_aqm.inspector_id", $user_id);
					$this->db->or_where("cir_hwm.inspector_id", $user_id);
				$this->db->group_end();

				$this->db->limit($limit, $start);
				$this->db->group_by("est.establishment_id");

				$query = $this->db->get();
				// echo"<pre>"; print_r($this->db->last_query()); echo"</pre>";

				// if(array_key_exists("return_type", $filter) && $filter['return_type'] == 'count') {
				// 	return $query->num_rows();
				// } else {
				// 	return $query->result_array();
				// }

			} else { // without filter
				$this->db->select('
					est.*,
					p.province as province_name,
					m.municipality as municipality_name,
					m.district,
					nb_t.id as type_id,
					nb_t.type_code as type_code,
					nb_t.type as type_code_type,
					nb_st.id as subtype_id,
					nb_st.subtype_code as subtype_code,
					nb_st.subtype as subtype_name,
					nb_ss.id as specific_subtype_id,
					nb_ss.specific_subtype_code as specific_subtype_code,
					nb_ss.specific_subtype as specific_subtype,
					icir.inspector_id,
					icir.inspector2_id
				');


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

				$this->db->where("icir.inspector_id", $user_id);
				$this->db->or_where("survey.inspector_id", $user_id);
				$this->db->or_where("cir_wqm.inspector_id", $user_id);
				$this->db->or_where("cir_eia.inspector_id", $user_id);
				$this->db->or_where("cir_aqm.inspector_id", $user_id);
				$this->db->or_where("cir_hwm.inspector_id", $user_id);

				$this->db->limit($limit, $start);
				$this->db->group_by("est.establishment_id");
				
				// $query = $this->db->get();
				// echo"<pre>"; print_r($this->db->last_query()); echo"</pre>";
				// return $query->result_array();
			}

		} else {
			
			if (!empty($filter)) {
				

			} else {
				$this->db->select('
					est.*,
					p.province as province_name,
					m.municipality as municipality_name,
					m.district
				');
				$this->db->join('province p', 'est.province = p.id');
				$this->db->join('municipality m', 'est.municipality = m.id');
				$this->db->limit($limit, $start);
				$query = $this->db->get('establishment est');
				return $query->result_array();
			}

		}




		// if($this->session->userdata('user_position_name') == 'Inspector') {
			
			// 	$this->db->select("DISTINCT(MAX(establishment_id)) FROM survey")
			// 			 ->where("inspector_id = $user_id OR inspector2_id = $user_id")
			// 			 ->group_by("establishment_id");
			// 	$form_survey = $this->db->get_compiled_select();
							
			// 	$this->db->select("DISTINCT(establishment_id) FROM icir")
			// 			 ->where("inspector_id = $user_id OR inspector2_id = $user_id")
			// 			 ->group_by("establishment_id");
			// 	$form_icir = $this->db->get_compiled_select();
				
			// 	$this->db->select("DISTINCT(establishment_id) FROM cir_wqm")
			// 			 ->where("inspector_id = $user_id OR inspector2_id = $user_id")
			// 			 ->group_by("establishment_id");
			// 	$form_cir_wqm = $this->db->get_compiled_select();
				
			// 	$this->db->select("DISTINCT(establishment_id) FROM cir_eia")
			// 			 ->where("inspector_id = $user_id OR inspector2_id = $user_id")
			// 			 ->group_by("establishment_id");
			// 	$form_cir_eia = $this->db->get_compiled_select();
				
			// 	$this->db->select("DISTINCT(establishment_id) FROM cir_aqm")
			// 			 ->where("inspector_id = $user_id OR inspector2_id = $user_id")
			// 			 ->group_by("establishment_id");
			// 	$form_cir_aqm = $this->db->get_compiled_select();
				
			// 	$this->db->select("DISTINCT(establishment_id) FROM cir_hwm")
			// 			 ->where("inspector_id = $user_id OR inspector2_id = $user_id")
			// 			 ->group_by("establishment_id");
			// 	$form_cir_hwm = $this->db->get_compiled_select();
				
			// 	$this->db->select('
			// 		est.*,
			// 		p.province as province_name,
			// 		m.municipality as municipality_name,
			// 		m.district
			// 	');
			// 	$this->db->from("establishment est");

			// 	$this->db->join('province p', 'est.province = p.id');
			// 	$this->db->join('municipality m', 'est.municipality = m.id');
			// 	$this->db->limit($limit, $start);

			// 	$this->db->where("est.establishment_id IN
			// 		($form_icir) OR
			// 		($form_cir_wqm) OR
			// 		($form_cir_eia) OR
			// 		($form_cir_aqm) OR
			// 		($form_cir_hwm)
			// 	");

			// 	$query = $this->db->get();
			// 	echo"<pre>"; print_r($this->db->last_query()); echo"</pre>";
			// 	return $query->result_array();

		// }


		// if($this->session->userdata('user_position_name') == 'Inspector') {
			// 	echo "<pre>"; print_r($filter); echo "</pre>";
			// 	// return $user_id;

			// 	$this->db->select('
			// 		est.*,
			// 		p.province as province_name,
			// 		m.municipality as municipality_name,
			// 		m.district
			// 	');
			// 	$this->db->from("establishment est");

			// 	// $form_icir		= "SELECT DISTINCT(establishment_id) FROM icir WHERE `inspector_id` = $user_id OR `inspector2_id` = $user_id";
			// 	// $form_survey	= "SELECT DISTINCT(establishment_id) FROM survey WHERE `inspector_id` = $user_id OR `inspector2_id` = $user_id";
			// 	// $form_cir_wqm	= "SELECT DISTINCT(establishment_id) FROM cir_wqm WHERE `inspector_id` = $user_id OR `inspector2_id` = $user_id";
			// 	// $form_cir_eia	= "SELECT DISTINCT(establishment_id) FROM cir_eia WHERE `inspector_id` = $user_id OR `inspector2_id` = $user_id";
			// 	// $form_cir_aqm	= "SELECT DISTINCT(establishment_id) FROM cir_aqm WHERE `inspector_id` = $user_id OR `inspector2_id` = $user_id";
			// 	// $form_cir_hwm	= "SELECT DISTINCT(establishment_id) FROM cir_hwm WHERE `inspector_id` = $user_id OR `inspector2_id` = $user_id";

			// 	$this->db->join('province p', 'est.province = p.id');
			// 	$this->db->join('municipality m', 'est.municipality = m.id');

			// 	$this->db->limit($limit, $start);
			// 	// $this->db->where("est.establishment_id IN (
			// 	// 		($form_icir) OR
			// 	// 		($form_survey) OR
			// 	// 		($form_cir_wqm) OR
			// 	// 		($form_cir_eia) OR
			// 	// 		($form_cir_aqm) OR
			// 	// 		($form_cir_hwm)
			// 	// 	)");
				
			// 	$query = $this->db->get();
			// 	// echo"<pre>"; print_r($this->db->last_query()); echo"</pre>";
			// 	return $query->result_array();


			// 	// $this->db->select('*');
			// 	// $this->db->from('establishment');
			// 	// $this->db->where_in('(SELECT distinct(establishment_id) FROM icir WHERE inspector_id = "$user_id")');
			// 	// select distinct (est.id) from forms where user_id = $user_id
		// }

	}

}