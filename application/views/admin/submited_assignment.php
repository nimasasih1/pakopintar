<?php $this->load->view('admin/base/header');  ?>

<div class="main-panel" style="background-color: #f9fbfd;">
	<div class="container">
		<div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Submited Assignment</h4>
			</div>
			<div class="card">
						<div class="card-header">
							<div class="card-title">List Assignment</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped table-hover" >
									<thead>
										<tr>
											<th>Nama</th>
											<th>Kelas</th>
											<th>File Assignment</th>
											<th>Tgl Submit</th>
											<th></th>
										</tr>
									</thead>
									
									<tbody>
										<tr>
											<td>Annata</td>
											<td>Basic Safety Training</td>
											<td><a href="#">Download</a></td>
											<td>07/01/2021</td>
											<td><a href="#" class="btn btn-primary btn-sm"  data-toggle="modal" data-target="#addRowModal">Proses</a></td>
										</tr>
									</tbody>
								</table>

						</div>
					</div>
		</div>
	</div>
</div>

</div>



<div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header border-0">
				<h5 class="modal-title">
					Penilaian
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form method="POST">
				<div class="modal-body">
					
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group form-group-default">
									<label>Nilai</label>
									<input id="addName" name="inp_nilai_assignment" type="number" class="form-control" placeholder="Berikan Nilai" required>
								</div>

							</div>
							
						</div>
					
				</div>
				<div class="modal-footer border-0">
					<input type="submit" class="btn btn-primary" value="Tambahkan" name="btn_add_materi">
					<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
				</div>
			</form>
		</div>
	</div>
</div>

	
	<!--   Core JS Files   -->
	<?php $this->load->view('admin/base/base_js');  ?>

</body>
</html>