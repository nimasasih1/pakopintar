
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	
	.pilihan {
		margin: 0px;
	}
	.selectgroup-button {
		padding: 0px;
	}

	.selectgroup-input:checked + .selectgroup-button .pilihan {
		background-color: #c5dfff;
	}

	a.btn_next_soal.disabled {
		pointer-events: none;
		color:#757575 !important;
    	border: 1px solid #757575 !important;
    	opacity: .5 !important;
	}

	
</style>

<div class="main-panel">
<div style="height:10%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				
				<!-- <div class="ml-auto">
					<a href="#" class="btn btn-info btn-round">Manage</a>
				</div> -->
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">
			


			<h1 class="text-white">Competency Assessment</h1>
			

			<!-- <div class="nav n">
  <a class="nav-link active" data-toggle="tab" href="#home">Home</a>

  <a class="nav-link" data-toggle="tab" href="#menu1">Menu 1</a>
  
</div> -->

<!-- Tab panes -->

			<div class="nav fade">
				<?php foreach ($list_soal as $key => $value) {  ?>
					<a class="nav-link" data-toggle="tab" href="#nav_<?= ($key+1) ?>" id="a_nav_<?= ($key+1) ?>"></a>
				<?php } ?>
			</div>

			<form method="POST">
				<div class="tab-content" id="myTabContent">
					<?php $nn=1; foreach ($list_soal as $key => $value) {  ?>
					
				
					
						<div class="tab-pane <?= $nn == 1 ? ' active' : '' ?>" id="nav_<?= $nn ?>" >
							<div class="row wrapper-soal mt-5" >
								<div class="col-md-12">
									<div class="card">
										<div class="card-header">Soal <b><?= $nn ?></b> dari <?= $total_soal ?></div>
										<div class="card-body">
											<div class="row">
												<div class="col-md-10 mb-4">
													<?= $value['soal'] ?>
												</div>
											</div>
											<?php  
												if($value['ilustrasi']!=""|| $value['ilustrasi']!=null){
											?>
											<div class="row">
												<div class="col-md-10 mb-4">
												<img src="<?=base_url()?>assets/img/img-idp/<?=$value['ilustrasi']?>">	
												</div>
											</div>
											<?php
												}
											?>

											

											<div class="row mb-3">
												<div class="col-sm-6 col-lg-6">
													<div class="selectgroup w-100">
														<label class="selectgroup-item">
															<input type="radio" name="rad_<?= $value['id_soal'] ?>" value="A" class="selectgroup-input opt_jawaban"  >
															
															<span class="selectgroup-button">
																<div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  >
																	<div class="d-flex align-items-center">
																		<span class="stamp stamp-md bg-primary mr-3">
																			A
																		</span>
																		<div>
																			<h5 class="mb-1"><?= $value['A'] ?></h5>
																		</div>
																	</div>
																</div>
															</span>
														</label>
														
													</div>
												</div>

												<div class="col-sm-6 col-lg-6">
													<div class="selectgroup w-100">
														<label class="selectgroup-item">
															<input type="radio" name="rad_<?= $value['id_soal'] ?>" value="B" class="selectgroup-input opt_jawaban" >
															
															<span class="selectgroup-button">
																<div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  >
																	<div class="d-flex align-items-center">
																		<span class="stamp stamp-md bg-primary mr-3">
																			B
																		</span>
																		<div>
																			<h5 class="mb-1"><?= $value['B'] ?></h5>
																		</div>
																	</div>
																</div>
															</span>
														</label>
														
													</div>
												</div>
											</div>

											<div class="row mb-3">
												<div class="col-sm-6 col-lg-6">
													<div class="selectgroup w-100">
														<label class="selectgroup-item">
															<input type="radio" name="rad_<?= $value['id_soal'] ?>" value="C" class="selectgroup-input opt_jawaban" >
															
															<span class="selectgroup-button">
																<div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  >
																	<div class="d-flex align-items-center">
																		<span class="stamp stamp-md bg-primary mr-3">
																			C
																		</span>
																		<div>
																			<h5 class="mb-1"><?= $value['C'] ?></h5>
																		</div>
																	</div>
																</div>
															</span>
														</label>
														
													</div>
												</div>

												<div class="col-sm-6 col-lg-6">
													<div class="selectgroup w-100">
														<label class="selectgroup-item">
															<input type="radio" name="rad_<?= $value['id_soal'] ?>" value="D" class="selectgroup-input opt_jawaban" >
															
															<span class="selectgroup-button">
																<div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  >
																	<div class="d-flex align-items-center">
																		<span class="stamp stamp-md bg-primary mr-3">
																			D
																		</span>
																		<div>
																			<h5 class="mb-1"><?= $value['D'] ?></h5>
																		</div>
																	</div>
																</div>
															</span>
														</label>
														
													</div>
												</div>
											</div>

											<?php  
												if($value['E']!="" || $value['E']!=null){
											?>
											<div class="row mb-3">
												<div class="col-sm-6 col-lg-6">
													<div class="selectgroup w-100">
														<label class="selectgroup-item">
															<input type="radio" name="rad_<?= $value['id_soal'] ?>" value="E" class="selectgroup-input opt_jawaban" >
															
															<span class="selectgroup-button">
																<div class="card p-3 pilihan" kode_jawaban="E" no_soal="0"  >
																	<div class="d-flex align-items-center">
																		<span class="stamp stamp-md bg-primary mr-3">
																			E
																		</span>
																		<div>
																			<h5 class="mb-1"><?= $value['E'] ?></h5>
																		</div>
																	</div>
																</div>
															</span>
														</label>
														
													</div>
												</div>
											</div>
											<?php
												}
											?>

										</div>
										<div class="card-footer text-center ">
											<div class="align-items-center">
											<?php if ($nn > 1 ) {  ?>
												<!-- <a class="btn btn-primary btn-border "  page-target="a_nav_<?= ($key) ?>"><i class="fas fa-arrow-left mr-2"></i> Soal Sebelumnya</a> -->
											<?php } ?>

											<?php if ($nn < $total_soal) {  ?>

												<a class="btn btn-primary btn-border ml-2 btn_next_soal "  page-target="a_nav_<?= ($key+2) ?>" >Soal Selanjutnya<i class="fas fa-arrow-right ml-2"></i> </a>
											<?php } ?>

											<?php if ($nn == $total_soal) {  ?>
												<button class="btn btn-primary ml-2">Submit Jawaban</button>
											<?php  } ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					
				
					<?php $nn++; } ?>
				
				</div>
			</form>
		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>
