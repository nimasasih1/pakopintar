<div class="main-panel" style="background-color: #f9fbfd;">
	<div class="container">
		<div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">List Kelas</h4>
			</div>
			<div class="card">
				<div class="card-header">
					<div class="d-flex align-items-center">
						<h4 class="card-title">Kelas Saya</h4>
						
					</div>

				</div>
				<div class="card-body">

					<div class="modal fade" id="addKelasModal" tabindex="-1" role="dialog" aria-hidden="true">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<div class="modal-header border-0">
									<h5 class="modal-title">
										<span class="fw-mediumbold">
										Buat</span> 
										<span class="fw-light">
											Kelas
										</span>
									</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<div class="modal-body">
									<!-- <p class="small">Create a new row using this form, make sure you fill them all</p> -->
									<form method="POST" action="admin/add_kelas">
										<div class="row">
											<div class="col-sm-12">
												<div class="form-group form-group-default">
													<label>Nama Kelas</label>
													<input id="addName" type="text" class="form-control" placeholder="Tuliskan nama kelas">
												</div>
											</div>
											<div class="col-sm-12">
												<div class="form-group form-group-default" style="overflow: visible;">
													<label>Departemen</label>
													<select class="form-control selectpicker" data-live-search="true" required name="txt_dept" id="dept" style="z-index: 9999;">
							                          <option value="" selected disabled >Pilih</option>
							                          <?php foreach ($dept as $data) { ?>
							                            <option value=<?= $data['id_dept']; ?> <?= $data['id_dept'] == $getdept ? 'selected' : ''  ?>><?= $data['departement']; ?></option>
							                          <?php } ?>
							                        </select>
												</div>
											</div>
											<div class="col-md-12 pr-0">
												<div class="form-group form-group-default">
													<label>Deskripsi</label>
													<textarea id="addPosition" type="text" class="form-control" placeholder="Tuliskan deskripsi kelas" rows="7"></textarea>
												</div>
											</div>
											
										</div>
									</form>
								</div>
								<div class="modal-footer border-0">
									<button type="button" id="addRowButton" class="btn btn-primary">Add</button>
									<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
								</div>
							</div>
						</div>
					</div>

					<div class="table-responsive">
						<table id="add-row" class="display table table-striped table-hover" >
							<thead>
								<tr>
									<th>No</th>
									<th>Kelas</th>
									<th>Progress</th>
									<th style="width: 10%"></th>
								</tr>
								
							</thead>
							<tbody>
								<tr>
									<td>1</td>
									<td>Belajar Big Data</td>
									<td>
										100
									<div class="progress progress-sm">
										<div class="progress-bar bg-success w-25" role="progressbar" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
									</div>

									<td>
										<button class="btn btn-primary btm-sm">Lanjutkan</button>
									</td>
								</tr>
								
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('admin2/base/base_js');  ?>

<script type="text/javascript">
	$('.selectpicker').selectpicker();
</script>