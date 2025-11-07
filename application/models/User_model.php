<?php

defined('BASEPATH') OR exit('No direct script access allowed');



class User_model extends CI_Model {



	const __TABLE_USER = 'users';
	const __TABLE_USER_ROLE = 'user_role';
	const __TABLE_DEPARTMENT = 'users_department';
	const __TABLE_MUNICIPALITY = 'municipality';
	const __TABLE_POSITION = 'users_positions';
	const __TABLE_NOTIFICATION = 'notifcations';
    const __USERS_ASSIGNED_AREA = 'users_assigned_area';
    const __USERS_ASSIGNED_NB = 'users_assigned_nb';
	const __NB_SPEC_SUBTYPE = 'nature_business_spec_subtype';
	const __NB_SUBTYPE = 'nature_business_subtype';
    const __NB_TYPE = 'nature_business_type';

	const __SALT = 'npM579vQ';


	// public function create($region, $usr, $pwd, $fname, $lname, $position_id, $email, $department) {
		// 	$tbl_user = self::__TABLE_USER;
		// 	$data[] = $region;
		// 	$data[] = $usr;
		// 	$data[] = sha1($pwd . self::__SALT);
		// 	$data[] = $fname;
		// 	$data[] = $lname;
		// 	$data[] = $position_id;
		// 	$data[] = $email;
		// 	$data[] = $department;
		// 	$sql = "INSERT INTO `$tbl_user`
		// 		(	
		// 			`region`,
		// 			`username`,
		// 			`password`,
		// 			`firstname`,
		// 			`lastname`,
		// 			`position_id`,
		// 			`email`,
		// 			`department`,
		// 			`date_created`
		// 		) VALUES(?, ?, ?, ?, ?, ?, ?, ?, NOW() )";
		// 	$this->db->query($sql, $data);
		// 	$id = $this->db->insert_id();
		// 	$action = 'insert';
		// 	$result = array(
		// 			'action' => $action,
		// 			'id' => $id
		// 		);
		// 	return $result;
	// }

	public function create($data, $pwd) {

		$data['password'] = sha1($pwd . self::__SALT);
		// $data['municipality'] = $municipality;

		$tbl_user = self::__TABLE_USER;
		$this->db->insert($tbl_user, $data);
		
		// echo "</pre>"; print_r($data); echo "</pre>";
		// exit();

		$id = $this->db->insert_id();
		$action = 'insert';
		$result = array(
				'action' => $action,
				'id' => $id
			);
		return $result;
	}

	public function add_assigned_area($data) {
		$tbl_name = self::__USERS_ASSIGNED_AREA;
		$sql = '';
		$sql .= "INSERT INTO `$tbl_name`
            (	
                `inspector_id`,
				`municipality_id`,
				`date_created`
            ) VALUES( ?, ?, NOW() )";
		$this->db->query($sql, $data);
		$result_id = $this->db->insert_id();
		return $result_id;
	}

	public function checknbexist($id,$data){
		$this->db->where('inspector_id',$id);
		$this->db->where('nb_specsubtype_id',$data);
		$query = $this->db->get('users_assigned_nb');
		if ($query->num_rows() > 0){
			return true;
		}
		else{
			return false;
		}
	}

	public function add_assigned_nb($data) {
		$tbl_name = self::__USERS_ASSIGNED_NB;
		$sql = '';
		$sql .= "INSERT INTO `$tbl_name`
            (	
                `inspector_id`,
				`nb_specsubtype_id`,
				`date_created`
            ) VALUES( ?, ?, NOW() )";
		$this->db->query($sql, $data);
		$result_id = $this->db->insert_id();
		return $result_id;
	}


	public function update($data, $userid) {
		$tbl_user = self::__TABLE_USER;
		$sql = "UPDATE $tbl_user u
			SET u.signature = ?,
			u.name_extension = ?,
			u.firstname = ?,
			u.middlename_initial = ?,
			u.lastname = ?,
			u.suffix = ?,
			u.position_id = ?,
			u.department_id = ?,
			u.email = ?,
			u.username = ?,
			u.date_updated = NOW()
			WHERE u.user_id = $userid
			LIMIT 1";
		$this->db->query($sql, $data);
		$action = 'update';
		$result = array(
				'action' => $action,
				'id' => $userid
			);
		return $result;
	}

