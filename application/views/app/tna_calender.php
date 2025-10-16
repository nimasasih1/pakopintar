<?php
$roles_id   = $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name  = $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('app/base/header');  ?>

<style>
  .fc-button {
    background-color: #1572E8 !important;
  }
</style>

<div class="main-panel">
  <div style="height:8%;"></div>
  <div class="bg-primary2 pt-4 pb-5">
    <div class="container-fluid text-white py-2">
      <div class="text-center">
        <div class="mr-3">
          <h1 class="mb-3 mt-3 text-center"><b>Kalender Monitoring</b></h1>
        </div>
      </div>
    </div>
  </div>

  <div class="container mt--5">
    <div class="page-inner mt--3">


      <div class="col-md-12">
        <div class="card card-with-nav">
          <div class="card-header">
            <div class="row row-nav-line">
              <ul class="nav nav-tabs nav-line nav-color-secondary w-100 pl-3" role="tablist">
                <li class="nav-item"> <a class="nav-link active show" data-toggle="tab" href="#nav-calendar" role="tab" aria-selected="true">Kalender</a></li>
                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#nav-perkembangan" role="tab" aria-selected="true">Perkembangan Pelaksanaan </a></li>
              </ul>
            </div>
          </div>

          <div class="card-body">
            <?php echo form_open_multipart('app/update_user') ?>
            <div class="tab-content" id="nav-tabContent">
              <div class="tab-pane fade show active" id="nav-calendar" role="tabpanel" aria-labelledby="nav-home-tab">
                <div class="row no-gutters">

                  <div class="container">
                    <div class="row my-3">
                      <div class="col">
                        <select id="trainingFilter" class="form-select">
                          <option value="">All Trainings</option>
                        </select>
                      </div>
                    </div>
                    <div id='calendar'></div>
                  </div>

                </div>
              </div>

              <div class="tab-pane fade" id="nav-perkembangan" role="tabpanel" aria-labelledby="nav-home-tab">
                <!-- <h6><strong>List Training yang harus diselesaikan</strong></h6>
                <h7><strong>di sub Golongan 4A-4B Tahun <?= date('Y') ?></strong></h7> -->
                <hr>
                <h3><strong>SEMESTER 1</strong></h3>
                <div class="table-responsive">
                  <table class="display table table-striped table-hover" id="perkembanganTable">
                    <thead class="thead-light">
                      <tr>
                        <th style="width: 15%;">KURIKULUM</th>
                        <th style="width: 55%;">JENIS TRAINING</th>
                        <th style="width: 10%;">SUB TRAINING</th>
                        <th style="width: 10%;">NAMA TRAINING</th>
                        <th style="width: 20%;">AVAILABLE (WAKTU)</th>
                        <th style="width: 20%;">PENYELESAIAN</th>
                        <th style="width: 20%;">NILAI PENGETAHUAN</th>
                        <th style="width: 20%;">NILAI SKILL (Project)</th>
                        <th style="width: 20%;">NILAI ATTITUDE</th>
                        <th style="width: 20%;">FEEDBACK</th>
                        <th style="width: 20%;">WAKTU PENYELESAIAN</th>
                      </tr>
                    </thead>
                    <tbody>

                      <?php foreach ($perkembangan as $row) : ?>
                        <? php // if (!empty($row['start_date'])) : 
                        ?>
                        <tr>
                          <td><?= $row['kurikulum'] ?></td>
                          <td><?= $row['jenis_training'] ?></td>
                          <td><?= $row['sub_training'] ?></td>
                          <td><?= $row['nama_training'] ?></td>
                          <td>
                            <?php if ($row['start_date'] == null) {
                              echo '<span class="badge badge-pill badge-danger"> Belum Ditentukan </span>';
                            } else {
                              echo '<span class="badge badge-pill badge-info text-dark">' . date("j F Y", strtotime($row['start_date'])) . 's/d' . date("j F Y", strtotime($row['end_date'])) . '</span>';
                            }; ?>
                          </td>
                          <td>
                            <?php if ($row['status_feedback'] == 'closed') {
                              echo '<span class="badge badge-pill badge-warning"> On Progress </span>';
                            } else {
                              echo '<span class="badge badge-pill badge-success"> Selesai </span>';
                            } ?>
                          </td>
                          <td><input type="text" name="pengetahuan" class="form-control mt-3 mb-3" value="<?php echo $row['posttest_score']
                                                                                                          ?>" readonly></td>
                          <td><input type="text" name="skill" class="form-control mt-3 mb-3" value="<?php echo $row['assignment_score']
                                                                                                    ?>" readonly></td>
                          <td><input type="text" name="attitude" class="form-control mt-3 mb-3" value="-" readonly></td>
                          <td>
                            <?php if ($row['status_feedback'] == 'closed') {
                              echo '<span class="badge badge-pill badge-warning"> Belum Isi Feedback </span>';
                            } else {
                              echo '<span class="badge badge-pill badge-success"> Selesai </span>';
                            } ?>
                          </td>
                          <td> <?php if ($row['status_feedback'] == 'closed') {
                                  echo '<span class="badge badge-pill badge-warning"> Training Belum selesai </span>';
                                } else {
                                  echo '<span class="badge badge-pill badge-primary">' . date("j F Y", strtotime($row['finish_date'])) . '</span>';
                                } ?></td>
                        </tr>
                        <?php //endif; 
                        ?>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>


      <!-- Calendar -->
      <!-- <div class="col position-relative">
        <div class="card shadow-none border-0 mb-0 rounded-0" style="border-radius:1.25em !important;">
          <div class="card-body ">
            <div id="calendar"></div>
          </div>
        </div>
      </div> -->


      <div class="modal fade" id="eventDetailModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalTitle">Event Details</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

              <p><strong>Nama Training: </strong><span id="eventTitle"></span></p> <!-- nama_training -->
              <p><strong>Start: </strong><span id="eventStart"></span></p><!-- start_date -->
              <p><strong>End: </strong><span id="eventEnd"></span></p><!-- end_date -->
              <p><strong>Terlaksana: </strong><span id="eventdone"></span></p>
              <p><strong>Lokasi: </strong><span id="eventlocation"></span></p>
              <p><strong>Silabus: </strong><span id="eventDescription"></span></p><!-- silabus -->

            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- /Calendar -->

    </div>
  </div>
