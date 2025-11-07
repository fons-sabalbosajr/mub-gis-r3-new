<?php 
// $GLOBALS['user_access_lists'] = $user_access_lists;

// echo "<pre>";
// print_r($users);
// exit();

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
        <div class="col-md-12 col-sm-6 col-xs-12">
            <div class="x_panel">
                <!--<div class="col-md-9">
                    <form action="" id="establishments_filtering">
                        <div class="col-md-3">
                            <div class="form-group select optional bank_account_filters_status">
                                <i class="fa fa-filter"></i> Filter by CIR:
                                <select class="form-control select optional"
                                    name="bank_account_filters[status]" id="bank_account_filters_status">
                                    <option value=""></option>
                                    <option value="0">ICIR</option>
                                    <option value="1">EIA</option>
                                    <option value="2">Air Quality Management</option>
                                    <option value="3">Hazardous Waste Generators</option>
                                    <option value="4">Water Quality Management</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>-->
                <div class="col-md-3">
                    <div class="pull-left">
                        <i class="fa fa-search"></i> Search: <input class="form-control" id="search-filtering" type="text">
                    </div>
                </div>
            </div>
        </div>
    </div>
	<div class="row" id="table-list">
		<div class="col-md-12 col-sm-6 col-xs-12">
			<div class="x_panel">
				<div class="row x_title">
					<div class="col-md-6">
						<h2>{title}</h2>
					</div>
				</div>
				<div class="row x_content">
					<div class="col-sm-12 table-responsive">
						<table id="establishments-table" class="table table-striped establishments-table-lists">
							<thead>
								<tr>
									<th>Name of Establishment</th>
									<th>Permit Name</th>
									<th>Date Issued</th>
									<th>Date Expired</th>
									<th class="actions" colspan="2">Actions</th>
								</tr>
							</thead>
							<tbody id="establishments-list">
							<?php foreach ($exppermits as $item): ?>
									<tr>
										<td><?= $item->name ?></td>
										<td><?= $item->permit_name ?></td>
										<td><?= $item->date_issue ?></td>
										<td><?= isset($item->expiry_date) ? date('M d Y', strtotime($item->expiry_date)) : " - " ?></td>
										<td class="action">
											<a  class="btn btn-info btn-xs" href="{base_url}establishments/view/<?=$item->establishment_id?>">
												<i class="fa fa-eye"></i> View
											</a>

											<a  class="btn btn-danger btn-xs" id="deleteEstablishmentBtn"
												data-toggle="modal" data-target="#deleteEstablishment" data-url="{base_url}establishments/"
												data-id="<?=$item->establishment_id?>" data-name="<?=$item->name?>">
												<i class="fa fa-trash"></i> Delete
											</a>
										</td>
									</tr>
								<?php endforeach; ?>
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
