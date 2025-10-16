// =========================  PROGRESSS =======================================
var doughnutChart = document.getElementById('progress_basic_mentality').getContext('2d');
var myDoughnutChart = new Chart(doughnutChart, {
    type: 'doughnut',
    data: {
        datasets: [{
            data: progress_basic_mentality_qty,
            backgroundColor: ['#00cec9','#e84393','#6c5ce7','#d63031','#74b9ff','#0984e3','#55efc4']
        }],

        labels: progress_basic_mentality_labels
    },
    options: {
        responsive: true, 
        maintainAspectRatio: false,
        legend : {
            display:true,
            position: 'bottom',
            labels : {
                fontSize : 7
            }
        },
        pieceLabel: {
            render: 'percentage',
            fontColor: 'white',
            fontSize: 8,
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
  
    }
});















// ==================================== ENROLLMENT PER KOMPETENESI ===============================================
var barChart = document.getElementById('enrollment_basic_mentality').getContext('2d');
var myBarChart = new Chart(barChart, {
    type: 'bar',
    data: {
        labels: enrollment_basic_mentality_labels,
        datasets : [
        
       
        {
            label: "Post Test",
            backgroundColor: ["#27ae60","#00a8ff","#8e44ad"],
            borderColor: "#fff",
            data: enrollment_basic_mentality_qty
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
            display: false,
            position: "bottom"
        },
        tooltips: {
          "enabled": true,
          mode: 'label',
          
          
        },
        animation: {
            duration: 0.1,
            onComplete: function () {
                var chartInstance = this.chart,
                ctx = chartInstance.ctx;
                ctx.textAlign = 'center';
                ctx.fillStyle = "rgba(0, 0, 0, 1)";
                ctx.textBaseline = 'bottom';
                this.data.datasets.forEach(function (dataset, i) {
                    var meta = chartInstance.controller.getDatasetMeta(i);
                    meta.data.forEach(function (bar, index) {
                        // var data = dataset.data[index];
                        // ctx.fillText(data, bar._model.x, bar._model.y - 5);

                        if (( dataset.data[index] > 0 ) && ( dataset.label == 'Pre Test' || dataset.label == 'Post Test' ) ) {
                            var data = dataset.data[index];
                            ctx.fillText(data, bar._model.x, bar._model.y);
                        }
                    });
                });
            }
        }      
        
    }
});











// ============================================ NILAI BASIC MENTALITY ==================================
var barChart = document.getElementById('nilai_basic_mentality').getContext('2d');
var myBarChart = new Chart(barChart, {
    type: 'bar',
    data: {
        labels: nilai_basic_mentality_labels,
        datasets : [
        {
           label: 'Nilai Minimum',
           data: nilai_basic_mentality_nilai_minimum,
           type: 'line',
           fill: false,
           borderColor : '#e84118',
           backgroundColor: "#e84118",
           borderWidth : 2,
           pointBorderWidth : 0,
           pointRadius : 0,
           
           // this dataset is drawn on top
           order: 1
        },
        {
            label: "Pre Test",
            backgroundColor: "#A3CB38",
            borderColor: "#fff",
            data: nilai_basic_mentality_pretest
        },
        {
            label: "Post Test",
            backgroundColor: "#F79F1F",
            borderColor: "#fff",
            data: nilai_basic_mentality_posttest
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
            display: false,
            position: "bottom"
        },
        tooltips: {
          "enabled": true,
          mode: 'label',
          
          
        },
        plugins: {
           beforeInit: function(chart) {
              chart.data.labels.forEach(function(e, i, a) {
                 // if (/\n/.test(e)) {
                 //    a[i] = e.split(/\n/);
                 // }
                 console.log(asd);
              });
           }
        },
        animation: {
            duration: 0.1,
            onComplete: function () {
                var chartInstance = this.chart,
                ctx = chartInstance.ctx;
                ctx.textAlign = 'center';
                ctx.fillStyle = "rgba(0, 0, 0, 1)";
                ctx.textBaseline = 'bottom';
                this.data.datasets.forEach(function (dataset, i) {
                    var meta = chartInstance.controller.getDatasetMeta(i);
                    meta.data.forEach(function (bar, index) {
                        // var data = dataset.data[index];
                        // ctx.fillText(data, bar._model.x, bar._model.y - 5);

                        if (( dataset.data[index] > 0 ) && ( dataset.label == 'Pre Test' || dataset.label == 'Post Test' ) ) {
                            var data = dataset.data[index];
                            ctx.fillText(data, bar._model.x, bar._model.y);
                        }
                    });
                });
            }
        }
        
    }
});







// ================================================ FEEDBACK ============================
var barChart = document.getElementById('feedback_basic_mentality').getContext('2d');
var myBarChart = new Chart(barChart, {
    type: 'bar',
    data: {
        labels: feedback_basic_mentality_labels,
        datasets : [
        {
           label: 'Nilai Minimum',
           data: feedback_basic_mentality_target,
           type: 'line',
           fill: false,
           borderColor : '#e84118',
           backgroundColor: "#e84118",
           borderWidth : 2,
           pointBorderWidth : 0,
           pointRadius : 0,
           
           // this dataset is drawn on top
           order: 1
        },
        {
            label: "Nilai",
            backgroundColor: ["#ED4C67","#9980FA","#D980FA"],
            borderColor: "#fff",
            data: feedback_basic_mentality_avg
        }
        
        ],
    },
    options: {
        responsive: true, 
        layout: {
          padding: {                
            top: 15                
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
            display: false,
            position: "bottom"
        },
        tooltips: {
          "enabled": true,
          mode: 'label',
          
          
        },
        plugins: {
           beforeInit: function(chart) {
              chart.data.labels.forEach(function(e, i, a) {
                 // if (/\n/.test(e)) {
                 //    a[i] = e.split(/\n/);
                 // }
                 console.log(asd);
              });
           }
        },
        animation: {
            duration: 0.1,
            onComplete: function () {
                var chartInstance = this.chart,
                ctx = chartInstance.ctx;
                ctx.textAlign = 'center';
                ctx.fillStyle = "rgba(0, 0, 0, 1)";
                ctx.textBaseline = 'bottom';
                this.data.datasets.forEach(function (dataset, i) {
                    var meta = chartInstance.controller.getDatasetMeta(i);
                    meta.data.forEach(function (bar, index) {
                        // var data = dataset.data[index];
                        // ctx.fillText(data, bar._model.x, bar._model.y - 5);

                        if (( dataset.data[index] > 0 ) && ( dataset.label == 'Enrollment') ) {
                            var data = dataset.data[index] + '%';
                            ctx.fillText(data, bar._model.x, bar._model.y);
                        }
                    });
                });
            }
        	}
        
        
    }
});
