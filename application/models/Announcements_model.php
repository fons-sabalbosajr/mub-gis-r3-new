<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Announcements_model extends CI_Model {
  public function __construct() {
    $this->load->database();
  }

  public function fetch() {
    $this->db->order_by('announcement_id', 'asc');
    $query = $this->db->get('announcements');
    return $query->result();
  }

  public function fetch_announcement($id) {
    $id = (int)$id;
    $this->db->where('announcement_id', $id);
    $query = $this->db->get('announcements');
    return $query->result();
  }

  public function fetch_permission($user_id) {
    $this->db->where('user_id', $user_id);
    $query = $this->db->get('users');
    return $query->result();
  }

  public function insert($user_id) {
    $date_today = date("Y-m-d");

    $data = array (
      'user_id' => $user_id,
      'title' => $this->input->post('announcement_title'),
      'message' => $this->input->post('announcement_message'),
      'date_created' => $date_today
    );

    $this->db->insert('announcements', $data);
  }

  public function update($id) {
    $data = array (
      'title' => $this->input->post('announcement_title'),
      'message' => $this->input->post('announcement_message'),
    );

    $this->db->where('announcement_id', $id);
    $this->db->update('announcements', $data);
  }

  public function delete($id) {
    $this->db->where('announcement_id', $id);
    $this->db->delete('announcements');
  }

  public function fetchinfo() {
		$sql = "SELECT
				a.title,
        a.message,
        u.firstname as published_firstname,
        u.lastname as published_lastname,
        u.name_extension as published_name_extension,
        a.date_created as date_announcement
			FROM `announcements` a
			LEFT JOIN `users` u ON u.user_id = a.user_id";
		$query = $this->db->query($sql);
		return $query->result();
  }

  public function fetchinfo_dashboard() {
		$sql = "SELECT
				a.title,
        a.message,
        u.firstname as published_firstname,
        u.lastname as published_lastname,
        u.name_extension as published_name_extension,
        a.date_created as date_announcement
			FROM `announcements` a
			LEFT JOIN `users` u ON u.user_id = a.user_id
      ORDER by a.date_created DESC
      LIMIT 5";
		$query = $this->db->query($sql);
		return $query->result();
  }
}
