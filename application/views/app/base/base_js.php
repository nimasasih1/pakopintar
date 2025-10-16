	<!--   Core JS Files   -->
	<script src="<?= base_url(); ?>assets/js/core/jquery.3.2.1.min.js"></script>
	<script src="<?= base_url(); ?>assets/js/core/popper.min.js"></script>
	<script src="<?= base_url(); ?>assets/js/core/bootstrap.min.js"></script>
	<!-- jQuery UI -->
	<script src="<?= base_url(); ?>assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
	<script src="<?= base_url(); ?>assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>

	<!-- Chart JS -->
	<script src="<?= base_url(); ?>assets/js/plugin/chart.js/chart.min.js"></script>
	<script src="<?= base_url(); ?>assets/js/plugin/moment/moment.min.js"></script>

	<!-- Bootstrap Toggle -->
	<script src="<?= base_url(); ?>assets/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js"></script>

	<script src="<?= base_url(); ?>assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>


	<!-- Chart Circle -->
	<script src="<?= base_url(); ?>assets/js/plugin/chart-circle/circles.min.js"></script>

	<!-- Datatables --> 
	<!-- <script src="<?= base_url(); ?>assets/js/plugin/datatables/datatables.min.js"></script> -->
	<script src="<?= base_url(); ?>assets/datatables/datatables.min.js"></script>

	<!-- DateTimePicker -->
	<script src="<?= base_url(); ?>assets/js/plugin/datepicker/bootstrap-datetimepicker.min.js"></script>
	<script src="<?= base_url(); ?>assets/vendor/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>  
	<!-- Select2 -->

	<!-- jQuery Scrollbar -->
	<script src="<?= base_url(); ?>assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
	<!-- Atlantis JS -->
	<script src="<?= base_url(); ?>assets/js/atlantis.min.js"></script>
	<!-- Atlantis DEMO methods, don't include it in your project! -->
	<script src="<?= base_url(); ?>assets/js/setting-demo2.js"></script>

	<script src="<?php echo base_url(); ?>assets/vendor/select2/dist/js/select2.min.js"></script>
  	<script src="<?php echo base_url(); ?>assets/js/bootstrap-select.min.js"></script>
  	<script src="<?php echo base_url(); ?>assets/js/jquery.validate.min.js"></script>
  	<script src="<?= base_url(); ?>assets/vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>
  	<script src="<?= base_url(); ?>assets/vendor/video-js/video.js"></script>

	
  	<!-- <script src="https://themekita.com/demo-atlantis-bootstrap/livepreview/examples/assets/js/plugin/bootstrap-wizard/bootstrapwizard.js"></script> -->

	<script>
		$('#notifDropdown').click(function(e){
			$.ajax({

			    url : "<?= base_url('app') ?>/ajx_mark_read_notification/<?= $_SESSION['sess_userdata_pakopintar']['id'] ?>",
			    type : 'GET',
			    data : {
			        'user_id' : "<?= $_SESSION['sess_userdata_pakopintar']['id'] ?>"
			    },
			    dataType:'json',
			    success : function(data) {              
			        // alert('Data: '+data);
			    },
			    error : function(request,error)
			    {
			        // alert("Request: "+JSON.stringify(request));
			    }
			});
		});		
	</script>

	<script>
		$('.modal').on('show.bs.modal', function (e) {
			// ar anim = $('#entrance').val();
			// testAnim('bounceIn');
			testAnim('zoomIn');
		});

		$('.modal').on('hide.bs.modal', function (e) {
			// var anim = $('#exit').val();
			testAnim('bounceIn');
			// alert();
		});
		
		function testAnim(x) {
			$('.modal .modal-dialog').addClass('modal-dialog  ' + x + '  animated');
		};

	</script>

	<!-- Atlantis DEMO methods, don't include it in your project! -->
	<!-- <script src="<?= base_url() ?>assets/js/demo.js"></script> -->