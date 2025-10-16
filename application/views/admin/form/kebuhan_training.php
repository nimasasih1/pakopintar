<?php $this->load->view('admin/base/header');  ?>

<style>
	.td-link {
		font-weight: bold;
		color: #0b0b0b;
	}
	.td-link:hover {
		color: #000;
	}

    .card-active {
        border: 1px solid;
        padding: 10px;
        box-shadow: 15px 14px 12px 2px rgba(8,245,101,0.57);
            -webkit-box-shadow: 15px 14px 12px 2px rgba(8,245,101,0.57);
            -moz-box-shadow: 15px 14px 12px 2px rgba(8,245,101,0.57);
    }

    .card-disabled {
        border: 1px solid;
        padding: 10px;
        box-shadow: 15px 14px 12px 2px rgba(85,85,85,0.57);
            -webkit-box-shadow: 15px 14px 12px 2px rgba(85,85,85,0.57);
            -moz-box-shadow: 15px 14px 12px 2px rgba(85,85,85,0.57);
    }

    .btn-grey {
        background-color: grey;
    }    

    /* .shadow-active {
        border: 1px solid;
        padding: 10px;
        box-shadow: 5px 10px #90EE90;
    } */

    table {
        white-space: nowrap !important;
    }

</style>

<div class="main-panel">
    <div style="height:5%;"></div>
	<div class="bg-primary2 pt-5 pb-5">
		<div class="container d-flex justify-content-center text-white row">
            <div class="col-12 text-center">
				<h1 class="mb-3 mt-3"><u>MONITORING</u></h1>
            </div>
            <div class="col-12 text-center">
                <span class="badge bg-warning">Kebutuhan Training</span>
            </div>
		</div>
	</div>

	<div class="container mt--4">
		<div class="page-inner mt--4">
			<div class="row">
				
                <!-- <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table dataTable table-hover table-striped text-center table-bordered">
                                    <thead class="bg-primary2 text-white">
                                        <tr>
                                            <th>NO</th>
                                            <th>PEMOHON</th>
                                            <th>JENIS TRAINING</th>
                                            <th>JUMLAH TRAINING</th>
                                            <th>JUMLAH PESERTA</th>
                                            <th>TGL PENGAJUAN</th>
                                            <th>DETAIL</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=1; foreach($data as $data) :?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $data['pemohon'] ?></td>
                                            <td><?= $data['jenis_training'] ?></td>
                                            <td><?= $data['jml_training'] ?></td>
                                            <td><?= $data['jml_peserta'] ?></td>
                                            <td><?= $data['tgl'] ?></td>
                                            <td><button class="btn btn-sm btn-icon btn-primary" onClick="location.href='<?= base_url('admin/detail_form/'.$data['code_txn'])?>'"><i class="fas fa-eye"></i></button></td>
                                            <td><a class="btn btn-sm btn-success" href="<?= base_url('admin/approve_form_training/approve/'.$data['code_txn']) ?>"><i class="fas fa-check"></i></a><a class="btn btn-sm btn-danger" href="<?= base_url('admin/approve_form_training/reject/'.$data['code_txn']) ?>"><i class="fas fa-times"></i></a></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> -->

                <div class="col-12">
							<div class="card">
								<div class="card-header">
									<!-- <h4 class="card-title">Nav Pills With Icon (Horizontal Tabs)</h4> -->
								</div>
								<div class="card-body">
									<ul class="nav nav-pills nav-secondary  nav-pills-no-bd nav-pills-icons justify-content-center" id="pills-tab-with-icon" role="tablist">
										<li class="nav-item">
											<a class="nav-link active" id="pills-home-tab-icon" data-toggle="pill" href="#pills-home-icon" role="tab" aria-controls="pills-home-icon" aria-selected="true">
												<i class="flaticon-home"></i>
												Approval
                                                <?php if(count($list_approval) > 0){ ?>
                                                <span class="badge badge-danger"><?= count($list_approval) ?></span>
                                                <?php } ?>
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-profile-tab-icon" data-toggle="pill" href="#pills-profile-icon" role="tab" aria-controls="pills-profile-icon" aria-selected="false">
												<i class="flaticon-user-4"></i>
												Monitoring Kebutuhan Training
											</a>
										</li>
										<li class="nav-item">
											<a class="nav-link" id="pills-contact-tab-icon" data-toggle="pill" href="#pills-contact-icon" role="tab" aria-controls="pills-contact-icon" aria-selected="false">
												<i class="flaticon-mailbox"></i>
												Monitoring Permintaan Training
											</a>
										</li>
									</ul>
									<div class="tab-content mt-2 mb-3" id="pills-with-icon-tabContent">
										<div class="tab-pane fade show active" id="pills-home-icon" role="tabpanel" aria-labelledby="pills-home-tab-icon">
                                            <div class="table-responsive">
                                                <table class="table dataTable table-hover table-striped text-center table-bordered">
                                                    <thead class="bg-primary2 text-white">
                                                        <tr>
                                                            <th>NO</th>
                                                            <th>JENIS TRAINING</th>
                                                            <th>JUDUL TRAINING</th>
                                                            <th>JUMLAH PESERTA</th>
                                                            <th>AGENDA</th>
                                                            <th>TGL PENGJUAN</th>
                                                            <th>STATUS</th>
                                                            <th>DETAIL</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $no=1; foreach($list_approval as $data) :?>
                                                        <tr>
                                                            <td><?= $no++ ?></td>
                                                            <td><?= $data['jenis_training'] ?></td>
                                                            <td><?= $data['judul_training'] ?></td>
                                                            <td><?= $data['peserta'] ?></td>
                                                            <td><?= $data['agenda'] ?></td>
                                                            <td><?= $data['tgl_pembuatan'] ?></td>
                                                            <td><span class="badge badge-primary"><?= $data['status_desc'] ?></span></td>
                                                            <td>
                                                                <button class="btn btn-sm btn-icon btn-primary" onClick="location.href='<?= base_url('admin/show_detail_form/'.$data['id'])?>'"><i class="fas fa-eye"></i></button>
                                                            </td>
                                                            <td>
                                                                <a href="<?= base_url('admin/approve_form_training/approve/'.$data['id_form']) ?>" class="btn btn-sm btn-success"><i class="fas fa-check"></i></a>
                                                                <a href="<?= base_url('admin/approve_form_training/reject/'.$data['id_form']) ?>" class="btn btn-sm btn-danger"><i class="fas fa-times"></i></a>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
										</div>
										<div class="tab-pane fade" id="pills-profile-icon" role="tabpanel" aria-labelledby="pills-profile-tab-icon">
                                            <div class="table-responsive">
                                                <table class="table dataTable table-hover table-striped text-center table-bordered">
                                                    <thead class="bg-primary2 text-white">
                                                        <tr>
                                                            <th>NO</th>
                                                            <th>PEMOHON</th>
                                                            <th>JENIS TRAINING</th>
                                                            <th>JUMLAH TRAINING</th>
                                                            <th>JUMLAH PESERTA</th>
                                                            <th>TGL PENGAJUAN</th>
                                                            <th>STATUS</th>
                                                            <th>DETAIL</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $no=1; foreach($data_form as $data) :?>
                                                        <tr>
                                                            <td><?= $no++ ?></td>
                                                            <td><?= $data['pemohon'].' / '.$data['npk'] ?></td>
                                                            <td><?= $data['jenis_training'] ?></td>
                                                            <td><?= $data['jml_training'] ?></td>
                                                            <td><?= $data['jml_peserta'] ?></td>
                                                            <td><?= $data['tgl'] ?></td>
                                                            <td><span class="badge badge-primary"><?= $data['status_form'] ?></span></td>
                                                            <td><button class="btn btn-sm btn-icon btn-primary" onClick="location.href='<?= base_url('admin/detail_form/'.$data['code_txn'])?>'"><i class="fas fa-eye"></i></button></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
										</div>
										<div class="tab-pane fade" id="pills-contact-icon" role="tabpanel" aria-labelledby="pills-contact-tab-icon">
                                            <div class="table-responsive">
                                                <table class="table dataTable table-hover table-striped text-center table-bordered">
                                                    <thead class="bg-primary2 text-white">
                                                        <tr>
                                                            <th>NO</th>
                                                            <th>JENIS TRAINING</th>
                                                            <th>JUDUL TRAINING</th>
                                                            <th>JUMLAH PESERTA</th>
                                                            <th>AGENDA</th>
                                                            <th>TGL PENGJUAN</th>
                                                            <th>STATUS</th>
                                                            <th>DETAIL</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $no=1; foreach($list_permintaan as $data) :?>
                                                        <tr>
                                                            <td><?= $no++ ?></td>
                                                            <td><?= $data['jenis_training'] ?></td>
                                                            <td><?= $data['judul_training'] ?></td>
                                                            <td><?= $data['peserta'] ?></td>
                                                            <td><?= $data['agenda'] ?></td>
                                                            <td><?= $data['tgl_pembuatan'] ?></td>
                                                            <td><span class="badge badge-primary"><?= $data['status_desc'] ?></span></td>
                                                            <td><button class="btn btn-sm btn-icon btn-primary" onClick="location.href='<?= base_url('admin/show_detail_form/'.$data['id'])?>'"><i class="fas fa-eye"></i></button></td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
										</div>
									</div>
								</div>
							</div>
						</div>


			</div>
		</div>
	</div>
</div>

</div>
	
	<!--   Core JS Files   -->
	<?php $this->load->view('admin/base/base_js');  ?>

    <script>
        $(document).ready(function(){
            <?php if($this->session->flashdata('success') != null){ ?>
                swal('success','<?= $this->session->flashdata('success') ?>','success');
            <?php }elseif($this->session->flashdata('error') != null){ ?>
                swal('error','<?= $this->session->flashdata('error') ?>','error');
            <?php } ?>
        });
    </script>   

	<script type="text/javascript">
		$(document).ready(function() {
			$('.dataTable').DataTable({
				"pageLength": 25,
			});
		});
	</script>

</body>
</html>