<?php $this->load->view('admin/base/header');  ?>

<style>
	.td-link {
		font-weight: bold;
		color: #0b0b0b;
	}
	.td-link:hover {
		color: #000;
	}
</style>

<div class="main-panel" style="background-color: #f9fbfd;">
	<div class="container">
		<div class="page-inner">
			<div class="page-header">
				<h4 class="page-title">WA Notification</h4>
			</div>
			<div class="row">
				
			
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							DEVELOPMENT USE ONLY
						</div>
						<div class="card-body">
							<?= form_open() ?>
							<div class="col-md-6">
								<div class="form-group">
									<label for="exampleInputEmail1">Destination Number</label>
									<input type="text" class="form-control" name="inp_destination" value="081359123288" readonly>
								 	<small id="emailHelp" class="form-text text-muted">The number you are going to send</small>
								</div>

								<div class="form-group">
									<label for="exampleInputEmail1">Message</label>
									<textarea class="form-control" name="inp_msg"></textarea>
								 	<small id="emailHelp" class="form-text text-muted">The number you are going to send</small>
								</div>

								<div class="form-group">
									<input type="submit" name="btn_wa" class="btn btn-primary" value="Send Message">
								</div>
							</div>	
							<?= form_close() ?>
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

		});
	</script>

</body>
</html>