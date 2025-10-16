<?php
$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name	= $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('app/base/header');  ?>

<style type="text/css">

</style>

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

			<div class="card card-bordered border-secondary">
				<div class="card-body">

					<div class="row mt-4">
						<div class="col-md-8 mx-auto text-center">
							<span class="badge badge-warning badge-pill">EDIT</span>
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
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">LIST EMPLOYEE</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<input type="hidden" class="form-control" name="kode_request" readonly value="<?= $tna_form['kode_request'] ?>">
											<select id="select-trainer" class="form-control" name="select-trainer[]" required multiple="" onchange="savenpk();">
												<?php foreach ($list_employee as $user) { ?>
													<option selected value="<?= $user['npk'] ?>"><?= $user['nama'] ?></option>
												<?php } ?>
											</select>
										</div>
									</div>
									<!-- KATEGORI TRAINING -->
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">KATEGORI TRAINING</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<select class="form-control selectpicker" name="classtipe" id="classtipe" required>
												<option <?= $tna_form['class_tipe'] == 'INDUKSI' ? 'selected' : null ?> value="INDUKSI">INDUKSI</option>
												<option <?= $tna_form['class_tipe'] == 'REFRESHMENT' ? 'selected' : null ?> value="REFRESHMENT">REFRESHMENT</option>
												<option <?= $tna_form['class_tipe'] == 'SKILL_UP' ? 'selected' : null ?> value="SKILL_UP">SKILL UP</option>
												<option <?= $tna_form['class_tipe'] == 'BENCHMARK' ? 'selected' : null ?> value="BENCHMARK">BENCHMARK</option>
												<option <?= $tna_form['class_tipe'] == 'SOSIALISASI' ? 'selected' : null ?> value="SOSIALISASI">SOSIALISASI</option>
											</select>
										</div>
									</div>
								</div>

								<h6 class="heading-small text-muted"><b>Informasi Training</b></h6>
								<hr class="mt-2 mb-2">

								<div class="pl-5">
									<!-- JENIS TRAINING -->
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Jenis Training</label>
										<div class="col-lg-3 col-md-3 col-sm-3">
											<select class="form-control dev_process selectpicker" name="txt_process" id="dev_process">
												<option <?= $tna_form['type_process'] == 'INTERNAL' ? 'selected' : null ?> value="INTERNAL">INTERNAL</option>
												<option <?= $tna_form['type_process'] == 'EKSTERNAL' ? 'selected' : null ?> value="EKSTERNAL">EKSTERNAL</option>
											</select>
										</div>
										<!-- KURIKULUM TRAINING -->
										<label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Kurikulum Training</label>
										<div class="col-lg-3 col-md-3 col-sm-3">
											<select class="form-control categoryclass selectpicker" name="txt_categoryclass" id="categoryclassmain">
												<option <?= $tna_form['class_category'] == 'BASIC MENTALITY' ? 'selected' : null ?> value="1">BASIC MENTALITY</option>
												<option <?= $tna_form['class_category'] == 'LEADERSHIP' ? 'selected' : null ?> value="2">LEADERSHIP</option>
												<option <?= $tna_form['class_category'] == 'TECHNICAL SKILL' ? 'selected' : null ?> value="3">TECHNICAL SKILL</option>
											</select>
										</div>
									</div>
									<!-- JUDUL TRAINING -->
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Judul Training</label>
										<div class="ol-lg-9 col-md-9 col-sm-8">
											<input type="text" class="form-control recomenclass" name="txt_classname" id="recomenclassmain" value="<?= $tna_form['class_name'] ?>" autocomplete="off">
											<div id="lainnya" class="form-group" <?php if ($tna_form['class_name'] == 'lainnya') { ?> style="display:blok" <?php } else { ?> style="display:none" <?php } ?>>
											</div>
										</div>
									</div>
									<!-- TARGET TRAINING -->
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Target Training</label>
										<div class="col-lg-3 col-md-3 col-sm-3">
											<select class="form-control  selectpicker" name="txt_process" id="txt_process">
												<option <?= $tna_form['competence'] == 'EXISTING' ? 'selected' : null ?> value="EXISTING">EXISTING</option>
												<option <?= $tna_form['competence'] == 'NEWMP' ? 'selected' : null ?> value="NEWMP">NEW MP</option>
												<option <?= $tna_form['competence'] == 'EXISTING&NEW-MP' ? 'selected' : null ?> value="EXISTING&NEW-MP">EXISTING & NEW-MP</option>
											</select>
										</div>
										<!-- LEVEL TARGET -->
										<label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Level Target</label>
										<div class="col-lg-3 col-md-3 col-sm-3">
											<select class="form-control categoryclass selectpicker" name="txt_level" id="leveltarget">
												<option <?= $tna_form['level_target'] == 'OPERATOR' ? 'selected' : null ?> value="1">OPERATOR</option>
												<option <?= $tna_form['level_target'] == 'GROUP_LEADER' ? 'selected' : null ?> value="2">GROUP LEADER</option>
												<option <?= $tna_form['level_target'] == 'STAFF' ? 'selected' : null ?> value="3">STAFF</option>
												<option <?= $tna_form['level_target'] == 'SUPERVISOR' ? 'selected' : null ?> value="3">SUPERVISOR</option>
												<option <?= $tna_form['level_target'] == 'DEPT_HEAD' ? 'selected' : null ?> value="3">DEPARTMENT HEAD</option>
												<option <?= $tna_form['level_target'] == 'DIV_HEAD' ? 'selected' : null ?> value="3">DIVISION HEAD</option>
											</select>
										</div>
									</div>
									<!-- START DATE -->
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal Mulai</label>
										<div class="col-lg-3 col-md-3 col-sm-3">
											<input class="form-control datepicker text-default" placeholder="Select date" name="start_date" value="<?= $tna_form['start_date2'] ?>">
										</div>
									</div>
									<!-- LATAR BELAKANG -->
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Latar Belakang<br> Training</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<textarea class="form-control text-default" id="txt_latar_belakang" name="txt_latar_belakang" rows="5" style="height: 100%;" placeholder="Latar Belakang"><?= $tna_form['latar_belakang'] ?></textarea>
										</div>
									</div>
									<!-- TUJUAN TRAINING -->
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tujuan Training</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<textarea class="form-control text-default" id="txt_tujuan_pelatihan" name="txt_tujuan_pelatihan" rows="5" style="height: 100%;" placeholder="Tujuan Pelatihan"><?= $tna_form['tujuan'] ?></textarea>
										</div>
									</div>
									<!-- MATERI TRAINING -->
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Materi Training</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<textarea class="form-control text-default" id="txt_materi" name="txt_materi" rows="5" style="height: 100%;" placeholder="Materi Pelatihan"><?= $tna_form['materi'] ?></textarea>
										</div>
									</div>
								</div>

								<h6 class="heading-small text-muted"><b>Data Trainer</b></h6>
								<hr class="mt-2 mb-2">

								<div class="pl-5">
									<!-- Penyelengara -->
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Penyelenggara</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<input type="text" name="txt_penyelenggara" id="txt_penyelenggara" class="form-control text-default" value="<?= $tna_form['penyelenggara'] ?>">
										</div>
									</div>
									<!-- instruktur -->
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Instruktur</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<input type="text" name="txt_trainer" id="txt_trainer" class="form-control text-default" value="<?= $tna_form['trainer'] ?>">
										</div>
									</div>
									<!-- Biaya training -->
									<div class="form-group form-show-validation row ">
										<label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Biaya Training</label>
										<div class="col-lg-9 col-md-9 col-sm-8">
											<input type="number" name="txt_biaya" id="txt_biaya" class="form-control text-default" value="<?= $tna_form['biaya'] ?>">
										</div>
									</div>
								</div>

								<div class="table-responsive mt-4">
									<div class="col text-right mr-2">
										<button type="submit" class="btn btn-primary">Ajukan</button>
									</div>
								</div>
							</form>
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
		});
	</script>

	<script type="text/javascript">
		$(document).ready(function() {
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
						console.log(data);
						var recomenclass = $('.recomenclass');
						recomenclass.empty();
						recomenclass.append("<option value='-'>Pilih Salah satu</option>");
						for (var i = 0; i < data.length; i++) {
							recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" + data[i].class_name + "</option>");
						}
						recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
						recomenclass.change();
					}
				});
			});
		})
	</script>

	<script type="text/javascript">
		$(document).ready(function() {
			$('.recomenclass').on('change', function() {
				var key = $(this).val();
				if (key == "lainnya") {
					document.getElementById('lainnya').style.display = 'block';
				}

			});
		})
	</script>


	<script>
		$(document).ready(function() {
			$("#select-trainer").select2({
				tags: [],
				theme: 'bootstrap',
				// multiple: true,
				// tokenSeparators: [',', ' '], 
				minimumInputLength: 2,
				minimumResultsForSearch: 10,
				ajax: {
					url: "<?= base_url('admin/get_request_list_employee') ?>",
					dataType: "json",
					type: "GET",
					data: function(params) {

						var queryParameters = {
							nama: params.term
						}
						// console.log(queryParameters);
						return queryParameters;
					},
					processResults: function(data) {
						return {
							results: $.map(data, function(item) {
								return {
									text: item.nama,
									// slug: item.nama,
									id: item.npk
								}
							})
						}
					}
				}
			});
		});


		function savedata() {

			var npk = $('#select-trainer').val();
			var training = $('#classtipe').val();
			alert(npk);
			console.log(training);
			console.log(npk);
			return false;
			// window.location.href = "<?= base_url() ?>app/tna_form_entry_m/"+encodeURI(npk)+"/"+training;
		}

		function savenpk() {
			// document.getElementById("myText").required = true;
			$("#txt_npk1").val($('#select-trainer').val());
		}
	</script>


	</body>

	</html>