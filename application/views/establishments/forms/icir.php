<?php
function isSelect($value) {
	$result = '';
	if(array_key_exists($value, $GLOBALS['user_access_lists'])) {
		$result = $GLOBALS['user_access_lists'][$value];
	}
	return $result;
}
$user_id = $this->session->userdata('user_id');
$position_id = $this->session->userdata('user_position_id');
$position_name = $this->session->userdata('user_position_name');
$head_approved = $this->session->userdata('head_approved');
$chief_approved = $this->session->userdata('chief_approved');

// $status = 'Pending';
// $approval = '';
?>


<div class="right_col" role="main" id="{pageId}">
	<div class="row">

	<!-- LEFT -->
		<div class="col-md-8 col-sm-12 col-xs-12">
			<?php if($position_name != 'Inspector'): ?>
				<div class="x_panel" id="approval-info">
					<div class="x_title">
						<h2>Form Approval</h2>
						<ul class="nav navbar-right panel_toolbox">
							<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
							<!-- <li><a class="close-link"><i class="fa fa-close"></i></a></li> -->
						</ul>
						<div class="clearfix"></div>
					</div>

					<div class="x_content approval-info">
						<div class="card form">
							<?php // echo "<pre>"; print_r($form_details); echo "</pre>"; ?>
							<?php if(!empty($form_details)): // if(is_array($form_details) || is_object($form_details)): ?>
								<div class="form-group row">
									<label class="col-form-label col-md-3 col-sm-3">Status:</label>
									<div class="col-md-9 col-sm-9">
										<span class="badge badge-status <?=$form_status['status']?>"><?=$form_status['status']?></span>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-form-label col-md-3 col-sm-3">Remarks:</label>
									<div class="col-md-9 col-sm-9">
										<textarea type="text" name="approval_comments" class="form-control" id="form_approval_comments" rows="7" readonly><?=$form_status['comment'];?></textarea>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-form-label col-md-3 col-sm-3"></label>
									<div class="col-md-9 col-sm-9">
										<button type="button" class="btn btn-success" data-toggle="modal" data-target="#formApproval" data-whatever="@mdo" >
											<i class="fa fa-pencil-square-o"></i> Update Status
										</button>
									</div>
								</div>

								<div class="ln_solid"></div>
							<?php else: ?>
								<?php // echo "<pre>"; print_r($form_details); echo "</pre>"; ?>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php else: ?>
			<?php endif; ?>

			<div class="x_panel" id="applaw-info">
				<div class="x_title">
					<h2>Applicable Law</h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<!-- <li><a class="close-link"><i class="fa fa-close"></i></a></li> -->
					</ul>
					<div class="clearfix"></div>
				</div>

				<div class="x_content applaw-info">
					<div class="card laws">
						<h4><strong>Applicable Environmental Laws</strong></h4>
						<ul class="list-group">
							<li class="list-group-item">
								<div class="all_laws">
									<div class="icheckbox_flat-green">
										<input type="checkbox" class="flat" id="" name="app_law_PD_1586[]" data-parsley-mincheck="2"
											<?=($form_details['app_law_PD_1586'] == 1)? 'checked="checked"':'';?> >
									</div> PD-1586
								</div>
								<div class="all_laws">
									<div class="icheckbox_flat-green">
										<input type="checkbox" class="flat" id="" name="app_law_RA_6969[]" data-parsley-mincheck="2"
											<?=($form_details['app_law_RA_6969'] == 1)? 'checked="checked"':'';?> >
									</div> RA-6969
								</div>
								<div class="all_laws">
									<div class="icheckbox_flat-green">
										<input type="checkbox" class="flat" id="" name="app_law_RA_8749[]" data-parsley-mincheck="2"
											<?=($form_details['app_law_RA_8749'] == 1)? 'checked="checked"':'';?> >
									</div> RA-8749
								</div>
								<div class="all_laws">
									<div class="icheckbox_flat-green">
										<input type="checkbox" class="flat" id="" name="app_law_RA_9275[]" data-parsley-mincheck="2"
											<?=($form_details['app_law_RA_9275'] == 1)? 'checked="checked"':'';?> >
									</div> RA-9275
								</div>
								<div class="all_laws">
									<div class="icheckbox_flat-green">
										<input type="checkbox" class="flat" id="" name="app_law_RA_9003[]" data-parsley-mincheck="2"
											<?=($form_details['app_law_RA_9003'] == 1)? 'checked="checked"':'';?> >
									</div> RA-9003
								</div>
							</li>
						</ul>
					</div>
				</div>
			</div>

			<div class="x_panel" id="poi-info">
				<div class="x_title">
					<h2>Purpose of Inspection</h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<!-- <li><a class="close-link"><i class="fa fa-close"></i></a></li> -->
					</ul>
					<div class="clearfix"></div>
				</div>

				<div class="x_content poi-info">
					<div class="card poi">
						<?php if(!empty($form_poi)): ?>
							<?php foreach ($form_poi as $item): ?>

							<ul class="list-group">
								<li class="list-group-item">
									<div class="icheckbox_flat-green">
										<input type="checkbox" class="flat" id="" name="poi_verify_accuracy[]" data-parsley-mincheck="2"
											<?=($item->poi_verify_accuracy == 1)? 'checked="checked"':''?> >
									</div> Verify accuracy of information submitted by the establishment pertaining to new permit applications, renewals, or modifications.

									<div class="ln_solid"></div>
									<div class="poi_verify_accuracy" style="display:block">
										<ul class="list-group">
											<li class="list-group-item">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="poi[]" data-parsley-mincheck="2"
														<?=($item->poi_verify_accuracy == 1)? 'checked="checked"':''?> >
												</div> Permit to Operate Air (POA)
											</li>
											<li class="list-group-item">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="poi_verify_dis_permit[]" data-parsley-mincheck="2"
														<?=($item->poi_verify_dis_permit == 1)? 'checked="checked"':''?> >
												</div> Discharge Permit (DP)
											</li>
											<li class="list-group-item">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="poi_verify_pmpin_app[]" data-parsley-mincheck="2"
														<?=($item->poi_verify_pmpin_app == 1)? 'checked="checked"':''?> >
												</div> PMPIN Application
											</li>
											<li class="list-group-item">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="poi_verify_waste_id_reg[]" data-parsley-mincheck="2"
														<?=($item->poi_verify_waste_id_reg == 1)? 'checked="checked"':''?> >
												</div> Hazardous Waste ID Registration
											</li>
											<li class="list-group-item">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="poi_verify_waste_transport_reg[]" data-parsley-mincheck="2"
														<?=($item->poi_verify_waste_transport_reg == 1)? 'checked="checked"':''?> >
												</div> Hazardous Waste Transporter Registration
											</li>
											<li class="list-group-item">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="poi_verify_waste_tsd_reg[]" data-parsley-mincheck="2"
														<?=($item->poi_verify_waste_tsd_reg == 1)? 'checked="checked"':''?> >
												</div> Hazardous Waste TSD Registration
											</li>
											<li class="list-group-item">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="poi_verify_others[]" data-parsley-mincheck="2"
														<?=($item->poi_verify_others == 1)? 'checked="checked"':''?> >
												</div> Others: <?=$item->poi_verify_others_name?>
											</li>
										</ul>
									</div>
								</li>

								<li class="list-group-item">
									<div class="icheckbox_flat-green">
										<input type="checkbox" class="flat" id="" name="poi_determine_comp_stat[]" data-parsley-mincheck="2"
											<?=($item->poi_determine_comp_stat == 1)? 'checked="checked"':''?> >
									</div> Determine compliance status with ECC conditions, compliance with comitments made during Technical Conference, permit conditions, and other requirements.
								</li>

								<li class="list-group-item">
									<div class="icheckbox_flat-green">
										<input type="checkbox" class="flat" id="" name="poi_investigate_comm_comp[]" data-parsley-mincheck="2"
											<?=($item->poi_investigate_comm_comp == 1)? 'checked="checked"':''?> >
									</div> Investigate community complaints.
								</li>

								<li class="list-group-item">
									<div class="icheckbox_flat-green">
										<input type="checkbox" class="flat" id="" name="poi_status_vol_commt[]" data-parsley-mincheck="2"
											<?=($item->poi_status_vol_commt == 1)? 'checked="checked"':''?> >
									</div> Check status of commitment(s)

									<div class="ln_solid"></div>
									<div class="poi_status_vol_commt" style="display:block">
										<ul class="list-group">
											<li class="list-group-item">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="poi_status_industrial_ecowatch[]" data-parsley-mincheck="2"
														<?=($item->poi_status_industrial_ecowatch == 1)? 'checked="checked"':''?> >
												</div> Industrial Ecowatch
											</li>
											<li class="list-group-item">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="poi_status_pepp[]" data-parsley-mincheck="2"
														<?=($item->poi_status_pepp == 1)? 'checked="checked"':''?> >
												</div> Philippine Environmental Partnership Program (PEPP)
											</li>
											<li class="list-group-item">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="poi_status_pab[]" data-parsley-mincheck="2"
														<?=($item->poi_status_pab == 1)? 'checked="checked"':''?> >
												</div> Pollution Adjudication Board (PAB)
											</li>
											<li class="list-group-item">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="poi_status_others[]" data-parsley-mincheck="2"
														<?=($item->poi_status_others == 1)? 'checked="checked"':''?> >
												</div> Others: <?=$item->poi_status_others_name?>
											</li>
										</ul>
									</div>
								</li>

								<li class="list-group-item">
									<div class="icheckbox_flat-green">
										<input type="checkbox" class="flat" id="" name="poi_others[]" data-parsley-mincheck="2"
											<?=($item->poi_others == 1)? 'checked="checked"':''?> >
									</div> Others: <?=$item->poi_others_name?>
								</li>
							</ul>

							<?php endforeach; ?>

						<?php else: ?>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="x_panel" id="sc-info">
				<div class="x_title">
					<h2>Compliance Status</h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<!-- <li><a class="close-link"><i class="fa fa-close"></i></a></li> -->
					</ul>
					<div class="clearfix"></div>
				</div>

				<div class="x_content sc-info">
					<div class="card permits">
						<?php if(!empty($permits)): ?>

							<h4> <strong>DENR Permits/Licenses/Clearances</strong> </h4>
							<div class="col-sm-12 table-responsive">
								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr>
											<th>Environmental Law</th>
											<th>Permit</th>
											<th>Permit Name</th>
											<th>Date Issued</th>
											<th>Exp Date</th>
										</tr>
									</thead>
									<tbody id="establishments-list">
										<?php // echo "<pre>"; print_r($permits); echo "</pre>"; ?>
										<?php foreach ($permits as $item): ?>
											<tr>
												<td><?=$item->law;?></td>
												<td><?=$item->permits;?></td>
												<td><?=($item->permit_name == 'None')?' - ':$item->permit_name;?></td>
												<td><?=($item->date_issue == '0000-00-00')?' - ':$item->date_issue;?></td>
												<td><?=($item->expiry_date == '0000-00-00')?' - ':$item->expiry_date;?></td>
											</tr>
										<?php endforeach;?>
									</tbody>
								</table>

								<div class="ln_solid"></div>
							</div>

						<?php else: ?>
						<?php endif; ?>
					</div>

					<div class="card summary">
						<?php
				      $compliance_array = json_decode($summary_compliance[0]->table_content, true);
				      $hwg_registration = json_decode($summary_compliance[0]->ra6969_amount, true);
				    ?>

						<?php if (!empty($summary_compliance[0]->table_content)) { ?>
							<h4><strong>Summary of Compliance</strong></h4>

							<div class="col-sm-12 table-responsive">
								<h4>Applicable Law: <strong>RA 6969</strong></h4>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Priority Chemical List</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>Valid PCL Compliance Certificate</td>
											<td>
												<?php
													if ($compliance_array[6]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[6]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[6]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[6]['remarks']; ?></td>
										</tr>

										<tr>
											<td>Annual Reporting</td>
											<td>
												<?php
													if ($compliance_array[7]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[7]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[7]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[7]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Chemical Control Order</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>Biennial Report for those chemicals that are for issuance of CCO</td>
											<td>
												<?php
													if ($compliance_array[8]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[8]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[8]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[8]['remarks']; ?></td>
										</tr>

										<tr>
											<td>CCO Registration</td>
											<td>
												<?php
													if ($compliance_array[9]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[9]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[9]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[9]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Importation</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>Valid Small Quantity Importation Clearance</td>
											<td>
												<?php
													if ($compliance_array[10]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[10]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[10]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[10]['remarks']; ?></td>
										</tr>

										<tr>
											<td>Valid Importation Clearance</td>
											<td>
												<?php
													if ($compliance_array[11]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[11]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[11]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[11]['remarks']; ?></td>
										</tr>

										<tr>
											<td>Bill of Lading</td>
											<td>
												<?php
													if ($compliance_array[12]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[12]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[12]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[12]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Hazardous Waste Generator</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>Registration as Hazardous Waste Generator</td>
											<td>
												<?php
													if ($compliance_array[13]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[13]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[13]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if (
							                  $summary_compliance[0]->ra6969_registration != '' ||
							                  $summary_compliance[0]->ra6969_registration != null || $summary_compliance[0]->ra6969_registration != 'null'
							                ) { ?>
							            <?php if ($compliance_array[13]['remarks'] != '') { 
											echo $compliance_array[13]['remarks'] . '<br>';
										echo "<span>".$summary_compliance[0]->ra6969_registration."</span><br><br>";
											} ?>
							          <?php } else { ?>
							            <?php if ($compliance_array[13]['remarks'] != '') { echo $compliance_array[13]['remarks'] . '<br>'; } ?>
							          <?php } ?>
												<strong>Amount of Hazwaste Generated per Quarter: </strong><br>

												<?php
							            if ($hwg_registration['list'] != '') {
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

										<tr>
											<td>With temporary Hazwaste storage facility</td>
											<td>
												<?php
													if ($compliance_array[14]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[14]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[14]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[14]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Hazardous Waste Storage and Labeling</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>Hazardous waste properly labelled</td>
											<td>
												<?php
													if ($compliance_array[15]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[15]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[15]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[15]['remarks']; ?></td>
										</tr>

										<tr>
											<td>Valid Permit to Transport</td>
											<td>
												<?php
													if ($compliance_array[16]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[16]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[16]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if ($summary_compliance[0]->ra6969_permittransport_refno != '') { ?>
							            <?php if ($compliance_array[16]['remarks'] != '') { echo $compliance_array[16]['remarks'] . '<br>'; } ?>

							            <strong>Reference Number: </strong><br>
							            <?php echo $summary_compliance[0]->ra6969_permittransport_refno; ?>

							          <?php } else { ?>
							            <?php if ($compliance_array[16]['remarks'] != '') { echo $compliance_array[16]['remarks'] . '<br>'; } ?>
							            <strong>Reference Number: </strong><br>
							            <span>&nbsp;</span>
							          <?php } ?>
											</td>
										</tr>

										<tr>
											<td>Valid Registration of Transporters and Treaters</td>
											<td>
												<?php
													if ($compliance_array[17]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[17]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[17]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if (
							                  $summary_compliance[0]->ra6969_registrationtransport_name != '' ||
							                  $summary_compliance[0]->ra6969_registrationtransport_refno != '' ||
							                  $summary_compliance[0]->ra6969_registrationtreaters_name != '' ||
							                  $summary_compliance[0]->ra6969_registrationtreaters_refno != ''
							                ) { ?>
							            <?php if ($compliance_array[17]['remarks'] != '') { echo $compliance_array[17]['remarks'] . '<br>'; } ?>

							            <strong>Name of Transportation: </strong><br>
							            <?php echo $summary_compliance[0]->ra6969_registrationtransport_name; ?><br>
							            <strong>Registration Number: </strong><br>
							            <?php echo $summary_compliance[0]->ra6969_registrationtransport_refno; ?><br><br>
							            <strong>Name of Treater: </strong><br>
							            <?php echo $summary_compliance[0]->ra6969_registrationtreaters_name; ?><br>
							            <strong>Registration Number: </strong><br>
							            <?php echo $summary_compliance[0]->ra6969_registrationtreaters_refno; ?><br>

							          <?php } else { ?>
							            <?php if ($compliance_array[17]['remarks'] != '') { echo $compliance_array[17]['remarks'] . '<br>'; } ?>

							            <strong>Name of Transportation: </strong><br>
							            <span>&nbsp;</span><br>
							            <strong>Registration Number: </strong><br>
							            <span>&nbsp;</span><br><br>
							            <strong>Name of Treater: </strong><br>
							            <span>&nbsp;</span><br>
							            <strong>Registration Number: </strong><br>
							            <span>&nbsp;</span>
							          <?php } ?>
											</td>
										</tr>
									</tbody>
								</table>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Waste Transporter; Waste Transport Record; Waste Treatment and Disposal Premises</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>Compliance with Manifest System (Waste Transport Record)</td>
											<td>
												<?php
													if ($compliance_array[18]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[18]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[18]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if ($summary_compliance[0]->ra6969_manifestsystem_refno != '') { ?>
							            <?php if ($compliance_array[18]['remarks'] != '') { echo $compliance_array[18]['remarks'] . '<br>'; } ?>

							            <strong>Reference Number: </strong><br>
							            <?php echo $summary_compliance[0]->ra6969_manifestsystem_refno; ?>

							          <?php } else { ?>
							            <?php if ($compliance_array[18]['remarks'] != '') { echo $compliance_array[18]['remarks'] . '<br>'; } ?>

							            <strong>Reference Number: </strong><br>
							            <span>&nbsp;</span>
							          <?php } ?>
											</td>
										</tr>

										<tr>
											<td>Valid/completed Certificate of Treatment(COT)</td>
											<td>
												<?php
													if ($compliance_array[19]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[19]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[19]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if ($summary_compliance[0]->ra6969_certtreament_refno != '') { ?>
							            <?php if ($compliance_array[19]['remarks'] != '') { echo $compliance_array[19]['remarks'] . '<br>'; } ?>

							            <strong>Reference Number: </strong><br>
							            <?php echo $summary_compliance[0]->ra6969_certtreament_refno; ?>

							          <?php } else { ?>
							            <?php if ($compliance_array[19]['remarks'] != '') { echo $compliance_array[19]['remarks'] . '<br>'; } ?>

							            <strong>Reference Number: </strong><br>
							            <span>&nbsp;</span>
							          <?php } ?>
											</td>
										</tr>
									</tbody>
								</table>
							</div>

							<div class="col-sm-12 table-responsive">
								<h4>Applicable Law: <strong>RA 8749</strong></h4>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Permit to Operate (Air)</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>With valid POA</td>
											<td>
												<?php
													if ($compliance_array[20]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[20]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[20]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[20]['remarks']; ?></td>
										</tr>

										<tr>
											<td>All emission sources is covered by a valid POA</td>
											<td>
												<?php
													if ($compliance_array[21]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[21]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[21]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[21]['remarks']; ?></td>
										</tr>

										<tr>
											<td>POA is displayed in a conspicuous place near the installation.</td>
											<td>
												<?php
													if ($compliance_array[22]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[22]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[22]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[22]['remarks']; ?></td>
										</tr>

										<tr>
											<td>All Permit Conditions are complied with</td>
											<td>
												<?php
													if ($compliance_array[23]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[23]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[23]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[23]['remarks']; ?></td>
										</tr>

										<tr>
											<td>Wind direction device installed (if applicable)</td>
											<td>
												<?php
													if ($compliance_array[24]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[24]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[24]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[24]['remarks']; ?></td>
										</tr>

										<tr>
											<td>Plant operational problems lasting for more than 1 hour should be reported to EMB w/in 24 hrs.</td>
											<td>
												<?php
													if ($compliance_array[25]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[25]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[25]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[25]['remarks']; ?></td>
										</tr>

										<tr>
											<td>CCTV installed (for large sources only)</td>
											<td>
												<?php
													if ($compliance_array[26]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[26]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[26]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[26]['remarks']; ?></td>
										</tr>

										<tr>
											<td>CEMS/PEMS installed (for petroleum refineries, power/cement plants or sources emitting 750Tons/yr)</td>
											<td>
												<?php
													if ($compliance_array[27]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[27]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[27]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[27]['remarks']; ?></td>
										</tr>

										<tr>
											<td>Yearly RATA/ Quarterly CGA conducted (for sources w/CEMS)</td>
											<td>
												<?php
													if ($compliance_array[28]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[28]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[28]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if ($summary_compliance[0]->ra8749_cga_conducted != '') { ?>
							            <?php if ($compliance_array[28]['remarks'] != '') { echo $compliance_array[28]['remarks'] . '<br>'; } ?>
										<?php $get_array =  $summary_compliance[0]->ra8749_cga_conducted; ?>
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
							            <!-- <?php
							              $string = $summary_compliance[0]->ra8749_cga_conducted;
							              $str_arr = explode (",", $string);
							              foreach($str_arr as $dates){
							                echo date('F j, Y', strtotime($dates))."<br>";
							              }
							            ?> -->

							          <?php } else { ?>
							            <?php if ($compliance_array[28]['remarks'] != '') { echo $compliance_array[28]['remarks'] . '<br>'; } ?>

							            <strong>CGA: </strong><br>
							            <span>&nbsp;</span>
							          <?php } ?>
											</td>
										</tr>
									</tbody>
								</table>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Emission Testing (if applicable)</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>Compliance w/ emission standards?</td>
											<td>
												<?php
													if ($compliance_array[29]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[29]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[29]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[29]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Ambient Testing (if applicable)</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>Compliance w/ ambient air quality standards?</td>
											<td>
												<?php
													if ($compliance_array[30]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[30]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[30]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[30]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>
							</div>

							<div class="col-sm-12 table-responsive">
								<h4>Applicable Law: <strong>RA 9275</strong></h4>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Discharge Permit (DP)</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>With valid Discharge Permit</td>
											<td>
												<?php
													if ($compliance_array[31]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[31]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[31]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if ($compliance_array[31]['compliant'] == 1) { ?>
													<?php if ($compliance_array[31]['remarks'] != '') { echo $compliance_array[31]['remarks'] . '<br>'; } ?>

													<span class="text-bold">Point of Discharge: </span><br>
													<?php echo $summary_compliance[0]->ra9275_dischargepermit_point; ?><br>
													<span class="text-bold">Volume of Discharge: </span><br>
													<?php echo $summary_compliance[0]->ra9275_dischargepermit_volume; ?><br>
													<span class="text-bold">BOD Loading: </span><br>
													<?php echo $summary_compliance[0]->ra9275_dischargepermit_loading; ?><br>

												<?php } if ($compliance_array[31]['compliant'] == 2) { ?>
													<?php if ($compliance_array[31]['remarks'] != '') { echo $compliance_array[31]['remarks'] . '<br>'; } ?>

													<span class="text-bold">Comment: </span><br>
													<?php $get_array =  $summary_compliance[0]->ra9275_nodischargepermit; ?>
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
															echo "&#x2022; Without Water Pollution Source Control Facility and no valid Discharge Permit.";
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

										<tr>
											<td>Volume of Discharge consistent with DP issued?</td>
											<td>
												<?php
													if ($compliance_array[32]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[32]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[32]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[32]['remarks']; ?></td>
										</tr>

										<tr>
											<td>All permit conditions are complied with?</td>
											<td>
												<?php
													if ($compliance_array[33]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[33]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[33]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[33]['remarks']; ?></td>
										</tr>

										<tr>
											<td>With working flow metering device (if applicable)</td>
											<td>
												<?php
													if ($compliance_array[34]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[34]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[34]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[34]['remarks']; ?></td>
										</tr>

										<tr>
											<td>Certificate of septage siphoning hauled by accredited service provider.</td>
											<td>
												<?php
													if ($compliance_array[35]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[35]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[35]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if (
							                  $summary_compliance[0]->ra9275_septage_provider != '' ||
							                  $summary_compliance[0]->ra9275_septage_order != '' ||
							                  !empty($summary_compliance[0]->ra9275_septage_date) ||
							                  $summary_compliance[0]->ra9275_septage_volume != ''
							                ) { ?>
							            <?php if ($compliance_array[35]['remarks'] != '') { echo $compliance_array[35]['remarks'] . '<br>'; } ?>

							            <strong>Service Provider: </strong><br>
							            <?php echo $summary_compliance[0]->ra9275_septage_provider; ?><br>
							            <strong>Job Order: </strong><br>
							            <?php echo $summary_compliance[0]->ra9275_septage_order; ?><br>
							            <strong>Date: </strong><br>
							            <?php
							              if ($summary_compliance[0]->ra9275_septage_date != '') {
							                echo date('F j, Y', strtotime($summary_compliance[0]->ra9275_septage_date)); }
							            ?><br>
							            <strong>Volume: </strong><br>
							            <?php echo $summary_compliance[0]->ra9275_septage_volume; ?><br>

							          <?php } else { ?>
							            <?php if ($compliance_array[35]['remarks'] != '') { echo $compliance_array[35]['remarks'] . '<br>'; } ?>

							            <strong>Service Provider: </strong><br>
							            <span>&nbsp;</span><br>
							            <strong>Job Order: </strong><br>
							            <span>&nbsp;</span><br>
							            <strong>Date: </strong><br>
							            <span>&nbsp;</span><br>
							            <strong>Volume: </strong><br>
							            <span>&nbsp;</span>
							          <?php } ?>
											</td>
										</tr>

										<tr>
											<td>Water Supply</td>
											<td>
												<?php
													if ($compliance_array[36]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[36]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[36]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if (
							                  $summary_compliance[0]->ra9275_watersupply_provided != '' ||
							                  $summary_compliance[0]->ra9275_watersupply_consumption != ''
							                ) { ?>
							            <?php if ($compliance_array[36]['remarks'] != '') { echo $compliance_array[36]['remarks'] . '<br>'; } ?>

							            <strong>Name of WD: </strong><br>
							            <?php echo $summary_compliance[0]->ra9275_watersupply_provided; ?><br>
							            <strong>Water consumption per month: </strong><br>
							            <?php echo $summary_compliance[0]->ra9275_watersupply_consumption; ?><br>

							          <?php } else { ?>
							            <?php if ($compliance_array[36]['remarks'] != '') { echo $compliance_array[36]['remarks'] . '<br>'; } ?>

							            <strong>Name of WD: </strong><br>
							            <span>&nbsp;</span><br>
							            <strong>Water consumption per month: </strong><br>
							            <span>&nbsp;</span>
							          <?php } ?>
											</td>
										</tr>
									</tbody>
								</table>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Effluent Test Results (if applicable)</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>In compliance with effluent standards.</td>
											<td>
												<?php
													if ($compliance_array[37]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[37]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[37]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[37]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Ambient water quality monitoring (if applicable)</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>With ambient water quality monitoring results.</td>
											<td>
												<?php
													if ($compliance_array[38]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[38]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[38]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[38]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Wastewater Charge System (if applicable)</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>Valid Registration of Transporters and Treaters</td>
											<td>
												<?php
													if ($compliance_array[39]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[39]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[39]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[39]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>
							</div>

							<div class="col-sm-12 table-responsive">
								<h4>Applicable Law: <strong>RA 9003</strong></h4>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Waste Segragation</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>With MRF on site</td>
											<td>
												<?php
													if ($compliance_array[40]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[40]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[40]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if ($summary_compliance[0]->ra9003_segregation_amount != '') { ?>
							            <?php if ($compliance_array[40]['remarks'] != '') { echo $compliance_array[40]['remarks'] . '<br>'; } ?>

							            <strong>Total amount of solidwaste generated per quarter: </strong><br>
							            <?php echo $summary_compliance[0]->ra9003_segregation_amount; ?><br>

							          <?php } else { ?>
							            <?php if ($compliance_array[40]['remarks'] != '') { echo $compliance_array[40]['remarks'] . '<br>'; } ?>

							            <strong>Total amount of solidwaste generated per quarter: </strong><br>
							            <span>&nbsp;</span>
							          <?php } ?>
											</td>
										</tr>

										<tr>
											<td>Segragated solidwaste collected by LGU or Private Contractor</td>
											<td>
												<?php
													if ($compliance_array[41]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[41]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[41]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if ($summary_compliance[0]->ra9003_segregation_collected_contractor != '') { ?>
							            <?php if ($compliance_array[41]['remarks'] != '') { echo $compliance_array[41]['remarks'] . '<br>'; } ?>

							            <strong>Amount of recyclables per quarter: </strong><br>
							            <?php echo $summary_compliance[0]->ra9003_segregation_collected_contractor; ?><br>

							          <?php } else { ?>
							            <?php if ($compliance_array[41]['remarks'] != '') { echo $compliance_array[41]['remarks'] . '<br>'; } ?>

							            <strong>Amount of recyclables per quarter: </strong><br>
							            <span>&nbsp;</span>
							          <?php } ?>
											</td>
										</tr>

										<tr>
											<td>With composting facility (if applicable)</td>
											<td>
												<?php
													if ($compliance_array[42]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[42]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[42]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if ($summary_compliance[0]->ra9003_segregation_facility_amount != '') { ?>
							            <?php if ($compliance_array[42]['remarks'] != '') { echo $compliance_array[42]['remarks'] . '<br>'; } ?>

							            <strong>Amount of compostable per quarter: </strong><br>
							            <?php echo $summary_compliance[0]->ra9003_segregation_facility_amount; ?><br>

							          <?php } else { ?>
							            <?php if ($compliance_array[42]['remarks'] != '') { echo $compliance_array[42]['remarks'] . '<br>'; } ?>

							            <strong>Amount of compostable per quarter: </strong><br>
							            <span>&nbsp;</span>
							          <?php } ?>
											</td>
										</tr>
									</tbody>
								</table>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: Solid Waste Disposal</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>Residuals are disposed to a SLF</td>
											<td>
												<?php
													if ($compliance_array[43]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[43]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[43]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if ($summary_compliance[0]->ra9003_segregation_collected != '') { ?>
							            <?php if ($compliance_array[43]['remarks'] != '') { echo $compliance_array[43]['remarks'] . '<br>'; } ?>

							            <strong>Amount of residuals generated per quarter: </strong><br>
							            <?php echo $summary_compliance[0]->ra9003_segregation_collected; ?><br>

							          <?php } else { ?>
							            <?php if ($compliance_array[43]['remarks'] != '') { echo $compliance_array[43]['remarks'] . '<br>'; } ?>

							            <strong>Amount of residuals generated per quarter: </strong><br>
							            <span>&nbsp;</span>
							          <?php } ?>
											</td>
										</tr>

										<tr>
											<td>With MOA/Agreement w/ LGU</td>
											<td>
												<?php
													if ($compliance_array[44]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[44]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[44]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[44]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>
							</div>

							<div class="col-sm-12 table-responsive">
								<h4>Applicable Law: <strong>Pollution Control</strong></h4>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: DAO 1992-26 or Revised Guidelines on PCO Accreditation</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>With valid PCO accreditation certificate</td>
											<td>
												<?php
													if ($compliance_array[45]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[45]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[45]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[45]['remarks']; ?></td>
										</tr>

										<tr>
											<td>Managing head w/ 8 hrs training certification</td>
											<td>
												<?php
													if ($compliance_array[46]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[46]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[46]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[46]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>
							</div>

							<div class="col-sm-12 table-responsive">
								<h4>Applicable Law: <strong>Self-Monitoring</strong></h4>

								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr class="headings">
											<th colspan="3">Citation: DAO 2003-27</th>
										</tr>

										<tr class="headings">
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>

									<tbody>
										<tr>
											<td>Complete and timely submission of SMRs (quarterly)</td>
											<td>
												<?php
													if ($compliance_array[47]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[47]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[47]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td>
												<?php if ($compliance_array[47]['compliant'] == 1) { ?>
							            <?php if ($compliance_array[47]['remarks'] != '') { echo $compliance_array[47]['remarks'] . '<br>'; } ?>
							            <strong>Last Submission: </strong><br>
							            <?php echo $summary_compliance[0]->smreport_quarter_lastsubmit; ?><br>

							          <?php } else if ($compliance_array[47]['compliant'] == 2) { ?>
							            <?php if ($compliance_array[47]['remarks'] != '') { echo $compliance_array[47]['remarks'] . '<br>'; } ?>
							            <strong>Failed Submission: </strong><br>
							            <?php $get_array =  $summary_compliance[0]->smreport_quarter_failedsubmit; ?>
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

										<tr>
											<td>Complete and timely submission of CMRs/CMVRs (semi-annually)</td>
											<td>
												<?php
													if ($compliance_array[48]['compliant'] == 1) {
														echo 'Yes';
													}

													if ($compliance_array[48]['compliant'] == 2) {
														echo 'No';
													}

													if ($compliance_array[48]['compliant'] == 0) {
														echo 'N/A';
													}
												?>
											</td>
											<td><?php echo $compliance_array[48]['remarks']; ?></td>
										</tr>
									</tbody>
								</table>
							</div>
						<?php } ?>

						<?php if(!empty($icir_sc)): ?>

							<h4> <strong>Summary of Compliance</strong> </h4>
							<?php foreach($icir_sc as $app_law => $citation): ?>
								<?php // echo "<pre>"; print_r($icir_sc); echo "</pre>"; ?>
								<div class="col-sm-12 table-responsive">
									<?php if($app_law == "PD 1586"): ?>
										<h4>Applicable Law: <strong><?=$app_law?></strong> </h4>
										<table class="table table-hover table-striped table-bordered jambo_table">
											<thead>
												<tr class="headings">
													<th>Citation</th>
													<th>Compliance Requirements</th>
													<th>Compliant</th>
													<th>Remarks</th>
												</tr>
											</thead>
											<tbody id="establishments-list">
												<?php foreach($citation as $key => $val): ?>
													<?php foreach($val as $item): ?>
														<tr>
															<td><?=$item['sc_citation_name'];?></td>
															<td><?=$item['sc_requirements_name'];?></td>
															<td><?=$item['compliant'];?></td>
															<td><?=$item['remarks']?></td>
														</tr>
													<?php endforeach;?>
												<?php endforeach; ?>
											</tbody>
										</table>
										<div class="ln_solid"></div>

									<?php elseif($app_law == ""): ?>
										<!-- ... -->

									<?php else: ?>
										<h4>Applicable Law: <strong><?=$app_law?></strong> </h4>
										<?php foreach($citation as $key => $val): ?>
											<?php // echo "<pre>"; print_r($citation); echo "</pre>"; ?>
											<table class="table table-hover table-striped table-bordered jambo_table">
												<thead>
													<tr>
														<th colspan="3">Citation: <?=$key?></th>
													</tr>
													<tr class="headings">
														<th>Compliance Requirements</th>
														<th>Compliant</th>
														<th>Remarks</th>
													</tr>
												</thead>
												<tbody id="establishments-list">
													<?php foreach($val as $item): ?>

														<tr>
															<td><?=$item['sc_requirements_name'];?></td>
															<td><?=$item['compliant'];?></td>
															<?php if($item['sc_requirements_name'] == "Registration as Hazardous Waste Generator" && $item['compliant'] == 'Yes'): ?>
																<?php
																	$remarks = $item['sc_condition']['ra6969_registration'];
																?>
																<?php
																	$amount_json = json_decode($item['sc_condition']['ra6969_amount'], true);
																?>
																<td>
																	<?=($item['remarks']) ? $item['remarks']."<br>" : '';?>
																	<?=($remarks) ? $remarks : '';?>
																	<?php if(is_array($amount_json)): ?>
																		<p>Amount of Hazwaste Generated per Quarter:</p>
																		<?php foreach ($amount_json as $list => $list_value): ?>
																			<?php foreach ($list_value as $all => $amount): ?>
																				<p><?=(is_array($amount)) ? '<strong>'.$amount['amount'].'</strong> of '.$amount['type'] : ''?></p>
																			<?php endforeach;?>
																		<?php endforeach;?>
																	<?php else: ?>
																	<?php endif; ?>
																</td>
																<!-- <td><?=($remarks) ? $remarks : '';?></td> -->
															<?php elseif($item['sc_requirements_name'] == "With temporary Hazwaste storage facility" && $item['compliant'] != 'N/A'): ?>

															<?php elseif($item['sc_requirements_name'] == "Valid Permit to Transport" && $item['compliant'] == 'Yes'): ?>
																<td>
																	<p><?=($item['sc_condition']['ra6969_permittransport_refno'])? '<strong>Reference Number: </strong> '.$item['sc_condition']['ra6969_permittransport_refno']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_name'] == "Valid Registration of Transporters and Treaters" && $item['compliant'] == 'Yes'): ?>
																<td>
																	<?=($item['remarks']) ? $item['remarks']."<br>" : '';?>
																	<p><?=($item['sc_condition']['ra6969_registrationtransport_name'])? '<strong>Name of Transporter: </strong> '.$item['sc_condition']['ra6969_registrationtransport_name']:'';?></p>
																	<p><?=($item['sc_condition']['ra6969_registrationtransport_refno'])? '<strong>Registration Number: </strong> '.$item['sc_condition']['ra6969_registrationtransport_refno']:'';?></p>

																	<p><?=($item['sc_condition']['ra6969_registrationtreaters_name'])? '<strong>Name of Treater: </strong> '.$item['sc_condition']['ra6969_registrationtreaters_name']:'';?></p>
																	<p><?=($item['sc_condition']['ra6969_registrationtreaters_refno'])? '<strong>Registration Number: </strong> '.$item['sc_condition']['ra6969_registrationtreaters_refno']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_name'] == "Compliance with Manifest System (Waste Transport Record)" && $item['compliant'] == 'Yes'): ?>
																<td>
																	<p><?=($item['sc_condition']['ra6969_manifestsystem_refno'])? '<strong>Reference Number: </strong> '.$item['sc_condition']['ra6969_manifestsystem_refno']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_name'] == "Valid/completed Certificate of Treatment(COT)" && $item['compliant'] == 'Yes'): ?>
																<td>
																	<p><?=($item['sc_condition']['ra6969_certtreament_refno'])? '<strong>Reference Number: </strong> '.$item['sc_condition']['ra6969_certtreament_refno']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_name'] == "Yearly RATA/ Quarterly CGA conducted (for sources w/CEMS)" && $item['compliant'] == 'Yes'): ?>
																<td>
																	<p><?=($item['sc_condition']['ra8749_cga_conducted'])? '<strong>RATA/Coms Audit/CGA: </strong> '.$item['sc_condition']['ra8749_cga_conducted']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_name'] == "With valid Discharge Permit" && $item['compliant'] == 'Yes'): ?>
																<td>
																	<p><?=($item['sc_condition']['ra9275_dischargepermit_point'])? '<strong>Point of Discharge: </strong> '.$item['sc_condition']['ra9275_dischargepermit_point']:'';?></p>
																	<p><?=($item['sc_condition']['ra9275_dischargepermit_volume'])? '<strong>Volume of Discharge: </strong> '.$item['sc_condition']['ra9275_dischargepermit_volume']:'';?></p>
																	<p><?=($item['sc_condition']['ra9275_dischargepermit_loading'])? '<strong>BOD Loading: </strong> '.$item['sc_condition']['ra9275_dischargepermit_loading']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_name'] == "With valid Discharge Permit" && $item['compliant'] == 'No'): ?>
																<td>
																	<p><?=($item['sc_condition']['ra9275_nodischargepermit'])? '<strong>Point of Discharge: </strong> '.$item['sc_condition']['ra9275_nodischargepermit']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_name'] == "Certificate of septage siphoning hauled by accredited service provider." && $item['compliant'] == 'Yes'): ?>
																<td>
																	<p><?=($item['sc_condition']['ra9275_septage_provider'])? '<strong>Service Provider: </strong> '.$item['sc_condition']['ra9275_septage_provider']:'';?></p>
																	<p><?=($item['sc_condition']['ra9275_septage_order'])? '<strong>Job Order: </strong> '.$item['sc_condition']['ra9275_septage_order']:'';?></p>
																	<p><?=($item['sc_condition']['ra9275_septage_date'])? '<strong>Date: </strong> '.$item['sc_condition']['ra9275_septage_date']:'';?></p>
																	<p><?=($item['sc_condition']['ra9275_septage_volume'])? '<strong>Volume: </strong> '.$item['sc_condition']['ra9275_septage_volume']:'';?></p>
																	<br>
																	<p><?=($item['sc_condition']['ra9275_watersupply_provided_wd'])? '<strong>'.$item['sc_condition']['ra9275_watersupply_provided_wd'].'</strong>':'';?></p>
																	<p><?=($item['sc_condition']['ra9275_watersupply_provided'])? '<strong>Water Supply provided by: </strong> '.$item['sc_condition']['ra9275_watersupply_provided']:'';?></p>
																	<p><?=($item['sc_condition']['ra9275_watersupply_consumption'])? '<strong>Water Consumption per month: </strong> '.$item['sc_condition']['ra9275_watersupply_consumption']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_name'] == "With MRF on site"): ?>
																<td>
																	<p><?=($item['sc_condition']['ra9003_segregation_amount'])? '<strong>Total Amount of SW generated per quarter: </strong> '.$item['sc_condition']['ra9003_segregation_amount']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_name'] == "Segragated solidwaste collected by LGU or Private Contractor"): ?>
																<td>
																	<p><?=($item['sc_condition']['ra9003_segregation_collected'])? '<strong>Amount of recyclables per quarter: </strong> '.$item['sc_condition']['ra9003_segregation_collected']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_name'] == "With composting facility (if applicable)"): ?>
																<td>
																	<p><?=($item['sc_condition']['ra9003_segregation_facility_amount'])? '<strong>Amount of compostable per quarter: </strong> '.$item['sc_condition']['ra9003_segregation_facility_amount']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_name'] == "Residuals are disposed to a SLF"): ?>
																<td>
																	<p><?=($item['sc_condition']['ra9003_disposal_amount'])? '<strong>Amount of compostable per quarter: </strong> '.$item['sc_condition']['ra9003_disposal_amount']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_id'] == "47" && $item['compliant'] == 'Yes'): ?>
																<td>
																	<p><?=($item['sc_condition']['smreport_quarter_lastsubmit'])? '<strong>Point of Discharge: </strong> '.$item['sc_condition']['smreport_quarter_lastsubmit']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_id'] == "47" && $item['compliant'] == 'No'): ?>
																<td>
																	<p><?=($item['sc_condition']['smreport_quarter_failedsubmit'])? '<strong>Point of Discharge: </strong> '.$item['sc_condition']['smreport_quarter_failedsubmit']:'';?></p>
																</td>
															<?php elseif($item['sc_requirements_id'] == "48)"): ?>
																<td>
																	<p><?=($item['sc_condition']['smreport_submission_semiannual'])? '<strong>Point of Discharge: </strong> '.$item['sc_condition']['smreport_submission_semiannual']:'';?></p>
																</td>
															<?php else: ?>
																<td><?=$item['remarks']?></td>
															<?php endif; ?>
														</tr>
													<?php endforeach;?>
												</tbody>
											</table>
										<?php endforeach; ?>
										<div class="ln_solid"></div>
										<!-- ... -->
									<?php endif; ?>
								</div>
							<?php endforeach; ?>

						<?php else: ?>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="x_panel" id="fo-info">
				<div class="x_title">
					<h2>Summary of Findings & Observations</h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<!-- <li><a class="close-link"><i class="fa fa-close"></i></a></li> -->
					</ul>
					<div class="clearfix"></div>
				</div>

				<div class="x_content fo-info">
					<div class="card summary">
						<?php if(!empty($form_poi)): ?>
							<?php // echo "<pre>"; print_r($form_poi); echo "</pre>"; ?>
							<h4> <strong>Summary Findings</strong> </h4>
							<?php foreach ($form_poi as $item): ?>
								<div class="form-group row">
									<label class="col-md-5 col-sm-12 col-xs-12 control-label">Environmental Impact Statement System:</label>
									<div class="col-md-7 col-sm-12 col-xs-12">
										<div class="form-group row">
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_impact[]" data-parsley-mincheck="2"
														<?=($item->fo_impact == 1)? 'checked="checked"':'';?> >
												</div> Compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_impact[]" data-parsley-mincheck="2"
														<?=($item->fo_impact == 2)? 'checked="checked"':'';?> >
												</div> Non-compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_impact[]" data-parsley-mincheck="2"
														<?=($item->fo_impact == 3)? 'checked="checked"':'';?> >
												</div> Not applicable
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<p class="text-center">
											<span><?=$item->fo_impact_details?></span>
										</p>
									</div>
								</div>
								<div class="ln_solid"></div>

								<div class="form-group row">
									<label class="col-md-5 col-sm-12 col-xs-12 control-label">Chemicals Management:</label>
									<div class="col-md-7 col-sm-12 col-xs-12">
										<div class="form-group row">
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_chemicals[]" data-parsley-mincheck="2"
														<?=($item->fo_chemicals == 1)? 'checked="checked"':'';?> >
												</div> Compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_chemicals[]" data-parsley-mincheck="2"
														<?=($item->fo_chemicals == 2)? 'checked="checked"':'';?> >
												</div> Non-compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_chemicals[]" data-parsley-mincheck="2"
														<?=($item->fo_chemicals == 3)? 'checked="checked"':'';?> >
												</div> Not applicable
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<p class="text-center">
											<span><?=$item->fo_chemicals_details?></span>
										</p>
									</div>
								</div>
								<div class="ln_solid"></div>

								<div class="form-group row">
									<label class="col-md-5 col-sm-12 col-xs-12 control-label">Hazardous Waste Management:</label>
									<div class="col-md-7 col-sm-12 col-xs-12">
										<div class="form-group row">
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_hazardous_waste[]" data-parsley-mincheck="2"
														<?=($item->fo_hazardous_waste == 1)? 'checked="checked"':'';?> >
												</div> Compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_hazardous_waste[]" data-parsley-mincheck="2"
														<?=($item->fo_hazardous_waste == 2)? 'checked="checked"':'';?> >
												</div> Non-compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_hazardous_waste[]" data-parsley-mincheck="2"
														<?=($item->fo_hazardous_waste == 3)? 'checked="checked"':'';?> >
												</div> Not applicable
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<p class="text-center">
											<span><?=$item->fo_hazardous_waste_details?></span>
										</p>
									</div>
								</div>
								<div class="ln_solid"></div>

								<div class="form-group row">
									<label class="col-md-5 col-sm-12 col-xs-12 control-label">Air Quality Management:</label>
									<div class="col-md-7 col-sm-12 col-xs-12">
										<div class="form-group row">
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_air_quality[]" data-parsley-mincheck="2"
														<?=($item->fo_air_quality == 1)? 'checked="checked"':'';?> >
												</div> Compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_air_quality[]" data-parsley-mincheck="2"
														<?=($item->fo_air_quality == 2)? 'checked="checked"':'';?> >
												</div> Non-compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_air_quality[]" data-parsley-mincheck="2"
														<?=($item->fo_air_quality == 3)? 'checked="checked"':'';?> >
												</div> Not applicable
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<p class="text-center">
											<span><?=$item->fo_air_quality_details?></span>
										</p>
									</div>
								</div>
								<div class="ln_solid"></div>

								<div class="form-group row">
									<label class="col-md-5 col-sm-12 col-xs-12 control-label">Water Quality Management:</label>
									<div class="col-md-7 col-sm-12 col-xs-12">
										<div class="form-group row">
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_water_quality[]" data-parsley-mincheck="2"
														<?=($item->fo_water_quality == 1)? 'checked="checked"':'';?> >
												</div> Compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_water_quality[]" data-parsley-mincheck="2"
														<?=($item->fo_water_quality == 2)? 'checked="checked"':'';?> >
												</div> Non-compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_water_quality[]" data-parsley-mincheck="2"
														<?=($item->fo_water_quality == 3)? 'checked="checked"':'';?> >
												</div> Not applicable
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<p class="text-center">
											<span><?=$item->fo_water_quality_details?></span>
										</p>
									</div>
								</div>
								<div class="ln_solid"></div>

								<div class="form-group row">
									<label class="col-md-5 col-sm-12 col-xs-12 control-label">Solid Waste Management:</label>
									<div class="col-md-7 col-sm-12 col-xs-12">
										<div class="form-group row">
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_solid_waste[]" data-parsley-mincheck="2"
														<?=($item->fo_solid_waste == 1)? 'checked="checked"':'';?> >
												</div> Compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_solid_waste[]" data-parsley-mincheck="2"
														<?=($item->fo_solid_waste == 2)? 'checked="checked"':'';?> >
												</div> Non-compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_solid_waste[]" data-parsley-mincheck="2"
														<?=($item->fo_solid_waste == 3)? 'checked="checked"':'';?> >
												</div> Not applicable
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<p class="text-center">
											<span><?=$item->fo_solid_waste_details?></span>
										</p>
									</div>
								</div>
								<div class="ln_solid"></div>

								<div class="form-group row">
									<label class="col-md-5 col-sm-12 col-xs-12 control-label">Commitment/s from previous Technical Conference:</label>
									<div class="col-md-7 col-sm-12 col-xs-12">
										<div class="form-group row">
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_commitment[]" data-parsley-mincheck="2"
														<?=($item->fo_commitment == 1)? 'checked="checked"':'';?> >
												</div> Compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_commitment[]" data-parsley-mincheck="2"
														<?=($item->fo_commitment == 2)? 'checked="checked"':'';?> >
												</div> Non-compliant
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<div class="icheckbox_flat-green">
													<input type="checkbox" class="flat" id="" name="fo_commitment[]" data-parsley-mincheck="2"
														<?=($item->fo_commitment == 3)? 'checked="checked"':'';?> >
												</div> Not applicable
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<p class="text-center">
											<span><?=$item->fo_commitment_details?></span>
										</p>
									</div>
								</div>
								<div class="ln_solid"></div>

							<?php endforeach; ?>
							<div class="ln_solid"></div>
						<?php else: ?>
						<?php endif; ?>

						<div class="ln_solid"></div>
					</div>

					<div class="card photos">
						<?php if(!empty($attachements)): ?>
							<h4> <strong>Pictures taken during Inspection</strong> </h4>
							<?php foreach ($attachements as $item): ?>
								<div class="form-group row">
									<div class="col-md-12 col-sm-12 col-xs-12">
										<div class="container-fluid attachment_img px-10">
											<?php if(!empty($item['image_path']) && $item['image_path'] != 'path_here' ): ?>
												<img class="img-responsive" src="<?=$item['image_path']?>" alt="Inspection Images">
											<?php else: ?>
											<?php endif; ?>
											<div class="attachment_desc center">
												<h4><?=$item['description']?></h4>
												<p><strong>Longitude:</strong> <?=$item['longitude']?></p>
												<p><strong>Latitude:</strong> <?=$item['latitude']?></p>
											</div>
										</div>
									</div>
								</div>
								<div class="ln_solid"></div>
							<?php endforeach; ?>
						<?php else: ?>
							<?php // echo "<pre>"; print_r($item); echo "</pre>"; ?>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="x_panel" id="remarks-info">
				<div class="x_title">
					<h2>Remarks and Recommendations</h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<!-- <li><a class="close-link"><i class="fa fa-close"></i></a></li> -->
					</ul>
					<div class="clearfix"></div>
				</div>

				<div class="x_content remarks-info">
					<div class="card remarks">

						<?php // echo "<pre>"; print_r($form_poi); echo "</pre>"; ?>
						<?php if(!empty($form_poi)): ?>
							<h4> <strong>Remarks</strong> </h4>
							<?php foreach ($form_poi as $item): ?>
								<div class="form-group row">
									<div class="col-md-12 col-sm-12 col-xs-12">
										<ul>
											<?php
											$remarks_arr = json_decode($item->remarks);
											foreach ($remarks_arr as $rem) {
												echo "<li>".$rem->remarksInput."</li>";
											}
											?>
										</ul>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12 col-sm-12 col-xs-12">
										<ul class="to_do">
											<li>
												<p>
													<input type="checkbox" class="flat" <?=($item->refusal_entry == 1)? 'checked="checked"':'';?>> Refusal of Entry
												</p>
											</li>
										</ul>
									</div>
								</div>
								<div class="ln_solid"></div>
							<?php endforeach; ?>
						<?php else: ?>
						<?php endif; ?>
					</div>

					<div class="card recommendations">
						<?php if(!empty($form_poi)): ?>
							<h4> <strong>Recommendations</strong> </h4>
							<?php foreach ($form_poi as $item): ?>
								<div class="form-group row">
									<div class="col-md-12 col-sm-12 col-xs-12">
										<ul>
										<?php
											$recommendation_arr = json_decode($item->recommendations);
											if(!$recommendation_arr) {
												$recommendation_arr = explode(", ", str_replace(']','',str_replace('[','',$item->recommendations)));
											}
											foreach ($recommendation_arr as $list => $rec) {
												echo "<li>".$rec."</li>";
											}
										?>
										</ul>
									</div>
								</div>
								<div class="ln_solid"></div>
							<?php endforeach; ?>
						<?php else: ?>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<?php
			if($position_name == 'Inspector') { ?>
			<div class="x_panel" id="additional-info">
				<div class="x_title">
					<h2>Additional Form Data</h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<!-- <li><a class="close-link"><i class="fa fa-close"></i></a></li> -->
					</ul>
					<div class="clearfix"></div>
				</div>

				<div class="x_content additional-info">

					<div class="card assign-ins">
						<?php if(!empty($form_details)): ?>
							<form class="form-horizontal form-label-left" action="{base_url}establishments/additional_formdata"
								  method="post" enctype="multipart/form-data">

								<div class="form-group row">
									<label class="col-form-label col-md-3 col-sm-3">Inspector:</label>
									<div class="col-md-9 col-sm-9">
										<input type="text" class="form-control" name="inspector_name" readonly
											value="<?=$form_inspector['name_extension'].' '.$form_inspector['firstname'].' '.$form_inspector['middlename_initial'].'. '.$form_inspector['lastname'].' '.$form_inspector['suffix']?>">
										<div class="messages"></div>
									</div>
								</div>

								<div class="form-group row">
									<label class="col-form-label col-md-3 col-sm-3">Co-Inspector:</label>
									<div class="col-md-9 col-sm-9">
										<select class="form-control select optional" name="co_inspector" id="co_inspector" onchange="setInspector(this.value)">
											<option disabled value="" selected>
											<?=$form_inspector2['name_extension'].' '.$form_inspector2['firstname'].' '.$form_inspector2['middlename_initial'].'. '.$form_inspector2['lastname'].' '.$form_inspector2['suffix']?>
											</option>
											<?php foreach ($all_inspectors as $key => $val ) : ?>
												<option value="<?=$val->user_id?>"><?=$val->name_extension.' '.$val->firstname.' '.$val->middlename_initial.'. '.$val->lastname.' '.$val->suffix?></option>
											<?php endforeach ?>
										</select>
									</div>
								</div>

								<!-- <div class="form-group row">
									<label class="col-form-label col-md-3 col-sm-3">External Link:</label>
									<div class="col-md-9 col-sm-9">
										<input type="text" class="form-control" name="external_link" value="<?//=$form_details['external_link']?>">
										<div class="messages"></div>
									</div>
								</div> -->
								<div class="form-group">
									<label class="control-label col-md-3 col-sm-3 col-xs-12">QR Code:</label>
									<div class="col-md-9 col-sm-9 col-xs-12">
										<input type="file" class="form-control" name="external_link">
										<!-- <span class="form_comment"> *Allow gif ,jpg, png || Photo : 490*270 <br /> </span> -->
										<div class="messages <?=($this->session->flashdata('success_response'))?'success':'error'?>">
											<?=($this->session->flashdata('success_response')) ? $this->session->flashdata('success_response') : $this->session->flashdata('error_response');?>
										</div>
									</div>
								</div>
								<?php if(!empty($form_details['external_link'])): ?>
									<div class="form-group">
										<label class="col-form-label col-md-3 col-sm-3"></label>
										<div class="col-md-9 col-sm-9">
											<img src="{base_url}qr-images/<?=$form_details['external_link']?>" alt="qr-images">
										</div>
									</div>
								<?php else: ?>
								<?php endif; ?>

								<div class="form-group row">
									<label class="col-form-label col-md-3 col-sm-3"></label>
									<div class="col-md-9 col-sm-9">
										<div class="ln_solid"></div>
									</div>
								</div>

								<div class="form-group row">
									<label class="col-form-label col-form-label col-md-3 col-sm-3">Additonal Links</label>
									<div class="col-md-9 col-sm-9">
										<a class="btn-additional-link-add">Add Item</a>
									</div>
								</div>

								<div class="additional-links-wrapper">
									<?php if (!empty($form_details['additional_links'])) { ?>
										<?php $additional_links_array = json_decode($form_details['additional_links'], true); ?>

										<?php foreach ($additional_links_array as $value) { ?>
											<div class="form-group">
												<label class="col-form-label col-md-3 col-sm-3"></label>

												<div class="col-md-8 col-sm-8 col-xs-12">
													<input type="text" class="form-control" name="additional_links[]" value="<?php echo $value; ?>">
												</div>

												<div class="col-md-1 col-sm-1 col-xs-12">
													<a class="btn-additional-link-remove">Remove</a>
												</div>
											</div>
										<?php } ?>
									<?php } ?>
								</div>

								<div class="form-group row">
									<label class="col-form-label col-md-3 col-sm-3"></label>
									<div class="col-md-9 col-sm-9">
										<input type="text" name="est_id" value="<?=$this->uri->segment(3)?>" hidden>
										<input type="text" name="user_id" value="<?=$user_id?>" hidden>
										<input type="text" name="form_type" value="<?=$this->uri->segment(2)?>" hidden>

										<div class="ln_solid"></div>
										<button type="submit" class="btn btn-lg btn-success">Submit Form</button>
									</div>
								</div>
							</form>

						<?php else: ?>
						<?php endif; ?>
					</div>
				</div>
			</div>

		<?php } ?>
		</div>

	<!-- RIGHT -->
		<div class="col-md-4 col-sm-12 col-xs-12">
			<div class="x_panel" id="logs-info">
				<div class="x_title">
					<h2>Logs</h2>
					<div class="clearfix"></div>
				</div>
				<div class="x_content logs-info">
					<div class="card logs">
						<?php // echo "<pre>"; print_r($logs); echo "</pre>"; ?>
						<?php if(!empty($logs)): // if(is_array($logs) || is_object($logs)): ?>
							<ul class="timeline">
								<?php foreach ($logs as $key => $val): ?>
									<li>
										<!-- PENDING | APPROVED | DECLINED -->
										<p class="m-0 status-<?=$val['status'];?>">
											<strong><?=$val['status'];?></strong>
										</p>
										<!-- $val['user'] -->
										<p class="m-0">Reviewed <?=(isset($val['fullname']))? 'by: '.$val['fullname']:'';?> on
											<?php
												$date = strtotime($val['date']);
												$default_date = strtotime('2000-00-00 00:00:00');
												echo ($date != $default_date) ? date('M d, Y', $date) : date('M d, Y', $default_date);
											?>
										</p>
										<p class="m-0">Remarks: <?= $val['comment'] ?></p>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php else: ?>
							<?php // echo "<pre>"; print_r($logs); echo "</pre>"; ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>






<!-- Approval modal -->
<div class="modal fade" id="formApproval" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<h4 class="modal-title" id="exampleModalCenterTitle">Update Status</h4>
			</div>
			<div class="modal-body">
				<form id="eshFormApproval" class="form-horizontal form-label-left" method="POST" enctype="multipart/form-data"
					  action="{base_url}establishments/approval">
					<div class="form-group">
						<div class="col-12">
							<label class="control-label">Status:</label>
							<select class="form-control" name="approval_status" id="form_approval_status">
								<option disabled value="" selected>Select Status</option>
								<option value="pending">Pending</option>
								<option value="approved">Approved</option>
								<option value="returned">Returned</option>
							</select>
							<div class="messages"></div>
						</div>
					</div>
					<div class="form-group">
						<div class="col-12">
							<label class="control-label">Remarks:</label>
							<textarea type="text" class="form-control" name="approval_comments" id="form_approval_comments" rows="5" required></textarea>
							<div class="messages"></div>
						</div>
					</div>
					<input type="text" name="user_id" value="<?=$user_id?>" hidden>
					<input type="text" name="form_type" value="<?=$this->uri->segment(2)?>" hidden>
					<input type="text" name="est_id" value="<?=$this->uri->segment(3)?>" hidden>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary">Save</button>
			</div>

			</form>
		</div>
	</div>
</div>
<!-- end.Approval modal -->
