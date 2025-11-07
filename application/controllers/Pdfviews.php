<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdfviews extends CI_Controller {
  public function __construct() {
    parent::__construct();
    if(!$this->__user->is_authenticated()) { redirect('secure/login', 'refresh'); exit(); }

    $this->load->model('Pdfviews_model');
    $this->load->model('Pdf_model');
  }

  public function cir_aqm($id) {
    $aqm_details = $this->Pdfviews_model->getAQMPurpose($id);
    $establishment_id = $aqm_details->establishment_id;
    $inspector1_id = $aqm_details->inspector_id;
    $inspector2_id = $aqm_details->inspector2_id;
    $chief1_id = $aqm_details->approval_1;
    $chief2_id = $aqm_details->approval_2;

    $data['establishment'] = $this->Pdfviews_model->getEstablishmentDetail($establishment_id);
    $data['products'] = $this->Pdfviews_model->getEstablishmentProducts($id);
    $data['requirements'] = $this->Pdfviews_model->getAQMRequirement();
    $data['purpose'] = $this->Pdfviews_model->getAQMPurpose($id);
    $data['permit'] = $this->Pdfviews_model->getAQMPermit($id);
    $data['emission'] = $this->Pdfviews_model->getAQMEmission($id);
    $data['compliance'] = $this->Pdfviews_model->getAQMCompliance($id);
    $data['inspector1_details'] = $this->Pdfviews_model->getInspectorOneDetailsAQM($id, $inspector1_id);
    $data['inspector2_details'] = $this->Pdfviews_model->getInspectorTwoDetailsAQM($id, $inspector2_id);
    $data['chief1_details'] = $this->Pdfviews_model->getChiefOneDetailsAQM($id, $chief1_id);
    $data['chief2_details'] = $this->Pdfviews_model->getChiefTwoDetailsAQM($id, $chief2_id);

    $this->load->library('pdfview');
    $html = $this->load->view('pdf_view/new_cir_aqm', $data, true);
    $this->pdfview->createPDF($html, 'cir_aqm', false);
  }

  public function cir_eia($id) {
    $eia_details = $this->Pdfviews_model->getEIAPurpose($id);
    $establishment_id = $eia_details->establishment_id;
    $inspector1_id = $eia_details->inspector_id;
    $inspector2_id = $eia_details->inspector2_id;
    $chief1_id = $eia_details->approval_1;
    $chief2_id = $eia_details->approval_2;

    $data['establishment'] = $this->Pdfviews_model->getEstablishmentDetail($establishment_id);
    $data['products'] = $this->Pdfviews_model->getEstablishmentProducts($id);
    $data['requirement'] = $this->Pdfviews_model->getEIARequirement();
    $data['purpose'] = $this->Pdfviews_model->getEIAPurpose($id);
    $data['permit'] = $this->Pdfviews_model->getEIAPermit($id);
    $data['compliance'] = $this->Pdfviews_model->getEIACompliance($id);
    $data['ecc'] = $this->Pdfviews_model->getEIAComplianceECC($id);
    $data['inspector1_details'] = $this->Pdfviews_model->getInspectorOneDetailsEIA($id, $inspector1_id);
    $data['inspector2_details'] = $this->Pdfviews_model->getInspectorTwoDetailsEIA($id, $inspector2_id);
    $data['chief1_details'] = $this->Pdfviews_model->getChiefOneDetailsEIA($id, $chief1_id);
    $data['chief2_details'] = $this->Pdfviews_model->getChiefTwoDetailsEIA($id, $chief2_id);

    $this->load->library('pdfview');
    $html = $this->load->view('pdf_view/new_cir_eia', $data, true);
    $this->pdfview->createPDF($html, 'cir_eia', false);
  }

  public function cir_hwm($id) {
    $hwm_details = $this->Pdfviews_model->getHWMPurpose($id);
    $establishment_id = $hwm_details->establishment_id;
    $inspector1_id = $hwm_details->inspector_id;
    $inspector2_id = $hwm_details->inspector2_id;
    $chief1_id = $hwm_details->approval_1;
    $chief2_id = $hwm_details->approval_2;

    $data['establishment'] = $this->Pdfviews_model->getEstablishmentDetail($establishment_id);
    $data['products'] = $this->Pdfviews_model->getEstablishmentProducts($id);
    $data['requirement'] = $this->Pdfviews_model->getHWMRequirement();
    $data['purpose'] = $this->Pdfviews_model->getHWMPurpose($id);
    $data['permit'] = $this->Pdfviews_model->getHWMPermit($id);
    $data['compliance'] = $this->Pdfviews_model->getHWMCompliance($id);
    $data['type'] = $this->Pdfviews_model->getHWMType($id);
    $data['inspector1_details'] = $this->Pdfviews_model->getInspectorOneDetailsHWM($id, $inspector1_id);
    $data['inspector2_details'] = $this->Pdfviews_model->getInspectorTwoDetailsHWM($id, $inspector2_id);
    $data['chief1_details'] = $this->Pdfviews_model->getChiefOneDetailsHWM($id, $chief1_id);
    $data['chief2_details'] = $this->Pdfviews_model->getChiefTwoDetailsHWM($id, $chief2_id);

    $this->load->library('pdfview');
    $html = $this->load->view('pdf_view/new_cir_hwm', $data, true);
    $this->pdfview->createPDF($html, 'cir_hwm', false);
  }

  public function cir_wqm($id) {
    $wqm_details = $this->Pdfviews_model->getWQMPurpose($id);
    $establishment_id = $wqm_details->establishment_id;
    $inspector1_id = $wqm_details->inspector_id;
    $inspector2_id = $wqm_details->inspector2_id;
    $chief1_id = $wqm_details->approval_1;
    $chief2_id = $wqm_details->approval_2;

    $data['establishment'] = $this->Pdfviews_model->getEstablishmentDetail($establishment_id);
    $data['products'] = $this->Pdfviews_model->getEstablishmentProducts($id);
    $data['purpose'] = $this->Pdfviews_model->getWQMPurpose($id);
    $data['permit'] = $this->Pdfviews_model->getWQMPermit($id);
    $data['inspector1_details'] = $this->Pdfviews_model->getInspectorOneDetailsWQM($id, $inspector1_id);
    $data['inspector2_details'] = $this->Pdfviews_model->getInspectorTwoDetailsWQM($id, $inspector2_id);
    $data['chief1_details'] = $this->Pdfviews_model->getChiefOneDetailsWQM($id, $chief1_id);
    $data['chief2_details'] = $this->Pdfviews_model->getChiefTwoDetailsWQM($id, $chief2_id);

    $this->load->library('pdfview');
    $html = $this->load->view('pdf_view/new_cir_wqm', $data, true);
    $this->pdfview->createPDF($html, 'cir_wqm', false);
  }

  public function survey($id) {
    $establishment_details = $this->Pdfviews_model->fetchSurveyDetails($id);
    $survey_id = $establishment_details->survey_id;
    $inspector1_id = $establishment_details->inspector_id;
    $inspector2_id = $establishment_details->inspector2_id;
    $chief1_id = $establishment_details->approval_1;
    $chief2_id = $establishment_details->approval_2;

    $data['establishment'] = $this->Pdfviews_model->getEstablishmentDetail($id);
    $data['survey'] = $this->Pdfviews_model->fetchSurveyDetails($id);
    $data['inspector1_details'] = $this->Pdfviews_model->getInspectorOneDetailsSurvey($survey_id, $inspector1_id);
    $data['inspector2_details'] = $this->Pdfviews_model->getInspectorTwoDetailsSurvey($survey_id, $inspector2_id);
    $data['chief1_details'] = $this->Pdfviews_model->getChiefOneDetailsSurvey($survey_id, $chief1_id);
    $data['chief2_details'] = $this->Pdfviews_model->getChiefTwoDetailsSurvey($survey_id, $chief2_id);

    $this->load->library('pdfview');
    $html = $this->load->view('pdf_view/survey_form', $data, true);
    $this->pdfview->createPDF($html, 'survey_form', false);
  }

  public function icir($id) {
    $establishment_details = $this->Pdfviews_model->fetchICIRDetails($id);
    $icir_id = $establishment_details->icir_id;
    $inspector1_id = $establishment_details->inspector_id;
    $inspector2_id = $establishment_details->inspector2_id;
    $chief1_id = $establishment_details->approval_1;
    $chief2_id = $establishment_details->approval_2;

    $data['establishment'] = $this->Pdfviews_model->getEstablishmentDetail($id);
    $data['psic_code'] = $this->Pdfviews_model->getpsic($this->Pdfviews_model->getEstablishmentDetail($id)->psic_code)[0]->psic_code;
    $data['products'] = $this->Pdfviews_model->getEstablishmentProduct($id);
    $data['icir'] = $this->Pdfviews_model->getICIRDetails($icir_id);
    $data['permits'] = $this->Pdfviews_model->getICIRPermits($icir_id);
    $data['summary_compliance'] = $this->Pdfviews_model->getICIRSummaryCompliance($icir_id);
    $data['inspector1_details'] = $this->Pdfviews_model->getInspectorOneDetailsICIR($icir_id, $inspector1_id);
    $data['inspector2_details'] = $this->Pdfviews_model->getInspectorTwoDetailsICIR($icir_id, $inspector2_id);
    $data['chief1_details'] = $this->Pdfviews_model->getChiefOneDetailsICIR($icir_id, $chief1_id);
    $data['chief2_details'] = $this->Pdfviews_model->getChiefTwoDetailsICIR($icir_id, $chief2_id);

    $this->load->library('pdfview');
    $html = $this->load->view('pdf_view/icir_form', $data, true);
    $this->pdfview->createPDF($html, 'icir_form', false);
  }
}
