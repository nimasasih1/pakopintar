<?php $this->load->view('admin/base/header');  ?>

<style type="text/css">
	.card-title {
		font-size: .8rem;
		font-weight: bold;
	}
</style>

<div class="main-panel" style="background-color: #f9fbfd;">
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

			
			<!-- <div class="row">
				<div class="col-sm-4 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-3">
									<div class="icon-big text-center">
										<i class="flaticon-users"></i>
									</div>
								</div>
								<div class="col-9 col-stats">
									<div class="numbers">
										<p class="card-category">Total Man Power</p>
										<h4 class="card-title">931</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-4 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body ">
							<div class="row">
								<div class="col-5">
									<div class="icon-big text-center">
										<i class="flaticon-network text-success"></i>
									</div>
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Hours / Man Power</p>
										<h4 class="card-title">106.93</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-sm-4 col-md-4">
					<div class="card card-stats card-round">
						<div class="card-body">
							<div class="row">
								<div class="col-5">
									<div class="icon-big text-center">
										<i class="flaticon-idea text-primary"></i>
									</div>
								</div>
								<div class="col-7 col-stats">
									<div class="numbers">
										<p class="card-category">Investmen / MP</p>
										<h4 class="card-title">8,698,321</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div> -->

			<div class="row mt--2">
				
				<div class="col-md-6">
					<div class="card full-height">
						
						<div class="card-header">
							<div class="card-head-row ">
								<div class="h3 font-weight-bold">General Enrollment</div>
							</div>
						</div>
						<div class="card-body">
							<div class="chart-container">
								<canvas id="doughnutChart" style="width: 50%; height: 50%"></canvas>
							</div>
						</div>
					
					</div>
				</div>

				<div class="col-md-6">
					<div class="card full-height">
						
						<div class="card-header">
							<div class="card-head-row ">
								<div class="h3 font-weight-bold">Persebaran Enroll MP Keseluruhan</div>
							</div>
						</div>
						<div class="card-body">
							<div class="chart-container">
								<canvas id="barChart" style="width: 50%; height: 50%"></canvas>
							</div>
						</div>
					
					</div>
				</div>

					
				<div class="col-md-6">
					<div class="card full-height">
						
						<div class="card-header">
							<div class="card-head-row ">
								<div class="h3 font-weight-bold">Enrollment Perkategori</div>
							</div>
						</div>
						<div class="card-body">
							<div class="chart-container">
								<canvas id="barPerKategori" style="width: 50%; height: 50%"></canvas>
							</div>
						</div>
					
					</div>
				</div>


				<div class="col-md-6">
					<div class="card full-height">
						
						<div class="card-header">
							<div class="card-head-row ">
								<div class="h3 font-weight-bold">Resume Nilai General by Kategori </div>
							</div>
						</div>
						<div class="card-body">
							<div class="chart-container">
								<canvas id="resume_nilai_general" style="width: 50%; height: 50%"></canvas>
							</div>
						</div>
					
					</div>
				</div>


				<div class="col-md-6">
					<div class="card full-height">
						
						<div class="card-header">
							<div class="card-head-row ">
								<div class="h3 font-weight-bold">Feedback General</div>
							</div>
						</div>
						<div class="card-body">
							<div class="chart-container">
								<canvas id="feedback_general" style="width: 50%; height: 50%"></canvas>
							</div>
						</div>
					
					</div>
				</div>


				<div class="col-md-6">
					<div class="card full-height">
						
						<div class="card-header">
							<div class="card-head-row ">
								<div class="h3 font-weight-bold">Trainer Favorit</div>
							</div>
						</div>
						<div class="card-body">
							<div class="card-list">
								<?php foreach ($fav_trainer as $key => $value) { ?>
									<div class="item-list">
										<div class="avatar">
											<img src="<?= base_url('uploads/') . $value['avatar'] ?>" alt="..." class="avatar-img rounded-circle">
										</div>
										<div class="info-user ml-3">
											<div class="username"><?= $value['display_name'] ?></div>
											<div class="status"><b><?= $value['qty_kelas'] ?></b> kelas, <b><?= $value['qty_enroll'] ?></b> enroll</div>
										</div>
										
										<?php if ($key == 0) { ?>
											<div class="fa-2x">
												<i class="fas fa-crown" style="color: #3498db;"></i>
											</div>
										<?php } ?>
									</div>
								<?php } ?>
							</div>
						</div>
					
					</div>
				</div>

			</div>

			<div class="row">
				<div class="col-md-12">
					<div class="card full-height">
						
						<div class="card-header text-center">
							<div class="card-head-row ">
								<div class="card-title text-center w-100">Data Training Basic Mentality</div>
							</div>
						</div> 
						<div class="card-body">
							<div class="row">
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										<a href="#" data-toggle="modal" data-target="#modal_progress">Progress</a>
									</div>
									<div class="chart-container">
										<canvas id="progress_basic_mentality" style="width: 100%; height: 50%"></canvas>
									</div>
								</div>
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										Enrollment Per Kompetensi
									</div>
									<div class="chart-container">
										<canvas id="enrollment_basic_mentality" style="width: 50%; height: 50%"></canvas>
									</div>
								</div>
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										Nilai
									</div>
									<div class="chart-container">
										<canvas id="nilai_basic_mentality" style="width: 50%; height: 50%"></canvas>
									</div>
								</div>
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										Feedback
									</div>
									<div class="chart-container">
										<canvas id="feedback_basic_mentality" style="width: 50%; height: 50%"></canvas>
									</div>
								</div>
							</div>
						</div>
					
					</div>
				</div>
			</div>


			<div class="row">
				<div class="col-md-12">
					<div class="card full-height">
						
						<div class="card-header text-center">
							<div class="card-head-row ">
								<div class="card-title text-center w-100">Data Training Leadership</div>
							</div>
						</div> 
						<div class="card-body">
							<div class="row">
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										<a href="#" data-toggle="modal" data-target="#modal_progress_leadership">Progress</a>
									</div>
									<div class="chart-container">
										<canvas id="progress_leadership" style="width: 100%; height: 50%"></canvas>
									</div>
								</div>
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										Enrollment Per Kompetensi
									</div>
									<div class="chart-container">
										<canvas id="enrollment_leadership" style="width: 50%; height: 50%"></canvas>
									</div>
								</div>
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										Nilai
									</div>
									<div class="chart-container">
										<canvas id="nilai_leadership" style="width: 50%; height: 50%"></canvas>
									</div>
								</div>
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										Feedback
									</div>
									<div class="chart-container">
										<canvas id="feedback_leadership" style="width: 50%; height: 50%"></canvas>
									</div>
								</div>
							</div>
						</div>
					
					</div>
				</div>
			</div>


			<div class="row">
				<div class="col-md-12">
					<div class="card full-height">
						
						<div class="card-header text-center">
							<div class="card-head-row ">
								<div class="card-title text-center w-100">Data Training Technical Skill</div>
							</div>
						</div> 
						<div class="card-body">
							<div class="row">
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										<a href="#" data-toggle="modal" data-target="#modal_progress_technical_skill">Progress</a>
									</div>
									<div class="chart-container">
										<canvas id="progress_technical_skill" style="width: 100%; height: 50%"></canvas>
									</div>
								</div>
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										Enrollment Per Kompetensi
									</div>
									<div class="chart-container">
										<canvas id="enrollment_technical_skill" style="width: 50%; height: 50%"></canvas>
									</div>
								</div>
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										Nilai
									</div>
									<div class="chart-container">
										<canvas id="nilai_technical_skill" style="width: 50%; height: 50%"></canvas>
									</div>
								</div>
								<div class="col-md-3">
									<div class="card-title fw-mediumbold">
										Feedback
									</div>
									<div class="chart-container">
										<canvas id="feedback_technical_skill" style="width: 50%; height: 50%"></canvas>
									</div>
								</div>
							</div>
						</div>
					
					</div>
				</div>
			</div>


		</div>

		
		

	</div>
