<div class="box box-info">
    <div class="box-header with-border">
        <form action="{{ MODULE_URL }}search" method="post">
        <div class="row">
            <div class="col-md-3"><i class="fa fa-search text-light-blue"></i>
                <h3 class="box-title">
                    {% lang language_quick_search = 'Tìm nhanh và dịch' %}
                </h3>
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-5">
                        <input name="lang_search_value" type="text" class="form-control" placeholder="{% lang noedit language_search_keywords = 'Nhập vào từ khoá' %}" value="{{ REQUEST.post('lang_search_value') }}" />
                    </div>
                    <div class="col-md-3">
                        <select name="lang_search_code" class="form-control select2">
                        {% for language in languages %}
                            {% if language.getStatus %}
                                <option value="{{ language.getId }}"{{ REQUEST.post('lang_search_code') == language.getId ? ' selected' }}>{{ language.getName }}</option>
                            {% endif %}
                        {% endfor %}
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="lang_search_type" class="form-control">
                            <option value="admin">Admin</option>
                            <option value="public"{{ REQUEST.post('lang_search_type') == 'public' ? ' selected' }}>Public</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary">
                        {% lang language_btn_search = 'Tìm' %}
                        </button>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>
