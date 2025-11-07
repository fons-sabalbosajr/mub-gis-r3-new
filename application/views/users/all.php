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
    <div class="row" id="table-list">
        <div class="col-12">
            <div class="x_panel">
                <div class="row x_title">
                    <div class="col-md-6">
                        <h2>{title}</h2>
                    </div>
                    <div class="col-md-6">
                        <a href="{base_url}users/add" class="btn btn-success pull-right">Add User</a>
                        <div class="clearfix"></div>
                    </div>
                </div>
				<div class="row x_content">
					<div class="col-sm-12 table-responsive">
                        <table id="users-table" class="table table-striped users-table-lists table-bordered">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Email</th>
                                    <th>Date Created</th>
                                    <th class="actions">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $item) { ?>
                                <tr>
                                    <td><?=$item->username?></td>
                                    <td class="text-left user-names"><?=$item->lastname?>, <?=$item->firstname?></td>
                                    <td><?=$item->position_name?></td>
                                    <td><?=$item->email?></td>
                                    </td>
                                    <td><?=date('m/d/Y', strtotime( $item->date_created ) )?></td>
                                    <td class="action">
                                        <a href="{base_url}users/edit/<?=$item->user_id?>" class="btn btn-info btn-xs">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <a class="btn btn-danger btn-xs" id="deleteUserBtn" data-toggle="modal" data-target="#deleteUser" data-id="<?=$item->user_id?>">
                                            <i class="fa fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                        <div class="col-sm-12" id="users-table-pagination">
                            <?=$pagination?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Delete modal -->
        <div class="modal fade" id="deleteUser" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form action="{base_url}users/delete" method="POST" enctype="multipart/form-data">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                            <h4 class="modal-title" id="exampleModalLabel">Delete Confirmation</h4>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to delete this user?</p>
                        </div>
                        <div class="modal-footer">
                            <input id="del_userId" type="hidden" name="userid">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- end.Delete modal -->
    </div>
</div>
<!-- <div class="modal fade bd-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <a href="{base_url}users/delete"></a>
      </div>
    </div>
    </div> -->

