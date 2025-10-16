
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	.table tr td {
		font-size: 12px;
		height: 30px;
	}
</style>

<div class="main-panel">
<div style="height:9%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3">Account Setting</h1>
					<!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
				</div>
				<!-- <div class="ml-auto">
					<a href="#" class="btn btn-info btn-round">Manage</a>
				</div> -->
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">
			<?php print_r($unread_notifications); ?>
			
			<div class="row">
				<div class="col-md-8">
					<div class="card card-with-nav">
						<div class="card-header">
							<div class="row row-nav-line">
								<ul class="nav nav-tabs nav-line nav-color-secondary w-100 pl-3" role="tablist">
									<li class="nav-item"> <a class="nav-link active show" data-toggle="tab" href="#nav-profile" role="tab" aria-selected="true">Ubah Password</a> </li>
								</ul>
							</div>
						</div>
						<form method="POST">	
							<div class="card-body">
								<div class="tab-content" id="nav-tabContent">
									<div class="tab-pane fade show active" id="nav-profile" role="tabpanel" aria-labelledby="nav-home-tab">
										<div class="card-body">
											<div class="row mt-3">
												<div class="col-md-12">
													<div class="form-group form-group-default">
														<label>Password Lama</label>
														<input type="password" class="form-control" name="txt_old_pw"  value="" required="" >
													</div>
												</div>
											</div>
											<div class="row mt-3">
												<div class="col-md-12">
													<div class="form-group form-group-default">
														<label>Password Baru</label>
														<input type="password" class="form-control"  name="txt_new_pw1" value=""  required="" >
													</div>
												</div>
											</div>
											<div class="row mt-3">
												<div class="col-md-12">
													<div class="form-group form-group-default">
														<label>Konfirmasi password baru</label>
														<input type="password" class="form-control" value="" name="txt_new_pw2" required=""  >
													</div>
												</div>
											</div>
											
											
										</div>
									</div>
								</div>
							</div>
							<div class="card-footer text-center">
									<input type="submit" name="btn_submit_change" class="btn btn-primary" value="Simpan">
							</div>
						</form>
					</div>
				</div>
				
			</div>
		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>

<script type="text/javascript">
	$('.table').DataTable({});

	<?php if (!empty($msg)) { ?>
		swal("<?= $msg ?>");
	<?php } ?>
</script>

</body>
</html>