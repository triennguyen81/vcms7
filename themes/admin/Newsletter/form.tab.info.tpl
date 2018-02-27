<div class="form-group">
    <label for="title">{% lang newsletter_title = 'Tiêu đề' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
    <input type="text" class="form-control inputSlug" id="title" name="title" placeholder="" value="{{ item.getTitle }}">
</div>
{% for lang in LANG.getAll(true) if LANG.getContentLanguage.getId != lang.getId %}
    <div class="form-group">
        <label for="title_{{ lang.getCode }}">{% lang newsletter_title = 'Tiêu đề' %} {{ lang.getName }}</label>
        <input type="text" class="form-control inputSlug" id="title_{{ lang.getCode }}" name="title_{{ lang.getCode }}" placeholder="" value="{{ item.getTitleLang(lang.getCode) }}">
    </div>
{% endfor %}
<div class="form-group">
    <label for="intro">{% lang newsletter_intro = 'Giới thiệu' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
    <textarea rows="3" class="form-control vcms-rte" id="intro" name="intro" placeholder="">{{ item.getIntro|raw }}</textarea>
</div>
{% if SETTING.s('newsletter_show_order', 0) %}
    <div class="form-group">
        <label for="order">{% lang newsletter_order = 'Thứ tự' %}</label>
        <input type="text" class="form-control" id="order" name="order" value="{{ item.getOrder }}">
        <p class="help-block">{% lang newsletter_order_help = 'Dữ liệu hợp lệ là các chữ số từ 0-9, sắp xếp theo thứ tự giảm dần' %}</p>
    </div>
{% endif %}
<div class="form-group">
    <label>{% lang newsletter_publish = 'Đăng bản tin lên website' %}</label>
    <div class="checkbox">
        <label class="no-padding">
            <input type="radio" name="status" class="minimal" value="0"{{ item.getStatus == 0 or not item.getId ? ' checked' }}> {% lang newsletter_no = 'Không' %}
        </label>
        <label>
            <input type="radio" name="status" class="minimal" value="1"{{ item.getStatus == 1 ? ' checked' }}> {% lang newsletter_yes = 'Có' %}
        </label>
    </div>
</div>