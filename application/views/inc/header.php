<?php
$gur = $this->session->userdata('user_role'); // global user role

// echo $this->session->userdata('user_id')."<br>";
// echo $this->session->userdata('user_action_level');
// exit();
$user_position_id = $this->session->userdata('user_position_id');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <!-- Meta, title, CSS, favicons, etc. -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>MBU-GIS</title>
        <!-- Bootstrap -->
        <link href="{base_url}assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link href="{base_url}assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
        <!-- NProgress -->
        <link href="{base_url}assets/vendors/nprogress/nprogress.css" rel="stylesheet">
        <!-- iCheck -->
        <link href="{base_url}assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
        <!-- Switchery -->
        <link href="{base_url}assets/vendors/switchery/dist/switchery.min.css" rel="stylesheet">
        <!-- bootstrap-wysiwyg -->
        <link href="{base_url}assets/vendors/google-code-prettify/bin/prettify.min.css" rel="stylesheet">
        <!-- Datatables -->
        <link href="{base_url}assets/vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
        <link href="{base_url}assets/vendors/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
        <link href="{base_url}assets/vendors/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
        <link href="{base_url}assets/vendors/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
        <link href="{base_url}assets/vendors/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">
        <!-- bootstrap-daterangepicker -->
        <link href="{base_url}assets/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
        <!-- FullCalendar -->
        <link href="{base_url}assets/vendors/fullcalendar/dist/fullcalendar.min.css" rel="stylesheet">
        <link href="{base_url}assets/vendors/fullcalendar/dist/fullcalendar.print.css" rel="stylesheet" media="print">
        <!-- bootstrap-progressbar -->
        <link href="{base_url}assets/vendors/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
        <!-- JQVMap -->
        <link href="{base_url}assets/vendors/jqvmap/dist/jqvmap.min.css" rel="stylesheet"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.4/css/bootstrap-select.min.css">
        <!-- Custom Theme Style -->
        <link href="{base_url}assets/build/css/custom.css?v=<?=time()?>" rel="stylesheet">
        <link href="{base_url}assets/build/css/style.css?v=<?=time()?>" rel="stylesheet">
        <link href="{base_url}assets/css/main.css?v=<?=time()?>" rel="stylesheet">

        <script type="text/javascript">
            var baseURL= "<?php echo base_url();?>";
        </script>

        <script src="{base_url}assets/js/main.js" type="text/javascript"></script>
    </head>
    <body class="nav-md">
        <div class="container body">
        <div class="main_container">
        <div class="col-md-3 left_col">
            <div class="left_col scroll-view">
                <div class="navbar nav_title" style="border: 0;">
                    <a href="{base_url}" class="site_title"><img src="{base_url}/assets/images/logo.png" style="width:60px;"> <span>{app_name_sub}</span></a>
                </div>
                <div class="clearfix"></div>
                <!-- menu profile quick info -->
                <div class="profile clearfix">
                    <div class="profile_pic">
                        <!-- <img src="{base_url}assets/images/img.jpg" alt="..." class="img-circle profile_img"> -->
                        <i class="fa fa-user-circle-o"></i>
                    </div>
                    <div class="profile_info">
                        <span>Welcome,</span>
                        <h2><?=$this->session->userdata('user_fullname')?></h2>
                        <h3><?=$this->session->userdata('user_department');?></h3>
                    </div>
                </div>
                <!-- /menu profile quick info -->
                <br />
                <!-- sidebar menu -->
                <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
                    <div class="menu_section">
                        <h3>General</h3>
                        <ul class="nav side-menu">
                            <li><a href="{base_url}"><i class="fa fa-home"></i> Dashboard  </a> </li>
                            <li>
                                <a><i class="fa fa-building"></i> Establishments <span class="fa fa-chevron-down"></span></a>
                                <ul class="nav child_menu">
                                    <li><a href="{base_url}establishments">All Establishments</a></li>
                                    <li><a href="{base_url}permits">Expired Permits
                                    </a></li>
                                </ul>
                            </li>
                            <!-- <li><a href="{base_url}map"><i class="fa fa-map"></i> Map Views </a> </li>
                            <li><a href="{base_url}noticeofviolation"><i class="fa fa-tasks"></i> Notice of Violation </a> </li> -->
                            <?php if($user_position_id != 1 || $user_position_id != 9 || $user_position_id != 10 || $user_position_id != 11) { // system admin ?>
                                <li><a href="{base_url}announcements"><i class="fa fa-bullhorn"></i> Announcements </a> </li>
                            <?php } ?>
                            <?php if($user_position_id == 12) { // system admin ?>
                                <li>
                                    <a><i class="fa fa-users"></i> Manage users <span class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu">
                                        <li><a href="{base_url}users">All users</a></li>
                                        <li><a href="{base_url}users/add">Add users</a></li>
                                    </ul>
                                </li>
                            <?php } ?>
                            <li><a href="{base_url}report"><i class="fa fa-tasks"></i> Report  </a> </li>
                        </ul>
                    </div>
                </div>
                <!-- /sidebar menu -->
                <!-- /menu footer buttons -->
                <!-- /menu footer buttons -->
            </div>
        </div>
        <!-- top navigation -->
        <div class="top_nav">
            <div class="nav_menu">
                <nav>
                    <div class="nav toggle">
                        <a id="menu_toggle"><i class="fa fa-bars"></i></a>
                    </div>
                    <ul class="nav navbar-nav navbar-right row" style="width: 94%;">
					<li class="col-md-9" style="
							float: left;
							font-size: 19px;
							font-weight: 600;
							margin-top: 14px;
							text-align: center;
                        ">{app_name}
                        <?php
                        if($this->session->userdata('region')) {
                            echo '- '.$this->session->userdata('region');
                        }
                        ?></li>

						<li class="col-md-1"><a href="{base_url}secure/logout" style="float:right;padding-right:0;padding-left:0;"><i class="fa fa-sign-out"></i> Log Out</a></li>
                        <!-- Start Notifcation -->
                        <!-- <li role="presentation" class="nav-item dropdown col-md-1" id="notifButton">
                            <a href="javascript:;" class="dropdown-toggle info-number" id="navbarDropdown1" data-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-bell"></i>
                            <span class="badge bg-green" style="right: 25px;" id="notifCount"></span>
                            </a>
                            <ul class="dropdown-menu list-unstyled msg_list" role="menu" aria-labelledby="navbarDropdown1" x-placement="top-start" style="position: absolute; will-change: transform; top: 63px; left: 0px; transform: translate3d(-139px, -8px, 0px);">
                                <?php foreach ($exppermits as $item): ?>
                                    <li class="nav-item">
                                        <a href="{base_url}establishments/view/<?=$item->establishment_id?>" class="dropdown-item">
                                            <span>
                                            <span><?=$item->permit_name?></span>
                                            </span>
                                            <span class="message">
                                                <?=$item->name?>
                                            </span>
                                            <span class="message">
                                                Expiry Date: <?=$item->expiry_date?>
                                            </span>
                                        </a>
                                    </li>
								<?php endforeach; ?>

                                <!--<li class="nav-item">
                                    <a class="dropdown-item">
                                    <span class="image"><img src="images/img.jpg" alt="Profile Image"></span>
                                    <span>
                                    <span>John Smith</span>
                                    <span class="time">3 mins ago</span>
                                    </span>
                                    <span class="message">
                                    Film festivals used to be do-or-die moments for movie makers. They were where...
                                    </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="dropdown-item">
                                    <span class="image"><img src="images/img.jpg" alt="Profile Image"></span>
                                    <span>
                                    <span>John Smith</span>
                                    <span class="time">3 mins ago</span>
                                    </span>
                                    <span class="message">
                                    Film festivals used to be do-or-die moments for movie makers. They were where...
                                    </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="dropdown-item">
                                    <span class="image"><img src="images/img.jpg" alt="Profile Image"></span>
                                    <span>
                                    <span>John Smith</span>
                                    <span class="time">3 mins ago</span>
                                    </span>
                                    <span class="message">
                                    Film festivals used to be do-or-die moments for movie makers. They were where...
                                    </span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <div class="text-center">
                                        <a href="{base_url}permits" class="dropdown-item">
                                        <strong>See All Expired Permits</strong>
                                        <i class="fa fa-angle-right"></i>
                                        </a>
                                    </div>
                                </li>
                            </ul>
                        </li> -->
                    </ul>
                </nav>
            </div>
        </div>
        <!-- /top navigation -->
        <!-- COMMON HEADER END HERE -->
