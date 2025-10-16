<?php
$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name	= $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<?php $this->load->view('app/base/header');  ?>
<div class="main-panel">
	<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3 mt-3">Form Permintaan Training</h1>
				</div>
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">

			<div class="card">
				<div class="card-body">

					<div class="row mt-4">
						<div class="col-md-8 mx-auto text-center">
							<span class="badge badge-primary badge-pill">Pengajuan</span>
							<h1 class="mt-0"><b>Form Permintaan Training</b></h1>
							<h5 class="mt-0"><b>PAKO GROUP</b></h5>
						</div>
					</div>

					<hr style="width:30%">

					<div class="row justify-content-center m-0">
						<div class="col-md-10">
							<form method="POST">
								<h6 class="heading-small text-muted"><b>Rencana Manpower</b></h6>
								<hr class="mt-2 mb-2">

								<div class="pl-5">
									<div class="form-group form-show-validation row">
										<label for="select-trainer" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">LIST EMPLOYEE</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<select id="select-trainer" class="form-control" name="select-trainer[]" required multiple>
												<?php
												$employees = $this->db->query("SELECT NPK, NAME FROM euclid.masterdata ORDER BY NAME")->result();
												foreach ($employees as $emp) {
													echo "<option value='{$emp->NPK}'>{$emp->NAME}</option>";
												}
												?>
											</select>
										</div>
									</div>
									<div class="form-group form-show-validation row">
										<label for="classtipe" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">KATEGORI TRAINING</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<select class="form-control selectpicker" name="classtipe" id="classtipe" required>
												<option value="">Pilih Kategori Training</option>
												<option value="TRAINING">INDUKSI</option>
												<option value="REFRESHMENT">REFRESHMENT</option>
												<option value="PROJECT">SKILL UP</option>
												<option value="MENTORING">BENCHMARK</option>
												<option value="BENCHMARK">SOSIALISASI</option>
											</select>
										</div>
									</div>
								</div>

								<h6 class="heading-small text-muted"><b>Informasi Training</b></h6>
								<hr class="mt-2 mb-2">
								<?php $posisi = $sess_userdata_pakopintar['POSITION_NAME']; ?>
								<div class="pl-5">
									<div class="form-group form-show-validation row">
										<label for="categoryclassmain" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Kurikulum Training</label>
										<div class="col-lg-3 col-md-3 col-sm-3">
											<select class="form-control categoryclass selectpicker" name="txt_categoryclass" id="categoryclassmain" required>
												<option value="">Pilih Kurikulum Training</option>
												<option value="1">BASIC MENTALITY</option>
												<option value="2">LEADERSHIP</option>
												<option value="3">TECHNICAL SKILL</option>
											</select>
										</div>
										<label for="dev_process" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Jenis Training</label>
										<div class="col-lg-3 col-md-3 col-sm-3">
											<select class="form-control dev_process selectpicker" name="txt_process" id="dev_process" onclick="showInput()" required>
												<option value="">Pilih Jenis Training</option>
												<option value="INTERNAL">INTERNAL</option>
												<option value="EKSTERNAL" <?php echo ($posisi != 'DEPARTMENT HEAD' && $posisi != 'DEPUTY DEPARTMENT HEAD' && $posisi != 'DEPUTY DIVISION HEAD' && $posisi != 'DIVISION HEAD') ? 'disabled' : ''; ?>>EKSTERNAL</option>
											</select>
										</div>
									</div>
									<div class="form-group form-show-validation row">
										<label for="recomenclassmain" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Judul Training</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<input class="form-control recomenclass" name="txt_classname" id="recomenclassmain" required>
											<div id="lainnya" style="display:none">
												<div class="form-group">
													<textarea class="form-control text-default" cols="30" rows="5" autocomplete="off" name="otherclass"></textarea>
												</div>
											</div>
										</div>
									</div>
									<div class="form-group form-show-validation row">
										<label for="txt_target" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Target Training</label>
										<div class="col-lg-3 col-md-3 col-sm-3">
											<select class="form-control dev_process selectpicker" name="txt_target" id="txt_target" required>
												<option value="">Target Training</option>
												<option value="EXISTING">EXISTING</option>
												<option value="NEWMP">NEW MP</option>
												<option value="EXISTING&NEW-MP">EXISTING & NEW MP</option>
											</select>
										</div>
										<label for="lv_target" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Level Target</label>
										<div class="col-lg-3 col-md-3 col-sm-3">
											<select class="form-control dev_process selectpicker" name="lv_target" id="lv_target" required>
												<option value="">Pilih Jenis Level</option>
												<option value="OPERATOR">OPERATOR</option>
												<option value="GROUP_LEADER">GROUP LEADER</option>
												<option value="STAFF">STAFF</option>
												<option value="SUPERVISOR">SUPERVISOR</option>
												<option value="DEPT_HEAD">DEPARTMENT HEAD</option>
												<option value="DIV_HEAD">DIVISION HEAD</option>
											</select>
										</div>
									</div>
									<div class="form-group form-show-validation row">
										<label for="start_date" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal Pelaksanan</label>
										<div class="col-lg-6 col-md-6 col-sm-6">
											<input class="form-control datepicker text-default" placeholder="Select date" name="start_date" autocomplete="off" required>
										</div>
									</div>
									<div class="form-group form-show-validation row" style="display: none;" id="background_section">
										<label for="txt_latar_belakang" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Latar Belakang Training</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<textarea class="form-control text-default" id="txt_latar_belakang" name="txt_latar_belakang" rows="5" style="height: 100%;" placeholder="Latar Belakang"></textarea>
										</div>
									</div>
									<div class="form-group form-show-validation row">
										<label for="txt_tujuan_pelatihan" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tujuan Training</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<textarea class="form-control text-default" id="txt_tujuan_pelatihan" name="txt_tujuan_pelatihan" rows="5" style="height: 100%;" placeholder="Tujuan Training" required></textarea>
										</div>
									</div>
									<div class="form-group form-show-validation row" style="display: none;" id="materi_section">
										<label for="txt_materi" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Materi Training</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<textarea class="form-control text-default" id="txt_materi" name="txt_materi" rows="5" style="height: 100%;" placeholder="Materi Training"></textarea>
										</div>
									</div>
								</div>

								<h6 class="heading-small text-muted"><b>Data Trainer</b></h6>
								<hr class="mt-2 mb-2">

								<div class="pl-5">
									<div class="form-group form-show-validation row">
										<label for="txt_penyelenggara" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Penyelenggara</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<input type="text" name="txt_penyelenggara" id="txt_penyelenggara" class="form-control text-default" required>
										</div>
									</div>
									<div class="form-group form-show-validation row">
										<label for="txt_trainer" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Instruktur</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<input type="text" name="txt_trainer" id="txt_trainer" class="form-control text-default">
										</div>
									</div>
									<div class="form-group form-show-validation row" style="display: block;" id="biaya_section">
										<label for="txt_biaya" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Biaya</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<input type="text" name="txt_biaya" id="txt_biaya" class="form-control text-default">
										</div>
									</div>
								</div>

								<hr class="mt-2 mb-2">

								<div class="form-group">
									<div class="col-md-12">
										<div class="d-flex flex-row-reverse">
											<button type="submit" class="btn btn-warning">Submit</button>
										</div>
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

