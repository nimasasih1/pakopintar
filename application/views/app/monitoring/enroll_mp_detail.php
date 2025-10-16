
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	
</style>

<div class="main-panel">
<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3">Monitoring Kelas <?= $nama_mp ?></h1>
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
								<h4 class="card-title">Kelas di Enroll</h4>
								<div class="card-tools">
									<button class="btn btn-icon btn-link btn-primary btn-xs"><span class="fa fa-angle-down"></span></button>
									<button class="btn btn-icon btn-link btn-primary btn-xs btn-refresh-card"><span class="fa fa-sync-alt"></span></button>
									<button class="btn btn-icon btn-link btn-primary btn-xs"><span class="fa fa-times"></span></button>
								</div>
							</div>
							<!-- <p class="card-category">Data Man Power Departemen </p> -->
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-12">
									<div class="table-responsive table-hover table-sales">
										<table class="table" id="tb-kelas">
											<thead>
												<tr>
													<th>Kelas</th>
													<th>Category</th>
													<th>Tgl Enroll</th>
													<th>Progress</th>
													
												</tr>
											</thead>
											<tbody>
												<?php foreach ($enroll_class as $key => $value) { ?>
													<tr>
														<td><?= $value['class_name'] ?></td>
														<td><?= $value['category_name'] ?></td>
														<td><?= $value['enroll_time_formated'] ?></td>
														<td>
															<div class="progress">
																<div class="progress-bar" role="progressbar" style="width: 0%; font-size: 8px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">0%</div>
															</div>
														</td>
														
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


			<div class="row row-card-no-pd">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<div class="card-head-row">
								<h4 class="card-title">Kelas Tersedia</h4>
								<div class="card-tools">
									<button class="btn btn-icon btn-link btn-primary btn-xs"><span class="fa fa-angle-down"></span></button>
									<button class="btn btn-icon btn-link btn-primary btn-xs btn-refresh-card"><span class="fa fa-sync-alt"></span></button>
									<button class="btn btn-icon btn-link btn-primary btn-xs"><span class="fa fa-times"></span></button>
								</div>
							</div>
							<!-- <p class="card-category">Data Man Power Departemen </p> -->
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-12">
									<div class="table-responsive table-hover table-sales">
										<table class="table" id="tb-kelas">
											<thead>
												<tr>
													<th>Kelas</th>
													<th>Category</th>
												</tr>
											</thead>
											<tbody>

												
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