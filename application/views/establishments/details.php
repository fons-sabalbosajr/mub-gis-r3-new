<?php 
// $GLOBALS['user_access_lists'] = $user_access_lists;

// echo "<pre>";
// print_r($this->session->userdata());
// echo "</pre>";
// exit();

function isSelect($value) {
    $result = '';
    if(array_key_exists($value, $GLOBALS['user_access_lists'])) {
        $result = $GLOBALS['user_access_lists'][$value];
    }
    return $result;
}

$gur = $this->session->userdata('user_role');
$user_id = $this->session->userdata('user_id');

?>


<div class="right_col" role="main" id="{pageId}">
    <div class="row">

        <?php // echo "<pre>"; print_r($form_category); echo "</pre>"; ?>

        <?php
            // if($form_category == "Integrated Compliance Inspection Report") {
            //     $this->load->view('forms/icir_forms');
            // }
        ?>

        <div class="col-md-7 col-sm-7 col-xs-12">
            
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
                    <?php // echo "<pre>"; print_r($form_status); echo "</pre>"; ?>

                    <div class="form-group row">
                        <label class="col-form-label col-md-3 col-sm-3">Status:</label>
                        <div class="col-md-9 col-sm-9">
                            <input type="text" name="approval_status" class="form-control" id="form_approval_status" value="<?=$form_status['icir_status'] ?>" readonly>
                            <div class="messages"></div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-form-label col-md-3 col-sm-3">Remarks:</label>
                        <div class="col-md-9 col-sm-9">
                            <textarea type="text" name="approval_remarks" class="form-control" id="form_approval_remarks" rows="5" readonly><?=$form_status['remarks'] ?></textarea>
                            <div class="messages"></div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-form-label col-md-3 col-sm-3"></label>
                        <div class="col-md-9 col-sm-9">
                            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#formApproval"
                                data-whatever="@mdo">
                                <i class="fa fa-pencil-square-o"></i> Update Status
                            </button>
                        </div>
                    </div>

                    <div class="ln_solid"></div>

                    <?php foreach($icir_details as $item): ?>
                        <?php // echo "<pre>"; print_r($item); echo "</pre>"; ?>
                        
                        <h4><strong>Applicable Environmental Laws</strong></h4>
                        <ul class="list-group">
                            <li class="list-group-item">
                                <div class="all_laws">
                                    <div class="icheckbox_flat-green">
                                        <input type="checkbox" class="flat" id="" name="app_law_PD_1586[]" data-parsley-mincheck="2"
                                            <?=($item['app_law_PD_1586'] == 1)? 'checked="checked"':''?> >
                                    </div> PD-1586
                                </div>
                                <div class="all_laws">
                                    <div class="icheckbox_flat-green">
                                        <input type="checkbox" class="flat" id="" name="app_law_PD_1586[]" data-parsley-mincheck="2"
                                            <?=($item['app_law_PD_1586'] == 1)? 'checked="checked"':''?> >
                                    </div> PD-1586
                                </div>
                                <div class="all_laws">
                                    <div class="icheckbox_flat-green">
                                        <input type="checkbox" class="flat" id="" name="app_law_PD_1586[]" data-parsley-mincheck="2"
                                            <?=($item['app_law_PD_1586'] == 1)? 'checked="checked"':''?> >
                                    </div> PD-1586
                                </div>
                                <div class="all_laws">
                                    <div class="icheckbox_flat-green">
                                        <input type="checkbox" class="flat" id="" name="app_law_PD_1586[]" data-parsley-mincheck="2"
                                            <?=($item['app_law_PD_1586'] == 1)? 'checked="checked"':''?> >
                                    </div> PD-1586
                                </div>
                            </li>
                        </ul>
                    <?php endforeach; ?>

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
                    <?php // echo "<pre>"; print_r($form_poi); echo "</pre>"; ?>
                    <?php // echo "<pre>"; print_r($this->session->userdata()); echo "</pre>"; ?>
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
                    <div class="card">
                        <h4> <strong>DENR Permits/Licenses/Clearances</strong> </h4>
                        <div class="col-sm-12 table-responsive">
                            <table id="compliance-status-table" class="table table-hover table-striped table-bordered jambo_table">
                                <thead>
                                    <tr>
                                        <th>Law</th>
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
                                            <td><?=$item->date_issue?></td>
                                            <td><?=$item->expiry_date?></td>
                                        </tr>
                                    <?php endforeach;?>
                                </tbody>
                            </table>

                            <div class="ln_solid"></div>
                        </div>
                    </div>

                    <div class="card">
                        <h4> <strong>Summary of Compliance</strong> </h4>
                        <?php foreach($icir_sc as $laws): ?>
                            <?php // echo "<pre>"; print_r($laws); echo "</pre>"; ?>
                            <div class="col-sm-12 table-responsive">
                                <table id="compliance-status-table" class="table table-hover table-striped table-bordered jambo_table">
                                    <thead>
                                        <tr class="headings">
                                            <th>Laws</th>
                                            <th>Citations</th>
                                            <th>Compliance Requirements</th>
                                            <th>Compliant</th>
                                        </tr>
                                    </thead>
                                    <tbody id="establishments-list">
                                        <?php foreach($laws as $item): ?>
                                            <tr>
                                                <td><?=$item['law']?></td>
                                                <td><?=$item['sc_citation_name']?></td>
                                                <td><?=$item['sc_requirements_name'];?></td>
                                                <td><?=$item['compliant'];?></td>
                                            </tr>
                                        <?php endforeach;?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-5 col-sm-5 col-xs-12">
            
            <div class="x_panel" id="logs-info">
                <div class="x_title">
                    <h2>Logs</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <?php // echo "<pre>"; print_r($logs); echo "</pre>"; ?>
                    <ul class="timeline">
                    <?php foreach ($logs as $key => $val): ?>
                        
                        <?php // echo "<pre>"; print_r($val); echo "</pre>"; ?>
                        <li>
                            <p class="m-0"><strong><?= $val['status'] ?></strong></p>
                            <p class="m-0">By: <?= $val['user'] ?> on 
                                <?php
                                    $date = strtotime($val['date']);
                                    $default_date = strtotime('2000-00-00 00:00:00');
                                    ($date == 0)? date('M d, Y', $date) : date('M d, Y', $default_date);
                                    // echo (date('M d, Y', strtotime($history_logs->date)));
                                ?>
                            </p>
                            <p class="m-0">Remarks: <?= $val['comment'] ?></p>
                        </li>
                    <?php endforeach; ?>
                    </ul>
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
							</select>
							<div class="messages"></div>
						</div>
					</div>
					<div class="form-group">
						<div class="col-12">
							<label class="control-label">Remarks:</label>
							<textarea type="text" class="form-control" name="approval_remarks" id="form_approval_remarks" rows="5"></textarea>
							<div class="messages"></div>
						</div>
					</div>
                    <input type="text" name="user_id" value="<?=$user_id?>" hidden>
                    <input type="text" name="icir_id" value="<?=$this->uri->segment(3)?>" hidden>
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