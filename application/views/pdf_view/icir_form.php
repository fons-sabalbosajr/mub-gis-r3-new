<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>INTEGRATED COMPLIANCE INSPECTION REPORT</title>

    <style>
      html {
        margin-top: 80px;
        margin-bottom: 60px;
      }

      body {
        background-color: #FFFFFF;
      }

      .main-margin {
        margin: 0px 30px;
      }

      .sub-main-margin {
        margin: 0px 20px;
      }

      .main-margin-top {
        margin-top: 15px;
      }

      .row {
        width: 100%;
      }

      .col-point-2 {
        width: 5%;
      }

      .col-1 {
        width: 8.33%;
      }

      .col-2 {
        width: 16.66%;
      }

      .col-3 {
        width: 25%;
      }

      .col-4 {
        width: 33.33%
      }

      .col-5 {
        width: 41.66%;
      }

      .col-6 {
        width: 50%;
      }

      .col-7 {
        width: 58.33%;
      }

      .col-8 {
        width: 66.66%;
      }

      .col-9 {
        width: 75%;
      }

      .col-10 {
        width: 83.33%;
      }

      .col-11 {
        width: 91.66%;
      }

      .col-12 {
        width: 100%;
      }

      .border-top-zero {
        border-top: 0 black solid;
      }

      .border-bottom-zero {
        border-bottom: 0 black solid;
      }

      .border-y-zero {
        border-top: 0 black solid;
        border-bottom: 0 black solid;
      }

      .margin-x {
        margin: 0px 70px;
      }

      .text-fourteen {
        font-size: 14px;
      }

      .text-fifteen {
        font-size: 15px;
      }

      .text-seventeen {
        font-size: 17px;
      }

      table {
        width: 100%;
        margin: 0px 20px;
        border-collapse: collapse;
      }

      td, th {
        width: 50%;
        border: 1px solid #000;
        padding: 0px 7px;
        vertical-align: top;
      }

      .no-border {
        border: none;
      }

      .float-left {
        float: left;
      }

      .float-right {
        float: right;
      }

      .text-left {
        text-align: left;
      }

      .text-right {
        text-align: right;
      }

      .text-center {
        text-align: center;
      }

      .text-justify {
        text-align: justify;
      }

      .align-middle {
        vertical-align: middle;
      }

      .align-bottom {
        vertical-align: bottom;
      }

      .text-bold {
        font-weight: bold;
      }

      .text-italic {
        font-style: italic;
      }

      .text-underline {
        text-decoration: underline;
      }

      .blank-space {
        border-bottom: 1px solid black;
        display: table-cell;
      }

      .logo {
        position: absolute;
        width: 90px;
        height: 90px;
        margin-left: 60px;
      }

      .header, .footer {
        width: 100%;
        position: fixed;
      }

      .header {
        top: -20px;
      }

      .footer {
        bottom: 10px;
      }

      .pagenum:before {
        content: counter(page);
      }

      .pagetotal:after {
        content: counter(page);
        counter-increment: page;
      }
    </style>
  </head>

  <body class="text-fourteen">
    <div class="main-margin header">
      FM-EMED-AWE-001 Rev. 00
    </div>

    <div class="footer text-twelve text-right">
      Page <span class="pagenum text-bold"></span><br>
    </div>

    <?php

