
<?php $this->load->view('app/base/header');  ?>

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
			
			<h1 class="text-white">HASIL <?php echo $_GET['test']; ?></h1>

			<div class="row">
				<div class="col-md-12">
					<div class="card">
						<div class="card-body">
							<div class="row">
								<div class="col-md-12 mb-3">
									<center>
										Nilai<br>
										<span style="font-size: 48px;"><?php echo $_GET['nilai']; ?></span><br>
										<?php if ($test == 'pretest'): ?>
										<a class="btn btn-success" href="<?= base_url('app/materi1') ?>">Lanjutkan</a>
										<?php endif; ?>

										<?php if ($test == 'posttest'): ?>
										<a class="btn btn-success" href="<?= base_url('app/assignment') ?>">Lanjutkan</a>
										<?php endif; ?>										
									</center> 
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

</body>
</html>