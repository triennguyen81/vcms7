{% extends 'layout.tpl' %}
{% block custom_css %}
<style>
.client-website {
    border: 1px solid #ccc;
    padding: 5px;
    margin: 10px 0px;
    background: #efefef;
    width: 200px;
    float: left;
}
</style>
{% endblock %}
{% block header %}{% lang seoservice_index_header = "Quản lý dịch vụ SEO" %} {% endblock %}
{% block body %}
    {% include 'Seoservice/client.form.tpl' %}
    {% include 'Seoservice/client.list.tpl' %}
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
/* Add website to client */
var $websiteIndex = 0;
$('#add-website-btn').click(function(){
    var $website = $('<div class="client-website"></div>');
    $('#website-container').append($website);
    $website.append('<input type="hidden" name="website['+$websiteIndex+'][name]" value="' + $('#website-name').val() + '" />');
    $website.append('<input type="hidden" name="website['+$websiteIndex+'][domain]" value="' + $('#website-domain').val() + '" />');
    $website.append('<a href="javascript:void(0);" class="btn btn-xs btn-danger remove-btn"><i class="fa fa-close"></i></a>&nbsp;<a href="'+ $('#website-address').val() +'" target="_blank">'+ $('#website-name').val() +'</a>');
    $('#frm-add-website')[0].reset();
    $('#modal-website').modal('toggle');
    $websiteIndex++;
});

$('#website-container').on('click','.remove-btn',function(){
    $(this).parent().remove();
});
</script>
{% include 'partials/setStatus.tpl' %}
{% endblock %}
