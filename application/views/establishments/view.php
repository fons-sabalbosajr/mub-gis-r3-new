<?php
// $GLOBALS['user_access_lists'] = $user_access_lists;


function isSelect($value) {
    $result = '';
    if(array_key_exists($value, $GLOBALS['user_access_lists'])) {
        $result = $GLOBALS['user_access_lists'][$value];
    }
    return $result;
}

$gur = $this->session->userdata('user_role');

?>
<div class="right_col" role="main" id="{pageId}">
    <div class="row">
        <div class="col-md-7 col-sm-7 col-xs-12">
            <div class="x_panel" id="basic-info">
                <div class="x_title">
                    <h2>General Information</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content general-info">

                    <?php // echo "<pre>"; print_r($establishment); echo "</pre>"; ?>
                    <?php // echo "<pre>"; print_r($this->session->userdata()); echo "</pre>"; ?>
                    <?php // foreach ($establishment as $item): ?>

                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Name of Establishment:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="establishment_name" value="<?=$establishment['name']?>" readonly>
                                <div class="messages"></div>
                            </div>
						</div>
                        <!-- <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Proponent:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="proponent" value="<?=$establishment['proponent']?>" readonly>
                                <div class="messages"></div>
                            </div>
						</div> -->
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Address:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="establishment_address" 
                                       value="<?=$establishment['barangay'].', '.$establishment['municipality_name'].', '.$establishment['province_name']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>

                        <!-- .... -->
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Geo Coordinates:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <div class="form-group row">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <label class="control-label">Longitude:</label>
                                        <input type="text" class="form-control" name="geo_longitude" id="geo_longitude" value="<?=$establishment['longitude']?>" readonly>
                                        <div class="messages"></div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <label class="control-label">Latitude:</label>
                                        <input type="text" class="form-control" name="geo_latitude" id="geo_latitude" value="<?=$establishment['latitude']?>" readonly>
                                        <div class="messages"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- .... -->

                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Nature of Business:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <textarea type="text" name="nature_of_business" class="form-control" rows="5" 
                                    readonly><?=$establishment['type_name'].'&#10;'.$establishment['subtype_name'].'&#10;'.$establishment['specific_subtype_name']?>
                                </textarea>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">PSIC Code:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="psic_code"
                                       value="<?=$establishment['psic_code']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Year Established:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="year_established"
                                       value="<?=$establishment['year_stablished']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Operating hours/day:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="operating_hours_per_day"
                                       value="<?=$establishment['operating_hours_hour']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Operating days/week:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="operating_days_per_week"
                                       value="<?=$establishment['operating_days_week']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Operating days/Year:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="operating_days_per_year"
                                       value="<?=$establishment['operating_days_year']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>

                        <div class="ln_solid"></div>

                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Name of Managing Head:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="name_of_managing_head"
                                       value="<?=$establishment['name_managing_head']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Name of PCO:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="name_of_pco"
                                       value="<?=$establishment['name_pco']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">PCO Accreditation No.:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="pco_no"
                                       value="<?=$establishment['pco_accreditation_no']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Date of Effectivity:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="pco_no"
                                       value="<?=$establishment['pco_effectivity_date']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Phone/ Fax:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="phone_no"
                                       value="<?=$establishment['phone_no']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Email:</label>
                            <div class="col-md-8 col-sm-12 col-xs-12">
                                <input type="text" class="form-control" name="email_address"
                                       value="<?=$establishment['email_address']?>" readonly>
                                <div class="messages"></div>
                            </div>
                        </div>

                    <?php // endforeach; ?>

                </div>
            </div>

            <div class="x_panel" id="basic-info">
                <div class="x_title">
                    <div class="row">
                        <h2 class="col-sm-10">Form Progress</h2>
                    </div>
                </div>
                <div class="x_content">

                    <?php // echo "<pre>"; print_r($icir_list); echo "</pre>"; ?>
                    <div class="col-sm-12 table-responsive">
                        <table id="icir-table" class="table table-striped icir-table-lists">
                            <thead>
                                <tr>
                                    <th>Report Forms</th>
                                    <th class="actions" colspan="3">Action</th>
                                </tr>
                            </thead>
                            <tbody id="icir-list">
                                <?php // echo "<pre>"; print_r($form_types); echo "</pre>"; ?>
                                <?php foreach($form_types as $key => $val): ?>
                                    <?php //echo "<pre>"; print_r($val); echo "</pre>"; ?>
                                    <tr>
                                        <td><?=$val['form_name'];?></td>
                                        <td class="action <?=$val['form_codename'];?>">
                                            <a href="{base_url}establishments/<?=$val['form_codename'];?>/<?=$est_id?>" class="btn btn-info btn-xs">
                                                <i class="fa fa-eye"></i> View
                                            </a>
                                            <a href="{base_url}pdfviews/<?=$val['form_codename'];?>/<?=$est_id?>" target="_blank" role="button" class="btn btn-warning btn-xs">
                                                <i class="fa fa-file-pdf-o   "></i> PDF
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-5 col-sm-5 col-xs-12">
        <div class="x_panel" id="basic-info">
                <div class="x_title">
                    <div class="row">
                        <div class="col-md-8">
                        <h2 class="col-sm-10">Assigned Inspector</h2>
                        </div>
                        <div class="col-md-4 col-sm-12 col-xs-12" <?= ($this->session->userdata('user_position_name') != "Administrator")?"hidden":"";?>>
                            <button type="button" class="btn btn-success pull-right" id="update_btn"
                                data-whatever="@mdo">
                                <i class="fa fa-edit"></i> Update
                            </button>
                            <button type="button" class="btn btn-danger pull-right hidden" id="cancel_update_btn">
                                <i class="fa fa-arrow-left"></i> Back
                            </button>
                        </div>
                    </div>
                </div>
                <div class="x_content">

                    <?php // echo "<pre>"; print_r($icir_list); echo "</pre>"; ?>
                    <div class="col-sm-12 table-responsive">
                    <div class="form-group">
                        <div class="col-md-12" id="assigned_inspector_container">
							<label class="control-label">Assigned Inspector:</label>
                            <?php 
                            if($establishment['assigned_inspector_id']){
                                $assigned_inspector = $establishment['inspector_firstname'].' '.$establishment['inspector_lastname'];
                            } else {
                                $assigned_inspector = 'No Assigned Inspector';
                            }

                            ?>
                                <input type="text" class="form-control" value="<?=$assigned_inspector?>" readonly>
							<div class="messages"></div>
						</div>
						<div class="col-md-12" id="select_inspector_container" hidden>
                            <form id="formInspector" action="{base_url}establishments/updateinspector" class="form-horizontal form-label-left" method="POST" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label class="control-label">Select Inspector:</label>
                                    <select class="select2_single form-control" data-live-search="true" tabindex="-1" name="inspector_id" id="assigned_inspector">
                                        <option disabled value="" selected> Select Inspertor</option>
                                        <?php foreach ($inspectors_lists as $item) { ?>
                                            <option value="<?=$item->user_id?>"><?=$item->firstname.' '.$item->lastname?></option>
                                        <?php } ?>
                                    </select>
                                    <input type="hidden" name="establishment_id" value="<?=$est_id?>">
                                    <div class="messages"></div>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success" id="update_btn"
                                        data-whatever="@mdo" style="width:100%">
                                        <i class="fa fa-save"></i> Save
                                    </button>
                                </div>
                            </form>
						</div>
					</div>
                    </div>

                </div>
            </div>
            <div class="x_panel" id="basic-info">
                <div class="x_title">
                    <h2>Map</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </div>
</div>



<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAjijrLjoX0WJkpSW3Dpfqw2UqbnkpvwTE&callback=initMap&libraries=&v=weekly&channel=2" async></script>
<!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAjijrLjoX0WJkpSW3Dpfqw2UqbnkpvwTE&callback=initMap&v=weekly" async></script> -->

<script>
    // Initialize and add the map
    function initMap() {

        var longitude = <?=($establishment['longitude'])?$establishment['longitude']:''?>;
        var latitude = <?=($establishment['latitude'])?$establishment['latitude']:''?>;

        const est_location = { lat: latitude, lng: longitude };
        const map = new google.maps.Map(document.getElementById("map"), {
            zoom: 10,
            center: est_location,
        });
        const marker = new google.maps.Marker({
            position: est_location,
            map: map,
        });
    }
</script>