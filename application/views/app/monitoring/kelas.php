
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	.table tr td {
		font-size: 12px;
		height: 30px;
	}

	table.dataTable thead .sorting, 
table.dataTable thead .sorting_asc, 
table.dataTable thead .sorting_desc {
	    background : none;
	}
</style>

<div class="main-panel">
<div style="height:10%;"></div>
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
			
			
			<div class="row">
				<div class="col-md-12">
					<div class="card">

						<div class="card-body">
							<ul class="nav nav-tabs nav-line nav-color-secondary w-100 pl-3 mb-3" role="tablist">
								<li class="nav-item"> 
									<a class="nav-link active show" data-toggle="tab" href="#nav-approval" role="tab" aria-selected="true">Daftar Kelas</a> 
								</li>
							</ul>

							<div class="table-responsive">
								<table id="tb-kelas" class="table display  table-striped table-hover" >
									<thead>
										<tr>
											<th>Kelas</th>
											<th>Kategori</th>
											<th>Jumlah Enroll</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($mon_kelas as $key => $value) { ?>
											<tr>
												<td><?= $value['class_name'] ?></td>
												<td><?= $value['category_name'] ?></td>
												<td><?= $value['pick_qty'] ?></td>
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



<?php $this->load->view('app/base/base_js');  ?>

<script type="text/javascript">
	$('#tb-kelas').DataTable({});


	

</script>

</body>
</html>