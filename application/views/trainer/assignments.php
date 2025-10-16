<?php $this->load->view('app/base/header');  ?>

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
				<h4 class="page-title">CLASS</h4>
			</div>
			

			<div class="row row-card-no-pd">
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							ASSIGNMENT MENUNGGU PENILAIAN
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-head-bg-gray " id="tb-main">
									<thead class="thead-light">
										<tr>
											<th scope="col">#</th>
											<th scope="col">NAME</th>
											<th scope="col">NPK</th>
											<?php if($sess['dept_id'] == 200){ ?>
											<th>STUDY</th>
											<?php }else{ ?>
											<th scope="col">DEPT</th>
											<?php } ?>
											<th scope="col">UPLOAD DATE</th>
											<th></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($list_assignment_by_class as $key => $value) { ?>
											<tr>
												<td><?= $key+1 ?></td>
												<td><?= $value['nama'] ?></td>
												<td><?= $value['npk'] ?></td>
												<?php if($sess['dept_id'] == 200){ ?>
												<td><?= $value['study'] ?></td>
												<?php }else{ ?>
												<td><?= $value['dept'] ?></td>
												<?php } ?>
												<td><?= $value['submited_date'] ?></td>
												<th class="text-center">
													<button type="button" enroll="<?= $value['enroll_id'] ?>" class_id="<?= $value['class_id'] ?>" class="btn btn-outline-primary btn-rounded btn-sm"><i class="fas fa-star"></i> Beri Nilai</button>
												</th>
											</tr>
										<?php } ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<h5 class="page-title"><i style="font-size: 30px !important;" class="fas fa-comments text-info"></i> FORUM DISKUSI <button class="btn ml-3 btn-sm btn-primary" data-toggle="modal" data-target="#modal-question"><i class="fas fa-comment-dots"></i> Mulai Topik Baru</button></h5>
			<div class="row">
				<?php foreach($list_question as $list){ ?>
				<div class="col-lg-4 col-sm-md-6 col-sm-12">
					<div class="card">
						<div class="card-header bg-primary"></div>
						<div class="card-body">
							<table style="table-layout: fixed !important; width: 100% !important">
								<tr>
									<td style="width: 30px !important;">
										<img class="avatar-img rounded-circle" style="width: 30px !important; height: 30px;" src="http://<?=$_SERVER['HTTP_HOST']?>/foto_karyawan/<?=$list['npk']?>.png" onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';">
									</td>
									<td style="word-wrap: break-word !important;">
										<table>
											<tr>
												<td><small><b><?=$list['name'].$list['status']?></b></small></td>
											</tr>
											<tr>
												<td><span class="text-info text-sm"><?=$list['create_date']?></span></td>
											</tr>
											<tr>
												<td><span class="badge badge-success">Topik: <u><?= $list['topic'] ?></u></span></td>
											</tr>
										</table>
									</td>
								</tr>
							</table>
							<div class="ml-3 mt-3">
								<p>"<?=$list['discus']?>"</p>
							</div>
							<div class="text-right">
								<td class="text-right">
									<button class="btn btn-sm btn-outline-primary btn-detail-comment" data-id="<?=$list['id']?>"><i class="fas fa-comments"></i> <?=$list['total_reply']?></button>
								</td>
							</div>
						</div>
					</div>
				</div>
				<?php } ?>
			</div>

		</div>
	</div>
</div>

<div class="modal fade" id="modal-question">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<!-- <div class="modal-header">
				<span class="text-muted"></span>
			</div> -->
			<div class="modal-body">
				<div class="row">
					<div class="col-lg-6 text-center">
						<span class="badge badge-primary">Silakan ajukan pertanyaan anda dsini ya.</span>
						<img src="<?=base_url()?>/assets/img/question.jpg" class="img-fluid">
					</div>
					<div class="col-lg-6">
						<form action="<?= base_url('trainer/submit_question/'.$class_id) ?>" method="POST">
							<div class="form-group">
								<label for="topic">Topic</label>
								<input type="text" class="form-control" required name="topic" placeholder=".... " autocomplete="off">
							</div>
							<div class="form-group">
								<label for="discus">Diskusi</label>
								<textarea name="discus" cols="30" rows="10" class="form-control" required autocomplete="off" placeholder=".... "></textarea>
							</div>
							<div class="text-right">
								<button type="submit" class="btn btn-sm btn-primary"><i class="far fa-paper-plane"></i></button>
								<button class="btn btn-sm btn-outline" data-dismiss="modal">X</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- MODAL POP UP -->
<div class="modal fade" id="modalNilai" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <form method="POST" id="form_nilai">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title" id="exampleModalLabel">Detail Assignment </h5>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body" id="modal_screen">
	        ...
	      </div>
	      <div class="modal-footer">
	        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
	        <button type="submit" class="btn btn-primary">Submit Nilai</button>
	      </div>
	    </div>
	</form>
  </div>
</div>

<div class="modal fade" id="modal-detail-dicus">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-body" id="isi-discus">
				....
			</div>
		</div>
	</div>
</div>


	<!--   Core JS Files   -->
	<?php $this->load->view('admin/base/base_js');  ?>

	<script>
		$('.btn-detail-comment').click(function(){
			var id_discus = $(this).attr('data-id');

			$('#modal-detail-dicus').modal('show');
			$('#isi-discus').load("<?= base_url('app/detail_discus_forum/') ?>"+id_discus);
		});
	</script>

	<script type="text/javascript">
		$(document).ready(function() {
			
			$('#tb-main').DataTable({});

			
		});

		$('#tb-main tbody').on( 'click', 'button', function () {
	        var enroll_id = $(this).attr('enroll');
	        var class_id = $(this).attr('class_id');

			// alert(enroll_id);

	        // var data = table.row( this ).data();
	        // alert(enroll_id);
	        // $('#exampleModalLabel').html('Assignment ' );

	        $('#modalNilai').modal('show');
	        $('#modal_screen').load("<?= base_url('trainer/detail_assignment_by_enroll/') ?>" + enroll_id + "/" + class_id);
	   } );


	</script>

</body>
</html>