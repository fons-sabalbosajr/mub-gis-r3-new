<?php
// $GLOBALS['user_access_lists'] = $user_access_lists;

// echo "<pre>";
// print_r($this->session->userdata());
// exit();

function isSelect($value) {
    $result = '';
    if(array_key_exists($value, $GLOBALS['user_access_lists'])) {
        $result = $GLOBALS['user_access_lists'][$value];
    }
    return $result;
}

$gur = $this->session->userdata('user_role');
$filtered_province 		= $this->session->userdata('province_filter');
$filtered_municipality	= $this->session->userdata('municipality_filter');
$filtered_district		= $this->session->userdata('district_filter');
$filtered_status		= $this->session->userdata('status_filter');
$filtered_nb			= $this->session->userdata('nb_filter');
$filtered_law			= $this->session->userdata('applicable_law_filter');
$filtered_date_from		= $this->session->userdata('date_from_filter');
$filtered_date_to		= $this->session->userdata('date_to_filter');
$filtered_name		= $this->session->userdata('name_filter');

?>
<div class="right_col pageId {pageId}" role="main" id="{pageId}">
	<div class="row">
		<div class="col-12">
			<div class="x_panel est_filter">
        <div class="row x_title">
					<div class="col-md-6">
						<h2>Filter Records</h2>
					</div>
					<!-- <div class="col-md-5 col-sm-12 col-xs-12">
						<button type="button" class="btn btn-success pull-right" data-toggle="modal" data-target="#addEstablishment"
							data-whatever="@mdo">
							<i class="fa fa-plus"></i> Add New
						</button>
					</div> -->
				</div>

				<div class="row x_content">
					<?php // echo "<pre>"; print_r($this->session->userdata()); echo "</pre>"; ?>
					<!-- Search form -->
          <form method="post" enctype="multipart/form-data">
            <div class="col-md-4">
              <label for="province">Province:</label>
              <select class="form-control select optional filter_province_" name="province" id="all_province">
                <option disabled value="" <?= (isset($filtered_province)) ? '' : 'selected' ?> > All </option>
                <?php foreach ($all_provinces as $key => $val ) : ?>
                  <option value="<?=$val->id?>" <?= ($filtered_province == $val->id) ? 'selected' : '' ?> >
                    <?=$val->province?>
                  </option>
                <?php endforeach ?>
              </select>
              <div class="messages"></div>
            </div>
            <div class="col-md-4">
              <label for="municipality">Municipality:</label>
              <select class="form-control select optional filter_municipality_" name="municipality" id="all_municipality">
                <option disabled value="" <?= (isset($filtered_municipality)) ? '' : 'selected' ?> > All </option>
                <?php foreach ($all_municipality as $key => $val ) : ?>
                  <option value="<?=$val->id?>" <?= ($filtered_municipality == $val->id) ? 'selected' : '' ?> >
                    <?=$val->municipality?>
                  </option>
                <?php endforeach ?>
              </select>
              <div class="messages"></div>
            </div>

            <div class="col-md-4">
              <label for="district">District:</label>
              <select class="form-control select optional" name="district" id="all_district">
                <option disabled value="" <?= (isset($filtered_district)) ? '' : 'selected' ?> > All </option>
                <?php foreach ($all_district as $key => $val ) : ?>
                  <option value="<?=$val->district?>" <?= ($filtered_district == $val->district) ? 'selected' : '' ?> >
                    <?=$val->district?>
                  </option>
                <?php endforeach ?>
              </select>
              <div class="messages"></div>
            </div>

            <div class="col-md-8">
              <label for="nb_subtype">Nature of Business:</label>
              <select class="form-control select optional" name="nb_subtype" id="all_nb_subtype">
                <option disabled value="" <?= (isset($filtered_nb)) ? '' : 'selected' ?> > All </option>
                <?php foreach ($all_nb_subtype as $key => $val ) : ?>
                  <option value="<?=$val->id?>" <?= ($filtered_nb == $val->id) ? 'selected' : '' ?> >
                    <?=$val->subtype?>
                  </option>
                <?php endforeach ?>
              </select>
              <div class="messages"></div>
            </div>

            <div class="col-md-2">
              <label for="applicable_law">Applicable Law:</label>
              <select class="form-control select optional" name="applicable_law" id="all_applicable_law">
                <option disabled value="" <?= (isset($filtered_law)) ? '' : 'selected' ?> > All </option>
                <?php foreach ($all_applicable_law as $key => $val ) : ?>
                  <option value="<?=$val->id?>" <?= ($filtered_law == $val->id) ? 'selected' : '' ?> >
                    <?=$val->law?>
                  </option>
                <?php endforeach ?>
              </select>
              <div class="messages"></div>
            </div>

            <div class="col-md-2">
              <label for="status">Status:</label>
              <select class="form-control select optional" name="status" id="all_status">
                <option disabled value="" <?= (isset($filtered_status)) ? '' : 'selected' ?> > All </option>
                <?php foreach ($all_status as $key => $val ) : ?>
                  <option value="<?=$val->status?>" <?= ($filtered_status == $val->status) ? 'selected' : '' ?> >
                    <?=ucfirst($val->status)?>
                  </option>
                <?php endforeach ?>
              </select>
              <div class="messages"></div>
            </div>

            <div class="col-md-5">
              <label for="applicable_law">Date:</label>
              <input class="form-control" type="text" name="date" id="date_filter" placeholder="<?= ($filtered_date_from) ? $filtered_date_from.' to '.$filtered_date_to : 'Select Date Range' ?>">
              <div class="messages"></div>
            </div>

            <div class="col-md-5">
              <label for="name">Establishment Name:</label>
              <input class="form-control" type="text" name="name" value="<?= (isset($filtered_name)) ? $filtered_name : '' ?>">
              <div class="messages"></div>
            </div>

            <div class="col-md-1">
              <label>&nbsp;</label>
              <input type="submit" name="submitFilter" class="btn btn-info" value="Filter">
            </div>

            <div class="col-md-1">
              <label>&nbsp;</label>
              <input type="submit" name="submitFilterReset" class="btn btn-outline-secondary" value="Reset">
            </div>

						<!-- <div class="col-md-2 col-sm-12 col-xs-12">
							<div class="form-group select optional filterBy_status">
								<select class="form-control select optional" name="status" id="filter_status">
									<option disabled value="" selected> Select Status</option>
										<option value="">All Status</option>
										<option value="pending">Pending</option>
										<option value="approved">Approved</option>
										<option value="denied">Denied</option>
                                        <option value="no-icir">No ICIR</option>
								</select>
                                <div class="messages"></div>
							</div>
						</div> -->
					</form>
                </div>

            </div>
        </div>
    </div>

	<div class="loading" style="text-align: center;"></div>

	<div class="row" id="table-list">
		<div class="col-12">
			<div class="x_panel est_records">
				<div class="row x_title">
					<div class="col-md-6">
						<h2>{title}</h2>
					</div>
					<div class="col-md-6 col-sm-12 col-xs-12">
						<button type="button" class="btn btn-success pull-right" data-toggle="modal" data-target="#addEstablishment"
							data-whatever="@mdo">
							<i class="fa fa-plus"></i> Add New
						</button>
					</div>
				</div>
				<div class="row x_content">
					<div class="col-sm-12 table-responsive">
						<table id="establishments-table" class="table table-striped jambo_table establishments-table-lists">
							<thead>
								<tr>
									<th>Name of Establishment</th>
									<th>Address</th>
									<th>Nature of Business</th>
									<th>ICIR Status</th>
									<th>Date</th>
									<th class="actions" colspan="2">Actions</th>
								</tr>
							</thead>
							<tbody id="establishments-list">
								<?php // echo "<pre>"; print_r($establishments); echo "</pre>"; ?>
								<?php // echo "<pre>"; print_r($this->session->userdata()); echo "</pre>"; ?>
								<?php if(is_array($establishments) || is_object($establishments)): ?>
									<?php foreach ($establishments as $item): ?>
										<tr>
											<td><?=$item['name'] ?></td>
											<td><?=$item['barangay'] ?>, <?=$item['municipality_name'] ?>, <?=$item['province_name'] ?></td>
											<td><?=$item['type_name']?><br>
												<?=$item['subtype_name']?><br>
												<?=($item['specific_subtype_code'])?$item['specific_subtype_name']:''?><br>
											</td>
											<td class='est-status <?=$item['status'] ?>'>
												<?=($item['status']) ? '<span>'.$item['status'].'</span>':'';?>
											</td>
											<!-- <td><?//= isset($item['date_created']) ? date('M d Y', strtotime($item['date_created'])) : " - " ?></td> -->
											<td><?= isset($item['date_created']) ? $item['date_created'] : " - " ?></td>
											<td class="action">
												<a  class="btn btn-info btn-xs" href="{base_url}establishments/view/<?=$item['establishment_id']?>">
													<i class="fa fa-eye"></i> View
												</a>
												<a  class="btn btn-danger btn-xs" id="deleteEstablishmentBtn" data-toggle="modal"
													data-target="#deleteEstablishment" data-url="{base_url}establishments/"
													data-id="<?=$item['establishment_id']?>" data-name="<?=$item['name']?>">
													<i class="fa fa-trash"></i> Delete
												</a>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<?php // echo "<pre>"; print_r($establishments); echo "</pre>"; ?>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
					<div class="col-sm-12" id="establishment-table-pagination">
						<?=$pagination?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Delete modal -->
