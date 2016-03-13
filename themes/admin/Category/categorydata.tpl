<div class="panel box box-primary">
    <div class="box-header with-border">
        <h4 class="box-title">
            <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
            {{ LANG.t('category_advance',"Dữ liệu khác") }}
            </a>
        </h4>
    </div>
    <div id="collapseOne" class="panel-collapse collapse">
        <div class="box-body">
            <div class="form-group">
                <label for="category_data_content">{{ LANG.t('category_data_content','Nội dung') }}</label>
                <textarea rows="3" class="form-control vcms-rte" id="category_data_content" name="category_data_content" placeholder="">{{ data.getData.getContent }}</textarea>
            </div>
            <div class="form-group">
                <label for="category_data_image">{{ LANG.t('categories_image','Hình ảnh') }}</label>
                <input type="file" id="category_data_image" name="category_data_image" class="vcms-filer" placeholder=""/>
                <div class="">
                {% if data.getData.getImage %}
                <img src="{{ BASE_URL }}{{ data.getData.getImage }}" class="img-thumbnail" style="height: 100px;">
                {% endif %}
                </div>
            </div>
            <div class="form-group">
                <label for="category_data_image_title">{{ LANG.t('category_data_image_title','Tiêu đề Hình ảnh') }}</label>
                <input type="text" class="form-control" id="category_data_image_title" name="category_data_image_title" placeholder="" value="{{ data.getData.getImageTitle }}" />
            </div>
            <div class="form-group">
                <label for="category_data_image_alt">{{ LANG.t('category_data_image_alt','Tiêu đề Hình ảnh') }}</label>
                <input type="text" class="form-control" id="category_data_image_alt" name="category_data_image_alt" placeholder="" value="{{ data.getData.getImageAlt }}" />
            </div>
            <div class="form-group">
                <label for="category_data_image_description">{{ LANG.t('category_data_image_description','Mô tả Hình ảnh') }}</label>
                <textarea rows="3" class="form-control" id="category_data_image_description" name="category_data_image_description" placeholder="">{{ data.getData.getImageDescription }}</textarea>
            </div>
        </div>
        <!-- /.box-body -->
        {% if data.getId %}<input type="hidden" id="categories_id" name="categories_id" value="{{ data.getId }}" />{% endif %}
        {% if data.getData.getId %}<input type="hidden" id="category_data_id" name="category_data_id" value="{{ data.getData.getId }}" />{% endif %}
    </div>
</div>
