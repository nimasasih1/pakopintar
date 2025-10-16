<?php
$roles_id      = $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name     = $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('admin/base/header');  ?>

<style>
     .fc-button {
          background-color: #1572E8 !important;
     }
</style>

<div class="main-panel">
     <div style="height:8%;">
          <div class="bg-primary2 pt-4 pb-5">
               <div class="container-fluid text-white py-2">
                    <div class="text-center">
                         <div class="mr-3 p-3">
                              <h1 class="mb-3 mt-3 text-center"><b>Kalender<br>Monitoring Training</b></h1>
                              <div class="ml-auto mr-4">
                                   <a href="<?= base_url('admin/tna_calender"'); ?>" class="btn btn-warning btn-round mr-2">Kalender</a>
                                   <a href="<?= base_url('admin/approval_training"'); ?>" class="btn btn-warning btn-round mr-2">Approval Penyelesaian</a>
                                   <a href="<?= base_url('admin/input_laporan') ?>" class="btn btn-warning btn-round"> Laporan Training </a>
                              </div>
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
</div>

<!-- Modal -->
<div class="modal fade" id="eventDetailModal" tabindex="-1" role="dialog" aria-labelledby="eventDetailModalLabel" aria-hidden="true">
     <div class="modal-dialog" role="document">
          <div class="modal-content">
               <div class="modal-header">
                    <h5 class="modal-title" id="eventDetailModalLabel">Detail Event</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                         <span aria-hidden="true">&times;</span>
                    </button>
               </div>
               <div class="modal-body">

                    <div class="row">
                         <div class="col-md-4">
                              <p><strong>Nama Training: </strong><span id="eventTitle"></span></p>
                         </div>
                         <div class="col-md-4">
                              <p><strong>Jenis Training: </strong><span id="eventJenis"></span></p>
                         </div>
                         <div class="col-md-4">
                              <p><strong>Sub Training: </strong><span id="eventSub"></span></p>
                         </div>
                    </div>
                    <div class="row">
                         <div class="col-md-6">
                              <p><strong>Start: </strong><span id="eventStart"></span></p>
                         </div>
                         <div class="col-md-6">
                              <p><strong>End: </strong><span id="eventEnd"></span></p>
                         </div>
                    </div>
                    <div class="row">
                         <div class="col-md-6">
                              <p><strong>Terlaksana: </strong><span id="eventdone"></span></p>
                         </div>
                         <div class="col-md-6">
                              <p><strong>Lokasi: </strong><span id="eventlocation"></span></p>
                         </div>
                    </div>
                    <p><strong>Silabus: </strong><span id="eventDescription"></span></p>
                    <p><strong>Peserta: </strong><span id="eventUser"></span></p>
               </div>
               <div class="modal-footer">
                    <!-- <a href="#" class="btn btn-secondary btn-round">Absensi</a> -->
                    <button type="button" class="btn btn-secondary btn-round" data-dismiss="modal">Close</button>
               </div>
          </div>
     </div>
</div>
<!-- modal -->

<?php $this->load->view('admin/base/base_js');  ?>

<script src='<?= base_url('assets/fullcalendar-6.1.10/dist/') ?>index.global.js'></script>
<script>
     document.addEventListener('DOMContentLoaded', function() {
          var calendarEl = document.getElementById('calendar');
          var events = <?= $data_calendar ?>;
          console.log(events);

          var calendar = new FullCalendar.Calendar(calendarEl, {
               headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
               },
               // businessHours: {
               //   // Specify business hours: Monday to Friday
               //   daysOfWeek: [1, 2, 3, 4, 5], // Monday, Tuesday, Wednesday, Thursday, Friday
               //   startTime: '00:00', // Start of the day
               //   endTime: '24:00' // End of the day
               // },
               // hiddenDays: [0, 6], // Hide Sunday (0) and Saturday (6)
               initialDate: '<?= date('Y-m-d') ?>',
               navLinks: true,
               businessHours: true,
               events: events,

               eventClick: function(info) {
                    // Menampilkan modal dengan detail event
                    console.log(info.event.description);
                    console.log(info.event.finish);

                    var startDateFormatted = moment(info.event.start).format('ddd, MMMM D YYYY');
                    var endDateFormatted = info.event.end ? moment(info.event.end).format('ddd, MMMM D YYYY') : 'N/A';
                    var title = "<br>" + info.event.title;
                    var jenis = "<br>" + info.event.extendedProps.type;
                    var sub = "<br>" + info.event.extendedProps.sub;

                    $('#eventDetailModal').modal('show');
                    $('#eventTitle').html(title);
                    $('#eventStart').text(startDateFormatted);
                    $('#eventEnd').text(endDateFormatted);
                    $('#eventlocation').text(info.event.extendedProps.location);
                    $('#eventdone').text(info.event.extendedProps.finish);
                    $('#eventJenis').html(jenis);
                    $('#eventSub').html(sub);
                    // $('#eventUser').text(info.event.extendedProps.user);

                    var user = info.event.extendedProps.user;
                    var arrayUser = user.split(','); // Misalkan deskripsi dipisahkan oleh newline
                    var userList = '<ol>';
                    for (var i = 0; i < arrayUser.length; i++) {
                         userList += '<li>' + arrayUser[i] + '</li>';
                    }
                    userList += '</ol>';
                    $('#eventUser').html(userList);

                    // Mengubah newline menjadi <br> untuk deskripsi
                    var description = "<br>" + info.event.extendedProps.description.replace(/\n/g, '<br>');
                    $('#eventDescription').html(description); // Menggunakan html() untuk memasukkan HTML
               }
          });

          calendar.render();
     });
</script>

<script type="text/javascript">
     <?php if ($this->session->flashdata('success') != null) { ?>
          swal('<?= $this->session->flashdata('success') ?>', '', 'success');
     <?php } elseif ($this->session->flashdata('error') != null) { ?>
          swal('<?= $this->session->flashdata('error') ?>', '', 'error');
     <?php } ?>

     $('.table').DataTable();
</script>



</body>

</html>