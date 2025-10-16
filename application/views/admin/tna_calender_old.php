<?php 
	$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
	$roles_name	= $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('admin/base/header');  ?>

<style>
    .fc-button{
        background-color: #1572E8 !important;
    }
</style>

<div class="main-panel">
	<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container-fluid text-white py-2">
			<div class="text-center">
				<div class="mr-3">
					<h1 class="mb-3 mt-3 text-center"><b>Kalender<br>Monitoring Training</b></h1>
				</div>
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">
			 <!-- Calendar -->
        <div class="col position-relative">
          <div class="card shadow-none border-0 mb-0 rounded-0" style="border-radius:1.25em !important;">
            <div class="card-body ">
                <div id="calendar"></div>
            </div>
          </div>
        </div>
      <!-- /Calendar -->
		</div>
	</div>
</div>

<?php $this->load->view('admin/base/base_js');  ?>

<script src='<?= base_url('assets/fullcalendar-6.1.10/dist/') ?>index.global.js'></script>
<script>

  document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
      },
      initialDate: '<?= date('Y-m-d') ?>',
      navLinks: true, // can click day/week names to navigate views
      businessHours: true, // display business hours
      editable: true,
      selectable: true,
      events: <?= $all_data ?>
    });
    console.log('<?= $all_data ?>');

    calendar.render();
  });

</script>
  <script type="text/javascript">

    <?php if($this->session->flashdata('success') != null){ ?>
      swal('<?= $this->session->flashdata('success') ?>','','success');
    <?php }elseif($this->session->flashdata('error') != null){ ?>
      swal('<?= $this->session->flashdata('error') ?>','','error');
    <?php } ?>

    $('.table').DataTable();
  </script>



</body>

</html>
