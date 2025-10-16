
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	.pilihan:hover {
		background-color: #74b9ff;
		cursor: pointer;
	}

	.wrapper-soal {
		display: none;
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
			
			<h1 class="text-white"><?php echo $_GET['test']; ?></h1>

			<div class="row wrapper-soal" id="soal_1">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">Soal <b>1</b> dari 5</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-10 mb-3">
									Faktor utama yang dapat dihasilkan manusia adalah
								</div>
							</div>

							<div class="row">
								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan" kode_jawaban="A" no_soal="0" onclick="write_ans(0,'A')">
										<div class="d-flex align-items-center ">
											<span class="stamp stamp-md bg-secondary mr-3">
												A
											</span>
											<div>
												<h5 class="mb-1">Tools</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan" kode_jawaban="B" no_soal="0"  onclick="write_ans(0,'B')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												B
											</span>
											<div>
												<h5 class="mb-1">Proses</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan" kode_jawaban="C" no_soal="0" onclick="write_ans(0,'C')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												C
											</span>
											<div>
												<h5 class="mb-1">Technology</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan" kode_jawaban="D" no_soal="0"  onclick="write_ans(0,'D')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												D
											</span>
											<div>
												<h5 class="mb-1">Budaya</h5>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			

			<div class="row wrapper-soal" id="soal_2">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">Soal <b>2</b> dari 5</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-10 mb-3">
									Di bawah ini merupakan core value Triputra DNA, adalah

								</div>
							</div>

							<div class="row">
								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"   onclick="write_ans(1,'A')">
										<div class="d-flex align-items-center ">
											<span class="stamp stamp-md bg-secondary mr-3">
												A
											</span>
											<div>
												<h5 class="mb-1">Terpercaya dan Handal</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(1,'B')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												B
											</span>
											<div>
												<h5 class="mb-1">Fokus pada Customer</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(1,'C')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												C
											</span>
											<div>
												<h5 class="mb-1">Kerjasama</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(1,'D')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												D
											</span>
											<div>
												<h5 class="mb-1">Kerendahan Hati</h5>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>	


			<div class="row wrapper-soal" id="soal_3">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">Soal <b>3</b> dari 5</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-10 mb-3">
									Di bawah ini merupakan core value Triputra DNA, adalah

								</div>
							</div>

							<div class="row">
								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"   onclick="write_ans(2,'A')">
										<div class="d-flex align-items-center ">
											<span class="stamp stamp-md bg-secondary mr-3">
												A
											</span>
											<div>
												<h5 class="mb-1">Terpercaya dan Handal</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(2,'B')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												B
											</span>
											<div>
												<h5 class="mb-1">Fokus pada Customer</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(2,'C')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												C
											</span>
											<div>
												<h5 class="mb-1">Semangat Berbagi pada Sesama</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(2,'D')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												D
											</span>
											<div>
												<h5 class="mb-1">Kerendahan Hati</h5>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>


			<div class="row wrapper-soal" id="soal_4">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">Soal <b>4</b> dari 5</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-10 mb-3">
									Di bawah ini merupakan core value Aku Prima, adalah

								</div>
							</div>

							<div class="row">
								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"   onclick="write_ans(3,'A')">
										<div class="d-flex align-items-center ">
											<span class="stamp stamp-md bg-secondary mr-3">
												A
											</span>
											<div>
												<h5 class="mb-1">Integritas dan Etika</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(3,'B')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												B
											</span>
											<div>
												<h5 class="mb-1">Fokus pada Customer</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(3,'C')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												C
											</span>
											<div>
												<h5 class="mb-1">Semangat Berbagi pada Sesama</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(3,'D')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												D
											</span>
											<div>
												<h5 class="mb-1">Semangat mencapai Keprimaan</h5>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			
			<div class="row wrapper-soal" id="soal_5">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">Soal <b>5</b> dari 5</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-10 mb-3">
									Di bawah ini merupakan core value Aku Prima, adalah

								</div>
							</div>

							<div class="row">
								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"   onclick="write_ans(4,'A')">
										<div class="d-flex align-items-center ">
											<span class="stamp stamp-md bg-secondary mr-3">
												A
											</span>
											<div>
												<h5 class="mb-1">Integritas dan Etika</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(4,'B')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												B
											</span>
											<div>
												<h5 class="mb-1">Semangat mencapai Keprimaan</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(4,'C')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												C
											</span>
											<div>
												<h5 class="mb-1">Semangat Berbagi pada Sesama</h5>
											</div>
										</div>
									</div>
								</div>

								<div class="col-sm-6 col-lg-6">
									<div class="card p-3 pilihan"  onclick="write_ans(4,'D')">
										<div class="d-flex align-items-center">
											<span class="stamp stamp-md bg-secondary mr-3">
												D
											</span>
											<div>
												<h5 class="mb-1">Kerjasama</h5>
											</div>
										</div>
									</div>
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
	$('.wrapper-soal').hide();

	var ans  = ["","","","","","","","","",""];
	var rans = ["B","D","C","B","D","B","C","A","C","A"];

	function write_ans(nSoal,pAns) {
		ans[nSoal] = pAns;

		if (nSoal < 4) {
			$('.wrapper-soal').hide();
			var next_soal = parseInt(nSoal)+2;
			$('#soal_' + next_soal).show();
		}else{
			var nilai = 0;
			for (var i = 0; i < 5; i++) {
				if (ans[i] == rans[i]) {
					nilai += 20;
				}
			}

			// alert("Nilai : " + nilai);
			window.location.href = '<?= base_url('app/quiz_score/' . $enroll_id) ?>?&nilai=' + nilai + '&test=' + '<?= $_GET['test'] ?>';

		}

	}

	$('#soal_1').show();
</script>

</body>
</html>