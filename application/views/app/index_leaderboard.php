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
		margin-top: 5px;
	}

	.class-link,
	.class-link:hover {
		text-decoration: none !important;
		color: initial;
	}

	a {
		color: #0060B6;
		text-decoration: none;
	}

	a:hover {
		color: #00A0C6;
		text-decoration: none;
		cursor: pointer;
	}

	/* body {
		background-image: url('<?= base_url('assets/img/bg_lb.jpg') ?>');
		background-size: cover !important;
		background-repeat: no-repeat;
		background-attachment: fixed;
	} */

	/* body {
		background: linear-gradient(-45deg, #ee7752, #121669, #23a6d5, #121669);
		background-size: 400% 400%;
		animation: gradient 15s ease infinite;
		height: 100vh;
	}

	@keyframes gradient {
		0% {
			background-position: 0% 20%;
		}
		50% {
			background-position: 100% 50%;
		}
		100% {
			background-position: 0% 30%;
		}
	} */

	canvas {
		position: fixed;
		top: 0;
		left: 0;
		background-color: #394df7;
		z-index: -1;
	}

	body.modal-open .page-inner {
		-webkit-filter: blur(1px);
		-moz-filter: blur(1px);
		-o-filter: blur(1px);
		-ms-filter: blur(1px);
		filter: blur(1px);
	}

	.video-background {
		position: fixed;
		top: 50%;
		left: 50%;
		width: 100%;
		height: 100%;
		object-fit: cover;
		transform: translate(-50%, -50%);
		z-index: -1;
		/* Sends video to the background */
	}
</style>

<!-- <ul class="background">
	<li></li>
