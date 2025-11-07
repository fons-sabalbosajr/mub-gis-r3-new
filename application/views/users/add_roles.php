<div class="right_col" role="main" id="{pageId}">
    <div class="row">
        <div class="col-md-7 col-sm-7 col-xs-12">
            <div class="x_panel" id="basic-info">
                <div class="x_title">
                    <h2>{title}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content add-users">                    
                    <?php if($this->session->flashdata('msg_basic')): ?>
                    <div class="alert alert-<?php echo $this->session->flashdata('msg_basic'); ?> alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        <strong>
                        <?php 
                            switch ($this->session->flashdata('msg_basic')) {
                              case 'success':
                                $msg = 'User role has been added successfully!';
                                break;
                              case 'warning':
                                $msg = 'Failed to add user role, Please try again.';
                                break;
                            }
                            echo $msg; 
                            ?>
                        </strong>
                    </div>
                    <?php endif; ?>
					<form id="formUsers" class="form-horizontal form-label-left" action="{base_url}users/createrole" method="POST" enctype="multipart/form-data">
					
						<div class="form-group">
                            <label class="control-label col-md-2 col-sm-2 col-xs-12">Role name:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="role_name">
                                <div class="messages"></div>
                            </div>
						</div>
						<input type="checkbox" id="selectall" name="selectall"> Select All
						<div class="form-group">
							<div class="ln_solid" style="clear:both;"></div>
							<h2>Recipients Management</h2>
							<div class="col-md-12 col-sm-12 col-xs-12">
								<div class="checkbox">
									<label>
									<input type="checkbox" value="1" name="recipient_all"> View all recipients
									</label>
								</div>
								<div class="checkbox">
									<label>
									<input type="checkbox" value="1" name="recipient_monthly"> View recipients monthly
									</label>
								</div>
								<div class="checkbox">
									<label>
									<input type="checkbox" value="1" name="recipient_add"> Add recipients
									
									</label>
								</div>
								<div class="checkbox">
									<label>
									<input type="checkbox" value="1" name="recipient_update"> Update recipients
									</label>
								</div>
								<div class="checkbox">
									<label>
									<input type="checkbox" value="1" name="recipient_request"> View request approval list
									</label>
								</div>
								<div class="checkbox">
									<label>
									<input type="checkbox" value="1" name="recipient_approverequest"> Approve request approval list
									</label>
								</div>
								<div class="checkbox">
									<label>
									<input type="checkbox" value="1" name="recipient_archived"> View archived recipients
									</label>
								</div>
							</div>
						</div>
						<div class="form-group">
							<div class="ln_solid" style="clear:both;"></div>
							<h2>Maps</h2>
							<div class="col-md-12 col-sm-12 col-xs-12">
								<div class="checkbox">
									<label>
									<input type="checkbox" value="maps"> View Maps
									</label>
								</div>
							</div>
						</div>
						<div class="form-group">
							<div class="ln_solid" style="clear:both;"></div>
							<h2>Gifts Management</h2>
							<div class="col-md-12 col-sm-12 col-xs-12">
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="package"> View package list
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="package_add"> Add package
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="package_update"> Update package
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="package_delete"> Delete package
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="orders"> View Orders
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="orders_add"> Add Orders
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="orders_update"> Update Orders
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="deploy_update"> View deployment
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="deploy_add"> Add deployment
									</label>
								</div>
							</div>
						</div>
						<div class="form-group">
							<div class="ln_solid" style="clear:both;"></div>
							<h2>Courier Management</h2>
							<div class="col-md-12 col-sm-12 col-xs-12">
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="courier"> View courier
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="courier_add"> Add courier
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="courier_update"> Update courier
									</label>
								</div>
							</div>
						</div>
						<div class="form-group">
							<div class="ln_solid" style="clear:both;"></div>
							<h2>Reports Management</h2>
							<div class="col-md-12 col-sm-12 col-xs-12">
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="report_recipient"> View recipients report
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="report_recipient_print"> Print recipients report
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="report_barangay"> View barangay report
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="report_barangay_report"> Print barangay report
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="report_courier"> View courier report
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="report_courier_print"> Print courier report
									</label>
								</div>
							</div>
						</div>
						<div class="form-group">
							<div class="ln_solid" style="clear:both;"></div>
							<h2>Manage Users Management</h2>
							<div class="col-md-12 col-sm-12 col-xs-12">
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="users"> View all users
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="users_add"> Add user
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="users_update"> Update/Delete user
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="user_role"> Add/Update user role
									</label>
								</div>
							</div>
						</div>
						<div class="form-group">
							<div class="ln_solid" style="clear:both;"></div>
							<h2>Record Management</h2>
							<div class="col-md-12 col-sm-12 col-xs-12">
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="api"> Generate API
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="import_export"> Import/Export data
									</label>
								</div>
								<div class="checkbox">
									<label>
										<input type="checkbox" value="1" name="truncate_data"> Truncate data
									</label>
								</div>
							</div>
						</div>
						
                        <div class="ln_solid" style="clear:both;"></div>
                        <div class="form-group">
							<div class="col-md-9 col-sm-9 col-xs-12">
                                <button type="submit" class="btn btn-success" style="width:100%">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


