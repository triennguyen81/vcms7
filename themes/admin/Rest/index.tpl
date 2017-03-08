{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
#website-container div {
    padding: 5px 0px 0px;
    margin: 0px;
}
</style>
{% endblock %}
{% block header %}{% lang rest_index_header = "Quản lý REST" %} {% endblock %}
{% block body %}
    {% include 'Rest/form.tpl' %}
    {% include 'Rest/list.tpl' %}
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
/* Generate secure */
$('#generate-btn').click(function(){
    var $url = '{{ MODULE_URL }}generatesecure';
    $.get($url)
    .done(function(data) {
        $("#rest-secure").val(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});

/* Add website to REST */
var $websiteIndex = 0;
$('#add-website-btn').click(function(){
    var $website = $('<div></div>');
    $('#website-container').append($website);
    $website.append('<input type="hidden" name="website['+$websiteIndex+'][address]" value="' + $('#website-address').val() + '" />');
    $website.append('<input type="hidden" name="website['+$websiteIndex+'][status]" value="' + $('#website-status').val() + '" />');
    $website.append('<input type="hidden" name="website['+$websiteIndex+'][ip_address]" value="' + $('#website-ip').val() + '" />');
    $website.append('<a href="javascript:void(0);" class="remove-btn"><i class="text-red fa fa-close"></i></a>&nbsp;<a href="'+ $('#website-address').val() +'" target="_blank">'+ $('#website-address').val() +'</a>');
    $('#frm-add-website')[0].reset();
    $('#modal-website').modal('toggle');
});

$('#website-container').on('click','.remove-btn',function(){
    $(this).parent().remove();
});
</script>
{% include 'partials/setStatus.tpl' %}
{% endblock %}
