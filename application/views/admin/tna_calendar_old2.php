<?php 
	$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
	$roles_name	= $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('admin/base/header');  ?>

<style type="text/css">
.calendar
{
    z-index: 0;
}
.calendar td,
.calendar th
{
    border-color: #eff1f3;
}
.calendar .fc-toolbar
{
    position: relative;
    z-index: 2; 

    /* height: 250px; */
    margin-bottom: -2px;

    border-radius: .375rem .375rem 0 0;
    background-color: #fff;
}
@media (max-width: 575.98px)
{
    .calendar .fc-toolbar
    {
        height: 135px;
    }
}
.calendar .fc-day-number
{
    box-sizing: border-box; 
    width: 100%;
    padding: .5rem 1rem;
}
@media (min-width: 576px)
{
    .calendar .fc-day-number
    {
        font-size: .875rem;
        font-weight: 600;

        color: #67779d;
    }
}
.calendar .fc-day-header
{
    text-align: left;
}
.calendar .fc-day-grid-event
{
    margin: 1px 9px;
}

[data-calendar-month]
{
    transition: background-image 300ms; 

    background-size: contain;
}
@media (prefers-reduced-motion: reduce)
{
    [data-calendar-month]
    {
        transition: none;
    }
}

[data-calendar-month='0']
{
    background-image: url('../img/calendar/january.jpg');
}

[data-calendar-month='1']
{
    background-image: url('../img/calendar/february.jpg');
}

[data-calendar-month='2']
{
    background-image: url('../img/calendar/march.jpg');
}

[data-calendar-month='3']
{
    background-image: url('../img/calendar/april.jpg');
}

[data-calendar-month='4']
{
    background-image: url('../img/calendar/may.jpg');
}

[data-calendar-month='5']
{
    background-image: url('../img/calendar/june.jpg');
}

[data-calendar-month='6']
{
    background-image: url('../img/calendar/july.jpg');
}

[data-calendar-month='7']
{
    background-image: url('../img/calendar/august.jpg');
}

[data-calendar-month='8']
{
    background-image: url('../img/calendar/september.jpg');
}

[data-calendar-month='9']
{
    background-image: url('../img/calendar/october.jpg');
}

[data-calendar-month='10']
{
    background-image: url('../img/calendar/november.jpg');
}

[data-calendar-month='11']
{
    background-image: url('../img/calendar/december.jpg');
}

.card-calendar .card-header
{
    border-bottom: 0;
}

.card-calendar table
{
    background: transparent;
}
.card-calendar table tr > td:first-child
{
    border-left-width: 0;
}
.card-calendar table tr > td:last-child
{
    border-right-width: 0;
}

.widget-calendar
{
    position: relative;
    z-index: 0;
}
.widget-calendar td,
.widget-calendar th
{
    text-align: center; 

    border-color: transparent;
}
.widget-calendar .fc-toolbar
{
    margin-top: 1.25rem;
}
.widget-calendar .fc-toolbar h2
{
    font-size: 1rem;
}
.widget-calendar .fc-day-number
{
    width: 100%;
    padding: 0; 

    text-align: center;
}
.widget-calendar .fc table
{
    font-size: .875rem;
}
.widget-calendar .fc th
{
    font-size: .75rem; 

    padding: .75rem .5rem;
}
</style>

