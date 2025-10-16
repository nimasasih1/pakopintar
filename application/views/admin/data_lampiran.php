<?php $this->load->view('admin/base/header');
$opt_kelas 	= !empty($_GET['opt_kelas']) ? $_GET['opt_kelas'] : '';
$opt_category 	= !empty($_GET['opt_category']) ? $_GET['opt_category'] : '';
?>

<style>
	.td-link {
		font-weight: bold;
		color: #0b0b0b;
	}

	.td-link:hover {
		color: #000;
	}
</style>

<div class="main-panel">
	<div class="container">
		<div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Lampiran </h4>
			</div>
			<div class="row">

				<div class="col-md-12">
					<div class="card">
						<div class="card-body">
							<div class="table-responsive">
								<table id="basic-datatablesa" class="table table-striped">
									<thead class="thead-light">
										<tr>
											<th>NO</th>
											<th>NAMA PESERTA</th>
											<th>KEHADIRAN</th>
											<th>FEEDBACK</th>
											<th>DOKUMENTASI</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										foreach ($data_lampiran as $row) {
										?>
											<tr>
												<td><?= $no++ ?></td>
												<td><?= $row['nama_user'] ?></td>
												<td>
													Jumlah Kehadiran : <?= $row['jumlah_konfirmasi'] ?><br>
													Kehadiran :<br>
													<?php
													$konfirmasiList = explode('<br>', $row['konfirmasi_list']);
													foreach ($konfirmasiList as $index => $konfirmasi) {
														echo ($index + 1) . ". " . $konfirmasi . "<br>";
													}
													?>
												</td>
												<td>
													<span class="badge badge-info">Category</span><br>
													1. Materi : <i class="fas fa-star" style="color:yellow;"></i><?= $row['avg_media'] ?><br>
													comment : <?= $row['MQS'] ?><br><br>
													2. Trainer : <i class="fas fa-star" style="color:yellow;"></i><?= $row['avg_trainer'] ?><br>
													comment : <?= $row['TQS'] ?><br><br>
													3. Media : <i class="fas fa-star" style="color:yellow;"></i><?= $row['avg_materi'] ?><br>
													comment : <?= $row['comment'] ?><br><br>
													4. Fasilitas :<i class="fas fa-star" style="color:yellow;"></i><?= $row['avg_fasilitas'] ?><br>
													comment : <?= $row['FQS'] ?><br><br>
													5. Management Program: <i class="fas fa-star" style="color:yellow;"></i><?= $row['avg_MP'] ?><br>
													comment : <?= $row['MPQS'] ?><br><br>
												</td>
												<td>
													<? //= 'uploads/attachment_dokuments/' . $row['file_paths'] 
													?>
													<img src="<?= base_url('uploads/attachment_dokuments/' . $row['file_paths']) ?>" class="img-fluid" style="max-height: 200px !important;">
												</td>
											</tr>
										<?php } ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>



<script>
	$(document).ready(function() {

		$('#basic-datatablesa').DataTable({
			dom: 'Bfrtip',
			buttons: {
				buttons: [{
						extend: 'copy',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'excel',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'pdf',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'print',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					},
					{
						extend: 'csv',
						className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
					}
				]
			}
		});
	});
</script>

</body>

</html>