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

// $status = 'Pending';
// $approval = '';

?>


<div class="right_col" role="main" id="{pageId}">
	<div class="row">

	<!-- LEFT -->
		<div class="col-md-8 col-sm-12 col-xs-12">
			<?php if($this->session->userdata('user_position_name') != 'Inspector'): ?>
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
										<span class="badge badge-status"><?=$form_status['status']?></span>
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
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Name of Contact Person: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->poi_ncp?>" readonly>
										<div class="messages"></div>
									</div>
								</div>

								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Position/Designation: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->poi_position?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
									
								<div class="ln_solid"></div>

								<ul class="list-group">
									<li class="list-group-item">
										<div class="icheckbox_flat-green">
											<input type="checkbox" class="flat" id="" name="poi_verify_accuracy[]" data-parsley-mincheck="2"
												<?=($item->poi_verify_accuracy == 1)? 'checked="checked"':''?> >
										</div> Verify accuracy of information submitted by the establishment pertaining to new permit applications, renewals, or modification.
										
										<div class="ln_solid"></div>
										<div class="poi_verify_accuracy" style="display:block">
											<ul class="list-group">
												<li class="list-group-item">
													<div class="form-group row">
														<div class="col-md-3 control-label text-center">
															<span><?=$item->poi_verify_pmpin_app_status?></span>
														</div>
														<div class="col-md-9">
															<div class="icheckbox_flat-green">
																<input type="checkbox" class="flat" id="" name="poi[]" data-parsley-mincheck="2"
																	<?=($item->poi_verify_pmpin_app == 1)? 'checked="checked"':''?> >
															</div> PMPIN Application
														</div>
													</div>
												</li>
												<li class="list-group-item">
													<div class="form-group row">
														<div class="col-md-3 control-label text-center">
															<span><?=$item->poi_verify_waste_id_reg_status?></span>
														</div>
														<div class="col-md-9">
															<div class="icheckbox_flat-green">
																<input type="checkbox" class="flat" id="" name="poi_verify_dis_permit[]" data-parsley-mincheck="2"
																	<?=($item->poi_verify_waste_id_reg == 1)? 'checked="checked"':''?> >
															</div> Hazardous Waste ID Registration
														</div>
													</div>
												</li>
												<li class="list-group-item">
													<div class="form-group row">
														<div class="col-md-3 control-label text-center">
															<span><?=$item->poi_verify_waste_transport_reg_status?></span>
														</div>
														<div class="col-md-9">
															<div class="icheckbox_flat-green">
																<input type="checkbox" class="flat" id="" name="poi_verify_pmpin_app[]" data-parsley-mincheck="2"
																	<?=($item->poi_verify_waste_transport_reg == 1)? 'checked="checked"':''?> >
															</div> Hazardous Waste Transporter Registration
														</div>
													</div>
												</li>
												<li class="list-group-item">
													<div class="form-group row">
														<div class="col-md-3 control-label text-center">
															<span><?=$item->poi_verify_waste_tsd_reg_status?></span>
														</div>
														<div class="col-md-9">
															<div class="icheckbox_flat-green">
																<input type="checkbox" class="flat" id="" name="poi_verify_waste_id_reg[]" data-parsley-mincheck="2"
																	<?=($item->poi_verify_waste_tsd_reg == 1)? 'checked="checked"':''?> >
															</div> Hazardous waste TSD Registration
														</div>
													</div>
												</li>
												<li class="list-group-item">
													<div class="form-group row">
														<div class="col-md-3 control-label text-center">
															<span><?=$item->poi_verify_operate_status?></span>
														</div>
														<div class="col-md-9">
															<div class="icheckbox_flat-green">
																<input type="checkbox" class="flat" id="" name="poi_verify_waste_transport_reg[]" data-parsley-mincheck="2"
																	<?=($item->poi_verify_operate == 1)? 'checked="checked"':''?> >
															</div> Permit to Operate Air Pollution Control Installation
														</div>
													</div>
												</li>
												<li class="list-group-item">
													<div class="form-group row">
														<div class="col-md-3 control-label text-center">
															<span><?=$item->poi_verify_dis_permit_status?></span>
														</div>
														<div class="col-md-9">
															<div class="icheckbox_flat-green">
																<input type="checkbox" class="flat" id="" name="poi_verify_waste_tsd_reg[]" data-parsley-mincheck="2"
																	<?=($item->poi_verify_dis_permit == 1)? 'checked="checked"':''?> >
															</div> Discharge Permit
														</div>
													</div>
												</li>
												<li class="list-group-item">
													<div class="form-group row">
														<div class="col-md-3 control-label text-center">
															<span><?=$item->poi_verify_others_status?></span>
														</div>
														<div class="col-md-9">
															<div class="icheckbox_flat-green">
																<input type="checkbox" class="flat" id="" name="poi_verify_others[]" data-parsley-mincheck="2"
																	<?=($item->poi_verify_others == 1)? 'checked="checked"':''?> >
															</div> Others: <?=$item->poi_verify_others_name?>
														</div>
													</div>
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
												<td><?=$item->law?></td>
												<td><?=$item->permits?></td>
												<td><?=$item->permit_name?></td>
												<td><?=(isset($item->date_issue))?date('M d, Y', strtotime($item->date_issue)):'';?></td>
												<td><?=(isset($item->expiry_date))?date('M d, Y', strtotime($item->expiry_date)):'';?></td>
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
						<?php if(!empty($water_sources) || !empty($wastewater_sources)): ?>
							<h4> <strong>Water Supply And Wastewater Generation</strong> </h4>
							<div class="col-sm-12 table-responsive">
								<table id="survey-report-table" class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr>
											<th colspan="4"> Water Sources </th>
										</tr>
										<tr>
											<th>Sources of Water Supply</th>
											<th>Daily (m&sup3;/day)</th>
											<th>Annual (m&sup3;/year)</th>
											<th>Specify if Others</th>
										</tr>
									</thead>
									<tbody id="establishments-list">
										<?php foreach ($water_sources as $key => $val): ?>
										<?php // echo "<pre>"; print_r($val); echo "</pre>"; ?>
											<tr>
												<td><?=(!empty($val['sources'])) ? $val['sources'] : '-';?></td>
												<td><?=(!empty($val['daily'])) ? $val['daily'] : '-';?></td>
												<td><?=(!empty($val['annual'])) ? $val['annual'] : '-';?></td>
												<td><?=(!empty($val['others'])) ? $val['others'] : '-';?></td>
											</tr>
										<?php endforeach;?>
									</tbody>
								</table>
							</div>
							
							<div class="col-sm-12 table-responsive">
								<table id="survey-report-table" class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr>
											<th colspan="4"> Wastewater Sources </th>
										</tr>
										<tr>
											<th>Water Use / Sources of Wastewater</th>
											<th>Consumed (m&sup3;/day)</th>
											<th>Generated (m&sup3;/year)</th>
											<th>Specify if Others</th>
										</tr>
									</thead>
									<tbody id="establishments-list">
										<?php foreach ($wastewater_sources as $key => $val): ?>
										<?php // echo "<pre>"; print_r($val); echo "</pre>"; ?>
											<tr>
												<td><?=(!empty($val['sources']))? $val['sources'] : '-';?></td>
												<td><?=(!empty($val['consumed']))? $val['consumed'] : '-';?></td>
												<td><?=(!empty($val['generated']))? $val['generated'] : '-';?></td>
												<td><?=(!empty($val['others']))? $val['others'] : '-';?></td>
											</tr>
										<?php endforeach;?>
									</tbody>
								</table>
							</div>
							
							<div class="col-sm-12 table-responsive">
								<table id="survey-report-table" class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr>
											<th colspan="8"> Quality of Abstracted Water </th>
										</tr>
										<tr>
											<th>Sources of Water Supply</th>
											<th>BOD / COD</th>
											<th>TSS</th>
											<th>AVFP</th>
											<th colspan='3'>Heavy Metals</th>
											<th>Specify if Others</th>
										</tr>
									</thead>
									<tbody id="establishments-list">
										<?php foreach ($quality_abstracted as $key => $val): ?>
										<?php // echo "<pre>"; print_r($val); echo "</pre>"; ?>
											<tr>
												<td><?=(!empty($val['sources']))? $val['sources'] : '-';?></td>
												<td><?=(!empty($val['bod_cod']))? $val['bod_cod'] : '-';?></td>
												<td><?=(!empty($val['tss']))? $val['tss'] : '-';?></td>
												<td><?=(!empty($val['avfp']))? $val['avfp'] : '-';?></td>
												<td><?=(!empty($val['heavy_metals1']))? $val['heavy_metals1'] : '-';?></td>
												<td><?=(!empty($val['heavy_metals2']))? $val['heavy_metals2'] : '-';?></td>
												<td><?=(!empty($val['heavy_metals3']))? $val['heavy_metals3'] : '-';?></td>
												<td><?=(!empty($val['others']))? $val['others'] : '-';?></td>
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
						<?php if(!empty($form_poi)): ?>
							<?php foreach ($form_poi as $item): ?>
								<?php // echo "<pre>"; print_r($item); echo "</pre>"; ?>
								<div class="form-group row">
									<label class="col-md-9 col-sm-12 col-xs-12 control-label">Does the establishment have a Wastewater Treatment Plan (WWTP)? </label>
									<div class="col-md-3 col-sm-12 col-xs-12">
										<div class="icheckbox_flat-green">
											<input type="checkbox" class="flat" id="" name="poi[]" data-parsley-mincheck="2"
											<?=($item->have_wwtp == 1)? 'checked="checked"':''?> >
										</div> Yes
										<div class="icheckbox_flat-green">
											<input type="checkbox" class="flat" id="" name="poi[]" data-parsley-mincheck="2"
											<?=($item->have_wwtp == 0)? 'checked="checked"':''?> >
										</div> No
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Type of WWTP: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->wwtp_type?>" readonly>
										<div class="messages"></div>
									</div>
								</div>

								<div class="ln_solid"></div>

								<h4> <strong>WWTP Detail</strong> </h4>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Date Installed: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->wwtp_installed_date?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Design Capacity: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->wwtp_capacity?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Cost of WWTP (Php): </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->wwtp_cost?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Annual Maintenance Cost (PHP/Year): </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->wwtp_annual_cost?>" readonly>
										<div class="messages"></div>
									</div>
								</div>

								<?php foreach ($discharge_location as $key => $val): ?>
								<?php // echo "<pre>"; print_r($discharge_location); echo "</pre>"; ?>

								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Location of Discharge Point(s): </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$val['discharge_point']?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Receiving Water Body: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$val['receiving']?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Classification of Water Body: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$val['classification']?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<?php endforeach;?>

								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Flow Metering Device Used: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name"
											   value="<?=(isset($item->wwtp_device_used_others)) ? $item->wwtp_device_used_others:$item->wwtp_device_used;?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Flow Rate:</label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<div class="form-group row">
											<div class="col-md-4 col-sm-12 col-xs-12">
												<label class="control-label">Influent:</label>
												<input type="text" class="form-control" name="establishment_name" value="<?=$item->wwtp_fr_influent?>" readonly>
												<div class="messages"></div>
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<label class="control-label">Effluent:</label>
												<input type="text" class="form-control" name="establishment_name" value="<?=$item->wwtp_fr_effluent?>" readonly>
												<div class="messages"></div>
											</div>
											<div class="col-md-4 col-sm-12 col-xs-12">
												<label class="control-label">Others:</label>
												<input type="text" class="form-control" name="establishment_name" value="<?=$item->wwtp_fr_others?>" readonly>
												<div class="messages"></div>
											</div>
										</div>
									</div>
								</div>

								<div class="ln_solid"></div>
							<?php endforeach; ?>
						<?php else: ?>
						<?php endif; ?>

						<?php if(!empty($form_poi)): ?>
							<?php foreach ($form_poi as $item): ?>
								<h4> <strong>Components of the WWTP</strong> </h4>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Primary: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->components_primary?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Biological: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->components_biological?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Chemical: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->components_chemical?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Others: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->components_others?>" readonly>
										<div class="messages"></div>
									</div>
								</div>

								<div class="ln_solid"></div>

								<h4> <strong>Condition of the WWDP</strong> </h4>
								<div class="form-group row">
									<label class="col-md-8 col-sm-12 col-xs-12 control-label">What is the general condition of the WWTP during sampling? </label>
									<div class="col-md-4 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->wwtp_condition?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-8 col-sm-12 col-xs-12 control-label">Is the WWTP under construction or undergoing rehabilitation? </label>
									<div class="col-md-4 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->wwtp_under_construction?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-8 col-sm-12 col-xs-12 control-label">If the answer in No. 2 is Yes, has this been reported to EMB/LLDA? </label>
									<div class="col-md-4 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->condition_reported?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-8 col-sm-12 col-xs-12 control-label">Which system or units are under construction or being modified?</label>
									<div class="col-md-4 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->system_under_construction?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-8 col-sm-12 col-xs-12 control-label">Estimated date of completion</label>
									<div class="col-md-4 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->system_estimated_date?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-8 col-sm-12 col-xs-12 control-label">Treatment units utilized to treat wastewater</label>
									<div class="col-md-4 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->system_treatment?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								
								<div class="ln_solid"></div>

								<h4> <strong>Water Quality Field Data - Sampling Point No.1</strong> </h4>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Sampling Station: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->no1_sampling_station?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Sampling Time: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->no1_sampling_time?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Type of sample: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->no1_sample_type?>" readonly>
										<div class="messages"></div>
									</div>
								</div>

								<div class="ln_solid"></div>

								<div class="col-sm-12 table-responsive">
									<table id="result-analysis-table" class="table table-hover table-striped table-bordered jambo_table">
										<thead>
											<tr>
												<th colspan="8"> Results Analysis </th>
											</tr>
											<tr>
												<th>Parameter</th>
												<th>Value</th>
												<th>Unit</th>
												<th>DENR Effluent Standards</th>
												<th>Compliant</th>
												<th>Remarks</th>
											</tr>
										</thead>
										<tbody id="establishments-list">
											<?php foreach ($no1_result_analysis as $key => $val): ?>
											<?php // echo "<pre>"; print_r($val); echo "</pre>"; ?>
												<tr>
													<td><?=(!empty($val['parameter']))? $val['parameter'] : '-';?></td>
													<td><?=(!empty($val['value']))? $val['value'] : '-';?></td>
													<td><?=(!empty($val['unit']))? $val['unit'] : '-';?></td>
													<td><?=(!empty($val['effluent_standards']))? $val['effluent_standards'] : '-';?></td>
													<td><?=(!empty($val['compliant']))? $val['compliant'] : '-';?></td>
													<td><?=(!empty($val['remarks']))? $val['remarks'] : '-';?></td>
												</tr>
											<?php endforeach;?>
										</tbody>
									</table>

									<div class="ln_solid"></div>
								</div>

								<h4> <strong>Water Quality Field Data - Sampling Point No.2</strong> </h4>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Sampling Station: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->no2_sampling_station?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Sampling Time: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->no2_sampling_time?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Type of sample: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->no2_sample_type?>" readonly>
										<div class="messages"></div>
									</div>
								</div>

								<div class="ln_solid"></div>

								<div class="col-sm-12 table-responsive">
									<table id="result-analysis-table" class="table table-hover table-striped table-bordered jambo_table">
										<thead>
											<tr>
												<th colspan="8"> Results Analysis </th>
											</tr>
											<tr>
												<th>Parameter</th>
												<th>Value</th>
												<th>Unit</th>
												<th>DENR Effluent Standards</th>
												<th>Compliant</th>
												<th>Remarks</th>
											</tr>
										</thead>
										<tbody id="establishments-list">
											<?php foreach ($no2_result_analysis as $key => $val): ?>
											<?php // echo "<pre>"; print_r($val); echo "</pre>"; ?>
												<tr>
													<td><?=(!empty($val['parameter']))? $val['parameter'] : '-';?></td>
													<td><?=(!empty($val['value']))? $val['value'] : '-';?></td>
													<td><?=(!empty($val['unit']))? $val['unit'] : '-';?></td>
													<td><?=(!empty($val['effluent_standards']))? $val['effluent_standards'] : '-';?></td>
													<td><?=(!empty($val['compliant']))? $val['compliant'] : '-';?></td>
													<td><?=(!empty($val['remarks']))? $val['remarks'] : '-';?></td>
												</tr>
											<?php endforeach;?>
										</tbody>
									</table>

									<div class="ln_solid"></div>
								</div>

								<h4> <strong>Information Summary of the previous or recent inspection/sampling</strong> </h4>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Date of Sampling: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->info_date_sampling?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Sampling Station: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->info_sampling_station?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Sampling Time: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->info_sampling_time?>" readonly>
										<div class="messages"></div>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-md-4 col-sm-12 col-xs-12 control-label">Type of sample: </label>
									<div class="col-md-8 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="establishment_name" value="<?=$item->info_sample_type?>" readonly>
										<div class="messages"></div>
									</div>
								</div>

								<div class="ln_solid"></div>

								<div class="col-sm-12 table-responsive">
									<table id="result-analysis-table" class="table table-hover table-striped table-bordered jambo_table">
										<thead>
											<tr>
												<th colspan="8"> Results Analysis </th>
											</tr>
											<tr>
												<th>Parameter</th>
												<th>Value</th>
												<th>Unit</th>
												<th>DENR Effluent Standards</th>
												<th>Compliant</th>
												<th>Remarks</th>
											</tr>
										</thead>
										<tbody id="establishments-list">
											<?php foreach ($info_result_analysis as $key => $val): ?>
											<?php // echo "<pre>"; print_r($val); echo "</pre>"; ?>
												<tr>
													<td><?=(!empty($val['parameter']))? $val['parameter'] : '-';?></td>
													<td><?=(!empty($val['value']))? $val['value'] : '-';?></td>
													<td><?=(!empty($val['unit']))? $val['unit'] : '-';?></td>
													<td><?=(!empty($val['effluent_standards']))? $val['effluent_standards'] : '-';?></td>
													<td><?=(!empty($val['compliant']))? $val['compliant'] : '-';?></td>
													<td><?=(!empty($val['remarks']))? $val['remarks'] : '-';?></td>
												</tr>
											<?php endforeach;?>
										</tbody>
									</table>

									<div class="ln_solid"></div>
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
						<?php if(!empty($summary_findings)): ?>
							<h4> <strong>Summary Findings</strong> </h4>
							<div class="col-sm-12 table-responsive">
								<table class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr>
											<th>Legal Reference</th>
											<th>Compliance Requirements</th>
											<th>Compliant</th>
											<th>Remarks</th>
										</tr>
									</thead>
									<tbody id="establishments-list">
										<?php // echo "<pre>"; print_r($summary_findings); echo "</pre>"; ?>
										<?php foreach ($summary_findings as $item): ?>
											<tr>
												<td><?=$item['legal_reference']?></td>
												<td><?=$item['requirements']?></td>
												<td>
													<?php
														if($item['compliant']=='2'){ echo "Yes"; }
														elseif($item['compliant']=='1'){ echo "No "; }
														else{ echo "";}
													?>
												</td>
												<td><?=$item['remarks']?></td>
											</tr>
										<?php endforeach;?>
									</tbody>
								</table>

								<div class="ln_solid"></div>
							</div>
						<?php else: ?>
						<?php endif; ?>
					</div>

					<div class="card observation">
						<?php if(!empty($form_poi)): ?>
							<h4> <strong>Other Observations</strong> </h4>
							<?php foreach ($form_poi as $item): ?>
								<?php // echo "<pre>"; print_r($form_details); echo "</pre>"; ?>
								<div class="form-group row">
									<div class="col-md-12 col-sm-12 col-xs-12">
										<span><?=$item->other_observations?></span>
									</div>
								</div>
							<?php endforeach; ?>
							<div class="ln_solid"></div>
						<?php else: ?>
						<?php endif; ?>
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
						<?php if(!empty($form_poi)): ?>
							<h4> <strong>Remarks</strong> </h4>
							<?php foreach ($form_poi as $item): ?>
								<div class="form-group row">
									<div class="col-md-12 col-sm-12 col-xs-12">
										<span><?=$item->remarks?></span>
										<div class="messages"></div>
									</div>
								</div>
							<?php endforeach; ?>
							<div class="ln_solid"></div>
						<?php else: ?>
						<?php endif; ?>
					</div>

					<div class="card docs">
						<?php if(!empty($form_poi)): ?>
							<h4> <strong>List of Documents Reviewed</strong> </h4>
							<?php foreach ($form_poi as $item): ?>
								<div class="form-group row">
									<div class="col-md-12 col-sm-12 col-xs-12">
										<span><?=$item->documents_reviewed?></span>
										<div class="messages"></div>
									</div>
								</div>
							<?php endforeach; ?>
							<div class="ln_solid"></div>
						<?php else: ?>
						<?php endif; ?>
					</div>
				</div>
			</div>

			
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
										<p class="m-0 text-<?=($val['status'] != 'approved')? 'danger':'approved';?>">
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
							<textarea type="text" class="form-control" name="approval_comments" id="form_approval_comments" rows="5"></textarea>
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