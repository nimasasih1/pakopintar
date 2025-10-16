
<?php $this->load->view('app/base/header');  ?>

<?php 
	
	$p_plant 	= isset($_GET['area']) ? $_GET['area'] : '';
	$plant 		= '';

	if ($p_plant == 1) {
		$plant = 'INKO Sunter';
	}else if ($p_plant == 2) {
		$plant = 'INKO Karawang';
	}if ($p_plant == 3) {
		$plant = 'PAKO 4W';
	}if ($p_plant == 4) {
		$plant = 'PAKO 2W';
	}

 ?>

<style type="text/css">
	
</style>

<div class="main-panel">
<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3">Monitoring Kelas <?= $plant ?></h1>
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
					<h4 class="card-title">Daftar Departemen</h4>
					
				</div>
				
			</div>
			<div class="card-body">
				<div class="row">
					<div class="col-md-12">
						<div class="table-responsive table-hover table-sales">
							<table class="table" id="tb-kelas">
								<thead>
									<tr>
										<th>Departemen</th>
										<th>MP Enroll</th>
										<th>MP Belum Enroll</th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($list_dept as $key => $value) { ?>
										<tr>
										
											<td><?= $value['dept'] ?></td>
											<td >
												<?= $value['sudah_enroll'] ?>
											</td>
											<td >
												<?= $value['belum_enroll'] ?>
											</td>
											<td><a href="<?= base_url('app/monitoring/enroll_mp_by_dept?dept=') . $value['id_dept'] . '&area=' . $p_plant  ?>" class="btn btn-primary btn-sm">Lihat Detail</a></td>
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