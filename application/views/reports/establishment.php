<div class="right_col pageId {pageId}" role="main" id="{pageId}">
    <div class="row" id="table-list">

        <div class="col-md-12 col-sm-6 col-xs-12">
          <div class="x_panel">
            <div class="row x_title">
              <div class="col-md-6">
                <h2>{title}</h2>
              </div>

              <div class="col-md-6"></div>
            </div>

            <div class="x_content">
              <br>
              <form id="performance-report-form" method="POST">
                <div class="col-md-2">
                  <div class="form-group select optional">
                    <select class="form-control select optional filter_province_" name="province" id="filter_province">
                      <option disabled value="" selected> Select Province</option>

                      <?php foreach ($all_provinces as $key => $val ) : ?>
                        <option value="<?=$val->id?>"><?=$val->province?></option>
                      <?php endforeach ?>
                    </select>

                    <div class="messages"></div>
                  </div>
                </div>

                <div class="col-md-2">
                  <div class="form-group select optional">
                    <select class="form-control select optional filter_municipality_" name="municipality" id="filter_municipality">
                      <option disabled value="" selected> Select Municipality</option>

                      <?php foreach ($all_municipality as $key => $val ) : ?>
                        <option value="<?=$val->id?>"><?=$val->municipality?></option>
                      <?php endforeach ?>
                    </select>

                    <div class="messages"></div>
                  </div>
                </div>

                <div class="col-md-2">
                  <div class="form-group select optional">
                    <select class="form-control select optional" name="status" id="filter_status">
                      <option disabled value="" selected>Select Status</option>
                      <option value="">All Status</option>
                      <option value="pending">Pending</option>
                      <option value="approved">Approved</option>
                      <option value="denied">Denied</option>
                      <option value="no-icir">No ICIR</option>
                    </select>

                    <div class="messages"></div>
                  </div>
                </div>

                <div class="col-md-2">
                  <div class="form-group select optional">
                    <select class="form-control select optional" name="inspector" id="filter_inspector">
                      <option disabled value="" selected>Select Inspector</option>

                      <?php foreach ($all_inspector as $key => $val ) : ?>
                        <option value="<?php echo $val->user_id; ?>"><?php echo $val->lastname . ', ' . $val->firstname; ?></option>
                      <?php endforeach ?>
                    </select>

                    <div class="messages"></div>
                  </div>
                </div>

                <div class="col-md-2">
                  <input type="text" name="date" id="date_filter" class="form-control" placeholder="Select date">
                </div>

                <div class="col-md-2">
                  <button type="button" id="pr_submit" class="btn btn-info">Generate</button>
                </div>
              </form>

                    <div class="clear"></div>
                    <div class="ln_solid"></div>
                    <div class="col-md-12" id="printableButton" style="display: none;">
                        <a class="btn btn-success" id="downloadCSV" style="float: right"><i class="fa fa-download"></i> CSV</a>
                        <!-- <a class="btn btn-success" id="downloadPDF" style="float: right"><i class="fa fa-download"></i> PDF</a> -->
                        <a class="btn btn-success" id="printBtn" style="float: right"><i class="fa fa-print"></i> Print</a>
                    </div>
                    <div class="loading" style="text-align: center;">

                    </div>
                    <div class="total" style="display: none">
                        <label>Total Establishment: </label>
                        <span class="label label-info"></span>
                    </div>

                    <div id="printableArea" style="display: none;">
                    <style type="text/css" media="print">
                    @page {
                        size: auto;
                        margin: 15px;
                    }
                    </style>
                         <table class="table" id="performance_table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Establishment Name</th>
                                    <th>Province</th>
                                    <th>Municipality</th>
                                    <th>Barangay</th>
                                    <th style="width: 10%;">Status</th>
                                    <th>Last Inspection</th>
                                </tr>
                            </thead>
                            <tbody>
                               <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                               </tr>
                            </tbody>
                        </table>
                    </div>
                    <div id="editor"></div>
                </div>
            </div>
        </div>

    </div>
</div>
