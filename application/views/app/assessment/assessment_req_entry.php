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
		<div class="container-fluid ml-3 text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mt-0"><b>Entry Assessment</b></h1>
				</div>
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">

			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="col-md-8 mx-auto text-center">
									<span class="badge badge-primary badge-pill">PAKO GROUP</span>
									<h1 class="mt-0"><b>Assessment Request</b></h1>
									<!-- <h5 class="mt-0"><b>PAKO GROUP</b></h5> -->
								</div>
							</div>
							<div class="row">
								<div class="col-lg-12">
										<h6 class="heading-small text-muted"><b></b></h6>
										<hr class="mt-2 mb-2">

										<div class="form-group form-show-validation row ">
											<label for="name" class="col-lg-2 mt-sm-2 text-primary text-left">LIST EMPLOYEE :</label>
											<input type="hidden" name="txt_npk1" id="txt_npk1">
											<div class="col-lg-10">
												<select id="select-employee" style="width:100%;" class="form-control selectpicker select-modal" name="employee" required>
													<option value="" disabled selected>Pilih salah satu</option>
													<?php foreach($my_user as $user){ ?>
													<option value="<?= $user['NPK'] ?>"><?= $user['NAME'] ?></option>
													<?php } ?>
												</select>
											</div>
										</div>
										<hr width="70%">

										<div class="row">
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">NPK</label>
													<input type="text" class="form-control" readonly id="opt-npk">
												</div>
											</div>
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">NAME</label>
													<input type="text" class="form-control" readonly id="opt-name">
												</div>
											</div>
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">JOB AREA</label>
													<input type="text" class="form-control" readonly id="opt-job-area">
												</div>
											</div>
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">LEVEL</label>
													<input type="text" class="form-control" readonly id="opt-level">
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">GRADE</label>
													<input type="text" class="form-control" readonly id="opt-grade">
												</div>
											</div>
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">POSITION</label>
													<input type="text" class="form-control" readonly id="opt-position">
												</div>
											</div>
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">PLANNING LEVEL</label>
													<input type="text" class="form-control" readonly id="opt-planning-level">
												</div>
											</div>
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">BILLING ADDRES</label>
													<input type="text" class="form-control" readonly id="opt-billing-addres">
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">SUB AREA</label>
													<input type="text" class="form-control" readonly id="opt-sub-area">
												</div>
											</div>
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">NO WA</label>
													<input type="text" class="form-control" readonly id="opt-no-wa">
												</div>
											</div>
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">EMAIL</label>
													<input type="text" class="form-control" readonly id="opt-email">
												</div>
											</div>
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">REASON</label>
													<select class="form-control" id="opt-reason">

													</select>
												</div>
											</div>
											<div class="col-lg-3">
												<div class="form-group">
													<label class="form-contrl-label">PLANNING POSITION</label>
													<select class="form-control" id="opt-planning-position">
														...
													</select>
												</div>
											</div>
										</div>
										<input type="hidden" class="form-control" readonly id="opt-type">
										<div class="mt-4">
											<div class="col text-right mr-2">
												<button id="btn-pilih" class="btn btn-primary btn-md btn-rounded">Select</button>
											</div>
										</div>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<form method="POST">
								<div class="table-responsive">
									<table class="table text-center">
										<thead class="thead-light">
											<tr>
												<th>NPK</th>
												<th>NAME</th>
												<th>JOB AREA</th>
												<th>LEVEL</th>
												<th>SUB GRADE</th>
												<th>POSITION</th>
												<th>REASON</th>
												<th>PLANNING LEVEL</th>
												<th>PLANNING POSITION</th>
												<th>BILLING ADDRES</th>
												<th>NO WA</th>
												<th>EMAIL</th>
												<th>SUB AREA</th>
											</tr>
										</thead>
										<tbody id="tb-entry">

										</tbody>
									</table>
								</div>
								<div class="text-right mt-4">
									<button class="btn btn-md btn-primary" type="submit">Submit</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>

	<div class="modal fade" id="modal-type">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-body">
					<div class="row">
						<div class="col-lg-6 mx-auto text-center" style="margin-top: -100px;">
							<img src="<?= base_url('assets/img/success.jpg') ?>" class="img-fluid rounded-circle" style="border:solid 1px blue;">
						</div>
					</div>
					<div class="row">
						<div class="col-lg-12 text-center">
							<h2 class="">Choose assessment type.</h2>
							<hr width="50%">
						</div>
						<div class="col-12 mt-2">
							<div class="row">
								<div class="col-lg-6">
									<a href="#" onclick="get_type('Hard skill')">
										<div class="card" style="border-radius: 20px; border:solid 1px blue;">
											<div class="card-body text-center">
												<h3>Hard skill</h3>
												<span>(Technical)</span>
											</div>
										</div>
									</a>
								</div>
								<div class="col-lg-6">
									<a href="#" onclick="get_type('Soft skill')">
										<div class="card" style="border-radius: 20px; border:solid 1px blue;">
											<div class="card-body text-center">
												<h3>Soft skill</h3>
												<span>(Value Driven/Leadership/Business)</span>
											</div>
										</div>
									</a>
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
		$('#basic-datatables').dataTable({
			lengthChange: false,
			searching: false
		});

		function get_type(type){
			$('#opt-type').val(type);
			$('#modal-type').modal('hide');
		}
	</script>

  <script type="text/javascript">
    $(function() {
        $('.datepicker').datepicker( {
          format: "yyyy-mm-dd",
          startView: "days", 
          // minViewMode: "months"
        });
    });
  </script>

	<script>
		$('#select-employee').select2({theme:"bootstrap"});

		$(document).ready(function () {
			$('#modal-type').modal({backdrop: 'static', keyboard: false});

			$('#select-employee').change(function(){
				var npk = $('#select-employee option:selected').val();
				
				$.ajax({
					type:"POST",
					url: "<?= base_url('app/get_data_employee/') ?>"+npk,
					dataType: "JSON",
					success: function(result){
						// console.log(result);
						$('#opt-npk').val(result['NPK']);
						$('#opt-name').val(result['NAME']);
						$('#opt-job-area').val(result['UNIT_NAME']);
						$('#opt-level').val(result['KJ']);
						$('#opt-grade').val(result['GRADE']);
						$('#opt-position').val(result['POSITION_NAME']);
						$('#opt-planning-level').val(result['KJ_PLAN']);
						$('#opt-billing-addres').val(result['AREA']);
						$('#opt-sub-area').val(result['SUBAREA_NAME']);
						$('#opt-no-wa').val(result['PMTELP']);
						$('#opt-email').val(result['EMAIL']);

						$('#opt-reason').html("<option value='' selected disabled>Pilih salah satu</option> <option value='PROYEKSI'>PROYEKSI</option> <option value='KALIBRASI'>KALIBRASI</option>");

						get_list_position(result['KJ_PLAN']);
					}
				});
			});

			function get_list_position(kj){
				$.ajax({
					type:"POST",
					url: "<?= base_url('app/get_list_position/') ?>"+kj,
					dataType: "JSON",
					success: function(data){
						// console.log(data);
						$('#opt-planning-position').empty();
						$('#opt-planning-position').append("<option value='' selected disabled>Pilih salah satu</option>")
						for(var i=0; i < data.length; i++){
							$('#opt-planning-position').append("<option value='"+data[i]['POSITION_NAME']+"'>"+data[i]['POSITION_NAME']+"</option>");
						}	
					}
				});
			}

			$('#btn-pilih').click(function(e){
				var npk 			= $('#opt-npk').val();
				var name 			= $('#opt-name').val();
				var job_area 		= $('#opt-job-area').val();
				var level 			= $('#opt-level').val();
				var grade 			= $('#opt-grade').val();
				var position 		= $('#opt-position').val();
				var planning_level 	= $('#opt-planning-level').val();
				var billing_addres 	= $('#opt-billing-addres').val();
				var sub_area 		= $('#opt-sub-area').val();
				var no_wa 			= $('#opt-no-wa').val();
				var reason			= $('#opt-reason option:selected').val();
				var planning_position = $('#opt-planning-position option:selected').val();
				var type			= $('#opt-type').val();
				var email			= $('#opt-email').val();
			
				if($('#opt-planning-position option:selected').val() == '' || $('#opt-reason option:selected').val() == '' || reason == undefined){
					swal('Ada field yang kosong!','','error');
				}else{
					$('#tb-entry').append("<tr> <td> <input type='hidden' name='type[]' value='"+type+"'> <input type='hidden' name='npk[]' value='"+npk+"'>"+npk+"</td> <td><input type='hidden' name='name[]' value='"+name+"'>"+name+"</td> <td><input type='hidden' name='job_area[]' value='"+job_area+"'>"+job_area+"</td> <td><input type='hidden' name='level[]' value='"+level+"'>"+level+"</td> <td><input type='hidden' name='grade[]' value='"+grade+"'>"+grade+"</td> <td><input type='hidden' name='position[]' value='"+position+"'>"+position+"</td> <td><input type='hidden' name='reason[]' value='"+reason+"'>"+reason+"</td> <td><input type='hidden' name='planning_level[]' value='"+planning_level+"'>"+planning_level+"</td> <td><input type='hidden' name='planning_position[]' value='"+planning_position+"'>"+planning_position+"</td> <td><input type='hidden' name='billing_addres[]' value='"+billing_addres+"'>"+billing_addres+"</td> <td><input class='form-control' required type='hidden' style='min-width: 200px !important;' name='no_wa[]' value='"+no_wa+"'>"+no_wa+"</td> <td><input class='form-control' style='min-width: 200px !important;' required type='hidden' name='email[]' value='"+email+"'>"+email+"</td> <td><input type='hidden' name='sub_area[]' value='"+sub_area+"'>"+sub_area+"</td> </tr>");

					$('#opt-npk').val('');
					$('#opt-name').val('');
					$('#opt-job-area').val('');
					$('#opt-level').val('');
					$('#opt-grade').val('');
					$('#opt-position').val('');
					$('#opt-planning-level').val('');
					$('#opt-billing-addres').val('');
					$('#opt-sub-area').val('');
					$('#opt-no-wa').val('');
					$('#opt-reason').empty();
					$('#opt-planning-position').empty();
				}
			});
		});
	</script>

	<!-- <script type="text/javascript">
		$(document).ready(function () {
			$('.categoryclass').on('change', function () {
				var key = $(this).val();
				var process = $("#process").val();
				console.log(process);
				$.ajax({
					type: "POST",
					url: "<?php // echo base_url('app/get_class')?>",
					dataType: "JSON",
					data: {
						key: key
					},
					cache: false,
					success: function (data) {
						// console.log(data);
						var $recomenclass = $('.recomenclass');
						$recomenclass.empty();
            			$recomenclass.append("<option value='-'>Pilih Salah satu</option>");
						for (var i = 0; i < data.length; i++) {
							$recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" +
								data[i].class_name + "</option>");
						}
						$recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
						$recomenclass.change();

					}
				});
			});
		})
	</script> -->


	<!-- <script type="text/javascript">
		$(document).ready(function () {
			$('.dev_process').on('change', function () {
				var param = $(this).val();
				var key 	= $(".categoryclass").val();
				console.log(param);
				console.log(key);
				$.ajax({
					type: "POST",
					url: "<?php // echo base_url('app/get_class')?>",
					dataType: "JSON",
					data: {
						key: key, 
						param: param
					},
					cache: false,
					success: function (data) {
						// console.log(data);
						var $recomenclass = $('.recomenclass');
						$recomenclass.empty();
            			$recomenclass.append("<option value='-'>Pilih Salah satu</option>");
						for (var i = 0; i < data.length; i++) {
							$recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" +
								data[i].class_name + "</option>");
						}
						$recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
						$recomenclass.change();
					}
				});
			});
		})
	</script> -->


	<!-- <script>
		$(document).ready(function () {
			// TRAINER
			$("#select-trainer").select2({
				tags: [],
				// multiple: true,
				// tokenSeparators: [',', ' '],
				minimumInputLength: 2,
				minimumResultsForSearch: 10,
				ajax: {
					url: "<?= base_url('admin/get_request_list_employee') ?>",
					dataType: "json",
					type: "GET",
					data: function (params) {

						var queryParameters = {
							nama: params.term
						}
						console.log(queryParameters);
						return queryParameters;
					},
					processResults: function (data) {
						return {
							results: $.map(data, function (item) {
								return {
									text: item.nama,
									// slug: item.nama,
									id: item.npk
								}
							})
						};
					}
				}
			});

			$("#select-competency").select2({
				tags: [],
				// multiple: true,
				// tokenSeparators: [',', ' '],
				minimumInputLength: 2,
				minimumResultsForSearch: 10,
				ajax: {
					url: "<?= base_url('admin/get_request_list_competency') ?>",
					dataType: "json",
					type: "GET",
					data: function (params) {

						var queryParameters = {
							nama: params.term
						}
						console.log(queryParameters);
						return queryParameters;
					},
					processResults: function (data) {
						return {
							results: $.map(data, function (item) {
								return {
									text: item.name,
									// slug: item.nama,
									id: item.kode_transaksi
								}
							})
						};
					}
				}
			});
		}) -->


		<!-- function savedata(){
			var npk = $('#select-trainer').val();
			var training = $('#classtipe').val();
			alert(npk);
			// window.location.href = "<?=base_url()?>app/tna_form_entry_m/"+encodeURI(npk)+"/"+training;
		}

		function savenpk(){
			$("#txt_npk1").val($('#select-trainer').val());
		}

		function savecompetency(){
			$("#txt_competency1").val($('#select-competency').val());
		}

	</script> -->


	</body>
	</html>
