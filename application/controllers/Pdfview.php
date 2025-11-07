<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdfview extends CI_Controller {
  public function __construct() {
    parent::__construct();
    $this->load->helper(array('url', 'html', 'new'));
    $this->load->model('Pdfview_model');
    $this->load->model('Pdf_model');
  }

  public function cir_aqm() {
    $this->load->library('Pdfview');
    $html = $this->load->view('pdf_view/new_cir_aqm', [], true);
    $this->pdfview->createPDF($html, 'nov_form', false);
  }

  public function cir_eia() {
    $this->load->library('Pdfview');
    $html = $this->load->view('pdf_view/new_cir_eia', [], true);
    $this->pdfview->createPDF($html, 'nov_form', false);
  }

  public function cir_hwm() {
    $this->load->library('Pdfview');
    $html = $this->load->view('pdf_view/new_cir_hwm', [], true);
    $this->pdfview->createPDF($html, 'nov_form', false);
  }

  public function cir_wqm() {
    $this->load->library('Pdfview');
    $html = $this->load->view('pdf_view/new_cir_wqm', [], true);
    $this->pdfview->createPDF($html, 'nov_form', false);
  }

  public function icir($id){
    //ini_set('memory_limit', '2048M');
    $this->load->library('Pdf');
    $model = new Pdf_model;
    $data['row'] = $model->fetchData($id);
    $data['products'] = $model->fetchEstablishmentProduct($id);
    $data['permits_icir'] = $model->fetchIcir_permits($id);
    $data['inspector1'] = $model->fetchInspector1($id);
    $data['inspector2'] = $model->fetchInspector2($id);
    $data['attachments'] = json_decode($model->fetchData($id)->attachements);
    $decoded = json_decode($model->fetchSummaryCompliance($id)->table_content);
    $data['pd_1586'] = array();
    if($decoded !== NULL){
        for($i = 0;$i < count($decoded); $i++){
        if(!empty($decoded[$i]->condition_id)){
          if($decoded[$i]->condition_id == 4){
            $data['pd_1586'][] = array(
              'condition_name' => $model->getCondition_Name($decoded[$i]->condition_id)[0]->condition_name,
              'requirements_name' => $decoded[$i]->requirements_name,
              'compliant' => $decoded[$i]->compliant,
              'remarks' => $decoded[$i]->remarks
            );
          }
        }else{
          break;
          $data['pd_1586'][] = array(
            'condition_name' => '',
            'requirements_name' => $decoded[$i]->requirements_name,
            'compliant' => $decoded[$i]->compliant,
            'remarks' => $decoded[$i]->remarks
          );
        }
        
      }
    }
    $data['ra_6969'] = array();
    if($decoded !== NULL){

      for($i = 6-1; $i < count($decoded);$i++){
        $data['ra_6969'][] = $decoded[$i];
        if($decoded[$i]->requirements_id == 19){
          break;
        }
      }
    }

    $data['ra_8749'] = array();
    if($decoded !== NULL){

      for($i = 20-1; $i < count($decoded);$i++){
        $data['ra_8749'][] = $decoded[$i];
        if($decoded[$i]->requirements_id == 30){
          break;
        }
      }
    }

    $data['ra_9275'] = array();
    if($decoded !== NULL){

      for($i = 31-1; $i < count($decoded);$i++){
        $data['ra_9275'][] = $decoded[$i];
        if($decoded[$i]->requirements_id == 38){
          break;
        }
      }
    }

    $data['ra_9003'] = array();
    if($decoded !== NULL){

      for($i = 39-1; $i < count($decoded);$i++){
        $data['ra_9003'][] = $decoded[$i];
        if($decoded[$i]->requirements_id == 43){
          break;
        }
      }
    }

    $data['pco_accred'] = array();
    if($decoded !== NULL){

      for($i = 44-1; $i < count($decoded);$i++){
        $data['pco_accred'][] = $decoded[$i];
        if($decoded[$i]->requirements_id == 45){
          break;
        }
      }
    }

    $data['smr'] = array();
    if($decoded !== NULL){

      for($i = 46-1; $i < count($decoded);$i++){
        $data['smr'][] = $decoded[$i];
        if($decoded[$i]->requirements_id == 47){
          break;
        }
      }
    }
    /*
    echo "<pre>";
    print_r($data);
    exit();
    */
    $html = $this->output->get_output();
    $html .= $this->load->view('pdf_test/icir_emed',$data,TRUE);
    $this->dompdf->set_paper('legal','portrait');
    $this->dompdf->loadHtml($html);
    $this->dompdf->render();

    $this->dompdf->stream('sample.pdf',array("Attachment"=>0));
  }
}
