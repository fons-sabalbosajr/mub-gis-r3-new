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

// echo "<pre>";
// print_r($form_inspector);
// exit();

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

			<div class="x_panel" id="survey-info">
				<div class="x_title">
					<h2>Survey Report</h2>
					<ul class="nav navbar-right panel_toolbox">
						<li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
						<!-- <li><a class="close-link"><i class="fa fa-close"></i></a></li> -->
					</ul>
					<div class="clearfix"></div>
				</div>

				<div class="x_content survey-info">
					<div class="card survey">
						<?php if(!empty($form_details)): ?>
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Capitalization:</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['capitalization']?>" readonly>
									<div class="messages"></div>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Authorized:</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['authorized']?>" readonly>
									<div class="messages"></div>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Paid Up:</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['paid_up']?>" readonly>
									<div class="messages"></div>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Plant Operation (Average):</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<div class="form-group row">
										<div class="col-md-6 col-sm-12 col-xs-12">
											<label class="control-label">Hours / Day:</label>
											<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['po_average_hrs_day']?>" readonly>
											<div class="messages"></div>
										</div>
										<div class="col-md-6 col-sm-12 col-xs-12">
											<label class="control-label">Days / Week:</label>
											<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['po_average_days_week']?>" readonly>
											<div class="messages"></div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Plant Operation (Maximum):</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<div class="form-group row">
										<div class="col-md-6 col-sm-12 col-xs-12">
											<label class="control-label">Hours / Day:</label>
											<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['po_maximun_hrs_day']?>" readonly>
											<div class="messages"></div>
										</div>
										<div class="col-md-6 col-sm-12 col-xs-12">
											<label class="control-label">Days / Week:</label>
											<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['po_maximun_hrs_week']?>" readonly>
											<div class="messages"></div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Seasonal Variation:</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['seasonal_variation']?>" readonly>
									<div class="messages"></div>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Number of Plant Employees:</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<div class="form-group row">
										<div class="col-md-4 col-sm-12 col-xs-12">
											<label class="control-label">Regular:</label>
											<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['po_maximun_hrs_day']?>" readonly>
											<div class="messages"></div>
										</div>
										<div class="col-md-4 col-sm-12 col-xs-12">
											<label class="control-label">Cont/Casual:</label>
											<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['po_maximun_hrs_week']?>" readonly>
											<div class="messages"></div>
										</div>
										<div class="col-md-4 col-sm-12 col-xs-12">
											<label class="control-label">Others:</label>
											<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['po_maximun_hrs_week']?>" readonly>
											<div class="messages"></div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Primary Land Use of Adjacent Areas:</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['primary_lua_areas']?>" readonly>
									<div class="messages"></div>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Source(s) of water supply:</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['source_water_supply']?>" readonly>
									<div class="messages"></div>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Source(s) of water wastewater:</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['source_wastewater']?>" readonly>
									<div class="messages"></div>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Point(s) of discharge(s):</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['points_discharge']?>" readonly>
									<div class="messages"></div>
								</div>
							</div>
							
							<div class="form-group row">
								<label class="col-md-4 col-sm-12 col-xs-12 control-label">Name of receiving body of water (if applicable):</label>
								<div class="col-md-8 col-sm-12 col-xs-12">
									<input type="text" class="form-control" name="establishment_name" value="<?=$form_details['name_receiveing_body_water']?>" readonly>
									<div class="messages"></div>
								</div>
							</div>

							<div class="ln_solid"></div>
						<?php else: ?>
						<?php endif; ?>
					</div>

					<div class="card raw_material">
						<?php if(!empty($raw_material)): ?>
							<h4> <strong>Raw Material Input</strong> </h4>
							<div class="col-sm-12 table-responsive">
								<table id="survey-report-table" class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr>
											<th>Quantity (m&sup3;/day)</th>
											<th>Description</th>
										</tr>
									</thead>
									<tbody id="establishments-list">
										<?php foreach ($raw_material as $item): ?>
											<tr>
												<td><?=$item['quantity']?></td>
												<td><?=$item['description']?></td>
											</tr>
										<?php endforeach;?>
									</tbody>
								</table>
								<div class="ln_solid"></div>
							</div>
						<?php else: ?>
						<?php endif; ?>
					</div>

					<div class="card finished_product">
						<?php if(!empty($raw_material)): ?>
							<h4> <strong>Finished Product Input</strong> </h4>
							<div class="col-sm-12 table-responsive">
								<table id="survey-report-table" class="table table-hover table-striped table-bordered jambo_table">
									<thead>
										<tr>
											<th>Quantity (m&sup3;/day)</th>
											<th>Description</th>
										</tr>
									</thead>
									<tbody id="establishments-list">
										<?php foreach ($finished_product as $item): ?>
											<tr>
												<td><?=$item['quantity']?></td>
												<td><?=$item['description']?></td>
											</tr>
										<?php endforeach;?>
									</tbody>
								</table>
								<div class="ln_solid"></div>
							</div>
						<?php else: ?>
						<?php endif; ?>
					</div>

					<div class="card process_flow">
						<?php if(!empty($form_details)): ?>
							<h4> <strong>Process Flow Sheet and Brief Description of Process</strong> </h4>
							<div class="form-group row">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<?php if($form_details['process_flow'] != ""):?>
										<?php $process_flow_arr = json_decode($form_details['process_flow']); ?>
										
										<img src="<?=$process_flow_arr[0]->image_path?>" alt=""style="height: 300px; width: 400px;">
									<?php endif?>
								</div>
							</div>
							<div class="form-group row">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<span>Process Description: <?=$form_details['process_description']?></span>
								</div>
							</div>
							<div class="form-group row">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<?php if($form_details['mass_balance'] != ""):?>
										<?php $mass_balance_arr = json_decode($form_details['mass_balance']); ?>
										<img src="<?=$mass_balance_arr[0]->image_path?>" alt="" style="height: 300px; width: 400px;">
									<?php endif?>
								</div>
							</div>
							<div class="ln_solid"></div>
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
					<div class="card f_observation">
						<?php if(!empty($form_details)): ?>
							<h4> <strong>Findings and Observations</strong> </h4>
							<div class="form-group row">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<ul>
										<?php
											$findings_arr = json_decode($form_details['findings_observations']);
											foreach ($findings_arr as $findings) {
												echo "<li>".$findings->findingsInput."</li>";
											}
										?>
									</ul>
								</div>
							</div>
							<div class="ln_solid"></div>
						<?php else: ?>
						<?php endif; ?>

					</div>

					<div class="card photos">
						<?php if(!empty($form_poi)): ?>
							<h4> <strong>Pictures taken during Inspection</strong> </h4>
							<?php foreach ($form_poi as $item): ?>
								<div class="form-group row">
									<div class="col-md-12 col-sm-12 col-xs-12">
										<img src="<?=$item->attachements?>" alt="">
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
					<div class="card r_remarks">
						<?php if(!empty($form_details)): ?>
							<h4> <strong>Remarks</strong> </h4>
							<div class="form-group row">
								<div class="col-md-12 col-sm-12 col-xs-12">
									<ul>
										<?php
											$remarks_arr = json_decode($form_details['remarks_recommendations']);
											foreach ($remarks_arr as $remarks) {
												echo "<li>".$remarks->remarksInput."</li>";
											}
										?>
									</ul>
								</div>
							</div>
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