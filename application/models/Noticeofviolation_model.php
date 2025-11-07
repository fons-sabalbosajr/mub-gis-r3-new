<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Noticeofviolation_model extends CI_Model {
  public function __construct() {
    $this->load->database();
  }

  public function getProvinces() {
    $this->db->order_by('province', 'asc');
    $query = $this->db->get('province');
    return $query->result();
  }

  public function getMunicipalities() {
    $this->db->order_by('municipality', 'asc');
    $query = $this->db->get('municipality');
    return $query->result();
  }

  public function getDistricts() {
    $this->db->where('district IS NOT NULL');
    $this->db->group_by('district');
    $this->db->order_by('district', 'asc');
    $query = $this->db->get('municipality');
    return $query->result();
  }

  public function getNatureOfBusinesses() {
    $this->db->order_by('specific_subtype', 'asc');
    $query = $this->db->get('nature_business_spec_subtype');
    return $query->result();
  }

  public function getApplicableLaws() {
    $this->db->order_by('id', 'asc');
    $query = $this->db->get('environmental_law');
    return $query->result();
  }

  public function getUserDetails($user_id) {
    $this->db->where('user_id', $user_id);
    $query = $this->db->get('users');
    return $query->row();
  }

  public function getUserDepartment($user_department) {
    $this->db->where('department_id', $user_department);
    $query = $this->db->get('users_department');
    return $query->row();
  }

  public function getNoticeOfViolationByDepartment($department) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('establishment c', 'c.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality d', 'd.id = c.municipality', 'left');
    $this->db->join('province e', 'e.id = c.province', 'left');
    $this->db->join('icir_summary_compliance f', 'f.icir_id = b.icir_id', 'inner');
    $this->db->where('b.department', $department);
    $this->db->group_by('b.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNoticeOfViolationByProvince($user_id) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('establishment c', 'c.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality d', 'd.id = c.municipality', 'left');
    $this->db->join('province e', 'e.id = c.province', 'left');
    $this->db->join('icir_summary_compliance f', 'f.icir_id = b.icir_id', 'inner');
    $this->db->join('users_assigned_area g', 'g.municipality_id = c.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->group_by('b.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function fetchAllNoticeofViolations() {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('establishment c', 'c.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality d', 'd.id = c.municipality', 'left');
    $this->db->join('province e', 'e.id = c.province', 'left');
    $this->db->join('icir_summary_compliance f', 'f.icir_id = b.icir_id', 'inner');
    $this->db->group_by('b.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function fetchEstablishmentDetails($id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->where('a.establishment_id', $id);
    $query = $this->db->get();
    return $query->result();
  }

  public function getEstablishmentDetails($id) {
    $this->db->select('a.*,b.*,c.*,d.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->where('a.establishment_id', $id);
    $query = $this->db->get();
    return $query->result();
  }

  public function getNoticeViolationInfo($id) {
    $this->db->where('nov_id', $id);
    $query = $this->db->get('notice_violation');
    return $query->row();
  }

  public function getICIRInfo($id) {
    $this->db->where('establishment_id', $id);
    $query = $this->db->get('icir');
    return $query->row();
  }

  public function getICIRSummaryComplianceInfo($id) {
    $this->db->where('icir_id', $id);
    $query = $this->db->get('icir_summary_compliance');
    return $query->row();
  }

  public function fetchNoticeViolation($id) {
    $this->db->where('nov_id', $id);
    $query = $this->db->get('notice_violation');
    return $query->result();
  }

  public function fetchUserName($user_id) {
    $this->db->where('user_id', $user_id);
    $query = $this->db->get('users');
    return $query->row();
  }

  public function fetchICIRDetails($id) {
    $this->db->where('icir_id', $id);
    $query = $this->db->get('icir');
    return $query->result();
  }

  public function fetchDepartments() {
    $query = $this->db->get('users_department');
    return $query->result();
  }

  public function addNoticeofViolationHistoryLogs($id, $history_logs) {
    $data = array (
      'history_logs' => $history_logs
    );

    $this->db->where('nov_id', $id);
    $this->db->update('notice_violation', $data);
  }

  public function updateNoticeofViolationHistoryLogs($id, $history_logs) {
    $data = array (
      'history_logs' => $history_logs
    );

    $this->db->where('nov_id', $id);
    $this->db->update('notice_violation', $data);
  }

  public function updateNoticeofViolationStatusStaff($id) {
    $data = array (
      'status_staff' => $this->input->post('status')
    );

    $this->db->where('nov_id', $id);
    $this->db->update('notice_violation', $data);
  }

  public function updateNoticeofViolationStatusChief($id) {
    $data = array (
      'status_chief' => $this->input->post('status')
    );

    $this->db->where('nov_id', $id);
    $this->db->update('notice_violation', $data);
  }

  public function updateNoticeofViolationStatusDirector($id) {
    $data = array (
      'status_director' => $this->input->post('status')
    );

    $this->db->where('nov_id', $id);
    $this->db->update('notice_violation', $data);
  }

  public function updateNoticeofViolationStatusChiefPending($id) {
    $pending_text = 'pending';

    $data = array (
      'status_chief' => $pending_text
    );

    $this->db->where('nov_id', $id);
    $this->db->update('notice_violation', $data);
  }

  public function updateNoticeofViolationStatusChiefDeclined($id) {
    $declined_text = 'declined';

    $data = array (
      'status_chief' => $declined_text
    );

    $this->db->where('nov_id', $id);
    $this->db->update('notice_violation', $data);
  }

  public function updateNoticeofViolationStatusDirectorPending($id) {
    $pending_text = 'pending';

    $data = array (
      'status_director' => $pending_text
    );

    $this->db->where('nov_id', $id);
    $this->db->update('notice_violation', $data);
  }

  public function updateNoticeofViolationStatusDirectorDeclined($id) {
    $declined_text = 'declined';

    $data = array (
      'status_director' => $declined_text
    );

    $this->db->where('nov_id', $id);
    $this->db->update('notice_violation', $data);
  }

  public function updateDepartmentAssigned($id, $department_name) {
    $data = array (
      'department' => $department_name
    );

    $this->db->where('establishment_id', $id);
    $this->db->update('icir', $data);
  }

  public function updateNoticeofViolationConferenceInformation($nov_id) {
    $data = array (
      'conference_date' => $this->input->post('meeting_date'),
      'conference_email' => $this->input->post('meeting_email'),
      'conference_phone' => $this->input->post('meeting_number'),
      'conference_id' => $this->input->post('meeting_id'),
      'conference_password' => $this->input->post('meeting_passcode'),
      'conference_link' => $this->input->post('meeting_link')
    );

    $this->db->where('nov_id', $nov_id);
    $this->db->update('notice_violation', $data);
  }

  public function updateNoticeofViolationConferenceInformationWithQR($nov_id, $qr_filename) {
    $data = array (
      'conference_date' => $this->input->post('meeting_date'),
      'conference_email' => $this->input->post('meeting_email'),
      'conference_phone' => $this->input->post('meeting_number'),
      'conference_id' => $this->input->post('meeting_id'),
      'conference_password' => $this->input->post('meeting_passcode'),
      'conference_link' => $this->input->post('meeting_link'),
      'conference_qr' => $qr_filename
    );

    $this->db->where('nov_id', $nov_id);
    $this->db->update('notice_violation', $data);
  }

  public function getICIRDetails($id) {
    $this->db->where('icir_id', $id);
    $query = $this->db->get('icir');
    return $query->row();
  }

  public function getICIRSummaryCompliance($id) {
    $this->db->where('icir_id', $id);
    $query = $this->db->get('icir_summary_compliance');
    return $query->row();
  }

  public function getPermitsList() {
    $query = $this->db->get('permits');
    return $query->result();
  }

  public function getICIRPermitsList($id) {
    $this->db->where('icir_id', $id);
    $query = $this->db->get('icir_permits');
    return $query->result();
  }

  public function getNoticeViolation($id) {
    $this->db->where('nov_id', $id);
    $query = $this->db->get('notice_violation');
    return $query->row();
  }

  public function getMunicipalityName($municipality_id) {
    $this->db->where('id', $municipality_id);
    $query = $this->db->get('municipality');
    return $query->row();
  }

  public function getProvinceName($province_id) {
    $this->db->where('id', $province_id);
    $query = $this->db->get('province');
    return $query->row();
  }

  public function getNOVDepartmentByProvince($province, $department) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByMunicipality($municipality, $department) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByDistrict($district, $department) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('e.district', $district);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByDateOfInspection($date, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByApplicableLaw($law, $department) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceMunicipality($province, $municipality, $department) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceDistrict($province, $district, $department) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceDateOfInspection($province, $date, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceApplicableLaw($province, $law, $department) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByMunicipalityDistrict($municipality, $district, $department) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByMunicipalityDateOfInspection($municipality, $date, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByMunicipalityApplicableLaw($municipality, $law, $department) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByDistrictDateOfInspection($district, $date, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('e.district', $district);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByDistrictApplicableLaw($district, $law, $department) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('e.district', $district);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByDateOfInspectionApplicableLaw($province, $date, $law, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceMunicipalityDistrict($province, $municipality, $district, $department) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceMunicipalityDateOfInspection($province, $municipality, $date, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceMunicipalityApplicableLaw($province, $municipality, $law, $department) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceDistrictDateOfInspection($province, $district, $date, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceDistrictApplicableLaw($province, $district, $law, $department) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceDateOfInspectionApplicableLaw($province, $date, $law, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByMunicipalityDistrictDateOfInspection($municipality, $district, $date, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByMunicipalityDistrictApplicableLaw($municipality, $district, $law, $department) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByMunicipalityDateApplicableLaw($municipality, $date, $law, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByDistrictDateOfInspectionApplicableLaw($district, $date, $law, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceMunicipalityDistrictDateOfInspection($province, $municipality, $district, $date, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceMunicipalityDistrictApplicableLaw($province, $municipality, $district, $law, $department) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceMunicipalityDateApplicableLaw($province, $municipality, $date, $law, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceDistrictDateOfInspectionApplicableLaw($province, $district, $date, $law, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByMunicipalityDistrictDateOfInspectionApplicableLaw($municipality, $district, $date, $law, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVDepartmentByProvinceMunicipalityDistrictDateOfInspectionApplicableLaw($province, $municipality, $district, $date, $law, $department) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.department', $department);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }





  public function getNOVProvinceByProvince($province, $user_id) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByMunicipality($municipality, $user_id) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByDistrict($district, $user_id) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('e.district', $district);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByDateOfInspection($date, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByApplicableLaw($law, $user_id) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceMunicipality($province, $municipality, $user_id) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceDistrict($province, $district, $user_id) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceDateOfInspection($province, $date, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceApplicableLaw($province, $law, $user_id) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByMunicipalityDistrict($municipality, $district, $user_id) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByMunicipalityDateOfInspection($municipality, $date, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByMunicipalityApplicableLaw($municipality, $law, $user_id) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByDistrictDateOfInspection($district, $date, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('e.district', $district);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByDistrictApplicableLaw($district, $law, $user_id) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('e.district', $district);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByDateOfInspectionApplicableLaw($date, $law, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceMunicipalityDistrict($province, $municipality, $district, $user_id) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceMunicipalityDateOfInspection($province, $municipality, $date, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceMunicipalityApplicableLaw($province, $municipality, $law, $user_id) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceDistrictDateOfInspection($province, $district, $date, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceDistrictApplicableLaw($province, $district, $law, $user_id) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceDateOfInspectionApplicableLaw($province, $date, $law, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByMunicipalityDistrictDateOfInspection($municipality, $district, $date, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByMunicipalityDistrictApplicableLaw($municipality, $district, $law, $user_id) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByMunicipalityDateApplicableLaw($municipality, $date, $law, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByDistrictDateOfInspectionApplicableLaw($district, $date, $law, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceMunicipalityDistrictDateOfInspection($province, $municipality, $district, $date, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceMunicipalityDistrictApplicableLaw($province, $municipality, $district, $law, $user_id) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceMunicipalityDateApplicableLaw($province, $municipality, $date, $law, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceDistrictDateOfInspectionApplicableLaw($province, $district, $date, $law, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByMunicipalityDistrictOfInspectionApplicableLaw($municipality, $district, $date, $law, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVProvinceByProvinceMunicipalityDistrictDateOfInspectionApplicableLaw($province, $municipality, $district, $date, $law, $user_id) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('g.inspector_id', $user_id);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }





  public function getNOVByProvince($province) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByMunicipality($municipality) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByDistrict($district) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('e.district', $district);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByDateOfInspection($date) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByApplicableLaw($law) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceMunicipality($province, $municipality) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceDistrict($province, $district) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceDateOfInspection($province, $date) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceApplicableLaw($province, $law) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByMunicipalityDistrict($municipality, $district) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByMunicipalityDateOfInspection($municipality, $date) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByMunicipalityApplicableLaw($municipality, $law) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByDistrictDateOfInspection($district, $date) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('e.district', $district);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByDistrictApplicableLaw($district, $law) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('e.district', $district);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByDateOfInspectionApplicableLaw($date, $law) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceMunicipalityDistrict($province, $municipality, $district) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceMunicipalityDateOfInspection($province, $municipality, $date) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceMunicipalityApplicableLaw($province, $municipality, $law) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceDistrictDateOfInspection($province, $district, $date) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceDistrictApplicableLaw($province, $district, $law) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceDateOfInspectionApplicableLaw($province, $date, $law) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByMunicipalityDistrictDateOfInspection($municipality, $district, $date) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByMunicipalityDistrictApplicableLaw($municipality, $district, $law) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByMunicipalityDateApplicableLaw($municipality, $date, $law) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByDistrictDateOfInspectionApplicableLaw($district, $date, $law) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceMunicipalityDistrictDateOfInspection($province, $municipality, $district, $date) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceMunicipalityDistrictApplicableLaw($province, $municipality, $district, $law) {
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceMunicipalityDateApplicableLaw($province, $municipality, $date, $law) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceDistrictDateOfInspectionApplicableLaw($province, $district, $date, $law) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->join('users_assigned_area g', 'g.municipality_id = d.municipality', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByMunicipalityDistrictOfInspectionApplicableLaw($municipality, $district, $date, $law) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }

  public function getNOVByProvinceMunicipalityDistrictDateOfInspectionApplicableLaw($province, $municipality, $district, $date, $law) {
    $datetime_start = $date . ' 00:00:00';
    $datetime_end = $date . ' 23:59:59';
    $text_one = '1';

    if ($law == '1') {
      $law_selected = 'app_law_PD_1586';
    }

    else if ($law == '2') {
      $law_selected = 'app_law_RA_6969';
    }

    else if ($law == '3') {
      $law_selected = 'app_law_RA_8749';
    }

    else if ($law == '4') {
      $law_selected = 'app_law_RA_9275';
    }

    else if ($law == '5') {
      $law_selected = 'app_law_RA_9003';
    }

    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*');
    $this->db->from('notice_violation a');
    $this->db->join('icir b', 'b.establishment_id = a.establishment_id', 'left');
    $this->db->join('icir_summary_compliance c', 'c.icir_id = b.icir_id', 'left');
    $this->db->join('establishment d', 'd.establishment_id = b.establishment_id', 'left');
    $this->db->join('municipality e', 'e.id = d.municipality', 'left');
    $this->db->join('province f', 'f.id = d.province', 'left');
    $this->db->where('b.' . $law_selected, $text_one);
    $this->db->where('b.date_inspection >=', $datetime_start);
    $this->db->where('b.date_inspection <=', $datetime_end);
    $this->db->where('e.district', $district);
    $this->db->where('e.municipality', $municipality);
    $this->db->where('f.province', $province);
    $this->db->group_by('d.establishment_id');
    $query = $this->db->get();
    return $query->result();
  }
}
