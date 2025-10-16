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
													<button type="button" enroll="<?= $value['enroll_id'] ?>" class_id="<?= $value['class_id'] ?>"  npk="<?= $value['npk'] ?>"class="btn btn-outline-primary btn-rounded btn-sm"><i class="fas fa-star"></i> Beri Nilai</button>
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


	<script type="text/javascript">
		$(document).ready(function() {
			
			$('#tb-main').DataTable({});

			
		});

		$('#tb-main tbody').on( 'click', 'button', function () {
	        var enroll_id = $(this).attr('enroll');
	        var class_id = $(this).attr('class_id');
	        var npk = $(this).attr('npk');

			// alert(enroll_id);

	        // var data = table.row( this ).data();
	        // alert(enroll_id);
	        // $('#exampleModalLabel').html('Assignment ' );

	        $('#modalNilai').modal('show');
	        $('#modal_screen').load("<?= base_url('trainer/detail_assignment_by_enroll/') ?>" + enroll_id + "/" + class_id + "/" + npk);
	   } );


	</script>

</body>
</html>