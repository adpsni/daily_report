(function ($) {
 "use strict";
	var ctx = document.getElementById("ffb_eksternal");
	var linechartmultiaxis = new Chart(ctx, {
		type: 'line',
		data: {
			labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Agt", "Sep", "okt", "Nov", "Des"],
			datasets: [{
				label: "Budget",
				fill: false,
                backgroundColor: '#006DF0',
				borderColor: '#006DF0',
				data: [3, 5, 2, 3, 9, 12, 19, 10, 6,  7, 4, 12],
				yAxisID: "y-axis-1"
            }, {
                label: "Aktual",
				fill: false,
                backgroundColor: '#933EC5',
				borderColor: '#933EC5',
				data: [12, 3, 4, 6, 3, 7, 16, 8 ,9 ,10 ,6, 14],
				yAxisID: "y-axis-2"
				
		}]
		},
		options: {
			responsive: true,
			hoverMode: 'index',
			stacked: false,
			title:{
				display: true,
				text:'Grafik FFB Eksternal'
			},
			scales: {
				yAxes: [{
					type: "linear",
					display: true,
					position: "left",
					id: "y-axis-1",
				}, {
					type: "linear", 
					display: true,
					position: "right",
					id: "y-axis-2",
					gridLines: {
						drawOnChartArea: false,
					},
				}],
			}
		}
	});
	
	
})(jQuery); 