</ul> -->
<div class="main-panel">
	<!-- <div style="height:8%;"></div> -->
	<video class="video-background" autoplay loop muted>
		<source src="<?= base_url('assets/video/leaderboard.webm') ?>" type="video/webm">
		Your browser does not support the video tag.
	</video>
	<div class="col-12 pt-4 " style="margin-top:75px;">
		<div class="container text-white py-2">
			<!-- <h1 class="mb-3 " style="font-size: 2.2rem;"><center><b>LEADERBOARD</b></center></h1> -->
			<center><img src="<?= base_url('assets/img/lboard.png') ?>" class="img-fluid"></center>
		</div>
	</div>
	<div class="">
		<div class="page-inner " style="padding-top: 0px;">
			<div class="row">
				<div class="col-md-5 col-lg-5 col-sm-12">
					<div class="card" style="background-color: transparent;">
						<div class="card-body bg-primary2" style="border-radius: 10px;">
							<div class="row">
								<div class="col-lg-2 col-sm-12">
									<div class="avatar-lg text-center">
										<img onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';" src="https://<?= $_SERVER['HTTP_HOST'] ?>/foto_karyawan/<?= str_replace(' ', '', $sess_userdata_pakopintar['npk']) ?>.png" alt="..." class="avatar-img rounded-circle" style="object-fit: cover !important; object-position: 0% 0% !important;">
									</div>
								</div>
								<div class="col-md-5 col-lg-5 col-sm-12 text-center">
									<h4 class="text-white font-weight-bold">My Rank</h4>
									<div class="font-weight-bold text-white p-1" style="background-color: #07346f;max-height: 100%;max-width: 100%;border-radius: 5px;font-size: 15px;">
										<?php if ($check_leaderboard > 0) {
											$no = 1;
											foreach ($my_rank as $data) { ?>
												<span <?php if ($data['npk'] != $npk) {
															echo "hidden";
														} ?>>
													<?= $no++ ?>
												</span>
										<?php }
										} else {
											echo "0";
										} ?>
									</div>
								</div>
								<div class="col-md-5 col-lg-5 col-sm-12 text-center">
									<h4 class="text-white font-weight-bold">My Point</h4>
									<div class="font-weight-bold text-white p-1" style="background-color: #07346f;max-height: 100%;max-width: 100%;border-radius: 5px;font-size: 15px;">
										<?= isset($leaderboard_gol4_me['my_point']) ? $leaderboard_gol4_me['my_point'] : '0' ?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card" style="background-color: rgba(113, 128, 147,.7);">
						<div class="card-body">
							<div class="row">
								<div class="col-md-12" style="text-align: center;">
									<h2 class="text-white"><b>My Level </b></h2>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12" style="text-align: center;">
									<img onerror="this.onerror=null;this.src='<?= base_url() ?>assets/img/rank/Bad.png';" src="<?= base_url() ?>/assets/img/rank/<?= isset($leaderboard_gol4_me['rank']) ? $leaderboard_gol4_me['rank'] : 'Bad' ?>.png" style="max-width: 100%; max-height: 100%;">
								</div>
							</div>

							<br>
							<div class="row">
								<div class="col-md-12" style="text-align: center;">
									<!-- <h2><b><?= $level ?></b></h2> -->
									<h6 class="text-white"><sub>Informasi lebih lanjut mengenai leaderboard silahkan <b><a href="<?= base_url('app/index_info') ?>" class="text-warning">Klik Disini</a></b></sub></h6>
								</div>
							</div>
						</div>
					</div>

					<div class="card" style="border-radius: 1.25em !important;">
						<div class="card-body p-2" style="border-radius: 1.25em !important;background-color:rgba(255,255,255,.8)">
							<div class="card-title mb-3 mt-3 ml-4"><b>Live Traffic Feed</b></div>
							<div class="d-flex mb-0">
								<div class="flex-1 ml-4">
									<h6 class="fw-bold mb-0">Today</h6>
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-primary fw-bold mr-4 mb-0">+ <?= $visitors[0]['total']; ?></h3>
								</div>
							</div>
							<div class="separator-dashed m-0"></div>
							<div class="d-flex">
								<div class="flex-1 ml-4 mt-1">
									<h6 class="fw-bold mb-0">Yesterday</h6>
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-dark fw-bold mr-4 mb-0"><?= $visitors[1]['total']; ?></h3>
								</div>
							</div>
							<div class="separator-dashed m-0"></div>
							<div class="d-flex">
								<div class="flex-1 ml-4 mt-1">
									<h6 class="fw-bold mb-0">This Week</h6>
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-dark fw-bold mr-4 mb-0"><?= $visitors[2]['total']; ?></h3>
								</div>
							</div>
							<div class="separator-dashed m-0"></div>
							<div class="d-flex">
								<div class="flex-1 ml-4 mt-1">
									<h6 class="fw-bold mb-0">This Month</h6>
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-dark fw-bold mr-4 mb-0"><?= $visitors[3]['total']; ?></h3>
								</div>
							</div>
							<div class="separator-dashed m-0"></div>
							<div class="d-flex bg-primary2" style="border-radius: 1.25em !important;">
								<div class="flex-1 ml-4 mt-1">
									<h6 class="text-white fw-bold mb-0">All Data</h6>
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-white fw-bold mr-4 mb-0"><?= $visitors[4]['total']; ?></h3>
								</div>
							</div>
						</div>
					</div>

				</div>
				<div class="col-md-7">
					<div class="card" style="background-color: transparent;">
						<div class="card-header bg-primary2" style="padding: 10px;border-top-left-radius: 10px;border-top-right-radius: 10px;">
							<!-- <h4 style="color: white;"><b>Top 10 Ranks Kelas Q2 2022</b></h4> -->
							<h4 style="color: white;"><b>TOP 10 RANKS PAKO PINTAR CLASS</b></h4>
						</div>
						<div class="card-body" style="background-color: rgba(113, 128, 147,0.7);border-bottom-left-radius: 10px; border-bottom-right-radius: 10px;">
							<style type="text/css">
								thead {
									text-align: center;
								}

								tr {
									padding-bottom: 12em;
								}
							</style>
							<div class="table-resnponsive">
								<table style="width: 100%;border-collapse:separate;border-spacing:0 10px;">
									<thead>
										<tr style="color: white;">
											<th style="width: 10%;">Rank</th>
											<th style="width: 50%;">Name</th>
											<th style="width: 30%;">Percentage</th>
											<th style="width: 10%;">Point</th>
										</tr>
									</thead>
									<tbody>
										<?php if ($check_leaderboard > 0) {
											$no = 1;
											foreach ($leaderboard_gol4 as $key => $value) {
												$btn_bg = "#0e5bc1";
												$btn_color = "white";
												if ($no == 1) {
													$btn_bg = "#ffdc6e";
													$btn_color = "red";
												} else if ($no == 2) {
													$btn_bg = "#Dc9202";
													$btn_color = "#923000";
												} else if ($no <= 5) {
													$btn_bg = "#A7A7AD";
													$btn_color = "black";
												}

												if ($value['my_point'] != 0) { ?>

													<tr>
														<td style="text-align: center; background: #dcdada; border-top-left-radius: 10px; border-bottom-left-radius: 10px;">
															<button class="btn btn-sm" style="background: <?= $btn_bg ?>;font-weight: bold;color: <?= $btn_color ?>;"><?= $no++ ?></button>
														</td>
														<td style="background: #dcdada;">
															<table style="width: 100%;">
																<tr>
																	<td rowspan="2" style="width: 15% !important;">
																		<div class="avatar-sm">
																			<!-- <img src="<?= base_url('uploads/') . $value['avatar']; ?>" alt="..." class="rounded-circle" style="width: 100%; height: 100%;"> -->
																			<img onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';" src="https://<?= $_SERVER['HTTP_HOST'] . "/foto_karyawan/" . $value['npk']; ?>.png" class="avatar-img rounded-circle" style="object-fit: cover !important; object-position: 0% 0% !important;">
																		</div>
																	</td>
																	<td style="padding-left: 10px;"><b><?= $value['nama'] ?></b></td>
																</tr>
																<tr>
																	<td style="padding-left: 10px;font-size: 9px;"><?= $value['dept'] ?></td>
																</tr>
															</table>
														</td>
														<td style="text-align: center;background: #dcdada;border-top-right-radius: 10px;border-bottom-right-radius: 10px;padding: 10px;">
															<div class="progress" style="height: 25px;background-color: #6c757d;">
																<div class="progress-bar" role="progressbar" style="width: <?= $value['progress'] ?>%;" aria-valuenow="<?= $value['progress'] ?>" aria-valuemin="0" aria-valuemax="100"><?= $value['progress'] ?>%</div>
															</div>
														</td>
														<td style="text-align: center;color: white;font-weight: bold;">
															<?= $value['my_point'] ?>
														</td>
													</tr>
										<?php }
											}
										} ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-survey">
		<div class="modal-dialog modal-dialog-centered modal-md">
			<div class="modal-content">
				<div class="modal-body">
					<div class="row">
						<div class="col-6 mx-auto">
							<img src="<?= base_url() ?>/assets/img/form.png" class="img-fluid" style="margin-top: -60px !important; border-radius: 30px; box-shadow: 0px 4px 8px -2px rgba(9, 30, 66, 0.25), 0px 0px 0px 1px rgba(9, 30, 66, 0.08);">
						</div>
						<div class="col-12 mt-3 text-center">
							Halo <b><?= $sess_userdata_pakopintar['display_name'] ?>.</b>
						</div>
						<div class="col-12 mt-3" id="survey_start">
							<div class="text-center">
								<p>Yuk luangkan waktu beberapa menit untuk mengisi survey berikut.</p>
								<p>Survei akan dibuka dari <b>31 Mei 2023 s/d 16 Juni 2023</b></p>
								<br>
								<p>
									Salam hangat,<br>
									<b>Departemen HRD</b>
								</p>
							</div>
						</div>
						<div class="col-12 mt-3 d-none fade" id="survey_end">
							<p>Dear Bapak/Ibu Pegawai PAKO Group😊.</p>
							<p>Sehubungan dengan pengukuran tingkat internalisasi dan persepsi budaya perusahaan di PAKO Group, Departemen Human Resource & Development (HRD) melaksanakan survei budaya perusahaan.</p>
							<p>Tujuan pelaksanaan survei ini antara lain:
								Mengukur tingkat internalisasi Culture Pako Group pada masing-masing karyawan;
								Mengukur persepsi rasa nyaman karyawan bekerja di lingkungan PAKO Group</p>

							<p>Survei akan dibagi menjadi 3 bagian:</p>
							<ul>
								<li>
									Bagian 1 : <b>Budaya Perusahaan</b>
								</li>
								<li>
									Bagian 2 : <b>Penerapan Budaya Perusahaan</b>
								</li>
								<li>
									Bagian 3 : <b>Persepsi Lingkungan</b>
								</li>
							</ul>

							<p>
								Estimasi pengerjaan survei ini adalah <b>30 menit. Semua jawaban dalam survei ini adalah benar</b>, sehingga Bapak/Ibu dapat menjawab dengan <b>spontan & jujur (apa adanya).</b>
							</p>

							<p>Cara pengisian survei dijelaskan lebih lanjut di setiap bagian survei.</p>

							<p>Demikian & Terima kasih atas kesediaan untuk mengisi survei ini!</p>

							<p>Salam hangat,</p>
							<p><b>Departemen HRD</b></p>
						</div>
					</div>
					<hr width="80%">
					<div class="row mt-4">
						<div class="col-12 text-center">
							<button class="btn btn-md btn-primary btn-rounded" id="btn-detail">Detail</button>
							<button class="btn btn-md fade btn-warning btn-rounded d-none" id="btn-survey" onclick="location.href='<?= base_url('app/survey/1') ?>'">Mulai</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- <canvas id="c"></canvas> -->

