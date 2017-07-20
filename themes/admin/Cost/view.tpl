{% if store.getId%}
<div class="row">
    <div class="col-sm-12">
        <label>{% lang costs_view_titles='Tên chi phí : '%} </label><span>{{label.getTitle}}</span>
    </div><div class="col-sm-12">
        <label>{% lang costs_view_intros='Tên tóm tắt : '%} </label><span> {{label.getIntro}}</span>
    </div>
      <div class="col-sm-12">
        <label>{% lang costs_view_stores='Tên cửa hàng : '%} </label><span> {{store.getName}}</span>
    </div>
    <div class="col-sm-12">
        <label style="font-size:20px;"><strong>{% lang costs_view_storess='Các loại chi phí : '%}</strong></label>
    </div>
    {% for item in datacosts %}
    <div class="col-sm-12 vsnumber">
        <label><p>{{item.getName}} : {{item.getValue|number_format('2','.',',')}}</p></label>
    </div>
    {% endfor %}
</div>
<script type="text/javascript">
    $('.vsnumber').autoNumeric('init');
</script>
{% else %}
{{ error}}
{% endif %}

