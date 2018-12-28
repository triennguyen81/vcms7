<div id="article-info" class="tab-pane active">
    <div class="row">
        <div class="col-md-9">
            <div class="row">
                <div class="col-lg-3 col-xs-5 form-group">
                    <label for="first-name">{% lang hospital_doctor_first_name = 'Tên' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="doctor-input-slug form-control" id="first-name" name="first_name" placeholder="" value="{{ doctor.getFirstName }}" required>
                    <p class="help-block">{% lang hospital_doctor_firstname_help = 'Tên của bạn. Ví dụ: Tony.' %}</p>
                </div>
                <div class="col-lg-3 col-xs-7 form-group">
                    <label for="last-name">{% lang hospital_doctor_last_name = 'Họ' %}</label>
                    <input type="text" class="doctor-input-slug form-control" id="last-name" name="last_name" placeholder="" value="{{ doctor.getLastName }}">
                    <p class="help-block">{% lang hospital_doctor_lastname_help = 'Họ và chữ lót. Ví dụ: Nguyễn Văn.' %}</p>
                </div>
                <div class="col-lg-6 col-xs-7 form-group">
                    <label for="slug">SEO Link <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="doctor-return-slug form-control" id="slug" name="slug" placeholder="" value="{{ doctor.getSlug }}">
                    <p class="help-block">{% lang hospital_doctor_slug_help = 'Đường dẫn ứng dụng public' %}</p>
                </div>
                <div class="col-lg-4 col-xs-6 form-group">
                    <label>Học vị</label>
                    <input type="text" class="form-control" name="degree" placeholder="" value="{{ doctor.getDegree }}">
                    <p class="help-block">{% lang hospital_doctor_degree_help = 'Ví dụ: TS, GS, PGS,...' %}</p>
                </div>
                <div class="col-lg-4 col-xs-6 form-group">
                    <label>Chức vụ</label>
                    <input type="text" class="form-control" name="position" placeholder="" value="{{ doctor.getPosition }}">
                    <p class="help-block">{% lang hospital_doctor_position_help = 'Ví dụ: Trưởng khoa, Phó khoa,...' %}</p>
                </div>
                <div class="col-lg-4 col-xs-6 form-group">
                    <label>Ngôn ngữ</label>
                    <select name="languages[]" multiple class="vs-select" style="width: 100%;">
                        {% for language in LANG.getAll %}
                        <option value="{{ language.getId }}"{{ doctor.profile.hasLanguage(language)?' selected' }}>{{ LANG.t('language_name_'~language.getId, language.getName) }}</option>
                        {% endfor %}
                    </select>
                    <p class="help-block">{% lang hospital_doctor_position_help = 'Ví dụ: Trưởng khoa, Phó khoa,...' %}</p>
                </div>
                <div class="col-lg-12 form-group">
                    <label>Giới thiệu ngắn</label>
                    <textarea name="intro" class="vcms-rte" style="height: 200px;">{{ doctor.profile.getIntro }}</textarea>
                </div>
                <div class="col-lg-12 form-group">
                    <label>Chứng nhận</label>
                    <textarea name="certificate" class="vcms-rte" style="height: 200px;">{{ doctor.getCertificate }}</textarea>
                </div>
                <div class="col-lg-12 form-group">
                    <label>Kinh nghiệm</label>
                    <textarea name="experience" class="vcms-rte" style="height: 200px;">{{ doctor.getExperience }}</textarea>
                </div>
                <div class="col-lg-12 form-group">
                    <label>Chuyên môn</label>
                    <textarea name="expertise" class="vcms-rte" style="height: 200px;">{{ doctor.getExpertise }}</textarea>
                </div>
            </div>
            <div class="row">
                {% include 'Attribute/form.input.tpl' %}
            </div>
        </div>
        <div class="col-md-3">
            {% if SETTING.s(REQUEST.vs(0) ~ '_show_categories', 1) %}
                <div class="form-group">
                    <label>{% lang article_categories_id = 'Danh mục' %}</label>
                    {% set categoryPrefix = 'doctors_' %}
                    {% set data = doctor %}
                    {% include 'Category/checklist.tpl' %}
                </div>
            {% endif %}
            {% fileinput 'hospital_doctor' = doctor.getId group = 'image' responsive = false %}
            <div class="form-group">
                <label>{% lang article_status = 'Trạng thái' %}</label>
                <div class="checkbox">
                    <input type="radio" id="status" name="status" class="minimal" value="0" {% if doctor.getStatus == 0 %} checked {% endif %}> {% lang article_hide = 'Ẩn' %}
                    <br/>
                    <input type="radio" id="status" name="status" class="minimal" value="1" {% if not data or doctor.getStatus == 1 %} checked {% endif %}> {% lang article_active = 'Kích hoạt' %}
                </div>
            </div>
        </div>
    </div>
</div>
