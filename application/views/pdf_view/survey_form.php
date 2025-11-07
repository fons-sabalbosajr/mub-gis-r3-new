<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>COMPLIANCE STATUS INSPECTION REPORT FOR AIR QUALITY MANAGEMENT</title>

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
        width: 20%;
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

    <div class="main-margin main-margin-top text-seventeen text-bold text-center">SURVEY REPORT</div>

    <div class="main-margin text-fifteen">Applicable Environmental Laws:</div>

    <table class="main-margin">
      <tr class="row text-center">
        <td style="border: none;" class="col-point-2">
          <input type="checkbox" class="align-bottom" <?php if ($survey->app_law_PD_1586 == '1') { echo 'checked'; } ?>>
          <label class="text-bold">PD-1586</label>
        </td>

        <td style="border: none;" class="col-point-2">
          <input type="checkbox" class="align-bottom" <?php if ($survey->app_law_RA_6969 == '1') { echo 'checked'; } ?>>
          <label class="text-bold">RA-6969</label>
        </td>

        <td style="border: none;" class="col-point-2">
          <input type="checkbox" class="align-bottom" <?php if ($survey->app_law_RA_8749 == '1') { echo 'checked'; } ?>>
          <label class="text-bold">PD-8749</label>
        </td>

        <td style="border: none;" class="col-point-2">
          <input type="checkbox" class="align-bottom" <?php if ($survey->app_law_RA_9275 == '1') { echo 'checked'; } ?>>
          <label class="text-bold">PD-9275</label>
        </td>

        <td style="border: none;" class="col-point-2">
          <input type="checkbox" class="align-bottom" <?php if ($survey->app_law_RA_9003 == '1') { echo 'checked'; } ?>>
          <label class="text-bold">PD-9003</label>
        </td>
      </tr>
    </table>

    <table class="main-margin-top text-fifteen">
      <tr class="row">
        <td class="col-6 no-border">Name of Firm/Establishment:</td>
        <td class="col-6 no-border blank-space text-center"><?php echo $establishment->name; ?></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">Plant Address/Tel. No.:</td>
        <td class="col-6 no-border blank-space text-center"><?php echo $establishment->barangay; ?>, <?php echo $establishment->municipality; ?>, <?php echo $establishment->province; ?></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">Telephone No.:</td>
        <td class="col-6 no-border blank-space text-center"><?php echo $establishment->phone_no; ?></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">Main Office Address:</td>
        <td class="col-6 no-border blank-space text-center"><?php echo $establishment->barangay; ?>, <?php echo $establishment->municipality; ?>, <?php echo $establishment->province; ?></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">Name(s) & Position of Responsible Person Contacted:</td>
        <td class="col-6 no-border blank-space text-center"><?php echo $establishment->name_contact_person; ?> - <?php echo $establishment->position_contact_person; ?></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">Date & Time of Survey:</td>
        <td class="col-6 no-border blank-space text-center"><?php echo date("F d, Y G:i A", strtotime($survey->datetime_survey)); ?></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">Geographical Coordinates:</td>
        <td class="col-6 no-border"></td>
      </tr>

      <tr class="row text-center">
        <td class="col-6 no-border">
          Longitude:
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;"><?php echo $establishment->longitude; ?></span>
        </td>
        <td class="col-6 no-border">
          Latitude:
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;"><?php echo $establishment->latitude; ?></span>
        </td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">Nature of Business:</td>
        <td class="col-6 no-border blank-space text-center"><?php echo $establishment->specific_subtype; ?></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">Date Established:</td>
        <td class="col-6 no-border blank-space text-center"><?php echo $establishment->year_stablished; ?></td>
      </tr>
    </table>

    <table class="text-fifteen">
      <tr class="row">
        <td class="col-4 no-border">
          Capitalization:
          <span style="border-bottom: 1px solid black; padding-left: 20px; padding-right: 20px;">
            <?php
              if ($survey->capitalization != '') {
                echo $survey->capitalization;
              }

              else {
                echo '&nbsp;';
              }
            ?>
          </span>
        </td>
        <td class="col-4 no-border">
          Authorized:
          <span style="border-bottom: 1px solid black; padding-left: 20px; padding-right: 20px;">
            <?php
              if ($survey->authorized != '') {
                echo $survey->authorized;
              }

              else {
                echo '&nbsp;';
              }
            ?>
          </span>
        </td>
        <td class="col-4 no-border">
          Paid up:
          <span style="border-bottom: 1px solid black; padding-left: 20px; padding-right: 20px;">
            <?php
              if ($survey->paid_up != '') {
                echo $survey->paid_up;
              }

              else {
                echo '&nbsp;';
              }
            ?>
          </span>
        </td>
      </tr>
    </table>

    <table class="text-fifteen">
      <tr class="row">
        <td class="col-4 no-border">Plant Operation::</td>
        <td class="col-8 no-border">
          Average
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">
            <?php
              if ($survey->po_average_hrs_day != '') {
                echo $survey->po_average_hrs_day;
              }

              else {
                echo '&nbsp;';
              }
            ?>
          </span>
          hrs./day
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">
            <?php
              if ($survey->po_average_days_week != '') {
                echo $survey->po_average_days_week;
              }

              else {
                echo '&nbsp;';
              }
            ?>
          </span>
          days/week
        </td>
      </tr>

      <tr class="row">
        <td class="col-4 no-border"></td>
        <td class="col-8 no-border">
          Maximum
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">
            <?php
              if ($survey->po_maximun_hrs_day != '') {
                echo $survey->po_maximun_hrs_day;
              }

              else {
                echo '&nbsp;';
              }
            ?>
          </span>
          hrs./day
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">
            <?php
              if ($survey->po_maximun_hrs_week != '') {
                echo $survey->po_maximun_hrs_week;
              }

              else {
                echo '&nbsp;';
              }
            ?>
          </span>
          days/week
        </td>
      </tr>
    </table>

    <table class="text-fifteen">
      <tr class="row">
        <td class="col-6 no-border">Seasonal Variation:</td>
        <td class="col-6 no-border blank-space text-center"><?php echo $survey->seasonal_variation; ?></td>
      </tr>
    </table>

    <table class="text-fifteen">
      <tr class="row">
        <td class="col-3 no-border">
          Number of Employees:
        </td>
        <td class="col-3 no-border">
          Regular:
          <span style="border-bottom: 1px solid black; padding-left: 10px; padding-right: 10px;">
            <?php
              if ($survey->plant_empolyees_regular != '') {
                echo $survey->plant_empolyees_regular;
              }

              else {
                echo '&nbsp;';
              }
            ?>
          </span>
        </td>
        <td class="col-3 no-border">
          Cont/Casual:
          <span style="border-bottom: 1px solid black; padding-left: 10px; padding-right: 10px;">
            <?php
              if ($survey->plant_empolyees_contcasual != '') {
                echo $survey->plant_empolyees_contcasual;
              }

              else {
                echo '&nbsp;';
              }
            ?>
          </span>
        </td>
        <td class="col-3 no-border">
          Others:
          <span style="border-bottom: 1px solid black; padding-left: 10px; padding-right: 10px;">
            <?php
              if ($survey->plant_empolyees_others != '') {
                echo $survey->plant_empolyees_others;
              }

              else {
                echo '&nbsp;';
              }
            ?>
          </span>
        </td>
      </tr>
    </table>

    <table class="text-fifteen">
      <tr class="row">
        <td class="col-6 no-border">Primary Land Use of Adjacent Areas:</td>
        <td class="col-6 no-border blank-space"></td>
      </tr>
    </table>

    <table class="text-fifteen">
      <tr class="row">
        <td class="col-3 no-border"></td>
        <td class="col-3 no-border">(
          <?php
            if ($survey->primary_lua_areas == 'Agricultural') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Agricultural
        </td>
        <td class="col-3 no-border">(
          <?php
            if ($survey->primary_lua_areas == 'Heavy Industry') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Heavy Industry</td>
        <td class="col-3 no-border">(
          <?php
            if ($survey->primary_lua_areas == 'Residential') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Residential</td>
      </tr>
    </table>

    <table class="text-fifteen">
      <tr class="row">
        <td class="col-3 no-border"></td>
        <td class="col-3 no-border">(
          <?php
            if ($survey->primary_lua_areas == 'Commercial') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Commercial</td>
        <td class="col-3 no-border">(
          <?php
            if ($survey->primary_lua_areas == 'Light Industry') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Light Industry</td>
        <td class="col-3 no-border"></td>
      </tr>
    </table>

    <table class="text-fifteen">
      <tr class="row">
        <td class="col-6 no-border">Source(s) of water supply:</td>
        <td class="col-6 no-border"></td>
      </tr>

      <tr class="row">
        <td class="col-3 no-border">(
          <?php
            if ($survey->source_water_supply == 'Deepwell') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Deepwell
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">&nbsp;</span>
          m<sup>3</sup>/day
        </td>
        <td class="col-3 no-border">(
          <?php
            if ($survey->source_water_supply == 'MWSS') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) MWSS
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">&nbsp;</span>
          m<sup>3</sup>/day
        </td>
      </tr>

      <tr class="row">
        <td class="col-3 no-border">(
          <?php
            if ($survey->source_water_supply == 'Local WD') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Local WD
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">&nbsp;</span>
          m<sup>3</sup>/day
        </td>
        <td class="col-3 no-border">(
          <?php
            if ($survey->source_water_supply == 'Others') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Others (specify)
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">&nbsp;</span>
          m<sup>3</sup>/day
        </td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">Source(s) of wastewater:</td>
        <td class="col-6 no-border"></td>
      </tr>

      <tr class="row">
        <td class="col-3 no-border">(
          <?php
            if ($survey->source_wastewater == 'Domestic') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Domestic
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">&nbsp;</span>
          m<sup>3</sup>/day
        </td>
        <td class="col-3 no-border">(
          <?php
            if ($survey->source_wastewater == 'Process') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Process
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">&nbsp;</span>
          m<sup>3</sup>/day
        </td>
      </tr>

      <tr class="row">
        <td class="col-3 no-border">(
          <?php
            if ($survey->source_wastewater == 'Cooling') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Cooling
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">&nbsp;</span>
          m<sup>3</sup>/day
        </td>
        <td class="col-3 no-border">(
          <?php
            if ($survey->source_wastewater == 'Others') {
              echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>';
            }

            else {
              echo '&nbsp;&nbsp;&nbsp;&nbsp;';
            }
          ?>
          ) Others (specify)
          <span style="border-bottom: 1px solid black; padding-left: 50px; padding-right: 50px;">&nbsp;</span>
          m<sup>3</sup>/day
        </td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">Point(s) of discharge(s):</td>
        <td class="col-6 no-border blank-space text-center"><?php echo $survey->points_discharge; ?></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">Name of receiving body of water (if applicable):</td>
        <td class="col-6 no-border blank-space text-center"><?php echo $survey->name_receiveing_body_water; ?></td>
      </tr>
    </table>

    <div class="main-margin main-margin-top text-fifteen">Production Information Capacity:</div>

    <?php
      $production_info_capacity = '[' . $survey->production_info_capacity . ']';
      $production_info_array = json_decode($production_info_capacity, true);

      //echo $production_info_array[0]['finished_product'][0]['description'];
    ?>

    <table class="text-fifteen main-margin">
      <tr class="row text-center">
        <td class="col-6 text-bold" colspan="2">Raw Material Input</td>
        <td class="col-6 text-bold" colspan="2">Finished Product Input</td>
      </tr>

      <tr class="row text-center">
        <td class="col-3">Quantity (m<sup>3</sup>/day)</td>
        <td class="col-3">Description</td>
        <td class="col-3">Quanlity (m<sup>3</sup>/day)</td>
        <td class="col-3">Description</td>
      </tr>

      <tr class="row text-center">
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][0]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][0]['description']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][0]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][0]['description']; ?></td>
      </tr>

      <tr class="row text-center">
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][1]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][1]['description']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][1]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][1]['description']; ?></td>
      </tr>

      <tr class="row text-center">
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][2]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][2]['description']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][2]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][2]['description']; ?></td>
      </tr>

      <tr class="row text-center">
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][3]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][3]['description']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][3]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][3]['description']; ?></td>
      </tr>

      <tr class="row text-center">
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][4]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][4]['description']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][4]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][4]['description']; ?></td>
      </tr>

      <tr class="row text-center">
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][5]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['raw_material'][5]['description']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][5]['quantity']; ?></td>
        <td class="col-3"><?php echo $production_info_array[0]['finished_product'][5]['description']; ?></td>
      </tr>
    </table>

    <div class="main-margin main-margin-top text-fifteen">Process Flow Sheet and Brief Description of Process:</div>
    <div class="main-margin text-fifteen">A. Process Flow</div>
    <div class="main-margin text-fifteen">Schematic diagram(s) and equipment involved indicating raw material(s) input and finished product(s)</div>

    <?php if ($survey->process_flow != '') { ?>
      <?php
        $process_flow_array = json_decode($survey->process_flow, true);
        $process_flow_array_length = sizeof($process_flow_array);
      ?>
      <?php for ($x = 0; $x < $process_flow_array_length; $x++) { ?>
      <div class="main-margin-top text-center">
        <?php if ($process_flow_array[$x]['image_path'] != '') { ?>
          <?php
            $converted_url = str_replace(" ", "%20", $process_flow_array[$x]['image_path']);
            $data = file_get_contents($converted_url);
            $base64 = 'data:image/' . ';base64,' . base64_encode($data);
          ?>
          <div>
            <img style="margin-top: 15px; margin-left: 30px; height: 400px; width: 500px;" src="<?php echo $base64; ?>">
          </div>
          <?php } ?>
        </tr>
      <?php } ?>
    </div>

    <?php } else { ?>
      <table class="main-margin">
        <tr>
          <td style="height: 100px;"></td>
        </tr>
      </table>
    <?php } ?>

    <div class="main-margin main-margin-top text-fifteen">B. Process Description</div>

    <table class="main-margin main-margin-top">
      <tr>
        <td class="col-6 no-border blank-space"><?php echo $survey->process_description; ?></td>
      </tr>
    </table>

    <div class="main-margin main-margin-top text-fifteen">C. Mass Balance</div>

    <?php if ($survey->mass_balance != '') { ?>
      <?php
        $mass_balance_array = json_decode($survey->mass_balance, true);
        $mass_balance_array_length = sizeof($mass_balance_array);
      ?>
      <?php for ($x = 0; $x < $mass_balance_array_length; $x++) { ?>
      <div class="main-margin-top text-center">
          <?php if ($mass_balance_array[$x]['image_path'] != '') { ?>
          <?php
            $converted_url = str_replace(" ", "%20", $mass_balance_array[$x]['image_path']);
            $data = file_get_contents($converted_url);
            $base64 = 'data:image/' . ';base64,' . base64_encode($data);
          ?>
          <div>
            <img style="margin-top: 15px; margin-left: 30px; height: 400px; width: 500px;" src="<?php echo $base64; ?>">
          </div>
          <?php } ?>
      </div>
      <?php } ?>
    </div>
    <?php } ?>

    <div class="main-margin main-margin-top text-fifteen text-bold">Findings and Observations:</div>

    <?php
      $observations_array = json_decode($survey->findings_observations, true);
      $observations_array_length = sizeof($observations_array);
    ?>

    <table class="main-margin main-margin-top">
      <?php if ($survey->findings_observations != '') { ?>
        <?php for ($x = 0; $x < $observations_array_length; $x++) { ?>
          <tr>
            <td class="col-6 no-border blank-space">
              <?php echo $observations_array[$x]['findingsInput']; ?>
            </td>
          </tr>
        <?php } ?>

      <?php } else {?>
        <tr>
          <td class="col-6 no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="col-6 no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="col-6 no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="col-6 no-border blank-space">&nbsp;</td>
        </tr>
      <?php } ?>
    </table>

    <div class="main-margin main-margin-top text-fifteen text-bold">Remarks and Recommendations:</div>

    <?php
      $recommendations_array = json_decode($survey->remarks_recommendations, true);
      $recommendations_array_length = sizeof($recommendations_array);
    ?>

    <table class="main-margin main-margin-top">
      <?php if ($survey->remarks_recommendations != '') { ?>
        <?php for ($x = 0; $x < $recommendations_array_length; $x++) { ?>
          <tr>
            <td class="col-6 no-border blank-space">
              <?php echo $recommendations_array[$x]['remarksInput']; ?>
            </td>
          </tr>
        <?php } ?>

      <?php } else {?>
        <tr>
          <td class="col-6 no-border blank-space">&nbsp;</td>
        </tr>

        <tr>
          <td class="col-6 no-border blank-space">&nbsp;</td>
        </tr>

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
          <?php if ($survey->inspector_approved == '1') { ?>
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
          <?php if ($survey->awecmes_chief_approved != '') { ?>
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
        <td class="col-6 no-border text-underline">
          <?php echo $inspector1_details->firstname . ' ';  ?>
          <?php if ($inspector1_details->middlename_initial != '') { echo $inspector1_details->middlename_initial . '. '; } ?>
          <?php echo $inspector1_details->lastname . ' ';  ?>
        </td>

        <td class="col-6 no-border text-underline" style="text-transform: uppercase;">
          <?php echo $chief1_details->firstname . ' ';  ?>
          <?php if ($chief1_details->middlename_initial != '') { echo $chief1_details->middlename_initial . '. '; } ?>
          <?php echo $chief1_details->lastname . ' ';  ?>
        </td>
      </tr>

      <tr class="row text-center">
        <td class="col-6 no-border text-italic">Inspector</td>

        <?php if ($survey->awecmes_chief_approved != '') { ?>
          <td class="col-6 no-border text-italic">Chief, AWECMES</td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>
      </tr>

      <tr class="row text-bold">
        <td class="col-6 no-border"></td>

        <?php if ($survey->awecmes_chief_emed_approved != '') { ?>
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
          <?php if ($survey->inspector_approved == '1') { ?>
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
          <?php if ($survey->awecmes_chief_emed_approved != '') { ?>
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
        <?php if ($survey->inspector2_id != '') { ?>
          <td class="col-6 no-border text-underline">
            <?php echo $inspector2_details->firstname . ' ';  ?>
            <?php if ($inspector2_details->middlename_initial != '') { echo $inspector2_details->middlename_initial . '. '; } ?>
            <?php echo $inspector2_details->lastname . ' ';  ?>
          </td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>

        <td class="col-6 no-border text-underline" style="text-transform: uppercase;">
          <?php echo $chief2_details->firstname . ' ';  ?>
          <?php if ($chief2_details->middlename_initial != '') { echo $chief1_details->middlename_initial . '. '; } ?>
          <?php echo $chief2_details->lastname . ' ';  ?>
        </td>
      </tr>

      <tr class="row text-center">
        <?php if ($survey->inspector2_id != '') { ?>
          <td class="col-6 no-border text-italic">Inspector</td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>

        <?php if ($survey->awecmes_chief_emed_approved != '') { ?>
          <td class="col-6 no-border text-italic">Chief, EMED</td>

        <?php } else { ?>
          <td class="col-6 no-border"></td>
        <?php } ?>
      </tr>
    </table>
  </body>
</html>
