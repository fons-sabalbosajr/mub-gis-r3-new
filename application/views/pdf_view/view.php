<div class="right_col" role="main" id="{pageId}">
  <div class="row">
    <div class="col-md-7">
      <div class="x_panel">
        <div class="x_title">
          <h2>General Information</h2>
          <div class="clearfix"></div>
        </div>

        <div class="x_content general-info">
          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Name of Establishment:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->name; ?>" readonly>
            </div>
					</div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Address:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->barangay . ', ' . $establishment[0]->municipality . ', ' . $establishment[0]->province; ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Coordinates:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->latitude . ', ' . $establishment[0]->longitude ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Nature of Business:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->nature_business; ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">PSIC Code:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->psic_code; ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Year Established:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->year_stablished; ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Operating hours/day:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->operating_hours_hour; ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Operating days/week:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->operating_days_week; ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Operating days/year:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->operating_days_year; ?>" readonly>
            </div>
          </div>

          <div class="ln_solid"></div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Name of Managing Head:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->name_managing_head; ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Name of PCO:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->name_pco; ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">PCO Accreditation No.:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->pco_accreditation_no; ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Phone/Fax:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->phone_no; ?>" readonly>
            </div>
          </div>

          <div class="form-group row">
            <label class="col-md-4 col-sm-12 col-xs-12 control-label">Email:</label>
            <div class="col-md-8 col-sm-12 col-xs-12">
              <input type="text" class="form-control" value="<?php echo $establishment[0]->email_address; ?>" readonly>
            </div>
          </div>

          <?php if ($notice_violation[0]->conference_id == '') { ?>
            <div class="ln_solid divider-conference-info-add"></div>

            <div class="text-center">
              <a class="btn btn-primary btn-conference-info-add">Add Conference Information</a>
            </div>
          <?php } ?>
        </div>
      </div>

      <div class="x_panel panel-conference-info <?php if ($notice_violation[0]->conference_id == '') { echo "hidden"; } ?>">
        <div class="row x_title">
          <div class="col-md-6">
            <h2>Conference Information</h2>
            <div class="clearfix"></div>
          </div>
        </div>

        <div class="x_content general-info">
          <form method="post" action="<?php echo site_url('/noticeofviolation/updateconferenceinformation'); ?>/<?php echo $notice_violation[0]->nov_id; ?>" enctype="multipart/form-data">
            <div class="form-group row">
              <label for="meeting_id" class="col-md-4 col-sm-12 col-xs-12 control-label">Meeting ID:</label>
              <div class="col-md-8 col-sm-12 col-xs-12">
                <input type="text" class="form-control" name="meeting_id" id="meeting_id" value="<?php if ($notice_violation[0]->conference_id != '') echo $notice_violation[0]->conference_id; ?>" required>
              </div>
            </div>

            <div class="form-group row">
              <label for="meeting_passcode" class="col-md-4 col-sm-12 col-xs-12 control-label">Meeting Passcode:</label>
              <div class="col-md-8 col-sm-12 col-xs-12">
                <input type="text" class="form-control" name="meeting_passcode" id="meeting_passcode" value="<?php if ($notice_violation[0]->conference_password != '') echo $notice_violation[0]->conference_password; ?>" required>
              </div>
            </div>

            <div class="form-group row">
              <label for="meeting_link" class="col-md-4 col-sm-12 col-xs-12 control-label">Meeting Link:</label>
              <div class="col-md-8 col-sm-12 col-xs-12">
                <input type="text" class="form-control" name="meeting_link" id="meeting_link" value="<?php if ($notice_violation[0]->conference_link != '') echo $notice_violation[0]->conference_link; ?>" required>
              </div>
            </div>

            <div class="form-group row">
              <label for="meeting_date" class="col-md-4 col-sm-12 col-xs-12 control-label">Meeting Date:</label>
              <div class="col-md-8 col-sm-12 col-xs-12">
                <input type="date" class="form-control" name="meeting_date" id="meeting_date" value="<?php if ($notice_violation[0]->conference_date != '') echo $notice_violation[0]->conference_date; ?>" required>
              </div>
  					</div>

            <div class="form-group row">
              <label for="meeting_email" class="col-md-4 col-sm-12 col-xs-12 control-label">Contact Email:</label>
              <div class="col-md-8 col-sm-12 col-xs-12">
                <input type="text" class="form-control" name="meeting_email" id="meeting_email" value="<?php if ($notice_violation[0]->conference_email != '') echo $notice_violation[0]->conference_email; ?>" required>
              </div>
            </div>

            <div class="form-group row">
              <label for="meeting_number" class="col-md-4 col-sm-12 col-xs-12 control-label">Contact Number:</label>
              <div class="col-md-8 col-sm-12 col-xs-12">
                <input type="text" class="form-control" name="meeting_number" id="meeting_number" value="<?php if ($notice_violation[0]->conference_phone != '') echo $notice_violation[0]->conference_phone; ?>" required>
              </div>
            </div>

            <div class="ln_solid"></div>

            <div class="form-group row">
              <label for="meeting_qr" class="col-md-4 col-sm-12 col-xs-12 control-label">QR Code:</label>
              <div class="col-md-8 col-sm-12 col-xs-12">
                <input type="file" class="form-control" name="meeting_qr" id="meeting_qr">
              </div>
            </div>

            <?php if ($notice_violation[0]->conference_qr != '') { ?>
              <div class="form-group row">
                <label class="col-md-4 col-sm-12 col-xs-12 control-label"></label>
                <div class="col-md-8 col-sm-12 col-xs-12">
                  <img src="{base_url}qr-images/<?php echo $notice_violation[0]->conference_qr; ?>" width="200" height="200">
                </div>
              </div>
            <?php } ?>

            <div class="ln_solid"></div>

            <div class="form-group row">
              <label class="col-md-4 col-sm-12 col-xs-12 control-label"></label>
              <div class="col-md-9 col-sm-9">
                <button type="submit" class="btn btn-success"><i class="fa fa-pencil-square-o"></i> Update</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="x_panel">
        <div class="x_title">
          <h2>Directory Links</h2>
          <div class="clearfix"></div>
        </div>

        <div class="x_content general-info">
          <div class="col-sm-12 table-responsive">
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Title </th>
                  <th class="actions" colspan="3">Action</th>
                </tr>
              </thead>

              <tbody>
                <tr>
                  <td>Establishment Details</td>
                  <td><a href="{base_url}establishments/view/<?php echo $establishment[0]->establishment_id; ?>" target="_blank" role="button" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> View</a></td>
                </tr>

                <tr>
                  <td>Generate Notice of Violation</td>
                  <td><a href="{base_url}noticeofviolation/pdfview/<?php echo $notice_violation[0]->nov_id; ?>" target="_blank" role="button" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> Generate</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-5">
      <?php
        $user_id = $this->session->userdata('user_id');
      ?>

      <?php if ($position_id == '9') { ?>
        <div class="x_panel">
          <div class="x_title">
            <h2>Status Update</h2>
            <div class="clearfix"></div>
          </div>

          <div class="x_content approval-info">
            <div class="card form">
              <form class="" action="<?php echo site_url('/noticeofviolation/UpdateStatusStaff'); ?>/<?php echo $notice_violation[0]->nov_id ?>/<?php echo $user_id; ?>" method="post" autocomplete="off">
                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3">Current Status:</label>
                  <div class="col-md-9 col-sm-12 col-xs-12">
                    <select class="form-control" name="status" required>
                      <option value="pending" <?php if ($notice_violation[0]->status_staff == 'pending') { echo 'selected'; } ?> disabled>Pending</option>
                      <option value="approved" <?php if ($notice_violation[0]->status_staff == 'approved') { echo 'selected'; } ?>>Approved</option>
                      <option value="declined" <?php if ($notice_violation[0]->status_staff == 'declined') { echo 'selected'; } ?>>Declined</option>
                    </select>
                  </div>
                </div>

                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3">Remarks:</label>
                  <div class="col-md-9 col-sm-9">
                    <textarea type="text" class="form-control" name="remarks" rows="7" required></textarea>
                  </div>
                </div>

                <div class="ln_solid"></div>

                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3"></label>
                  <div class="col-md-9 col-sm-9">
                    <button type="submit" class="btn btn-success"><i class="fa fa-pencil-square-o"></i> Update</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

      <?php } else if ($position_id == '10' && $notice_violation[0]->status_staff == 'approved') { ?>
        <div class="x_panel">
          <div class="x_title">
            <h2>Status Update</h2>
            <div class="clearfix"></div>
          </div>

          <div class="x_content approval-info">
            <div class="card form">
              <form class="" action="<?php echo site_url('/noticeofviolation/UpdateStatusChief'); ?>/<?php echo $notice_violation[0]->nov_id ?>/<?php echo $user_id; ?>" method="post">
                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3">Current Status:</label>
                  <div class="col-md-9 col-sm-12 col-xs-12">
                    <select class="form-control" name="status" required>
                      <option value="pending" <?php if ($notice_violation[0]->status_chief == 'pending') { echo 'selected'; } ?> disabled>Pending</option>
                      <option value="approved" <?php if ($notice_violation[0]->status_chief == 'approved') { echo 'selected'; } ?>>Approved</option>
                      <option value="declined" <?php if ($notice_violation[0]->status_chief == 'declined') { echo 'selected'; } ?>>Declined</option>
                    </select>
                  </div>
                </div>

                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3">Remarks:</label>
                  <div class="col-md-9 col-sm-9">
                    <textarea type="text" class="form-control" name="remarks" rows="7" required></textarea>
                  </div>
                </div>

                <div class="ln_solid"></div>

                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3"></label>
                  <div class="col-md-9 col-sm-9">
                    <button type="submit" class="btn btn-success"><i class="fa fa-pencil-square-o"></i> Update</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

      <?php } else if ($position_id == '11' && $notice_violation[0]->status_chief == 'approved') { ?>
        <div class="x_panel">
          <div class="x_title">
            <h2>Status Update</h2>
            <div class="clearfix"></div>
          </div>

          <div class="x_content approval-info">
            <div class="card form">
              <form class="" action="<?php echo site_url('/noticeofviolation/UpdateStatusDirector'); ?>/<?php echo $notice_violation[0]->nov_id ?>/<?php echo $user_id; ?>" method="post">
                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3">Current Status:</label>
                  <div class="col-md-9 col-sm-12 col-xs-12">
                    <select class="form-control" name="status" required>
                      <option value="pending" <?php if ($notice_violation[0]->status_director == 'pending') { echo 'selected'; } ?> disabled>Pending</option>
                      <option value="approved" <?php if ($notice_violation[0]->status_director == 'approved') { echo 'selected'; } ?>>Approved</option>
                      <option value="declined" <?php if ($notice_violation[0]->status_director == 'declined') { echo 'selected'; } ?>>Declined</option>
                    </select>
                  </div>
                </div>

                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3">Remarks:</label>
                  <div class="col-md-9 col-sm-9">
                    <textarea type="text" class="form-control" name="remarks" rows="7" required></textarea>
                  </div>
                </div>

                <div class="ln_solid"></div>

                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3"></label>
                  <div class="col-md-9 col-sm-9">
                    <button type="submit" class="btn btn-success"><i class="fa fa-pencil-square-o"></i> Update</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      <?php } ?>

      <?php if ($position_id == '10') { ?>
        <div class="x_panel">
          <div class="x_title">
            <h2>Change Assigned Staff</h2>
            <div class="clearfix"></div>
          </div>

          <div class="x_content approval-info">
            <div class="card form">
              <form class="" action="<?php echo site_url('/noticeofviolation/UpdateDepartmentAssigned'); ?>/<?php echo $notice_violation[0]->nov_id ?>/<?php echo $user_id; ?>" method="post">
                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3">Current Department:</label>
                  <div class="col-md-9 col-sm-12 col-xs-12">
                    <select class="form-control" name="department" required>
                      <option selected disabled><?php echo $icir_details[0]->department; ?></option>

                      <?php foreach ($departments as $row) { ?>
                        <?php if ($row->department_name == $icir_details[0]->department) { ?>
                          <?php continue; ?>

                        <?php } else { ?>
                          <option value="<?php echo $row->department_id; ?>"><?php echo $row->department_name; ?></option>
                        <?php } ?>
                      <?php } ?>
                    </select>
                  </div>
                </div>

                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3">Remarks:</label>
                  <div class="col-md-9 col-sm-9">
                    <textarea type="text" class="form-control" name="department-remarks" rows="7" required></textarea>
                  </div>
                </div>

                <div class="ln_solid"></div>

                <div class="form-group row">
                  <label class="col-form-label col-md-3 col-sm-3"></label>
                  <div class="col-md-9 col-sm-9">
                    <button type="submit" class="btn btn-success"><i class="fa fa-pencil-square-o"></i> Update</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      <?php } ?>

      <div class="x_panel">
        <div class="x_title">
          <h2>History Logs</h2>
          <div class="clearfix"></div>
        </div>

        <div class="x_content logs-info scroll">
          <div class="card logs">
            <?php if ($notice_violation[0]->history_logs != '') { ?>
              <ul class="timeline">
                <?php $history_logs_decode = json_decode($notice_violation[0]->history_logs, true); ?>
                <?php foreach (array_reverse($history_logs_decode) as $row => $val) { ?>
                  <li>
                    <p class="m-0 text-<?=($val['status'] != 'approved')? 'danger':'approved';?>"><strong><?php echo $val['status']; ?></strong></p>
                    <p class="m-0">Reviewed by: <?php echo $val['user']; ?> on <?php echo $val['date']; ?></p>
                    <p class="m-0">Remarks: <?php echo $val['comment']; ?></p>
                  </li>
                <?php } ?>
              </ul>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