<?php $this->load->view('app/base/base_js');  ?>

<script type="text/javascript">
	$('#tb-kelas').DataTable({});
	$('#basic-datatables').dataTable({
		lengthChange: false,
		searching: false
	});
</script>

<script type="text/javascript">
	$(function() {
		$('.datepicker').datepicker({
			format: "yyyy-mm",
			startView: "months",
			minViewMode: "months"
		});
	});
</script>

<script>
	$(document).ready(function() {
		$("#add").click(function() {
			$('#txt_npk').val($('#select-trainer').val());
			$('#txt_training').val($('#classtipe option:selected').val());
			$("#add-tna").modal();
			$('.datepicker').datepicker();
			$('.form-control').select2({
				theme: "bootstrap",
			});
		});

		$('.dev_process').on('change', function() {
			var param = $(this).val();
			var key = $(".categoryclass").val();
			console.log(param);
			console.log(key);
			$.ajax({
				type: "POST",
				url: "<?php echo base_url('app/get_class') ?>",
				dataType: "JSON",
				data: {
					key: key,
					param: param
				},
				cache: false,
				success: function(data) {
					// console.log(data);
					var recomenclass = $('.recomenclass');
					recomenclass.empty();
					recomenclass.append("<option value='-'>Pilih Salah satu</option>");
					for (var i = 0; i < data.length; i++) {
						recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" +
							data[i].class_name + "</option>");
					}
					recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
					recomenclass.change();
				}
			});
		});

		$('.recomenclass').on('change', function() {
			var key = $(this).val();
			if (key == "lainnya") {
				document.getElementById('lainnya').style.display = 'block';
			}

		});

		// TRAINER
		$("#select-trainer").select2({
			minimumInputLength: 2,
			ajax: {
				url: "<?= base_url('admin/get_request_list_employee1') ?>",
				dataType: 'json',
				delay: 250,
				data: function(params) {
					return {
						nama: params.term // search term
					};
				},
				processResults: function(data) {
					return {
						results: $.map(data, function(item) {
							return {
								id: item.npk,
								text: item.nama
							};
						})
					};
				},
				cache: true
			}
		});
	});

	function savedata() {

		var npk = $('#select-trainer').val();
		var training = $('#classtipe').val();
		// alert(npk);
	}

	function savenpk() {
		$("#txt_npk1").val($('#select-trainer').val());
	}
</script>
<script>
	var devProcessSelect = document.getElementById("dev_process");
	var latarBelakang = document.getElementById("txt_latar_belakang").parentNode.parentNode;
	var materiTraining = document.getElementById("txt_materi").parentNode.parentNode;
	var biayaTraining = document.getElementById("txt_biaya").parentNode.parentNode;

	devProcessSelect.addEventListener("change", function() {
		if (devProcessSelect.value == "INTERNAL") {
			// alert('test');
			latarBelakang.style.display = "none";
			materiTraining.style.display = "none";
			biayaTraining.style.display = "none";
		} else {
			// alert('ini external');
			latarBelakang.style.display = "";
			materiTraining.style.display = "";
			biayaTraining.style.display = "";
		}
	});
</script>
<script>
	$(document).ready(function() {
		$('#select-trainer').select2({
			placeholder: "Pilih karyawan...",
			width: '100%' // opsional: biar select2 menyesuaikan lebar container
		});
	});
</script>

</body>

</html>