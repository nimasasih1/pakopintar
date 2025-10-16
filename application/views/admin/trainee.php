<?php $this->load->view('admin/base/header');  ?>

<style>
	.td-link {
		font-weight: bold;
		color: #0b0b0b;
	}
	.td-link:hover {
		color: #000;
	}

	tbody tr td {
		font-size: .7rem !important;
		height: 35px !important;
	}
</style>

<div class="main-panel">
	<div class="container">
		<div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">Data Trainee</h4>
			</div>
			<div class="row">

				<div class="col-md-12">
					<div class="card">
						<div class="card-body">
							<div class="table-responsive">
								<table id="basic-datatables" class="display table" >
									<thead class="thead-light">
										<tr class="text-center">
											<th>Nama</th>
											<th>NPK</th>
											<th>Plant</th>
											<th>Dept</th>
											<th>Atasan 1</th>
											<th>Atasan 2</th>
											<th>Atasan 3</th>
											<th>TRAINER</th>
											<th>#</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach($all_trainee as $value) { ?>
											<tr>
												<td><?= $value['NAME'] ?></td>
												<td><?= $value['NPK'] ?></td>
												<td><?= $value['AREA'] ?></td>
												<td><?= $value['UNIT_NAME'] ?></td>
												<td><?= $value['apv1'] ?></td>
												<td><?= $value['apv2'] ?></td>
												<td><?= $value['apv3'] ?></td>
												<td class="text-center"><?= $value['is_trainer'] ?></td>
												<td>
													<button class="btn btn-icon btn-sm btn-round btn-primary modal-edit" data-npk="<?= $value['NPK'] ?>" data-nama="<?= $value['NAME'] ?>" data-cek="<?= $value['is_trainer'] ?>"><i class="fas fa-pen"></i></button>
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



	<div class="modal fade" id="updateData" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Pengaturan</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form method="POST" action="<?= base_url('admin/set_trainer') ?>">
					<div class="modal-body">
						<input type="hidden" readonly class="form-control npk" name="npk">
						<input type="text" class="form-control nama" readonly>
						<hr>
						<div class="form-group form-show-validation row">
							<label for="name" class="col-lg-12 col-md-12 col-sm-12 mt-sm-2 text-left">Apakah user seorang trainer ? </label>
							<div class="col-lg-12 col-md-12 col-sm-12">
								<input type="checkbox" data-toggle="toggle" data-onstyle="primary" data-on="Ya" data-off="Tidak" name="is_trainer" id="isCheck">
							</div>
						</div>
					</div>
					<div class="modal-footer border-0">
						<button type="submit" id="addRowButton" class="btn btn-primary">Perbaharui</button>
						<button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
	
	<!--   Core JS Files   -->
	<?php $this->load->view('admin/base/base_js');  ?>

	<script>
    $(document).ready(function(){
		$('.modal-edit').on('click',function(){
			var npk	= $(this).data('npk');
			var nama	= $(this).data('nama');
			var trainer	= $(this).data('cek');
			var plant	= $(this).data('txt_plant');
			$('.npk').val(npk);   
			$('.nama').val(nama); 
			$('.plant').val(plant);
			// $('.is_trainer').attr("checked", false);

			$.ajax({
				type: 'POST',
				url: '<?=base_url('admin/get_data_emp')?>',
				dataType: "JSON",
				data:{
					npk:npk
				},
				success: function(result)
				{
					// console.log(result);
					// $("#txt_plant option[value='"+result[0].plant+"']").attr("selected", "selected");
					$('select[name=txt_plant]').val(result.plant);
					$('select[name=txt_dept]').val(result.dept_user);
					$('select[name=txt_kdept]').val(result.head_dept);
					$('select[name=txt_kdiv]').val(result.kdiv);
					$('select[name=txt_dic]').val(result.dic);
					$('.selectpicker').selectpicker('refresh');

					if(result.is_trainer=='Y'){
							$('#isCheck').prop("checked", true);
					}else{
						$('#isCheck').prop("checked", false);
					}
				}
			});

			$('#updateData').modal('show');   
			$('.selectpicker').selectpicker();
		});
    });
	</script>

	<script type="text/javascript">
		$(document).ready(function() {
			$('#basic-datatables').DataTable({
			});

			$('#multi-filter-select').DataTable( {
				"pageLength": 5,
				initComplete: function () {
					this.api().columns().every( function () {
						var column = this;
						var select = $('<select class="form-control"><option value=""></option></select>')
						.appendTo( $(column.footer()).empty() )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
								);

							column
							.search( val ? '^'+val+'$' : '', true, false )
							.draw();
						} );

						column.data().unique().sort().each( function ( d, j ) {
							select.append( '<option value="'+d+'">'+d+'</option>' )
						} );
					} );
				}
			});

			$('#add-row').DataTable({
				"pageLength": 5,
			});	

			$('#addRowModal').on('shown.bs.modal', function (e) {
			  	$('#addName').val('');
			  	$('#addName').focus();
			  	
			});

			$('.datepicker').datetimepicker({
				format: 'YYYY-MM-DD',
			});

			$('.select').select2({theme:'bootstrap'});

			<?php if($this->session->flashdata('success') != null ) { ?>
        swal("Success","<?php echo $this->session->flashdata('success') ?>","success");
      <?php }else if($this->session->flashdata('error') != null) { ?>
        swal("Eror","<?php echo $this->session->flashdata('error') ?>","warning");
      <?php } ?>						

		});
	</script>

</body>
</html>