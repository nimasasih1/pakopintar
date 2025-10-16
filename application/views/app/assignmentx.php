
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	
	.wrapper-soal {
		/*display: none;*/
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
		<div class="page-inner mt--3 col-md-8 offset-md-2">
			
			<center><h1 class="text-white mb-5">ASSIGNMENT XYZ</h1></center>

			
			<?php $n=1; foreach ($soal_assignment as $key => $value) { ?> 
				
				<div class="row wrapper-soal" id="soal_1">
					<div class="col-md-12">
						
						<div class="card">
							<div class="card-header">Soal <b><?= $n ?></b></div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-10 mb-3">
										<?php echo $value['kasus']; ?>
									</div>
								</div>

								<div class="row">
								<?php if ($value['soal_1'] != NULL) { ?>									
									<div class="col-sm-12 col-lg-12">
										<div class="card p-3 pilihan" kode_jawaban="A" no_soal="0" onclick="write_ans(0,'A')">
											<div class="d-flex align-items-center ">
												<span class="stamp stamp-md bg-secondary mr-3">
													1
												</span>
												<div>
													<h5 class="mb-1"><?php echo $value['soal_1']; ?></h5>
												</div>
											</div>
										</div>
									</div>	
								<?php } ?>
								<?php if ($value['soal_2'] != NULL) { ?>	
									<div class="col-sm-12 col-lg-12">
										<div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  onclick="write_ans(0,'B')">
											<div class="d-flex align-items-center">
												<span class="stamp stamp-md bg-secondary mr-3">
													2
												</span>
												<div>
													<h5 class="mb-1"><?php echo $value['soal_2']; ?></h5>
												</div>
											</div>
										</div>
									</div>
								<?php } ?>

								</div>
							</div>
						</div>
					</div>
				</div>

			
			<?php $n++; } ?>
			
			<div class="card">
				<div class="card-body">
					Upload Jawaban <br>
					<input type="file" name="" class="form-control">
				</div>
				<div class="card-footer text-center">
					<center><input type="submit" class="btn btn-primary btn" name="Submit"></center>
				</div>
			</div>

		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js');  ?>
<script type="text/javascript">
	
</script>

</body>
</html>