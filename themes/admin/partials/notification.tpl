{% if ERRORS %}
<div class="alert alert-danger alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    {% for error in ERRORS %}
        <p>{{ error }}</p>
    {% endfor %}
</div>
{% endif %}
{% if MESSAGE %}
<div class="alert alert-success alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <p>{{ MESSAGE }}</p>
</div>
{% endif %}