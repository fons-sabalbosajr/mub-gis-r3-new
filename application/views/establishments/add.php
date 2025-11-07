<div class="right_col" role="main" id="{pageId}">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel" id="basic-info">
                <div class="x_title">
                    <h2>{title}</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content add-establishments">
                    
                    <form id="formEstablishments" class="form-horizontal form-label-left" action="{base_url}establishments/update" method="POST" enctype="multipart/form-data">

                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Name of Establishment:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="establishment_name" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
						</div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Address:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="establishment_address" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Nature of Business:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="nature_of_business" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Product:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="product" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">PSIC Code:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="psic_code" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Geo Coordinates:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <!-- <input type="text" class="form-control" name="geo_coordinates" value="<?php ?>"> -->
                                <p class="form-control-static"> "Coordinates Here" </p>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Year Established:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <select class="select2_single form-control" tabindex="-1" name="designation">
                                    <option disabled value="" selected></option>
                                    <?php foreach(range(1950, (int)date("Y")) as $year) { ?>
                                    <option value="<?=$year?>"><?=$year?></option>
                                    <?php } ?>
                                </select>
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Operating hours/day:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="operating_hours_per_day" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Operating days/week:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="operating_days_per_week" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Operating days/Year:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="operating_days_per_year" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Product Lines:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="product_lines" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
						</div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Production Rate as Declared in the ECC (Unit/day):</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="production_rate" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
						</div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Actual Production Rate (Unit/day):</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="actual_production_rate" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
						</div>

                        <div class="ln_solid"></div>
                        
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Name of Managing Head:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="managing_head_name" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
						</div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Name of PCO:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="pco_name" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
						</div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">PCO Accreditation No.:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="pco_accreditation_num" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
						</div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Phone/Fax:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="phone" class="form-control" name="phone" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
						</div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Email:</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="email" class="form-control" name="email" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
						</div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12">Date of Effectivity</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="text" class="form-control" name="date_of_effectivity" value="<?php ?>">
                                <div class="messages"></div>
                            </div>
						</div>
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-2">
                                <a href="{base_url}establishments" class="btn btn-default">Back</a>
                                <button type="submit" class="btn btn-success">Save</button>
                            </div>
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
