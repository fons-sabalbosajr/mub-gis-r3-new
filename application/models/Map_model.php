<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Map_model extends CI_Model {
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

  public function getLocations() {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvince($province) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipality($municipality) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsDistrict($district) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.district', $district);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsNatureOfBusiness($nature) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('a.nature_business', $nature);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsDateOfInspection($date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsApplicableLaw($law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipality($province, $municipality) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceDistrict($province, $district) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.district', $district);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceNatureOfBusiness($province, $nature) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceDateOfInspection($province, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceApplicableLaw($province, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityDistrict($municipality, $district) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityNatureOfBusiness($municipality, $nature) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityDateOfInspection($municipality, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityApplicableLaw($municipality, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsDistrictNatureOfBusiness($district, $nature) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsDistrictDateOfInspection($district, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.district', $district);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsDistrictApplicableLaw($district, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.district', $district);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsNatureOfBusinessDateOfInspection($nature, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsNatureOfBusinessApplicableLaw($nature, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsDateOfInspectionApplicableLaw($date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityDistrict($province, $municipality, $district) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityNatureOfBusiness($province, $municipality, $nature) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityDateOfInspection($province, $municipality, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityApplicableLaw($province, $municipality, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceDistrictNatureOfBusiness($province, $district, $nature) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceDistrictDateOfInspection($province, $district, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.district', $district);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceDistrictApplicableLaw($province, $district, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.district', $district);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceNatureOfBusinessDateOfInspection($province, $nature, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceNatureOfBusinessApplicableLaw($province, $nature, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceDateOfInspectionApplicableLaw($province, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityDistrictNatureOfBusiness($municipality, $district, $nature) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityDistrictDateOfInspection($municipality, $district, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityDistrictApplicableLaw($municipality, $district, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityNatureOfBusinessDateOfInspection($municipality, $nature, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityNatureOfBusinessApplicableLaw($municipality, $nature, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsDistrictNatureOfBusinessDateOfInspection($district, $nature, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsDistrictNatureOfBusinessApplicableLaw($district, $nature, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsDistrictDateOfInspectionApplicableLaw($district, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.district', $district);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsNatureOfBusinessDateOfInspectionApplicableLaw($nature, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityDistrictNatureOfBusiness($province, $municipality, $district, $nature) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityDistrictDateOfInspection($province, $municipality, $district, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityDistrictApplicableLaw($province, $municipality, $district, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityNatureOfBusinessDateOfInspection($province, $municipality, $nature, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityNatureOfBusinessApplicableLaw($province, $municipality, $nature, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceDistrictNatureOfBusinessDateOfInspection($province, $district, $nature, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceDistrictNatureOfBusinessApplicableLaw($province, $district, $nature, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceDistrictDateOfInspectionApplicableLaw($province, $district, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.district', $district);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceNatureOfBusinessDateOfInspectionApplicableLaw($province, $nature, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityDistrictNatureOfBusinessDateOfInspection($municipality, $district, $nature, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityDistrictNatureOfBusinessApplicableLaw($municipality, $district, $nature, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityDistrictOfInspectionApplicableLaw($municipality, $district, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityNatureOfBusinessDateOfInspectionApplicableLaw($municipality, $nature, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsDistrictNatureOfBusinessDateOfInspectionApplicableLaw($district, $nature, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityDistrictNatureOfBusinessDateOfInspection($province, $municipality, $district, $nature, $date) {
    $this->db->select('a.*,b.*,c.*,d.*,e.*,f.*,g.*');
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityDistrictNatureOfBusinessApplicableLaw($province, $municipality, $district, $nature, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityDistrictDateOfInspectionApplicableLaw($province, $municipality, $district, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceMunicipalityNatureOfBusinessDateOfInspectionApplicableLaw($province, $municipality, $nature, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsProvinceDistrictNatureOfBusinessDateOfInspectionApplicableLaw($province, $district, $nature, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsMunicipalityDistrictNatureOfBusinessDateOfInspectionApplicableLaw($municipality, $district, $nature, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }

  public function getLocationsAll($province, $municipality, $district, $nature, $date, $law) {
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
    $this->db->from('establishment a');
    $this->db->join('municipality b', 'b.id = a.municipality', 'left');
    $this->db->join('province c', 'c.id = a.province', 'left');
    $this->db->join('nature_business_spec_subtype d', 'd.id = a.nature_business', 'left');
    $this->db->join('nature_business_type e', 'e.type_code = d.type_id', 'left');
    $this->db->join('nature_business_subtype f', 'f.id = d.subtype_id', 'left');
    $this->db->join('icir g', 'g.icir_id = a.establishment_id', 'left');
    $this->db->where('c.province', $province);
    $this->db->where('b.municipality', $municipality);
    $this->db->where('b.district', $district);
    $this->db->where('a.nature_business', $nature);
    $this->db->where('g.date_inspection', $date);
    $this->db->where('g.' . $law_selected, $text_one);
    $this->db->where('a.longitude IS NOT NULL');
    $this->db->where('a.latitude IS NOT NULL');
    $this->db->order_by('a.establishment_id', 'asc');
    $query = $this->db->get();
    return $query->result();
  }
}
