<?php $this->load->view('app/base/header'); ?>

<style type="text/css">
	tr.locked {
		opacity: .5;
		cursor: not-allowed;
		-webkit-user-select: none;
		-moz-user-select: none;
		-ms-user-select: none;
		user-select: none;
	}

	tr.locked a {
		pointer-events: none;
	}

	.accordion .card>.card-header>.span-mode {
		margin-left: auto;
		margin-right: 10px;
	}

	.tb-accor-materi tr td:nth-child(2) {
		text-align: center;
	}

	.tb-accor-materi {
		margin-bottom: 0px;
	}

	.sub-header {
		-webkit-box-shadow: 2px 6px 15px 0px rgb(69 65 78 / 10%);
		-moz-box-shadow: 2px 6px 15px 0px rgba(69, 65, 78, 0.1);
		box-shadow: 2px 6px 15px 0px rgb(69 65 78 / 10%);
		border: 0px;
	}

	/* styles.css */
	.modal {
		display: none;
		position: fixed;
		z-index: 1;
		left: 0;
		top: 0;
		width: 100%;
		height: 100%;
		overflow: auto;
		background-color: rgb(0, 0, 0);
		background-color: rgba(0, 0, 0, 0.4);
	}

	.modal-content {
		background-color: #fefefe;
		margin: 15% auto;
		padding: 20px;
		border: 1px solid #888;
		width: 80%;
	}

	.close {
		color: #aaa;
		float: right;
		font-size: 28px;
		font-weight: bold;
	}

	.close:hover,
	.close:focus {
		color: black;
		text-decoration: none;
		cursor: pointer;
	}
</style>

<div class="main-panel">
	<div style="height:8% !important;"></div>
	<div class="container-fluid">
		<div class="page-inner mt-3">
			<?php if (!empty($class_name) && is_array($class_name)) : ?>
				<div class="class-card">
					<h5><?= htmlspecialchars($class_name['class_name']) ?></h5>

					<?php
					// Hitung progress persentase (misalnya 100 - is_finished)
					$progress = 100 - intval($class_name['is_finished']);
					if ($progress < 0) $progress = 0;
					?>

					<div class="progress-bar-container" aria-label="Progress Kelas">
						<div class="progress-bar-fill" style="width: <?= $progress ?>%;">
							<?= $progress ?>%
						</div>
					</div>
				</div>
			<?php else : ?>
				<p class="text-danger">Data kelas tidak ditemukan.</p>
			<?php endif; ?>
		</div>
	</div>
</div>


<?php $this->load->view('app/base/base_js'); ?>
<script>
	$(document).ready(function() {
		<?php foreach ($list_package as $key => $lp) {
			foreach ($package_class_list as $key => $cl) {
				if ($cl['package_id'] == $lp['id']) {
		?>
					$.ajax({
						url: "<?php echo base_url('app/get_kontenkelas/' . $cl['enroll_id']) ?>",
						type: "GET",
						success: function(response) {
							$("#pkg<?= $lp['id'] ?>").append(response); // Append the loaded content
						}
					});

			<?php }
			}
			?>
			$.ajax({
				url: "<?php echo base_url('app/get_kontenass/' . $lp['id']) ?>",
				type: "GET",
				success: function(response) {
					$("#pkgass<?= $lp['id'] ?>").append(response); // Append the loaded content
				}
			});

		<?php } ?>
		$('#pengayaanModal').on('show.bs.modal', function(event) {
			var modal = $(this);

			// Reset nilai input tanggal dan jam saat modal dibuka
			modal.find('#tanggalPengayaan').val('');
			modal.find('#jamPengayaan').val('');
		});

		<?php if ($this->session->flashdata('success') != null) { ?>
			swal('<?= $this->session->flashdata('success') ?>', '', 'success');
		<?php } elseif ($this->session->flashdata('error')) { ?>
			swal('<?= $this->session->flashdata('error') ?>', '', 'error');
		<?php } ?>
	});
</script>

<script>
	$(document).ready(function() {
		$('.progress-bar-fill').each(function() {
			var width = $(this).css('width');
			$(this).css('width', '0');
			$(this).animate({
				width: width
			}, 800);
		});
	});
</script>

</body>

</html>