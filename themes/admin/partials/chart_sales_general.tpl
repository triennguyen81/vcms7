<script src="{{ VENDOR_THEME_URL }}AdminLTE/plugins/chartjs/Chart.js"></script>
<script>
var ctx = document.getElementById("myChart");
var myChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ["{{barChartStoreSales.name}}"],
    datasets: [{
      label: 'Thực tế bán',
      data: [{{barChartStoreSales.quantity}}],
      backgroundColor: "rgba(255, 99, 132, 0.7)"
    }, {
      label: 'Chỉ tiêu bán',
      data: [{{barChartStoreSales.quantity_require}}],
      backgroundColor: "rgba(54, 162, 235, 0.7)"
    }]
  }
});console.log("aa");
</script>