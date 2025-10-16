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
			
				<div class="row">
					
					<div class="col-md-12">
						<div class="card">
							<div class="card-header">
								<div class="row">
									<div class="col">
										<h3 class="ml-3 mt-3 font-weight-bold">DETAIL PROGRESS BY PLANT</h3>
									</div>
									<div class="col-12 text-center">Prosentase Progress Kelas <b><?= $_GET['cat'] ?><b></div>
								</div>
							</div> 
							<div class="card-body">	
                <div class="chart-container">
                  <canvas id="myChart4" style="width: 60%; height: 60%"></canvas>
                </div>              
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>

  <?php $this->load->view('admin/base/base_js');  ?>

	<script>
	$(document).ready(function(){
		$("#add").click(function(){
			$("#addUsers").modal();
			
			$('.select-modal').select2({
				theme: "bootstrap",
			});			
		});
	});
	</script>

	<script type="text/javascript">

  var ctx = document.getElementById("myChart4").getContext('2d');
  var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: [<?= implode(", ", $enroll['labels']) ?>],
      datasets: [
      {
        label: 'Tidak Enroll',
        backgroundColor: "#0c2461",
        data: [<?= implode(", ", $enroll['tidak_enroll']) ?>],    
      }, 
      {
        label: 'Pre Test',
        backgroundColor: "#0a3d62",
        data: [<?= implode(", ", $enroll['pretest']) ?>],        
      }, 
      {
        label: 'Materi Video',
        backgroundColor: "#3c6382",
        data: [<?= implode(", ", $enroll['materi']) ?>],
      }, 
      {
        label: 'Post Test',
        backgroundColor: "#60a3bc",
        data: [<?= implode(", ", $enroll['posttest']) ?>],
      },
      {
        label: 'Assignment',
        backgroundColor: "#82ccdd",
        data: [<?= implode(", ", $enroll['assignment']) ?>],
      },
      {
        label: 'Feedback',
        backgroundColor: "#c7ecee",
        data: [<?= implode(", ", $enroll['feedback']) ?>],
      },     
      {
        label: 'Selesai',
        backgroundColor: "#c7ecee",
        data: [<?= implode(", ", $enroll['selesai']) ?>],
      }     			       
      ],
    },
  options: {
      tooltips: {
        displayColors: true,
        callbacks:{
          mode: 'x',
          label: function(tooltipItem, data) {
          		var i = tooltipItem.datasetIndex;
          		// console.log(data);
		      return data['datasets'][i]['label'] + ': ' + data['datasets'][i]['data'][tooltipItem['index']] + '%';

		    }
        },
      },
      onClick : function(evt, element) {
      	var activePoints = myChart.getElementAtEvent(evt);
      	if (activePoints[0]) {
      		console.log(activePoints[0]._model.label);
      		var kelas = "<?= $_GET['cat'] ?>";
      		var plant = activePoints[0]._model.label;

      		window.location.href = "http://192.168.10.49/pakopintar2/admin/detail_progress_by_dept_plant?cat="+kelas+"&plant="+plant;
      	}
  		
      },
      hover: {
      	onHover: (event, chartElement) => {
		    event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
		}
	  },
      scales: {
        xAxes: [{
          stacked: true,
          gridLines: {
            display: false,
          }
        }],
        yAxes: [{
          stacked: true,
          ticks: {
            beginAtZero: true,
          },
          type: 'linear',
        }]
      },
      responsive: true,
      maintainAspectRatio: false,
      legend: { position: 'bottom' },
    }
  });  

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

			$('.select').select2({
				theme: "bootstrap",
			});

			$('.selectpicker').selectpicker();
			
			<?php if($this->session->flashdata('success') != null ) { ?>
        swal("Success","<?php echo $this->session->flashdata('success') ?>","success");
      <?php }else if($this->session->flashdata('error') != null) { ?>
        swal("Eror","<?php echo $this->session->flashdata('error') ?>","warning");
      <?php } ?>			

		});
	</script>

</body>
</html>