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




				<div class="col-md-6">
					<div class="card">
						<form method="GET">
							<div class="card-header">
								DEVELOPMENT USE ONLY
							</div>
						</form>
						<div class="card-body">
							<div class="col-md-12">
								<?php if ( !empty($_SESSION['message_display'])) { ?>
								<div class="alert alert-success" role="alert">
									<?= $_SESSION['message_display'] ?>
								</div>
								<?php } ?>
							</div>

							<form method="POST">
								<div class="col-md-12">
									<div class="form-group">
										<input type="hidden" name="_date" value="<?= date('Y-m-d');?>">
										<button type="submmit" class="btn btn-primary">GENERATE ALL NOTIFICATION</button>
									</div>
								</div>
							</form>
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
	$(document).ready(function () {
		$('#basic-datatables').DataTable({});

		$('#multi-filter-select').DataTable({
			"pageLength": 5,
			initComplete: function () {
				this.api().columns().every(function () {
					var column = this;
					var select = $('<select class="form-control"><option value=""></option></select>')
						.appendTo($(column.footer()).empty())
						.on('change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);

							column
								.search(val ? '^' + val + '$' : '', true, false)
								.draw();
						});

					column.data().unique().sort().each(function (d, j) {
						select.append('<option value="' + d + '">' + d + '</option>')
					});
				});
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

		$('.select').select2({
			theme: 'bootstrap'
		});		

	});

</script>

</body>

</html>
