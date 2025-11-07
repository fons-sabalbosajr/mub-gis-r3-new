<?php

defined('BASEPATH') or exit('No direct script access allowed');

  class Testpdf extends CI_Controller
  {
    public function __construct(){
        parent::__construct();
  // load helper
        $this->load->helper(array('url', 'html', 'new'));
        $this->load->model('Pdf_model');
        $this->load->model('Pdfviews_model');
    }
    public function icir($id){
      //ini_set('memory_limit', '2048M');
      $model = new Pdf_model;
      $data['row'] = $model->fetchData($id);
      $data['products'] = $model->fetchEstablishmentProduct($id);
      $data['permits_icir'] = $model->fetchIcir_permits($id);
      $data['inspector1'] = $model->fetchInspector1($id);
      $data['inspector2'] = $model->fetchInspector2($id);
      $data['approval1'] = $model->fetchApproval1($id);
      $data['approval2'] = $model->fetchApproval2($id);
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
    public function testData($id){
      $model = new Pdf_model;
      
      $data['row'] = (!empty($model->fetchData($id)))?$model->fetchData($id):"";
      $data['newrow'] = $model->geticir_id($id);
      echo "<pre>";
      print_r($data);
      exit();
    }
    public function testCirData($id){
      $model = new Pdfviews_model;
      
      $data['row'] = $model->getAQMPurpose($id)[0]->cir_id;
      echo "<pre>";
      print_r($data);
      exit();
    }
    public function icirPdfEmedData($id){
      //echo memory_get_usage();
      $model = new Pdf_model;
      $data['row'] = array();
      $data['products'] = array();
      $data['permits_icir'] = array();
      $datas['pd_1586'] = array();
      $datas['ra_6969'] = array();
      $datas['ra_8749'] = array();
      $datas['ra_9275'] = array();
      $datas['ra_9003'] = array();
      $datas['pco_accred'] = array();
      $datas['smr'] = array();
      $data['attachments']= array();

      if($model->geticir_id($id) != null){
        $data['row'] = (!empty($model->fetchData($id)))?$model->fetchData($id):"";
        if($model->getEstId($id)[0]->establishment_id != null){
          $data['products'] = (!empty($model->fetchEstablishmentProduct($id)))?$model->fetchEstablishmentProduct($id):"";
        }
        $data['permits_icir'] = (!empty($model->fetchIcir_permits($id)))?$model->fetchIcir_permits($id):"";
        $data['inspector1'] = (!empty($model->fetchInspector1($id)))?$model->fetchInspector1($id):"";
        $data['inspector2'] = (!empty($model->fetchInspector2($id)))?$model->fetchInspector2($id):"";
        $data['approval1'] = (!empty($model->fetchApproval1($id)))?$model->fetchApproval1($id):"";
        $data['approval2'] = (!empty($model->fetchApproval2($id)))?$model->fetchApproval2($id):"";
        $ar = [];
        $ar = json_decode($model->fetchData($id)->attachements);
        $data['attachments'] = $ar;
        $decoded = (!empty($model->fetchSummaryCompliance($id)->table_content))?json_decode($model->fetchSummaryCompliance($id)->table_content):null;
        $data['decode'] = (!empty($model->fetchSummaryCompliance($id)->table_content))?json_decode($model->fetchSummaryCompliance($id)->table_content):"";
        $len = (!empty($model->fetchSummaryCompliance($id)->table_content))?count(json_decode($model->fetchSummaryCompliance($id)->table_content)):"";
        $datas['pd_1586'] = array();
        if($decoded !== NULL){
          for($i = 0;$i < count($decoded); $i++){
            if(!empty($decoded[$i]->condition_id)){
              if($decoded[$i]->condition_id == 4){
                $datas['pd_1586'][] = array(
                  'condition_name' => $model->getCondition_Name($decoded[$i]->condition_id)[0]->condition_name,
                  'requirements_name' => $decoded[$i]->requirements_name,
                  'compliant' => $decoded[$i]->compliant,
                  'remarks' => $decoded[$i]->remarks
                );
              }
            }else{
              break;
              $datas['pd_1586'][] = array(
                'condition_name' => '',
                'requirements_name' => $decoded[$i]->requirements_name,
                'compliant' => $decoded[$i]->compliant,
                'remarks' => $decoded[$i]->remarks
              );
            }
            
            
          }
        }else{
          $datas['pd_1586'] = NULL;
        }

        $datas['ra_6969'] = array();
        if($decoded !== NULL){

          for($i = 6-1; $i < count($decoded);$i++){
            $datas['ra_6969'][] = $decoded[$i];
            if($decoded[$i]->requirements_id == 19){
              break;
            }
          }
        }

        $datas['ra_8749'] = array();
        if($decoded !== NULL){

          for($i = 20-1; $i < count($decoded);$i++){
            $datas['ra_8749'][] = $decoded[$i];
            if($decoded[$i]->requirements_id == 30){
              break;
            }
          }
        }

        $datas['ra_9275'] = array();
        if($decoded !== NULL){

          for($i = 31-1; $i < count($decoded);$i++){
            $datas['ra_9275'][] = $decoded[$i];
            if($decoded[$i]->requirements_id == 38){
              break;
            }
          }
        }

        $datas['ra_9003'] = array();
        if($decoded !== NULL){

          for($i = 39-1; $i < count($decoded);$i++){
            $datas['ra_9003'][] = $decoded[$i];
            if($decoded[$i]->requirements_id == 43){
              break;
            }
          }
        }

        $datas['pco_accred'] = array();
        if($decoded !== NULL){

          for($i = 44-1; $i < count($decoded);$i++){
            $datas['pco_accred'][] = $decoded[$i];
            if($decoded[$i]->requirements_id == 45){
              break;
            }
          }
        }

        $datas['smr'] = array();
        if($decoded !== NULL){

          for($i = 46-1; $i < count($decoded);$i++){
            $datas['smr'][] = $decoded[$i];
            if($decoded[$i]->requirements_id == 47){
              break;
            }
          }
        }
      }
      echo "<pre>";
      print_r($datas);
      print_r($data);
      exit();

    }

    public function survey($id){
      //ini_set('memory_limit', '2048M');
      $model = new Pdf_model;
      $data['row'] = $model->fetchData($id);
      $data['products'] = $model->fetchEstablishmentProduct($id);

      /*
      echo "<pre>";
      print_r($data);
      exit();
      */
      $html = $this->output->get_output();
      $html .= $this->load->view('pdf_test/survey',$data,TRUE);
      $this->dompdf->set_paper('legal','portrait');
      $this->dompdf->loadHtml($html);
      $this->dompdf->render();
     
      $this->dompdf->stream('sample.pdf',array("Attachment"=>0));
    }

    public function cir_aqm($id){
      //ini_set('memory_limit', '2048M');
      $model = new Pdf_model;
      $data['row'] = $model->fetchData($id);
      $data['products'] = $model->fetchEstablishmentProduct($id);

      /*
      echo "<pre>";
      print_r($data);
      exit();
      */
      $html = $this->output->get_output();
      $html .= $this->load->view('pdf_test/cir_aqm',$data,TRUE);
      $this->dompdf->set_paper('legal','portrait');
      $this->dompdf->loadHtml($html);
      $this->dompdf->render();
     
      $this->dompdf->stream('sample.pdf',array("Attachment"=>0));
    }

    public function cir_eia($id){
      //ini_set('memory_limit', '2048M');
      $model = new Pdf_model;
      $data['row'] = $model->fetchData($id);
      $data['products'] = $model->fetchEstablishmentProduct($id);

      /*
      echo "<pre>";
      print_r($data);
      exit();
      */
      $html = $this->output->get_output();
      $html .= $this->load->view('pdf_test/cir_eia',$data,TRUE);
      $this->dompdf->set_paper('legal','portrait');
      $this->dompdf->loadHtml($html);
      $this->dompdf->render();
     
      $this->dompdf->stream('sample.pdf',array("Attachment"=>0));
    }

    public function cir_hwm($id){
      //ini_set('memory_limit', '2048M');
      $model = new Pdf_model;
      $data['row'] = $model->fetchData($id);
      $data['products'] = $model->fetchEstablishmentProduct($id);

      /*
      echo "<pre>";
      print_r($data);
      exit();
      */
      $html = $this->output->get_output();
      $html .= $this->load->view('pdf_test/cir_hwm',$data,TRUE);
      $this->dompdf->set_paper('legal','portrait');
      $this->dompdf->loadHtml($html);
      $this->dompdf->render();
     
      $this->dompdf->stream('sample.pdf',array("Attachment"=>0));
    }

    public function cir_wqm($id){
      //ini_set('memory_limit', '2048M');
      $model = new Pdf_model;
      $data['row'] = $model->fetchData($id);
      $data['products'] = $model->fetchEstablishmentProduct($id);

      /*
      echo "<pre>";
      print_r($data);
      exit();
      */
      $html = $this->output->get_output();
      $html .= $this->load->view('pdf_test/cir_wqm',$data,TRUE);
      $this->dompdf->set_paper('legal','portrait');
      $this->dompdf->loadHtml($html);
      $this->dompdf->render();
     
      $this->dompdf->stream('sample.pdf',array("Attachment"=>0));
    }
  }
?>
