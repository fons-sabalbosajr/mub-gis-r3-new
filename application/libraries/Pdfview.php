<?php

use Dompdf\Dompdf;

defined('BASEPATH') OR exit('No direct script access allowed');

  require_once(dirname(__FILE__) . '/dompdf/dompdf/autoload.inc.php');

  class Pdfview {
    function createPDF($html, $filename='', $download=TRUE, $paper='', $orientation='portrait') {
      $dompdf = new Dompdf();
      $dompdf->loadHtml($html);
      $dompdf->setPaper('legal', $orientation);

      // $dompdf = new Dompdf\Dompdf();
      // $dompdf->load_html($html);
      // $dompdf->set_paper('DEFAULT_PDF_PAPER_SIZE', $orientation);

      $dompdf->render();

      if ($download) {
        $dompdf->stream($filename.'.pdf', array('Attachment' => 1));
      }

      else {
        $dompdf->stream($filename.'.pdf', array('Attachment' => 0));
      }
    }
  }
?>
