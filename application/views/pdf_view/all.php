<div class="right_col pageId {pageId}" role="main" id="{pageId}">
	<div class="row">
		<div class="col-12">
			<div class="x_panel">
				<div class="row x_title">
					<div class="col-md-6">
						<h2>Filter Records</h2>
					</div>
				</div>

				<div class="row x_content">
          <form action="<?php echo site_url('/noticeofviolation/searching'); ?>" method="post">
            <div class="col-md-3">
              <label for="province">Province:</label>
              <select id="province" class="form-control filter_province_" name="province">
                <option value="all" selected>All</option>
                <?php foreach ($provinces as $row) { ?>
                  <option value="<?php echo $row->id; ?>"><?php echo $row->province; ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-md-4">
              <label for="municipality">Municipality:</label>
              <select id="municipality" class="form-control filter_municipality_" name="municipality">
                <option value="all" selected>All</option>
                <?php foreach ($municipalities as $row) { ?>
                  <option value="<?php echo $row->municipality; ?>"><?php echo $row->municipality; ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-md-5">
              <label for="district">District:</label>
              <select id="district" class="form-control" name="district">
                <option value="all" selected>All</option>
                <?php foreach ($districts as $row) { ?>
                  <option value="<?php echo $row->district; ?>"><?php echo $row->district; ?></option>
                <?php } ?>
              </select>
            </div>

            <div class="col-md-5">
              <label for="law">Applicable Law:</label>
              <select id="law" class="form-control" name="law">
                <option value="all" selected>All</option>
                <option value="1">PD 1586</option>
                <option value="2">RA 6969</option>
                <option value="3">RA 8749</option>
                <option value="4">RA 9275</option>
                <option value="5">RA 9003</option>
              </select>
            </div>

            <div class="col-md-5">
              <label for="date">Date:</label>
              <input type="date" id="date" class="form-control" name="date">
            </div>

            <div class="col-md-1">
              <label>&nbsp;</label>
              <button type="submit" class="btn btn-info btn-block" style="display: block;">Filter</button>
            </div>

            <div class="col-md-1">
              <label>&nbsp;</label>
              <button type="reset" class="btn btn-block" style="display: block;">Reset</button>
            </div>
          </form>
        </div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-12">
			<div class="x_panel">
				<div class="row x_title">
					<div class="col-md-6">
						<h2>{title}</h2>
					</div>
				</div>

				<div class="row x_content">
					<div class="col-sm-12 table-responsive">
						<table class="table table-striped table-bordered jambo_table">
							<thead>
								<tr>
									<th>Name of Establishment</th>
									<th>Address</th>
									<th>Staff Status</th>
									<th>Chief Status</th>
									<th>Director Status</th>
									<th class="actions" colspan="2">Actions</th>
								</tr>
							</thead>

							<tbody>
                <?php foreach ($nov as $row) { ?>
                  <tr>
                    <td><?php echo $row->name; ?></td>
                    <td><?php echo $row->barangay; ?>, <?php echo $row->municipality; ?>, <?php echo $row->province; ?></td>
                    <td><?php echo ucfirst($row->status_staff); ?></td>
										<td><?php echo ucfirst($row->status_chief); ?></td>
                    <td><?php echo ucfirst($row->status_director); ?></td>
                    <td>
                      <a  class="btn btn-info btn-xs" href="{base_url}noticeofviolation/view/<?php echo $row->nov_id; ?>"><i class="fa fa-eye"></i> View</a>
                    </td>
                  </tr>
                <?php } ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
