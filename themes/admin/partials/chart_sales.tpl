<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/chartjs/Chart.js"></script>
<script>
var ctx = document.getElementById("myChart");

var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ["{{barChartStoreSales.name[0]}}", "{{barChartStoreSales.name[1]}}", "{{barChartStoreSales.name[2]}}", "{{barChartStoreSales.name[3]}}"],
        datasets: [{
            label: 'Sản lượng bán',
            data: [{{barChartStoreSales.quantity[0]}}, {{barChartStoreSales.quantity[1]}}, {{barChartStoreSales.quantity[2]}}, {{barChartStoreSales.quantity[3]}}],
            backgroundColor: 'rgba(255, 99, 132, 0.7)',
            borderColor: 'rgba(255,99,132,1)',
            borderWidth: 0
        }]
    },
    options: {
        scales: {
            xAxes: [{ barPercentage: 0.5 }],
            yAxes: [{
                ticks: {
                    beginAtZero:true
                }
            }]
        }
    }
});

//chart quanlity/ quanlity require
var ctx = document.getElementById("myChart_compare").getContext('2d');
var myChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ["{{barChartStoreSales.name[0]}} {{barChartStoreSales.rate[0]}}", "{{barChartStoreSales.name[1]}} {{barChartStoreSales.rate[1]}}", "{{barChartStoreSales.name[2]}} {{barChartStoreSales.rate[2]}}", "{{barChartStoreSales.name[3]}}"],
    datasets: [{
      label: 'Thực tế bán',
      data: [{{barChartStoreSales.quantity[0]}}, {{barChartStoreSales.quantity[1]}}, {{barChartStoreSales.quantity[2]}}, {{barChartStoreSales.quantity[3]}}],
      backgroundColor: "rgba(255, 99, 132, 0.7)"
    }, {
      label: 'Chỉ tiêu bán',
      data: [{{barChartStoreSales.quantity_require[0]}}, {{barChartStoreSales.quantity_require[1]}}, {{barChartStoreSales.quantity_require[2]}}, {{barChartStoreSales.quantity_require[3]}}],
      backgroundColor: "rgba(54, 162, 235, 0.7)"
    }]
  }
});

//chart bar company
var ctx = document.getElementById("myChart_company");

var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ["Thực tế bán", "Chỉ tiêu bán"],
        datasets: [{
            label: 'Sản lượng',
            data: [{{companySales.sales}}, {{companySales.sales_require}}],
            backgroundColor: [
                'rgba(255, 99, 132, 0.7)',
                'rgba(54, 162, 235, 0.7)',
            ],
            borderColor: [
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
            ],
            borderWidth: 0
        }]
    },
    options: {
        scales: {
             xAxes: [{ barPercentage: 0.2}],
            yAxes: [{
                ticks: {
                    beginAtZero:true
                }
            }]
        }
    }
});
</script>