<div class="main-panel">
	<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3 mt-3">TNA Request</h1>
					<!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
				</div>
				<div class="ml-auto mr-4">
					<a href="<?= base_url('admin/tna_request'); ?>" class="btn btn-white btn-round mr-2">Approval</a>
					<a href="<?= base_url('admin/tna_monitoring'); ?>" class="btn btn-white btn-round mr-2">Monitoring</a>
					<a href="<?= base_url('admin/tna_calendar'); ?>" class="btn btn-primary btn-round">Calendar</a>
				</div>
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">

      <div class="card">
        <div class="card-body">

          <div class="row mt-4">
            <div class="col-md-8 mx-auto text-center">
              <span class="badge badge-primary badge-pill">Monitoring</span>
              <h1 class="mt-0"><b>TRAINING NEED ANALYZES</b></h1>
              <h5 class="mt-0"><b>PAKO GROUP</b></h5>
            </div>
          </div>

          <hr style="width:30%">  
          <div class="row align-items-center content__title content__title--calendar">
            <div class="col-lg-6">
              <h6 class="fullcalendar-title h2 text-default d-inline-block mb-0 font-weight-bold">Full calendar</h6>
            </div>
            <div class="col-lg-6 mt-3 mt-lg-0 text-lg-right">
              <a href="#" class="fullcalendar-btn-prev btn btn-sm btn-primary">
                <i class="fas fa-angle-left"></i>
              </a>
              <a href="#" class="fullcalendar-btn-next btn btn-sm btn-primary">  
                <i class="fas fa-angle-right"></i>
              </a>
              <a href="#" class="btn btn-sm btn-primary" data-calendar-view="month">Month</a>
              <a href="#" class="btn btn-sm btn-primary" data-calendar-view="basicWeek">Week</a>
              <a href="#" class="btn btn-sm btn-primary" data-calendar-view="basicDay">Day</a>
            </div>
          </div>  
        </div>      
        <div class="calendar" data-toggle="calendar" id="calendar"></div>
      </div>
			
		</div>
	</div>
</div>

  

  
<?php $this->load->view('admin/base/base_js');  ?>

<script>

