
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
					<h1 class="mb-3">Menu Admin</h1>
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
					<div class="card card-with-nav">
						<div class="card-header">
							<div class="row row-nav-line">
								<ul class="nav nav-tabs nav-line nav-color-secondary w-100 pl-3" role="tablist">
									<li class="nav-item"> <a class="nav-link active show" data-toggle="tab" href="#nav-approval" role="tab" aria-selected="true">
										Approval Training
										<?php  
											if (!empty($list_approval_training)) {
												echo "<span class='badge badge-primary ml-2'>". count($list_approval_training) ."</span>";
											}
										?>
									</a> </li>
									<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#nav-member" role="tab" aria-selected="false">Monitoring Member</a> </li>
								</ul>
							</div>
						</div>
						<div class="card-body" style="padding: 0px 0px !important;">
							<div class="tab-content" >
								
								<form method="POST" >
									<div class="tab-pane fade show active" id="nav-approval" role="tabpanel" aria-labelledby="nav-home-tab">
										<table class="table" id="tb_approve">
												<thead>
													<tr>
														<th><input type="checkbox" name="" id="main-cb"></th>
														<th>Nama</th>
														<th>Kelas</th>
													</tr>
												</thead>
												<tbody>
													<?php $n=1; foreach ($list_approval_training as $key => $value) { ?>
														
														<tr>
															<td><input type="checkbox" name="opt_enroll[]" class="child-cb" value="<?= $value['id'] ?>"></td>
															<td><?= $value['nama'] ?></td>
															<td><?= $value['class_name'] ?></td>
														</tr>

													<?php } ?>
													
												</tbody>
											</table>
										<div class="card-footer">
											<center>
												<input type="submit" name="btn_approve" class="btn btn-primary" value="Approve">
												<input type="submit" name="btn_reject" class="btn btn-danger" value="Reject">
											</center>
										</div>
									</div>
								</form>
								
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
	$('.table').DataTable({
		"bPaginate" : false,
		"bInfo": false,
		"bSortable": false,
		"searching": false,
		"bSorting" : false,
		"ordering": false,
	});

 	$("#main-cb").click(function () {
    	$('#tb_approve tbody input[type="checkbox"]').prop('checked', this.checked);
	});

	$('.table tbody').on('change', '.child-cb', function(e){
		var n_child_cb 	= $('.child-cb').length;
	    var n_checked 	= $('.child-cb:checked').length;

	    if(n_child_cb == n_checked) {
	        $("#main-cb").prop('checked', true);
	    }else{
	    	$("#main-cb").prop('checked', false);
	    }
	});



	

</script>

</body>
</html>