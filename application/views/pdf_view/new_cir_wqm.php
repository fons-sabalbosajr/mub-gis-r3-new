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

      .text-nine {
        font-size: 9px;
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
      FM-EMED-EME-004 Rev.00
    </div>

    <div class="footer text-twelve text-right">
      Page <span class="pagenum text-bold"></span> | <span class="text-bold">Compliance Status Inspection Report for Water Quality Management</span>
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

    <div class="main-margin-top text-bold text-center">COMPLIANCE STATUS INSPECTION REPORT FOR WATER QUALITY MANAGEMENT</div>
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

      <tr>
        <td>-</td>
        <td>-</td>
        <td>-</td>
      </tr>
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
        <input type="checkbox" style="vertical-align: bottom" <?php if ($purpose->poi_verify_accuracy == '1') echo 'checked'; ?>>
        <label>Verify accuracy of information submitted by the establishment pertaining to new permit applications, renewals, or modification</label>
      </div>

      <div>
        <label style="display:inline-block; width: 400px;"></label>
        <label style="display:inline-block; width: 80px; text-align: center;">New</label>
        <label style="display:inline-block; width: 80px; text-align: center;">Renewal</label>
      </div>

      <div>
        <?php if ($purpose->poi_verify_pmpin_app == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; X &nbsp;</u> PMPIN Application</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> PMPIN Application</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_waste_id_reg == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; X &nbsp;</u> Hazardous Waste ID Registration</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Hazardous Waste ID Registration</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_waste_transport_reg == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; X &nbsp;</u> Hazardous Waste Transporter Registration</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Hazardous Waste Transporter Registration</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_waste_tsd_reg == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; X &nbsp;</u> Hazardous waste TSD Registration</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Hazardous waste TSD Registration</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_operate == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; X &nbsp;</u> Permit to Operate Air Pollution Control Installation</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Permit to Operate Air Pollution Control Installation</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_dis_permit == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; X &nbsp;</u> Discharge Permit</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Discharge Permit</label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <?php if ($purpose->poi_verify_others == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; X &nbsp;</u> Others <u><?php echo $purpose->poi_verify_others_name; ?></u></label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Others <u>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</u></label>
        <?php } ?>

        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
        <input type="checkbox" style="display:inline-block; width: 80px; vertical-align: bottom; text-align: center;">
      </div>

      <div>
        <input type="checkbox" style="vertical-align: bottom" <?php if ($purpose->poi_determine_comp_stat == '1') echo 'checked'; ?>>
        <label>Determine compliance status with environmental regulations, permit conditions, and other requirements</label>
      </div>

      <div>
        <input type="checkbox" style="vertical-align: bottom" <?php if ($purpose->poi_investigate_comm_comp == '1') echo 'checked'; ?>>
        <label>Investigate community complaints</label>
      </div>

      <div>
        <input type="checkbox" style="vertical-align: bottom" <?php if ($purpose->poi_status_vol_commt == '1') echo 'checked'; ?>>
        <label>Check status of voluntary commitment</label>
      </div>

      <div>
        <?php if ($purpose->poi_status_industrial_ecowatch == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; X &nbsp;</u> Industrial EcoWatch</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Industrial EcoWatch</label>
        <?php } ?>
      </div>

      <div>
        <?php if ($purpose->poi_status_pepp == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; X &nbsp;</u> Philippine Environmental Partnership Program (PEPP)</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Philippine Environmental Partnership Program (PEPP)</label>
        <?php } ?>
      </div>

      <div>
        <?php if ($purpose->poi_status_pab == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; X &nbsp;</u> Pollution Adjudication Board (PAB)</label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Pollution Adjudication Board (PAB)</label>
        <?php } ?>
      </div>

      <div>
        <?php if ($purpose->poi_status_others == '1') { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; X &nbsp;</u> Others <u><?php echo $purpose->poi_status_others_name; ?></u></label>

        <?php } else { ?>
          <label style="display:inline-block; width: 400px;"><u>&nbsp; &nbsp; &nbsp; &nbsp;</u> Others <u>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</u></label>
        <?php } ?>
      </div>

      <div>
        <input type="checkbox" style="vertical-align: bottom" <?php if ($purpose->poi_others == '1') echo 'checked'; ?>>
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

    <?php
      $water_sources_array = json_decode($purpose->water_sources, true);
      $water_sources_length = count($water_sources_array);

      $wastewater_sources_array = json_decode($purpose->wastewater_sources, true);
      $wastewater_sources_length = count($wastewater_sources_array);

      $quality_abstracted_array = json_decode($purpose->quality_abstracted, true);
      $quality_abstracted_length = count($quality_abstracted_array);
    ?>

    <table class="main-margin-top">
      <tr>
        <td class="col-12 text-bold">4. Water Supply And Wastewater Generation</td>
      </tr>
    </table>

    <table>
      <tr class="text-bold">
        <td colspan="4" class="col-12">A. Water Sources</td>
      </tr>

      <tr class="text-bold text-center">
        <td class="col-4">Sources of Water Supply</td>
        <td class="col-2">Daily <br> (m<sup>3</sup>/day)</td>
        <td class="col-2">Annual <br> (m<sup>3</sup>/year)</td>
        <td class="col-4">Specify if Others</td>
      </tr>

      <?php for ($x = 0; $x < $water_sources_length; $x++) { ?>
        <tr class="text-center">
          <td class="col-4"><?php echo $water_sources_array[$x]['sources']; ?></td>
          <td class="col-2"><?php echo $water_sources_array[$x]['daily']; ?></td>
          <td class="col-2"><?php echo $water_sources_array[$x]['annual']; ?></td>
          <td class="col-4"><?php echo $water_sources_array[$x]['others']; ?></td>
        </tr>
      <?php } ?>

      <tr class="text-bold">
        <td colspan="4" class="col-12">B. Wastewater Sources</td>
      </tr>

      <tr class="text-bold text-center">
        <td class="col-4">Water Use / Sources of Wastewater</td>
        <td class="col-2">Daily <br> (m<sup>3</sup>/day)</td>
        <td class="col-2">Annual <br> (m<sup>3</sup>/year)</td>
        <td class="col-4">Specify if Others</td>
      </tr>

      <?php for ($x = 0; $x < $wastewater_sources_length; $x++) { ?>
        <tr class="text-center">
          <td class="col-4"><?php echo $wastewater_sources_array[$x]['sources']; ?></td>
          <td class="col-2"><?php echo $wastewater_sources_array[$x]['consumed']; ?></td>
          <td class="col-2"><?php echo $wastewater_sources_array[$x]['generated']; ?></td>
          <td class="col-4"><?php echo $wastewater_sources_array[$x]['others']; ?></td>
        </tr>
      <?php } ?>
    </table>

    <table>
      <tr class="text-bold">
        <td colspan="8" class="col-12">C. Quality of Abstracted Water</td>
      </tr>

      <tr class="text-bold text-center">
        <td class="col-2">Sources of Water Supply</td>
        <td class="col-1">BOD / COD</td>
        <td class="col-1">TSS</td>
        <td class="col-1">AVFP</td>
        <td colspan="3" class="col-4">Heavy Metals</td>
        <td class="col-3">Specify if Others</td>
      </tr>

      <?php for ($x = 0; $x < $quality_abstracted_length; $x++) { ?>
        <tr class="text-center">
          <td class="col-2"><?php echo $quality_abstracted_array[$x]['sources']; ?></td>
          <td class="col-1"><?php echo $quality_abstracted_array[$x]['bod_cod']; ?></td>
          <td class="col-1"><?php echo $quality_abstracted_array[$x]['tss']; ?></td>
          <td class="col-1"><?php echo $quality_abstracted_array[$x]['avfp']; ?></td>
          <td class="col-point-3"><?php echo $quality_abstracted_array[$x]['heavy_metals1']; ?></td>
          <td class="col-point-3"><?php echo $quality_abstracted_array[$x]['heavy_metals2']; ?></td>
          <td class="col-point-3"><?php echo $quality_abstracted_array[$x]['heavy_metals3']; ?></td>
          <td class="col-3"><?php echo $quality_abstracted_array[$x]['others']; ?></td>
      <?php } ?>
    </table>

    <table>
      <tr class="text-bold">
        <td colspan="2" class="col-12">5. Information on Wastewater Pollution</td>
      </tr>

      <tr class="row">
        <td class="col-4 border-bottom-zero text-bold">A. Does the establishment have a Wastewater Treatment Plan (WWTP)?</td>
        <td class="col-8 border-bottom-zero align-middle">
          <input type="checkbox" class="align-middle" <?php if ($purpose->have_wwtp == '2') { echo 'checked'; }?>>
          <label class="align-middle">Yes</label>

          <input type="checkbox" class="align-middle" <?php if ($purpose->have_wwtp == '1') { echo 'checked'; }?>>
          <label class="align-middle">No</label>
        </td>
      </tr>

      <?php
        $wwtp_type = $purpose->wwtp_type;
        $wwtp_type_array = explode(',', $wwtp_type);
        $wwtp_type_length = count($wwtp_type_array);

        $text_physical = '';
        $text_biological = '';
        $text_chemical = '';
        $text_others = '';

        foreach ($wwtp_type_array as $row) {
          if ($row == 'Physical') {
            $text_physical = 'Physical';
          }

          if ($row == 'Biological') {
            $text_biological = 'Biological';
          }

          if ($row == 'Chemical') {
            $text_chemical = 'Chemical';
          }

          if ($row == 'Others') {
            $text_others = 'Others';
          }
        }
      ?>

      <tr class="row">
        <td class="col-4 border-bottom-zero text-bold" style="padding: 5px 7px;">B. Type of WWTP</td>
        <td class="col-8 border-bottom-zero align-middle" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_physical != '') { echo "checked"; } ?>>
          <label class="align-middle">Physical</label>
        </td>
      </tr>

      <tr class="row">
        <td class="col-4 border-y-zero"></td>
        <td class="col-8 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_biological != '') { echo "checked"; } ?>>
          <label class="align-middle">Biological</label>
        </td>
      </tr>

      <tr class="row">
        <td class="col-4 border-y-zero"></td>
        <td class="col-8 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_chemical != '') { echo "checked"; } ?>>
          <label class="align-middle">Chemical</label>
        </td>
      </tr>

      <tr class="row">
        <td class="col-4 border-top-zero"></td>
        <td class="col-8 border-top-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_others != '') { echo "checked"; } ?>>
          <label class="align-middle">Others</label>
        </td>
      </tr>
    </table>

    <table>
      <tr class="text-bold">
        <td colspan="2" class="col-12">5. Information on Wastewater Pollution</td>
      </tr>

      <tr class="row">
        <td class="col-4">1. Date Installed</td>
        <td class="col-8"><?php echo $purpose->wwtp_installed_date; ?></td>
      </tr>

      <tr class="row">
        <td class="col-4">2. Design Capacity</td>
        <td class="col-8"><?php echo $purpose->wwtp_capacity; ?></td>
      </tr>

      <tr class="row">
        <td class="col-4">3. Cost of WWTP (Php)</td>
        <td class="col-8"><?php echo $purpose->wwtp_cost; ?></td>
      </tr>

      <tr class="row">
        <td class="col-4">4. Annual Maintenance Cost (Php/year)</td>
        <td class="col-8"><?php echo $purpose->wwtp_annual_cost; ?></td>
      </tr>
    </table>

    <table>
      <tr class="row">
        <td class="col-4">5. Location of Discharge Point(s)</td>
        <td class="col-4">Receiving Water Body</td>
        <td class="col-4">Classification of Water Body</td>
      </tr>

      <?php
        $discharge_content = json_decode($purpose->wwtp_discharge_location, true);
      ?>

      <tr class="row">
        <td class="col-4"><?php echo $discharge_content[0]['discharge_point']; ?></td>
        <td class="col-4"><?php echo $discharge_content[0]['receiving']; ?></td>
        <td class="col-4"><?php echo $discharge_content[0]['classification']; ?></td>
      </tr>
    </table>

    <table>
      <tr class="row">
        <td class="col-4 border-bottom-zero">6. Flow Metering Device Used</td>
        <td class="col-4" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($purpose->wwtp_device_used == 'V-Weir') { echo "checked"; } ?>>
          <label class="align-middle">V-weir</label>
        </td>
        <td class="col-4 border-bottom-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($purpose->wwtp_device_used == 'Others') { echo "checked"; } ?>>
          <label class="align-middle">Others <span><?php echo $purpose->wwtp_device_used_others; ?></span></label>
        </td>
      </tr>

      <tr class="row">
        <td class="col-4 border-top-zero" style="padding: 5px 7px;"></td>
        <td class="col-4" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($purpose->wwtp_device_used == 'Flow Meter') { echo "checked"; } ?>>
          <label class="align-middle">Flow meter</label>
        </td>
        <td class="col-4 border-top-zero"></td>
      </tr>
    </table>

    <table>
      <tr class="row">
        <td class="col-4 border-bottom-zero">7. Flow Rate</td>
        <td class="col-4 text-center">Influent</td>
        <td class="col-4 text-center">Effluent</td>
        <td class="col-4 text-center">Others (specify)</td>
      </tr>

      <tr class="row">
        <td class="col-4 border-y-zero"></td>
        <td class="col-4 text-center"><?php echo $purpose->wwtp_fr_influent; ?></td>
        <td class="col-4 text-center"><?php echo $purpose->wwtp_fr_effluent; ?></td>
        <td class="col-4 text-center"><?php echo $purpose->wwtp_fr_others; ?></td>
      </tr>
    </table>

    <?php
      $primary_array = json_decode($purpose->components_primary, true);
      $biological_array = json_decode($purpose->components_biological, true);
      $chemical_array = json_decode($purpose->components_chemical, true);

      $text_screening = '';
      $text_primary_treatment = '';
      $text_grit_removal = '';
      $text_oil_water_seperator = '';
      $text_equalization_tank = '';
      $text_primary_others = '';
      $text_activated_sludge = '';
      $text_anaerobic_digestion = '';
      $text_tricking_filter = '';
      $text_oxidation_stabilization_batch = '';
      $text_sequencing_batch_reactor = '';
      $text_biological_others = '';
      $text_ph_adjustment = '';
      $text_disfection = '';
      $text_oxidation_reduction = '';
      $text_flocculation_coalulation = '';
      $text_chemical_others = '';

      if ($primary_array[0]['screening'] == 1) {
        $text_screening = '1';
      }

      if ($primary_array[0]['primary_treatment'] == 1) {
        $text_primary_treatment = '1';
      }

      if ($primary_array[0]['grit_removal'] == 1) {
        $text_grit_removal = '1';
      }

      if ($primary_array[0]['oilWater_separator'] == 1) {
        $text_oil_water_seperator = '1';
      }

      if ($primary_array[0]['equalization_tank'] == 1) {
        $text_equalization_tank = '1';
      }

      if ($primary_array[0]['others'] != '') {
        $text_primary_others = '1';
      }

      if ($biological_array[0]['activated_sludge'] == 1) {
        $text_activated_sludge = '1';
      }

      if ($biological_array[0]['anaerobic_digestion'] == 1) {
        $text_anaerobic_digestion = '1';
      }

      if ($biological_array[0]['tricking_filter'] == 1) {
        $text_tricking_filter = '1';
      }

      if ($biological_array[0]['os_batch'] == 1) {
        $text_oxidation_stabilization_batch = '1';
      }

      if ($biological_array[0]['sequence_batch'] == 1) {
        $text_sequencing_batch_reactor = '1';
      }

      if ($biological_array[0]['others'] != '') {
        $text_biological_others = '1';
      }

      if ($chemical_array[0]['ph_adjust'] == 1) {
        $text_ph_adjustment = '1';
      }

      if ($chemical_array[0]['disinfection'] == 1) {
        $text_disfection = '1';
      }

      if ($chemical_array[0]['oxi_reduction'] == 1) {
        $text_oxidation_reduction = '1';
      }

      if ($chemical_array[0]['flocc_coag'] == 1) {
        $text_chemical_others = '1';
      }

      if ($chemical_array[0]['others'] != '') {
        $text_chemical_others = '1';
      }
    ?>

    <table>
      <tr class="text-bold">
        <td colspan="4" class="col-12">D. Components of the WWTP</td>
      </tr>

      <tr class="row text-bold text-center">
        <td class="col-4">Primary</td>
        <td class="col-4">Biological</td>
        <td class="col-4">Chemical</td>
        <td class="col-4">Others</td>
      </tr class="row">

      <tr>
        <td class="col-4 border-bottom-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_screening != '') { echo "checked"; } ?>>
          <label class="align-middle">Screening</label>
        </td>

        <td class="col-4 border-bottom-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_activated_sludge != '') { echo "checked"; } ?>>
          <label class="align-middle">Activated Sludge</label>
        </td>

        <td class="col-4 border-bottom-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_ph_adjustment != '') { echo "checked"; } ?>>
          <label class="align-middle">pH Adjustment</label>
        </td>

        <td class="col-4 border-bottom-zero" style="padding: 5px 7px;"></td>
      </tr>

      <tr>
        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_primary_treatment != '') { echo "checked"; } ?>>
          <label class="align-middle">Primary Treatment</label>
        </td>

        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_anaerobic_digestion != '') { echo "checked"; } ?>>
          <label class="align-middle">Anaerobic Digestion</label>
        </td>

        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_disfection != '') { echo "checked"; } ?>>
          <label class="align-middle">Disinfection</label>
        </td>

        <td class="col-4 border-y-zero" style="padding: 5px 7px;"></td>
      </tr>

      <tr>
        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_grit_removal != '') { echo "checked"; } ?>>
          <label class="align-middle">Grit Removal</label>
        </td>

        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_tricking_filter != '') { echo "checked"; } ?>>
          <label class="align-middle">Tricking Filter</label>
        </td>

        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_oxidation_reduction != '') { echo "checked"; } ?>>
          <label class="align-middle">Oxidation / Reduction</label>
        </td>

        <td class="col-4 border-y-zero" style="padding: 5px 7px;"></td>
      </tr>

      <tr>
        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_oil_water_seperator != '') { echo "checked"; } ?>>
          <label class="align-middle">Oil / Water Separator</label>
        </td>

        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_oxidation_stabilization_batch != '') { echo "checked"; } ?>>
          <label class="align-middle">Oxidation / Stabilization Batch</label>
        </td>

        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_flocculation_coalulation != '') { echo "checked"; } ?>>
          <label class="align-middle">Flocculation / Coagulation</label>
        </td>

        <td class="col-4 border-y-zero" style="padding: 5px 7px;"></td>
      </tr>

      <tr>
        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_equalization_tank != '') { echo "checked"; } ?>>
          <label class="align-middle">Equalization Tank</label>
        </td>

        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_sequencing_batch_reactor != '') { echo "checked"; } ?>>
          <label class="align-middle">Sequencing Batch Reactor</label>
        </td>

        <td class="col-4 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_chemical_others != '') { echo "checked"; } ?>>
          <label class="align-middle">Others (specify) <u><?php echo $chemical_array[0]['others']; ?></u></label>
        </td>

        <td class="col-4 border-y-zero"></td>
      </tr>

      <tr>
        <td class="col-4 border-top-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_primary_others != '') { echo "checked"; } ?>>
          <label class="align-middle">Others (specify) <u><?php echo $primary_array[0]['others']; ?></u></label>
        </td>

        <td class="col-4 border-top-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($text_biological_others != '') { echo "checked"; } ?>>
          <label class="align-middle">Others (specify) <u><?php echo $chemical_array[0]['others']; ?></u></label>
        </td>

        <td class="col-4 border-top-zero" style="padding: 5px 7px;"></td>

        <td class="col-4 border-top-zero" style="padding: 5px 7px;"></td>
      </tr>
    </table>

    <table>
      <tr class="text-bold">
        <td colspan="2" class="col-12">E. Condition of the WWDP</td>
      </tr>

      <tr class="row">
        <td class="col-4 border-bottom-zero">1. What is the general condition of the WWTP during sampling?</td>
        <td class="col-8 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($purpose->wwtp_condition == 'Properly maintained') { echo "checked"; } ?>>
          <label class="align-middle">Properly maintained</label>
        </td>
      </tr>

      <tr class="row">
        <td class="col-4 border-y-zero"></td>
        <td class="col-8 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($purpose->wwtp_condition == 'Inadequately maintained') { echo "checked"; } ?>>
          <label class="align-middle">Inadequately maintained</label>
        </td>
      </tr>

      <tr class="row">
        <td class="col-4 border-y-zero"></td>
        <td class="col-8 border-y-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($purpose->wwtp_condition == 'Poor maintainance') { echo "checked"; } ?>>
          <label class="align-middle">Poor maintenance</label>
        </td>
      </tr>

      <tr class="row">
        <td class="col-4 border-top-zero"></td>
        <td class="col-8 border-top-zero" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($purpose->wwtp_condition == 'Others') { echo "checked"; } ?>>
          <label class="align-middle">Others</label>
        </td>
      </tr>

      <tr class="row">
        <td class="col-4" style="padding: 5px 7px;">2. Is the WWTP under construction or undergoing rehabilitation?</td>
        <td class="col-8 align-middle" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($purpose->wwtp_under_construction == '2') { echo "checked"; } ?>>
          <label class="align-middle">Yes</label>

          <input type="checkbox" class="align-middle" <?php if ($purpose->wwtp_under_construction == '1') { echo "checked"; } ?>>
          <label class="align-middle">No</label>
        </td>
      </tr>

      <tr class="row">
        <td class="col-4" style="padding: 5px 7px;">3. If the answer in No. 2 is Yes, has this been reported to EMB/LLDA?</td>
        <td class="col-8 align-middle" style="padding: 5px 7px;">
          <input type="checkbox" class="align-middle" <?php if ($purpose->condition_reported == '2') { echo "checked"; } ?>>
          <label class="align-middle">Yes</label>

          <input type="checkbox" class="align-middle" <?php if ($purpose->condition_reported == '2') { echo "checked"; } ?>>
          <label class="align-middle">No</label>
        </td>
      </tr>

      <tr class="row">
        <td class="col-4" style="padding: 5px 7px;">4. Which system or units are under construction or being modified?</td>
        <td class="col-8 align-middle" style="padding: 5px 7px;"><?php echo $purpose->system_under_construction; ?></td>
      </tr>

      <tr class="row">
        <td class="col-4" style="padding: 5px 7px;">5. If the answer in No. 2 is Yes, has this been reported to EMB/LLDA?</td>
        <td class="col-8 align-middle" style="padding: 5px 7px;"></td>
      </tr>

      <tr class="row">
        <td class="col-4" style="padding: 5px 7px;">6. If the answer in No. 2 is Yes, has this been reported to EMB/LLDA?</td>
        <td class="col-8 align-middle" style="padding: 5px 7px;"></td>
      </tr>
    </table>

    <table class="main-margin-top">
      <tr class="text-bold">
        <td colspan="7">Water Quality Field Data</td>
      </tr>

      <tr class="text-bold">
        <td colspan="7">Sampling Point No. 1</td>
      </tr>

      <tr>
        <td class="col-3 text-bold">Sampling Station</td>
        <td colspan="2" class="col-3"><?php echo $purpose->no1_sampling_station; ?></td>
        <td class="col-3 text-bold">Sampling Time:</td>
        <td colspan="3" class="col-3"><?php echo $purpose->no1_sampling_time; ?></td>
      </tr>

      <tr>
        <td class="col-3 text-bold">Type of sample</td>
        <td colspan="6" class="col-9"><?php echo $purpose->no1_sample_type; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="7">Results Analysis</td>
      </tr>

      <?php
        $no1_result_array = json_decode($purpose->no1_result_analysis, true);
        $no1_result_array_length = sizeof($no1_result_array);
      ?>

      <tr class="text-center">
        <td class="col-3 border-bottom-zero">Parameter</td>
        <td class="col-1 border-bottom-zero">Value</td>
        <td class="col-1 border-bottom-zero">Unit</td>
        <td class="col-3 border-bottom-zero">DENR Effluent Standards</td>
        <td colspan="2" class="col-2">Compliant?</td>
        <td class="col-2 border-bottom-zero">Remarks</td>
      </tr>

      <tr class="text-center">
        <td class="col-3 border-top-zero"></td>
        <td class="col-1 border-top-zero"></td>
        <td class="col-1 border-top-zero"></td>
        <td class="col-3 border-top-zero"></td>
        <td class="col-point-3">Yes</td>
        <td class="col-point-3">No</td>
        <td class="col-2 border-top-zero"></td>
      </tr>

      <?php if ($purpose->no1_result_analysis != '') { ?>
        <?php for ($x = 0; $x < $no1_result_array_length; $x++) { ?>
          <tr class="text-center">
            <td class="col-3 border-top-zero"><?php echo $no1_result_array[$x]['parameter']; ?></td>
            <td class="col-1 border-top-zero"><?php echo $no1_result_array[$x]['value']; ?></td>
            <td class="col-1 border-top-zero"><?php echo $no1_result_array[$x]['unit']; ?></td>
            <td class="col-3 border-top-zero"><?php echo $no1_result_array[$x]['effluent_standards']; ?></td>
            <td class="col-point-3">
              <?php if ($no1_result_array[$x]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?>
            </td>

            <td class="col-point-3">
              <?php if ($no1_result_array[$x]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?>
            </td>
            <td class="col-2 border-top-zero"><?php echo $no1_result_array[$x]['remarks']; ?></td>
          </tr>
        <?php } ?>

      <?php } else {?>
        <tr class="text-center">
          <td class="col-3 border-top-zero">&nbsp;</td>
          <td class="col-1 border-top-zero">&nbsp;</td>
          <td class="col-1 border-top-zero">&nbsp;</td>
          <td class="col-3 border-top-zero">&nbsp;</td>
          <td class="col-point-3">&nbsp;</td>
          <td class="col-point-3">&nbsp;</td>
          <td class="col-2 border-top-zero">&nbsp;</td>
        </tr>
      <?php } ?>

      <tr>
        <td colspan="7">-</td>
      </tr>

      <tr class="text-bold">
        <td colspan="7">Sampling Point No. 2</td>
      </tr>

      <tr>
        <td class="col-3 text-bold">Sampling Station</td>
        <td colspan="2" class="col-3"><?php echo $purpose->no2_sampling_station; ?></td>
        <td class="col-3 text-bold">Sampling Time:</td>
        <td colspan="3" class="col-3"><?php echo $purpose->no2_sampling_time; ?></td>
      </tr>

      <tr>
        <td class="col-3 text-bold">Type of sample</td>
        <td colspan="6" class="col-9"><?php echo $purpose->no2_sample_type; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="7">Results Analysis</td>
      </tr>

      <?php
        $no2_result_array = json_decode($purpose->no2_result_analysis, true);
        $no2_result_array_length = sizeof($no2_result_array);
      ?>

      <tr class="text-center">
        <td class="col-3 border-bottom-zero">Parameter</td>
        <td class="col-1 border-bottom-zero">Value</td>
        <td class="col-1 border-bottom-zero">Unit</td>
        <td class="col-3 border-bottom-zero">DENR Effluent Standards</td>
        <td colspan="2" class="col-2">Compliant?</td>
        <td class="col-2 border-bottom-zero">Remarks</td>
      </tr>

      <tr class="text-center">
        <td class="col-3 border-top-zero"></td>
        <td class="col-1 border-top-zero"></td>
        <td class="col-1 border-top-zero"></td>
        <td class="col-3 border-top-zero"></td>
        <td class="col-point-3">Yes</td>
        <td class="col-point-3">No</td>
        <td class="col-2 border-top-zero"></td>
      </tr>

      <?php if ($purpose->no2_result_analysis != '') { ?>
        <?php for ($x = 0; $x < $no2_result_array_length; $x++) { ?>
          <tr class="text-center">
            <td class="col-3 border-top-zero"><?php echo $no2_result_array[$x]['parameter']; ?></td>
            <td class="col-1 border-top-zero"><?php echo $no2_result_array[$x]['value']; ?></td>
            <td class="col-1 border-top-zero"><?php echo $no2_result_array[$x]['unit']; ?></td>
            <td class="col-3 border-top-zero"><?php echo $no2_result_array[$x]['effluent_standards']; ?></td>
            <td class="col-point-3">
              <?php if ($no2_result_array[$x]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?>
            </td>

            <td class="col-point-3">
              <?php if ($no2_result_array[$x]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?>
            </td>
            <td class="col-2 border-top-zero"><?php echo $no2_result_array[$x]['remarks']; ?></td>
          </tr>
        <?php } ?>

      <?php } else {?>
        <tr class="text-center">
          <td class="col-3 border-top-zero">&nbsp;</td>
          <td class="col-1 border-top-zero">&nbsp;</td>
          <td class="col-1 border-top-zero">&nbsp;</td>
          <td class="col-3 border-top-zero">&nbsp;</td>
          <td class="col-point-3">&nbsp;</td>
          <td class="col-point-3">&nbsp;</td>
          <td class="col-2 border-top-zero">&nbsp;</td>
        </tr>
      <?php } ?>
    </table>

    <div class=" main-margin main-margin-top">Information Summary of the previous or recent inspection/sampling:</div>

    <table>
      <tr>
        <td colspan="7"><span>Date of Sampling:</span> <?php echo $purpose->info_date_sampling; ?></td>
      </tr>

      <tr>
        <td class="col-3 text-bold">Sampling Station</td>
        <td colspan="2" class="col-3"><?php echo $purpose->info_sampling_station; ?></td>
        <td class="col-3 text-bold">Sampling Time:</td>
        <td colspan="3" class="col-3"><?php echo $purpose->info_sampling_time; ?></td>
      </tr>

      <tr>
        <td class="col-3 text-bold">Type of sample</td>
        <td colspan="6" class="col-9"><?php echo $purpose->info_sample_type; ?></td>
      </tr>

      <tr class="text-bold">
        <td colspan="7">Results Analysis</td>
      </tr>

      <?php
        $info_result_array = json_decode($purpose->info_result_analysis, true);
        $info_result_array_length = sizeof($info_result_array);
      ?>

      <tr class="text-center">
        <td class="col-3 border-bottom-zero">Parameter</td>
        <td class="col-1 border-bottom-zero">Value</td>
        <td class="col-1 border-bottom-zero">Unit</td>
        <td class="col-3 border-bottom-zero">DENR Effluent Standards</td>
        <td colspan="2" class="col-2">Compliant?</td>
        <td class="col-2 border-bottom-zero">Remarks</td>
      </tr>

      <tr class="text-center">
        <td class="col-3 border-top-zero"></td>
        <td class="col-1 border-top-zero"></td>
        <td class="col-1 border-top-zero"></td>
        <td class="col-3 border-top-zero"></td>
        <td class="col-point-3">Yes</td>
        <td class="col-point-3">No</td>
        <td class="col-2 border-top-zero"></td>
      </tr>

      <?php if ($purpose->info_result_analysis != '') { ?>
        <?php for ($x = 0; $x < $info_result_array_length; $x++) { ?>
          <tr class="text-center">
            <td class="col-3 border-top-zero"><?php echo $info_result_array[$x]['parameter']; ?></td>
            <td class="col-1 border-top-zero"><?php echo $info_result_array[$x]['value']; ?></td>
            <td class="col-1 border-top-zero"><?php echo $info_result_array[$x]['unit']; ?></td>
            <td class="col-3 border-top-zero"><?php echo $info_result_array[$x]['effluent_standards']; ?></td>
            <td class="col-point-3">
              <?php if ($info_result_array[$x]['compliant'] == 1) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?>
            </td>

            <td class="col-point-3">
              <?php if ($info_result_array[$x]['compliant'] == 0) echo '<span style="font-family: DejaVu Sans;">&#x2713;</span>'; ?>
            </td>
            <td class="col-2 border-top-zero"><?php echo $info_result_array[$x]['remarks']; ?></td>
          </tr>
        <?php } ?>

      <?php } else {?>
        <tr class="text-center">
          <td class="col-3 border-top-zero">&nbsp;</td>
          <td class="col-1 border-top-zero">&nbsp;</td>
          <td class="col-1 border-top-zero">&nbsp;</td>
          <td class="col-3 border-top-zero">&nbsp;</td>
          <td class="col-point-3">&nbsp;</td>
          <td class="col-point-3">&nbsp;</td>
          <td class="col-2 border-top-zero">&nbsp;</td>
        </tr>
      <?php } ?>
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
