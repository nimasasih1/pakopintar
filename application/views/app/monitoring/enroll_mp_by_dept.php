
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	
</style>

<div class="main-panel">
<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3">Monitoring Kelas Dept <?= $nama_dept ?></h1>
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
			
			
			<div class="row row-card-no-pd">
	<div class="col-md-12">
		<div class="card">
			<div class="card-header">
				<div class="card-head-row">
					<h4 class="card-title">Enroll Man Power by Dept</h4>
					<div class="card-tools">
						<button class="btn btn-icon btn-link btn-primary btn-xs"><span class="fa fa-angle-down"></span></button>
						<button class="btn btn-icon btn-link btn-primary btn-xs btn-refresh-card"><span class="fa fa-sync-alt"></span></button>
						<button class="btn btn-icon btn-link btn-primary btn-xs"><span class="fa fa-times"></span></button>
					</div>
				</div>
				<p class="card-category">Data Man Power Departemen </p>
			</div>
			<div class="card-body">
				<div class="row">
					<div class="col-md-12">
						<div class="table-responsive table-hover table-sales">
							<table class="table" id="tb-kelas">
								<thead>
									<tr>
										<th>NPK</th>
										<th>Nama</th>
										<th>Departemen</th>
										<th>Enroll Kelas</th>
										<th>Kelas Tersedia</th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($mp_by_dept as $key => $value) { ?>
										<tr>
											<td><?= $value['npk'] ?></td>
											<td><?= $value['nama'] ?></td>
											<td><?= $value['dept'] ?></td>
											<td><?= $value['qty_enroll'] ?></td>
											<td><?= $value['tot_kel'] - $value['qty_enroll'] ?></td>
											<td><a href="<?= base_url('app/monitoring/enroll_mp_detail?npk=') . $value['npk'] ?>" class="btn btn-primary btn-sm">Lihat Detail</a></td>
										</tr>
									<?php } ?>
									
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



<?php $this->load->view('app/base/base_js');  ?>

<script type="text/javascript">
	$('#tb-kelas').DataTable();

	

</script>

</body>
</html>