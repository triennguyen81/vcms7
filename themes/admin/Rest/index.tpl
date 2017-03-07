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
checkAll();

/* Generate secure */
$('#generate-btn').click(function(){
    url = '{{ MODULE_URL }}generateSecure';
    $.get(url)
    .done(function(data) {
        $("#rest-secure").val(data);
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});

/* Add website to REST */
$('#add-website-btn').click(function(){
    website = $('<div></div>');
    $('#website-container').append(website);
    website.append('<input type="hidden" name="rests_website_address[]" value="' + $('#website-address').val() + '" />');
    website.append('<input type="hidden" name="rests_website_status[]" value="' + $('#website-status').val() + '" />');
    website.append('<input type="hidden" name="rests_website_ip[]" value="' + $('#website-ip').val() + '" />');
    website.append('<input type="hidden" name="rests_website_limit[]" value="' + $('#website-limit').val() + '" />');
    website.append('<a href="javascript:void(0);" class="remove-btn"><i class="text-red fa fa-close"></i></a>&nbsp;<a href="'+ $('#website-address').val() +'" target="_blank">'+ $('#website-address').val() +'</a>');
    $('#frm-add-website')[0].reset();
    $('#modal-website').modal('toggle');
});

$('#website-container').on('click','.remove-btn',function(){
    $(this).parent().remove();
});
</script>
{% include 'partials/setStatus.tpl' %}
{% endblock %}
