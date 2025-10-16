<?php $this->load->view('admin/base/header');  ?>

<style type="text/css">
	.card-title {
		font-size: .8rem;
		font-weight: bold;
	}
	.chart-legend li span{
	    display: inline-block;
	    width: 20px;
	    height: 12px;
	    margin-right: 5px;
	}

	.chart-legend{
	  height:350px;
	  overflow:auto;
	}

	/* body {
		background-color: #f9fbfd;
	} */
</style>
<div class="main-panel" >
	<div class="container">
	
		<div class="panel-header bg-primary-gradient">
			<div class="page-inner py-5">
				<div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
					<div>
						<h2 class="text-white pb-2 fw-bold">Dashboard</h2>
						<h5 class="text-white op-7 mb-2">PAKO Pintar dashboard management</h5>
					</div>
					<div class="ml-md-auto py-2 py-md-0">
						<span class="btn btn-white btn-border btn-round mr-2"><?= $cur_date ?></span>
						<!-- <a href="#" class="btn btn-secondary btn-round">Add Customer</a> -->
					</div>
				</div>
			</div>
		</div>

		<div class="page-inner mt--5">

			<div class="row mt--2">
				<div class="col-md-12">
					<div class="card full-height">
						<div class="row">
							<div class="col-md-12">
								<div class="card-header">
									<div class="card-head-row ">
										<div class="col-md-12">
											<h3 style="text-align: center;font-weight: bold;">Kelas Dibuka</h3>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-md-4">
											<h6 style="text-align: center;"><b>Golongan 1-3</b></h6>
											<div class="chart-container">
												<canvas id="kelas_gol13" style="width: 50%; height: 50%"></canvas>
											</div>	
										</div>
										<div class="col-md-4">
											<h6 style="text-align: center;"><b>Golongan 4</b></h6>
											<div class="chart-container">
												<canvas id="kelas_gol4" style="width: 50%; height: 50%"></canvas>
											</div>	
										</div>
										<div class="col-md-4">
											<h6 style="text-align: center;"><b>Golongan 5 Up</b></h6>
											<div class="chart-container">
												<canvas id="kelas_gol5up" style="width: 50%; height: 50%"></canvas>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row mt--2">
				<div class="col-md-12">
					<div class="card full-height">
						<div class="row">
							<div class="col-md-12">
								<div class="card-header">
									<div class="card-head-row ">
										<div class="col-md-12">
											<h3 style="text-align: center;font-weight: bold;">Enrollment</h3>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-md-4">
											<h6 style="text-align: center;"><b>Golongan 1-3</b></h6>
											<div class="chart-container">
												<canvas id="enroll_gol13" style="width: 50%; height: 50%"></canvas>
											</div>	
										</div>
										<div class="col-md-4">
											<h6 style="text-align: center;"><b>Golongan 4</b></h6>
											<div class="chart-container">
												<canvas id="enroll_gol4" style="width: 50%; height: 50%"></canvas>
											</div>	
										</div>
										<div class="col-md-4">
											<h6 style="text-align: center;"><b>Golongan 5 Up</b></h6>
											<div class="chart-container">
												<canvas id="enroll_gol5up" style="width: 50%; height: 50%"></canvas>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row mt--2">
				<div class="col-md-12">
					<div class="card full-height">
						<div class="row">
							<div class="col-md-12">
								<div class="card-header">
									<div class="card-head-row ">
										<div class="col-md-12">
											<h3 style="text-align: center;font-weight: bold;">Nilai & Feedback</h3>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-md-6">
											<h6 style="text-align: center;"><b>Resume Nilai by Kategori</b></h6>
											<div class="chart-container">
												<canvas id="resume_nilai_kategori" style="width: 50%; height: 50%"></canvas>
											</div>	
										</div>
										<div class="col-md-6">
											<h6 style="text-align: center;"><b>Resume Feedback by Kategori</b></h6>
											<div class="chart-container">
												<canvas id="resume_feedback_kategori" style="width: 50%; height: 50%"></canvas>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="row mt--2">
				<div class="col-md-12">
					<div class="card full-height">
						<div class="row">
							<div class="col-md-12">
								<div class="card-header">
									<div class="card-head-row ">
										<div class="col-md-12">
											<h3 style="text-align: center;font-weight: bold;">Basic Mentality</h3>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-md-4">
											<h6 style="text-align: center;"><b>Progress Kelas</b></h6>
											<div class="chart-container" style="height: 300px;">
												<canvas id="basic_mentality_progress"></canvas>
											</div>	
										</div>
										<div class="col-md-5">
											<h6 style="text-align: center;"><b>Persebaran Data Enroll Kelas</b></h6>
											<div class="chart-container">
												<canvas id="progress_basic_mentality" style="width: 100%; height: 50%"></canvas>
											</div>	
										</div>
										<div class="col-md-3">
											<div id="progress_basic_mentality_legend" class="chart-legend">
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row mt--2">
				<div class="col-md-12">
					<div class="card full-height">
						<div class="row">
							<div class="col-md-12">
								<div class="card-header">
									<div class="card-head-row ">
										<div class="col-md-12">
											<h3 style="text-align: center;font-weight: bold;">Leadership</h3>
										</div>
									</div>
								</div>
								<div class="card-body">
									<div class="row">
										<div class="col-md-4">
											<h6 style="text-align: center;"><b>Progress Kelas</b></h6>
											<div class="chart-container" style="height: 300px;">
												<canvas id="leadership_progress" style="width: 700px;"></canvas>
											</div>	
										</div>
										<div class="col-md-5">
											<h6 style="text-align: center;"><b>Persebaran Data Enroll Kelas</b></h6>
											<div class="chart-container">
												<canvas id="progress_leadership" style="width: 100%; height: 50%"></canvas>
											</div>	
										</div>
										<div class="col-md-3">
											<div id="progress_leadership_legend" class="chart-legend">
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-12">
					<div class="card">
						<div class="card-header text-center">
							<h3 class="font-weight-bold">Technical Skills</h3>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-md-4">
									<h6 style="text-align: center;"><b>Progress Kelas</b></h6>
									<div class="chart-container" style="height: 300px;">
										<canvas id="techincal_skill_progress"></canvas>
									</div>	
								</div>
								<div class="col-md-5">
									<h6 style="text-align: center;"><b>Persebaran Data Enroll Kelas</b></h6>
									<div class="chart-container">
										<canvas id="progress_technical_skill" style="width: 100%; height: 50%"></canvas>
									</div>	
								</div>
								<div class="col-md-3">
									<div id="progress_technical_skill_legend" class="chart-legend">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>


		</div>
	</div>
