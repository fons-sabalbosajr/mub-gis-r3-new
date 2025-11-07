<div class="right_col" role="main" id="{pageId}">
    <div class="row">
        <div class="col-md-7 col-sm-7 col-xs-12">
            <div class="x_panel" id="basic-info">
                <div class="x_title">
                    <h2>{title}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content add-users users_info">                    
                    <?php if($this->session->flashdata('msg_basic')): ?>
                    <div class="alert alert-<?php echo $this->session->flashdata('msg_basic'); ?> alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        <strong>
                        <?php 
                            switch ($this->session->flashdata('msg_basic')) {
                              case 'success':
                                $msg = 'User has been added successfully!';
                                break;
                              case 'warning':
                                $msg = 'Failed to add User, Please try again.';
                                break;
                            }
                            echo $msg; 
                            ?>
                        </strong>
                    </div>
                    <?php endif; ?>                    
                    <?php if($this->session->flashdata('password_msg')): ?>
                    <div class="alert alert-warning alert-dismissible fade in" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span>
                        </button>
                        <strong> <?= $this->session->flashdata('password_msg') ?> </strong>
                    </div>
                    <?php endif; ?>
                    <form id="formUsers" class="form-horizontal form-label-left" action="{base_url}users/create" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Name Prefix:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="name_extension">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Firstname:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="firstname" required>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Middle Initial:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="middlename_initial">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Lastname:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="lastname" required>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Name Suffix:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="suffix">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Position :</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select class="select2_single form-control" tabindex="-1" name="position">
                                    <option disabled value="" selected> Select Position</option>
                                    <?php foreach ($position_lists as $key => $position) { ?>
                                        <option value="<?=$position->id?>"><?=$position->position_name?></option>
                                    <?php } ?>
                                </select>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Division :</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select class="select2_single form-control" tabindex="-1" name="department" id="user_department">
                                    <option disabled value="" selected> Select Division</option>
                                    <?php foreach ($department_lists as $key => $department) { ?>
                                        <option value="<?=$department->department_id?>"><?=$department->department_name?></option>
                                    <?php } ?>
                                </select>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Email:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="email" class="form-control" name="email" >
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group assigned_area_container">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Assigned Area:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
								<?php // echo "<pre>"; print_r($municipality_lists); echo "</pre>"; ?>
                                <select class="selectpicker form-control" multiple data-live-search="true" name="municipality[]" id="assigned_area">
                                    <option disabled value=""> Select Municipality</option>
                                    <?php foreach ($municipality_lists as $key => $municipality) { ?>
                                        <option value="<?=$municipality->id?>"><?=$municipality->municipality?></option>
                                    <?php } ?>
                                </select>
                                <div class="messages"></div>
                            </div>
                        </div>                     
                        <div class="form-group nb_type nbset1" style="display:none;" data-nb="1">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Nature of Business <span id="nb_count"></span>:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select class="select2_single form-control" tabindex="-1" id="nb_type">
                                    <option disabled value="" selected> Select Nature of Business Type </option>
                                    <?php foreach ($nbtype as $key => $item) { ?>
                                        <option value="<?=$item->id?>"><?=$item->type?></option>
                                    <?php } ?>
                                </select>
                                <select class="select2_single form-control sub_type" id="nb_subtype"></select>
                                <select class="select2_single form-control sub_type" name="nb_specsubtype[]" id="nb_specsubtype"></select>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div id="nb_duplicate"></div>
                        <div class="form-group nb_type_btn" style="display:none;">
                            <div class="col-md-4 col-sm-5 col-xs-12 pull-right">
                                <button type="button" class="col-md-12 btn btn-info addnb"><i class="fa fa-plus"></i> Add Nature of Business</button>
                            </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Username:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="username" required>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Password:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="password" class="form-control" name="password" required>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Confirm password:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="password" class="form-control" name="cpassword" required>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Signature:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="file" class="form-control" name="signature" >
                                <!-- <span class="form_comment"> *Allow gif ,jpg, png || Photo : 490*270 <br /> </span> -->
                                <div class="messages"></div>
                            </div>
                        </div>

                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                                <a href="{base_url}users" class="btn btn-default">Back</a>
                                <button type="submit" class="btn btn-success">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- <div class="col-md-5 col-sm-5 col-xs-12">
            <div class="x_panel" id="basic-info">

            </div>
            <div class="x_content add-users">

            </div>
        </div> -->
    </div>
</div>