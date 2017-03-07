<div class="col-md-4">
    <div class="box box-info"><hasperm>
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{% lang language_create = "Tạo Ngôn Ngữ Mới" %}
                {% else %}{% lang language_edit = "Chỉnh Sửa Ngôn Ngữ: " %}<b>{{ languagedata.getName }}</b>{% endif %}
            </h3>
        </div>
        <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
            <div class="box-body">
                {% if languagedata.getId %}<input type="hidden" name="id" value="{{ languagedata.getId }}" />{% endif %}
                <div class="form-group">
<<<<<<< HEAD
                    <label>{% lang language_name = "Ngôn ngữ" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" name="languages_name" value="{{ languagedata.getName }}" />
                    <p class="help-block">{% lang language_name_help = "Tên ngôn ngữ bằng tiếng Anh. Ví dụ: English, Vietnamese,..." %}</p>
                </div>
                <div class="form-group">
                    <label>{% lang language_code = "Mã ngôn ngữ" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" name="languages_code" value="{{ languagedata.getCode }}" />
                    <p class="help-block">{% lang language_code_help = "Mã ngôn ngữ theo chuẩn quốc tế. Ví dụ: en, vi,..." %}</p>
                </div>
                <div class="form-group">
                    <label>{% lang language_native = "Tên theo ngôn ngữ" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" name="languages_native" value="{{ languagedata.getNative }}" />
=======
                    <label>{% lang language_name = "Ngôn ngữ" %}</label>
                    <input type="text" class="form-control" name="name" value="{{ languagedata.getName }}" />
                    <p class="help-block">{% lang language_name_help = "Tên ngôn ngữ bằng tiếng Anh. Ví dụ: English, Vietnamese,..." %}</p>
                </div>
                <div class="form-group">
                    <label>{% lang language_code = "Mã ngôn ngữ" %}</label>
                    <input type="text" class="form-control" name="code" value="{{ languagedata.getCode }}" />
                    <p class="help-block">{% lang language_code_help = "Mã ngôn ngữ theo chuẩn quốc tế. Ví dụ: en, vi,..." %}</p>
                </div>
                <div class="form-group">
                    <label>{% lang language_native = "Tên theo ngôn ngữ" %}</label>
                    <input type="text" class="form-control" name="native" value="{{ languagedata.getNative }}" />
>>>>>>> c60b5721b131a885fd3d1f54591d74381fd81666
                    <p class="help-block">{% lang language_native_help = "Tên ngôn ngữ theo ngôn ngữ đó. Ví dụ: Tiếng Việt,..." %}</p>
                </div>
                <div class="form-group">
                    <label>{% lang language_status = "Trạng thái" %}</label>
                        <div class="checkbox">
                          <input class="minimal" type="checkbox" name="status"{% if languagedata.getStatus %} checked{% endif %}> {% lang language_active = "Kích hoạt" %}
                      </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" class="btn btn-primary">
                    {% if not edit %}{% lang language_add_btn = "Thêm mới" %}
                    {% else %}{% lang language_edit_btn = "Sửa" %}{% endif %}
                </button>
                {% if not edit %}<button type="reset" class="btn btn-default pull-right">{% lang language_cancel_btn = "Bỏ qua" %}</button>
                {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{% lang language_cancel_btn = "Bỏ qua" %}</button>{% endif %}
            </div>
        </form>
    </hasperm></div>
</div>
