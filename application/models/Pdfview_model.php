@@ -1,128 +0,0 @@
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdfview_model extends CI_Model {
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
    $this->db->where('cir_id', $id);
    $query = $this->db->get('cir_aqm');
    return $query->result();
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
    $this->db->where('cir_id', $id);
    $query = $this->db->get('cir_eia');
    return $query->result();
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
    $this->db->where('cir_id', $id);
    $query = $this->db->get('cir_hwm');
    return $query->result();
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
    $this->db->where('cir_id', $id);
    $query = $this->db->get('cir_wqm');
    return $query->result();
  }

  public function getWQMPermit($id) {
    $this->db->where('cir_wqm_id', $id);
    $query = $this->db->get('cir_wqm_permits');
    return $query->result();
  }
}
