<script src="{{ GLOBAL_ASSETS_URL }}js/vs.string.js"></script>
<script type="text/javascript">
// Get context with jQuery - using jQuery's .get() method.
var salesChartCanvas = $('#salesChart').get(0).getContext('2d');
// This will get the first returned node in the jQuery collection.
{% set settingChartTotalDays = SETTING.s('pos_chart_days_total_view',31) %}
{% set sales = saleStatistic.sales %}
{% set arrayDateRange = dateRange.toArray(settingChartTotalDays) %}
var salesChart       = new Chart(salesChartCanvas, {
    type: 'bar',
    data: {
        labels  : [{{ dateRange.join('D, M jS', 1, ',', "'%s'")|raw }}],
        datasets: [
            {
              type: 'line',
              label               : '{% lang pos_sale_profit = 'Lợi nhuận' %}',
              backgroundColor     : 'transparent',
              borderColor         : 'rgba(221, 75, 57, 0.9)',
              pointColor          : 'rgb(210, 214, 222)',
              pointStrokeColor    : '#c1c7d1',
              pointHighlightFill  : '#fff',
              pointHighlightStroke: 'rgb(220,220,220)',
              data                : [{% for date in arrayDateRange %}{{ (sales.saleOnDay(date)-posStatistic.totalCostOnDay(date)) }}{% if not loop.last %},{% endif %}{% endfor %}]
            },
            {
              label               : '{% lang pos_sale_target = 'Chỉ tiêu' %}',
              backgroundColor     : 'rgba(0,166,90,0.9)',
              borderColor         : 'rgba(0,166,90,0.8)',
              pointColor          : '#3b8bba',
              pointStrokeColor    : 'rgba(60,141,188,1)',
              pointHighlightFill  : '#fff',
              pointHighlightStroke: 'rgba(60,141,188,1)',
              data                : [{% for date in arrayDateRange %}{{ ( saleStatistic.saleTargetOnDay(date)) }}{% if not loop.last %},{% endif %}{% endfor %}]
          },
          {
            label               : '{% lang pos_sale = 'Doanh số' %}',
            backgroundColor     : 'rgba(0, 192, 239, 0.9)',
            borderColor         : 'rgba(0, 192, 239, 0.8)',
            pointColor          : 'rgb(210, 214, 222)',
            pointStrokeColor    : '#c1c7d1',
            pointHighlightFill  : '#fff',
            pointHighlightStroke: 'rgb(220,220,220)',
            data                : [{% for date in arrayDateRange %}{{ sales.saleOnDay(date) }}{% if not loop.last %},{% endif %}{% endfor %}]
          },
          {
            label               : '{% lang pos_sale_cost = 'Chi phí' %}',
            backgroundColor           : 'rgba(243,156,18,0.9)',
            borderColor         : 'rgba(243,156,18,0.8)',
            pointColor          : '#3b8bba',
            pointStrokeColor    : 'rgba(60,141,188,1)',
            pointHighlightFill  : '#fff',
            pointHighlightStroke: 'rgba(60,141,188,1)',
            data                : [{% for date in arrayDateRange %}{{ posStatistic.totalCostOnDay(date) }}{% if not loop.last %},{% endif %}{% endfor %}]
           }
        ]
    },
    options: {
        maintainAspectRatio: false,
        scales: {
            yAxes: [
                {
                    ticks: {
                        callback: function($label, $index, $labels) {
                            var $number = $label;
                            var $suffix = '';
                            if($number >= 1000 || $number <= -1000) {
                                $number = $.number($number/1000);
                                $suffix = 'k';
                            }
                            else if($number < 1 || $number > -1) {
                                $number = '    ' + Math.round($number*100)/100;
                            }

                            return $number+$suffix;
                        }
                    },
                    scaleLabel: {
                        display: true,
                        labelString: '1k = $1,000'
                    },
                }
            ],
            xAxes: [
                {
                    ticks: {
                        callback: function($label, $index, $labels) {
                            return $vsString.removeFirst($label);
                        }
                    },
                }
            ]
        },
        legend: {
            display: false
        },
        legendCallback: function(chart) {
            var text = [];
            text.push('<ul>');
            for (var i=0; i<chart.data.datasets.length; i++) {
                text.push('<li>');
                text.push('<span style="background-color:' + chart.data.datasets[i].borderColor + '">&nbsp;</span>' + chart.data.datasets[i].label);
                text.push('</li>');
            }
            text.push('</ul>');
            return text.join("");
        },
        tooltips: {
            callbacks: {
                label: function($tooltipItem, $chart) {
                    var $datasetLabel = $chart.datasets[$tooltipItem.datasetIndex].label;
                    return $datasetLabel + ': $'+ $.number($tooltipItem.yLabel);
                }
            }
        }
    }
});

$('#sales-chart-legend').html(salesChart.generateLegend());
</script>
