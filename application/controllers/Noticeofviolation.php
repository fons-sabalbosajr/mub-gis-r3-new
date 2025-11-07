<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Noticeofviolation extends CI_Controller {
  public function __construct() {
    parent::__construct();
    if(!$this->__user->is_authenticated()) { redirect('secure/login', 'refresh'); exit(); }

    $this->load->model('Noticeofviolation_model');
  }

  public function index() {
    $data = array(
			'pageId'			=> 'pdfviews',
			'title'				=> 'Notice of Violation',
    );

    $user_id = $this->session->userdata('user_id');

    $user_details = $this->Noticeofviolation_model->getUserDetails($user_id);
    $user_position_id = $user_details->position_id;
    $user_department_id = $user_details->department_id;

    if ($user_position_id == '1') {
      $department_data = $this->Noticeofviolation_model->getUserDepartment($user_department_id);
      $department = $department_data->department_name;

      $data['nov'] = $this->Noticeofviolation_model->getNoticeOfViolationByDepartment($department);
    }

    // else if ($user_position_id == '9') {
    //   $department_data = $this->Noticeofviolation_model->getUserDepartment($user_department_id);
    //   $department = $department_data->department_name;
    //
    //   $data['nov'] = $this->Noticeofviolation_model->getNoticeOfViolationByDepartment($department);
    // }

    else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5') {
      $data['nov'] = $this->Noticeofviolation_model->getNoticeOfViolationByProvince($user_id);
    }

    else {
      $data['nov'] = $this->Noticeofviolation_model->fetchAllNoticeofViolations();
    }

    $data['position_id'] = $user_position_id;
    $data['department_id'] = $user_department_id;
    $data['provinces'] = $this->Noticeofviolation_model->getProvinces();
    $data['municipalities'] = $this->Noticeofviolation_model->getMunicipalities();
    $data['districts'] = $this->Noticeofviolation_model->getDistricts();
    $data['natures'] = $this->Noticeofviolation_model->getNatureOfBusinesses();
    $data['laws'] = $this->Noticeofviolation_model->getApplicableLaws();
    $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

    $data['exppermits']		= $this->dashboard_model->getExpiredLists(10, $page);

    $this->global_data->templater('pdf_view/all', $data);
  }

  public function view($nov_id) {
    $data = array(
			'pageId'			=> 'pdfviews',
			'title'				=> 'Notice of Violation',
    );

    $user_id = $this->session->userdata('user_id');

    $user_details = $this->Noticeofviolation_model->getUserDetails($user_id);
    $user_position_id = $user_details->position_id;
    $user_department_id = $user_details->department_id;

    $nov_data = $this->Noticeofviolation_model->getNoticeViolationInfo($nov_id);
    $establishment_id = $nov_data->establishment_id;
    $icir_data = $this->Noticeofviolation_model->getICIRInfo($establishment_id);
    $icir_id = $icir_data->icir_id;

    $data['establishment'] = $this->Noticeofviolation_model->fetchEstablishmentDetails($establishment_id);
    $data['notice_violation'] = $this->Noticeofviolation_model->fetchNoticeViolation($nov_id);
    $data['icir_details'] = $this->Noticeofviolation_model->fetchICIRDetails($icir_id);
    $data['departments'] = $this->Noticeofviolation_model->fetchDepartments();

    $data['position_id'] = $user_position_id;
    $data['department_id'] = $user_department_id;
    $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

    $data['exppermits']		= $this->dashboard_model->getExpiredLists(10, $page);

    $this->global_data->templater('pdf_view/view', $data);
  }

  public function UpdateStatusStaff($id, $user_id) {
    $user_data = $this->Noticeofviolation_model->fetchUserName($user_id);
    $firstname = $user_data->firstname;
    $middlename_initial = $user_data->middlename_initial;
    $lastname = $user_data->lastname;

    if ($middlename_initial != '') {
      $user_fullname = $firstname . ' ' . $middlename_initial . '. ' . $lastname;
    }

    else {
      $user_fullname = $firstname . ' ' . $lastname;
    }

    $notice_vilation_data = $this->Noticeofviolation_model->fetchNoticeViolation($id);
    $history_logs = $notice_vilation_data[0]->history_logs;

    if ($history_logs != '') {
      $history_logs = substr($history_logs, 1, -1);
    }

    $date_today = date("Y-m-d");

    $json_array = array (
      'status' => $this->input->post('status'),
      'user' => $user_fullname,
      'comment' => $this->input->post('remarks'),
      'date' => $date_today
    );

    $new_history_logs = '[' . $history_logs . ',' . json_encode($json_array) . ']';

    $status = $this->input->post('status');

    $this->Noticeofviolation_model->addNoticeofViolationHistoryLogs($id, $new_history_logs);
    $this->Noticeofviolation_model->updateNoticeofViolationStatusStaff($id);

    if ($status == 'approved') {
      $this->Noticeofviolation_model->updateNoticeofViolationStatusChiefPending($id);
    }

    redirect('noticeofviolation/view/' . $id);
  }

  public function UpdateStatusChief($id, $user_id) {
    $user_data = $this->Noticeofviolation_model->fetchUserName($user_id);
    $firstname = $user_data->firstname;
    $middlename_initial = $user_data->middlename_initial;
    $lastname = $user_data->lastname;

    if ($middlename_initial != '') {
      $user_fullname = $firstname . ' ' . $middlename_initial . '. ' . $lastname;
    }

    else {
      $user_fullname = $firstname . ' ' . $lastname;
    }

    $notice_vilation_data = $this->Noticeofviolation_model->fetchNoticeViolation($id);
    $history_logs = $notice_vilation_data[0]->history_logs;
    $history_logs = substr($history_logs, 1, -1);

    $date_today = date("Y-m-d");

    $json_array = array (
      'status' => $this->input->post('status'),
      'user' => $user_fullname,
      'comment' => $this->input->post('remarks'),
      'date' => $date_today
    );

    $new_history_logs = '[' . $history_logs . ',' . json_encode($json_array) . ']';

    $status = $this->input->post('status');

    $this->Noticeofviolation_model->updateNoticeofViolationHistoryLogs($id, $new_history_logs);
    $this->Noticeofviolation_model->updateNoticeofViolationStatusChief($id);

    if ($status == 'approved') {
      $this->Noticeofviolation_model->updateNoticeofViolationStatusDirectorPending($id);
    }

    if ($status == 'declined') {
      $this->Noticeofviolation_model->updateNoticeofViolationStatusDirectorDeclined($id);
    }

    redirect('noticeofviolation/view/' . $id);
  }

  public function UpdateStatusDirector($id, $user_id) {
    $user_data = $this->Noticeofviolation_model->fetchUserName($user_id);
    $firstname = $user_data->firstname;
    $middlename_initial = $user_data->middlename_initial;
    $lastname = $user_data->lastname;

    if ($middlename_initial != '') {
      $user_fullname = $firstname . ' ' . $middlename_initial . '. ' . $lastname;
    }

    else {
      $user_fullname = $firstname . ' ' . $lastname;
    }

    $notice_vilation_data = $this->Noticeofviolation_model->fetchNoticeViolation($id);
    $history_logs = $notice_vilation_data[0]->history_logs;
    $history_logs = substr($history_logs, 1, -1);

    $date_today = date("Y-m-d");

    $json_array = array (
      'status' => $this->input->post('status'),
      'user' => $user_fullname,
      'comment' => $this->input->post('remarks'),
      'date' => $date_today
    );

    $new_history_logs = '[' . $history_logs . ',' . json_encode($json_array) . ']';

    $this->Noticeofviolation_model->updateNoticeofViolationHistoryLogs($id, $new_history_logs);
    $this->Noticeofviolation_model->updateNoticeofViolationStatusDirector($id);

    redirect('noticeofviolation/view/' . $id);
  }

  public function UpdateDepartmentAssigned($id, $user_id) {
    $user_data = $this->Noticeofviolation_model->fetchUserName($user_id);
    $firstname = $user_data->firstname;
    $middlename_initial = $user_data->middlename_initial;
    $lastname = $user_data->lastname;

    if ($middlename_initial != '') {
      $user_fullname = $firstname . ' ' . $middlename_initial . '. ' . $lastname;
    }

    else {
      $user_fullname = $firstname . ' ' . $lastname;
    }

    $notice_vilation_data = $this->Noticeofviolation_model->fetchNoticeViolation($id);
    $history_logs = $notice_vilation_data[0]->history_logs;
    $history_logs = substr($history_logs, 1, -1);

    $date_today = date("Y-m-d");

    $json_array = array (
      'status' => 'Assigned Department Changed',
      'user' => $user_fullname,
      'comment' => $this->input->post('department-remarks'),
      'date' => $date_today
    );

    $new_history_logs = '[' . $history_logs . ',' . json_encode($json_array) . ']';

    $department_id = $this->input->post('department');

    if ($department_id == 1) {
      $department_name = 'EMED - AWECMES';
    }

    else if ($department_id == 2) {
      $department_name = 'EMED-HAZ-AWECMES';
    }

    else if ($department_id == 3) {
      $department_name = 'PEMU AURORA';
    }

    else if ($department_id == 5) {
      $department_name = 'PEMU NUEVA ECIJA';
    }

    else if ($department_id == 6) {
      $department_name = 'PEMU BATAAN';
    }

    else if ($department_id == 7) {
      $department_name = 'PEMU BULACAN';
    }

    else if ($department_id == 8) {
      $department_name = 'PEMU PAMPANGA';
    }

    else if ($department_id == 9) {
      $department_name = 'PEMU TARLAC';
    }

    else if ($department_id == 10) {
      $department_name = 'PEMU ZAMBALES';
    }

    else if ($department_id == 11) {
      $department_name = 'MANILA BAY UNIT';
    }

    else if ($department_id == 13) {
      $department_name = 'EMED';
    }

    else if ($department_id == 14) {
      $department_name = 'LEGAL';
    }

    $this->Noticeofviolation_model->updateNoticeofViolationHistoryLogs($id, $new_history_logs);
    $this->Noticeofviolation_model->updateDepartmentAssigned($id, $department_name);

    redirect('noticeofviolation/view/' . $id);
  }

  public function UpdateConferenceInformation($nov_id) {
    if (!empty($_FILES['meeting_qr']['name'])) {
      $file_type = '.jpg';
      $old_file_name = $_FILES["meeting_qr"]["name"];
      $new_file_name = strtotime("now") . $file_type;

      $config['upload_path'] = './qr-images/';
      $config['allowed_types'] = 'gif|jpg|png';
      $config['file_name'] = $new_file_name;

      $this->load->library('upload', $config);
      $this->upload->initialize($config);
      $this->upload->do_upload('meeting_qr');

      $uploaded_data = $this->upload->data();

      $this->Noticeofviolation_model->updateNoticeofViolationConferenceInformationWithQR($nov_id, $new_file_name);
    }

    else {
      $this->Noticeofviolation_model->updateNoticeofViolationConferenceInformation($nov_id);
    }

    redirect('noticeofviolation/view/' . $nov_id, 'refresh');
  }

  public function PDFView($nov_id) {
    $nov_data = $this->Noticeofviolation_model->getNoticeViolationInfo($nov_id);
    $establishment_id = $nov_data->establishment_id;
    $icir_data = $this->Noticeofviolation_model->getICIRInfo($establishment_id);
    $icir_id = $icir_data->icir_id;

    $data['establishment'] = $this->Noticeofviolation_model->getEstablishmentDetails($establishment_id);
    $data['icir'] = $this->Noticeofviolation_model->getICIRDetails($icir_id);
    $data['icir_summary_compliance'] = $this->Noticeofviolation_model->getICIRSummaryComplianceInfo($icir_id);
    $data['permit_list'] = $this->Noticeofviolation_model->getPermitsList();
    $data['icir_permits'] = $this->Noticeofviolation_model->getICIRPermitsList($icir_id);
    $data['notice_violation'] = $this->Noticeofviolation_model->getNoticeViolation($nov_id);

    $this->load->library('pdfview');
    $html = $this->load->view('pdf_view/nov', $data, true);
    $this->pdfview->createPDF($html, 'nov_form', false);
  }

  public function Searching() {
    $province = $this->input->post('province');
		$municipality = $this->input->post('municipality');
    $district = $this->input->post('district');
    $date = $this->input->post('date');
    $law = $this->input->post('law');

    if ($date == '') {
      $date = 'all';
    }

    $province = str_replace(' ', '_', $province);
    $municipality = str_replace(' ', '_', $municipality);
		$district = str_replace(' ', '_', $district);
    $date = str_replace(' ', '_', $date);
    $law = str_replace(' ', '_', $law);

		redirect('noticeofviolation/search/' . $province . '/' . $municipality . '/' . $district . '/' . $date . '/' . $law);
	}

  public function Search() {
    $data = array(
      'pageId' => 'mapviews',
      'title' => 'Map View'
    );

    $province = $this->uri->segment(3);
		$municipality = $this->uri->segment(4);
    $district = $this->uri->segment(5);
    $date = $this->uri->segment(6);
    $law = $this->uri->segment(7);

    $province = str_replace('_', ' ', $province);
    $municipality = str_replace('_', ' ', $municipality);
    $district = str_replace('_', ' ', $district);
    $date = str_replace('_', ' ', $date);
    $law = str_replace('_', ' ', $law);

    $user_id = $this->session->userdata('user_id');

    $user_details = $this->Noticeofviolation_model->getUserDetails($user_id);
    $user_position_id = $user_details->position_id;
    $user_department_id = $user_details->department_id;

    $department_data = $this->Noticeofviolation_model->getUserDepartment($user_department_id);
    $department = $department_data->department_name;

    // x - - - - //
    if ($province != 'all' && $municipality == 'all' && $district == 'all' && $date == 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvince($province, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvince($province, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvince($province);
      }
    }
    // - x - - -  //
    else if ($province == 'all' && $municipality != 'all' && $district == 'all' && $date == 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByMunicipality($municipality, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByMunicipality($municipality, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByMunicipality($municipality);
      }
    }
    // - - x - -  //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $date == 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByDistrict($district, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByDistrict($district, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByDistrict($district);
      }
    }
    // - - - x - //
    else if ($province == 'all' && $municipality == 'all' && $district == 'all' && $date != 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByDateOfInspection($date, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByDateOfInspection($date, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByDateOfInspection($date);
      }
    }
    // - - - - x //
    else if ($province == 'all' && $municipality == 'all' && $district == 'all' && $date == 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByApplicableLaw($law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByApplicableLaw($law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByApplicableLaw($law);
      }
    }
    // x x - - - //
    else if ($province != 'all' && $municipality != 'all' && $district == 'all' && $date == 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceMunicipality($province, $municipality, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceMunicipality($province, $municipality, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceMunicipality($province, $municipality);
      }
    }
    // x - x - - //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $date == 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceDistrict($province, $district, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceDistrict($province, $district, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceDistrict($province, $district);
      }
    }
    // x - - x - //
    else if ($province != 'all' && $municipality == 'all' && $district == 'all' && $date != 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceDateOfInspection($province, $date, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceDateOfInspection($province, $date, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceDateOfInspection($province, $date);
      }
    }
    // x - - - x //
    else if ($province != 'all' && $municipality == 'all' && $district == 'all' && $date == 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceApplicableLaw($province, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceApplicableLaw($province, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceApplicableLaw($province, $law);
      }
    }
    // - x x - - //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $date == 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByMunicipalityDistrict($municipality, $district, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByMunicipalityDistrict($municipality, $district, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByMunicipalityDistrict($municipality, $district);
      }
    }
    // - x - x - //
    else if ($province == 'all' && $municipality != 'all' && $district == 'all' && $date != 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByMunicipalityDateOfInspection($municipality, $date, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByMunicipalityDateOfInspection($municipality, $date, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByMunicipalityDateOfInspection($municipality, $date);
      }
    }
    // - x - - x //
    else if ($province == 'all' && $municipality != 'all' && $district == 'all' && $date == 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByMunicipalityApplicableLaw($municipality, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByMunicipalityApplicableLaw($municipality, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByMunicipalityApplicableLaw($municipality, $law);
      }
    }
    // - - x x - //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $date != 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByDistrictDateOfInspection($district, $date, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByDistrictDateOfInspection($district, $date, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByDistrictDateOfInspection($district, $date);
      }
    }
    // - - x - x //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $date == 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByDistrictApplicableLaw($district, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByDistrictApplicableLaw($district, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByDistrictApplicableLaw($district, $law);
      }
    }
    // - - - x x //
    else if ($province == 'all' && $municipality == 'all' && $district == 'all' && $date != 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByDateOfInspectionApplicableLaw($date, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByDateOfInspectionApplicableLaw($date, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByDateOfInspectionApplicableLaw($date, $law);
      }
    }
    // x x x - - //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $date == 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceMunicipalityDistrict($province, $municipality, $district, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceMunicipalityDistrict($province, $municipality, $district, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceMunicipalityDistrict($province, $municipality, $district);
      }
    }
    // x x - x - //
    else if ($province != 'all' && $municipality != 'all' && $district == 'all' && $date != 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceMunicipalityDateOfInspection($province, $municipality, $date, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceMunicipalityDateOfInspection($province, $municipality, $date, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceMunicipalityDateOfInspection($province, $municipality, $date);
      }
    }
    // x x - - x //
    else if ($province != 'all' && $municipality != 'all' && $district == 'all' && $date == 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceMunicipalityApplicableLaw($province, $municipality, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceMunicipalityApplicableLaw($province, $municipality, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceMunicipalityApplicableLaw($province, $municipality, $law);
      }
    }
    // x - x x - //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $date != 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceDistrictDateOfInspection($province, $district, $date, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceDistrictDateOfInspection($province, $district, $date, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceDistrictDateOfInspection($province, $district, $date);
      }
    }
    // x - x - x //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $date == 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceDistrictApplicableLaw($province, $district, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceDistrictApplicableLaw($province, $district, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceDistrictApplicableLaw($province, $district, $law);
      }
    }
    // x - - x x //
    else if ($province != 'all' && $municipality == 'all' && $district == 'all' && $date != 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByDateOfInspectionApplicableLaw($province, $date, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceDateOfInspectionApplicableLaw($province, $date, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceDateOfInspectionApplicableLaw($province, $date, $law);
      }
    }
    // - x x x - //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $date != 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByMunicipalityDistrictDateOfInspection($municipality, $district, $date, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByMunicipalityDistrictDateOfInspection($municipality, $district, $date, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByMunicipalityDistrictDateOfInspection($municipality, $district, $date);
      }
    }
    // - x x - x //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $date == 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByMunicipalityDistrictApplicableLaw($municipality, $district, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByMunicipalityDistrictApplicableLaw($municipality, $district, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByMunicipalityDistrictApplicableLaw($municipality, $district, $law);
      }
    }
    // - x - x x //
    else if ($province == 'all' && $municipality != 'all' && $district == 'all' && $date != 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByMunicipalityDateApplicableLaw($municipality, $date, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByMunicipalityDateApplicableLaw($municipality, $date, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByMunicipalityDateApplicableLaw($municipality, $date, $law);
      }
    }
    // - - x x x //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $date != 'all' && $law != 'all') {
      if ($user_position_id == '1') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByDistrictDateOfInspectionApplicableLaw($district, $date, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByDistrictDateOfInspectionApplicableLaw($district, $date, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByDistrictDateOfInspectionApplicableLaw($district, $date, $law);
      }
    }
    // x x x x - //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $date != 'all' && $law == 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceMunicipalityDistrictDateOfInspection($province, $municipality, $district, $date, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceMunicipalityDistrictDateOfInspection($province, $municipality, $district, $date, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceMunicipalityDistrictDateOfInspection($province, $municipality, $district, $date);
      }
    }
    // x x x - x //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $date == 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceMunicipalityDistrictApplicableLaw($province, $municipality, $district, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceMunicipalityDistrictApplicableLaw($province, $municipality, $district, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceMunicipalityDistrictApplicableLaw($province, $municipality, $district, $law);
      }
    }
    // x x - x x //
    else if ($province != 'all' && $municipality != 'all' && $district == 'all' && $date != 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceMunicipalityDateApplicableLaw($province, $municipality, $district, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceMunicipalityDateApplicableLaw($province, $municipality, $district, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceMunicipalityDateApplicableLaw($province, $municipality, $district, $law);
      }
    }
    // x - x x x //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $date != 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceDistrictDateOfInspectionApplicableLaw($province, $district, $date, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceDistrictDateOfInspectionApplicableLaw($province, $district, $date, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceDistrictDateOfInspectionApplicableLaw($province, $district, $date, $law);
      }
    }
    // - x x x x //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $date != 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByMunicipalityDistrictDateOfInspectionApplicableLaw($municipality, $district, $date, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByMunicipalityDistrictOfInspectionApplicableLaw($municipality, $district, $date, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByMunicipalityDistrictOfInspectionApplicableLaw($municipality, $district, $date, $law);
      }
    }
    // x x x x x x //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $date != 'all' && $law != 'all') {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVDepartmentByProvinceMunicipalityDistrictDateOfInspectionApplicableLaw($province, $municipality, $district, $date, $law, $department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNOVProvinceByProvinceMunicipalityDistrictDateOfInspectionApplicableLaw($province, $municipality, $district, $date, $law, $user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->getNOVByProvinceMunicipalityDistrictDateOfInspectionApplicableLaw($province, $municipality, $district, $date, $law);
      }
    }
    // - - - - - - //
    else {
      if ($user_position_id == '1' || $user_position_id == '9') {
        $data['nov'] = $this->Noticeofviolation_model->getNoticeOfViolationByDepartment($department);
      }

      else if ($user_position_id == '2' || $user_position_id == '3' || $user_position_id == '4' || $user_position_id == '5' || $user_position_id == '10') {
        $data['nov'] = $this->Noticeofviolation_model->getNoticeOfViolationByProvince($user_id);
      }

      else {
        $data['nov'] = $this->Noticeofviolation_model->fetchAllNoticeofViolations();
      }
    }

    $data['province_filtered'] = $province;
		$data['municipality_filtered'] = $municipality;
    $data['district_filtered'] = $district;
    $data['date_filtered'] = $date;
    $data['law_filtered'] = $law;

    $data['provinces'] = $this->Noticeofviolation_model->getProvinces();
    $data['municipalities'] = $this->Noticeofviolation_model->getMunicipalities();
    $data['districts'] = $this->Noticeofviolation_model->getDistricts();
    $data['laws'] = $this->Noticeofviolation_model->getApplicableLaws();

    $this->global_data->templater('pdf_view/search', $data);
  }
}
