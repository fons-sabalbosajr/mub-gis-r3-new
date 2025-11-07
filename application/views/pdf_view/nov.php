<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
		<meta charset="utf-8">
    <title>Notice of Violation Form</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
      body {
        background-color: #FFFFFF;
      }

      .main-margin {
        margin: 0px 50px;
      }

      .main-margin-top {
        margin-top: 25px;
      }

      .margin-top-ten {
        margin-top: 10px;
      }

      .margin-top-twenty {
        margin-top: 20px;
      }

      .margin-top-thirty {
        margin-top: 30px;
      }

      .margin-top-forty {
        margin-top: 40px;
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

      .text-twelve {
        font-size: 12px;
      }

      .text-sixteen {
        font-size: 16px;
      }

      table {
        width: 100%;
        margin: 0px 60px 0px 40px;
        border-collapse: collapse;
      }

      td, th {
        width: 50%;
        border: 1px solid #000000;
        padding: 0px 7px;
        vertical-align: top;
      }

      .no-border {
        border: none;
      }

      label {
        display: inline-block;
        width: 80px;
      }

      input[type=text] {
        width: 180px;
        border: 0;
        outline: 0;
        background: transparent;
        border-bottom: 1px solid black;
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

      .text-bold {
        font-weight: bold;
      }

      .text-underline {
        text-decoration: underline;
      }

      .text-italic {
        font-style: italic;
      }

      .text-capital {
        text-transform: uppercase;
      }

      .logo {
        width: 100%;
      }
    </style>
  </head>

  <body>
    <div>
      <?php
        $root = base_url();
        $data = file_get_contents($root . 'assets/images/nov-logo.jpg');
        $base64 = 'data:image/' . ';base64,' . base64_encode($data);
      ?>

      <!-- Header -->
      <div class="text-sixteen">
        <img class="logo" src="<?php echo $base64; ?>">

        <div class="main-margin margin-top-twenty" style="clear: both;">
            Date: _________________________
            <span class="float-right">Ref No: _________________________</span>
        </div>

        <div class="main-margin main-margin-top text-bold"><?php echo $establishment[0]->name_managing_head; ?></div>
        <div class="main-margin text-capital text-bold"><?php echo $establishment[0]->name; ?></div>
        <div class="main-margin"><?php echo $establishment[0]->barangay; ?>, <?php echo $establishment[0]->municipality; ?>, <?php echo $establishment[0]->province; ?></div>
      </div>

      <!-- Title -->
      <div class="text-center">
        <?php
          $law_shortcut_container = array();
          $law_description_container = array();

          if ($icir->app_law_PD_1586 == 1) {
            array_push($law_shortcut_container, 'PD 1586');
            array_push($law_description_container, '<strong>PD 1586</strong> or the <i>“Environmental Impact Statement (EIS) System Law”</i>');
          }

          if ($icir->app_law_RA_6969 == 1) {
            array_push($law_shortcut_container, 'RA 6969');
            array_push($law_description_container, '<strong>RA 1586</strong> or the <i>“Toxic Substances and Hazardous and Nuclear Wastes Control Act of 1990”</i>');
          }

          if ($icir->app_law_RA_8749 == 1) {
            array_push($law_shortcut_container, 'RA 8749');
            array_push($law_description_container, '<strong>RA 8749</strong> or the <i>“Philippine Clean Air Act of 1999”</i>');
          }

          if ($icir->app_law_RA_9275 == 1) {
            array_push($law_shortcut_container, 'RA 9275');
            array_push($law_description_container, '<strong>RA 9275</strong> or the <i>“Clean Water Act of 2004”</i>');
          }

          if ($icir->app_law_RA_9003 == 1) {
            array_push($law_shortcut_container, 'RA 9003');
            array_push($law_description_container, '<strong>RA 9003</strong> or the <i>“Ecological Solid Waste Management Act of 2000”</i>');
          }

          $law_shortcut_count = count($law_shortcut_container);
          $laws_shortcut = "";

          for ($i = 0; $i < $law_shortcut_count; $i++) {
            if ($i < $law_shortcut_count - 2) {
              $laws_shortcut .= $law_shortcut_container[$i] . ', ';
            }

            else if ($i < $law_shortcut_count - 1) {
              $laws_shortcut .= $law_shortcut_container[$i] . ' and ';
            }

            else {
              $laws_shortcut .= $law_shortcut_container[$i];
            }
          }

          $law_description_count = count($law_description_container);
          $laws_description = "";

          for ($i = 0; $i < $law_description_count; $i++) {
            if ($i < $law_description_count - 2) {
              $laws_description .= $law_description_container[$i] . ', ';
            }

            else if ($i < $law_description_count - 1) {
              $laws_description .= $law_description_container[$i] . ' and ';
            }

            else {
              $laws_description .= $law_description_container[$i];
            }
          }

          $law_count = count($law_shortcut_container);
          $laws = "";

          for ($i = 0; $i < $law_count; $i++) {
            if ($i < $law_count - 1) {
              $laws .= $law_shortcut_container[$i] . '/';
            }

            else {
              $laws .= $law_shortcut_container[$i];
            }
          }
        ?>

        <div class="main-margin main-margin-top">SUBJECT: <span class="text-bold text-underline">NOTICE OF VIOLATION</span></div>
        <div class="main-margin text-bold">(<?php echo $laws_shortcut; ?>)</div>
      </div>

      <!-- Content -->
      <div class="text-sixteen">
        <div class="main-margin main-margin-top">Sir/Madam:</div>

        <div class="main-margin main-margin-top text-justify">
          <span style="margin-left: 50px;">
            NOTICE IS HEREBY SERVED upon you for having violated the provisions of <?php echo $laws_description; ?> and their
            respective Implementing Rules and Regulations based on the Integrated Compliance Inspection Report (ICIR) dated
            <?php echo date("j F Y", strtotime($icir->date_inspection)); ?> relative to the
            operation of your <?php echo strtolower($establishment[0]->specific_subtype); ?> located at above-stated address.
          </span>
        </div>

        <div class="main-margin main-margin-top text-bold text-underline text-center">ACTS AND/OR OMISSIONS CONSTITUTING THE VIOLATION</div>
      </div>

      <?php
        $requirements_array = json_decode($icir_summary_compliance->table_content, true);
      ?>

      <table class="main-margin-top">
        <tr class="text-twelve text-bold ">
          <td class="text-center">FINDINGS</td>
          <td class="text-center">PROVISIONS / CONDITIONS / PROHIBITED ACTS</td>
        </tr>

        <tr class="text-sixteen">
          <td>
            <div class="text-bold">PD 1586</div>
            <div class="main-margin-top">
              The requirements of <?php echo $laws; ?> were not complied with, in that, the “proponent” failed to secure the following:
            </div>

            <ul>
              <?php if ($requirements_array[0]['compliant'] == 1) { ?>
                <li>secure Permit to Operate Air Pollution Source and Control Installations (APSCI)</li>
              <?php } ?>

              <?php if ($requirements_array[1]['compliant'] == 1) { ?>
                <li>secure Discharge Permit for its Water Pollution Source and Control Facilities (WPSCF)</li>
              <?php } ?>

              <?php if ($requirements_array[2]['compliant'] == 1) { ?>
                <li>designate a Pollution Control Officer</li>
              <?php } ?>

              <?php if ($requirements_array[3]['compliant'] == 1) { ?>
                <li>submit its Self-Monitoring Report</li>
              <?php } ?>

              <?php if ($requirements_array[4]['compliant'] == 1) { ?>
                <li>register as a Hazardous Waste Generator</li>
              <?php } ?>
            </ul>
          </td>

          <td>
            <div class="text-bold">Ref No: ___</div>

            <?php foreach ($icir_permits as $row) { ?>
              <?php if ($row->permit_id == '1') { ?>
                <div class="text-bold">ECC Ref. No. <span class="text-underline"><?php echo $row->permit_name; ?></span></div>
              <?php } ?>
            <?php } ?>

            <div class="main-margin-top">
              “The proponent shall comply with the requirements of other environmental laws, i.e.
              RA 8749 or the “Philippine Clean Air Act of 1999”, RA 6969 or the “Toxic Substances
              and Hazardous and Nuclear Wastes Control Act of 1990, RA 9003 or Ecological Solid Waste
              Management Act of 2000”and RA 9275 or “Clean Water Act of 2004”, xxx”
            </div>
          </td>
        </tr>

        <?php if ($requirements_array[19]['compliant'] == '1') { ?>
          <tr class="text-sixteen">
            <td>
              <div class="text-bold">RA 8749</div>
              <?php foreach ($icir_permits as $row) { ?>
                <?php
                  $date_inspection_trim = substr($icir->date_inspection, 0, -9);
                  $expiry_date_trim = $row->expiry_date;

                  $date_inspection = strtotime($date_inspection_trim);
                  $expiry_date = strtotime($expiry_date_trim);
                ?>

                <?php if ($row->permit_id == '11' && $expiry_date_trim == '') { ?>
                  <div class="main-margin-top">
                    The Establishment has no valid Permit to Operate Air Pollution Source and Control Installations (APSCI).
                  </div>

                <?php } else if ($row->permit_id == '11' && $expiry_date < $date_inspection) { ?>
                  <div class="main-margin-top">
                    The Establishment’s Permit to Operate Air Pollution Source and Control Installations (APSCI) expired on
                    <u><?php echo date("m F Y", strtotime($row->expiry_date)); ?></u> but failed to renew said permit.
                  </div>
                <?php } ?>
              <?php } ?>
            </td>

            <td>
              <div class="text-bold">Sec. 1, Rule XIX of DAO 2000-81, as amended by DAO 2004-26</div>
              <div class="main-margin-top">
                “All sources of air pollution subject to these Implementing Rules and Regulations must have a valid Permit
                to Operate issued by the Environmental Management Bureau (EMB) Regional Director.”
              </div>
            </td>
          </tr>
        <?php } ?>

        <?php if ($icir->refusal_entry == '1') { ?>
          <tr class="text-sixteen">
            <td>
              <div class="text-bold">RA 8749</div>
              <div class="main-margin-top">
                The Establishment refused to allow entry, inspection and monitoring by the EMB R3 Staff despite presentation of:
              </div>

              <ol>
                <li>Mission Order</li>
                <li>EMB ID</li>
              </ol>
            </td>

            <td>
              <div class="text-bold">Sec. 10 (c) Rule XIX of DAO 2000-81</div>
              <div class="main-margin-top">
                “Refusal to allow lawful inspection conducted by the Department through the Bureau of duly authorized personnel;”
              </div>
            </td>
          </tr>
        <?php } ?>

        <?php if ($requirements_array[43]['compliant'] == 1) { ?>
          <tr class="text-sixteen">
            <td>
              <div class="text-bold">RA 8749</div>
              <div class="main-margin-top">
                The Establishment has no designated Pollution Control Officer (PCO).
              </div>
            </td>

            <td>
              <div class="text-bold">Sec. 7 of DAO 2014-02</div>
              <div class="main-margin-top">
                “The Managing Heads of establishments, LGUs and other government institutions that discharge solid, liquid, or gaseous
                wastes to the environment or whose activities, products, or services are actual and/or potential sources of land, water,
                or air pollution shall appoint/designate and seek accreditation for their PCO. Provided, that no PCO shall serve as such
                for more than one establishment.”
              </div>
            </td>
          </tr>
        <?php } ?>

        <?php if ($requirements_array[45]['compliant'] == 1 || $requirements_array[46]['compliant'] == 1) { ?>
          <tr class="text-sixteen">
            <td>
              <div class="text-bold">RA 8749</div>
              <div class="main-margin-top">
                The Establishment failed to submit its Self-Monitoring Report for the period of
              </div>

              <div class="main-margin-top">
                <label>1<sup>st</sup> Quarter</label>
                <input type="text" name="" value="">
              </div>

              <div class="main-margin-top">
                <label>2<sup>nd</sup> Quarter</label>
                <input type="text" name="" value="">
              </div>

              <div class="main-margin-top">
                <label>3<sup>rd</sup> Quarter</label>
                <input type="text" name="" value="">
              </div>

              <div class="main-margin-top">
                <label>4<sup>th</sup> Quarter</label>
                <input type="text" name="" value="">
              </div>

              <div class="main-margin-top"></div>
            </td>

            <td>
              <div class="text-bold">Sec. 8, Rule XXV of DAO 2000-81, as amended by Sec. 5 of DAO 2003-27</div>
              <div class="main-margin-top">
                “Unless provided otherwise, all covered firm shall submit the SMR on a quarterly basis. SMR covering activities in a quarter
                shall be submitted within fifteen (15) calendar days after the end of the said quarter as may be determined by the DENR RO
                concerned”
              </div>
            </td>
          </tr>
        <?php } ?>

        <?php if ($icir->refusal_entry == '1') { ?>
          <tr class="text-sixteen">
            <td>
              <div class="text-bold">RA 9275</div>
              <div class="main-margin-top">
                The Establishment refused to allow entry, inspection and monitoring by the EMB R3 Staff despite presentation of:
              </div>

              <ol>
                <li>Mission Order</li>
                <li>EMB ID</li>
              </ol>
            </td>

            <td>
              <div class="text-bold">Sec. 27 (k) Prohibited Acts of RA 9275</div>
              <div class="main-margin-top">
                “Refusal to allow entry, inspection and monitoring by the Department in accordance with this Act;”
              </div>
            </td>
          </tr>
        <?php } ?>

        <?php if ($requirements_array[30]['compliant'] == 1) { ?>
          <tr class="text-sixteen">
            <td>
              <div class="text-bold">RA 9275</div>

              <?php foreach ($icir_permits as $row) { ?>
                <?php
                  date_default_timezone_set('Asia/Manila');
                  $date_today = date("y-m-d h:i:sa");
                  $converted_today_date = strtotime($date_today);

                  $date_expire = $row->expiry_date;
                  $converted_expiry_date = strtotime($date_expire);
                ?>

                <?php if ($row->permit_id == '12' && $date_expire == '') { ?>
                  <div class="main-margin-top">
                    The Establishment discharges regulated water pollutants without a valid Discharge Permit OR with expired Discharge
                    Permit. (<?php echo date("m F Y", strtotime($row->expiry_date)); ?>)
                  </div>

                <?php } else if ($row->permit_id == '12' && $converted_today_date > $converted_expiry_date) { ?>
                  <div class="main-margin-top">
                    The Establishment is operating its Water Pollution Source and Control Facilities (WPSCF) without a valid Discharge
                    Permit issued by this Office OR with expired Discharge Permit. (<?php echo date("m F Y", strtotime($row->expiry_date)); ?>)
                  </div>
                <?php } ?>
              <?php } ?>
            </td>

            <td>
              <div class="text-bold">Sec. 27 (i) Prohibited Acts of RA 9275</div>

              <?php foreach ($icir_permits as $row) { ?>
                <?php
                  date_default_timezone_set('Asia/Manila');
                  $date_today = date("y-m-d h:i:sa");
                  $converted_today_date = strtotime($date_today);

                  $date_expire = $row->expiry_date;
                  $converted_expiry_date = strtotime($date_expire);
                ?>

                <?php if ($row->permit_id == '12' && $date_expire == '') { ?>
                  <div class="main-margin-top">
                    “Operating facilities that discharge regulated water pollutants without the valid required permits or after the permit was
                    revoked for any violation of any condition therein;”
                  </div>

                <?php } else if ($row->permit_id == '12' && $converted_today_date > $converted_expiry_date) { ?>
                  <div class="main-margin-top">
                    “Discharging regulated water pollutants without the valid required discharge permit pursuant to this Act or after the permit
                    was revoked for any violation of any condition therein;”
                  </div>
                <?php } ?>
              <?php } ?>
            </td>
          </tr>
        <?php } ?>

        <?php if ($requirements_array[30]['compliant'] == '1') { ?>
          <tr class="text-sixteen">
            <td>
              <div class="text-bold">RA 9275</div>
              <div class="main-margin-top">
                The Establishment has no designated Pollution Control Officer (PCO).
              </div>
            </td>

            <td>
              <div class="text-bold">Sec. 27 (n) Prohibited Acts of RA 9275</div>
              <div class="main-margin-top">
                “Refusal or failure to designate pollution control officers whenever required by the Department in accordance with this Act.”
              </div>
            </td>
          </tr>
        <?php } ?>

        <?php if ($requirements_array[45]['compliant'] == 1 || $requirements_array[46]['compliant'] == 1) { ?>
          <tr class="text-sixteen">
            <td>
              <div class="text-bold">RA 9275</div>
              <div class="main-margin-top">
                The Establishment failed to submit its Self-Monitoring Report for the period of
              </div>

              <div class="main-margin-top">
                <label>1<sup>st</sup> Quarter</label>
                <input type="text" name="" value="">
              </div>

              <div class="main-margin-top">
                <label>2<sup>nd</sup> Quarter</label>
                <input type="text" name="" value="">
              </div>

              <div class="main-margin-top">
                <label>3<sup>rd</sup> Quarter</label>
                <input type="text" name="" value="">
              </div>

              <div class="main-margin-top">
                <label>4<sup>th</sup> Quarter</label>
                <input type="text" name="" value="">
              </div>

              <div class="main-margin-top"></div>
            </td>

            <td>
              <div class="text-bold">Sec. 27 (m) Prohibited Acts of RA 9275</div>
              <div class="main-margin-top">
                “Refusal or failure to submit reports whenever required by the Department in accordance with this Act;”
              </div>
            </td>
          </tr>
        <?php } ?>

        <?php if ($requirements_array[13]['compliant'] == '1') { ?>
          <tr class="text-sixteen">
            <td>
              <div class="text-bold">RA 6969</div>
              <div class="main-margin-top">
                The Establishment is generating hazardous waste <u><?php echo $requirements_array[13]['remarks']; ?></u> without being
                registered as a Hazardous Waste Generator.
              </div>
            </td>

            <td>
              <div class="text-bold">Sec. 11.1 Administrative Violations: TSD Facilities (b) of DAO 2013-22</div>
              <div class="main-margin-top">
                “Waste generators are required to register online and pay the registration fee to the EMB Regional Office having
                jurisdiction over the location of the waste generator.”
              </div>
            </td>
          </tr>
        <?php } ?>
      </table>

      <div class="text-sixteen">
        <div class="main-margin main-margin-top text-justify">
          In view of the foregoing, <span class="text-bold text-underline">you are hereby directed to show cause</span> within fifteen (15) days from receipt hereof and to explain
          in writing why you should not be penalized as follows:
        </div>

        <ol class="main-margin main-margin-top text-justify" type="a">
          <?php if ($requirements_array[0]['compliant'] == 1 || $requirements_array[1]['compliant'] == 1 || $requirements_array[2]['compliant'] == 1 || $requirements_array[3]['compliant'] == 1 || $requirements_array[4]['compliant'] == 1) { ?>
            <li>
              Fifty Thousand Pesos (Php 50,000.00) for every violation of ECC Condition, pursuant to Section 9 of PD 1586 and DENR Administrative Order (DAO)
              No. 30 Series of 2003;
            </li>
          <?php } ?>

          <?php if ($requirements_array[19]['compliant'] == '1') { ?>
            <li>
              Nineteen Thousand Five Hundred Pesos (Php 19, 500.00) for permitting violations of RA 8749 pursuant to the Pollution Adjudication Board Resolution
              No. 1 Series of 2019 (PAB Resolution 2019-01);
            </li>
          <?php } ?>

          <?php if ($icir->refusal_entry == '1') { ?>
            <li>
              Not less than Ten Thousand Pesos (P 10,000.00) but not more than One Hundred Thousand Pesos (P 100,000.00) for the violation of Sec. 10 (c), Rule
              XIX of DENR Administrative Order (DAO) No. 81 Series of 2000, pursuant to Sec. 1, Rule LVI thereof;
            </li>
          <?php } ?>

          <?php if ($icir->refusal_entry == '1') { ?>
            <li>
              Not less than Ten Thousand Pesos (P 10,000.00) nor more than Two Hundred Thousand pesos (P 200,000.00) <u>for every day of violation</u> of Sec. 27 (k)
              of RA 9275 pursuant to Section 28 thereof;
            </li>
          <?php } ?>

          <?php if ($requirements_array[30]['compliant'] == 1) { ?>
            <li>
              Nineteen Thousand Five Hundred Pesos (Php 19,500.00) for every year of permitting violations under RA 9275 pursuant to PAB Resolution 2019-01;
            </li>
          <?php } ?>

          <?php if ($requirements_array[43]['compliant'] == 1) { ?>
            <li>
              Nineteen Thousand Five Hundred Pesos (Php 19, 500.00) for failure to designate Pollution Control Officers, pursuant to the Pollution Adjudication
              Board Resolution No. 1 Series of 2019 (PAB Resolution 2019-01);
            </li>
          <?php } ?>

          <?php if ($requirements_array[45]['compliant'] == 1 || $requirements_array[46]['compliant'] == 1) { ?>
            <li>
              Nineteen Thousand Five Hundred Pesos (Php 19,500.00) for failure to submit reports, pursuant to PAB Resolution 2019-01;
            </li>
          <?php } ?>

          <?php if ($requirements_array[45]['compliant'] == 1 || $requirements_array[46]['compliant'] == 1) { ?>
            <li>
              Ten Thousand Pesos (Php 10,000.00) for violation of Sec. 3.3 of DAO 2013-22 pursuant to Sec. 11.1 (i) thereof; and
            </li>
          <?php } ?>
        </ol>
      </div>

      <div class="text-twelve">
        <div class="main-margin">___________________________</div>

        <div class="main-margin" style="margin-top: 10px;"><sup>1</sup> PAB Resolution 2019-01 which provides:</div>
        <div class="main-margin">“x x x x</div>
        <div class="main-margin text-justify">
          <div style="display: inline-block; margin-left: 20px; vertical-align: top;">2.</div>
          <div style="display: inline-block; margin: 0px 10px; vertical-align: top">
            For Permitting violations of Clean Air Act (RA 8749), and considering that a Permit to Operate has a validity of five years,a fine of
            Nineteen Thousand Five Hundred Pesos (PhP 19,500.00) shall be imposed for a five-year violation by the establishment.”
          </div>
        </div>

        <div class="main-margin"><sup>2</sup> PAB Resolution 2019-01 which provides:</div>
        <div class="main-margin">“x x x x</div>
        <div class="main-margin text-justify">
          <div style="display: inline-block; margin-left: 20px; vertical-align: top;">1.</div>
          <div style="display: inline-block; margin: 0px 10px; vertical-align: top">
            For permitting violations of Clean Water Act (R.A. 9275), and considering that an establishment is required to pay a discharge permit fee
            annually, a fine of Nineteen Thousand Five Hundred Pesos (PhP 19,500) shall be imposed for every year of violation;”
          </div>
        </div>

        <div class="main-margin"><sup>3</sup> PAB Resolution 2019-01 which provides:</div>
        <div class="main-margin">“x x x x</div>
        <div class="main-margin text-justify">
          <div style="display: inline-block; margin-left: 20px; vertical-align: top;">3.</div>
          <div style="display: inline-block; margin: 0px 10px; vertical-align: top">
            For failure to designate a Pollution Control Officer, a one-time fine of Nineteen Thousand Five Hundred Pesos (Php 19,500) shall be imposed
            against the establishment.”
          </div>
        </div>

        <div class="main-margin"><sup>4</sup> PAB Resolution 2019-01 which provides:</div>
        <div class="main-margin">“x x x x</div>
        <div class="main-margin text-justify">
          <div style="display: inline-block; margin-left: 20px; vertical-align: top;">3.</div>
          <div style="display: inline-block; margin: 0px 10px; vertical-align: top">
            For failure to submit reports, a fine of Nineteen Thousand Five Hundred Pesos (Php 19,500) shall be imposed against the establishment.”
          </div>
        </div>

        <div class="main-margin"><sup>5</sup> DAO No. 2013-22 which provides:</div>
        <div class="main-margin">“11.1 Administrative Violations</div>
        <div class="main-margin text-justify">
          <div style="display: inline-block; margin-left: 20px; vertical-align: top;"></div>
          <div style="display: inline-block; margin: 0px 10px; vertical-align: top">
            x x x (i) Violation of any of the provisions of the Governing Rules and Regulations – 10,000.00.”
          </div>
        </div>
      </div>

      <div class="text-sixteen">
        <div class="main-margin main-margin-top text-justify">
          <span style="margin-left: 50px;">
            Likewise, you or your counsel of choice or Authorized Representative/s are enjoined to attend the Technical Conference on
            _____________, _____________ at EMB Office for the simplification of the issues, stipulation of facts, execution of a commitment,
            and/or computation of imposable fines, among others. You may submit your written explanation at said Technical Conference
            or thereafter via e-mail at <u style="color: blue;">recordsr3@emb.gov.ph</u> but within 15 days from receipt of this Notice.
          </span>
        </div>

        <?php if ($notice_violation->conference_date != '' || $notice_violation->conference_email != '' || $notice_violation->conference_link != '') { ?>
          <div class="main-margin main-margin-top text-justify">
            <span style="margin-left: 50px;">
              In light of the COVID-19 pandemic, EMB Region III adopts either physical attendance with social distancing or video-conference for
              the conduct of Technical Conferences. The link and QR Code to access the video-conference are provided below:
            </span>
          </div>
        <?php } ?>

        <?php if ($notice_violation->conference_date != '' || $notice_violation->conference_email != '' || $notice_violation->conference_link != '') { ?>
          <div class="main-margin main-margin-top"><strong>Join Zoom Meeting</strong></div>

          <table style="margin-top: 10px;">
            <tr class="row">
              <td class="col-2 no-border">
                <?php if ($notice_violation->conference_qr != '') { ?>
                  <?php
                    $root = base_url();
                    $data = file_get_contents($root . 'qr-images/' . $notice_violation->conference_qr);
                    $base64 = 'data:image/' . ';base64,' . base64_encode($data);
                  ?>

                  <img src="<?php echo $base64; ?>" width="100" height="100">
                <?php } ?>
              </td>

              <td class="col-10 no-border">
                <div>Meeting ID: <?php if ($notice_violation->conference_qr != '') { echo $notice_violation->conference_password; } ?></div>
                <div>Passcode: <?php if ($notice_violation->conference_qr != '') { echo $notice_violation->conference_password; } ?></div>
                <div>Link:</div>
                <div style="color: blue; word-wrap: break-word;"><u><?php if ($notice_violation->conference_qr != '') { echo $notice_violation->conference_link; } ?></u></div>
              </td>
            </tr>
          </table>

          <div class="main-margin main-margin-top text-justify">
            <span style="margin-left: 50px;">
              If you are joining via video-conference, please contact the Legal Services Unit at 0919-0694-231.
            </span>
          </div>
        <?php } ?>

        <div class="main-margin main-margin-top text-justify">
          <span style="margin-left: 50px;">
            Failure to appear or submit explanation in writing shall be construed as a waiver of your right to be heard and that this office shall
            resolve the case and/or institute appropriate legal action against you based on the evidence on record.
          </span>
        </div>

        <div class="main-margin main-margin-top text-justify">
          <span style="margin-left: 50px;">
            Please be guided accordingly.
          </span>
        </div>

        <table>
          <tr class="row">
            <td class="col-6 no-border"></td>
            <td class="col-6 no-border">
              <div>Very truly yours,</div>
              <div class="main-margin-top text-center" style="margin-top: 10px;">
                <?php if ($notice_violation->status_director != '') { ?>
                  <?php
                    $root = base_url();
                    $data = file_get_contents($root . 'signatures/sample.png');
                    $base64 = 'data:image/' . ';base64,' . base64_encode($data);
                  ?>

                  <img src="<?php echo $base64; ?>" height="40px">

                <?php } else { ?>
                  <span>&nbsp;</span>
                <?php } ?></span>
              </div>
              <div class="text-center"><strong>WILSON L. TRAJECO, PME, PhD</strong></div>
              <div class="text-center">Regional Director</div>
            </td>
          </tr>

          <tr class="row">
            <td class="col-6 no-border text-twelve">
              <div style="margin-top: 50px;">Copy Furnished:</div>
              <div class="main-margin-top"><strong><u>(Case Handler’s Name)</u></strong></div>
              <div>Division/Unit</div>
            </td>
            <td class="col-6 no-border"></td>
          </tr>
        </table>
      </div>

      <div class="text-twelve">
        <div class="main-margin" style="margin-top: 100px;">___________________________</div>

        <div class="main-margin" style="margin-top: 10px;"><sup>6</sup> DAO No. 2013-22 which provides:</div>
        <div class="main-margin">“11.1 Administrative Violations : TSD Facilities</div>
        <div class="main-margin text-justify">
          <div style="display: inline-block; margin-left: 20px; vertical-align: top;"></div>
          <div style="display: inline-block; margin: 0px 10px; vertical-align: top">
            x x x (c) Stores, recycles, reprocesses, treats or disposes of hazardous wastes at a TSD Facility without the appropriate TSD
            Facility Permit – 50,000.00.”
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