var Fullcalendar = (function() {

// Variables

var $calendar = $('[data-toggle="calendar"]');

//
// Methods
//

// Init
function init($this) {

  var data1 = [];

  //ajax
  $.ajax({
    type: "POST",
    url: "<?=base_url('app/calendar')?>",
    dataType:"json",
    data:
    {
      
    },
    success: function(msg)
    {
      // console.log(msg);
      for(i=0;i<msg.length;i++){
         let car =  {
            id: 1,
              title: 'Call with Dave',
              start: '2021-09-10',
              className: 'bg-red',
              description: 'Nullam id dolor id nibh ultricies vehicula ut id elit. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.'
          }

          // data1.push(car);
      }
    }
  });

  // console.log(data);

  data1 = [{
        id: 1,
        title: 'Call with Dave',
        start: '2021-09-18',
        allDay: true,
        className: 'bg-red',
        description: 'Nullam id dolor id nibh ultricies vehicula ut id elit. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.'
      },
      {
        id: 1,
        title: 'Call with Ridlo',
        start: '2021-09-18',
        end: '2021-09-25',
        allDay: true,
        className: 'bg-blue',
        description: 'Nullam id dolor id nibh ultricies vehicula ut id elit. Cum sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.'
      }];

    console.log(data1);


  var events = "<?php echo base_url(); ?>admin/get_calendar",

  options = {
    header: {
      right: '',
      center: '',
      left: ''
    },
    buttonIcons: {
      prev: 'calendar--prev',
      next: 'calendar--next'
    },
    theme: false,
    selectable: true,
    selectHelper: true,
    editable: true,
    events: events,

    // dayClick: function(date) {
    //   var isoDate = moment(date).toISOString();
    //   $('#new-event').modal('show');
    //   $('.new-event--title').val('');
    //   $('.new-event--start').val(isoDate);
    //   $('.new-event--end').val(isoDate);
    // },

    viewRender: function(view) {
      var calendarDate = $this.fullCalendar('getDate');
      var calendarMonth = calendarDate.month();

      //Set data attribute for header. This is used to switch header images using css
      // $this.find('.fc-toolbar').attr('data-calendar-month', calendarMonth);

      //Set title in page header
      $('.fullcalendar-title').html(view.title);
    },

    // Edit calendar event action

    // eventClick: function(event, element) {
    //   $('#edit-event input[value=' + event.className + ']').prop('checked', true);
    //   $('#edit-event').modal('show');
    //   $('.edit-event--id').val(event.id);
    //   $('.edit-event--title').val(event.title);
    //   $('.edit-event--description').val(event.description);
    // }
  };

  // Initalize the calendar plugin
  $this.fullCalendar(options);

  // $('body').on('click', '.new-event--add', function() {
  //   var eventTitle = $('.new-event--title').val();

  //   // Generate ID
  //   var GenRandom = {
  //     Stored: [],
  //     Job: function() {
  //       var newId = Date.now().toString().substr(6); // or use any method that you want to achieve this string

  //       if (!this.Check(newId)) {
  //         this.Stored.push(newId);
  //         return newId;
  //       }
  //       return this.Job();
  //     },
  //     Check: function(id) {
  //       for (var i = 0; i < this.Stored.length; i++) {
  //         if (this.Stored[i] == id) return true;
  //       }
  //       return false;
  //     }
  //   };

  //   if (eventTitle != '') {
  //     $this.fullCalendar('renderEvent', {
  //       id: GenRandom.Job(),
  //       title: eventTitle,
  //       start: $('.new-event--start').val(),
  //       end: $('.new-event--end').val(),
  //       allDay: true,
  //       className: $('.event-tag input:checked').val()
  //     }, true);

  //     $('.new-event--form')[0].reset();
  //     $('.new-event--title').closest('.form-group').removeClass('has-danger');
  //     $('#new-event').modal('hide');
  //   } else {
  //     $('.new-event--title').closest('.form-group').addClass('has-danger');
  //     $('.new-event--title').focus();
  //   }
  // });


  //Update/Delete an Event
  $('body').on('click', '[data-calendar]', function() {
    var calendarAction = $(this).data('calendar');
    var currentId = $('.edit-event--id').val();
    var currentTitle = $('.edit-event--title').val();
    var currentDesc = $('.edit-event--description').val();
    var currentClass = $('#edit-event .event-tag input:checked').val();
    var currentEvent = $this.fullCalendar('clientEvents', currentId);

    //Update
    if (calendarAction === 'update') {
      if (currentTitle != '') {
        currentEvent[0].title = currentTitle;
        currentEvent[0].description = currentDesc;
        currentEvent[0].className = [currentClass];

        console.log(currentClass);
        $this.fullCalendar('updateEvent', currentEvent[0]);
        $('#edit-event').modal('hide');
      } else {
        $('.edit-event--title').closest('.form-group').addClass('has-error');
        $('.edit-event--title').focus();
      }
    }

    //Delete
    if (calendarAction === 'delete') {
      $('#edit-event').modal('hide');

      // Show confirm dialog
      setTimeout(function() {
        swal.fire({
          title: 'Are you sure?',
          text: "You won't be able to revert this!",
          type: 'warning',
          showCancelButton: true,
          buttonsStyling: false,
          confirmButtonClass: 'btn btn-danger',
          confirmButtonText: 'Yes, delete it!',
          cancelButtonClass: 'btn btn-secondary'
        }).then((result) => {
          if (result.value) {
            // Delete event
            $this.fullCalendar('removeEvents', currentId);

            // Show confirmation
            swal({
              title: 'Deleted!',
              text: 'The event has been deleted.',
              type: 'success',
              buttonsStyling: false,
              confirmButtonClass: 'btn btn-primary'
            });
          }
        })
      }, 200);
    }
  });


  //Calendar views switch
  $('body').on('click', '[data-calendar-view]', function(e) {
    e.preventDefault();

    $('[data-calendar-view]').removeClass('active');
    $(this).addClass('active');

    var calendarView = $(this).attr('data-calendar-view');
    $this.fullCalendar('changeView', calendarView);
  });


  //Calendar Next
  $('body').on('click', '.fullcalendar-btn-next', function(e) {
    e.preventDefault();
    $this.fullCalendar('next');
  });


  //Calendar Prev
  $('body').on('click', '.fullcalendar-btn-prev', function(e) {
    e.preventDefault();
    $this.fullCalendar('prev');
  });
}

if ($calendar.length) {
  init($calendar);
}

})();
</script>
</body>

</html>