use Sabberworm\CSS\Value\Value;

      $root = base_url();
      $data = file_get_contents($root . 'assets/images/logo1.png');
      $base64 = 'data:image/' . ';base64,' . base64_encode($data);
    ?>

    <img class="logo" src="<?php echo $base64; ?>">

    <div class="text-center">Republic of the Philippines</div>
    <div class="text-center">Department of Environment and Natural Resources</div>
    <div class="text-bold text-center">ENVIRONMENTAL MANAGEMENT BUREAU - Region III</div>
    <div class="text-center">City of San Fernando, Pampanga</div>

    <div class="main-margin-top text-center">ENVIRONMENTAL MONITORING AND ENFORCEMENT DIVISION</div>

    <div class="main-margin text-bold text-center">INTEGRATED COMPLIANCE INSPECTION REPORT</div>

    <div class="main-margin main-margin-top text-bold">1. GENERAL INFORMATION</div>

    <table>
      <tr class="row">
        <td class="col-12" colspan="5" style="border-bottom: none;">
          Applicable Environmental Laws:
        </td>
      </tr>

      <tr>
        <td class="text-center" style="border-top: none; border-right: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->app_law_PD_1586 == '1') { echo 'checked'; } ?>>
            <span>PD-1586</span>
          </label>
        </td>

        <td class="text-center" style="border-top: none; border-left: none; border-right: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->app_law_RA_6969 == '1') { echo 'checked'; } ?>>
            <span>RA-6969</span>
          </label>
        </td>

        <td class="text-center" style="border-top: none; border-left: none; border-right: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->app_law_RA_8749 == '1') { echo 'checked'; } ?>>
            <span>RA-8749</span>
          </label>
        </td>

        <td class="text-center" style="border-top: none; border-left: none; border-right: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->app_law_RA_9275 == '1') { echo 'checked'; } ?>>
            <span>RA-9275</span>
          </label>
        </td>

        <td class="text-center" style="border-top: none; border-left: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->app_law_RA_9003 == '1') { echo 'checked'; } ?>>
            <span>RA-9003</span>
          </label>
        </td>
      </tr>
    </table>

    <table>
      <tr class="row">
        <td class="col-3" style="padding-bottom: 20px; border-top: none;">Name of Establishment:</td>
        <td class="col-9" colspan="2" style="vertical-align: middle; border-top: none;"><?php echo $establishment->name; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="padding-bottom: 20px; border-top: none;">Address:</td>
        <td class="col-9" colspan="2" style="vertical-align: middle;"><?php echo $establishment->barangay; ?>, <?php echo $establishment->municipality; ?>, <?php echo $establishment->province; ?></td>
      </tr>
    </table>

    <table>
      <tr class="row">
        <td class="col-3" style="padding-bottom: 20px;">PSIC Code:</td>
        <td class="col-4" style="vertical-align: middle;"><?php echo $psic_code; ?></td>
        <td class="col-5" style="padding-bottom: 20px;">Coordinates: <?php echo $establishment->latitude; ?>, <?php echo $establishment->longitude; ?></td>
      </tr>
    </table>

    <table>
      <tr class="row">
        <td class="col-12" style="padding-bottom: 20px; border-top: none;">Nature of Business: <?php echo $establishment->specific_subtype; ?></td>
      </tr>
    </table>

    <table>
      <tr class="row">
        <td class="col-5" style="border-top: none;">Year Established:
          <?php
            if ($establishment->year_stablished != '0000') {
              echo date($establishment->year_stablished);
            }
          ?>
        </td>
        <td class="col-2" style="border-top: none;">Date and time of inspection:</td>
        <td class="col-5" style="border-top: none;">
          <?php
            if ($icir->date_inspection != '0000-00-00 00:00:00') {
              echo date("F d, Y", strtotime($icir->date_inspection));
            }
          ?>
        </td>
      </tr>
    </table>

    <table>
      <tr class="row">
        <td class="col-4" style="border-top: none;">Operating hours / day: <br> <?php echo $establishment->operating_hours_hour; ?></td>
        <td class="col-4" style="border-top: none;">Operating days / week: <br> <?php echo $establishment->operating_days_week; ?></td>
        <td class="col-4" style="border-top: none;">Operating days / year: <br> <?php echo $establishment->operating_days_year; ?></td>
      </tr>
    </table>

    <table class="main-margin-top">
      <tr class="row text-bold text-center">
        <td class="col-4">Product Lines</td>
        <td class="col-4">Production Rate as Declared in the ECC (Unit / day)</td>
        <td class="col-4">Actual Production Rate (Unit / day)</td>
      </tr>

      <?php foreach ($products as $row) { ?>
        <?php $row_number = 1; ?>
        <tr>
          <td><?php echo $row_number; ?>. <?php echo $row->product_lines; ?></td>
          <td class="text-center"><?php echo $row->production_rate; ?></td>
          <td><?php echo $row->actual_production_rate; ?></td>
        </tr>
        <?php $row_number += 1; ?>
      <?php } ?>
    </table>

    <table class="main-margin-top">
      <tr class="row">
        <td class="col-3" style="padding-bottom: 20px;">Name of Managing Head:</td>
        <td class="col-9" colspan="2" style="vertical-align: middle;"><?php echo $establishment->name_managing_head; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="padding-bottom: 20px;">Name of PCO:</td>
        <td class="col-9" colspan="2" style="vertical-align: middle;"><?php echo $establishment->name_pco; ?></td>
      </tr>
    </table>

    <table>
      <tr class="row">
        <td class="col-3" style="padding-bottom: 20px; border-top: none;">PCO Accreditation No.:</td>
        <td class="col-4" style="vertical-align: middle; border-top: none;"><?php echo $establishment->pco_accreditation_no; ?></td>
        <td class="col-5" style="padding-bottom: 20px; border-top: none;">Date of Effectivity:
          <?php
            if ($establishment->pco_effectivity_date != '0000-00-00') {
              echo date("F d, Y", strtotime($establishment->pco_effectivity_date));
            }
          ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3" style="padding-bottom: 20px;">Phone / Fax No.:</td>
        <td class="col-4" style="vertical-align: middle;"><?php echo $establishment->phone_no; ?></td>
        <td class="col-5" style="padding-bottom: 20px;">Email Address: <?php echo $establishment->email_address; ?></td>
      </tr>
    </table>

    <div class="main-margin main-margin-top text-bold">2. PURPOSE OF INSPECTION</div>

    <div class="main-margin main-margin-top">
      <input type="checkbox" class="align-bottom" <?php if ($icir->poi_verify_accuracy == '1') { echo 'checked'; } ?>>
      <label>Verify accuracy of information submitted by the establishment pertaining to new permit applications, renewals, or modification.</label>

      <ul style="list-style-type: none;">
        <li><input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php if ($icir->poi_verify_operate == '1') { echo 'checked'; } ?>> Permit to Operate Air (POA)</li>
        <li><input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php if ($icir->poi_verify_dis_permit == '1') { echo 'checked'; } ?>> Discharge Permit (DP)</li>
        <li><input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php if ($icir->poi_verify_pmpin_app == '1') { echo 'checked'; } ?>> PMPIN Application</li>
        <li><input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php if ($icir->poi_verify_waste_id_reg == '1') { echo 'checked'; } ?>> Hazardous Waste ID Registration</li>
        <li><input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php if ($icir->poi_verify_waste_transport_reg == '1') { echo 'checked'; } ?>> Hazardous Waste Transporter Registration</li>
        <li><input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php if ($icir->poi_verify_waste_tsd_reg == '1') { echo 'checked'; } ?>> Hazardous Waste TSD Registration</li>
        <li>
          <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php if ($icir->poi_verify_others == '1') { echo 'checked'; } ?>> Others:
          <span style="border-bottom: 1px solid black; padding-left: 20px; padding-right: 20px;"><?php echo $icir->poi_verify_others_name; ?></span>
        </li>
      </ul>

      <input type="checkbox" class="align-bottom" <?php if ($icir->poi_determine_comp_stat == '1') { echo 'checked'; } ?>>
      <label>Determine compliance status with ECC conditions, compliance with comitments made during Technical Conference, permit conditions, and other requirements.</label>
      <br>
      <input type="checkbox" class="align-bottom" <?php if ($icir->poi_investigate_comm_comp == '1') { echo 'checked'; } ?>>
      <label>Investigate community complaints.</label>
      <br>
      <input type="checkbox" class="align-bottom" <?php if ($icir->poi_status_vol_commt == '1') { echo 'checked'; } ?>>
      <label>Check status of commitment(s)</label>

      <ul style="list-style-type: none;">
        <!-- <li><input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php if ($icir->poi_status_vol_commt == '1') { echo 'checked'; } ?>> Industrial Ecowatch</li>
        <li><input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php if ($icir->poi_status_pepp == '1') { echo 'checked'; } ?>> Philippine Environmental Partnership Program (PEPP)</li> -->
        <li><input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php if ($icir->poi_status_pab == '1') { echo 'checked'; } ?>> Pollution Adjudication Board (PAB)</li>
        <li>
          <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php if ($icir->poi_status_others == '1') { echo 'checked'; } ?>> Others:
          <span style="border-bottom: 1px solid black; padding-left: 20px; padding-right: 20px;"><?php echo $icir->poi_status_others_name; ?></span>
        </li>
      </ul>

      <input type="checkbox" class="align-bottom" <?php if ($icir->poi_others == '1') { echo 'checked'; } ?>>
      <label>Others: <span style="border-bottom: 1px solid black; padding-left: 70px; padding-right: 70px;"><?php echo $icir->poi_others_name; ?></span></label>
    </div>
