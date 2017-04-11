<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/chartjs/Chart.js"></script>
<script>
var ctx = document.getElementById("myChart");
var myChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ["{{barChartStoreSales.name}}"],
    datasets: [{
      label: 'Doanh số quy định',
      data: [{{barChartStoreSales.sale_require}}],
      backgroundColor: "rgba(0, 204, 0, 0.7)"

    }, {
      label: 'Doanh số bán vượt',
      data: [{{barChartStoreSales.sale_exceeded}}],
      backgroundColor: "rgba(153, 153, 153, 0.7)"

    },{
      label: 'Doanh số thực tế',
      data: [{{barChartStoreSales.sale}}],
      backgroundColor: "rgba(0, 102, 255, 0.7)"
    }, {
      label: 'Chi phí',
      data: [{{barChartStoreSales.cost}}],
      backgroundColor: "rgba(255, 0, 0, 1)"
    }]
  },
    options: {pointDot: true,
        scales: {
             xAxes: [{ barPercentage: 0.3}],
            yAxes: [{
                ticks: {
                    beginAtZero:true
                }
            }]
        }
    }
});
</script>