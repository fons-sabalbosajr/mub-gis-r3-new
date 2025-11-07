<?php
$filtered_province 		= $this->session->userdata('province_filter');
$filtered_municipality	= $this->session->userdata('municipality_filter');
$filtered_district		= $this->session->userdata('district_filter');
$filtered_status		= $this->session->userdata('status_filter');
$filtered_nb			= $this->session->userdata('nb_filter');
$filtered_law			= $this->session->userdata('applicable_law_filter');

// echo "<pre>";
// print_r($all_district);
// exit();
?>
<div class="right_col" role="main" id="{pageId}">
    <!-- top tiles -->
    <div class="row right_summary">
      <div class="col-md-12">
        <form id="dashboard-form" method="POST" action="{base_url}dashboard/filter">
          <div class="col-md-1 pull-right">
              <button type="submit" id="pr_submit" name="submitFilter" class="btn btn-info" style="width:100%">Filter</button>
          </div>
          <div class="col-md-2 pull-right">
            <div class="form-group select optional">
              <select class="form-control select optional" name="applicable_law" id="filter_applicable_law">
                  <option value="" selected> Select Applicable Law</option>
                  <option value=""> All Applicable Law</option>
                  <option value="app_law_PD_1586">PD 1586</option>
                  <option value="app_law_RA_6969">RA 6969</option>
                  <option value="app_law_RA_8749">RA 8749</option>
                  <option value="app_law_RA_9275">RA 9275</option>
                  <option value="app_law_RA_9003">RA 9003</option>
              </select>
              <div class="messages"></div>
            </div>
          </div>
          <div class="col-md-2 pull-right">
            <div class="form-group select optional">
              <select class="form-control select optional" name="nb_subtype" id="filter_nb_subtype">
                <option value="" selected> Select Nature of Business</option>
                <option value=""> All Nature of Business</option>
                  <?php foreach ($all_nb_subtype as $key => $val ) : ?>
                    <option value="<?=$val->id?>" <?= ($filtered_nb == $val->id) ? 'selected' : '' ?> >
                      <?=$val->subtype?>
                    </option>
                  <?php endforeach ?>
              </select>
              <div class="messages"></div>
            </div>
          </div>
          <div class="col-md-2 pull-right">
            <div class="form-group select optional">
              <select class="form-control select optional" name="district" id="filter_district">
                <option value="" selected> Select District</option>
                <option value=""> All District</option>
                    <?php foreach ($all_district as $key => $val ) : 
                      if($val->district != "") { ?>
											<option value="<?=$val->district?>" <?= ($filtered_district == $val->district) ? 'selected' : '' ?> >
												<?=$val->district?>
											</option>
										<?php } endforeach ?>
              </select>
              <div class="messages"></div>
            </div>
          </div>
          <div class="col-md-2 pull-right">
            <div class="form-group select optional">
              <select class="form-control select optional" name="municipality" id="filter_municipality">
                <option value="" selected> Select Municipality</option>
                <option value=""> All Municipality</option>
                <?php foreach ($all_municipality as $key => $val ) : ?>
                  <option value="<?=$val->id?>"><?=$val->municipality?></option>
                <?php endforeach ?>
              </select>
              <div class="messages"></div>
            </div>
          </div>
          <div class="col-md-2 pull-right">
            <div class="form-group select optional">
              <select class="form-control select optional" name="province" id="filter_province">
                <option value="" selected> Select Province</option>
                <option value=""> All Province</option>
                <?php foreach ($all_provinces as $key => $val ) : ?>
                  <option value="<?=$val->id?>"><?=$val->province?></option>
                <?php endforeach ?>
              </select>
              <div class="messages"></div>
            </div>
          </div>
          
        </form>
      </div>
        <div class="col-md-3">
            <div class="bg-red x_panel tile fixed_height_360">
                <div class="x_title">
                    <h3>Total Establishment</h3>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <h1><?=number_format($total_establishment)?></h1>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-orange x_panel tile fixed_height_360">
                <div class="x_title">
                    <h3>Total ICIRs</h3>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <h1><?=number_format($total_icir)?></h1>
                </div>
            </div>
        </div> 
        <!-- <div class="col-md-2">
            <div class="bg-purple x_panel tile fixed_height_360">
                <div class="x_title">
                    <h3>Expired permits</h3>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <h1><?=number_format($total_expired_permits)?></h1>
                </div>
            </div>
        </div> -->
        <div class="col-md-2">
            <div class="bg-mint-green x_panel tile fixed_height_360">
                <div class="x_title">
                    <h3>Approved NOV</h3>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <h1><?=number_format($total_nov_approved)?></h1>
                </div>
            </div>
        </div>
                <div class="col-md-2">
            <div class="bg-blue-sky x_panel tile fixed_height_360">
                <div class="x_title">
                    <h3>Pending NOV</h3>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content alarm">
                <h1><?=number_format($total_nov_pending)?></h1>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="bg-green x_panel tile fixed_height_360">
                <div class="x_title">
                    <h3>Total NOV</h3>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <h1><?=number_format($total_nov)?></h1>
                </div>
            </div>
        </div>
        
    </div>
		<!-- /top tiles -->
     <div class="row"> <!-- START Upper row -->
      <div class="col-md-10 col-sm-10 col-xs-12 row-container"> <!-- START Left Upper row -->
        <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel tile fixed_height_360 graph">
              <div class="x_title">
                <h2>Establishment ICIR Monthly</h2>
                <div class="clearfix"></div>
              </div>
              <div class="x_content">
              <div id="monthly_icir"></div>
              </div>
            </div>
        </div>

        <div class="col-md-6 col-sm-6 col-xs-12">
          <div class="x_panel tile fixed_height_360 graph">
            <div class="x_title">
              <h2>Establishment ICIR Status</h2>
              <div class="clearfix"></div>
            </div>
            <div class="x_content">
              <div id="status_icir"></div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-sm-6 col-xs-12">
				<div class="x_panel tile fixed_height_360 graph">
					<div class="x_title">
						<h2>Total Accomplishments</h2>
						<div class="clearfix"></div>
					</div>
					<div class="x_content">
            <div id="total_accomplishment"></div>
					</div>
				</div>
			</div>  <!--.col-md-6 -->

        <div class="col-md-6 col-sm-6 col-xs-12">
				<div class="x_panel tile fixed_height_360 graph">
					<div class="x_title">
						<h2>Accomplishments By Inspector</h2>
						<div class="clearfix"></div>
					</div>
					<div class="x_content">
          <div id="top_inspector"></div>
					</div>
				</div>
			</div> <!--.col-md-6 -->

			
      </div> <!-- END Left Upper row -->

      <div class="col-md-2 col-sm-10 col-xs-12 row-container">  <!-- START Right Upper row -->
      <div class="col-md-12 col-sm-6 col-xs-12">
        <div class="x_panel tile fixed_height_360 announcement">
          <div class="x_title">
            <h2>Announcements</h2>
            <div class="clearfix"></div>
          </div>
          <div class="x_content scroll">
            <ul class="list-unstyled msg_list announcement">
              <?php foreach ($announcement as $item) { ?>
              <li>
                <a>
                  <span>
                    <span><?=$item->published_firstname.' '.$item->published_lastname?></span>
                  </span>
                  <span class="message">
                    <?=$item->message?>
                  </span>
                  <span class="time"><?=date('F d, Y', strtotime($item->date_announcement))?></span>
                </a>
              </li>
              <?php } ?>
            </ul>
          </div>
        </div>
      </div>
      </div> <!-- END Right Upper row -->
    </div><!-- END Upper row -->
    <div class="row">
        
		</div> <!-- .row -->

		<div class="row">
			

		</div> <!-- .row -->
		<div class="row">
			<div class="col-md-6 col-sm-4 col-xs-12">
				<div class="x_panel tile fixed_height_360 graph">
					<div class="x_title">
						<h2>Accomplishments By Division</h2>
						<div class="clearfix"></div>
					</div>
					<div class="x_content">
            <div id="division"></div>
					</div>
				</div>
			</div>  <!--.col-md-6 -->
			<div class="col-md-6 col-sm-4 col-xs-12">
				<div class="x_panel tile fixed_height_360 graph">
					<div class="x_title">
						<h2>Accomplishments By Nature of Business</h2>
						<div class="clearfix"></div>
					</div>
					<div class="x_content">

          <div id="nature_business"></div>

					</div>
				</div>
			</div>  <!--.col-md-6 -->
			<!-- <div class="col-md-4 col-sm-4 col-xs-12" id="releasedlist">
				<div class="x_panel tile fixed_height_360 graph">
					<div class="x_title">
						<h2>Top 5 Compliant Establishment</h2>
						<div class="clearfix"></div>
					</div>
					<div class="x_content">
					<div class="widget_summary">
                   <table class="table table-striped permits">
              <tbody>
                <tr>
                  <td>San Miguel Foods Inc.</td>
                </tr>
                <tr>
                  <td>Universal Robina Corp.</td>
                </tr>
                <tr>
                  <td>Warehouse for Rice Processing and Storage</td>
                </tr>
                <tr>
                  <td>Trimmings Processed Foods</td>
                </tr>
                <tr>
                  <td>San Nicolas Food Corp.</td>
                </tr>
              <tbody>
            </table>

					</div>
				</div>
			</div>  -->
		</div> <!-- .row -->
</div>
