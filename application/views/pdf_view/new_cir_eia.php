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
      FM-EMED-EME-003 Rev.00
    </div>

    <div class="footer text-twelve text-right">
      Page <span class="pagenum  text-bold"></span> | <span class="text-bold">Compliance Status Inspection Report for EIA</span>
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

    <div class="main-margin-top text-bold text-center">COMPLIANCE STATUS INSPECTION REPORT FOR EIA</div>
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
        <td class="col-3" style="padding-bottom: 20px;">Name of Managing Head:</td>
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
        <td class="col-3" style="padding-bottom: 20px;">Phone/Fax:</td>
        <td class="col-4 align-middle"><?php echo $establishment->phone_no; ?></td>
        <td class="col-5">Email: <br> <?php echo $establishment->email_address; ?></td>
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

    <div class="main-margin main-margin-top text-bold">MODULE EIA01: COMPLIANCE INSPECTION CHECKLIST</div>

    <?php
      $requirements_array = array();

      foreach ($requirement as $row) {
        array_push($requirements_array, $row);
      }

      $compliance_array = json_decode($compliance[0]->table_content, true);
    ?>

    <table>
      <tr class="row text-bold text-center">
        <td rowspan="2" class="col-3">Legal Reference (Revised DAO 2003-30)</td>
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
        <td class="col-3 border-bottom-zero"><?php echo $requirements_array[0]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[0]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[0]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[0]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[0]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[0]['remarks']; ?></td>
      </tr>

      <tr class="row text-center">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4">Does the CMR include an assessment of the following:</td>
        <td colspan="3" class="col-1"></td>
        <td class="col-4"></td>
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
        <td class="col-4"><?php echo $requirements_array[2]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[2]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[2]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[2]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[2]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[3]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[3]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[3]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[3]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[3]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[4]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[4]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[4]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[4]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[4]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[4]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-bottom-zero"><?php echo $requirements_array[5]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[5]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[5]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[5]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[5]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[5]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[6]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[6]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[6]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[6]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[6]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-bottom-zero"><?php echo $requirements_array[7]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[7]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[7]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[7]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[7]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[7]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[8]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[8]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[8]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[8]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[8]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[9]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[9]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[9]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[9]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[9]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[10]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[10]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[10]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[10]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[10]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[11]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[11]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[11]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[11]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[11]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[12]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[12]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[12]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[12]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[12]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[13]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[13]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[13]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[13]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[13]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[14]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[14]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[14]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[14]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[14]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3 border-y-zero"></td>
        <td class="col-4"><?php echo $requirements_array[15]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[15]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[15]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[15]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[15]['remarks']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-3"><?php echo $requirements_array[16]->section; ?></td>
        <td class="col-4"><?php echo $requirements_array[16]->requirements; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[16]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[16]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($compliance_array[16]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-4"><?php echo $compliance_array[16]['remarks']; ?></td>
      </tr>
    </table>

    <?php $ecc_array = json_decode($ecc[0]->table_content, true); ?>

    <table style="margin-top: 40px">
      <tr>
        <td colspan="7" class="text-bold">Compliance to ECC Conditions and EMP Commitments (Revised DAO 2003-30)</td>
      </tr>

      <tr class="row text-bold text-center">
        <td rowspan="2" class="col-3">ECC/EMP Condition/Requirement</td>
        <td colspan="2" class="col-4">Relevant ECC Condition/s (if any)</td>
        <td colspan="3" class="col-1">Compliant</td>
        <td rowspan="2" class="col-4">Proof of Compliance</td>
      </tr>

      <tr class="row text-bold text-center">
        <td class="col-point-3">No</td>
        <td class="col-4">Description✓</td>
        <td class="col-point-3">Y</td>
        <td class="col-point-3">N</td>
        <td class="col-point-3">N/A</td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 1) </span>
          Project coverage / limits
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[0]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[0]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[0]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[0]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 2) </span>
          Component
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[1]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[1]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[1]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[1]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 3) </span>
          Other sectoral requirements mandated by other agencies to be complied with
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[2]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[2]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[2]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[2]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 4) </span>
          EMP and updates as deemed required
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[3]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[3]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[3]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[3]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 5) </span>
          Conduct of baseline, compliance and impact self-monitoring
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[4]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[4]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[4]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[4]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 6) </span>
          Multi-sectoral Monitoring (as may be required)
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[5]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[5]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[5]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[5]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 7) </span>
          Regular reporting
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[6]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[6]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[6]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[6]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 8) </span>
          Institutional arrangements necessary for implementation of environmental management measures
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[7]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[7]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[7]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[7]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 9) </span>
          Standard DENR requirement on transfer of ownership
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[8]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[8]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[8]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[8]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 10) </span>
          Standard DENR requirement on abandonment
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[9]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[9]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[9]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[9]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 11) </span>
          Impact Mitigation Plan or Construction/Contractor’s Environmental Program
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[10]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[10]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[10]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[10]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 12) </span>
          Social Development Plan (SDP)
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[11]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[11]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[11]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[11]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 13) </span>
          IEC Plan
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[12]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[12]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[12]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[12]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 14) </span>
          Contingency/Emergency Response Plan or equivalent Risk Management Plan
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[13]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[13]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[13]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[13]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 15) </span>
          Abandonment Plan (when applicable)
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[14]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[14]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[14]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[14]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 16) </span>
          Environmental Monitoring Plan (EMoP)
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[15]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[15]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[15]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[15]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 17) </span>
          ECC Conditions
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[16]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[16]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[16]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[16]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 18) </span>
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[17]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[17]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[17]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[17]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 19) </span>
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[18]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[18]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[18]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[18]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 20) </span>
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[19]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[19]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[19]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[19]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 21) </span>
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[20]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[20]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[20]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[20]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 22) </span>
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[21]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[21]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[21]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[21]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 23) </span>
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[22]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[22]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[22]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[22]['proof']; ?></td>
      </tr>

      <tr class="row">
        <td class="col-2">
          <span style="margin-right: 5px;"> 24) </span>
        </td>
        <td class="col-point-3"></td>
        <td class="col-4"></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[23]['compliant'] == 2) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[23]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-point-3 align-middle text-center"><?php if ($ecc_array[23]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?></td>
        <td class="col-2"><?php echo $ecc_array[23]['proof']; ?></td>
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
