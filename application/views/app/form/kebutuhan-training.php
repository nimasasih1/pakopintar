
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

	.href-menu,.href-menu:hover {
		text-decoration: none !important;
	}

	input[type=text],
	input[type=number],
	.form-control,
	input[type=month]{
		border-radius: 20px !important;
	}
</style>

<div class="main-panel">
<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-4">
			
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--4">
			<h1 class="text-white font-weight-bold">FORM KEBUTUHAN TRAINING</h1>
			
			<div class="row">
				<div class="col-md-12">
					<div class="card" style="border-radius:15px !important;">
						<div class="card-body">
                            <div class="row">
                                <div class="col-12 text-center">
                                    <small class="badge badge-primary">Kebutuhan Training</small>
                                    <div>
                                        <H2>PAKO GROUP</H2>
                                    </div>
									<div>
										<small></small>
									</div>
                                    <hr width="50%">
                                </div>
                            </div>
                            <div class="row">
								<div class="col-lg-3">
									<div class="form-group">
										<label for="">Category Training</label>
										<select name="category" id="category" class="selectpicker form-control" required>
											<option value=""> - </option>
											<option value="Basic Mentality">1. Basic Mentality</option>
											<option value="Leadership">2. Leadership</option>
											<option value="Technical Skill">3. Technical Skill</option>
										</select>
									</div>
								</div>
								<div class="col-lg-4">
									<div class="form-group">
										<label for="">Judul Training</label>
										<input type="text" required class="form-control" name="judul_training" upper="true" id="judul_training">
									</div>
								</div>
								<div class="col-lg-4">
									<div class="form-group">
										<label for="">Sasaran Training</label>
										<!-- <input type="text" class="form-control" name="sasaran_training" id="sasaran_training"> -->
										<select name="sasaran_training" id="sasaran_training" class="form-control selectpicker">
											<option value="">-</option>
											<option value="Operator/Staff">Operator/Staff</option>
											<option value="GL/Junior Staff">GL/Junior Staff</option>
											<option value="Foreman/Senior Staff">Foreman/Senior Staff</option>
											<option value="SPV">SPV</option>
										</select>
									</div>
								</div>
                            </div>
							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<label for="">Jumlah Peserta</label>
										<input type="number" class="form-control" id="jumlah_peserta" name="jumlah_peserta">
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<label for="">Agenda</label>
										<input type="month" class="form-control" name="bulan" id="bulan">
									</div>
								</div>
							</div>
							<div class="card-footer text-right">
								<button class="btn btn-md btn-primary" id="btn-add">Add</button>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-12">
							<div class="card">
								<div class="card-body">
									<div class="table-responsive">
									<form action="<?= base_url('app/next_input_form') ?>" method="post">
										<table class="table table-bordered table-hover text-center">
											<thead class="bg-primary text-white">
												<tr>
													<th>JENIS TRAINING</th>
													<th>KATEGORI</th>
													<th>NAMA TRAINING</th>
													<th>SASARAN TRAINING</th>
													<th>JUMLAH PESERTA</th>
													<th>USULAN PELAKSANAAN</th>
												</tr>
											</thead>
											<input type="hidden" value="<?=$code?>" readonly name="code" class="form-control">
											<tbody id="tbody">
											</tbody>
										</table>
									</div>
									<div class="text-right">
										<button class="btn btn-md btn-secondary" id="btn-submit-form">Next Input --></button>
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
</div>


<?php $this->load->view('app/base/base_js');  ?>

<script type="text/javascript">
	$('.able').DataTable({});
</script>

<script>
	$('#btn-add').click(function(){
		// var jenis_training = $('#jenis_training option:selected').val();
		var category = $('#category option:selected').val();
		var judul = $('#judul_training').val();
		var sasaran = $('#sasaran_training option:selected').val();
		var bulan = $('#bulan').val();
		var jml_peserta = $('#jumlah_peserta').val();

		if(category == '' || judul == '' || sasaran == '' || bulan == '' || jml_peserta == ''){
			swal('warning','Pastikan semua sudah di isi.','warning');
		}else{
			$('#tbody').append("<tr><td><?=$jenis_training?> <input name='jenis_training' hidden value='<?=$jenis_training?>'></td><td>"+category+" <input hidden name='category[]' value='"+category+"'></td><td>"+judul+"<input name='judul[]' hidden value='"+judul+"'></td><td>"+sasaran+" <input name='sasaran_training[]' hidden value='"+sasaran+"'></td><td>"+jml_peserta+" <input hidden name='jml_peserta[]' value='"+jml_peserta+"'></td><td>"+bulan+" <input hidden name='bulan[]' value='"+bulan+"'></td></tr>");
		
			$('#category').prop('selectedIndex', 0);
			$('#judul_training').val('');
			$('#sasaran_training').val('');
			$('#bulan').val('');
			$('#jumlah_peserta').val('');
		}
	});

	$('#btn-submit-form').click(function(){
		$('#form').submit();
	});
</script>

</body>
</html>