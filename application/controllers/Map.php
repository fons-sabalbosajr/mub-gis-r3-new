<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Map extends CI_Controller {
  public function __construct() {
    parent::__construct();
    if(!$this->__user->is_authenticated()) { redirect('secure/login', 'refresh'); exit(); }

    $this->load->model('Map_model');
  }

  public function index() {
    $data = array(
      'pageId'          => 'mapviews',
      'title'           => 'Map View'
    );

    $data['provinces'] = $this->Map_model->getProvinces();
    $data['municipalities'] = $this->Map_model->getMunicipalities();
    $data['districts'] = $this->Map_model->getDistricts();
    $data['natures'] = $this->Map_model->getNatureOfBusinesses();
    $data['laws'] = $this->Map_model->getApplicableLaws();
    $data['locations'] = $this->Map_model->getLocations();
    $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

    $data['exppermits']		= $this->dashboard_model->getExpiredLists(10, $page);

    $this->global_data->templater('map_view/main', $data);
  }

  public function Searching() {
    $province = $this->input->post('province');
		$municipality = $this->input->post('municipality');
    $district = $this->input->post('district');
    $nature = $this->input->post('nature');
    $date = $this->input->post('date');
    $law = $this->input->post('law');

    if ($date == '') {
      $date = 'all';
    }

    $province = str_replace(' ', '_', $province);
    $municipality = str_replace(' ', '_', $municipality);
		$district = str_replace(' ', '_', $district);
    $nature = str_replace(' ', '_', $nature);
    $date = str_replace(' ', '_', $date);
    $law = str_replace(' ', '_', $law);

		redirect('map/search/' . $province . '/' . $municipality . '/' . $district . '/' . $nature . '/' . $date . '/' . $law);
	}

  public function Search() {
    $data = array(
      'pageId' => 'mapviews',
      'title' => 'Map View'
    );

    $province = $this->uri->segment(3);
		$municipality = $this->uri->segment(4);
    $district = $this->uri->segment(5);
    $nature = $this->uri->segment(6);
    $date = $this->uri->segment(7);
    $law = $this->uri->segment(8);

    $province = str_replace('_', ' ', $province);
    $municipality = str_replace('_', ' ', $municipality);
    $district = str_replace('_', ' ', $district);
    $nature = str_replace('_', ' ', $nature);
    $date = str_replace('_', ' ', $date);
    $law = str_replace('_', ' ', $law);

    // x - - - - - //
    if ($province != 'all' && $municipality == 'all' && $district == 'all' && $nature == 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvince($province);
    }
    // - x - - - - //
    else if ($province == 'all' && $municipality != 'all' && $district == 'all' && $nature == 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipality($municipality);
    }
    // - - x - - - //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $nature == 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsDistrict($district);
    }
    // - - - x - - //
    else if ($province == 'all' && $municipality == 'all' && $district == 'all' && $nature != 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsNatureOfBusiness($nature);
    }
    // - - - - x - //
    else if ($province == 'all' && $municipality == 'all' && $district == 'all' && $nature == 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsDateOfInspection($date);
    }
    // - - - - - x //
    else if ($province == 'all' && $municipality == 'all' && $district == 'all' && $nature == 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsApplicableLaw($law);
    }
    // x x - - - - //
    else if ($province != 'all' && $municipality != 'all' && $district == 'all' && $nature == 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipality($province, $municipality);
    }
    // x - x - - - //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $nature == 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceDistrict($province, $district);
    }
    // x - - x - - //
    else if ($province != 'all' && $municipality == 'all' && $district == 'all' && $nature != 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceNatureOfBusiness($province, $nature);
    }
    // x - - - x - //
    else if ($province != 'all' && $municipality == 'all' && $district == 'all' && $nature == 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceDateOfInspection($province, $date);
    }
    // x - - - - x //
    else if ($province != 'all' && $municipality == 'all' && $district == 'all' && $nature == 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceApplicableLaw($province, $law);
    }
    // - x x - - - //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $nature == 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityDistrict($municipality, $district);
    }
    // - x - x - - //
    else if ($province == 'all' && $municipality != 'all' && $district == 'all' && $nature != 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityNatureOfBusiness($municipality, $nature);
    }
    // - x - - x - //
    else if ($province == 'all' && $municipality != 'all' && $district == 'all' && $nature == 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityDateOfInspection($municipality, $date);
    }
    // - x - - - x //
    else if ($province == 'all' && $municipality != 'all' && $district == 'all' && $nature == 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityApplicableLaw($municipality, $law);
    }
    // - - x x - - //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $nature != 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsDistrictNatureOfBusiness($district, $nature);
    }
    // - - x - x - //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $nature == 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsDistrictDateOfInspection($district, $date);
    }
    // - - x - - x //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $nature == 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsDistrictApplicableLaw($district, $law);
    }
    // - - - x x - //
    else if ($province == 'all' && $municipality == 'all' && $district == 'all' && $nature != 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsNatureOfBusinessDateOfInspection($nature, $date);
    }
    // - - - x - x //
    else if ($province == 'all' && $municipality == 'all' && $district == 'all' && $nature != 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsNatureOfBusinessApplicableLaw($nature, $law);
    }
    // - - - - x x //
    else if ($province == 'all' && $municipality == 'all' && $district == 'all' && $nature == 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsDateOfInspectionApplicableLaw($date, $law);
    }
    // x x x - - - //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $nature == 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityDistrict($province, $municipality, $district);
    }
    // x x - x - - //
    else if ($province != 'all' && $municipality != 'all' && $district == 'all' && $nature != 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityNatureOfBusiness($province, $municipality, $nature);
    }
    // x x - - x - //
    else if ($province != 'all' && $municipality != 'all' && $district == 'all' && $nature == 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityDateOfInspection($province, $municipality, $date);
    }
    // x x - - - x //
    else if ($province != 'all' && $municipality != 'all' && $district == 'all' && $nature == 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityApplicableLaw($province, $municipality, $law);
    }
    // x - x x - - //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $nature != 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceDistrictNatureOfBusiness($province, $district, $nature);
    }
    // x - x - x - //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $nature == 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceDistrictDateOfInspection($province, $district, $date);
    }
    // x - x - - x //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $nature == 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceDistrictApplicableLaw($province, $district, $law);
    }
    // x - - x x -//
    else if ($province != 'all' && $municipality == 'all' && $district == 'all' && $nature != 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceNatureOfBusinessDateOfInspection($province, $nature, $date);
    }
    // x - - x - x //
    else if ($province != 'all' && $municipality == 'all' && $district == 'all' && $nature != 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceNatureOfBusinessApplicableLaw($province, $nature, $law);
    }
    // x - - - x x //
    else if ($province != 'all' && $municipality == 'all' && $district == 'all' && $nature == 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceDateOfInspectionApplicableLaw($province, $date, $law);
    }
    // - x x x - - //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $nature != 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityDistrictNatureOfBusiness($municipality, $district, $nature);
    }
    // - x x - x - //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $nature == 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityDistrictDateOfInspection($municipality, $district, $date);
    }
    // - x x - - x //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $nature == 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityDistrictApplicableLaw($municipality, $district, $law);
    }
    // - x - x x - //
    else if ($province == 'all' && $municipality != 'all' && $district == 'all' && $nature != 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityNatureOfBusinessDateOfInspection($municipality, $nature, $date);
    }
    // - x - x - x //
    else if ($province == 'all' && $municipality != 'all' && $district == 'all' && $nature != 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityNatureOfBusinessApplicableLaw($municipality, $nature, $law);
    }
    // - - x x x - //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $nature != 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsDistrictNatureOfBusinessDateOfInspection($district, $nature, $date);
    }
    // - - x x - x //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $nature != 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsDistrictNatureOfBusinessApplicableLaw($district, $nature, $law);
    }
    // - - x - x x //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $nature == 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsDistrictDateOfInspectionApplicableLaw($district, $date, $law);
    }
    // - - - x x x //
    else if ($province == 'all' && $municipality == 'all' && $district == 'all' && $nature != 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsNatureOfBusinessDateOfInspectionApplicableLaw($nature, $date, $law);
    }
    // x x x x - - //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $nature != 'all' && $date == 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityDistrictNatureOfBusiness($province, $municipality, $district, $nature);
    }
    // x x x - x - //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $nature == 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityDistrictDateOfInspection($province, $municipality, $district, $date);
    }
    // x x x - - x //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $nature == 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityDistrictApplicableLaw($province, $municipality, $district, $law);
    }
    // x x - x x - //
    else if ($province != 'all' && $municipality != 'all' && $district == 'all' && $nature != 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityNatureOfBusinessDateOfInspection($province, $municipality, $nature, $date);
    }
    // x x - x - x //
    else if ($province != 'all' && $municipality != 'all' && $district == 'all' && $nature != 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityNatureOfBusinessApplicableLaw($province, $municipality, $nature, $law);
    }
    // x - x x x - //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $nature != 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceDistrictNatureOfBusinessDateOfInspection($province, $district, $nature, $date);
    }
    // x - x x - x //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $nature != 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceDistrictNatureOfBusinessApplicableLaw($province, $district, $nature, $law);
    }
    // x - x - x x //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $nature == 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceDistrictDateOfInspectionApplicableLaw($province, $district, $date, $law);
    }
    // x - - x x x //
    else if ($province != 'all' && $municipality == 'all' && $district == 'all' && $nature != 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceNatureOfBusinessDateOfInspectionApplicableLaw($province, $nature, $date, $law);
    }
    // - x x x x - //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $nature != 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityDistrictNatureOfBusinessDateOfInspection($municipality, $district, $nature, $date);
    }
    // - x x x - x //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $nature != 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityDistrictNatureOfBusinessApplicableLaw($municipality, $district, $nature, $law);
    }
    // - x x - x x //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $nature == 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityDistrictOfInspectionApplicableLaw($municipality, $district, $date, $law);
    }
    // - x - x x x //
    else if ($province == 'all' && $municipality != 'all' && $district == 'all' && $nature != 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityNatureOfBusinessDateOfInspectionApplicableLaw($municipality, $nature, $date, $law);
    }
    // - - x x x x //
    else if ($province == 'all' && $municipality == 'all' && $district != 'all' && $nature != 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsDistrictNatureOfBusinessDateOfInspectionApplicableLaw($district, $nature, $date, $law);
    }
    // x x x x x - //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $nature != 'all' && $date != 'all' && $law == 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityDistrictNatureOfBusinessDateOfInspection($province, $municipality, $district, $nature, $date);
    }
    // x x x x - x //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $nature != 'all' && $date == 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityDistrictNatureOfBusinessApplicableLaw($province, $municipality, $district, $nature, $law);
    }
    // x x x - x x //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $nature == 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityDistrictDateOfInspectionApplicableLaw($province, $municipality, $district, $date, $law);
    }
    // x x - x x x //
    else if ($province != 'all' && $municipality != 'all' && $district == 'all' && $nature != 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceMunicipalityNatureOfBusinessDateOfInspectionApplicableLaw($province, $municipality, $nature, $date, $law);
    }
    // x - x x x x //
    else if ($province != 'all' && $municipality == 'all' && $district != 'all' && $nature != 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsProvinceDistrictNatureOfBusinessDateOfInspectionApplicableLaw($province, $district, $nature, $date, $law);
    }
    // - x x x x x //
    else if ($province == 'all' && $municipality != 'all' && $district != 'all' && $nature != 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsMunicipalityDistrictNatureOfBusinessDateOfInspectionApplicableLaw($municipality, $district, $nature, $date, $law);
    }
    // x x x x x x //
    else if ($province != 'all' && $municipality != 'all' && $district != 'all' && $nature != 'all' && $date != 'all' && $law != 'all') {
      $data['locations'] = $this->Map_model->getLocationsAll($province, $municipality, $district, $nature, $date, $law);
    }
    // - - - - - - //
    else {
      $data['locations'] = $this->Map_model->getLocations();
    }

    $data['province_filtered'] = $province;
		$data['municipality_filtered'] = $municipality;
    $data['district_filtered'] = $district;
    $data['nature_filtered'] = $nature;
    $data['date_filtered'] = $date;
    $data['law_filtered'] = $law;

    $data['provinces'] = $this->Map_model->getProvinces();
    $data['municipalities'] = $this->Map_model->getMunicipalities();
    $data['districts'] = $this->Map_model->getDistricts();
    $data['natures'] = $this->Map_model->getNatureOfBusinesses();
    $data['laws'] = $this->Map_model->getApplicableLaws();

    $this->global_data->templater('map_view/search', $data);
  }
}
