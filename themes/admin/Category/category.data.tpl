<div class="panel box box-primary">
    <div class="box-header with-border">
        <h4 class="box-title">
            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
            {% lang noedit category_advance = 'Dữ liệu khác' %}
            </a>
        </h4>
    </div>
    <div id="collapseOne" class="panel-collapse collapse">
        <div class="box-body">
            <div class="form-group">
                <label for="category_data_content">{% lang category_data_content = 'Nội dung' %}</label>
                <textarea rows="3" class="form-control vcms-rte" id="category_data_content" name="category_data_content" placeholder="">{{ data.getData.getContent }}</textarea>
            </div>
        </div>
        <!-- /.box-body -->
        {% if data.getData.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ data.getData.getId }}" />{% endif %}
    </div>
</div>
