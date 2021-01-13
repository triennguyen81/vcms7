<style type="text/css">
ul.check-list {
    list-style: none;
    padding-left: 20px;
}
ul.check-list input{
    margin-right:10px
}

</style>
<div id="business-service" class="tab-pane" style="width:100%">
	<div class="row">
        <div class ="col-md-4">
            <strong style="margin-bottom:20px">{% lang business_service = " DV CNTT" %}</strong>
            <ul class="check-list">
            {% for item in services %}
                <li> 
                    <input {{ business.hasService(item.id) ? "checked"}} data-object="Service" data-object-id="{{ item.getId }}" data-business-id="{{ business.getId }}" type="checkbox" name="services[]" value = "{{ item.getId }}" class="{{ business.getId ? 'service-autosave'}}"> {{ item.getName }}
                </li>
            {% endfor %}
            </ul>
        </div>
        
        <div class ="col-md-4">
            <strong style="margin-bottom:20px">{% lang business_product = " SP CNTT" %}</strong>
            <ul class="check-list">
                {% for item in products %}
                <li> 
                    <input {{ business.hasService(item.id) ? "checked"}} data-object="Service" data-object-id="{{ item.getId }}" data-business-id="{{ business.getId }}" type="checkbox" name="services[]" value = "{{ item.getId }}" class="{{ business.getId ? 'service-autosave'}}"> {{ item.getName }}
                </li>
            {% endfor %}
            </ul>
        </div>
	</div>
</div>