<script type="text/javascript">

	$("a[page-target]").click(function(e){
		$('#' + $(this).attr('page-target')).trigger("click");

	// $('.wrapper-soal').hide();

	// var ans  = ["","","","","","","","","",""];
	// var rans = ["B","D","C","B","D","B","C","A","C","A"];

	// function write_ans(nSoal,pAns) {
	// 	ans[nSoal] = pAns;

	// 	if (nSoal < 4) {
	// 		$('.wrapper-soal').hide();
	// 		var next_soal = parseInt(nSoal)+2;
	// 		$('#soal_' + next_soal).show();
	// 	}else{
	// 		var nilai = 0;
	// 		for (var i = 0; i < 5; i++) {
	// 			if (ans[i] == rans[i]) {
	// 				nilai += 20;
	// 			}
	// 		}

	// 		// alert("Nilai : " + nilai);
	// 		window.location.href = '<?= base_url('app/quiz_score/' . $enroll_id) ?>?&nilai=' + nilai + '&test=' + '<?= $jenis_test ?>';

	// 	}

	// }

	// $('#soal_1').show();
	});

	

	$('.selectgroup-input').change(
    function(){
        if ($(this).is(':checked')) {
        	$(this).closest('.btn_next_soal').hide();
            if ($(this).closest('.btn_next_soal').hasClass('disabled')) {
            	$(this).closest('.btn_next_soal').removeClass('disabled');
            }
        }
    });

</script>

</body>
</html>