<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdfviews_model extends CI_Model {
  public function __construct() {
    $this->load->database();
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

  public function getpsic($id) {
    $this->db->select('psic_code');
    $this->db->from('psic_code');
    $this->db->where('id', $id);
    $query = $this->db->get();
    return $query->result();
  }

  public function getEstablishmentProducts($id) {
    $this->db->where('establishment_id', $id);
    $this->db->order_by('product_id', 'asc');
    $query = $this->db->get('establishment_products');
    return $query->result();
  }

  public function getAQMRequirement() {
    $this->db->order_by('id', 'asc');
    $query = $this->db->get('cir_aqm_requirements');
    return $query->result();
  }

  public function getAQMPurpose($id) {
    $this->db->select('a.*,b.*,,c.*');
    $this->db->from('cir_aqm a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getAQMPermit($id) {
    $this->db->where('cir_aqm_id', $id);
    $query = $this->db->get('cir_aqm_permits');
    return $query->result();
  }

  public function getAQMEmission($id) {
    $this->db->where('cir_id', $id);
    $query = $this->db->get('cir_aqm_emission');
    return $query->result();
  }

  public function getAQMCompliance($id) {
    $this->db->where('cir_aqm_id', $id);
    $query = $this->db->get('cir_aqm_compliance');
    return $query->result();
  }

  public function getEIARequirement() {
    $this->db->order_by('id', 'asc');
    $query = $this->db->get('cir_eia_requirements');
    return $query->result();
  }

  public function getEIAPurpose($id) {
    $this->db->select('a.*,b.*,,c.*');
    $this->db->from('cir_eia a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getEIAPermit($id) {
    $this->db->where('cir_eia_id', $id);
    $query = $this->db->get('cir_eia_permits');
    return $query->result();
  }

  public function getEIACompliance($id) {
    $this->db->where('cir_eia_id', $id);
    $query = $this->db->get('cir_eia_compliance');
    return $query->result();
  }

  public function getEIAComplianceECC($id) {
    $this->db->where('cir_eia_id', $id);
    $query = $this->db->get('cir_eia_compliance_ecc');
    return $query->result();
  }

  public function getHWMRequirement() {
    $this->db->order_by('id', 'asc');
    $query = $this->db->get('cir_hwm_requirements');
    return $query->result();
  }

  public function getHWMPurpose($id) {
    $this->db->select('a.*,b.*,,c.*');
    $this->db->from('cir_hwm a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getHWMPermit($id) {
    $this->db->where('cir_hwm_id', $id);
    $query = $this->db->get('cir_hwm_permits');
    return $query->result();
  }

  public function getHWMCompliance($id) {
    $this->db->where('cir_hwm_id', $id);
    $query = $this->db->get('cir_hwm_compliance');
    return $query->result();
  }

  public function getHWMType($id) {
    $this->db->where('cir_hwm_id', $id);
    $query = $this->db->get('cir_hwm_types');
    return $query->result();
  }

  public function getWQMPurpose($id) {
    $this->db->select('a.*,b.*,,c.*');
    $this->db->from('cir_wqm a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getWQMPermit($id) {
    $this->db->where('cir_wqm_id', $id);
    $query = $this->db->get('cir_wqm_permits');
    return $query->result();
  }

  public function getSurvey($id) {
    $this->db->select('a.*,b.*,,c.*');
    $this->db->from('survey a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.survey_id', $id);;
    $query = $this->db->get();
    return $query->row();
  }

  public function getEstablishmentDetail($establishment_id) {
    $this->db->select('a.*,b.*,c.*,d.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->where('a.establishment_id', $establishment_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getEstablishmentProduct($establishment_id) {
    $this->db->where('establishment_id', $establishment_id);
    $this->db->order_by('product_id', 'asc');
    $query = $this->db->get('establishment_products');
    return $query->result();
  }

  public function getICIRDetails($id) {
    $this->db->select('a.*,b.*,,c.*');
    $this->db->from('icir a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.icir_id', $id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getICIRPermits($id) {
    $this->db->where('icir_id', $id);
    $query = $this->db->get('icir_permits');
    return $query->result();
  }

  public function getICIRSummaryCompliance($id) {
    $this->db->where('icir_id', $id);
    $query = $this->db->get('icir_summary_compliance');
    return $query->row();
  }


  //new stuffs
  public function fetchSurveyDetails ($id) {
    $this->db->select('a.*,b.*,,c.*');
    $this->db->from('survey a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.establishment_id', $id);
    $query = $this->db->get();
    return $query->row();
  }

  public function fetchICIRDetails ($id) {
    $this->db->select('a.*,b.*,,c.*');
    $this->db->from('icir a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.establishment_id', $id);
    $query = $this->db->get();
    return $query->row();
  }
  //new stuffs



  public function getInspectorOneDetailsAQM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_aqm a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getInspectorTwoDetailsAQM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_aqm a');
    $this->db->join('users b', 'b.user_id = a.inspector2_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefOneDetailsAQM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_aqm a');
    $this->db->join('users b', 'b.user_id = a.approval_1', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefTwoDetailsAQM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_aqm a');
    $this->db->join('users b', 'b.user_id = a.approval_2', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }



  public function getInspectorOneDetailsEIA($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_eia a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getInspectorTwoDetailsEIA($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_eia a');
    $this->db->join('users b', 'b.user_id = a.inspector2_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefOneDetailsEIA($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_eia a');
    $this->db->join('users b', 'b.user_id = a.approval_1', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefTwoDetailsEIA($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_eia a');
    $this->db->join('users b', 'b.user_id = a.approval_2', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }



  public function getInspectorOneDetailsHWM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_hwm a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getInspectorTwoDetailsHWM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_hwm a');
    $this->db->join('users b', 'b.user_id = a.inspector2_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefOneDetailsHWM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_hwm a');
    $this->db->join('users b', 'b.user_id = a.approval_1', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefTwoDetailsHWM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_hwm a');
    $this->db->join('users b', 'b.user_id = a.approval_2', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }



  public function getInspectorOneDetailsWQM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_wqm a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getInspectorTwoDetailsWQM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_wqm a');
    $this->db->join('users b', 'b.user_id = a.inspector2_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefOneDetailsWQM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_wqm a');
    $this->db->join('users b', 'b.user_id = a.approval_1', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefTwoDetailsWQM($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('cir_wqm a');
    $this->db->join('users b', 'b.user_id = a.approval_2', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.cir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }



  public function getInspectorOneDetailsICIR($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('icir a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.icir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getInspectorTwoDetailsICIR($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('icir a');
    $this->db->join('users b', 'b.user_id = a.inspector2_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.icir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefOneDetailsICIR($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('icir a');
    $this->db->join('users b', 'b.user_id = a.approval_1', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.icir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefTwoDetailsICIR($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('icir a');
    $this->db->join('users b', 'b.user_id = a.approval_2', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.icir_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }



  public function getInspectorOneDetailsSurvey($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('survey a');
    $this->db->join('users b', 'b.user_id = a.inspector_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.survey_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getInspectorTwoDetailsSurvey($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('survey a');
    $this->db->join('users b', 'b.user_id = a.inspector2_id', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.survey_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefOneDetailsSurvey($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('survey a');
    $this->db->join('users b', 'b.user_id = a.approval_1', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.survey_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function getChiefTwoDetailsSurvey($id, $user_id) {
    $this->db->select('a.*,b.*,c.*');
    $this->db->from('survey a');
    $this->db->join('users b', 'b.user_id = a.approval_2', 'left');
    $this->db->join('users_positions c', 'c.id = b.position_id', 'left');
    $this->db->where('a.survey_id', $id);
    $this->db->where('b.user_id', $user_id);
    $query = $this->db->get();
    return $query->row();
  }
}
