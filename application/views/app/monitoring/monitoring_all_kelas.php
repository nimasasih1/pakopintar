
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	td a,td a:hover {
		text-decoration: none;
	}
</style>

<div class="main-panel">
<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3">Monitoring Kelas</h1>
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
					<h4 class="card-title">Daftar Kelas</h4>
					<div class="card-tools">
						<button class="btn btn-icon btn-link btn-primary btn-xs"><span class="fa fa-angle-down"></span></button>
						<button class="btn btn-icon btn-link btn-primary btn-xs btn-refresh-card"><span class="fa fa-sync-alt"></span></button>
						<button class="btn btn-icon btn-link btn-primary btn-xs"><span class="fa fa-times"></span></button>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="row">
					<div class="col-md-12">
						<div class="table-responsive table-hover table-sales">
							<table class="table">
								<thead>
									<tr>
										<th style="width: 80px;">No</th>
										<th>Kelas</th>
										<th>Kategori</th>
									</tr>
								</thead>
								<tbody>
									<?php $no=1; foreach ($list_kelas as $key => $value) { ?>
										
										<tr>
											<!-- <td><a href="<?= base_url('app/monitoring/enroll_mp_by_plant_dept/?&area=' . $value['plant']) ?>"><?= $value['plant'] ?></a></td> -->
											<td><?= $no++ ?></td>
											<!-- <td ><a href="<?= base_url('app/monitoring_all_kelas_dept?cat=') . $value['class_name'] . '&plant=ALL' ?>"><?= $value['class_name']  ?></a></td> -->
											<td ><a href="<?= base_url('app/monitoring_all_kelas_dept?cat=') . $value['class_name'] . '&plant=ALL&id=' . $value['id'] ?>"><?= $value['class_name']  ?></a></td>
											
											<td ><?= $value['category_name'] ?></td>
										</tr>

									<?php } ?>
									
								</tbody>
							</table>
						</div>
					</div>
					<div class="col-md-6">
						<div class="mapcontainer">
							<div id="map-example" class="vmap"></div>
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