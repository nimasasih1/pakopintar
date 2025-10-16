<?php $this->load->view('admin/base/header');  ?>

<div class="main-panel">
	<div class="container">
		<div class="page-inner">
			<div class="page-header">
				<h4 class="page-title text-primary">PAKO PINTAR</h4>
				<ul class="breadcrumbs">
					<li class="nav-home">
						<a href="<?= base_url() ?>">
							<i class="flaticon-home"></i>
						</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Setup</a>
					</li>
					<li class="separator">
						<i class="flaticon-right-arrow"></i>
					</li>
					<li class="nav-item">
						<a href="#">Report score</a>
					</li>
				</ul>
			</div>
			<div class="row">
				<div class="col-12">
					<div class="card">
                        <div class="card-header">
                            <form>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label class="form-label-control">YEAR</label>
                                            <select name="year" id="year" class="form-control select">
                                                <?php foreach($option as $val){ ?>
                                                <option value="<?=$val['year']?>" <?php if($val['year'] == $year){echo"selected";} ?>><?= $val['year'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
									<div class="col-lg-4">
										<div class="form-group">
											<label>Class</label>
											<div class="input-group">
												<select class="form-control select" name="opt_training">
													<option selected value="">-</option>
													<?php foreach ($list_category as $key => $value) { ?>
														<option value="<?= $value['id'] ?>" <?php if ($training == $value['id']){echo'selected';} ?>><?= $value['class_name'] ?></option>
													<?php } ?>
												</select>
											</div>
										</div>
									</div>
                                    <div class="col-lg-3">
										<div class="form-group">
											<label></label>
											<button class="btn btn-primary btn-rounded mt-4" type="submit">SUBMIT</button>
										</div>
                                    </div>
                                </div>
                            </form>
                        </div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table datatable table-striped">
									<thead class="thead-light">
										<tr>
											<th>NPK</th>
											<th>NAME</th>
											<th>DEPT</th>
											<th>FROM</th>
											<th>CLASS</th>
											<th>PRETEST</th>
											<th>POSTTEST</th>
											<th>ASSIGNMENT</th>
											<th class="font-weight-bold">MATERI STEPS</th>
											<th class="font-weight-bold text-center">ENROLL STATUS</th>
											<th class="font-weight-bold text-center">FEEDBACK</th>
											<th>ENROLL</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach($list as $data){ ?>
											<tr>
												<td class="text-center"><?= $data['npk'] ?></td>
												<td><?= $data['display_name'] ?></td>
												<td class="text-center"><?= $data['nama_dept'] ?></td>
												<td><?= $data['study'] ?></td>
												<td><?= $data['class_name'] ?></td>
												<td class="text-center"><?= isset($data['pretest']) ? '<i class="fas fa-star" style="color:yellow;"></i><br>'.$data['pretest'] : null ?></td>
												<td class="text-center"><?= isset($data['posttest']) ? '<i class="fas fa-star" style="color:yellow;"></i><br>'.$data['posttest'] : null ?></td>
												<td class="text-center"><?= isset($data['assignment']) ? '<i class="fas fa-star" style="color:yellow;"></i><br>'.$data['assignment'] : null ?></td>
												<td class="text-center"><?= $data['progress_materi'] ?></td>
												<td class="text-center"><span class="badge <?= $data['enroll_status'] == 'SELESAI' ? 'badge-success' : 'badge-warning' ?>""><?= $data['enroll_status'] ?></span></td>
												<td class="text-center"><?= isset($val['score_feedback']) ? '<i class="fas fa-star" style="color:yellow;"></i><br>'.$val['score_feedback'] : null ?></td>
												<td class="text-center"><?= $data['enroll_time'] ?></td>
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

<?php $this->load->view('admin/base/base_js');  ?>

<script type="text/javascript">
	$('.datatable').dataTable({
			dom: 'Bfrtip',
			// buttons: [
			// 	'copy', 'csv', 'excel', 'pdf', 'print'
			// ]
			buttons: {
				buttons: [
					{ extend: 'copy', className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn' },
					{ extend: 'excel', className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn' },
					{ extend: 'pdf', className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn' },
					{ extend: 'print', className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn' },
					{ extend: 'csv', className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn' }
				]
			}
		});

	$('.select').select2({
		theme: "bootstrap",
	});
</script>

</body>
</html>