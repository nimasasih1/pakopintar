<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>PAKO PINTAR</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="<?php echo base_url();?>assets/img/brand/logo.png" type="image/png">
	<link href="<?= base_url('assets/') ?>vendor/video-js/video-js.min.css" rel="stylesheet" />
	<link href="<?= base_url('assets/') ?>vendor/video-js/theme/fantasy/index.css" rel="stylesheet" />
	<link href="<?= base_url(); ?>assets/vendor/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css" rel="stylesheet" > 

	<!-- Fonts and icons -->
	<script src="<?= base_url(); ?>assets/js/plugin/webfont/webfont.min.js"></script>
	
	<script>
		WebFont.load({
			google: {"families":["Lato:300,400,700,900"]},
			custom: {"families":["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"], urls: ['<?= base_url(); ?>assets/css/fonts.min.css']},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
	</script>

	<!-- CSS Files -->
	<link rel="stylesheet" href="<?= base_url(); ?>assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?= base_url(); ?>assets/css/atlantis.css">
	<!-- CSS Just for demo purpose, don't include it in your project -->
	<link rel="stylesheet" href="<?= base_url(); ?>assets/css/d_admin.css">
	<link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/nucleo/css/nucleo.css" type="text/css">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap/bootstrap-select.min.css" type="text/css"> 
	<!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/pakopintar.css" type="text/css">  -->

	<style>
		table {
			white-space: nowrap !important;
		}

        body{
            background-image: url('<?= base_url('assets/img/bg.png') ?>');
            background-size: 30% auto; 
			background-attachment: fixed;
        }
        
        input {
            border-radius: 20px !important;
        }

        .card {
            box-shadow: rgba(0, 0, 0, 0.2) 0px 18px 50px -10px;
        }
	</style>
</head>
<body>
	<div class="wrapper">
		<div class="main-header ">
			<!-- Logo Header -->
			<div class="logo-header" data-background-color="blue">
				
				<a href="<?=base_url('app/index');?>" class="logo">
					<span style="color: #fff;font-weight: bolder;">PAKO PINTAR</span>
				</a>
				<!-- <button class="navbar-toggler sidenav-toggler ml-auto" id="btn_toggle" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon">
						<i class="icon-menu"></i>
					</span>
				</button> -->
				<button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
				<!-- <div class="nav-toggle">
					<button class="btn btn-toggle toggle-sidebar">
						<i class="icon-menu"></i>
					</button>
				</div> -->
			</div>
			<!-- End Logo Header -->

			<!-- Navbar Header -->
			<nav class="navbar navbar-header navbar-expand-lg" data-background-color="blue2">
				
				<div class="container-fluid">
				</div>
			</nav>
			<!-- End Navbar -->
		</div>

		<div style="height:12%;"></div>
        <div class="container-fluid">
            <div class="page-inner" style="padding-top: 0px;">
                <div class="row">
                    <div class="col-lg-11 ml-auto mr-auto">
                        <div class="card" style="border-radius:15px !important;">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12 text-center">
                                        <h1><b>APPROVAL</b></h1>
                                    </div>
                                    <!-- <div class="col-12 text-center">
                                        <span class="badge badge-primary">APPROVAL</span>
                                    </div> -->
                                    <hr width="70%">
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-1">
                                                <img src="<?= base_url('assets/img/logo-form.png') ?>" class="img-fluid" alt="logo">  
                                            </div>
                                            <div class="col">
                                                <tr>
                                                    <td>PT.INKOASKU - PT.PAKOAKUINA</td><br>
                                                    <td>Jl. Gaya Motor Raya - Sunter II; Jakarta-Indonesia. Telp. 651-1228 Fax. 6507502</td><br>
                                                    <td>Jl. Surya Madya III, Kav I-35, Kawasan Industri Suryacipta, Karawang Timur. Jawa Barat Telp : (0267) 440710   Fax : (0267) 440665</td>
                                                </tr>
                                            </div>
                                        </div>
                                    </div>
                                    <hr width="90%">
                                    <div class="col-12 text-center mt-2">
                                        <h2>ASSESSMENT REQUEST <u><?= $data[0]['type'] ?></u></h2>
                                    </div>
                                    <hr width="90%">
                                    <div class="col-12">
                                        <table>
                                            <tr>
                                                <td>Pemohon</td>
                                                <td>:</td>
                                                <td><?= $data[0]['requester'] ?></td>
                                            </tr>
                                            <tr>
                                                <td>Departement</td>
                                                <td>:</td>
                                                <td><?= $data[0]['UNIT_NAME'] ?></td>
                                            </tr>
                                            <tr>
                                                <td>Periode (Tahun)</td>
                                                <td>:</td>
                                                <td><?= $data[0]['period'] ?></td>
                                            </tr>
                                        </table>
                                        <div class="font-weight-bold mt-3">
                                            <td><u>PT PAKOAKUINA 2W/PT PAKOAKUINA 4W/INKOASKU</u>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-3">
                                        <form method="POST" action="<?= base_url('page/approve_/'.$data[0]['next_apv'].'/'.$id_notif) ?>">
                                        <div class="table-responsive">
                                            <table class="table text-center">
                                                <thead class="thead-light text-white">
                                                    <tr>
                                                        <th>NPK</th>
                                                        <th>NAME</th>
                                                        <th>JOB AREA</th>
                                                        <th>LEVEL</th>
                                                        <th>SUB GRADE</th>
                                                        <th>POSITION</th>
                                                        <th>REASON</th>
                                                        <th>PLANNING LEVEL</th>
                                                        <th>PLANNING POSITION</th>
                                                        <th>BILLING ADDRES</th>
                                                        <th>SUB AREA</th>
                                                        <th>STATUS</th>
                                                        <th>DESC</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $no=0; foreach($data as $value){ ?>
                                                        <tr class="<?= $value['curr_status'] == 'N' ? 'text-danger' : null ?>">
                                                            <td><?= $value['npk'] ?></td>
                                                            <td><?= $value['name'] ?></td>
                                                            <td><?= $value['job_area'] ?></td>
                                                            <td><?= $value['level'] ?></td>
                                                            <td><?= $value['grade'] ?></td>
                                                            <td><?= $value['position'] ?></td>
                                                            <td><?= $value['reason'] ?></td>
                                                            <td><?= $value['planning_level'] ?></td>
                                                            <td><?= $value['planning_position'] ?></td>
                                                            <td><?= $value['billing'] ?></td>
                                                            <td><?= $value['sub_area'] ?></td>

                                                            <?php if($value['curr_status'] == 'N'){ ?>
                                                            <td>
                                                                <i class="fas fa-times text-danger"></i>
                                                                <p><?= $value['curr_status_type'] ?></p>

                                                                <?php if($value['status_hrd'] == 'N'){ ?>
                                                                <input type="hidden" name="status_hrd[]" value="N">
                                                                <?php }else{ ?>
                                                                <input type="hidden" name="status_hrd[]" value="">
                                                                <?php } ?>

                                                                <?php if($value['status_user'] == 'N'){ ?>
                                                                <input type="hidden" name="status_user[]" value="N">
                                                                <?php }else{ ?>
                                                                <input type="hidden" name="status_user[]" value="">
                                                                <?php } ?>
                                                            </td>
                                                            <?php }elseif($value['curr_status'] == 'Y'){ ?>
                                                            <td>
                                                                <i class="fas fa-check text-success"></i>
                                                                <?php if($value['status_hrd'] == 'N'){ ?>
                                                                <input type="hidden" name="status_hrd[]" value="N">
                                                                <?php }else{ ?>
                                                                <input type="hidden" name="status_hrd[]" value="">
                                                                <?php } ?>

                                                                <?php if($value['status_user'] == 'Y'){ ?>
                                                                <input type="hidden" name="status_user[]" value="Y">
                                                                <?php }else{ ?>
                                                                <input type="hidden" name="status_user[]" value="">
                                                                <?php } ?>
                                                            </td>
                                                            <?php }elseif($value['curr_status'] == ''){ ?>
                                                            <td>
                                                                <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input" checked name="status_user[]" id="customCheck<?= $no ?>" onchange="apv(<?= $no ?>)" value="Y">
                                                                <label class="custom-control-label" for="customCheck<?= $no ?>">Approve</label>

                                                                <input type="hidden" name="status_hrd[]" value="">
                                                                </div>
                                                            </td>
                                                            <?php } ?>

                                                            <?php if($value['curr_desc'] == ''){ ?>
                                                            <td>
                                                                <input type="hidden" name="desc_user[]" id="desc<?= $no ?>" required class="form-control" value="<?= $value['desc_user'] ?>" style="min-width:180px !important;">
                                                                <input type="hidden" class="form-control" name="desc_hrd[]" value="<?= $value['desc_hrd'] ?>">
                                                            </td>
                                                            <?php }else{ ?>
                                                            <td>
                                                                <?= $value['curr_desc'] ?>
                                                                <input type="hidden" class="form-control" name="desc_hrd[]" value="<?= $value['desc_hrd'] ?>">
                                                                <input type="hidden" class="form-control" name="desc_user[]" value="<?= $value['desc_user'] ?>">
                                                            </td>
                                                            <?php } ?>

                                                        </tr>
                                                        <input type="hidden" value="<?= $value['id'] ?>" class="form-control" name="id[]">

                                                        <?php $no++ ?>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-lg-5">
                                    <table class="table text-center">
                                    <thead class="thead-light">
                                        <tr>
                                            <th><?= $data[0]['atasan1'] ?></th>
                                            
                                            <?php if($data[0]['KJ'] != 'KJ6' && $data[0]['KJ'] != 'KJ7'){ ?>
                                            <th><?= $data[0]['atasan2'] ?></th>
                                            <?php } ?>

                                            <?php if($data[0]['KJ'] != 'KJ5' && $data[0]['KJ'] != 'KJ6' && $data[0]['KJ'] != 'KJ7'){ ?>
                                            <th><?= $data[0]['atasan3'] ?></th>
                                            <?php } ?>
                                            
                                            <th>Ka.Dept HRD</th>
                                            <th>Ka.Div HRD</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <?php if($data[0]['status_txn'] >= 2){ ?>
                                                    <button disabled class='btn btn-sm btn-success'><i class='fas fa-check'></i></button>
                                                <?php }elseif($data[0]['status_txn'] == 1){ ?>
                                                    <button disabled class='btn btn-sm btn-danger'><i class='fas fa-times'></i></button>
                                                <?php } ?>
                                            </td>

                                            <?php if($data[0]['KJ'] != 'KJ6' && $data[0]['KJ'] != 'KJ7'){ ?>
                                            <td>
                                                <?php if($data[0]['status_txn'] >= 4){ ?> 
                                                    <button disabled class='btn btn-sm btn-success'><i class='fas fa-check'></i></button>
                                                <?php }elseif($data[0]['status_txn'] == 3){ ?>
                                                    <button disabled class='btn btn-sm btn-danger'><i class='fas fa-times'></i></button>
                                                <?php } ?>
                                            </td>
                                            <?php } ?>

                                            <?php if($data[0]['KJ'] != 'KJ5' && $data[0]['KJ'] != 'KJ6' && $data[0]['KJ'] != 'KJ7'){ ?>
                                            <td>
                                                <?php if($data[0]['status_txn'] >= 6){ ?> 
                                                    <button disabled class='btn btn-sm btn-success'><i class='fas fa-check'></i></button>
                                                <?php }elseif($data[0]['status_txn'] == 5){ ?>
                                                    <button disabled class='btn btn-sm btn-danger'><i class='fas fa-times'></i></button>
                                                <?php } ?>
                                            </td>
                                            <?php } ?>

                                            <td>
                                                <?php if($data[0]['status_txn'] >= 8){ ?> 
                                                    <button disabled class='btn btn-sm btn-success'><i class='fas fa-check'></i></button>
                                                <?php }elseif($data[0]['status_txn'] == 9){ ?>
                                                    <button disabled class='btn btn-sm btn-danger'><i class='fas fa-times'></i></button>
                                                <?php } ?>
                                            </td>

                                            <td>
                                                <?php if($data[0]['status_txn'] >= 10){ ?> 
                                                    <button disabled class='btn btn-sm btn-success'><i class='fas fa-check'></i></button>
                                                <?php }elseif($data[0]['status_txn'] == 11){ ?>
                                                    <button disabled class='btn btn-sm btn-danger'><i class='fas fa-times'></i></button>
                                                <?php } ?>
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>
                                    </div>
                                    <div class="col-lg-7 text-right">
                                        <?php if($data[0]['status'] == $data[0]['status_txn']){ ?>
                                        <button class="btn btn-md btn-success" type="submit">Approve</button>
                                        <button #onclick="location.href='<?= base_url('app/reject_ass_req/').($data[0]['status_txn']+1) ?>'"# id="btn-reject" type="button" class="btn btn-md btn-danger">Reject</button>
                                        <?php }else{ 
                                            if($data[0]['action'] == 'apv'){ ?>
                                            <button class="btn btn-md btn-success" disabled><i class="fas fa-check"></i></button>
                                            <?php }elseif($data[0]['action'] == 'reject'){ ?>
                                            <button class="btn btn-md btn-danger" disabled><i class="fas fa-times"></i></button>
                                        <?php }
                                        } ?>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php $this->load->view('app/base/base_js');  ?>

    <script>
        function apv(no){
            if($('#customCheck'+no).is(":checked")){
                $('#desc'+no).attr('type','hidden');
            }else{
                $('#desc'+no).attr('type','text');
            }
        }

        $('#btn-reject').click(function(){
            location.href="<?= base_url('page/reject_/'.($data[0]['status_txn']+1).'/'.$id_notif) ?>";
        });
    </script>

    <script>
        <?php if($this->session->flashdata('success') != null){ ?>
            swal('<?= $this->session->flashdata('success') ?>','','success');
        <?php }elseif($this->session->flashdata('error') != null){ ?>
            swal('<?= $this->session->flashdata('error') ?>','','error');
        <?php } ?>
    </script>

</body>
</html>