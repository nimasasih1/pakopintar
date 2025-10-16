<?php $this->load->view('admin/base/header');  ?>

<div class="main-panel">
	<div class="container">
		<div class="panel-header bg-primary-gradient">
			<div class="page-inner py-5">
				<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
					<div>
						<h2 class="text-white pb-2 fw-bold"><?= $detail_kelas['class_name'] ?></h2>
						<h5 class="text-white op-7 mb-2">Created by <?= $detail_kelas['create_by_name'] ?></h5>
					</div>
					<div class="ml-md-auto py-2 py-md-0">
						<!-- <a href="#" class="btn btn-white btn-border btn-round mr-2">Manage</a> -->
						<a href="#" class="btn btn-success btn-round">Kelas Aktif</a>
					</div>
				</div>
			</div>
		</div>
		<div class="page-inner mt--5">

				<div class="row mt-2">
					
					<div class="col-md-9">
						
						<div class="card full-height">

							<div class="card-body">
								<?php $this->load->view('admin/base/learning_class_setup_menu_nav');  ?>
								
								<div class="col-md-12 mb-4 text-right">
									<button class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#modalImport" data-toggle2="tooltip" data-placement="top" title="Tooltip on top"><i class="fas fa-upload"></i> Import Soal</button>
									<!-- <button class="btn btn-outline-primary ml-3 btn-sm" data-toggle="modal" data-target="#modalImport" data-toggle2="tooltip" data-placement="top" title="Tooltip on top"><i class="fas fa-plus"></i> Tambah Soal</button> -->
								</div>

								<div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-hidden="true">
									<div class="modal-dialog" role="document">
										<div class="modal-content">
											<div class="modal-header border-0">
												<h5 class="modal-title">
													Import Soal
												</h5>
												<button type="button" class="close" data-dismiss="modal" aria-label="Close">
													<span aria-hidden="true">&times;</span>
												</button>
											</div>
											<form method="POST" enctype="multipart/form-data">
												<div class="modal-body">
													
														<div class="row">
															<div class="col-sm-12">
																
																<div class="alert alert-warning" role="alert">
																  <b>Note :</b><br>
																  Upload akan mereplace semua soal yang sudah ada dengan soal baru . 
																</div>

																<div class="form-group form-group-default">
																	<label>File xls</label>
																	<input id="upl_soal" name="upl_soal" type="file" class="form-control" accept="application/vnd.ms-excel/" required>
																</div>
																<a href="<?= base_url('assets/files/template_soal.xls') ?>" download><i class="fas fa-file-excel"></i> Download Template</a>
															</div>
															
														</div>
													
												</div>
												<div class="modal-footer border-0">
													<input type="submit" class="btn btn-primary" value="Import Soal" name="btn_add_materi">
													<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
												</div>
											</form>
										</div>
									</div>
								</div>
								

								<?php $n = 1; foreach ($list_soal as $key => $value) {  
									$is_jwb_a = strtoupper($value['jawaban']) == 'A' ? 'badge-primary' : '';
									$is_jwb_b = strtoupper($value['jawaban']) == 'B' ? 'badge-primary' : '';
									$is_jwb_c = strtoupper($value['jawaban']) == 'C' ? 'badge-primary' : '';
									$is_jwb_d = strtoupper($value['jawaban']) == 'D' ? 'badge-primary' : ''; 
								?>
									<b>Soal <?= $n ?> </b>
									<p><?= $value['soal'] ?></p>
									<p><span class="badge mr-2 <?= $is_jwb_a ?>">A</span> <?= $value['A'] ?></p>
									<p><span class="badge mr-2 <?= $is_jwb_b ?>">B</span> <?= $value['B'] ?></p>
									<p><span class="badge mr-2 <?= $is_jwb_c ?>">C</span> <?= $value['C'] ?></p>
									<p><span class="badge mr-2 <?= $is_jwb_d ?>">D</span> <?= $value['D'] ?></p> 
									<hr>
								<?php $n++; } ?>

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

	<script type="text/javascript">
		$(document).ready(function() {
			$('.collapse').collapse();

			$('#basic-datatables').DataTable();

			// $('[data-toggle2="tooltip"]').tooltip()
			
			

		});
	</script>

</body>
</html>