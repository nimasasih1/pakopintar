// var ctx = document.getElementById("resume_nilai_general").getContext("2d");

// var data = {
//     labels: ["Chocolate", "Vanilla", "Strawberry","ss"],
//     datasets: [
//         {
//             label: "Blue",
//             backgroundColor: "blue",
//             data: [3,7,1,4]
//         },
//         {
//             label: "Red",
//             backgroundColor: "red",
//             data: [4,3,1,2]
//         }
//     ]
// };

// var myBarChart = new Chart(ctx, {
//     type: 'bar',
//     data: data,
//     options: {
//         scales: {
//             yAxes: [{
//                 ticks: {
//                     min: 0,
//                 }
//             }]
//         }
//     }
// });


var barChart = document.getElementById('resume_nilai_general').getContext('2d');
var myBarChart = new Chart(barChart, {
    type: 'bar',
    data: {
        labels: resume_nilai_gnl_labels,
        datasets : [
        {
           label: 'Nilai Minimum',
           data: resume_nilai_gnl_nilai_minimum,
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
            backgroundColor: "#487eb0",
            borderColor: "#fff",
            data: resume_nilai_gnl_pretest
        },
        {
            label: "Post Test",
            backgroundColor: "#00a8ff",
            borderColor: "#fff",
            data: resume_nilai_gnl_posttest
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
                            var data = dataset.data[index]  + '%';
                            ctx.fillText(data, bar._model.x, bar._model.y);
                        }
                    });
                });
            }
        }

  //       pieceLabel: {
        //  render: 'percentage',
        //  fontColor: 'white',
        //  fontSize: 14,
        // },
        
        
    }
});