</div>

<div class="modal fade" id="modal_donut" tabindex="-1" role="dialog" aria-labelledby="modal_donut" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modal_donut_title">Status Enrollment Per Golongan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       		<div class="chart-container">
				<canvas id="donut_chart_plant" ></canvas>
			</div>
			<input type="hidden" name="modal_donut_gol" id="modal_donut_gol">
   			<input type="hidden" name="modal_donut_enroll" id="modal_donut_enroll">
   			<input type="hidden" name="modal_donut_tahun" id="modal_donut_tahun">
      </div>
      
    </div>
  </div>
</div>


</div>
	
	<!--   Core JS Files   -->
	<?php $this->load->view('admin/base/base_js');  ?>

	<!-- PLUGIN	 -->
	<script type="text/javascript">
		
	    Chart.pluginService.register({
	      beforeDraw: function(chart) {
	        if (chart.config.options.elements.center) {
	          // Get ctx from string
	          var ctx = chart.chart.ctx;

	          // Get options from the center object in options
	          var centerConfig = chart.config.options.elements.center;
	          var fontStyle = centerConfig.fontStyle || 'Arial';
	          var txt = centerConfig.text;
	          var color = centerConfig.color || '#000';
	          var maxFontSize = centerConfig.maxFontSize || 75;
	          var sidePadding = centerConfig.sidePadding || 20;
	          var sidePaddingCalculated = (sidePadding / 100) * (chart.innerRadius * 2)
	          // Start with a base font of 30px
	          ctx.font = "30px " + fontStyle;

	          // Get the width of the string and also the width of the element minus 10 to give it 5px side padding
	          var stringWidth = ctx.measureText(txt).width;
	          var elementWidth = (chart.innerRadius * 2) - sidePaddingCalculated;

	          // Find out how much the font can grow in width.
	          var widthRatio = elementWidth / stringWidth;
	          var newFontSize = Math.floor(30 * widthRatio);
	          var elementHeight = (chart.innerRadius * 2);

	          // Pick a new font size so it will not be larger than the height of label.
	          var fontSizeToUse = Math.min(newFontSize, elementHeight, maxFontSize);
	          var minFontSize = centerConfig.minFontSize;
	          var lineHeight = centerConfig.lineHeight || 25;
	          var wrapText = false;

	          if (minFontSize === undefined) {
	            minFontSize = 20;
	          }

	          if (minFontSize && fontSizeToUse < minFontSize) {
	            fontSizeToUse = minFontSize;
	            wrapText = true;
	          }

	          // Set font settings to draw it correctly.
	          ctx.textAlign = 'center';
	          ctx.textBaseline = 'middle';
	          var centerX = ((chart.chartArea.left + chart.chartArea.right) / 2);
	          var centerY = ((chart.chartArea.top + chart.chartArea.bottom) / 2);
	          ctx.font = fontSizeToUse + "px " + fontStyle;
	          ctx.fillStyle = color;

	          if (!wrapText) {
	            ctx.fillText(txt, centerX, centerY);
	            return;
	          }

	          var words = txt.split(' ');
	          var line = '';
	          var lines = [];

	          // Break words up into multiple lines if necessary
	          for (var n = 0; n < words.length; n++) {
	            var testLine = line + words[n] + ' ';
	            var metrics = ctx.measureText(testLine);
	            var testWidth = metrics.width;
	            if (testWidth > elementWidth && n > 0) {
	              lines.push(line);
	              line = words[n] + ' ';
	            } else {
	              line = testLine;
	            }
	          }

	          // Move the center up depending on line height and number of lines
	          centerY -= (lines.length / 2) * lineHeight;

	          for (var n = 0; n < lines.length; n++) {
	            ctx.fillText(lines[n], centerX, centerY);
	            centerY += lineHeight;
	          }
	          //Draw text in center
	          ctx.fillText(line, centerX, centerY);
	        }
	      }
	    });
	

		var doughnutCharta = document.getElementById('progress_basic_mentality').getContext('2d');
		var myDoughnutCharta = new Chart(doughnutCharta, {
			type: 'doughnut',
			data: {
				datasets: [{
					data: [<?=implode(",", $data_nilai_bm_val[1])?>],
					backgroundColor: [<?=implode(",", $data_nilai_bm_col[1])?>]
				}],

				labels: [
				<?=implode(",", $data_nilai_bm_label[1])?>
				]
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend: {
			        display: false,
			        position: 'right',
			        onClick: null
			    },
				pieceLabel: {
					render: 'percentage',
					fontColor: 'white',
					fontSize: 14,
				},
				layout: { 
					padding: {
						left: 20,
						right: 20,
						top: 20,
						bottom: 20
					}
				},
				elements: {
			      center: {			        
			        text: '',
			        color: '#2c3e50', // Default is #000000
			        fontStyle: 'Arial', // Default is Arial
			        sidePadding: 20, // Default is 20 (as a percentage)
			        minFontSize: 12, // Default is 20 (in px), set to false and text will not wrap.
			        lineHeight: 25 // Default is 25 (in px), used for when text wraps
			      }
			    },
			    onHover: (event, chartElement) => {
				    event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
				},
			    onClick: function(event,array){

		        	// window.location = "<?= base_url('admin/persebaran_mp_by_plant/') ?>" + array[1]._model.label;
		        	var obj_click = array[0]._model.label;
		        	if (obj_click == "Sudah Enroll") {
		        		$('#modal_donut_sudah_enroll').modal('show');
		        	}
		        	// console.log(array[1]._model.label);
		      }

			}
		});
		document.getElementById('progress_basic_mentality_legend').innerHTML = myDoughnutCharta.generateLegend();

		var doughnutCharta = document.getElementById('progress_leadership').getContext('2d');
		var myDoughnutCharta = new Chart(doughnutCharta, {
			type: 'doughnut',
			data: {
				datasets: [{
					data: [<?=implode(",", $data_nilai_bm_val[2])?>],
					backgroundColor: [<?=implode(",", $data_nilai_bm_col[2])?>]
				}],

				labels: [
				<?=implode(",", $data_nilai_bm_label[2])?>
				]
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend: {
			        display: false,
			        position: 'right',
			        onClick: null
			    },
				pieceLabel: {
					render: 'percentage',
					fontColor: 'white',
					fontSize: 14,
				},
				layout: { 
					padding: {
						left: 20,
						right: 20,
						top: 20,
						bottom: 20
					}
				},
				elements: {
			      center: {			        
			        text: '',
			        color: '#2c3e50', // Default is #000000
			        fontStyle: 'Arial', // Default is Arial
			        sidePadding: 20, // Default is 20 (as a percentage)
			        minFontSize: 12, // Default is 20 (in px), set to false and text will not wrap.
			        lineHeight: 25 // Default is 25 (in px), used for when text wraps
			      }
			    },
			    onHover: (event, chartElement) => {
				    event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
				},
			    onClick: function(event,array){

		        	// window.location = "<?= base_url('admin/persebaran_mp_by_plant/') ?>" + array[1]._model.label;
		        	var obj_click = array[0]._model.label;
		        	if (obj_click == "Sudah Enroll") {
		        		$('#modal_donut_sudah_enroll').modal('show');
		        	}
		        	// console.log(array[1]._model.label);
		      }

			}
		});
		document.getElementById('progress_leadership_legend').innerHTML = myDoughnutCharta.generateLegend();

		var doughnutCharta = document.getElementById('progress_technical_skill').getContext('2d');
		var myDoughnutCharta = new Chart(doughnutCharta, {
			type: 'doughnut',
			data: {
				datasets: [{
					data: [<?=implode(",", $data_nilai_bm_val[3])?>],
					backgroundColor: [<?=implode(",", $data_nilai_bm_col[3])?>]
				}],

				labels: [
				<?=implode(",", $data_nilai_bm_label[3])?>
				]
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				// legend : {
				// 	position: 'right'
				// },
				legend: {
			        display: false,
			        position: 'right',
			        onClick: null
			    },
				pieceLabel: {
					render: 'percentage',
					fontColor: 'white',
					fontSize: 14,
				},
				layout: { 
					padding: {
						left: 20,
						right: 20,
						top: 20,
						bottom: 20
					}
				},
				elements: {
			      center: {			        
			        text: '',
			        color: '#2c3e50', // Default is #000000
			        fontStyle: 'Arial', // Default is Arial
			        sidePadding: 20, // Default is 20 (as a percentage)
			        minFontSize: 12, // Default is 20 (in px), set to false and text will not wrap.
			        lineHeight: 25 // Default is 25 (in px), used for when text wraps
			      }
			    },
			    onHover: (event, chartElement) => {
				    event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
				},
			    onClick: function(event,array){

		        	// window.location = "<?= base_url('admin/persebaran_mp_by_plant/') ?>" + array[1]._model.label;
		        	var obj_click = array[0]._model.label;
		        	if (obj_click == "Sudah Enroll") {
		        		$('#modal_donut_sudah_enroll').modal('show');
		        	}
		        	// console.log(array[1]._model.label);
		      }

			}
		});
		document.getElementById('progress_technical_skill_legend').innerHTML = myDoughnutCharta.generateLegend();

		var doughnutChart_perplant = document.getElementById('donut_chart_plant').getContext('2d');
		var myDoughnutChart_perplant = new Chart(doughnutChart_perplant, {
			type: 'doughnut',
			data: {
				datasets: [{
					data: [],
					backgroundColor: []
					// backgroundColor: ['#26de81','#4b7bec','#fa8231','#a55eea']
				}],
				labels: []
				// labels: ['OFFICE','INKO','PAKO 2W','PAKO 4W']
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend : {
					position: 'bottom',
					
				},
				pieceLabel: {
					render: 'percentage',
					fontColor: 'white',
					fontSize: 14,
				},
				layout: {
					padding: {
						left: 20,
						right: 20,
						top: 20,
						bottom: 20
					}
				} 

			}
		});

		var doughnutChartaa = document.getElementById('enroll_gol13').getContext('2d');
		var myDoughnutChartaa = new Chart(doughnutChartaa, {
			type: 'bar',
			data: {
				datasets: [{
					data: [<?= $enrollment_class_gol_13['data_value'] ?>],
					backgroundColor: ['#26de81','#4b7bec','#fa8231','#a55eea']
				}],

				labels: [<?= $enrollment_class_gol_13['data_label'] ?>]
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend : {
					position: 'bottom',
					display : false
				},
				pieceLabel: {
					render: 'percentage',
					fontColor: 'white',
					fontSize: 14,
				},
				layout: { 
					padding: {
						left: 20,
						right: 20,
						top: 20,
						bottom: 20
					}
				},
				elements: {
			      center: {			        
			        text: '',
			        color: '#2c3e50', // Default is #000000
			        fontStyle: 'Arial', // Default is Arial
			        sidePadding: 20, // Default is 20 (as a percentage)
			        minFontSize: 12, // Default is 20 (in px), set to false and text will not wrap.
			        lineHeight: 25 // Default is 25 (in px), used for when text wraps
			      }
			    },
			    onHover: (event, chartElement) => {
				    event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
				},
			    onClick: function(event,array){

		        	var obj_click = array[0]._model.label;
		        	var sudah_enroll = 0;
		        	if (obj_click == "Sudah Enroll") {
		        		$('#modal_donut_title').text('Data Karyawan Gol. 1 - 3 Sudah Enroll Kelas Di Setiap Plant');
		        		sudah_enroll= 1;
		        	}else{
		        		$('#modal_donut_title').text('Data Karyawan Gol. 1 - 3 Belum Enroll Kelas Di Setiap Plant');
		        	}
		        	$('#modal_donut').modal('show');
		        	console.log(array[0]._model.label);

		        	$('#modal_donut_tahun').val(<?=$year?>);
		        	$('#modal_donut_enroll').val(sudah_enroll);
		        	$('#modal_donut_gol').val(1);
		        	myDoughnutChart_perplant.data.datasets[0].data = [];
			    	myDoughnutChart_perplant.data.datasets[0].backgroundColor = [];
			    	myDoughnutChart_perplant.data.labels = [];
			        myDoughnutChart_perplant.update();
		        	$.ajax({
					    type: 'POST', //post method
					    url: '<?=base_url('admin/dashboard_2_ajax')?>', //ajaxformexample url
					    dataType: "json",
					    data:
					    {
					    	year:<?=$year?>,
					    	jenis:'enrollment',
					    	enroll:sudah_enroll,
					    	gol: 1
					    },
					    success: function (result)
					    {
					    	console.log(result);
					    	myDoughnutChart_perplant.data.datasets[0].data = result['enroll_val'];
					    	myDoughnutChart_perplant.data.datasets[0].backgroundColor = result['enroll_col'];
					    	myDoughnutChart_perplant.data.labels = result['enroll_label'];
					        myDoughnutChart_perplant.update();
					    }
					});
		      }

			}
		});

		var doughnutChartbb = document.getElementById('enroll_gol4').getContext('2d');
		var myDoughnutChartbb = new Chart(doughnutChartbb, {
			type: 'bar',
			data: {
				datasets: [{
					data: [<?= $enrollment_class_gol_4['data_value'] ?>],
					backgroundColor: ['#26de81','#4b7bec','#fa8231','#a55eea']
				}],

				labels: [<?= $enrollment_class_gol_4['data_label'] ?>]
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend : {
					position: 'bottom',
					display : false
				},
				pieceLabel: {
					render: 'percentage',
					fontColor: 'white',
					fontSize: 14,
				},
				layout: { 
					padding: {
						left: 20,
						right: 20,
						top: 20,
						bottom: 20
					}
				},
				elements: {
			      center: {
			        text: '',
			        color: '#2c3e50', // Default is #000000
			        fontStyle: 'Arial', // Default is Arial
			        sidePadding: 20, // Default is 20 (as a percentage)
			        minFontSize: 12, // Default is 20 (in px), set to false and text will not wrap.
			        lineHeight: 25 // Default is 25 (in px), used for when text wraps
			      }
			    },
			    onHover: (event, chartElement) => {
				    event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
				},
			    onClick: function(event,array){

		        	var obj_click = array[0]._model.label;
		        	var sudah_enroll = 0;
		        	if (obj_click == "Sudah Enroll") {
		        		$('#modal_donut_title').text('Data Karyawan Gol. 4 Sudah Enroll Kelas Di Setiap Plant');
		        		sudah_enroll= 1;
		        	}else{
		        		$('#modal_donut_title').text('Data Karyawan Gol. 4 Belum Enroll Kelas Di Setiap Plant');
		        	}
		        	$('#modal_donut').modal('show');
		        	console.log(array[0]._model.label);
		        	$('#modal_donut_tahun').val(<?=$year?>);
		        	$('#modal_donut_enroll').val(sudah_enroll);
		        	$('#modal_donut_gol').val(4);
		        	myDoughnutChart_perplant.data.datasets[0].data = [];
			    	myDoughnutChart_perplant.data.datasets[0].backgroundColor = [];
			    	myDoughnutChart_perplant.data.labels = [];
			        myDoughnutChart_perplant.update();
		        	$.ajax({
					    type: 'POST', //post method
					    url: '<?=base_url('admin/dashboard_2_ajax')?>', //ajaxformexample url
					    dataType: "json",
					    data:
					    {
					    	year:<?=$year?>,
					    	jenis:'enrollment',
					    	enroll:sudah_enroll,
					    	gol: 4
					    },
					    success: function (result)
					    {
					    	console.log(result);
					    	myDoughnutChart_perplant.data.datasets[0].data = result['enroll_val'];
					    	myDoughnutChart_perplant.data.datasets[0].backgroundColor = result['enroll_col'];
					    	myDoughnutChart_perplant.data.labels = result['enroll_label'];
					        myDoughnutChart_perplant.update();
					    }
					});
		      }

			}
		});

		var doughnutChartcc = document.getElementById('enroll_gol5up').getContext('2d');
		var myDoughnutChartcc = new Chart(doughnutChartcc, {
			type: 'bar',
			data: {
				datasets: [{
					data: [<?= $enrollment_class_gol_5['data_value'] ?>],
					backgroundColor: ['#26de81','#4b7bec','#fa8231','#a55eea']
				}],

				labels: [<?= $enrollment_class_gol_5['data_label'] ?>]
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend : {
					position: 'bottom',
					display: false
				},
				pieceLabel: {
					render: 'percentage',
					fontColor: 'white',
					fontSize: 14,
				},
				layout: { 
					padding: {
						left: 20,
						right: 20,
						top: 20,
						bottom: 20
					}
				},
				elements: {
			      center: {
			        text: '',
			        color: '#2c3e50', // Default is #000000
			        fontStyle: 'Arial', // Default is Arial
			        sidePadding: 20, // Default is 20 (as a percentage)
			        minFontSize: 20, // Default is 20 (in px), set to false and text will not wrap.
			        lineHeight: 25 // Default is 25 (in px), used for when text wraps
			      }
			    },
			    onHover: (event, chartElement) => {
				    event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
				},
			    onClick: function(event,array){

		        	var obj_click = array[0]._model.label;
		        	var sudah_enroll = 0;
		        	if (obj_click == "Sudah Enroll") {
		        		$('#modal_donut_title').text('Data Karyawan Gol. 5 Up Sudah Enroll Kelas Di Setiap Plant');
		        		sudah_enroll= 1;
		        	}else{
		        		$('#modal_donut_title').text('Data Karyawan Gol. 5 Up Belum Enroll Kelas Di Setiap Plant');
		        	}
		        	$('#modal_donut').modal('show');
		        	console.log(array[0]._model.label);
		        	$('#modal_donut_tahun').val(<?=$year?>);
		        	$('#modal_donut_enroll').val(sudah_enroll);
		        	$('#modal_donut_gol').val(5);
		        	myDoughnutChart_perplant.data.datasets[0].data = [];
			    	myDoughnutChart_perplant.data.datasets[0].backgroundColor = [];
			    	myDoughnutChart_perplant.data.labels = [];
			        myDoughnutChart_perplant.update();
		        	$.ajax({
					    type: 'POST', //post method
					    url: '<?=base_url('admin/dashboard_2_ajax')?>', //ajaxformexample url
					    dataType: "json",
					    data:
					    {
					    	year:<?=$year?>,
					    	jenis:'enrollment',
					    	enroll:sudah_enroll,
					    	gol: 5
					    },
					    success: function (result)
					    {
					    	console.log(result);
					    	myDoughnutChart_perplant.data.datasets[0].data = result['enroll_val'];
					    	myDoughnutChart_perplant.data.datasets[0].backgroundColor = result['enroll_col'];
					    	myDoughnutChart_perplant.data.labels = result['enroll_label'];
					        myDoughnutChart_perplant.update();
					    }
					});
		      }

			}
		});

		var barChart2aa = document.getElementById('kelas_gol13').getContext('2d');
		var myBarChart2aa = new Chart(barChart2aa, {
			type: 'bar',
			data: {
				labels: [<?= $kelas_dibuka_gol_13['data_label'] ?>],
				datasets : [
				{
					backgroundColor: ['#c44569','#f5cd79','#f19066'],
					label : 'Enrollment',
					data: [<?= $kelas_dibuka_gol_13['data_value'] ?>]
				}],
			},
			options: {
				responsive: true, 
				layout: {
			      padding: {                
			        top: 10                
			      }
			    },
				maintainAspectRatio: false,
				scales: {
						yAxes: [{
							ticks: {
								beginAtZero:true,
								display: false,				
									min: 0,
									// step:25,
							},
							gridLines: {
                display:false
            	}
						}],
						xAxes: [{
							ticks: {
									fontSize:9
							},
							gridLines: {
								display:false
            	}
						}]                         
				}, 
				legend: {
		            display: false
		        },
		        
		        // pieceLabel: {
				// 	render: 'percentage',
				// 	fontColor: 'white',
				// 	fontSize: 14,
				// },
		        onClick: function(event,array){
		        	// console.log(1+'-'+array[0]._model.label);
		        	if(array[0]._model.label=='Basic Mentality'){
		        		window.open(
						  "<?=base_url('admin/monitoring_kelas')?>"+'/1/1/'+<?=$year?>,
						  '_blank' // <- This is what makes it open in a new window.
						);
		        	}else if(array[0]._model.label=='Leadership'){
		        		window.open(
						  "<?=base_url('admin/monitoring_kelas')?>"+'/2/1/'+<?=$year?>,
						  '_blank' // <- This is what makes it open in a new window.
						);
		        	}else if(array[0]._model.label=='Technical Skill'){
		        		window.open(
						  "<?=base_url('admin/monitoring_kelas')?>"+'/3/1/'+<?=$year?>,
						  '_blank' // <- This is what makes it open in a new window.
						);
		        	}
		        },
		        hover: {
			      "animationDuration": 1
			    },
		        animation: {
	                duration : 1,
	                onComplete : function() {
	                    var chartInstance = this.chart,
	                    ctx = chartInstance.ctx;

	                    ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, Chart.defaults.global.defaultFontStyle, Chart.defaults.global.defaultFontFamily);
	                    ctx.textAlign = 'center';
	                    ctx.textBaseline = 'bottom';

	                    this.data.datasets.forEach(function(dataset, i) {
	                        var meta = chartInstance.controller.getDatasetMeta(i);
	                        meta.data.forEach(function(bar, index) {
	                        	
	                            if (dataset.data[index] > 0 && dataset.label == 'Enrollment') {
	                                var data = dataset.data[index] + '';
	                                ctx.fillText(data, bar._model.x, bar._model.y);
	                            }
	                        });
	                    });
	                }
	            },
	            tooltips: {
			      "enabled": true,
			      // mode: 'label',
			      callbacks: {
		            label: function(tooltipItem, data) {

		            	var idx = tooltipItem.index;

		            	var tooltip_msg = [data.datasets[0].label +  " : " + data.datasets[0].data[idx]];
		            	

		              	// console.log(data.datasets[0].data[idx]);
		                return tooltip_msg ;

		            }
			      }
			    }
			}
		});
	
		var barChart2bb = document.getElementById('kelas_gol4').getContext('2d');
		var myBarChart2bb = new Chart(barChart2bb, {
			type: 'bar',
			data: {
				labels: [<?= $kelas_dibuka_gol_4['data_label'] ?>],
				datasets : [
				{
					backgroundColor: ['#c44569','#f5cd79','#f19066'],
					label : 'Enrollment',
					data: [<?= $kelas_dibuka_gol_4['data_value'] ?>]
				}],
			},
			options: {
				responsive: true, 
				layout: {
			      padding: {                
			        top: 10                
			      }
			    },
				maintainAspectRatio: false,
				scales: {
						yAxes: [{
							ticks: {
								beginAtZero:true,
								display: false,				
									min: 0,
									// step:25,
							},
							gridLines: {
                display:false
            	}
						}],
						xAxes: [{
							ticks: {
									fontSize:9
							},
							gridLines: {
								display:false
            	}
						}]                         
				}, 
				legend: {
		            display: false
		        },
		        
		  //       pieceLabel: {
				// 	render: 'percentage',
				// 	fontColor: 'white',
				// 	fontSize: 14,
				// },
		        onClick: function(event,array){
		        	if(array[0]._model.label=='Basic Mentality'){
		        		window.open(
						  "<?=base_url('admin/monitoring_kelas')?>"+'/1/4/'+<?=$year?>,
						  '_blank' // <- This is what makes it open in a new window.
						);
		        	}else if(array[0]._model.label=='Leadership'){
		        		window.open(
						  "<?=base_url('admin/monitoring_kelas')?>"+'/2/4/'+<?=$year?>,
						  '_blank' // <- This is what makes it open in a new window.
						);
		        	}else if(array[0]._model.label=='Technical Skill'){
		        		window.open(
						  "<?=base_url('admin/monitoring_kelas')?>"+'/3/4/'+<?=$year?>,
						  '_blank' // <- This is what makes it open in a new window.
						);
		        	}
		        },
		        hover: {
			      "animationDuration": 1
			    },
		        animation: {
	                duration : 1,
	                onComplete : function() {
	                    var chartInstance = this.chart,
	                    ctx = chartInstance.ctx;

	                    ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, Chart.defaults.global.defaultFontStyle, Chart.defaults.global.defaultFontFamily);
	                    ctx.textAlign = 'center';
	                    ctx.textBaseline = 'bottom';

	                    this.data.datasets.forEach(function(dataset, i) {
	                        var meta = chartInstance.controller.getDatasetMeta(i);
	                        meta.data.forEach(function(bar, index) {
	                        	
	                            if (dataset.data[index] > 0 && dataset.label == 'Enrollment') {
	                                var data = dataset.data[index] + '';
	                                ctx.fillText(data, bar._model.x, bar._model.y);
	                            }
	                        });
	                    });
	                }
	            },
	            tooltips: {
			      "enabled": true,
			      // mode: 'label',
			      callbacks: {
		            label: function(tooltipItem, data) {

		            	var idx = tooltipItem.index;

		            	var tooltip_msg = [data.datasets[0].label +  " : " + data.datasets[0].data[idx]];
		            	

		              	// console.log(data.datasets[0].data[idx]);
		                return tooltip_msg ;

		            }
			      }
			    }
			}
		});

		var barChart2cc = document.getElementById('kelas_gol5up').getContext('2d');
		var myBarChart2cc = new Chart(barChart2cc, {
			type: 'bar',
			data: {
				labels: [<?= $kelas_dibuka_gol_5['data_label'] ?>],
				datasets : [
				{
					backgroundColor: ['#c44569','#f5cd79','#f19066'],
					label : 'Enrollment',
					data: [<?= $kelas_dibuka_gol_5['data_value'] ?>]
				}],
			},
			options: {
				responsive: true, 
				layout: {
			      padding: {                
			        top: 10                
			      }
			    },
				maintainAspectRatio: false,
				scales: {
						yAxes: [{
							ticks: {
								beginAtZero:true,
								display: false,				
									min: 0,
									// step:25,
							},
							gridLines: {
                display:false
            	}
						}],
						xAxes: [{
							ticks: {
									fontSize:9
							},
							gridLines: {
								display:false
            	}
						}]                         
				}, 
				legend: {
		            display: false
		        },
		        
		  //       pieceLabel: {
				// 	render: 'percentage',
				// 	fontColor: 'white',
				// 	fontSize: 14,
				// },
		        onClick: function(event,array){
		        	if(array[0]._model.label=='Basic Mentality'){
		        		window.open(
						  "<?=base_url('admin/monitoring_kelas')?>"+'/1/5/'+<?=$year?>,
						  '_blank' // <- This is what makes it open in a new window.
						);
		        	}else if(array[0]._model.label=='Leadership'){
		        		window.open(
						  "<?=base_url('admin/monitoring_kelas')?>"+'/2/5/'+<?=$year?>,
						  '_blank' // <- This is what makes it open in a new window.
						);
		        	}else if(array[0]._model.label=='Technical Skill'){
		        		window.open(
						  "<?=base_url('admin/monitoring_kelas')?>"+'/3/5/'+<?=$year?>,
						  '_blank' // <- This is what makes it open in a new window.
						);
		        	}
		        },
		        hover: {
			      "animationDuration": 1
			    },
		        animation: {
	                duration : 1,
	                onComplete : function() {
	                    var chartInstance = this.chart,
	                    ctx = chartInstance.ctx;

	                    ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, Chart.defaults.global.defaultFontStyle, Chart.defaults.global.defaultFontFamily);
	                    ctx.textAlign = 'center';
	                    ctx.textBaseline = 'bottom';

	                    this.data.datasets.forEach(function(dataset, i) {
	                        var meta = chartInstance.controller.getDatasetMeta(i);
	                        meta.data.forEach(function(bar, index) {
	                        	
	                            if (dataset.data[index] > 0 && dataset.label == 'Enrollment') {
	                                var data = dataset.data[index] + '';
	                                ctx.fillText(data, bar._model.x, bar._model.y);
	                            }
	                        });
	                    });
	                }
	            },
	            tooltips: {
			      "enabled": true,
			      // mode: 'label',
			      callbacks: {
		            label: function(tooltipItem, data) {

		            	var idx = tooltipItem.index;

		            	var tooltip_msg = [data.datasets[0].label +  " : " + data.datasets[0].data[idx]];
		            	

		              	// console.log(data.datasets[0].data[idx]);
		                return tooltip_msg ;

		            }
			      }
			    }
			}
		});

		$.ajax({
		    type: 'POST', //post method
		    url: '<?=base_url('admin/dashboard_2_ajax')?>', //ajaxformexample url
		    dataType: "json",
		    data:
		    {
		    	year:<?=$year?>,
		    	jenis:'dash'
		    },
		    success: function (result)
		    {
		    	console.log(result['data_kelas_dibuka1']);
		    	myDoughnutChartaa.data.datasets[0].data = result['enrollment'][1];
		    	myDoughnutChartaa.options.elements.center.text = (parseInt(result['enrollment'][1][0])+parseInt(result['enrollment'][1][1]));
		        myDoughnutChartaa.update();

		        myDoughnutChartbb.data.datasets[0].data = result['enrollment'][4];
		    	myDoughnutChartbb.options.elements.center.text = (parseInt(result['enrollment'][4][0])+parseInt(result['enrollment'][4][1]));
		        myDoughnutChartbb.update();

		        myDoughnutChartcc.data.datasets[0].data = result['enrollment'][5];
		    	myDoughnutChartcc.options.elements.center.text = (parseInt(result['enrollment'][5][0])+parseInt(result['enrollment'][5][1]));
		        myDoughnutChartcc.update();

		        myBarChart2aa.data.datasets[0].data = result['data_kelas_dibuka1'];
		        myBarChart2aa.update();
		        myBarChart2bb.data.datasets[0].data = result['data_kelas_dibuka4'];
		        myBarChart2bb.update();
		        myBarChart2cc.data.datasets[0].data = result['data_kelas_dibuka5'];
		        myBarChart2cc.update();
		    }
		});

		var barChart2a = document.getElementById('resume_nilai_kategori').getContext('2d');
		var myBarChart2a = new Chart(barChart2a, {
			type: 'bar',
			 data: {
			    datasets: [
			    {
		          label: 'Min Score',
		          borderColor: ['#c44569'],
		          fill: false,
		          data: [<?=$data_nilai[1]['min_score']?>,<?=$data_nilai[2]['min_score']?>,<?=$data_nilai[3]['min_score']?>],

		          // Changes this dataset to become a line
		          type: 'line'
		        },
		        {
		          label: 'Pretest',
		          backgroundColor: ['#f19066','#f19066','#f19066'],
		          data: [<?=$data_nilai[1]['pretest']?>,<?=$data_nilai[2]['pretest']?>,<?=$data_nilai[3]['pretest']?>]
		        },
			    {
		          label: 'Posttest',
		          backgroundColor: ['#f5cd79','#f5cd79','#f5cd79'],
		          data: [<?=$data_nilai[1]['posttest']?>,<?=$data_nilai[2]['posttest']?>,<?=$data_nilai[3]['posttest']?>]
		        }],
			    labels: ['Basic Mentality', 'Leadership', 'Technical Skill']
			},
			options: {
				responsive: true, 
				layout: {
			      padding: {                
			        top: 10                
			      }
			    },
				maintainAspectRatio: false,
				scales: {
						yAxes: [{
							ticks: {
								beginAtZero:true,
								display: false,				
									min: 0,
									// step:25,
							},
							gridLines: {
                display:false
            	}
						}],
						xAxes: [{
							ticks: {
									fontSize:9
							},
							gridLines: {
								display:false
            	}
						}]                         
				}, 
				legend: {
		            display: false
		        },
		        onClick: function(event,array){
		        	console.log(array[0]._model.label);
		        },
		        hover: {
			      "animationDuration": 1
			    },
		        animation: {
	                duration : 1,
	                onComplete : function() {
	                    var chartInstance = this.chart,
	                    ctx = chartInstance.ctx;

	                    ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, Chart.defaults.global.defaultFontStyle, Chart.defaults.global.defaultFontFamily);
	                    ctx.textAlign = 'center';
	                    ctx.textBaseline = 'bottom';

	                    this.data.datasets.forEach(function(dataset, i) {
	                        var meta = chartInstance.controller.getDatasetMeta(i);
	                        meta.data.forEach(function(bar, index) {
	                        	
	                            if (dataset.data[index] > 0 && dataset.label == 'Enrollment') {
	                                var data = dataset.data[index] + '';
	                                ctx.fillText(data, bar._model.x, bar._model.y);
	                            }
	                        });
	                    });
	                }
	            },
	            tooltips: {
			      "enabled": true,
			      // mode: 'label',
			      callbacks: {
		            label: function(tooltipItem, data) {

		            	var idx = tooltipItem.index;

		            	var tooltip_msg = [data.datasets[0].label +  " : " + data.datasets[0].data[idx]];
		            	

		              	// console.log(data.datasets[0].data[idx]);
		                return tooltip_msg ;

		            }
			      }
			    }
			}
		});

		var barChart2a = document.getElementById('resume_feedback_kategori').getContext('2d');
		var myBarChart2a = new Chart(barChart2a, {
			type: 'bar',
			 data: {
			    datasets: [
			    {
		          label: 'Min Score',
		          data: [3.5,3.5,3.5],		          
		          borderColor: ['#c44569'],
		          fill: false,

		          // Changes this dataset to become a line
		          type: 'line'
		        },
			    {
		          label: 'Actual Score',
		          backgroundColor: ['#1d7af3','#f5cd79','#f19066'],
		          data: [<?=$data_feedback['MATERI']?>,<?=$data_feedback['MEDIA']?>,<?=$data_feedback['TRAINER']?>]
		        }],
			    labels: ['Materi', 'Media', 'Trainer']
			},
			options: {
				responsive: true, 
				layout: {
			      padding: {                
			        top: 10                
			      }
			    },
				maintainAspectRatio: false,
				scales: {
						yAxes: [{
							ticks: {
								beginAtZero:true,
								display: false,				
									min: 0,
									// step:25,
							},
							gridLines: {
                display:false
            	}
						}],
						xAxes: [{
							ticks: {
									fontSize:9
							},
							gridLines: {
								display:false
            	}
						}]                         
				}, 
				legend: {
		            display: false
		        },
		        onClick: function(event,array){
		        	console.log(array[0]._model.label);
		        },
		        hover: {
			      "animationDuration": 1
			    },
		        animation: {
	                duration : 1,
	                onComplete : function() {
	                    var chartInstance = this.chart,
	                    ctx = chartInstance.ctx;

	                    ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, Chart.defaults.global.defaultFontStyle, Chart.defaults.global.defaultFontFamily);
	                    ctx.textAlign = 'center';
	                    ctx.textBaseline = 'bottom';

	                    this.data.datasets.forEach(function(dataset, i) {
	                        var meta = chartInstance.controller.getDatasetMeta(i);
	                        meta.data.forEach(function(bar, index) {
	                        	
	                            if (dataset.data[index] > 0 && dataset.label == 'Enrollment') {
	                                var data = dataset.data[index] + '';
	                                ctx.fillText(data, bar._model.x, bar._model.y);
	                            }
	                        });
	                    });
	                }
	            },
	            tooltips: {
			      "enabled": true,
			      // mode: 'label',
			      callbacks: {
		            label: function(tooltipItem, data) {

		            	var idx = tooltipItem.index;

		            	var tooltip_msg = [data.datasets[0].label +  " : " + data.datasets[0].data[idx]];
		            	

		              	// console.log(data.datasets[0].data[idx]);
		                return tooltip_msg ;

		            }
			      }
			    }
			}
		});

		var barChart2c = document.getElementById('basic_mentality_progress').getContext('2d');
		var chart = new Chart(barChart2c, {
		   type: 'bar',
		   data: {
		      labels: ['Progress Kelas'], 
		      datasets: [

		      <?php for($i=0;$i<count($data_nilai_bm_stacked_val);$i++){ ?>
		      {
		         label: ['<?=$data_nilai_bm_stacked_label[$i]?>'],
		         data: [<?=$data_nilai_bm_stacked_val[$i]?>],
		         backgroundColor: <?=$data_nilai_bm_stacked_col[$i]?>
		      },
		      <?php } ?>
		      ]
		   },
		   options: {
		      responsive: true, 
		      maintainAspectRatio: false,
		      legend: {
		      	display:true	,
		        position: 'right' // place legend on the right side of chart
		      },
		      scales: {
		         xAxes: [{
		            stacked: true // this should be set to make the bars stacked
		         }],
		         yAxes: [{
		            stacked: true // this also..
		         }]
		      }
		   }
		});
		var barChart2c = document.getElementById('leadership_progress').getContext('2d');
		var chart = new Chart(barChart2c, {
		   type: 'bar',
		   data: {
		      labels: ['Progress Kelas'], 
		      datasets: [

		      <?php  
		      	for($i=0;$i<count($data_nilai_ld_stacked_val);$i++){
		      ?>
		      {
		         label: ['<?=$data_nilai_bm_stacked_label[$i]?>'],
		         data: [<?=$data_nilai_ld_stacked_val[$i]?>],
		         backgroundColor: <?=$data_nilai_ld_stacked_col[$i]?>
		      },
		      <?php
		      	}
		      ?>
		      ]
		   },
		   options: {
		      responsive: true, 
		      maintainAspectRatio: false,
		      legend: {
		      	display:true,
		        position: 'right' // place legend on the right side of chart
		      },
		      scales: {
		         xAxes: [{
		            stacked: true // this should be set to make the bars stacked
		         }],
		         yAxes: [{
		            stacked: true // this also..
		         }]
		      }
		   }
		});
		
		var barChart2c = document.getElementById('techincal_skill_progress').getContext('2d');
		var chart = new Chart(barChart2c, {
		   type: 'bar',
		   data: {
		      labels: ['Progress Kelas'], 
		      datasets: [

		      <?php  
		      	for($i=0;$i<count($data_nilai_ts_stacked_val);$i++){
		      ?>
		      {
		         label: ['<?=$data_nilai_bm_stacked_label[$i]?>'],
		         data: [<?=$data_nilai_ts_stacked_val[$i]?>],
		         backgroundColor: <?=$data_nilai_ts_stacked_col[$i]?>
		      },
		      <?php
		      	}
		      ?>
		      ]
		   },
		   options: {
		      responsive: true, 
		      maintainAspectRatio: false,
		      legend: {
		      	display:true,
		        position: 'right' // place legend on the right side of chart
		      },
		      scales: {
		         xAxes: [{
		            stacked: true // this should be set to make the bars stacked
		         }],
		         yAxes: [{
		         	suggestedMax:100,
		            stacked: true // this also..
		         }]
		      }
		   }
		});
	</script>

</body>
</html>