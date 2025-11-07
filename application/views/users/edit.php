<?php 
// $GLOBALS['user_access_key'] = json_decode($user[0]->user_role_id);

// function isSelect($value) {
//     $result = '';
//     if(in_array($value, $GLOBALS['user_access_key'])) {
//         $result = 'selected';
//     }
//     return $result;
// }
const __SALT = 'npM579vQ';
$municipality_key = array();
foreach ($assigned_area as $item) {
    $municipality_key[$item->municipality_id] = $item->municipality;
}
$GLOBALS['municipality_key'] = $municipality_key;

function isSelect($value) {
    $result = '';
    if(array_key_exists($value, $GLOBALS['municipality_key'])) {
        $result = 'selected';
    }
    return $result;
}


$nb_key = array();
foreach ($assigned_nb as $item) {
    $nb_key[$item->specific_subtype_id] = $item->specific_subtype_id;
}
$GLOBALS['nb_key'] = $nb_key;

function isSelectnb($value) {
    $result = '';
    if(array_key_exists($value, $GLOBALS['nb_key'])) {
        $result = 'selected';
    }
    return $result;
}
// echo "<pre>";
// print_r($assigned_nb);
// exit();

?>
<div class="right_col" role="main" id="{pageId}">
    <div class="row">
        <div class="col-md-7 col-sm-7 col-xs-12">
            <div class="x_panel" id="basic-info">
                <div class="x_title">
                    <h2>{title}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content add-users users_info">
                    <form id="formUsers" class="form-horizontal form-label-left" action="{base_url}users/update" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Username:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="username" value="<?=$user[0]->username?>">
                                <div class="messages"></div>
                            </div>
						</div>
						<div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">New Password:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="password" class="form-control" name="npassword" value="">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Name Prefix:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="name_extension" value="<?=$user[0]->name_extension?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Firstname:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="firstname" value="<?=$user[0]->firstname?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Middle Initial:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="middlename_initial" value="<?=$user[0]->middlename_initial?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Lastname:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="lastname" value="<?=$user[0]->lastname?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Name Suffix:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="suffix" value="<?=$user[0]->suffix?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Position :</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select class="select2_single form-control" tabindex="-1" name="position">
                                    <option disabled value="" selected> Select Position</option>
                                    <?php foreach ($position_lists as $key => $position) { ?>
                                        <option <?= ($user[0]->position_id == $position->id)? 'selected':'' ?> value="<?=$position->id?>"><?=$position->position_name?></option>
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
                                        <option <?= ($user[0]->department_id == $department->department_id)? 'selected':'' ?> value="<?=$department->department_id?>"><?=$department->department_name?></option>
                                    <?php } ?>
                                </select>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Email:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="text" class="form-control" name="email" value="<?=$user[0]->email?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group assigned_area_container" style="display:<?=($user[0]->department_id != 2) ? 'block': 'none'?>";>
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Assigned Area:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
								<?php // echo "<pre>"; print_r($municipality_lists); echo "</pre>"; ?>
                                <select class="selectpicker form-control" multiple data-live-search="true" name="municipality[]" id="assigned_area">
                                    <option disabled value=""> Select Municipality</option>
                                    <?php foreach ($municipality_lists as $key => $municipality) { ?>
                                        <option <?= isSelect($municipality->id) ?> value="<?=$municipality->id?>"><?=$municipality->municipality?></option>
                                    <?php } ?>
                                </select>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <?php
                        $counter = 1;
                        /*echo "<pre>";
                        print_r($assigned_nb);
                        echo "</pre>";*/
                        foreach ($assigned_nb as $nb) { ?>
                        <?php $count = count($assigned_nb)?>
                        <div class="form-group nb_type nbset<?=$counter?>"  style="display:<?=($user[0]->department_id == 2) ? 'block': 'none'?>"; data-nb="<?=$counter?>">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Nature of Business <span id="nb_count"><?=$counter?></span>:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select class="select2_single form-control" tabindex="-1" id="nb_type">
                                    <option disabled value="" selected> Select Nature of Business Type </option>
                                    <?php foreach ($nbtype as $key => $item) { ?>
                                        <option <?= ($nb->type_id == $item->id)? 'selected':'' ?> value="<?=$item->id?>"><?=$item->type?></option>
                                    <?php } ?>
                                </select>
                                <select class="select2_single form-control edit_sub_type" id="nb_subtype">
                                    <option disabled value="" selected> Select Nature of Business Sub Type </option>
                                    <?php foreach ($nbsubtype as $key => $item) { ?>
                                        <option <?= ($nb->subtype_id == $item->id)? 'selected':'' ?> value="<?=$item->id?>"><?=$item->subtype?></option>
                                    <?php } ?>
                                </select>
                                <select class="select2_single form-control edit_sub_type" name="nb_specsubtype[]" id="nb_specsubtype">
                                    <option disabled value="" selected> Select Nature of Business Specific Sub Type</option>
                                    <?php foreach ($nbspecsubtype as $key => $item) { ?>
                                        <option <?= ($nb->specific_subtype_id == $item->id)? 'selected':'' ?> value="<?=$item->id?>"><?=$item->specific_subtype?></option>
                                    <?php } ?>
                                </select>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <?php  $counter++;  } ?>
                        <div id="nb_duplicate"></div>
                        <div class="form-group nb_type_btn"  style="display:<?=($user[0]->department_id == 2) ? 'block': 'none'?>";>
                            <div class="col-md-4 col-sm-5 col-xs-12 pull-right">
                                <button type="button" class="col-md-12 btn btn-info addnb"><i class="fa fa-plus"></i> Add Nature of Business</button>
                            </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Signature:</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <input type="file" class="form-control" name="signature">
                                <img src="{base_url}signatures/<?=$user[0]->signature?>" width="40%">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <input type="hidden" name="userid" value="{id}">
                        <input type="hidden" name="signature" value="<?=$user[0]->signature?>">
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
    </div>
</div>
<?php 
    function gs($name, $value) {
      $result = '';
      if($name == $value) {
        $result = 'selected';
      }
      return $result;
    }
    
    ?>
