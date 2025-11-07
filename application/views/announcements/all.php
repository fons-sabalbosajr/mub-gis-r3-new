<div class="right_col" role="main" id="{pageId}">
  <div class="row">
    <div class="col-12">
      <div class="x_panel">
        <div class="row x_title">
          <div class="col-md-6">
            <h2>{title}</h2>
          </div>

          <?php $position_id = $permission[0]->position_id; ?>

          <?php if ($position_id == 2 || $position_id == 3 || $position_id == 4 || $position_id == 5) { ?>
            <div class="col-md-6">
  						<button type="button" class="btn btn-success pull-right" data-toggle="modal" data-target="#addAnnouncement"
  							data-whatever="@mdo">
  							<i class="fa fa-plus"></i> Add New
  						</button>
  					</div>

            <div class="modal fade" id="addAnnouncement" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                  <form method="post" action="<?php echo site_url('/announcements/insert'); ?>">
                    <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>

              				<h4 class="modal-title" id="exampleModalCenterTitle">Create New Announcement</h4>
              			</div>

                    <div class="modal-body">
                      <div class="form-group">
                        <label for="announcement_title" class="control-label">Title of Announcement:</label>
                        <input type="text" class="form-control" name="announcement_title" id="announcement_title" required>
                      </div>

                      <div class="form-group">
                        <label for="announcement_message" class="control-label">Message:</label>
                        <textarea class="form-control" name="announcement_message" id="announcement_message" rows="8" required></textarea>
                      </div>
                    </div>

                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                      <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                  </form>
            		</div>
            	</div>
            </div>
          <?php } ?>
        </div>

        <div class="row x_content">
          <div class="col-sm-12 table-responsive">
            <?php if ($position_id == 2 || $position_id == 3 || $position_id == 4 || $position_id == 5) { ?>
              <table class="table table-striped table-bordered jambo_table">
                <thead>
                  <tr class="row">
                    <th class="col-sm-3">Title</th>
                    <th class="col-sm-5">Message</th>
                    <th class="col-sm-2">Date Announced</th>
                    <th class="col-sm-2">Actions</th>
                  </tr>
                </thead>

                <tbody>
                  <?php foreach ($announcements as $row) { ?>
                    <tr class="row">
                      <td class="col-sm-3"><?php echo $row->title; ?></td>
                      <td class="col-sm-5"><?php echo $row->message; ?></td>
                      <td class="col-sm-2"><?php echo date('F d, Y h:i a', strtotime($row->date_created)); ?></td>
                      <td>
                        <a class="btn btn-warning btn-xs" data-toggle="modal" data-target="#editAnnouncement-<?php echo $row->announcement_id; ?>">
  												<i class="fa fa-eye"></i> Edit
  											</a>

                        <a class="btn btn-danger btn-xs" data-toggle="modal" data-target="#deleteAnnouncement-<?php echo $row->announcement_id; ?>">
  												<i class="fa fa-trash"></i> Delete
  											</a>
                      </td>
                    </tr>

                    <div class="modal fade" id="editAnnouncement-<?php echo $row->announcement_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <form method="post" action="<?php echo site_url('/announcements/update'); ?>/<?php echo $row->announcement_id; ?>">
                            <div class="modal-header">
                      				<h4 class="modal-title" id="exampleModalCenterTitle">Edit Announcement</h4>
                      			</div>

                            <div class="modal-body">
                              <div class="form-group">
                                <label for="announcement_title" class="control-label">Title of Announcement:</label>
                                <input type="text" class="form-control" name="announcement_title" id="announcement_title" value="<?php echo $row->title; ?>" required>
                              </div>

                              <div class="form-group">
                                <label for="announcement_message" class="control-label">Message:</label>
                                <textarea class="form-control" name="announcement_message" id="announcement_message" rows="8" required><?php echo $row->message; ?></textarea>
                              </div>
                            </div>

                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                              <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                          </form>
                    		</div>
                    	</div>
                    </div>

                    <div class="modal fade" id="deleteAnnouncement-<?php echo $row->announcement_id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <form method="post" action="<?php echo site_url('/announcements/delete'); ?>/<?php echo $row->announcement_id; ?>">
                            <div class="modal-header">
                      				<h4 class="modal-title" id="exampleModalCenterTitle">Delete Announcement</h4>
                      			</div>

                            <div class="modal-body">
                              Are you sure you want to delete <strong><?php echo $row->title; ?></strong> permanently?
                            </div>

                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                              <button type="submit" class="btn btn-danger">Delete</button>
                            </div>
                          </form>
                    		</div>
                    	</div>
                    </div>
                  <?php } ?>
                </tbody>
              </table>

            <?php } else { ?>
              <table class="table table-striped table-bordered jambo_table">
                <thead>
                  <tr class="row">
                    <th class="col-sm-3">Title</th>
                    <th class="col-sm-6">Message</th>
                    <th class="col-sm-3">Date Announced</th>
                  </tr>
                </thead>

                <tbody>
                  <?php foreach ($announcements as $row) { ?>
                    <tr class="row">
                      <td class="col-sm-3"><?php echo $row->title; ?></td>
                      <td class="col-sm-6"><?php echo $row->message; ?></td>
                      <td class="col-sm-3"><?php echo date('F d, Y h:i a', strtotime($row->date_created)); ?></td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
