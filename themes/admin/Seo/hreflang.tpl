<table class="table table-hover table-striped" style="max-width: 700px">
    <thead>
        <tr>
            <th style="width: 30px">STT</th>
            <th style="width: 120px">Ngôn ngữ</th>
            <th>Đối tượng</th>
        </tr>
    </thead>
    <tbody>
        {% set contentLanguage = LANG.getContentLanguage %}
        {% set isEmptyHreflangs = hreflangs is empty %}
        {% for language in LANGUAGES %}
            {% set hreflang = hreflangs[language.getCode] %}
        <tr>
            <td align="right">{{ loop.index }}</td>
            <td>{{ language.getName }}</td>
            <td>
                {% if contentLanguage.getId == language.getId %}
                <strong><em>Bài viết hiện tại</em></strong>
                {% else %}
                <select{% if isEmptyHreflangs %} name="hreflangs[{{ language.getCode }}]"{% endif %} data-placeholder="Tìm & chọn đối tượng" class="hreflang-select-object{% if not isEmptyHreflangs %} hreflang-select-autosave{% endif %}" style="width: 100%">
                    <option></option>
                    {% if hreflang is not empty %}
                    <option value="{{ hreflang.getId }}" selected>{{ hreflang.getObject.getTitle }}</option>
                    {% endif %}
                </select>
                {% endif %}
            </td>
        </tr>
        {% endfor %}
    </tbody>
</table>
