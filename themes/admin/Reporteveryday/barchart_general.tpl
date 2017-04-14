{% block custom_css %}
<style type="text/css">
#sticker{
    right: 21px;
}
.sticky-wrapper{
    width: 150px
}
.datepicker[readonly] {
    background-color: #fff;
}
.label_customer{
    vertical-align: middle;
    display: table-cell;
}
</style>
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
    <canvas id="myChart"></canvas>
</div>

{% endblock %}
{% block custom_js %}
{% include 'partials/date.picker.tpl' %}
{% include 'partials/chart_sales_general.tpl' %}
{% include 'Product/form.js.tpl' %}

<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        
        $('.btn-search').click(function(){            
            var from = $('#search_from').val();
            var to = $('#search_to').val();
            if(to =='' || from ==''){
                alert("Please enter date before submit form");
                return false;
            }
            var url = '{{ MODULE_URL }}barchart&from='+ from + '&to=' + to;
            $(location).attr('href',url);
        });
    });
});

</script>
{% endblock custom_js %}