<?php $this->load->view('app/base/base_js');  ?>

<script>
	<?php if (date('Y-m-d') >= '2023-05-31' && date('Y-m-d') <= '2023-06-16') {
		if (($sess_userdata_pakopintar['KJ'] != 'KJ1' && $sess_userdata_pakopintar['KJ'] != 'KJ2' && $sess_userdata_pakopintar['KJ'] != 'KJ3') && ($check_survey < '3')) { ?>
			$('#modal-survey').modal('show');
	<?php }
	} ?>

	$('#btn-detail').click(function() {
		$('#btn-survey').removeClass('d-none');
		$('#btn-survey').addClass('show');

		$('#survey_start').addClass('d-none');
		$('#survey_end').removeClass('d-none');
		$('#survey_end').addClass('show');

		$('#btn-detail').addClass('d-none');
	});
</script>

<script>
	var w = c.width = window.innerWidth,
		h = c.height = window.innerHeight,
		ctx = c.getContext('2d'),

		minDist = 10,
		maxDist = 30,
		initialWidth = 10,
		maxLines = 100,
		initialLines = 4,
		speed = 5,

		lines = [],
		frame = 0,
		timeSinceLast = 0,

		dirs = [
			// straight x, y velocity
			[0, 1],
			[1, 0],
			[0, -1],
			[-1, 0],
			// diagonals, 0.7 = sin(PI/4) = cos(PI/4)
			[.7, .7],
			[.7, -.7],
			[-.7, .7],
			[-.7, -.7]
		],
		starter = { // starting parent line, just a pseudo line

			x: w / 2,
			y: h / 2,
			vx: 0,
			vy: 0,
			width: initialWidth
		};

	function init() {

		lines.length = 0;

		for (var i = 0; i < initialLines; ++i)
			lines.push(new Line(starter));

		ctx.fillStyle = '#222';
		ctx.fillRect(0, 0, w, h);

		// if you want a cookie ;)
		// ctx.lineCap = 'round';
	}

	function getColor(x) {

		return 'hsl( hue, 80%, 50% )'.replace(
			'hue', x / w * 360 + frame
		);
	}

	function anim() {

		window.requestAnimationFrame(anim);

		++frame;

		ctx.shadowBlur = 0;
		ctx.fillStyle = 'rgba(0,0,0,.02)';
		ctx.fillRect(0, 0, w, h);
		ctx.shadowBlur = .5;

		for (var i = 0; i < lines.length; ++i)

			if (lines[i].step()) { // if true it's dead

				lines.splice(i, 1);
				--i;

			}

			// spawn new

			++ timeSinceLast

		if (lines.length < maxLines && timeSinceLast > 10 && Math.random() < .5) {

			timeSinceLast = 0;

			lines.push(new Line(starter));

			// cover the middle;
			ctx.fillStyle = ctx.shadowColor = getColor(starter.x);
			ctx.beginPath();
			ctx.arc(starter.x, starter.y, initialWidth, 0, Math.PI * 2);
			ctx.fill();
		}
	}

	function Line(parent) {

		this.x = parent.x | 0;
		this.y = parent.y | 0;
		this.width = parent.width / 1.25;

		do {

			var dir = dirs[(Math.random() * dirs.length) | 0];
			this.vx = dir[0];
			this.vy = dir[1];

		} while (
			(this.vx === -parent.vx && this.vy === -parent.vy) || (this.vx === parent.vx && this.vy === parent.vy));

		this.vx *= speed;
		this.vy *= speed;

		this.dist = (Math.random() * (maxDist - minDist) + minDist);

	}
	Line.prototype.step = function() {

		var dead = false;

		var prevX = this.x,
			prevY = this.y;

		this.x += this.vx;
		this.y += this.vy;

		--this.dist;

		// kill if out of screen
		if (this.x < 0 || this.x > w || this.y < 0 || this.y > h)
			dead = true;

		// make children :D
		if (this.dist <= 0 && this.width > 1) {

			// keep yo self, sometimes
			this.dist = Math.random() * (maxDist - minDist) + minDist;

			// add 2 children
			if (lines.length < maxLines) lines.push(new Line(this));
			if (lines.length < maxLines && Math.random() < .5) lines.push(new Line(this));

			// kill the poor thing
			if (Math.random() < .2) dead = true;
		}

		ctx.strokeStyle = ctx.shadowColor = getColor(this.x);
		ctx.beginPath();
		ctx.lineWidth = this.width;
		ctx.moveTo(this.x, this.y);
		ctx.lineTo(prevX, prevY);
		ctx.stroke();

		if (dead) return true
	}

	// init();
	// anim();

	window.addEventListener('resize', function() {

		w = c.width = window.innerWidth;
		h = c.height = window.innerHeight;
		starter.x = w / 2;
		starter.y = h / 2;

		init();
	})
</script>


</body>

</html>