	public function updatePassword($userid, $npwd) {
		$tbl_user = self::__TABLE_USER;
		$data[] = sha1($npwd . self::__SALT);
		$data[] = $userid;
		$sql = "UPDATE `$tbl_user` u
			SET u.password = ?
			WHERE u.user_id = ?
			LIMIT 1";
		$this->db->query($sql, $data);
		$action = 'update';
		$result = array(
				'action' => $action,
				'id' => $userid
			);
		return $result;
	}
	public function redoPass($userid) {
		$tbl_user = self::__TABLE_USER;
		$data[] = $userid;
		$sql = "UPDATE `$tbl_user` u
			SET u.password = null
			WHERE u.user_id = ?
			LIMIT 1";
		$this->db->query($sql, $data);
		$action = 'update';
		$result = array(
				'action' => $action,
				'id' => $userid
			);
		return $result;
	}

	public function delete($id) {
		$tbl_user = self::__TABLE_USER;
		$data[] = $id;
		$sql = "DELETE FROM `$tbl_user`
			WHERE `user_id` = ? 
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

	public function signin($username, $password) {
		$tbl_user = self::__TABLE_USER;
		$data[] = $username;
		$data[] = sha1($password . self::__SALT);
		$sql = "SELECT 
			`user_id`
			FROM `$tbl_user`
			WHERE `username` = ?
			AND `password` = ?
			LIMIT 1";
		$query = $this->db->query($sql, $data);
		$result = $query->result();
		$id = 0;
		foreach($result as $row) { $id = $row->user_id; }
		return (int) $id;
	}

    public function user_count() {
		$tbl_user = self::__TABLE_USER;
        return $this->db->count_all($tbl_user);
    }

	public function find($id) {
		$tbl_user = self::__TABLE_USER;
		$data[] = $id;
		$sql = "SELECT
			u.user_id,
			u.region,
			u.username,
			u.firstname,
			u.lastname,
			d.department_name as department,
			d.department_id,
			d.province_id,
			t.id as position_id,
			t.position_name,
			t.action_level
			FROM $tbl_user u
			LEFT JOIN users_department d ON d.department_id = u.department_id
			LEFT JOIN users_positions t ON t.id = u.position_id
			WHERE u.user_id = ? 
			LIMIT 1";
		$query = $this->db->query($sql, $data);
		$result = $query->result();
		return $result;

	}

	// public function findall() {
	// 	$tbl_user = self::__TABLE_USER;
	// 	$tbl_user_role = self::__TABLE_USER_ROLE;
	// 	$sql = "SELECT
	// 		u.user_id,
	// 		u.region,
	// 		u.username,
	// 		u.firstname,
	// 		u.lastname,
	// 		t.position_name,
	// 		t.action_level,
	// 		t.description,
	// 		u.email,
	// 		d.department_name as department,
	// 		u.date_created
	// 		FROM $tbl_user u
	// 		LEFT JOIN users_department d ON d.department_id = u.department_id
	// 		LEFT JOIN users_positions t ON t.id = u.position_id
	// 		ORDER BY u.user_id ASC";
	// 	$query = $this->db->query($sql);
	// 	$result = $query->result();
	// 	return $result;
	// }

    public function findall($limit, $start) {
        $this->db->select('
			u.user_id,
			u.region,
			u.username,
			u.firstname,
			u.lastname,
			u.email,
			u.date_created,
			t.position_name,
			t.action_level,
			t.description,
			d.department_name as department');
        $this->db->from('users as u');
        $this->db->join('users_department as d', 'd.department_id = u.department_id', 'left');
        $this->db->join('users_positions as t', 't.id = u.position_id', 'left');
        $this->db->group_by("u.user_id");
        $this->db->order_by('u.user_id', 'ASC');
        $this->db->limit($limit, $start);
        $query = $this->db->get(self::__TABLE_USER);

        // return $this->db->last_query();
        return $query->result();
    }

	public function findbyid($data) {
		$tbl_user = self::__TABLE_USER;
		$sql = "SELECT
			u.*,
			t.position_name,
			t.action_level,
			t.description,
			d.department_name as department
			FROM $tbl_user u
			LEFT JOIN users_department d ON d.department_id = u.department_id
			LEFT JOIN users_positions t ON t.id = u.position_id
			WHERE u.user_id = ?";
		$query = $this->db->query($sql, $data);
		$result = $query->result();
		return $result;	
	}

	public function get_assigned_area($data) {
		$tbl_user = self::__USERS_ASSIGNED_AREA;
		$sql = "SELECT
			a.inspector_id,
			a.municipality_id,
			m.municipality
			FROM $tbl_user a
			LEFT JOIN municipality m ON m.id = a.municipality_id
			WHERE a.inspector_id = ?";
		$query = $this->db->query($sql, $data);
		$result = $query->result();
		return $result;	
	}

	public function get_assigned_nb($data) {
		$tbl_user = self::__USERS_ASSIGNED_NB;
		$tbl_name_specsubtype = self::__NB_SPEC_SUBTYPE;
		$tbl_name_subtype = self::__NB_SUBTYPE;
		$tbl_name_type = self::__NB_TYPE;
		$sql = "SELECT
			n.id,
			n.inspector_id,
			n.nb_specsubtype_id as specific_subtype_id,
			ss.specific_subtype,
			st.id as subtype_id,
			st.subtype,
			t.id as type_id,
			t.type
			FROM $tbl_user n
			LEFT JOIN $tbl_name_specsubtype ss ON ss.id = n.nb_specsubtype_id
			LEFT JOIN $tbl_name_subtype st ON st.id = ss.subtype_id
			LEFT JOIN $tbl_name_type t ON t.id = ss.type_id
			WHERE n.inspector_id = ?";
		$query = $this->db->query($sql, $data);
		$result = $query->result();
		return $result;	
	}

	public function getDeptTypes($username) {
		$this->db->select('u.user_id, u.username, u.position_id, u.department_id, ud.department_name');
		$this->db->from('users as u');
		$this->db->join('users_department as ud', 'ud.department_id = u.department_id', 'left');
		$this->db->where('u.username', $username);
		$this->db->group_by("u.username");
		$query = $this->db->get();
		
		foreach ($query->result_array() as $row) {
			// return $row;
			if ($row['department_id'] == '1' || $row['department_id'] == '2' || $row['department_id'] == '12' || $row['department_id'] == '13') { return 'EMED'; } // EMED DEPT.
			elseif ($row['department_id'] == '11') { return 'MANILA BAY UNIT'; } // MANILA BAY UNIT DEPT.
			elseif ($row['department_id'] == '14') { return 'NOV'; } // NOV DEPT.
			else { return 'PEMU'; } // PEMU DEPT.
		}
	}

	public function getDepartmentLists(){
		$tbl_department = self::__TABLE_DEPARTMENT;
		$sql = "SELECT
					*
				FROM $tbl_department";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getPositionLists(){
		$tbl_name = self::__TABLE_POSITION;
		$sql = "SELECT
					*
				FROM $tbl_name";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getMunicipalities(){
		$tbl_name = self::__TABLE_MUNICIPALITY;
		$sql = "SELECT
					*
				FROM $tbl_name";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getUserAccessLists(){
		$tbl_user_role = self::__TABLE_USER_ROLE;
		$sql = "SELECT
					*
				FROM $tbl_user_role";
		$query = $this->db->query($sql);
		return $query->result();
	}

	public function getUserAccessListsId($data){
		$tbl_user_role = self::__TABLE_USER_ROLE;
		$sql = "SELECT
					*
				FROM $tbl_user_role
				WHERE user_role_id = ?";
		$query = $this->db->query($sql, $data);
		return $query->result();
	}

	public function getUserAccessListsName(){
		$tbl_user_role = self::__TABLE_USER_ROLE;
		$sql = "SELECT
					r.user_role_id,
					r.user_role_name
				FROM $tbl_user_role r";
		$query = $this->db->query($sql);
		return $query->result();
	}

	//check user password before truncate
	public function checkTruncatePassword($password) {
		$tbl_user = self::__TABLE_USER;
		$data[] = sha1($password . self::__SALT);
		$sql = "SELECT 
			`user_id`
			FROM `$tbl_user`
			WHERE `password` = ?
			LIMIT 1";
		$query = $this->db->query($sql, $data);
		$result = $query->result();
		$return = 0;
		if ($result) {
			$return = 1;
		}
		return $return;
	}

	public function getemailrecipient($recipient) {
		$tbl_user = self::__TABLE_USER;
		$sql = "SELECT 
			u.email
			FROM `$tbl_user` u
			LEFT JOIN users_positions t ON t.id = u.position_id
			WHERE t.action_level = $recipient";
		$query = $this->db->query($sql);
		$result = $query->result();
		return $result;
	}

	public function systemNotif($data) {
		$tbl_name = self::__TABLE_NOTIFICATION;
		$sql = "INSERT INTO `$tbl_name`
			(
				`recipient_action_level`,
                `user_id`,
                `region`,
                `content`,
                `status`,
				`date_added`
			) VALUES(?, ?, ?, ?, ?, NOW())";
		$this->db->query($sql, $data);
		$insert_id = $this->db->insert_id();
		return $insert_id;

	}

	public function getNotification($region, $recipient) {
		$tbl_name = self::__TABLE_NOTIFICATION;
		$sql = "";
		$sql .= "SELECT 
			n.*,
			u.firstname,
			u.lastname
			FROM `$tbl_name` n
			LEFT JOIN users u ON u.user_id = n.user_id
			LEFT JOIN users_positions t ON t.id = u.position_id
			WHERE n.recipient_action_level = $recipient";
		if($region) {
			$sql .= " AND n.region = '$region'";
		}
			$sql .= " LIMIT 10";
		$query = $this->db->query($sql);
		// return $this->db->last_query();
		$result = $query->result();
		return $result;
	}
	
	public function importusers($data) {
		$tbl_user = self::__TABLE_USER;
		$sql = "INSERT INTO `$tbl_user`
			(	
				`region`,
				`username`,
				`password`,
				`name_extension`,
				`firstname`,
				`middlename_initial`,
				`lastname`,
				`suffix`,
				`department_id`,
				`position_id`,
				`email`,
				`signature`,
				`status`,
				`login_status`,
				`date_created`
			) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW() )";
		$this->db->query($sql, $data);
		$id = $this->db->insert_id();
		$action = 'insert';
		$result = array(
				'action' => $action,
				'id' => $id
			);
		return $result;
	}

	public function getinspectorslists() {
		$tbl_name = self::__TABLE_USER;
		$sql = "";
		$sql .= "SELECT 
			u.user_id,
			u.firstname,
			u.lastname
			FROM `$tbl_name` u
			WHERE u.position_id = 1
			ORDER BY u.firstname ASC";
			
		$query = $this->db->query($sql);
		// return $this->db->last_query();
		$result = $query->result();
		return $result;
	}

	/*
	*  START API
	*/ 
	
	public function login($data) {
		$tbl_name = self::__TABLE_USER;
		$sql = "SELECT
				u.user_id,
				u.username,
				u.name_extension,
				u.firstname,
				u.middlename_initial,
				u.lastname,
				u.suffix,
				p.position_name,
				u.department_id,
				d.department_name,
				u.status,
				u.date_created
			FROM $tbl_name u
			LEFT JOIN users_positions p ON p.id = u.position_id
			LEFT JOIN users_department d ON d.department_id  = u.department_id
			WHERE u.username = ?
			AND u.password = ?
			-- AND u.login_status = 0
			LIMIT 1";
		$query = $this->db->query($sql, $data);
		//return $this->db->last_query();
		return $query->result();
	}

	/*
	*  END API
	*/ 
}