<div class="modal fade" id="deleteEstablishment" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<h4 class="modal-title" id="exampleModalCenterTitle">Delete Confirmation</h4>
			</div>
			<div class="modal-body">
				<p>Are you sure you want to delete <strong class="est-name"></strong>?</p>
			</div>
			<div class="modal-footer">
				<input id="del_establishment" type="hidden" name="establishment_id">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<a class="btn btn-danger btn-submit" id="deleteEstablishmentLink" href=""> Delete </a>
				<!-- <button type="submit" class="btn btn-danger btn-submit">Delete</button> -->
			</div>
		</div>
	</div>
</div>
<!-- end.Delete modal -->


<!-- Add modal -->
<div class="modal fade" id="addEstablishment" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<h4 class="modal-title" id="exampleModalCenterTitle">Create New Establishment</h4>
			</div>
			<div class="modal-body">
				<form id="formEstablishments" class="form-horizontal form-label-left" method="POST" enctype="multipart/form-data"
					  action="{base_url}establishments/create">
					<div class="form-group">
						<div class="col-md-12">
							<label class="control-label">Name of Establishment:</label>
							<input type="text" class="form-control" name="establishment_name" value="<?php ?>" required>
							<div class="messages"></div>
						</div>
					</div>
					<div class="form-group">
						<div class="col-md-12">
							<label class="control-label">Proponent:</label>
							<input type="text" class="form-control" name="proponent" value="<?php ?>" required>
							<div class="messages"></div>
						</div>
					</div>
					<div class="form-group">
						<div class="col-md-12">
							<label class="control-label">Address:</label>
							<input type="text" class="form-control" name="establishment_address_brgy" value="<?php ?>" required>
							<div class="messages"></div>
						</div>
					</div>
					<div class="form-group">
						<div class="col-md-12">
							<label class="control-label">Province:</label>
							<select class="form-control" name="establishment_address_province" id="establishment_address_province" required>
								<option disabled value="" selected>Select Province</option>

								<?php foreach ($all_provinces as $key => $val ) : ?>
									<option value="<?=$val->id?>"><?=$val->province?></option>
								<?php endforeach ?>
							</select>
							<div class="messages"></div>
						</div>
					</div>
					<div class="form-group">
						<div class="col-md-12">
							<label class="control-label">City / Municipality:</label>
							<select class="form-control" name="establishment_address_municipality" id="establishment_address_municipality" required>
								<option disabled value="" selected>Select City / Municipality</option>

								<?php foreach ($all_municipality as $key => $val ) : ?>
									<option value="<?=$val->id?>"><?=$val->municipality?></option>
								<?php endforeach ?>
							</select>
							<div class="messages"></div>
						</div>
					</div>
					<div class="ln_solid"></div>
					<div class="form-group">
						<div class="col-md-12">
							<label class="control-label">Select Assigned Inspector:</label>
							<select class="select2_single form-control" data-live-search="true" tabindex="-1" name="assigned_inspector" id="assigned_inspector">
								<option disabled value="" selected> Select Inspertor</option>
								<?php foreach ($inspectors_lists as $item) { ?>
									<option value="<?=$item->user_id?>"><?=$item->firstname.' '.$item->lastname?></option>
								<?php } ?>
							</select>
							<div class="messages"></div>
						</div>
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
<!-- end.Add modal -->
