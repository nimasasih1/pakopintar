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
						<h2 class="text-white pb-2 fw-bold">Persebaran MP by Dept - <?= $dept_name ?></h2>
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
						
						<div class="card-header">
							<div class="card-head-row ">
								<div class="card-title">Enrollment By Departmen</div>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-bordered table-striped " id="table_persebaran">
									<thead>
										<tr>
											<th>Nama</th>
											<th>NPK</th>
											<th>Departemen</th>
											<th>Jumlah Enroll</th>
										</tr>
									</thead>
									<tbody>
										
										<?php foreach ($enroll_mp_by_dept as $key => $value) { ?>
										
										<tr>
											<td><?= $value['nama'] ?></td>
											<td><?= $value['npk'] ?></td>
											<td><?= $value['dept'] ?></td>
											<td><?= $value['jumlah_enroll'] ?></td>
										</tr>

										<?php } ?>

										

									</tbody>
								</table>
							</div>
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

		
		$('#table_persebaran').dataTable({
			"ordering": false
		});

		var barChart2 = document.getElementById('barPerKategori').getContext('2d');
		var myBarChart2 = new Chart(barChart2, {
			type: 'bar',
			data: {
				labels: [<?= "'" . implode("','", $enroll_by_dept['label']) . "'" ?>],
				datasets : [
				{
					backgroundColor: ['#2980b9','#3498db','#0984e3','#54a0ff'],
					// borderColor: 'rgb(23, 125, 255)',
					label : 'Enrollment',
					data: [<?=  implode(',', $enroll_by_dept['prosentase_enroll']) ?>]
				}],
			},
			options: {
				responsive: true, 
				layout: {
			      padding: {                
			        top: 20                
			      }
			    },
				maintainAspectRatio: false,
				scales: {
					yAxes: [{
						ticks: {
							beginAtZero:true,
						}
					}],
					xAxes: [{
						ticks: {
							fontSize: 9,
							autoSkip: false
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
	                    ctx.defaultFontColor = "#000";

	                    this.data.datasets.forEach(function(dataset, i) {
	                        var meta = chartInstance.controller.getDatasetMeta(i);
	                        meta.data.forEach(function(bar, index) {
	                        	
	                            if (dataset.data[index] > 0 && dataset.label == 'Enrollment') {
	                                var data = dataset.data[index] + '%';
	                                // ctx.fillText(data, bar._model.x, bar._model.y);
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

		            	var tooltip_msg = [data.datasets[0].label +  " : " + data.datasets[0].data[idx] + '%' ];
		            	

		              	// console.log(data.datasets[0].data[idx]);
		                return tooltip_msg ;

		            }
			      }
			    },
			    plugins: {
					afterDatasetsDraw: function (context, easing) {
					 var ctx = context.chart.ctx;
					   context.data.datasets.forEach(function (dataset) {
					     for (var i = 0; i < dataset.data.length; i++) {
					        if (dataset.data[i] != 0) {
					          var model = dataset._meta[Object.keys(dataset._meta)[0]].data[i]._model;
					            var textY = model.y + (dataset.type == "line" ? -3 : 15); 
					              ctx.font = Chart.helpers.fontString(Chart.defaults.global.defaultFontSize, 'normal', Chart.defaults.global.defaultFontFamily);
					              ctx.textAlign = 'start';
					              ctx.textBaseline = 'middle';
					              ctx.fillStyle = dataset.type ==	 "line" ? "black" : "black";
					              ctx.save();
					              ctx.translate(model.x, textY-15);
					              ctx.rotate(4.7);
					              ctx.fillText(dataset.data[i], 0, 0);
					              ctx.restore();
					             }
					           }
					         });
					       }
					    }
			}
		});




	</script>

</body>
</html>