</div>






<!-- MODAL SECTION -->
<div class="modal fade" id="modal_donut_sudah_enroll" tabindex="-1" role="dialog" aria-labelledby="modal_donut_sudah_enroll" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Sudah Enroll</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
       		<div class="chart-container">
				<canvas id="donutchart_perplant" ></canvas>
			</div>
      </div>
      
    </div>
  </div>
</div>

<!-- MODAL SECTION -->
<div class="modal fade" id="modal_progress" tabindex="-1" role="dialog" aria-labelledby="modal_progress" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">PROGRESS</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<div class="chart-container">
				<canvas id="donutchart_enrolled1" ></canvas>
			</div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modal_progress_leadership" tabindex="-1" role="dialog" aria-labelledby="modal_progress_leadership" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">PROGRESS</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<div class="chart-container">
				<canvas id="donutchart_enrolled2"></canvas>
			</div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modal_progress_technical_skill" tabindex="-1" role="dialog" aria-labelledby="modal_progress_technical_skill" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">PROGRESS</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<div class="chart-container">
				<canvas id="donutchart_enrolled3" ></canvas>
			</div>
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



	</script>

	<script type="text/javascript">

		var doughnutChart = document.getElementById('doughnutChart').getContext('2d');
		var myDoughnutChart = new Chart(doughnutChart, {
			type: 'doughnut',
			data: {
				datasets: [{
					data: [<?= $general_enrollment['sudah_enroll'] . ',' . $general_enrollment['belum_enroll']  ?>],
					backgroundColor: ['#1d7af3','#f3545d']
				}],

				labels: [
				'Sudah Enroll',
				'Belum Enroll'
				]
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend : {
					position: 'bottom'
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
			        text: '<?= $general_enrollment['total'] ?>',
			        color: '#2c3e50', // Default is #000000
			        fontStyle: 'Arial', // Default is Arial
			        sidePadding: 20, // Default is 20 (as a percentage)
			        minFontSize: 25, // Default is 20 (in px), set to false and text will not wrap.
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

		



		var data_percent_actual_arr = [<?= implode(",", $persebaran_mp_per_plant['enroll_percent_actual_arr']) ?>];
		var data_qty_actual_arr = [<?= implode(",", $enrollment_tiap_plant['sudah_enroll']) ?>];

		var barChart = document.getElementById('barChart').getContext('2d');
		var myBarChart = new Chart(barChart, {
			type: 'bar',
			data: {
				labels: [<?= "'" . implode("','", $enrollment_tiap_plant['plant']) . "'" ?>],
				datasets : [
					{
					backgroundColor: ['#00a8ff','#9c88ff','#fbc531','#4cd137'],
					// borderColor: 'rgb(23, 125, 255)',
					label : 'actual',
					data: [<?= implode(",", $enrollment_tiap_plant['prosentase']) ?>]
				}

				
				],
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
									max: 100,
									step:25,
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
		        tooltips: {
			      "enabled": true,
			      // mode: 'label',
			      callbacks: {
		            label: function(tooltipItem, data) {

		            	var idx = tooltipItem.index;

		            	var tooltip_msg = [data.datasets[0].label +  " : " + data.datasets[0].data[idx] + '%' + ' (' + 0 +')'];
		            	tooltip_msg.push(data.datasets[1].label +  " : " + data.datasets[1].data[idx] + '%' + ' (' + data_qty_actual_arr[idx] +')');

		              	// console.log(tooltipItem);
		                return tooltip_msg ;

		            }
			      }
			    },
		  //       pieceLabel: {
				// 	render: 'percentage',
				// 	fontColor: 'white',
				// 	fontSize: 14,
				// },
				Hover: (event, chartElement) => {
				    event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
				},
		        onClick: function(event,array){

		        	window.location = "<?= base_url('admin/persebaran_mp_by_plant/') ?>" + array[0]._model.label;

		        	// console.log(array[1]._model.label);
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
	                        	
	                            if (dataset.data[index] > 0 && dataset.label == 'actual') {
	                                var data = dataset.data[index] + '%';
	                                ctx.fillText(data, bar._model.x, bar._model.y);
	                            }
	                        });
	                    });
	                }
	            }
			}
		});




		var doughnutChart_perplant = document.getElementById('donutchart_perplant').getContext('2d');
		var myDoughnutChart_perplant = new Chart(doughnutChart_perplant, {
			type: 'doughnut',
			data: {
				datasets: [{
					data: [<?= $persebaran_mp_per_plant['enroll_qty_actual_arr'] ?>],
					backgroundColor: ['#26de81','#4b7bec','#fa8231','#a55eea']
				}],

				labels: ['OFFICE','INKO','PAKO 2W','PAKO 4W']
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend : {
					position: 'bottom'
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


		var doughnutChart_enrolled1 = document.getElementById('donutchart_enrolled1').getContext('2d');
		var myDoughnutChart_enrolled1 = new Chart(doughnutChart_enrolled1, {
			type: 'doughnut',
			data: {
				datasets: [{
					data: [<?= implode(", ", $total_enroll_by_cat['qty']) ?>],
					backgroundColor: ['#26de81','#4b7bec','#fa8231','#a55eea']
				}],

				labels: [<?= implode(", ", $total_enroll_by_cat['labels']) ?>]
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend : {
					position: 'bottom'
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
        onHover: (event, chartElement) => {
            event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
        },
        onClick: function(event,array){

            var obj_click = array[0]._model.label;
            if (obj_click == "Budaya Perusahaan") {
							window.location = "<?= base_url('admin/detail_progress?cat=') ?>" + obj_click;
            }

            if (obj_click == "Basic Safety") {
							window.location = "<?= base_url('admin/detail_progress?cat=') ?>" + obj_click;
            }
						
            if (obj_click == "5R") {
							window.location = "<?= base_url('admin/detail_progress?cat=') ?>" + obj_click;
            }			
									
            console.log(obj_click);
        }				

			}
		});

		var doughnutChart_enrolled2 = document.getElementById('donutchart_enrolled2').getContext('2d');
		var myDoughnutChart_enrolled2 = new Chart(doughnutChart_enrolled2, {
			type: 'doughnut',
			data: {
				datasets: [{
					data: [<?= implode(", ", $total_enroll_by_cat_leadership['qty']) ?>],
					backgroundColor: ['#26de81','#4b7bec','#fa8231','#a55eea']
				}],

				labels: [<?= implode(", ", $total_enroll_by_cat_leadership['labels']) ?>]
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend : {
					position: 'bottom'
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
        onHover: (event, chartElement) => {
            event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
        },
        onClick: function(event,array){

            var obj_click = array[0]._model.label;
            if (obj_click == "Budaya Perusahaan") {
							window.location = "<?= base_url('admin/detail_progress?cat=') ?>" + obj_click;
            }

            if (obj_click == "Basic Safety") {
							window.location = "<?= base_url('admin/detail_progress?cat=') ?>" + obj_click;
            }
						
            if (obj_click == "5R") {
							window.location = "<?= base_url('admin/detail_progress?cat=') ?>" + obj_click;
            }			
									
            console.log(obj_click);
        }				

			}
		});


		var doughnutChart_enrolled3 = document.getElementById('donutchart_enrolled3').getContext('2d');
		var myDoughnutChart_enrolled3 = new Chart(doughnutChart_enrolled3, {
			type: 'doughnut',
			data: {
				datasets: [{
					data: [<?= implode(", ", $total_enroll_by_cat_technical_skill['qty']) ?>],
					backgroundColor: ['#26de81','#4b7bec','#fa8231','#a55eea']
				}],

				labels: [<?= implode(", ", $total_enroll_by_cat_technical_skill['labels']) ?>]
			},
			options: {
				responsive: true, 
				maintainAspectRatio: false,
				legend : {
					position: 'bottom'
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
        onHover: (event, chartElement) => {
            event.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
        },
        onClick: function(event,array){

            var obj_click = array[0]._model.label;
            if (obj_click == "Budaya Perusahaan") {
							window.location = "<?= base_url('admin/detail_progress?cat=') ?>" + obj_click;
            }

            if (obj_click == "Basic Safety") {
							window.location = "<?= base_url('admin/detail_progress?cat=') ?>" + obj_click;
            }
						
            if (obj_click == "5R") {
							window.location = "<?= base_url('admin/detail_progress?cat=') ?>" + obj_click;
            }			
									
            console.log(obj_click);
        }				

			}
		});




		var barChart2 = document.getElementById('barPerKategori').getContext('2d');
		var myBarChart2 = new Chart(barChart2, {
			type: 'bar',
			data: {
				labels: [<?= "'" .  implode("','", $enrollment_per_kategori['label']) . "'" ?>],
				datasets : [
				{
					backgroundColor: ['#c44569','#f5cd79','#f19066','#f78fb3'],
					// borderColor: 'rgb(23, 125, 255)',
					label : 'Enrollment',
					data: [<?= implode(",", $enrollment_per_kategori['prosentase']) ?>]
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
									step:25,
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
	                                var data = dataset.data[index] + '%';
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

		            	var tooltip_msg = [data.datasets[0].label +  " : " + data.datasets[0].data[idx] + '%' + ' (' + 0 +')'];
		            	

		              	// console.log(data.datasets[0].data[idx]);
		                return tooltip_msg ;

		            }
			      }
			    }
			}
		});

		function format_x_label_array(p_array) {

			for (var i = 0; i < p_array.length ; i++) {
				p_array[i] = p_array[i].split(" ");
			}
			return p_array
		}


	</script>


	<script type="text/javascript">
		
		// ********************** INIT VARIABLES FOR CHART *******************************

		// ID : #resume_nilai_general
		var resume_nilai_gnl_labels = format_x_label_array([<?= "'" . implode("','", $resume_nilai_general['labels']) . "'" ?>]);
		var resume_nilai_gnl_nilai_minimum = [<?= implode(",",$resume_nilai_general['nilai_min'] ) ?>];
		var resume_nilai_gnl_pretest = [<?= implode(",",$resume_nilai_general['pretest'] ) ?>];
		var resume_nilai_gnl_posttest = [<?= implode(",",$resume_nilai_general['posttest'] ) ?>];


		// ID : #resume_nilai_general
		var feedback_gnl_labels = format_x_label_array([<?= "'" . implode("','", $feedback_general['labels']) . "'" ?>]);
		var feedback_gnl_target	= [<?= implode(",",$feedback_general['n_target'] ) ?>];
		var feedback_gnl_avg 	= [<?= implode(",",$feedback_general['avg'] ) ?>];


		// ====== STATS BASIC MENTALITY ================
		// PROGRESS **********
		var progress_basic_mentality_labels = [<?= "'" . implode("','", $progress_basic_mentality['labels']) . "'" ?>];
		var progress_basic_mentality_qty	= [<?= implode(",",$progress_basic_mentality['qty'] ) ?>];

		// PROGRESS ********** 
		var enrollment_basic_mentality_labels 	= format_x_label_array([<?= "'" . implode("','", $enrollment_basic_mentality['labels']) . "'" ?>]);
		var enrollment_basic_mentality_qty		= [<?= implode(",",$enrollment_basic_mentality['qty'] ) ?>];

		// NILAI ************
		var nilai_basic_mentality_labels 		= format_x_label_array([<?= "'" . implode("','", $nilai_basic_mentality['labels']) . "'" ?>]);
		var nilai_basic_mentality_nilai_minimum = [<?= implode(",",$nilai_basic_mentality['nilai_min'] ) ?>];
		var nilai_basic_mentality_pretest 		= [<?= implode(",",$nilai_basic_mentality['pretest'] ) ?>];
		var nilai_basic_mentality_posttest 		= [<?= implode(",",$nilai_basic_mentality['posttest'] ) ?>];

		// FEEDBACK ***********
		var feedback_basic_mentality_labels = format_x_label_array([<?= "'" . implode("','", $feedback_basic_mentality['labels']) . "'" ?>]);
		var feedback_basic_mentality_target	= [<?= implode(",",$feedback_basic_mentality['n_target'] ) ?>];
		var feedback_basic_mentality_avg 	= [<?= implode(",",$feedback_basic_mentality['avg'] ) ?>];
		



		// ====== STATS LEADERSHIP ================
		// PROGRESS **********
		var progress_leadership_labels = [<?= "'" . implode("','", $progress_leadership['labels']) . "'" ?>];
		var progress_leadership_qty	= [<?= implode(",",$progress_leadership['qty'] ) ?>];

		// PROGRESS ********** 
		var enrollment_leadership_labels 	= format_x_label_array([<?= "'" . implode("','", $enrollment_leadership['labels']) . "'" ?>]);
		var enrollment_leadership_qty		= [<?= implode(",",$enrollment_leadership['qty'] ) ?>];

		// NILAI ************
		var nilai_leadership_labels 		= format_x_label_array([<?= "'" . implode("','", $nilai_leadership['labels']) . "'" ?>]);
		var nilai_leadership_nilai_minimum = [<?= implode(",",$nilai_leadership['nilai_min'] ) ?>];
		var nilai_leadership_pretest 		= [<?= implode(",",$nilai_leadership['pretest'] ) ?>];
		var nilai_leadership_posttest 		= [<?= implode(",",$nilai_leadership['posttest'] ) ?>];

		// FEEDBACK ***********
		var feedback_leadership_labels = format_x_label_array([<?= "'" . implode("','", $feedback_leadership['labels']) . "'" ?>]);
		var feedback_leadership_target	= [<?= implode(",",$feedback_leadership['n_target'] ) ?>];
		var feedback_leadership_avg 	= [<?= implode(",",$feedback_leadership['avg'] ) ?>];


		// ====== STATS Technical Skill ================
		// PROGRESS **********
		var progress_technical_skill_labels = [<?= "'" . implode("','", $progress_technical_skill['labels']) . "'" ?>];
		var progress_technical_skill_qty	= [<?= implode(",",$progress_technical_skill['qty'] ) ?>];

		// PROGRESS ********** 
		var enrollment_technical_skill_labels 	= format_x_label_array([<?= "'" . implode("','", $enrollment_technical_skill['labels']) . "'" ?>]);
		var enrollment_technical_skill_qty		= [<?= implode(",",$enrollment_technical_skill['qty'] ) ?>];

		// NILAI ************
		var nilai_technical_skill_labels 		= format_x_label_array([<?= "'" . implode("','", $nilai_technical_skill['labels']) . "'" ?>]);
		var nilai_technical_skill_nilai_minimum = [<?= implode(",",$nilai_technical_skill['nilai_min'] ) ?>];
		var nilai_technical_skill_pretest 		= [<?= implode(",",$nilai_technical_skill['pretest'] ) ?>];
		var nilai_technical_skill_posttest 		= [<?= implode(",",$nilai_technical_skill['posttest'] ) ?>];

		// FEEDBACK ***********
		var feedback_technical_skill_labels = format_x_label_array([<?= "'" . implode("','", $feedback_technical_skill['labels']) . "'" ?>]);
		var feedback_technical_skill_target	= [<?= implode(",",$feedback_technical_skill['n_target'] ) ?>];
		var feedback_technical_skill_avg 	= [<?= implode(",",$feedback_technical_skill['avg'] ) ?>];
 
 

	</script>

	<script src="<?= base_url('assets/js/dashboard_1/resume_nilai_general.js?v=2.0') ?>"></script>
	<script src="<?= base_url('assets/js/dashboard_1/feedback_general.js?v=2.0') ?>"></script>
	<script src="<?= base_url('assets/js/dashboard_1/stats_basic_mentality.js?v=2.0') ?>"></script>
	<script src="<?= base_url('assets/js/dashboard_1/stats_leadership.js?v=1.0') ?>"></script>
	<script src="<?= base_url('assets/js/dashboard_1/stats_technical_skill.js?v=1.0') ?>"></script>

</body>
</html>