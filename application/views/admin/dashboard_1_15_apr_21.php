<?php $this->load->view('admin/base/header');  ?>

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
						<!-- <a href="#" class="btn btn-white btn-border btn-round mr-2">Manage</a>
						<a href="#" class="btn btn-secondary btn-round">Add Customer</a> -->
					</div>
				</div>
			</div>
		</div>

		<div class="page-inner mt--5">
			
			<div class="row">
				<div class="col-sm-6 col-md-6">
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
<!-- 				<div class="col-sm-6 col-md-3">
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
				</div> -->
				<div class="col-sm-6 col-md-6">
					<div class="card card-stats card-round">
						<div class="card-body">
							<div class="row">
								<div class="col-3">
									<div class="icon-big text-center">
										<i class="flaticon-presentation"></i>
									</div>
								</div>
								<div class="col-9 col-stats">
									<div class="numbers">
										<p class="card-category">Training Hours</p>
										<h4 class="card-title">2,845</h4>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
<!-- 				<div class="col-sm-6 col-md-3">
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
				</div> -->
			</div>

			<div class="row mt--2">
				<div class="col-md-6">
					<div class="card full-height">
						<div class="card-body">
							<div class="card-title">Progress Training Per Kategori</div>
							<div class="card-category">Prosentase progres training yang sedang berjalan pada tiap kategori</div>
							<div class="d-flex flex-wrap justify-content-around pb-2 pt-4 mt-5">
								<div class="px-2 pb-2 pb-md-0 text-center">
									<div id="circles-1"></div>
									<h6 class="fw-bold mt-3 mb-0">Basic Mentality</h6>
								</div>
								<div class="px-2 pb-2 pb-md-0 text-center">
									<div id="circles-2"></div>
									<h6 class="fw-bold mt-3 mb-0">Leadership</h6>
								</div>
								<div class="px-2 pb-2 pb-md-0 text-center">
									<div id="circles-3"></div>
									<h6 class="fw-bold mt-3 mb-0">Technical SKill</h6>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-6">
					<div class="card full-height">
						
						<div class="card-header">
							<div class="card-head-row">
								<div class="card-title">Statistik Kategori Training</div>
								<div class="card-tools">
									

									<div class="dropdown">
									  <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									    Lihat Detail
									  </button>
									  <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
									    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#md_basic_metality">Basic Mentality</a>
									    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#md_basic_leadership">Leadership</a>
									    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#md_basic_technical">Technical Skill</a>
									  </div>
									</div>
									
								</div>
							</div>
						</div>
						<div class="card-body">
							<div class="chart-container" style="min-height: 375px">
								<canvas id="statisticsChart"></canvas>
							</div>
							<div id="myChartLegend"></div>
						</div>
					
					</div>
				</div>
			</div>
		</div>

		<div class="page-inner mt--5">
			<div class="row">

				<div class="modal fade" id="md_basic_metality" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				  <div class="modal-dialog modal-lg" role="document">
				    <div class="modal-content">
				      <div class="modal-header">
				        <h5 class="modal-title" id="exampleModalLabel">Statistik Training Basic Mentality</h5>
				        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
				          <span aria-hidden="true">&times;</span>
				        </button>
				      </div>
				      <div class="modal-body">
				      	<table class="table table-stripped">
				      		<thead>
				      			<tr>
				      				<th>#</th>
				      				<th>Nama Training</th>
				      				<th>Diambil</th>
				      			</tr>
				      		</thead>
				      		<tbody>
				      			<tr>
				      				<td>1</td>
				      				<td>Basic Mentality Leadership</td>
				      				<td>101</td>
				      			</tr>
				      			<tr>
				      				<td>2</td>
				      				<td>Menjadi Mentor</td>
				      				<td>92</td>
				      			</tr>
				      			<tr>
				      				<td>3</td>
				      				<td>PAKO Netizen</td>
				      				<td>72</td>
				      			</tr>
				      			<tr>
				      				<td>4</td>
				      				<td>PAKO One Hear One Soul</td>
				      				<td>31</td>
				      			</tr>
				      		</tbody>
				      	</table>

				      </div>
				      <div class="modal-footer">
				        
				      </div>
				    </div>
				  </div>
				</div>


				<div class="modal fade" id="md_basic_leadership" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				  <div class="modal-dialog modal-lg" role="document">
				    <div class="modal-content">
				      <div class="modal-header">
				        <h5 class="modal-title" id="exampleModalLabel">Statistik Training Leadership</h5>
				        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
				          <span aria-hidden="true">&times;</span>
				        </button>
				      </div>
				      <div class="modal-body">
				      	<table class="table table-stripped">
				      		<thead>
				      			<tr>
				      				<th>#</th>
				      				<th>Nama Training</th>
				      				<th>Diambil</th>
				      			</tr>
				      		</thead>
				      		<tbody>
				      			<tr>
				      				<td>1</td>
				      				<td>Pemimpin</td>
				      				<td>11</td>
				      			</tr>
				      			<tr>
				      				<td>2</td>
				      				<td>Menjadi Presiden Departmen</td>
				      				<td>21</td>
				      			</tr>
				      			<tr>
				      				<td>3</td>
				      				<td>Menjadi SPV Handal</td>
				      				<td>31</td>
				      			</tr>
				      			<tr>
				      				<td>4</td>
				      				<td>Menjadi KADEPT Idaman</td>
				      				<td>15</td>
				      			</tr>
				      		</tbody>
				      	</table>

				      </div>
				      <div class="modal-footer">
				        
				      </div>
				    </div>
				  </div>
				</div>


				<div class="modal fade" id="md_basic_technical" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
				  <div class="modal-dialog modal-lg" role="document">
				    <div class="modal-content">
				      <div class="modal-header">
				        <h5 class="modal-title" id="exampleModalLabel">Statistik Training Technincal Skill</h5>
				        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
				          <span aria-hidden="true">&times;</span>
				        </button>
				      </div>
				      <div class="modal-body">
				      	<table class="table table-stripped">
				      		<thead>
				      			<tr>
				      				<th>#</th>
				      				<th>Nama Training</th>
				      				<th>Diambil</th>
				      			</tr>
				      		</thead>
				      		<tbody>
				      			<tr>
				      				<td>1</td>
				      				<td>CNC3</td>
				      				<td>19</td>
				      			</tr>
				      			<tr>
				      				<td>2</td>
				      				<td>Fountain Machinery</td>
				      				<td>5</td>
				      			</tr>
				      			<tr>
				      				<td>3</td>
				      				<td>Implementing 4.0 tech</td>
				      				<td>99</td>
				      			</tr>
				      			<tr>
				      				<td>4</td>
				      				<td>Industrial 6.0</td>
				      				<td>1</td>
				      			</tr>
				      		</tbody>
				      	</table>

				      </div>
				      <div class="modal-footer">
				        
				      </div>
				    </div>
				  </div>
				</div>










				<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<div class="card-title"><b>KELAS FAVORITE</b></div>
					</div>
					<div class="card-body pb-0">
						<ul class="nav nav-pills nav-fill mb-6">
						  <li class="nav-item">
						    <a class="nav-link in active" href="#data1" data-toggle="tab" role="tab">EXTRA KURIKULIER</a>
						  </li>
						  <li class="nav-item">
						    <a class="nav-link" href="#data2" data-toggle="tab" role="tab">TUTOR</a>
						  </li>
						  <li class="nav-item">
						    <a class="nav-link" href="#data3" data-toggle="tab" role="tab">MEDIA</a>
						  </li>
						</ul>
			        <div class="tab-content" id="myTabContent">
			        	<div class="separator-dashed"></div>
			            <!-- tab 1 -->
			            <div class="tab-pane fade show active" id="data1" role="tabpanel" aria-labelledby="data1-tab">  
							<div class="d-flex">
								<div class="avatar">
									<img src="../assets/img/logoproduct.svg" alt="..." class="avatar-img rounded-circle">
								</div>
								<div class="flex-1 pt-1 ml-2">
									<h6 class="fw-bold mb-1">PHOTOGRAPHY</h6>
									<!-- <small class="text-muted">The Best Donuts</small> -->
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-info fw-bold">650</h3>
								</div>
							</div>
							<div class="separator-dashed"></div>	
							<div class="d-flex">
								<div class="avatar">
									<img src="../assets/img/logoproduct.svg" alt="..." class="avatar-img rounded-circle">
								</div>
								<div class="flex-1 pt-1 ml-2">
									<h6 class="fw-bold mb-1">ANALISA FUNDAMENTAL SAHAM</h6>
									<!-- <small class="text-muted">The Best Donuts</small> -->
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-info fw-bold">645</h3>
								</div>
							</div>	
							<div class="separator-dashed"></div>	
							<div class="d-flex">
								<div class="avatar">
									<img src="../assets/img/logoproduct.svg" alt="..." class="avatar-img rounded-circle">
								</div>
								<div class="flex-1 pt-1 ml-2">
									<h6 class="fw-bold mb-1">ENTREPENEURSHIP</h6>
									<!-- <small class="text-muted">The Best Donuts</small> -->
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-info fw-bold">550</h3>
								</div>
							</div>	
							<div class="separator-dashed"></div>
			            </div>
			            <div class="tab-pane fade show" id="data2" role="tabpanel" aria-labelledby="data2-tab">  
							<div class="d-flex">
								<div class="avatar">
									<img src="../assets/img/logoproduct.svg" alt="..." class="avatar-img rounded-circle">
								</div>
								<div class="flex-1 pt-1 ml-2">
									<h6 class="fw-bold mb-1">DAVY KURNIA</h6>
									<!-- <small class="text-muted">The Best Donuts</small> -->
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-info fw-bold">650</h3>
								</div>
							</div>
							<div class="separator-dashed"></div>	
							<div class="d-flex">
								<div class="avatar">
									<img src="../assets/img/logoproduct.svg" alt="..." class="avatar-img rounded-circle">
								</div>
								<div class="flex-1 pt-1 ml-2">
									<h6 class="fw-bold mb-1">ARIF S ANANDA</h6>
									<!-- <small class="text-muted">The Best Donuts</small> -->
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-info fw-bold">650</h3>
								</div>
							</div>	
							<div class="separator-dashed"></div>	
							<div class="d-flex">
								<div class="avatar">
									<img src="../assets/img/logoproduct.svg" alt="..." class="avatar-img rounded-circle">
								</div>
								<div class="flex-1 pt-1 ml-2">
									<h6 class="fw-bold mb-1">TEDY KURNIAWAN</h6>
									<!-- <small class="text-muted">The Best Donuts</small> -->
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-info fw-bold">650</h3>
								</div>
							</div>
							<div class="separator-dashed"></div>			            	
			            </div>
			            <div class="tab-pane fade show" id="data3" role="tabpanel" aria-labelledby="data3-tab">  
							<div class="d-flex">
								<div class="avatar">
									<img src="../assets/img/logoproduct.svg" alt="..." class="avatar-img rounded-circle">
								</div>
								<div class="flex-1 pt-1 ml-2">
									<h6 class="fw-bold mb-1">SAFETY</h6>
									<!-- <small class="text-muted">The Best Donuts</small> -->
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-info fw-bold">650</h3>
								</div>
							</div>
							<div class="separator-dashed"></div>	
							<div class="d-flex">
								<div class="avatar">
									<img src="../assets/img/logoproduct.svg" alt="..." class="avatar-img rounded-circle">
								</div>
								<div class="flex-1 pt-1 ml-2">
									<h6 class="fw-bold mb-1">QCC</h6>
									<!-- <small class="text-muted">The Best Donuts</small> -->
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-info fw-bold">650</h3>
								</div>
							</div>	
							<div class="separator-dashed"></div>	
							<div class="d-flex">
								<div class="avatar">
									<img src="../assets/img/logoproduct.svg" alt="..." class="avatar-img rounded-circle">
								</div>
								<div class="flex-1 pt-1 ml-2">
									<h6 class="fw-bold mb-1">5R</h6>
									<!-- <small class="text-muted">The Best Donuts</small> -->
								</div>
								<div class="d-flex ml-auto align-items-center">
									<h3 class="text-info fw-bold">650</h3>
								</div>
							</div>		
							<div class="separator-dashed"></div>	            	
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
	
	<!--   Core JS Files   -->
	<?php $this->load->view('admin/base/base_js');  ?>

	<script type="text/javascript">

		// CIRCLE
		Circles.create({
			id:'circles-1',
			radius:60,
			value:60,
			maxValue:100,
			width:7,
			text: '60%',
			colors:['#f1f1f1', '#FF9E27'],
			duration:400,
			wrpClass:'circles-wrp',
			textClass:'circles-text',
			styleWrapper:true,
			styleText:true
		});

		Circles.create({
			id:'circles-2',
			radius:60,
			value:50,
			maxValue:100,
			width:7,
			text: '50%',
			colors:['#f1f1f1', '#2BB930'],
			duration:400,
			wrpClass:'circles-wrp',
			textClass:'circles-text',
			styleWrapper:true,
			styleText:true
		});

		Circles.create({
			id:'circles-3',
			radius:60,
			value:80,
			maxValue:100,
			width:7,
			text: '80%',
			colors:['#f1f1f1', '#F25961'],
			duration:400,
			wrpClass:'circles-wrp',
			textClass:'circles-text',
			styleWrapper:true,
			styleText:true
		});



	//statistic

	var ctx = document.getElementById('statisticsChart').getContext('2d');

	var statisticsChart = new Chart(ctx, {
		type: 'bar',
		data: {
			labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
			datasets: [ 
              {
                  label: "Planning",
                  fill: true,
                  backgroundColor: 'rgba(44, 62, 80,0.1)',
                  borderColor: '#2c3e50',
                  borderWidth: 1,
                  borderDash: [],
                  borderDashOffset: 0.0,
                  pointBackgroundColor: 'transparent',
                  pointBorderColor: '#2c3e50',
                  pointHoverBackgroundColor: '#2c3e50',
                  pointBorderWidth: 2,
                  pointHoverRadius: 10,
                  pointHoverBorderWidth: 2,
                  pointRadius: 3,
                  type: 'line',
                  data: [200,200,200,200,200,200,200,200,200,200,200,200]
              },
			{
				label: "Basic Mentality",
				// borderColor: '#f3545d',
				pointBackgroundColor: 'rgba(243, 84, 93, 0.6)',
				pointRadius: 0,
				backgroundColor: '#f39c12',
				legendColor: '#e67e22',
				fill: true,
				borderWidth: 2,
				data: [154, 184, 175, 203, 210, 231, 240, 278, 252, 312, 320, 374]
			}, {
				label: "Leadership",
				// borderColor: '#fdaf4b',
				pointBackgroundColor: 'rgba(253, 175, 75, 0.6)',
				pointRadius: 0,
				backgroundColor: '#2ecc71',
				legendColor: '#fdaf4b',
				fill: true,
				borderWidth: 2,
				data: [256, 230, 245, 287, 240, 250, 230, 295, 331, 431, 456, 521]
			}, {
				label: "Technical Skill",
				// borderColor: '#177dff',
				pointBackgroundColor: 'rgba(23, 125, 255, 0.6)',
				pointRadius: 0,
				backgroundColor: '#3498db',
				legendColor: '#177dff',
				fill: true,
				borderWidth: 2,
				data: [542, 480, 430, 550, 530, 453, 380, 434, 568, 610, 700, 900]
			}]
		},
		options : {
			responsive: true, 
			maintainAspectRatio: false,
			legend: {
				display: false
			},
			tooltips: {
				bodySpacing: 4,
				mode:"nearest",
				intersect: 0,
				position:"nearest",
				xPadding:10,
				yPadding:10,
				caretPadding:10
			},
			layout:{
				padding:{left:5,right:5,top:15,bottom:15}
			},
			scales: {
				yAxes: [{
					ticks: {
						fontStyle: "500",
						beginAtZero: false,
						maxTicksLimit: 5,
						padding: 10
					},
					gridLines: {
						drawTicks: false,
						display: false
					}
				}],
				xAxes: [{
					gridLines: {
						zeroLineColor: "transparent"
					},
					ticks: {
						padding: 10,
						fontStyle: "500"
					}
				}]
			}, 
			legendCallback: function(chart) { 
				var text = []; 
				text.push('<ul class="' + chart.id + '-legend html-legend">'); 
				for (var i = 0; i < chart.data.datasets.length; i++) { 
					text.push('<li><span style="background-color:' + chart.data.datasets[i].legendColor + '"></span>'); 
					if (chart.data.datasets[i].label) { 
						text.push(chart.data.datasets[i].label); 
					} 
					text.push('</li>'); 
				} 
				text.push('</ul>'); 
				return text.join(''); 
			}  
		}
	});

	var myLegendContainer = document.getElementById("myChartLegend");

	// generate HTML legend
	myLegendContainer.innerHTML = statisticsChart.generateLegend();

	// bind onClick event to all LI-tags of the legend
	var legendItems = myLegendContainer.getElementsByTagName('li');
	for (var i = 0; i < legendItems.length; i += 1) {
		legendItems[i].addEventListener("click", legendClickCallback, false);
	}



	</script>

</body>
</html>