<br>
<br>
<br>
<br>
    <div class="main-margin main-margin-top text-bold">3. COMPLIANCE STATUS</div>

    <div class="main-margin main-margin-top text-bold">3.1 DENR Permits/Licenses/Clearances</div>

    <table>
      <tr class="row text-center">
        <td class="col-2 text-bold">Environmental Law</td>
        <td colspan="2" class="text-bold">Permits</td>
        <td class="col-2 text-bold">Date of Issue</td>
        <td class="col-2 text-bold">Expiry Date</td>
      </tr>

      <tr>
        <?php
          $permit_name = '';
          $date_issue = '';
          $expiry_date = '';

          foreach ($permits as $row) {
            if ($row->permit_id == '1') {
              $permit_name = $row->permit_name;

              if ($row->date_issue != '0000-00-00') {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              else {
                $date_issue = 'None';
              }

              if ($row->expiry_date != '0000-00-00') {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }

              else {
                $expiry_date = 'None';
              }
            }
          }
        ?>

        <td class="col-2 border-bottom-zero text-center" style="border-top: none; border-bottom: none;">PD 1586</td>
        <td class="col-2">ECC 1</td>
        <td class="col-4 text-center"><?php echo $permit_name; ?></td>
        <td class="col-2 text-center"><?php echo $date_issue; ?></td>
        <td class="col-2 text-center"><?php echo $expiry_date; ?></td>
      </tr>

      <tr>
        <td class="col-2 border-y-zero" style="border-top: none; border-bottom: none;"></td>
        <td class="col-2">ECC 2</td>
        <td class="col-4 text-center"></td>
        <td class="col-2 text-center">-</td>
        <td class="col-2 text-center">-</td>
      </tr>

      <tr>
        <td class="col-2 border-y-zero" style="border-top: none; border-bottom: none;"></td>
        <td class="col-2">ECC 3</td>
        <td class="col-4 text-center"></td>
        <td class="col-2 text-center">-</td>
        <td class="col-2 text-center">-</td>
      </tr>

      <tr>
        <?php
          $permit_name = '';
          $date_issue = '';
          $expiry_date = '';

          foreach ($permits as $row) {
            if ($row->permit_id == '4') {
              $permit_name = $row->permit_name;

              if ($row->date_issue != '0000-00-00') {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              else {
                $date_issue = '-';
              }

              if ($row->expiry_date != '0000-00-00') {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }

              else {
                $expiry_date = '-';
              }
            }
          }
        ?>

        <td class="col-2 border-bottom-zero text-center" style="border-bottom: none;">RA 6969</td>
        <td class="col-2">DENR Registry ID</td>
        <td class="col-4 text-center"><?php echo $permit_name; ?></td>
        <td class="col-2 text-center"><?php echo $date_issue; ?></td>
        <td class="col-2 text-center"><?php echo $expiry_date; ?></td>
      </tr>

      <tr>
        <?php
          $permit_name = '';
          $date_issue = '';
          $expiry_date = '';

          foreach ($permits as $row) {
            if ($row->permit_id == '7') {
              $permit_name = $row->permit_name;

              if ($row->date_issue != '0000-00-00') {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              else {
                $date_issue = '-';
              }

              if ($row->expiry_date != '0000-00-00') {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }

              else {
                $expiry_date = '-';
              }
            }
          }
        ?>

        <td class="col-2 border-y-zero" style="border-top: none; border-bottom: none;"></td>
        <td class="col-2">PCL Compliance Certificate</td>
        <td class="col-4 text-center"><?php echo $permit_name; ?></td>
        <td class="col-2 text-center"><?php echo $date_issue; ?></td>
        <td class="col-2 text-center"><?php echo $expiry_date; ?></td>
      </tr>

      <tr>
        <?php
          $permit_name = '';
          $date_issue = '';
          $expiry_date = '';

          foreach ($permits as $row) {
            if ($row->permit_id == '6') {
              $permit_name = $row->permit_name;

              if ($row->date_issue != '0000-00-00') {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              else {
                $date_issue = '-';
              }

              if ($row->expiry_date != '0000-00-00') {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }

              else {
                $expiry_date = '-';
              }
            }
          }
        ?>

        <td class="col-2 border-y-zero" style="border-top: none; border-bottom: none;"></td>
        <td class="col-2">CCO Registry</td>
        <td class="col-4 text-center"><?php echo $permit_name; ?></td>
        <td class="col-2 text-center"><?php echo $date_issue; ?></td>
        <td class="col-2 text-center"><?php echo $expiry_date; ?></td>
      </tr>

      <tr>
        <?php
          $permit_name = '';
          $date_issue = '';
          $expiry_date = '';

          foreach ($permits as $row) {
            if ($row->permit_id == '9') {
              $permit_name = $row->permit_name;

              if ($row->date_issue != '0000-00-00') {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              else {
                $date_issue = '-';
              }

              if ($row->expiry_date != '0000-00-00') {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }

              else {
                $expiry_date = '-';
              }
            }
          }
        ?>

        <td class="col-2 border-y-zero" style="border-top: none; border-bottom: none;"></td>
        <td class="col-2">Permit to Transport</td>
        <td class="col-4 text-center"><?php echo $permit_name; ?></td>
        <td class="col-2 text-center"><?php echo $date_issue; ?></td>
        <td class="col-2 text-center"><?php echo $expiry_date; ?></td>
      </tr>

      <tr>
        <?php
          $permit_name = '';
          $date_issue = '';
          $expiry_date = '';

          foreach ($permits as $row) {
            if ($row->permit_id == '11') {
              $permit_name = $row->permit_name;

              if ($row->date_issue != '0000-00-00') {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              else {
                $date_issue = '-';
              }

              if ($row->expiry_date != '0000-00-00') {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }

              else {
                $expiry_date = '-';
              }
            }
          }
        ?>

        <td class="col-2 text-center">RA 8749</td>
        <td class="col-2">PO No.</td>
        <td class="col-4 text-center"><?php echo $permit_name; ?></td>
        <td class="col-2 text-center"><?php echo $date_issue; ?></td>
        <td class="col-2 text-center"><?php echo $expiry_date; ?></td>
      </tr>

      <tr>
        <?php
          $permit_name = '';
          $date_issue = '';
          $expiry_date = '';

          foreach ($permits as $row) {
            if ($row->permit_id == '13') {
              $permit_name = $row->permit_name;

              if ($row->date_issue != '0000-00-00') {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              else {
                $date_issue = '-';
              }

              if ($row->expiry_date != '0000-00-00') {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }

              else {
                $expiry_date = '-';
              }
            }
          }
        ?>

        <td class="col-2 text-center">RA 9003</td>
        <td class="col-2">ECC for Sanitary Landfill</td>
        <td class="col-4 text-center"><?php echo $permit_name; ?></td>
        <td class="col-2 text-center"><?php echo $date_issue; ?></td>
        <td class="col-2 text-center"><?php echo $expiry_date; ?></td>
      </tr>

      <tr>
        <?php
          $permit_name = '';
          $date_issue = '';
          $expiry_date = '';

          foreach ($permits as $row) {
            if ($row->permit_id == '12') {
              $permit_name = $row->permit_name;

              if ($row->date_issue != '0000-00-00') {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              else {
                $date_issue = '-';
              }

              if ($row->expiry_date != '0000-00-00') {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }

              else {
                $expiry_date = '-';
              }
            }
          }
        ?>

        <td class="col-2 text-center">RA 9275</td>
        <td class="col-2">Discharge Permit No.</td>
        <td class="col-4 text-center"><?php echo $permit_name; ?></td>
        <td class="col-2 text-center"><?php echo $date_issue; ?></td>
        <td class="col-2 text-center"><?php echo $expiry_date; ?></td>
      </tr>
    </table>

    <div class="main-margin main-margin-top text-bold">3.2 Summary of Compliance</div>

    <?php
      $compliance_array = json_decode($summary_compliance->table_content, true);
      $hwg_registration = json_decode($summary_compliance->ra6969_amount, true);
      // print_r($hwg_registration['list'][0]['amount']);

      // for ($x = 0; $x < sizeof($hwg_registration['list']); $x++){
      //   echo $hwg_registration['list'][0]['amount'];
      // }
    ?>

    <table class="main-margin-top">
      <tr class="row text-bold text-center">
        <td rowspan="2" class="col-3">Applicable Laws and Citations</td>
        <td rowspan="2" class="col-4">Compliance Requirements</td>
        <td colspan="3" class="col-1">Compliant</td>
        <td rowspan="2" class="col-4">Remarks</td>
      </tr>

      <tr class="row text-center">
        <td class="col-point-2 text-bold">Y</td>
        <td class="col-point-2 text-bold">N</td>
        <td class="col-point-2 text-bold">N/A</td>
      </tr>

      <?php if ($compliance_array[0]['condition_id'] != '' || $compliance_array[0]['requirements_name'] != '') { ?>
        <tr class="text-bold">
          <td colspan="6">PD-1586: Environmental Compliance Certificate (ECC) Conditionalities</td>
        </tr>

        <?php for ($x = 0; $x <= 5; $x++) { ?>
          <?php if ($compliance_array[$x]['condition_id'] != '' || $compliance_array[$x]['requirements_name'] != '') { ?>
            <tr class="row">
              <td class="col-3">Condition No. <?php echo $compliance_array[$x]['condition_id']; ?></td>
              <td class="col-4"><?php echo $compliance_array[$x]['requirements_name']; ?></td>
              <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[$x]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
              <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[$x]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
              <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[$x]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
              <td class="col-4"><?php echo $compliance_array[$x]['remarks']; ?></td>
            </tr>
          <?php } ?>
        <?php } ?>
      <?php } ?>

      <tr class="text-bold">
        <td colspan="6">RA-6969: Toxic Substances and Hazardous and Nuclear Waste Control Act</td>
      </tr>


      <tr class="row">
        <td class="col-3" style="border-bottom: none;">Priority Chemical List</td>
        <td class="col-4">Valid PCL Compliance Certificate</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[6]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[6]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[6]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[6]['remarks']; ?></td>
      </tr>


      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">Annual Reporting</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[7]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[7]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[7]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[7]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-bottom: none;">Chemical Control Order</td>
        <td class="col-4">Biennial Report for those chemicals that are for issuance of CCO</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[8]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[8]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[8]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[8]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">CCO Registration</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[9]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[9]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[9]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[9]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-bottom: none;">Importation</td>
        <td class="col-4">Valid Small Quantity Importation Clearance</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[10]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[10]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[10]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[10]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">Valid Importation Clearance</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[11]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[11]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[11]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[11]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">Bill of Landing</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[12]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[12]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[12]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[12]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-bottom: none;">Hazardous Waste Generator</td>
        <td class="col-4">Registration as Hazardous Waste Generator</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[13]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[13]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[13]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if (
                  $summary_compliance->ra6969_registration != '' ||
                  $summary_compliance->ra6969_registration != null
                ) { ?>
            <?php if ($compliance_array[13]['remarks'] != '') { 
              echo $compliance_array[13]['remarks'] . '<br>'; 
              echo '<span class="text-bold">'.$summary_compliance->ra6969_registration.'</span><br><br>';
              } ?>

          <?php } else { ?>
            <?php if ($compliance_array[13]['remarks'] != '') { echo $compliance_array[13]['remarks'] . '<br>'; } ?>
          <?php } ?>


          <?php
            if ($hwg_registration['list'] != '') {
              // for ($x = 0; $x < sizeof($hwg_registration['list']); $x++){
              //   echo $hwg_registration['list'][$x]['type']. " | ".$hwg_registration['list'][$x]['amount']. " | ".$hwg_registration['list'][$x]['unit'];
              // }
              foreach ($hwg_registration['list'] as $items){
                echo $items['type']. " | ".$items['amount']. " | ".$items['unit']."<br>";
              }
            }

            else {
              echo "&nbsp;&nbsp;&nbsp;&nbsp;";
            }
          ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">With temporary Hazwaste storage facility</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[14]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[14]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[14]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[14]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-bottom: none;">Hazardous Waste Storage and Labeling</td>
        <td class="col-4">Hazardous waste properly labelled</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[15]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[15]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[15]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[15]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">Valid Permit to Transport</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[16]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[16]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[16]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if ($summary_compliance->ra6969_permittransport_refno != '') { ?>
            <?php if ($compliance_array[16]['remarks'] != '') { echo $compliance_array[16]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Reference Number: </span><br>
            <?php echo $summary_compliance->ra6969_permittransport_refno; ?>

          <?php } else { ?>
            <?php if ($compliance_array[16]['remarks'] != '') { echo $compliance_array[16]['remarks'] . '<br>'; } ?>
            <span class="text-bold">Reference Number: </span><br>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">Valid Registration of Transporters and Treaters</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[17]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[17]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[17]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if (
                  $summary_compliance->ra6969_registrationtransport_name != '' ||
                  $summary_compliance->ra6969_registrationtransport_refno != '' ||
                  $summary_compliance->ra6969_registrationtreaters_name != '' ||
                  $summary_compliance->ra6969_registrationtreaters_refno != ''
                ) { ?>
            <?php if ($compliance_array[17]['remarks'] != '') { echo $compliance_array[17]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Name of Transportation: </span><br>
            <?php echo $summary_compliance->ra6969_registrationtransport_name; ?><br>
            <span class="text-bold">Registration Number: </span><br>
            <?php echo $summary_compliance->ra6969_registrationtransport_refno; ?><br><br>
            <span class="text-bold">Name of Treater: </span><br>
            <?php echo $summary_compliance->ra6969_registrationtreaters_name; ?><br>
            <span class="text-bold">Registration Number: </span><br>
            <?php echo $summary_compliance->ra6969_registrationtreaters_refno; ?><br>

          <?php } else { ?>
            <?php if ($compliance_array[17]['remarks'] != '') { echo $compliance_array[17]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Name of Transportation: </span><br>
            <span>&nbsp;</span><br><br>
            <span class="text-bold">Registration Number: </span><br>
            <span>&nbsp;</span><br><br>
            <span class="text-bold">Name of Treater: </span><br>
            <span>&nbsp;</span><br>
            <span class="text-bold">Registration Number: </span><br>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>

      <!-- <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">Valid Registration of Treaters</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[17]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[17]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[17]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if ($summary_compliance->ra6969_registrationtreaters_name != '') { ?>
            <?php echo $compliance_array[17]['remarks']; ?>

          <?php } else { ?>
            <?php echo $compliance_array[17]['remarks']; ?><br>
          <?php } ?>

          <span class="text-bold">Name of Treaters: </span><br>
          <?php echo $summary_compliance->ra6969_registrationtreaters_name; ?><br>
          <span class="text-bold">Registration Number: </span><br>
          <?php echo $summary_compliance->ra6969_registrationtreaters_refno; ?><br>
        </td>
      </tr> -->

      <tr class="row">
        <td class="col-3" style="border-bottom: none;">Waste Transporter; Waste Transport Record; Waste Treatment and Disposal Premises</td>
        <td class="col-4">Compliance with Manifest System (Waste Transport Record)</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[18]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[18]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[18]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if ($summary_compliance->ra6969_manifestsystem_refno != '') { ?>
            <?php if ($compliance_array[18]['remarks'] != '') { echo $compliance_array[18]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Reference Number: </span><br>
            <?php echo $summary_compliance->ra6969_manifestsystem_refno; ?>

          <?php } else { ?>
            <?php if ($compliance_array[18]['remarks'] != '') { echo $compliance_array[18]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Reference Number: </span><br>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">Valid/completed Certificate of Treatment(COT)</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[19]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[19]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[19]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if ($summary_compliance->ra6969_certtreament_refno != '') { ?>
            <?php if ($compliance_array[19]['remarks'] != '') { echo $compliance_array[19]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Reference Number: </span><br>
            <?php echo $summary_compliance->ra6969_certtreament_refno; ?>

          <?php } else { ?>
            <?php if ($compliance_array[19]['remarks'] != '') { echo $compliance_array[19]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Reference Number: </span><br>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>
    </table>

    <table class="main-margin-top">
      <tr class="row text-bold text-center">
        <td rowspan="2" class="col-3">Applicable Laws and Citations</td>
        <td rowspan="2" class="col-4">Compliance Requirements</td>
        <td colspan="3" class="col-1">Compliant</td>
        <td rowspan="2" class="col-4">Remarks</td>
      </tr>

      <tr class="row text-center">
        <td class="col-point-2 text-bold">Y</td>
        <td class="col-point-2 text-bold">N</td>
        <td class="col-point-2 text-bold">N/A</td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">RA 8749: Philippine Clean Air Act</td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-bottom: none;">Permit to Operate (Air)</td>
        <td class="col-4">With valid POA</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[20]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[20]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[20]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[20]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">All emission sources is covered by a valid POA</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[21]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[21]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[21]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[21]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">POA is displayed in a conspicuous place near the installation</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[22]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[22]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[22]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[22]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">All Permit Conditions are complied with</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[23]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[23]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[23]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[23]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">Wind direction device installed (if applcable)</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[24]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[24]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[24]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[24]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">Plant operational problems lasting for more than 1 hour should be reported to EMB w/in 24 hrs.</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[25]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[25]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[25]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[25]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">CCTV installed (for large sources only)</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[26]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[26]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[26]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[26]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">CEMS/PEMS installed (for petroleum refineries, power/cement plants or sources emitting 750Tons/yr)</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[27]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[27]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[27]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[27]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">Yearly RATA/ Quarterly CGA conducted (for sources w/CEMS)</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[28]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[28]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[28]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if ($summary_compliance->ra8749_cga_conducted != '') { ?>
            <?php if ($compliance_array[28]['remarks'] != '') { echo $compliance_array[28]['remarks'] . '<br>'; } ?>
            <?php $get_array =  $summary_compliance->ra8749_cga_conducted; ?>
              <?php $str_arr = explode (",", $get_array); ?>
              <?php foreach($str_arr as $key => $value) {
                      if($key == "0" and $value != ""){
              echo "<strong>RATA: </strong>".date('F j, Y', strtotime($value))."<br>";
                      }
                      if($key == "1" and $value != ""){
              echo "<strong>COMS Audit: </strong>".date('F j, Y', strtotime($value))."<br>";
                      }
                      if($key == "2" and $value != ""){
              echo "<strong>CGA last Conducted: </strong>".date('F j, Y', strtotime($value))."<br>";
                      }
              } ?>

          <?php } else { ?>
            <?php if ($compliance_array[28]['remarks'] != '') { echo $compliance_array[28]['remarks'] . '<br>'; } ?>

            <span class="text-bold">CGA: </span><br>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3">Emission Testing (if applicable)</td>
        <td class="col-4">Compliance w/ emission standards?</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[29]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[29]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[29]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[29]['remarks']; ?></td>
      </tr>


      <tr class="row">
        <td class="col-3">Ambient Testing (if applicable)</td>
        <td class="col-4">Compliance w/ ambient air quality standards?</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[30]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[30]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[30]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[30]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">RA 9275: Philippine Clean Water Act</td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-bottom: none;">Discharge Permit (DP)</td>
        <td class="col-4">With valid Discharge Permit</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[31]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[31]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[31]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if ($compliance_array[31]['compliant'] == 1) { ?>
            <?php if ($compliance_array[31]['remarks'] != '') { echo $compliance_array[31]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Point of Discharge: </span><br>
            <?php echo $summary_compliance->ra9275_dischargepermit_point; ?><br>
            <span class="text-bold">Volume of Discharge: </span><br>
            <?php echo $summary_compliance->ra9275_dischargepermit_volume; ?><br>
            <span class="text-bold">BOD Loading: </span><br>
            <?php echo $summary_compliance->ra9275_dischargepermit_loading; ?><br>

          <?php } if ($compliance_array[31]['compliant'] == 2) { ?>
            <?php if ($compliance_array[31]['remarks'] != '') { echo $compliance_array[31]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Comment: </span><br>
            <?php $get_array =  $summary_compliance->ra9275_nodischargepermit; ?>
            <?php $str_arr = explode (",", $get_array); ?>
            <?php foreach($str_arr as $key => $value) {
                    if($key == "0" and $value == "1"){
                      echo "&#x2022; With Water Pollution Source Control Facility BUT no valid Discharge Permit.";
                      echo "<br>";
                    }
                    if($key == "1" and $value == "1"){
                      echo "&#x2022; With Water Pollution Source Control Facility and EXPIRED Discharge Permit.";
                      echo "<br>";
                    }
                    if($key == "2" and $value == "1"){
                      echo "&#x2022; Without Water Pollution Source Control Facility AND no valid Discharge Permit.";
                      echo "<br>";
                    }
                    if($key == "3" and $value == "1"){
                      echo "&#x2022; Without Water Pollution Source Control Facility and EXPIRED Discharge Permit.";
                      echo "<br>";
                    }
            } ?>
          <?php } if ($compliance_array[31]['compliant'] == 0) {
            if ($compliance_array[31]['remarks'] != '') { echo $compliance_array[31]['remarks'] . '<br>'; }

          }
          ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">Volume of Discharge consistent with DP issued?</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[32]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[32]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[32]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[32]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">All permit conditions are complied with?</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[33]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[33]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[33]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[33]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">With working flow metering device (if applicable)</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[34]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[34]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[34]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[34]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">Certificate of septage siphoning hauled by accredited service provider.</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[35]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[35]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[35]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if (
                  $summary_compliance->ra9275_septage_provider != '' ||
                  $summary_compliance->ra9275_septage_order != '' ||
                  !empty($summary_compliance->ra9275_septage_date) ||
                  $summary_compliance->ra9275_septage_volume != ''
                ) { ?>
            <?php if ($compliance_array[35]['remarks'] != '') { echo $compliance_array[35]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Service Provider: </span><br>
            <?php echo $summary_compliance->ra9275_septage_provider; ?><br>
            <span class="text-bold">Job Order: </span><br>
            <?php echo $summary_compliance->ra9275_septage_order; ?><br>
            <span class="text-bold">Date: </span><br>
            <?php
              if ($summary_compliance->ra9275_septage_date != '') {
                echo date('F j, Y', strtotime($summary_compliance->ra9275_septage_date)); }
            ?><br>
            <span class="text-bold">Volume: </span><br>
            <?php echo $summary_compliance->ra9275_septage_volume; ?><br>

          <?php } else { ?>
            <?php if ($compliance_array[35]['remarks'] != '') { echo $compliance_array[35]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Service Provider: </span><br>
            <span>&nbsp;</span><br>
            <span class="text-bold">Job Order: </span><br>
            <span>&nbsp;</span><br>
            <span class="text-bold">Date: </span><br>
            <span>&nbsp;</span><br>
            <span class="text-bold">Volume: </span><br>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">Water Supply</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[36]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[36]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[36]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if (
                  $summary_compliance->ra9275_watersupply_provided != '' ||
                  $summary_compliance->ra9275_watersupply_consumption != ''
                ) { ?>
            <?php if ($compliance_array[36]['remarks'] != '') { echo $compliance_array[36]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Name of WD: </span><br>
            <?php echo $summary_compliance->ra9275_watersupply_provided; ?><br>
            <span class="text-bold">Water consumption per month: </span><br>
            <?php echo $summary_compliance->ra9275_watersupply_consumption; ?><br>

          <?php } else { ?>
            <?php if ($compliance_array[36]['remarks'] != '') { echo $compliance_array[36]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Name of WD: </span><br>
            <span>&nbsp;</span><br>
            <span class="text-bold">Water consumption per month: </span><br>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3">Effluent Test Results (if applicable)</td>
        <td class="col-4">In compliance with effluent standards</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[37]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[37]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[37]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[37]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3">Ambient water quality monitoring (if applicable)</td>
        <td class="col-4">With ambient water quality monitoring results</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[38]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[38]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[38]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[38]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3">Wastewater Charge System (if applicable)</td>
        <td class="col-4">Valid Registration of Transporters and Treaters</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[39]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[39]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[39]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[39]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">RA 9003: Ecological Solid Waste Management Act</td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-bottom: none;">Waste Segragation</td>
        <td class="col-4">With MRF on site</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[40]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[40]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[40]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if ($summary_compliance->ra9003_segregation_amount != '') { ?>
            <?php if ($compliance_array[40]['remarks'] != '') { echo $compliance_array[40]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Total amount of solidwaste generated per quarter: </span><br>
            <?php echo $summary_compliance->ra9003_segregation_amount; ?><br>

          <?php } else { ?>
            <?php if ($compliance_array[40]['remarks'] != '') { echo $compliance_array[40]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Total amount of solidwaste generated per quarter: </span><br>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none; border-bottom: none;"></td>
        <td class="col-4">
          Segragated solidwaste collected by LGU or Private Contractor
        </td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[41]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[41]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[41]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if ($summary_compliance->ra9003_segregation_collected_contractor != '') { ?>
            <?php if ($compliance_array[41]['remarks'] != '') { echo $compliance_array[41]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Amount of recyclables per quarter: </span><br>
            <?php echo $summary_compliance->ra9003_segregation_collected_contractor; ?><br>

          <?php } else { ?>
            <?php if ($compliance_array[41]['remarks'] != '') { echo $compliance_array[41]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Amount of recyclables per quarter: </span><br>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">With composting facility (if applicable)</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[42]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[42]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[42]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if ($summary_compliance->ra9003_segregation_facility_amount != '') { ?>
            <?php if ($compliance_array[42]['remarks'] != '') { echo $compliance_array[42]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Amount of compostable per quarter: </span><br>
            <?php echo $summary_compliance->ra9003_segregation_facility_amount; ?><br>

          <?php } else { ?>
            <?php if ($compliance_array[42]['remarks'] != '') { echo $compliance_array[42]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Amount of compostable per quarter: </span><br>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-bottom: none;">Solid Waste Disposal</td>
        <td class="col-4">Residuals are disposed to a SLF</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[43]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[43]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[43]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if ($summary_compliance->ra9003_segregation_collected != '') { ?>
            <?php if ($compliance_array[43]['remarks'] != '') { echo $compliance_array[43]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Amount of residuals generated per quarter: </span><br>
            <?php echo $summary_compliance->ra9003_segregation_collected; ?><br>

          <?php } else { ?>
            <?php if ($compliance_array[43]['remarks'] != '') { echo $compliance_array[43]['remarks'] . '<br>'; } ?>

            <span class="text-bold">Amount of residuals generated per quarter: </span><br>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">With MOA/Agreement w/ LGU</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[44]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[44]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[44]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[44]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">Pollution Control Officer Accreditation</td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-bottom: none;">DAO 1992-26 or Revised Guidelines on PCO Accreditation</td>
        <td class="col-4">With valid PCO accreditation certificate</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[45]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[45]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[45]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[45]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">Managing head w/ 8 hrs training certification</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[46]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[46]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[46]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[46]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">Self Monitoring Report</td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-bottom: none;">DAO 2003-27</td>
        <td class="col-4">Complete and timely submission of SMRs (quarterly</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[47]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[47]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[47]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4">
          <?php if ($compliance_array[47]['compliant'] == 1) { ?>
            <?php if ($compliance_array[47]['remarks'] != '') { echo $compliance_array[47]['remarks'] . '<br>'; } ?>
            <span class="text-bold">Last Submission: </span><br>
            <?php echo $summary_compliance->smreport_quarter_lastsubmit; ?><br>

          <?php } else if ($compliance_array[47]['compliant'] == 2) { ?>
            <?php if ($compliance_array[47]['remarks'] != '') { echo $compliance_array[47]['remarks'] . '<br>'; } ?>
            <span class="text-bold">Failed Submission: </span><br>
            <?php $get_array =  $summary_compliance->smreport_quarter_failedsubmit; ?>
            <?php $str_arr = explode (",", $get_array); ?>
            <?php foreach($str_arr as $key => $value) {
                    if($key == "0" and $value == "1"){
                      echo "1st Quarter";
                      echo "<br>";
                    }
                    if($key == "1" and $value == "1"){
                      echo "2nd Quarter";
                      echo "<br>";
                    }
                    if($key == "2" and $value == "1"){
                      echo "3rd Quarter";
                      echo "<br>";
                    }
                    if($key == "3" and $value == "1"){
                      echo "4th Quarter";
                      echo "<br>";
                    }
            } ?>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-3" style="border-top: none;"></td>
        <td class="col-4">Complete and timely submission of CMRs/CMVRs (semi-annually)</td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[48]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[48]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-2 align-middle text-center"><?php if ($compliance_array[48]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[48]['remarks']; ?></td>
      </tr>
    </table>

    <div class="main-margin main-margin-top text-bold">3.3 Summary of Findings and Observations</div>

    <div class="main-margin main-margin-top text-bold">3.3.1 Environmental Impact Statement System</div>

    <table>
      <tr class="row">
        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_impact == '1') { echo 'checked'; } ?>>
              <span>Compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_impact == '2') { echo 'checked'; } ?>>
            <span>Not-compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_impact == '3') { echo 'checked'; } ?>>
            <span>Not applicable</span>
          </label>
        </td>

        <td class="col-3" style="border: none;"></td>
      </tr>
    </table>

    <table>
      <?php if ($icir->fo_impact_details !="") { ?>
        <tr>
          <td class="no-border blank-space"><?php echo $icir->fo_impact_details; ?></td>
        </tr>

      <?php } else {?>
        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>
      <?php } ?>
    </table>

    <div class="main-margin main-margin-top text-bold">3.3.2 Chemicals Management</div>

    <table>
      <tr class="row">
        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_chemicals == '1') { echo 'checked'; } ?>>
              <span>Compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_chemicals == '2') { echo 'checked'; } ?>>
            <span>Not-compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_chemicals == '3') { echo 'checked'; } ?>>
            <span>Not applicable</span>
          </label>
        </td>

        <td class="col-3" style="border: none;"></td>
      </tr>
    </table>

    <table>
      <?php if ($icir->fo_chemicals_details !="") { ?>
        <tr>
          <td class="no-border blank-space"><?php echo $icir->fo_chemicals_details; ?></td>
        </tr>

      <?php } else {?>
        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>
      <?php } ?>
    </table>

    <div class="main-margin main-margin-top text-bold">3.3.3 Hazardous Waste Management</div>

    <table>
      <tr class="row">
        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_hazardous_waste == '1') { echo 'checked'; } ?>>
              <span>Compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_hazardous_waste == '2') { echo 'checked'; } ?>>
            <span>Not-compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_hazardous_waste == '3') { echo 'checked'; } ?>>
            <span>Not applicable</span>
          </label>
        </td>

        <td class="col-3" style="border: none;"></td>
      </tr>
    </table>

    <table>
      <?php if ($icir->fo_hazardous_waste_details !="") { ?>
        <tr>
          <td class="no-border blank-space"><?php echo $icir->fo_hazardous_waste_details; ?></td>
        </tr>

      <?php } else {?>
        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>
      <?php } ?>
    </table>

    <div class="main-margin main-margin-top text-bold">3.3.4 Air Quality Management</div>

    <table>
      <tr class="row">
        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_air_quality == '1') { echo 'checked'; } ?>>
              <span>Compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_air_quality == '2') { echo 'checked'; } ?>>
            <span>Not-compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_air_quality == '3') { echo 'checked'; } ?>>
            <span>Not applicable</span>
          </label>
        </td>

        <td class="col-3" style="border: none;"></td>
      </tr>
    </table>

    <table>
      <?php if ($icir->fo_air_quality_details !="") { ?>
        <tr>
          <td class="no-border blank-space"><?php echo $icir->fo_air_quality_details; ?></td>
        </tr>

      <?php } else {?>
        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>
      <?php } ?>
    </table>

    <div class="main-margin main-margin-top text-bold">3.3.5 Water Quality Management</div>

    <table>
      <tr class="row">
        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_water_quality == '1') { echo 'checked'; } ?>>
              <span>Compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_water_quality == '2') { echo 'checked'; } ?>>
            <span>Not-compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_water_quality == '3') { echo 'checked'; } ?>>
            <span>Not applicable</span>
          </label>
        </td>

        <td class="col-3" style="border: none;"></td>
      </tr>
    </table>

    <table>
      <?php if ($icir->fo_water_quality_details !="") { ?>
        <tr>
          <td class="no-border blank-space"><?php echo $icir->fo_water_quality_details; ?></td>
        </tr>

      <?php } else {?>
        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>
      <?php } ?>
    </table>

    <div class="main-margin main-margin-top text-bold">3.3.6 Solid Quality Management</div>

    <table>
      <tr class="row">
        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_solid_waste == '1') { echo 'checked'; } ?>>
              <span>Compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_solid_waste == '2') { echo 'checked'; } ?>>
            <span>Not-compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_solid_waste == '3') { echo 'checked'; } ?>>
            <span>Not applicable</span>
          </label>
        </td>

        <td class="col-3" style="border: none;"></td>
      </tr>
    </table>

    <table>
      <?php if ($icir->fo_solid_waste_details !="") { ?>
        <tr>
          <td class="no-border blank-space"><?php echo $icir->fo_solid_waste_details; ?></td>
        </tr>

      <?php } else {?>
        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>
      <?php } ?>
    </table>

    <div class="main-margin main-margin-top text-bold">3.3.7 Commitment/s from previous Technical Conference</div>

    <table>
      <tr class="row">
        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_commitment == '1') { echo 'checked'; } ?>>
              <span>Compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_commitment == '2') { echo 'checked'; } ?>>
            <span>Not-compliant</span>
          </label>
        </td>

        <td class="col-3 text-center" style="border: none;">
          <label class="text-bold">
            <input type="checkbox" class="align-bottom" <?php if ($icir->fo_commitment == '3') { echo 'checked'; } ?>>
            <span>Not applicable</span>
          </label>
        </td>

        <td class="col-3" style="border: none;"></td>
      </tr>
    </table>

    <table>
      <?php if ($icir->fo_commitment_details !="") { ?>
        <tr>
          <td class="no-border blank-space"><?php echo $icir->fo_commitment_details; ?></td>
        </tr>

      <?php } else {?>
        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="no-border blank-space">&nbsp;</td>
        </tr>
      <?php } ?>
    </table>

    <div class="main-margin main-margin-top text-bold"> 4. Remarks:</div>

    <?php
      $remarks_array = json_decode($icir->remarks, true);
      $remarks_array_length = sizeof($remarks_array);
    ?>

    <table>
      <?php if ($icir->remarks !="") { ?>
        <?php for ($x = 0; $x < $remarks_array_length; $x++) {  ?>
          <tr>
            <td class="col-6 no-border blank-space"><?php echo $remarks_array[$x]['remarksInput']; ?></td>
          </tr>
        <?php } ?>

      <?php } else { ?>
        <tr>
          <td class="col-6 no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="col-6 no-border blank-space">&nbsp;</td>
        </tr>
      <?php } ?>
    </table>

    <div class="main-margin main-margin-top text-bold"> 5. RECOMMENDATIONS</div>

    <?php
      $recommendations_trimmed = substr($icir->recommendations, 1, -1);
      $recommendations_array = explode(', ', $recommendations_trimmed);
      $recommendations_array_length = sizeof($recommendations_array);
    ?>

    <ul style="list-style-type: none;">
      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For confirmatory sampling') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For confirmatory sampling
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For further monitoring') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For further monitoring
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For issuance of Temporary Permit to Operate') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For issuance of Temporary Permit to Operate (POA)
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For Renewal of Permit to Operate') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For Renewal of Permit to Operate
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For accreditation of Pollution Control Officer') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For accreditation of Pollution Control Officer (PCO)
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For seminar requirement of Managing Head') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For seminar requirement of Managing Head
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For submission of Self-Monitoring Report (SMR)') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For submission of Self Monitoring Report (SMR)
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For submission of Compliance Monitoring Report(CMR)') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For submission of Compliance Monitoring Report(CMR)
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For issuance of Notice of Meeting(NOM)') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For issuance of Notice of Meeting(NOM)
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For issuance of Notice of Technical Conference(TC)') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For issuance of of Notice of Technical Conference(TC)
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For issuance of Notice of Violation (NOV)') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For issuance of Notice of Violation (NOV)
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For issuance of suspension of ECC') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For issuance of suspension of ECC
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For issuance of 5 day CDO') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For issuance of suspension of 5 day CDO
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if ($recommendations_array[$x] == 'For endorsement to Pollution Adjudication Board (PAB)') {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        For endorsement to Pollution Adjudication Board (PAB)
      </li>

      <li>
        <?php
          $check_status = '';

          for ($x = 0; $x < $recommendations_array_length; $x++) {
            if (
              $recommendations_array[$x] != 'For confirmatory sampling' &&
              $recommendations_array[$x] != 'For further monitoring' &&
              $recommendations_array[$x] != 'For endorsement to Pollution Adjudication Board (PAB)' &&
              $recommendations_array[$x] != 'For issuance of Temporary Permit to Operate' &&
              $recommendations_array[$x] != 'For Renewal of Permit to Operate' &&
              $recommendations_array[$x] != 'For accreditation of Pollution Control Officer' &&
              $recommendations_array[$x] != 'For submission of Self-Monitoring Report (SMR)' &&
              $recommendations_array[$x] != 'For submission of Compliance Monitoring Report(CMR)' &&
              $recommendations_array[$x] != 'For issuance of Notice of Meeting(NOM)' &&
              $recommendations_array[$x] != 'For issuance of Notice of Technical Conference(TC)' &&
              $recommendations_array[$x] != 'For issuance of Notice of Violation (NOV)' &&
              $recommendations_array[$x] != 'For issuance of suspension of ECC' &&
              $recommendations_array[$x] != 'For issuance of 5 day CDO' &&
              $recommendations_array[$x] != ''
            ) {
              $check_status = 'checked';
            }
          }
        ?>

        <input type="checkbox" style="display:inline-block; vertical-align: bottom;" <?php echo $check_status; ?>>
        Other recommendations:
      </li>
    </ul>

    <table class="main-margin">
      <?php
        $check_other_recommendations = '';

        for ($x = 0; $x < $recommendations_array_length; $x++) {
          if (
            $recommendations_array[$x] != 'For confirmatory sampling' &&
            $recommendations_array[$x] != 'For further monitoring' &&
            $recommendations_array[$x] != 'For endorsement to Pollution Adjudication Board (PAB)' &&
            $recommendations_array[$x] != 'For issuance of Temporary Permit to Operate' &&
            $recommendations_array[$x] != 'For Renewal of Permit to Operate' &&
            $recommendations_array[$x] != 'For accreditation of Pollution Control Officer' &&
            $recommendations_array[$x] != 'For submission of Self-Monitoring Report (SMR)' &&
            $recommendations_array[$x] != 'For submission of Compliance Monitoring Report(CMR)' &&
            $recommendations_array[$x] != 'For issuance of Notice of Meeting(NOM)' &&
            $recommendations_array[$x] != 'For issuance of Notice of Technical Conference(TC)' &&
            $recommendations_array[$x] != 'For issuance of Notice of Violation (NOV)' &&
            $recommendations_array[$x] != 'For issuance of suspension of ECC' &&
            $recommendations_array[$x] != 'For issuance of 5 day CDO' &&
            $recommendations_array[$x] != ''
          ) {
            $check_other_recommendations = 'true';
            $other_recommendations_array_element_start = $x;
          }
        }
      ?>

      <?php if ($check_other_recommendations != '') { ?>
        <!-- <?php for ($x = $other_recommendations_array_element_start; $x < $recommendations_array_length; $x++) { ?>
          <tr>
            <td class="col-6 no-border blank-space">
              <?php echo $recommendations_array[$x]; ?>
            </td>
          </tr>
        <?php } ?> -->
        <?php foreach ($recommendations_array as $items) { ?>
          <tr>
            <td class="col-6 no-border blank-space">
              <?php echo $items; ?>
            </td>
          </tr>
        <?php } ?>

      <?php } else { ?>
        <tr>
          <td class="col-6 no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="col-6 no-border blank-space">&nbsp;</td>
        </tr>
      <?php } ?>
    </table>

    <table class="main-margin" style="margin-top: 80px;">
      <tr class="row text-bold">
        <td class="col-6 no-border">Submitted by:</td>
        <td class="col-6 no-border">Reviewed by:</td>
      </tr>

      <tr class="row text-bold text-center">
        <td class="col-6 no-border"><span>&nbsp;</span></td>
        <td class="col-6 no-border"><span>&nbsp;</span></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border text-center">
          <?php if ($icir->inspector_approved == '1') { ?>
            <?php if ($inspector1_details->signature != '') { ?>
              <?php
                $root = base_url();
                $data = file_get_contents($root . 'signatures/' . $inspector1_details->signature);
                $base64 = 'data:image/' . ';base64,' . base64_encode($data);
              ?>

              <img src="<?php echo $base64; ?>" height="20px">
            <?php } ?>
          <?php } ?>
        </td>

        <td class="col-6 no-border text-center">
          <?php if ($icir->awecmes_chief_approved != '') { ?>
            <?php if ($chief1_details->signature != '') { ?>
              <?php
                $root = base_url();
                $data = file_get_contents($root . 'signatures/' . $chief1_details->signature);
                $base64 = 'data:image/' . ';base64,' . base64_encode($data);
              ?>

              <img src="<?php echo $base64; ?>" height="20px">
            <?php } ?>
          <?php } ?>
        </td>
      </tr>

      <tr class="row text-bold text-center">
        <?php if ($icir->inspector_approved != '') { ?>
          <td class="col-6 no-border text-underline">
            <?php echo $inspector1_details->firstname . ' ';  ?>
            <?php if ($inspector1_details->middlename_initial != '') { echo $inspector1_details->middlename_initial . '. '; } ?>
            <?php echo $inspector1_details->lastname . ' ';  ?>
          </td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>

        <?php if ($icir->awecmes_chief_approved != '') { ?>
          <td class="col-6 no-border text-underline" style="text-transform: uppercase;">
            <?php echo $chief1_details->firstname . ' ';  ?>
            <?php if ($chief1_details->middlename_initial != '') { echo $chief1_details->middlename_initial . '. '; } ?>
            <?php echo $chief1_details->lastname . ' ';  ?>
          </td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>
      </tr>

      <tr class="row text-center">
        <?php if ($icir->inspector_approved == '1') { ?>
          <td class="col-6 no-border text-italic">Inspector</td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>

        <?php if ($icir->awecmes_chief_approved != '') { ?>
          <td class="col-6 no-border text-italic">Chief, AWECMES</td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>
      </tr>

      <tr class="row text-bold">
        <td class="col-6 no-border"></td>
        <?php if ($icir->awecmes_chief_emed_approved != '') { ?>
          <td class="col-6 no-border">Noted by:</td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>
      </tr>

      <tr class="row text-bold text-center">
        <td class="col-6 no-border"><span>&nbsp;</span></td>
        <td class="col-6 no-border"></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border text-center">
          <?php if ($icir->inspector_approved == '1') { ?>
            <?php if ($inspector2_details->signature != '') { ?>
              <?php
                $root = base_url();
                $data = file_get_contents($root . 'signatures/' . $inspector2_details->signature);
                $base64 = 'data:image/' . ';base64,' . base64_encode($data);
              ?>

              <img src="<?php echo $base64; ?>" height="20px">
            <?php } ?>
          <?php } ?>
        </td>

        <td class="col-6 no-border text-center">
          <?php if ($icir->awecmes_chief_emed_approved != '') { ?>
            <?php if ($chief2_details->signature != '') { ?>
              <?php
                $root = base_url();
                $data = file_get_contents($root . 'signatures/' . $chief2_details->signature);
                $base64 = 'data:image/' . ';base64,' . base64_encode($data);
              ?>

              <img src="<?php echo $base64; ?>" height="20px">
            <?php } ?>
          <?php } ?>
        </td>
      </tr>

      <tr class="row text-bold text-center">
        <?php if ($icir->inspector2_id != '') { ?>
          <td class="col-6 no-border text-underline">
            <?php echo $inspector2_details->firstname . ' ';  ?>
            <?php if ($inspector2_details->middlename_initial != '') { echo $inspector2_details->middlename_initial . '. '; } ?>
            <?php echo $inspector2_details->lastname . ' ';  ?>
          </td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>

        <?php if ($icir->awecmes_chief_emed_approved != '') { ?>
          <td class="col-6 no-border text-underline" style="text-transform: uppercase;">
            <?php echo $chief2_details->firstname . ' ';  ?>
            <?php if ($chief2_details->middlename_initial != '') { echo $chief1_details->middlename_initial . '. '; } ?>
            <?php echo $chief2_details->lastname . ' ';  ?>
          </td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>
      </tr>

      <tr class="row text-center">
        <?php if ($icir->inspector2_id != '') { ?>
          <td class="col-6 no-border text-italic">Inspector</td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>

        <?php if ($icir->awecmes_chief_emed_approved != '') { ?>
          <td class="col-6 no-border text-italic">Chief, EMED</td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>
      </tr>
    </table>

    <?php if ($icir->attachements != '') { ?>
      <div class="main-margin main-margin-top text-bold" style="margin-top: 100px;">PHOTO DOCUMENTATION</div>

      <?php
        $attachments_array = json_decode($icir->attachements, true);
        $attachments_array_length = sizeof($attachments_array);
      ?>

      <?php for ($x = 0; $x < $attachments_array_length; $x++) { ?>
        <div class="main-margin-top text-center">
          <?php if ($attachments_array[$x]['image_path'] != '') { ?>
            <?php
              $converted_url = str_replace(" ", "%20", $attachments_array[$x]['image_path']);
              $data = file_get_contents($converted_url);
              $base64 = 'data:image/' . ';base64,' . base64_encode($data);
            ?>

            <div>
              <img src="<?php echo $base64; ?>" style="height: 400px;">
            </div>
          <?php } ?>

          <div>
            <div class="main-margin-top">Figure <?php echo $x + 1; ?>. <?php echo $attachments_array[$x]['description'] ?></div>
            <div class="main-margin-top"><strong>Latitude:</strong> <?php echo $attachments_array[$x]['latitude'] ?>, <strong>Longitude:</strong> <?php echo $attachments_array[0]['longitude'] ?></div>
          </div>
        </div>
      <?php } ?>
    <?php } ?>
  </body>
</html>
