<?php ini_set("memory_limit","8192M");?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>COMPLIANCE INSPECTION REPORT FOR EIA</title>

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

      .col-point-3 {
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

      .text-twelve {
        font-size: 12px;
      }

      .text-fourteen {
        font-size: 14px;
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

      .text-bold {
        font-weight: bold;
      }

      .text-italic {
        font-style: italic;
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
        margin-right: 1px;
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
      FM-EMED-EME-002 Rev.00
    </div>

    <div class="footer text-twelve text-right">
      Page <span class="pagenum text-bold"></span> | <span class="text-bold">Compliance Status Inspection Report for Hazardous Waste Generators</span>
      <br>
      <span class="text-bold" style="color: #0279D1"><?php echo $establishment->name; ?></span>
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

    <div class="main-margin-top text-bold text-center">COMPLIANCE STATUS INSPECTION REPORT FOR HAZARDOUS WASTE GENERATORS</div>
    <div class="text-center"><?php echo date("F d, Y", strtotime($purpose->date_inspection)); ?></div>

    <div class="main-margin main-margin-top text-bold">1. GENERAL INFORMATION</div>

    <table>
      <tr class="row">
        <td class="col-3" style="padding-bottom: 20px;">Name of Establishment:</td>
        <td colspan="2" class="align-middle"><?php echo $establishment->name; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3" style="padding-bottom: 20px;">Address:</td>
        <td class="col-6 align-middle"><?php echo $establishment->barangay; ?>, <?php echo $establishment->municipality; ?>, <?php echo $establishment->province; ?></td>
        <td class="col-3" rowspan="2">Geo Coordinates: <br> 14.6488, 121.0509</td>
      </tr>

      <tr class="row">
        <td class="col-3" style="padding-bottom: 20px;">Nature of Business:</td>
        <td class="align-middle"><?php echo $establishment->specific_subtype; ?></td>
      </tr>

      <tr>
        <td class="col-3" style="padding-bottom: 5px;">PSIC Code: <br> <?php echo $establishment->psic_code; ?></td>
        <td class="col-6" style="padding-bottom: 5px;">Product: <br> -</td>
        <td class="col-3" style="padding-bottom: 5px;">Year Established: <br> <?php echo $establishment->year_stablished; ?></td>
      </tr>

      <tr>
        <td class="col-3" style="padding-bottom: 5px;">Operating hours/day: <br> <?php echo $establishment->operating_hours_hour; ?></td>
        <td class="col-6" style="padding-bottom: 5px;">Operating days/week: <br> <?php echo $establishment->operating_days_week; ?></td>
        <td class="col-3" style="padding-bottom: 5px;">Operating days/year: <br> <?php echo $establishment->operating_days_year; ?></td>
      </tr>
    </table>

    <table class="main-margin-top text-center">
      <tr>
        <td class="text-bold">Product Lines</td>
        <td class="text-bold">Production Rate as Declared in the ECC(Unit/day)</td>
        <td class="text-bold">Actual Production Rate 1 (Unit /day)</td>
      </tr>

      <?php foreach ($products as $row) { ?>
        <tr>
          <td><?php echo $row->product_lines; ?></td>
          <td><?php echo $row->production_rate; ?></td>
          <td><?php echo $row->actual_production_rate; ?></td>
        </tr>
      <?php } ?>
    </table>

    <table class="main-margin-top">
      <tr>
        <td class="col-3">Name of Managing Head:</td>
        <td colspan="2 align-middle"><?php echo $establishment->name_managing_head; ?></td>
      </tr>

      <tr>
        <td class="col-3" style="padding-bottom: 20px;">Name of PCO:</td>
        <td colspan="2 align-middle"><?php echo $establishment->name_pco; ?></td>
      </tr>

      <tr>
        <td class="col-3" style="padding-bottom: 5px;">PCO Accreditation No.:</td>
        <td class="col-4 align-middle" style="padding-bottom: 5px;"><?php echo $establishment->pco_accreditation_no; ?></td>
        <td class="col-5" style="padding-bottom: 5px;">Date of Effectivity: <br> <?php echo date("M j, Y", strtotime($establishment->pco_effectivity_date)); ?></td>
      </tr>

      <tr>
        <td class="col-3" style="padding-bottom: 5px;">Phone/Fax:</td>
        <td class="col-4 align-middle" style="padding-bottom: 5px;"><?php echo $establishment->phone_no; ?></td>
        <td class="col-5" style="padding-bottom: 5px;">Email: <br> <?php echo $establishment->email_address; ?></td>
      </tr>
    </table>

    <div class="main-margin main-margin-top text-bold">2. PURPOSE OF INSPECTION</div>

    <div class="sub-main-margin main-margin-top" style="padding: 5px 10px; border: solid #000;">
      <div>
        <input type="checkbox" class="align-middle" <?php if ($purpose->poi_verify_accuracy == '1') echo 'checked'; ?>>
        <label>Verify accuracy of information submitted by the establishment pertaining to new permit applications, renewals, or modification</label>
      </div>

      <div>
        <label style="display:inline-block; width: 400px;"></label>
        <label style="display:inline-block; width: 80px; text-align: center;">New</label>
        <label style="display:inline-block; width: 80px; text-align: center;">Renewal</label>
      </div>

      <div>
        <?php if ($purpose->poi_verify_pmpin_app == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; <span style="font-family: DejaVu Sans;">&#x2713;</span> &nbsp;</u> PMPIN Application</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> PMPIN Application</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_waste_id_reg == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; <span style="font-family: DejaVu Sans;">&#x2713;</span> &nbsp;</u> Hazardous Waste ID Registration</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Hazardous Waste ID Registration</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_waste_transport_reg == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; <span style="font-family: DejaVu Sans;">&#x2713;</span> &nbsp;</u> Hazardous Waste Transporter Registration</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Hazardous Waste Transporter Registration</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_waste_tsd_reg == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; <span style="font-family: DejaVu Sans;">&#x2713;</span> &nbsp;</u> Hazardous waste TSD Registration</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Hazardous waste TSD Registration</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_operate == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; <span style="font-family: DejaVu Sans;">&#x2713;</span> &nbsp;</u> Permit to Operate Air Pollution Control Installation</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Permit to Operate Air Pollution Control Installation</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_dis_permit == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; <span style="font-family: DejaVu Sans;">&#x2713;</span> &nbsp;</u> Discharge Permit</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Discharge Permit</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_others == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; <span style="font-family: DejaVu Sans;">&#x2713;</span> &nbsp;</u> Others <u><?php echo $purpose->poi_verify_others_name; ?></u></label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Others <u>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</u></label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <input type="checkbox" class="align-middle" <?php if ($purpose->poi_determine_comp_stat == '1') echo 'checked'; ?>>
        <label>Determine compliance status with environmental regulations, permit conditions, and other requirements</label>
      </div>

      <div>
        <input type="checkbox" class="align-middle" <?php if ($purpose->poi_investigate_comm_comp == '1') echo 'checked'; ?>>
        <label>Investigate community complaints</label>
      </div>

      <div>
        <input type="checkbox" class="align-middle" <?php if ($purpose->poi_status_vol_commt == '1') echo 'checked'; ?>>
        <label>Check status of voluntary commitment</label>
      </div>

      <div>
        <?php if ($purpose->poi_status_industrial_ecowatch == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; <span style="font-family: DejaVu Sans;">&#x2713;</span> &nbsp;</u> Industrial EcoWatch</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Industrial EcoWatch</label>
        <?php } ?>
      </div>

      <div>
        <?php if ($purpose->poi_status_pepp == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; <span style="font-family: DejaVu Sans;">&#x2713;</span> &nbsp;</u> Philippine Environmental Partnership Program (PEPP)</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Philippine Environmental Partnership Program (PEPP)</label>
        <?php } ?>
      </div>

      <div>
        <?php if ($purpose->poi_status_pab == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; <span style="font-family: DejaVu Sans;">&#x2713;</span> &nbsp;</u> Pollution Adjudication Board (PAB)</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Pollution Adjudication Board (PAB)</label>
        <?php } ?>
      </div>

      <div>
        <?php if ($purpose->poi_status_others == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; <span style="font-family: DejaVu Sans;">&#x2713;</span> &nbsp;</u> Others <u><?php echo $purpose->poi_status_others_name; ?></u></label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Others <u>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</u></label>
        <?php } ?>
      </div>

      <div>
        <input type="checkbox" class="align-middle" <?php if ($purpose->poi_others == '1') echo 'checked'; ?>>
        <label>Others <u><?php echo $purpose->poi_others_name; ?></u></label>
      </div>
    </div>

    <table class="main-margin-top">
      <tr>
        <td class="col-3" style="padding-bottom: 20px;">Name of Contact Person</td>
        <td class="align-middle">-</td>
      </tr>

      <tr>
        <td class="col-3" style="padding-bottom: 20px;">Position / Designation</td>
        <td class="align-middle">-</td>
      </tr>
    </table>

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

          foreach ($permit as $row) {
            if ($row->permit_id == '1') {
              $permit_name = $row->permit_name;

              if ($row->date_issue) {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              if ($row->expiry_date) {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }
            }
          }
        ?>

        <td class="col-2 border-bottom-zero text-center">PD 1586</td>
        <td class="col-2">ECC 1</td>
        <td class="col-4 text-center"><?php echo $permit_name; ?></td>
        <td class="col-2 text-center"><?php echo $date_issue; ?></td>
        <td class="col-2 text-center"><?php echo $expiry_date; ?></td>
      </tr>

      <tr>
        <?php
          $permit_name = '';
          $date_issue = '';
          $expiry_date = '';

          foreach ($permit as $row) {
            if ($row->permit_id == '2') {
              $permit_name = $row->permit_name;

              if ($row->date_issue) {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              if ($row->expiry_date) {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }
            }
          }
        ?>

        <td class="col-2 border-y-zero"></td>
        <td class="col-2">ECC 2</td>
        <td class="col-4 text-center"><?php echo $permit_name; ?></td>
        <td class="col-2 text-center"><?php echo $date_issue; ?></td>
        <td class="col-2 text-center"><?php echo $expiry_date; ?></td>
      </tr>

      <tr>
        <?php
          $permit_name = '';
          $date_issue = '';
          $expiry_date = '';

          foreach ($permit as $row) {
            if ($row->permit_id == '3') {
              $permit_name = $row->permit_name;

              if ($row->date_issue) {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              if ($row->expiry_date) {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }
            }
          }
        ?>

        <td class="col-2 border-y-zero"></td>
        <td class="col-2">ECC 3</td>
        <td class="col-4 text-center"><?php echo $permit_name; ?></td>
        <td class="col-2 text-center"><?php echo $date_issue; ?></td>
        <td class="col-2 text-center"><?php echo $expiry_date; ?></td>
      </tr>

      <tr>
        <?php
          $permit_name = '';
          $date_issue = '';
          $expiry_date = '';

          foreach ($permit as $row) {
            if ($row->permit_id == '4') {
              $permit_name = $row->permit_name;

              if ($row->date_issue) {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              if ($row->expiry_date) {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }
            }
          }
        ?>

        <td class="col-2 border-bottom-zero text-center">RA 6969</td>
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

          foreach ($permit as $row) {
            if ($row->permit_id == '7') {
              $permit_name = $row->permit_name;

              if ($row->date_issue) {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              if ($row->expiry_date) {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }
            }
          }
        ?>

        <td class="col-2 border-y-zero"></td>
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

          foreach ($permit as $row) {
            if ($row->permit_id == '6') {
              $permit_name = $row->permit_name;

              if ($row->date_issue) {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              if ($row->expiry_date) {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }
            }
          }
        ?>

        <td class="col-2 border-y-zero"></td>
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

          foreach ($permit as $row) {
            if ($row->permit_id == '9') {
              $permit_name = $row->permit_name;

              if ($row->date_issue) {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              if ($row->expiry_date) {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
              }
            }
          }
        ?>

        <td class="col-2 border-y-zero"></td>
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

          foreach ($permit as $row) {
            if ($row->permit_id == '11') {
              $permit_name = $row->permit_name;

              if ($row->date_issue) {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              if ($row->expiry_date) {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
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

          foreach ($permit as $row) {
            if ($row->permit_id == '13') {
              $permit_name = $row->permit_name;

              if ($row->date_issue) {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              if ($row->expiry_date) {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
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

          foreach ($permit as $row) {
            if ($row->permit_id == '12') {
              $permit_name = $row->permit_name;

              if ($row->date_issue) {
                $date_issue = date("M j, Y", strtotime($row->date_issue));
              }

              if ($row->expiry_date) {
                $expiry_date = date("M j, Y", strtotime($row->expiry_date));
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

    <table class="main-margin-top">
      <tr class="text-bold">
        <td colspan="4">I. GENERAL HAZWASTE GENERATOR INFORMATION*</td>
      </tr>

      <tr class="row">
        <td class="col-3">Hazwaste Generator ID: </td>
        <td class="col-6 align-middle text-center">-</td>
        <td class="col-3">Date of Issue:</td>
        <td class="col-6 align-middle text-center">-</td>
      </tr>

      <tr class="text-center">
        <td colspan="4">Types of Hazardous Waste Generated based on the Generator’s Registration</td>
      </tr>

      <tr class="row text-bold text-center">
        <td class="col-3">Waste Generating Process</td>
        <td class="col-6">Type of Hazardous Waste</td>
        <td class="col-3">Quantity</td>
        <td class="col-6">Unit</td>
      </tr>

      <?php foreach ($type as $row) { ?>
        <tr class="row text-center">
          <td class="col-3"><?php echo $row->waste_generating; ?></td>
          <td class="col-6"><?php echo $row->type_hazwaste; ?></td>
          <td class="col-3"><?php echo $row->quantity; ?></td>
          <td class="col-6"><?php echo $row->unit; ?></td>
        </tr>
      <?php } ?>
    </table>

    <?php
      $requirements_array = array();

      foreach ($requirement as $row) {
        array_push($requirements_array, $row);
      }

      $compliance_array = json_decode($compliance[0]->table_content, true);
    ?>

    <table class="main-margin-top" style="margin-top: 25px;">
      <tr class="row text-bold text-center">
        <td rowspan="2" class="col-3">Legal Reference <br>(DAO 2013-22)</td>
        <td rowspan="2" class="col-4">Compliance Requirements</td>
        <td colspan="3" class="col-1">Compliant</td>
        <td rowspan="2" class="col-4">Remarks</td>
      </tr>

      <tr class="row text-center">
        <td class="col-point-3">Y</td>
        <td class="col-point-3">N</td>
        <td class="col-point-3">N/A</td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"><?php echo $requirements_array[0]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[0]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[0]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[0]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[0]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[0]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[1]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[1]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[1]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[1]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[1]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4">DENR ID No.</td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-4"></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4">Category: </td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-4"></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-bottom-zero"><?php echo $requirements_array[2]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[2]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[2]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[2]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[2]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[2]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4">Name of PCO:</td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-4"></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4">PCO Accreditation No.:</td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-4"></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[3]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[3]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[3]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[3]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[3]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[3]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-bottom-zero"><?php echo $requirements_array[4]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[4]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[4]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[4]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[4]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[4]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[5]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[5]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[5]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[5]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[5]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[3]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[3]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[6]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[6]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[6]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[3]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">III. HAZARDOUS WASTE MANAGEMENT</td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[7]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[7]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[7]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[7]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[7]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[7]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[8]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[8]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[8]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[8]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[8]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[8]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[9]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[9]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[9]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[9]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[9]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[9]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">III – A. Storage Requirements</td>
      </tr>

      <tr class="row">
        <td class="col-3">Chapter 6.1.1 </td>
        <td class="col-4">Are the establishment’s storage facilities:</td>
        <td colspan="3" class="col-3"></td>
        <td class="col-4"></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[10]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[10]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[10]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[10]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[10]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[10]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[11]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[11]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[11]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[11]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[11]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[11]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[12]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[12]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[12]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[12]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[12]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[12]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[13]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[13]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[13]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[13]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[13]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[13]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[14]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[14]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[14]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[14]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[14]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[14]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3">Chapter 6.1.1 (f)</td>
        <td class="col-4">Proper drum handling and storage?</td>
        <td colspan="3" class="col-3"></td>
        <td class="col-4"></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[15]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[15]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[15]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[15]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[15]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[16]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[16]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[16]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[16]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[16]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[17]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[17]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[17]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[17]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[17]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[18]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[18]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[18]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[18]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[18]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[19]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[19]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[19]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[19]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[19]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[20]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[20]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[20]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[20]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[20]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[21]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[21]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[21]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[21]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[21]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[22]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[22]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[22]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[22]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[22]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[22]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[10]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[23]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[23]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[23]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[23]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[23]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">III-B. Packaging Requirements</td>
      </tr>

      <tr class="row">
        <td class="col-3 border-bottom-zero"><?php echo $requirements_array[24]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[24]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[24]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[24]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[24]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[24]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[25]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[25]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[25]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[25]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[25]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[26]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[26]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[26]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[26]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[26]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[27]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[27]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[27]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[27]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[27]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[28]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[28]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[28]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[28]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[28]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[28]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[29]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[29]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[29]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[29]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[29]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[29]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[30]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[30]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[30]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[30]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[30]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[30]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[31]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[31]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[31]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[31]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[31]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[31]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[32]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[32]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[32]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[32]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[32]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[32]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[33]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[33]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[33]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[33]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[33]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[33]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">III-C. Labeling Requirements</td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[34]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[34]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[34]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[34]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[34]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[34]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[35]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[35]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[35]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[35]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[35]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[35]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[36]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[36]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[36]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[36]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[36]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[36]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[37]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[37]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[37]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[37]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[37]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[37]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[38]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[38]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[38]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[38]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[38]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[38]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[39]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[39]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[39]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[39]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[39]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[39]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[40]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[40]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[40]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[40]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[40]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[40]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[41]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[41]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[41]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[41]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[41]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[41]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[42]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[42]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[42]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[42]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[42]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[42]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[43]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[43]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[43]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[43]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[43]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[43]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[44]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[44]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[44]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[44]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[44]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[44]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">III-D. Waste Transport/ Treatment Requirements</td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[45]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[45]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[45]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[45]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[45]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[45]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[46]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[46]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[46]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[46]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[46]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[46]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[47]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[47]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[47]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[47]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[47]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[47]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">IV. EMERGENCY CONTINGENCY REQUIREMENTS</td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[48]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[48]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[48]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[48]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[48]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[48]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3">Chapter 3.7 / Chapter 8</td>
        <td class="col-4">Does the Emergency Contingency Plan include:</td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-4"></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[49]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[49]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[49]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[49]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[49]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[49]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[50]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[50]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[50]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[50]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[50]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[50]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[51]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[51]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[51]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[51]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[51]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[51]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[52]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[52]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[52]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[52]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[52]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[52]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[53]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[53]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[53]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[53]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[53]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[53]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[54]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[54]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[54]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[54]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[54]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[54]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[55]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[55]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[55]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[55]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[55]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[55]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[56]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[56]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[56]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[56]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[56]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[56]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3">Chapter 3.5 (2)</td>
        <td class="col-4">Does the establishment have a Spill Response Plan that includes:</td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-4"></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[57]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[57]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[57]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[57]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[57]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[57]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[58]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[58]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[58]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[58]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[58]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[58]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[59]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[59]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[59]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[59]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[59]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[59]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">V. PERSONNEL TRAINING REQUIREMENTS</td>
      </tr>

      <tr class="row">
        <td class="col-3">Chapter 9 </td>
        <td class="col-4">Does the establishment train staff and personnel on:</td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-point-3 align-middle text-center"></td>
        <td class="col-4"></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[60]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[60]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[60]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[60]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[60]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[60]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[61]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[61]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[61]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[61]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[61]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[61]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[62]->section; ?></td>
        <td class="col-4" style="padding-left: 40px;"><?php echo $requirements_array[62]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[62]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[62]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[62]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[62]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-bottom-zero"><?php echo $requirements_array[63]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[63]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[63]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[63]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[63]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[63]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[64]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[64]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[64]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[64]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[64]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[65]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[65]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[65]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[65]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[65]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[66]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[66]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[66]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[66]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[66]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[67]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[67]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[67]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[67]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[67]['remarks']; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="6">VI. HAZARDOUS WASTE MANIFEST SYSTEM</td>
      </tr>

      <tr class="row">
        <td class="col-3 border-bottom-zero"><?php echo $requirements_array[68]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[68]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[68]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[68]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[68]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[68]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[69]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[69]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[69]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[69]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[69]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[70]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[70]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[70]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[70]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[70]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-top-zero"></td>
        <td class="col-4"><?php echo $requirements_array[71]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[71]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[71]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[71]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[71]['remarks']; ?></td>
      </tr>
    </table>

    <table class="main-margin-top">
      <tr class="text-bold">
        <td colspan="2">Other Observations:</td>
      </tr>

      <tr>
        <td colspan="2">
          <?php if ($purpose->other_observations != '') { ?>
            <div class="main-margin-top"><?php echo $purpose->other_observations; ?></div>
          <?php } ?>

          <?php if ($purpose->other_observations != '') { ?>
            <ul class="main-margin-top">
              <li>The plant is operational during the time of inspection.</li>
              <li>Per complainant, the smoke emitted from the factory is dark and has ashes but this is not observed during inspection. The smoke is clear and the premises have no signs of ash</li>
              <li>Hazardous wastes were improperly managed, stored, and labeled.</li>
              <li>The production workers are observed not wearing the proper PPEs.</li>
              <li>The plant premises are entirely clean but there are parts that needs improvement.</li>
              <li>The Pollution Control Officer has an expired certification (July 19, 2021).</li>
              <li>Permit to Operate has expired validity (June 30, 2019). Per OPMS, Frank & David Food Manufacturing Corp. has no pending renewal application.</li>
            </ul>
          <?php } ?>

          <?php if ($purpose->attachements != '') { ?>
            <div>Pictures taken during inspection</div>
          <?php } ?>

          <?php if ($purpose->attachements != '') { ?>
            <?php $attachments_array = json_decode($purpose->attachements, true); ?>

            <?php foreach ($attachments_array as $row) { ?>
              <div class="text-center" style="margin-top: 20px; margin-bottom: 5px;">
                <?php
                  $root = base_url();
                  $data = file_get_contents($root . 'assets/images/qrcodes/sample.jpg');
                  $base64 = 'data:image/' . ';base64,' . base64_encode($data);
                ?>

                <div>

                </div>

                <div><?php echo $row['latitude']; ?>, <?php echo $row['longitude']; ?></div>
                <div><?php echo $row['description']; ?></div>
              </div>
            <?php } ?>
          <?php } ?>
        </td>
      </tr>

      <?php if ($purpose->remarks != '') { ?>
        <tr class="text-bold">
          <td colspan="2">Remarks and Recommendations:</td>
        </tr>
      <?php } ?>

      <?php if ($purpose->remarks != '') { ?>
        <tr>
          <td colspan="2">
            <p><?php echo $purpose->remarks; ?></p>

            <ul class="main-margin-top">
              <li>To maintain proper housekeeping on all areas of the plant.</li>
              <li>To have proper storage and well-maintained Hazardous Waste storage.</li>
              <li>To put proper labeling on wastes and containers</li>
              <li>To apply renewal for Permit to Operate and Discharge Permit.</li>
              <li>To perform emission testing for the boilers twice a year.</li>
            </ul>

            <p>A Notice of Violation is also recommended for issuance against Frank and David Foos Manufacturing Corp. for violating the following sections under RA 8749:</p>
          </td>
        </tr>
      <?php } ?>

      <?php if ($purpose->documents_reviewed != '') { ?>
        <tr>
          <td class="text-bold" colspan="2">
            <span>List of Documents Reviewed:</span>
          </td>
        </tr>
      <?php } ?>

      <?php if ($purpose->documents_reviewed != '') { ?>
        <tr>
          <td colspan="2">
            <?php echo $purpose->documents_reviewed; ?>
          </td>
        </tr>
      <?php } ?>
    </table>

    <table class="main-margin" style="margin-top: 60px;">
      <tr class="row text-bold">
        <td class="col-6 no-border">Submitted by:</td>
        <td class="col-6 no-border">Reviewed by:</td>
      </tr>

      <tr class="row text-bold text-center">
        <td class="col-6 no-border"><span>&nbsp;</span></td>
        <td class="col-6 no-border"><span>&nbsp;</span></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">
          <?php if ($purpose->inspector_approved != '') { ?>
            <?php
              $root = base_url();
              $data = file_get_contents($root . 'signatures/sample.png');
              $base64 = 'data:image/' . ';base64,' . base64_encode($data);
            ?>

            <img src="<?php echo $base64; ?>" height="20px">
          <?php } ?>
        </td>

        <td class="col-6 no-border">
          <?php if ($purpose->awecmes_chief_approved == '1') { ?>
            <?php
              $root = base_url();
              $data = file_get_contents($root . 'signatures/sample.png');
              $base64 = 'data:image/' . ';base64,' . base64_encode($data);
            ?>
            <img src="<?php echo $base64; ?>" height="20px">

          <?php } else { ?>
            <span>&nbsp;</span>
          <?php } ?>
        </td>
      </tr>

      <tr class="row text-bold">
        <td class="col-6 no-border">
          <?php if ($purpose->inspector_id != '') { ?>
            <?php if ($inspector1_details->name_extension != '') { echo $inspector1_details->name_extension. ' '; } ?>
            <?php echo $inspector1_details->firstname. ' ';  ?>
            <?php if ($inspector1_details->middlename_initial != '') { echo $inspector1_details->middlename_initial. '. '; } ?>
            <?php echo $inspector1_details->lastname. ' ';  ?>
          <?php } ?>
        </td>

        <td class="col-6 no-border">
          <?php if ($purpose->approval_1 != '') { ?>
            <?php if ($chief1_details->name_extension != '') { echo $chief1_details->name_extension . ' '; } ?>
            <?php echo $chief1_details->firstname . ' ';  ?>
            <?php if ($chief1_details->middlename_initial != '') { echo $chief1_details->middlename_initial . '. '; } ?>
            <?php echo $chief1_details->lastname . ' ';  ?>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">
          <?php if ($purpose->inspector_id != '') { ?>
            <?php echo $inspector1_details->position_name; ?>
          <?php } ?>
        </td>

        <td class="col-6 no-border">
          <?php if ($purpose->approval_1 != '') { ?>
            <?php echo $chief1_details->position_name; ?>
          <?php } ?>
        </td>
      </tr>

      <tr class="row text-bold text-center">
        <td class="col-6 no-border"><span>&nbsp;</span></td>
        <td class="col-6 no-border"><span>&nbsp;</span></td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">
          <?php if ($purpose->inspector_approved == '2') { ?>
            <?php
              $root = base_url();
              $data = file_get_contents($root . 'signatures/sample.png');
              $base64 = 'data:image/' . ';base64,' . base64_encode($data);
            ?>

            <img src="<?php echo $base64; ?>" height="20px">
          <?php } ?>
        </td>

        <td class="col-6 no-border"></td>
      </tr>

      <tr class="row text-bold">
        <td class="col-6 no-border">
          <?php if ($purpose->inspector2_id != '') { ?>
            <?php if ($inspector2_details->name_extension != '') { echo $inspector2_details->name_extension. ' '; } ?>
            <?php echo $inspector2_details->firstname. ' ';  ?>
            <?php if ($inspector2_details->middlename_initial != '') { echo $inspector2_details->middlename_initial. '. '; } ?>
            <?php echo $inspector2_details->lastname. ' ';  ?>
          <?php } ?>
        </td>
        <td class="col-6 no-border text-bold">Noted by:</td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border">
          <?php if ($purpose->inspector2_id != '') { ?>
            <?php echo $inspector2_details->position_name; ?>
          <?php } ?>
        </td>

        <td class="col-6 no-border"></td>
      </tr>

      <tr class="row text-bold">
        <td class="col-6 no-border"></td>
        <td class="col-6 no-border"><span><?php if ($purpose->awecmes_chief_emed_approved == '1') { ?>
          <?php
            $root = base_url();
            $data = file_get_contents($root . 'signatures/sample.png');
            $base64 = 'data:image/' . ';base64,' . base64_encode($data);
          ?>
          <img src="<?php echo $base64; ?>" height="20px">

        <?php } else { ?>
          <span>&nbsp;</span>
        <?php } ?></span></td>
      </tr>

      <tr class="row text-bold">
        <td class="col-6 no-border"></td>
        <td class="col-6 no-border">
          <?php if ($purpose->approval_2 != '') { ?>
            <?php if ($chief2_details->name_extension != '') { echo $chief2_details->name_extension. ' '; } ?>
            <?php echo $chief2_details->firstname. ' ';  ?>
            <?php if ($chief2_details->middlename_initial != '') { echo $chief2_details->middlename_initial. '. '; } ?>
            <?php echo $chief2_details->lastname. ' ';  ?>
          <?php } ?>
        </td>
      </tr>

      <tr class="row">
        <td class="col-6 no-border"></td>
        <td class="col-6 no-border">
          <?php if ($purpose->approval_2 != '') { ?>
            <?php echo $chief2_details->position_name; ?>
          <?php } ?>
        </td>
      </tr>
    </table>
  </body>
</html>
