
<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
	.img-stat {
		
		height: 70px;
	}

	.child-class {
		display: block;
		width: 100%;
		height: 180px;
		overflow: hidden; 
		border-radius: 4px 4px 0px 0px;
		background-size: cover;
		background-position: center;
	}

	.child-class-title {
		padding: 10px;
		height: 35px;
		font-size: 15px;
		font-weight: bold;
		overflow: hidden;
		text-overflow: ellipsis;
		padding-bottom: 0px !important;
	}

	.child-class-mini-desc {
		padding: 10px;
		height: 40px;
		font-size: 11px;
		overflow: hidden;
		text-overflow: ellipsis;
		padding-bottom: 0px !important;
	}

	.card-child-class {
		padding: 0px !important;
	}
	.text-progress p {
		font-size: 10px;
	}

	.progress {
		/*margin-top: 5px;*/
	}

	.class-link,.class-link:hover {
		text-decoration: none !important;
		color: initial;
	}
	a {
	    color: #0060B6;
	    text-decoration: none;
	}

	a:hover {
	    color:#00A0C6; 
	    text-decoration:none; 
	    cursor:pointer;  
	}
</style>

<div class="main-panel">
<div style="height:9%;"></div>
	<div class="bg-primary2 pt-4">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3"><b>Leaderboard | </b>Info</h1>
				</div>
			
			</div>
		</div>
	</div>
	<div class="">
		<div class="page-inner ">
			<div class="row">
				<div class="card">
					<div class="card-body">
						<img src="<?=base_url()?>/assets/img/leaderboard-info_q322.png" style="width: 100%;height: 100%;">
					</div>
				</div>

			</div>
			<div class="row" style="display: none;">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header bg-primary2">
							<div class="row">
								<div class="col-md-12">
									<h4 style="font-weight: bold;color: white;">Ketentuan</h4>
								</div>
							</div>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-12">
									<ol>
										<li>Nilai/Peringkat akan dihitung berdasarkan akumulasi nilai pada 1 periode kelas yang sedang dibuka</li>
										<li>Bobot akumulasi nilai yang dihitung (nilai Postest & Assignment)</li>
										<li>List ranking akan dihitung selesai, pada duedate pengerjaan yang telah ditetapkan</li>
									</ol>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row" style="display: none;">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header bg-primary2">
							<div class="row">
								<div class="col-md-12">
									<h4 style="font-weight: bold;color: white;">Rewards</h4>
								</div>
							</div>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-3">
									<ol>
										<li>Peringkat 1: Jaket Hoodie</li>
										<li>Peringkat 2: Kaos</li>
										<li>Peringkat 3: Kaos</li>
										<li>Peringkat 4: Topi</li>
										<li>Peringkat 5: Mug</li>
									</ol>
								</div>
								<div class="col-md-4">
									<ol>
										<li>Peringkat 6: Makanan Ringan</li>
										<li>Peringkat 7: Makanan Ringan</li>
										<li>Peringkat 8: Makanan Ringan</li>
										<li>Peringkat 9: Makanan Ringan</li>
										<li>Peringkat 10: Makanan Ringan</li>
									</ol>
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