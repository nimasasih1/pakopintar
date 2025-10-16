<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	td a,td a:hover {
		text-decoration: none;
	}
</style>

<div class="main-panel">
	<div style="height:8% !important;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container-fluid ml-lg-3 text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3">Monitoring Enroll MP</h1>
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
								<h4 class="card-title">Enroll Man Power</h4>
								<div class="card-tools">
									<!-- <button class="btn btn-icon btn-link btn-primary btn-xs"><span class="fa fa-angle-down"></span></button> -->
									<button class="btn btn-icon btn-link btn-primary btn-xs btn-refresh-card"><span class="fa fa-sync-alt"></span></button>
									<!-- <button class="btn btn-icon btn-link btn-primary btn-xs"><span class="fa fa-times"></span></button> -->
								</div>
							</div>
							<p class="card-category">
							Data man power yang enroll kelas training tahun <b><?= date('Y') ?></b></p>
						</div>
						<div class="card-body">
							<!-- <form method="post" action="<?= base_url('app/monitoring/enroll_mp_by_plant') ?>">
								<div class="row">
									<div class="col-6"></div>
									<div class="col-6">
										<div class="row">
											<div class="col">
												<label>Select Area:</label>
												<select class="form-control selectpicker" name="id_area" autofocus required>
													<option value="" selected disabled>-</option>
													<option value="2" >INKO</option>
													<option value="3" >PAKO 4W</option>
													<option value="4" >PAKO 2W</option>
												</select>
											</div>
											<div class="col">
												<label>Select Quartal:</label>
												<select class="form-control selectpicker" name="quartal" required>
													<option value="" selected disabled>-</option>
													<option value="1 AND 3" >Q1</option>
													<option value="4 AND 6" >Q2</option>
													<option value="7 AND 9" >Q3</option>
													<option value="10 AND 12" >Q4</option>
												</select>
											</div>
											<div class="col">
												<label>.</label>
												<button class="btn btn-md btn-primary form-control" type="submit">Filter</button>
											</div>
										</div>
											<hr>
									</div>
								</div>
							</form> -->
							<div class="row">
								<div class="col-12">
									<div class="table-responsive">
										<table class="table table-striped" id="tb-kelas">
											<thead class="thead-light font-weight-bold">
												<tr>
													<th>NPK</th>
													<th>NAMA</th>
													<th>DEPT</th>
													<th>TGL ENROLL</th>
													<th>KELAS</th>
													<th>PROGRESS</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($data_plant as $key => $value) { ?>
													
													<tr>
														<td><?= $value['npk'] ?></td>
														<td>
															<!-- <a href="<?= base_url('app/monitoring/enroll_mp_by_plant_dept/?&area=') ?>"></a> -->
															<?= $value['display_name'] ?>
														</td>
														<td><?= $value['UNIT_NAME'] ?></td>
														<td><?= $value['tgl_enroll'] ?></td>
														<td><?=$value['class_name']?></td>
														<td class="text-right">
															<?= $value['progress'] . '%' ?>

															<div class="progress progress-md">
																<div class="progress-bar bg-info text-dark" style="width: <?= $value['progress'] ?>%" role="progressbar" aria-valuenow="<?= $value['progress'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
															</div>		
														</td>
													</tr>

												<?php } ?>
												
											</tbody>
										</table>
									</div>
								</div>
								<!-- <div class="col-md-6">
									<div class="mapcontainer">
										<div id="map-example" class="vmap"></div>
									</div>
								</div> -->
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
	$('#tb-kelas').DataTable({});

	$('#map-example').vectorMap(
	{
		map: 'indonesia_id',
		backgroundColor: 'transparent',
		borderColor: '#fff',
		borderWidth: 2,
		color: '#e4e4e4',
		enableZoom: true,
		hoverColor: '#35cd3a',
		hoverOpacity: null,
		normalizeFunction: 'linear',
		scaleColors: ['#b6d6ff', '#005ace'],
		selectedColor: '#35cd3a',
		selectedRegions: ['Jawa Barat', 'RU', 'US', 'AU', 'CN', 'BR'],
		showTooltip: true,
		onRegionClick: function(element, code, region)
		{
			return false;
		}
	});
	

</script>

</body>
</html>