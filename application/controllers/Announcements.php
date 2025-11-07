<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Announcements extends CI_Controller {
  public function __construct() {
    parent::__construct();
    if(!$this->__user->is_authenticated()) { redirect('secure/login', 'refresh'); exit(); }

    $this->load->model('Announcements_model');
  }

  public function index() {
    $data = array(
      'pageId' => 'announcements',
      'title' => 'Announcements'
    );

    $user_id = $this->session->userdata('user_id');

    $data['announcements'] = $this->Announcements_model->fetch();
    $data['permission'] = $this->Announcements_model->fetch_permission($user_id);
    $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;

    $data['exppermits']		= $this->dashboard_model->getExpiredLists(10, $page);

    $this->global_data->templater('announcements/all', $data);
  }

  public function insert() {
    $user_id = $this->session->userdata('user_id');

    $this->Announcements_model->insert($user_id);
    redirect('announcements');
  }

  public function update($id) {
    $this->Announcements_model->update($id);
    redirect('announcements');
  }

  public function delete($id) {
  	$this->Announcements_model->delete($id);
  	redirect('announcements');
  }
}