</div>

<?php $this->load->view('app/base/base_js');  ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
<script src='<?= base_url('assets/fullcalendar-6.1.10/dist/') ?>index.global.js'></script>
<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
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

        $('#eventDetailModal').modal('show');
        $('#eventTitle').text(info.event.title);
        $('#eventStart').text(startDateFormatted);
        $('#eventEnd').text(endDateFormatted);
        $('#eventlocation').text(info.event.extendedProps.location);
        $('#eventdone').text(info.event.extendedProps.finish);
        // Mengubah newline menjadi <br> untuk deskripsi
        var description = "<br>" + info.event.extendedProps.description.replace(/\n/g, '<br>');

        $('#eventDescription').html(description); // Menggunakan html() untuk memasukkan HTML

      }
    });

    calendar.render();
    document.getElementById('trainingFilter').addEventListener('change', function() {
      var selectedType = this.value;
      var filteredEvents = allEvents.filter(function(event) {
        return selectedType === "" || event.title === selectedType;
      });
      calendar.removeAllEvents();
      calendar.addEventSource(filteredEvents);
    });

  });
</script>

<script type="text/javascript">
  <?php if ($this->session->flashdata('success') != null) { ?>
    swal('<?= $this->session->flashdata('success') ?>', '', 'success');
  <?php } elseif ($this->session->flashdata('error') != null) { ?>
    swal('<?= $this->session->flashdata('error') ?>', '', 'error');
  <?php } ?>
</script>

<script>
  $(document).ready(function() {
    // Initialize DataTable
    $('#perkembanganTable').DataTable();

    // Fetch and populate data
    $.ajax({
      url: '<?= base_url('app/get_training') ?>',
      type: 'GET',
      dataType: 'json',
      success: function(data) {

        console.log(data);
        var tablebody = $('#perkembanganTable tbody');
        tablebody.empty();
        data.forEach(function(item) {
          console.log(item);
          var row = '<tr>';
          row += '<td>' + item.kurikulum + '</td>';
          row += '<td>' + item.jenis_training + '</td>';
          row += '<td>' + item.sub_training + '</td>';
          row += '<td>' + item.nama_training + '</td>';
          row += '<td>' + item.available + '</td>';
          row += '<td>' + item.penyelesaian + '</td>';
          row += '<td>' + item.nilai_pengetahuan + '</td>';
          row += '<td>' + item.nilai_skill + '</td>';
          row += '<td>' + item.nilai_attitude + '</td>';
          row += '<td>' + item.feedback + '</td>';
          row += '<td>' + item.waktu_penyelesaian + '</td>';
          row += '</tr>';
          tablebody.append(row);
        });
      },
      error: function(xhr, status, error) {
        console.error('AJAX Error: ' + status + ' - ' + error);
      }
    });
  });
</script>




</body>

</html>