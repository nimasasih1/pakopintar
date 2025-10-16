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
				<h4 class="page-title">Data User Trainer</h4>
			</div>
			<div class="row">

				<div class="col-md-12">
					<div class="card">
						
						<div class="card-body">
							<!-- Modal -->
							<div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
								<div class="modal-dialog" role="document">
									<div class="modal-content">
										<div class="modal-header border-0">
											<h5 class="modal-title">
												BUAT KELAS BARU
											</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
										</div>
										<form method="POST" action="<?= base_url('admin/f_learning_class_buat_kelas') ?>">
											<div class="modal-body">
												
													<div class="row">
														<div class="col-sm-12">
															<div class="form-group form-group-default">
																<label>Nama Kelas</label>
																<input id="addName" name="nama_kelas" type="text" class="form-control" placeholder="Tuliskan nama kelas" required>
															</div>
														</div>
														
													</div>
												
											</div>
											<div class="modal-footer border-0">
												<button type="submit" id="addRowButton" class="btn btn-primary">Buat</button>
												<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
											</div>
										</form>
									</div>
								</div>
							</div>

							<div class="table-responsive">
								<table id="basic-datatables" class="display table table-striped table-hover" >
									<thead>
										<tr class="text-center">
											<th>Nama</th>
											<th>NPK</th>
											
										</tr>
									</thead>
									<tbody>
										<?php foreach ($all_trainer as $key => $value) { ?>
											<tr>
												<td><?= $value['trainer_name'] ?></td>
												<td><?= $value['npk'] ?></td>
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
						<input type="hidden" class="form-control npk" name="npk">
						<input type="text" class="form-control nama" readonly>
						<div class="form-group">
							<label>Plant</label>
							<div class="input-group">
								<select class="form-control selectpicker plant" name="txt_plant" id="txt_plant" data-live-search="true" >
									<option value=''>-</option>
									<option value="INKO">INKO</option>
									<option value="OFFICE">OFFICE</option>
									<option value="PAKO 2W">PAKO 2W</option>
									<option value="PAKO 4W">PAKO 4W</option>
								</select>
							</div>
						</div>							
						<div class="form-group">
							<label>Departement</label>
							<div class="input-group">
								<select class="form-control selectpicker" name="txt_dept" name="txt_dept"  data-live-search="true" >
									<option value='' selected>-</option>
									<?php foreach ($list_dept as $key => $value) { ?>
										<option value="<?= $value['id_dept'] ?>" ><?= $value['desc_dept'] ?></option>
									<?php } ?>
								</select>
							</div>
						</div>		
						<hr>
						<span><b>SETUP APPROVAL</b></span>
						<hr>
						<div class="pl-4">
							<div class="form-group">
								<label>Dept Head</label>
								<div class="input-group">
									<select class="form-control selectpicker" name="txt_kdept"  data-live-search="true" >
										<option value='' selected>-</option>
										<?php foreach ($list_kdept as $key => $value) { ?>
											<option value="<?= $value['npk'] ?>" ><?= $value['nama'] ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="form-group">
								<label>Div Head</label>
								<div class="input-group">
									<select class="form-control selectpicker" name="txt_kdiv"  data-live-search="true" >
										<option value='' selected>-</option>
										<?php foreach ($list_kdiv as $key => $value) { ?>
											<option value="<?= $value['npk'] ?>" ><?= $value['nama'] ?></option>
										<?php } ?>
									</select>
								</div>
							</div>							
							<div class="form-group">
								<label>DIC</label>
								<div class="input-group">
									<select class="form-control selectpicker" name="txt_dic"  data-live-search="true" >
										<option value='' selected>-</option>
										<?php foreach ($list_dic as $key => $value) { ?>
											<option value="<?= $value['npk'] ?>" ><?= $value['nama'] ?></option>
										<?php } ?>
									</select>
								</div>
							</div>							
						</div>												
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
          	// get data from button edit
          	var npk	= $(this).data('npk');
          	var nama	= $(this).data('nama');
          	var trainer	= $(this).data('cek');
          	var plant	= $(this).data('txt_plant');
          	$('.npk').val(npk);   
          	$('.nama').val(nama); 
			$('.plant').val(plant);
			console.log(nama);
			// $('.is_trainer').attr("checked", false);

			// alert(npk);

			$.ajax({
		    type: 'POST', //post method
		    url: '<?=base_url('admin/get_data_emp')?>', //ajaxformexample url
		    dataType: "json",
		    data:
		    {
		    	npk:npk
		    },
		    success: function (result)
		    {
		    	console.log(result);
		    	console.log(result[0].is_trainer);
		    	// $("#txt_plant option[value='"+result[0].plant+"']").attr("selected", "selected");
		    	$('select[name=txt_plant]').val(result[0].plant);
		    	$('select[name=txt_dept]').val(result[0].id_dept);
		    	$('select[name=txt_kdept]').val(result[0].head_dept);
		    	$('select[name=txt_kdiv]').val(result[0].kdiv);
		    	$('select[name=txt_dic]').val(result[0].dic);
				$('.selectpicker').selectpicker('refresh');

				if(result[0].is_trainer=='Y'){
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