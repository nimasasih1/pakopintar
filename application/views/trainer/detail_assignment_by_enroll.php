<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
			<?php foreach ($soal_assignment as $key => $value) { ?>

				<div class="card-sub">
					<h4>Soal</h4>
					<hr>
					<?= $value['kasus'] ?>
					<br>

					<?php if ($value['soal_1'] != NULL) { ?>
						<div class="d-flex align-items-center mt-2">
							<span class="stamp stamp-md bg-secondary mr-3">
								1
							</span>
							<div>
								<h5 class="mb-1"><?php echo $value['soal_1']; ?></h5>
							</div>
						</div>
					<?php }
					if ($value['soal_2'] != NULL) { ?>
						<div class="d-flex align-items-center mt-3">
							<span class="stamp stamp-md bg-secondary mr-3">
								2
							</span>
							<div>
								<h5 class="mb-1"><?php echo $value['soal_2']; ?></h5>
							</div>
						</div>
					<?php } ?>
				</div>
			<?php } ?>

			<div class="card-sub">
				File Jawaban : <?php if (isset($file_assignment)) { ?><a href="<?= base_url() . 'uploads/assignment/' . $file_assignment->file_name ?>" target="_blank"><i class="ml-2 far fa-file"></i> <?= $file_assignment->nama_file ?></a> <?php } else {
																																																												echo "<span class='badge badge-danger'>File tidak ditemukan! Mohon untuk reupload file assignment.</span>";
																																																											} ?>
			</div>

			<div class="card">
				<div class="card-header bg-primary text-white">Form Penilaian</div>
				<div class="card-body">
					<div class="row">
						<div class="col-12">
							<div class="table-responsive">
								<table class="table table-bordered">
									<thead class="thead-light">
										<tr>
											<th style="width: 50px">#</th>
											<th>KRITERIA</th>
											<th style="width: 20%">NILAI</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td>1</td>
											<td>Ide Dasar</td>
											<td style="padding: 0px !important;"><input class="form-control" type="number" name="nilai_1" required min="1" max="100"></td>
										</tr>
										<tr>
											<td>2</td>
											<td>Ketajaman Analisa</td>
											<td style="padding: 0px !important;"><input class="form-control" type="number" name="nilai_2" required min="1" max="100"></td>
										</tr>
										<tr>
											<td>3</td>
											<td>Kemampuan Melihat Masalah</td>
											<td style="padding: 0px !important;"><input class="form-control" type="number" name="nilai_3" required min="1" max="100"></td>
										</tr>
										<tr>
											<td>4</td>
											<td>Solusi</td>
											<td style="padding: 0px !important;"><input class="form-control" type="number" name="nilai_4" required min="1" max="100"></td>
										</tr>
										<tr>
											<td>5</td>
											<td>Kreatifitas</td>
											<td style="padding: 0px !important;"><input class="form-control" type="number" name="nilai_5" required min="1" max="100"></td>
										</tr>
										<tr><label for=""> Nilai Matrix</label></tr>
									</tbody>
								</table>
								<table class="table table-borderless">
									<thead>
										<tr>
											<th style="width: 50px">#</th>
											<th>Trainings</th>
											<th style="width: 20%">Nilai Matrix</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($soal_assignment as $key => $value) { ?>
											<tr>
												<td>1</td>
												<td><?= $value['class_name'] ?></td>
												<td style="padding: 0px !important;"><input class="form-control" type="number" name="nilai_6" required min="1" max="4" placeholder="Max Nilai lv. 4"></td>
											</tr>
										<?php } ?>
									</tbody>
								</table>
							</div>
						</div>
						<div class="col-7">
							<span class="text-muted">Silakan berikan feedback untuk assignment ini.</span>
							<textarea class="form-control" cols="30" rows="10" required style="width: 100% !important;" name="feedback"></textarea>
						</div>
						<div class="col-5">
							<table>
								<thead>
									<tr>
										<th>Keterangan</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><i class="far fa-circle"></i> Level 1: Belum mampu bekerja</td>
									</tr>
									<tr>
										<td><i class="fas fa-circle"></i> Level 2: Mampu bekerja dengan pengawasan</td>
									</tr>
									<tr>
										<td><i class="fas fa-adjust"></i> Level 3: Mampu bekerja tanpa pengawasan</td>
									</tr>
									<tr>
										<td><i class="fas fa-circle"></i> Level 4: Bisa mengajar</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<input type="hidden" name="hd_enroll" value="<?= $enroll_id ?>">