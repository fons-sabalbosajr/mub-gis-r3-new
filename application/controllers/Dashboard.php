<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if(!$this->__user->is_authenticated()) { redirect('secure/login', 'refresh'); exit(); }
    }

    public function index() {
      $province		= $this->session->userdata('province_filter');
      $municipality	= $this->session->userdata('municipality_filter');
      $district		= $this->session->userdata('district_filter');
      $nb_subtype		= $this->session->userdata('nb_filter');
      $applicable_law = $this->session->userdata('applicable_law_filter');
      $user_id = $this->session->userdata('user_id');
      $user_department = $this->session->userdata('user_department');
      $user_province = $this->session->userdata('user_province');
      $user_position_id = $this->session->userdata('user_position_id');
      
      $total_establishment = $this->dashboard_model->total_establishment($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id)[0]->total;
      // echo "<pre>";
      // print_r($total_establishment);
      // exit();
      $total_icir = $this->dashboard_model->total_icir($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id)[0]->total;
      //$total_expired_permits = $this->icir_model->total_expired_permits($province, $municipality, $district, $nb_subtype, $applicable_law)[0]->total;
      $total_nov = count($this->dashboard_model->total_nov($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id));
      $total_nov_approved = $this->dashboard_model->total_nov_approved($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id)[0]->total;
      $total_nov_pending = $this->dashboard_model->total_nov_pending($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id)[0]->total;
        $announcement = $this->announcements_model->fetchinfo_dashboard();
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

        $data = array(
          'pageId'          => 'dashboard',
          'title'           => 'Dashboard',
          'total_establishment' => $total_establishment,
          'total_icir' => $total_icir,
          //'total_expired_permits' => $total_expired_permits,
          'total_nov' => $total_nov,
          'total_nov_approved' => $total_nov_approved,
          'total_nov_pending' => $total_nov_pending,
          'announcement'    => $announcement,
          'all_provinces'		=> $this->establishment_model->getDistinctEstablishments($filter="province"),
          'all_municipality'	=> $this->establishment_model->getDistinctEstablishments($filter="municipality"),
          'all_district'		=> $this->establishment_model->getDistinctEstablishments($filter="district"),
          'all_nb_subtype'	=> $this->establishment_model->getDistinctEstablishments($filter="nb_subtype"),
			    'all_applicable_law'=> $this->establishment_model->getDistinctEstablishments($filter="environmental_law"),
			    'exppermits'=> $this->dashboard_model->getExpiredLists(10, $page)
        );

        $this->global_data->templater('dashboard', $data);
    }

    public function filter() {
        $date = $this->input->post('date');
        if ($date) {
          $date_split = explode(" to ", $date);
          $date_from = $date_split[0];
          $date_to = $date_split[1];
        } else {
          $date_from = null;
          $date_to = null;
        }
        
        $province_id	 = $this->input->post('province');
        $municipality_id = $this->input->post('municipality');
        $district_id 	 = $this->input->post('district');
        $nb_subtype_id 	 = $this->input->post('nb_subtype');
        $applicable_law_id = $this->input->post('applicable_law');
        if( !empty($province_id) || !empty($municipality_id) || !empty($district_id) || !empty($nb_subtype_id) || !empty($applicable_law_id) ) { /* || !empty($status) */
          $this->session->set_userdata('province_filter', $province_id);
          $this->session->set_userdata('municipality_filter', $municipality_id);
          $this->session->set_userdata('district_filter', $district_id);
          $this->session->set_userdata('nb_filter', $nb_subtype_id);
          $this->session->set_userdata('applicable_law_filter', $applicable_law_id);
          $this->session->set_userdata('date_from_filter', $date_from);
          $this->session->set_userdata('date_to_filter', $date_to);
        }else{
          $this->session->unset_userdata('province_filter');
          $this->session->unset_userdata('municipality_filter');
          $this->session->unset_userdata('district_filter');
          $this->session->unset_userdata('nb_filter');
          $this->session->unset_userdata('applicable_law_filter');
          $this->session->unset_userdata('date_from_filter');
          $this->session->unset_userdata('date_to_filter');
        }

        if($this->uri->segment(1) == 'dashboard') {
          redirect('/dashboard/live'); // dashboard live
        } else {
          redirect('/'); // dashboard demo
        }
        
    }

    public function live() {
      $province		= $this->session->userdata('province_filter');
      $municipality	= $this->session->userdata('municipality_filter');
      $district		= $this->session->userdata('district_filter');
      $nb_subtype		= $this->session->userdata('nb_filter');
      $applicable_law = $this->session->userdata('applicable_law_filter');
      $user_id = $this->session->userdata('user_id');
      $user_department = $this->session->userdata('user_department');
      $user_province = $this->session->userdata('user_province');
      $user_position_id = $this->session->userdata('user_position_id');
      
      $total_establishment = $this->dashboard_model->total_establishment($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id)[0]->total;
      
      $total_icir = $this->dashboard_model->total_icir($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id)[0]->total;
      // echo "<pre>";
      // print_r($total_icir);
      // exit();
      //$total_expired_permits = $this->icir_model->total_expired_permits($province, $municipality, $district, $nb_subtype, $applicable_law)[0]->total;
      $total_nov = count($this->dashboard_model->total_nov($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id));
      $total_nov_approved = $this->dashboard_model->total_nov_approved($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id)[0]->total;
      $total_nov_pending = $this->dashboard_model->total_nov_pending($province, $municipality, $district, $nb_subtype, $applicable_law, $user_id, $user_department, $user_province, $user_position_id)[0]->total;
      $announcement = $this->announcements_model->fetchinfo_dashboard();

      /*
      * Start Graph
      */

      // monthly icir - line graph
      $monthly_icir = array();
      for ($i=1; $i < 12; $i++) { 
        $monthly_icir[] = $this->dashboard_model->monthly_icir($i, $province, $municipality, $district, $nb_subtype, $applicable_law)[0]->total;
      }

      // status icir - pie graph
      $status_icir_pending = $this->dashboard_model->status_icir('pending', $province, $municipality, $district, $nb_subtype, $applicable_law)[0]->total;
      $status_icir_approved = $this->dashboard_model->status_icir('approved', $province, $municipality, $district, $nb_subtype, $applicable_law)[0]->total;
      $status_icir_declined = $this->dashboard_model->status_icir('declined', $province, $municipality, $district, $nb_subtype, $applicable_law)[0]->total;
      $status_icir = array($status_icir_pending, $status_icir_approved, $status_icir_declined);

      // top inspector accomplishemnt vs target - dual bar graph
      $list_inspector = $this->dashboard_model->list_inspector();
      $top_inspector = array();
      foreach ($list_inspector as $item) {
        $inspector_target_nb = $this->dashboard_model->top_inspector_target_nb(array($item->user_id))[0]->total;
        $inspector_target_area = $this->dashboard_model->top_inspector_target_area(array($item->user_id))[0]->total;
        $inspector_accomplishment = $this->dashboard_model->top_inspector_accomplishment(array($item->user_id))[0]->total;
        $top_inspector[] = array(
          'name' => $item->firstname.' '.$item->lastname,
          'target' => $inspector_target_nb + $inspector_target_area,
          'accomplishment' => $inspector_accomplishment,
        );
      }
      @rsort($top_inspector, function($a, $b) {
          return $a['accomplishment'] <=> $b['accomplishment'];
      });

      // division accomplishemnt vs target - bar and line graph
      $division_arr = array();
      $division = ['EMED - AWECMES', 'EMED-HAZ-AWECMES', 'PEMU', 'MANILA BAY UNIT'];
      foreach ($division as $div) {
        $division_target_sum = 0;
        $division_accomplishment_sum = 0;
        $list_users = $this->dashboard_model->all_users(array($div));
        foreach ($list_users as $item) {
          $division_target = $this->dashboard_model->division_target(array($item->user_id))[0]->total;
          $division_target_sum += $division_target;

          $division_accomplishment = $this->dashboard_model->division_accomplishment(array($item->user_id))[0]->total;
          $division_accomplishment_sum += $division_accomplishment;
        }
        $division_arr[] = array(
          'division' => $div,
          'target' => $division_target_sum,
          'accomplishment' => $division_accomplishment_sum
        );
        // echo "<pre>";
        // print_r($division_arr);
        // exit();
      }
      
      // nature of business accomplishemnt vs target - dual bar graph
      $nature_business_arr = array();
      $nature_business_ids = [1, 2, 3, 4, 5];
      foreach ($nature_business_ids as $nb_id) {
        $nature_business_arr[] = array(
          'target' => $this->dashboard_model->nb_target(array($nb_id))[0]->total,
          'accomplishment' => $this->dashboard_model->nb_accomplishment(array($nb_id))[0]->total
        );
      }

      // echo "<pre>";
      // print_r($nb_target);
      // exit();
      
      $data = array(
        'pageId'          => 'dashboard',
        'title'           => 'Dashboard',
        'total_establishment' => $total_establishment,
        'total_icir' => $total_icir,
        //'total_expired_permits' => $total_expired_permits,
        'total_nov' => $total_nov,
        'total_nov_approved' => $total_nov_approved,
        'total_nov_pending' => $total_nov_pending,
        'announcement'    => $announcement,
        'all_provinces'		=> $this->establishment_model->getDistinctEstablishments($filter="province"),
        'all_municipality'	=> $this->establishment_model->getDistinctEstablishments($filter="municipality"),
        'all_district'		=> $this->establishment_model->getDistinctEstablishments($filter="district"),
        'all_nb_subtype'	=> $this->establishment_model->getDistinctEstablishments($filter="nb_subtype"),
        'all_applicable_law' => $this->establishment_model->getDistinctEstablishments($filter="environmental_law"),
        'monthly_icir' => $monthly_icir,
        'status_icir' => $status_icir,
        'top_inspector' => array_slice($top_inspector, 0, 5),
        'division' => $division_arr,
        'nature_business' => $nature_business_arr
      );

      $this->global_data->templater_lou('dashboard_live', $data);
    }

    // public function live() {
    //     $total_establishment = $this->establishment_model->total_establishment()[0]->total;
    //     $total_icir = $this->icir_model->total_icir()[0]->total;
    //     $total_expired_permits = $this->icir_model->total_expired_permits()[0]->total;
    //     $total_nov = $this->establishment_model->total_nov()[0]->total;
    //     $total_nov_approved = $this->establishment_model->total_nov_approved()[0]->total;
    //     $total_nov_pending = $this->establishment_model->total_nov_pending()[0]->total;
    //     $announcement = $this->announcements_model->fetchinfo_dashboard();
    //     $announcement = $this->announcements_model->fetchinfo_dashboard();
    //     $data = array(
    //       'pageId'          => 'dashboard',
    //       'title'           => 'Dashboard',
    //       'total_establishment' => $total_establishment,
    //       'total_icir' => $total_icir,
    //       'total_expired_permits' => $total_expired_permits,
    //       'total_nov' => $total_nov,
    //       'total_nov_approved' => $total_nov_approved,
    //       'total_nov_pending' => $total_nov_pending,
    //       'announcement'    => $announcement,
    //       'all_provinces'		=> $this->establishment_model->getDistinctEstablishments($filter="province"),
    //       'all_municipality'	=> $this->establishment_model->getDistinctEstablishments($filter="municipality"),
    //     );

    //     $this->global_data->templater('dashboard', $data);
    // }

    public function filter_id(){
      $province_id = $_POST['province_id'];
      if ($province_id) {

        //get municipality
        $result = $this->establishment_model->getMunicipalityByID($province_id);
      }else{
        //getMunicipalityByAll
        $result = $this->establishment_model->getDistinctEstablishments($filter="municipality");
      }

      echo json_encode($result);
    }

}
