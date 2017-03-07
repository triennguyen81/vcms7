{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{% lang admin_header = 'Quản lý Admin' %}{% endblock %}
{% block body %}
    {% include 'Admin/list.tpl' %}
    {% include 'Admin/form.tpl' %}
{% endblock body %}

{% block custom_js %}
{% if edit or error %}
<script type="text/javascript">
$('#frm-admin').modal('show');
</script>
{% endif %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        //$("#admin_email").inputmask("email");
        $("#frm").validate({
            rules: {
                admin_email: {
                    required: true,
                    email: true
                },
                {% if not edit %}
                admin_password: {
                    required: true,
                    minlength: 6
                },
                admin_confirm_password: {
                    required: true,
                    minlength: 6,
                    equalTo: "#admin_password"
                },
                {% else %}
                admin_password: {
                    minlength: 6
                },
                admin_confirm_password: {
                    minlength: 6,
                    equalTo: "#admin_password"
                },
                {% endif %}
                admin_first_name: {
                    required: true,
                    minlength: 3
                },
            }
        });
    });
});
</script>
{% endblock custom_js %}
