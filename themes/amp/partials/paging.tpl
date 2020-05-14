{% set pagingURL = BASE_URL ~ REQUEST.get('vs') %}
{% if PAGING.hasBuilt %}
<nav class="pagination">
    {% for key, page in PAGING.getElements %}
        {% if key == 'first' %}
            <a  class="btn btn-sm btn-blue-skype{{ PAGING.getCurrentPage == 1 ? ' active' }}" href="{{ pagingURL }}" title="{{ LANG.t('global_paging_first', 'Trang đầu') }}">
            <i class="fa fa-angle-double-left"></i>
            </a>
        {% elseif key =='last' %}
            <a  class="btn btn-sm btn-blue-skype{{ PAGING.getCurrentPage == page ? ' active' }}" href="{{ pagingURL }}?page={{ page }}" title="{{ LANG.t('global_paging_last', 'Trang cuối') }}">
                <i class="fa fa-angle-double-right"></i>
            </a>
        {% elseif page == '...' %}
            <button class="btn btn-sm btn-light" disabled>...</button>
        {% else %}
            <a class="btn btn-sm btn-blue-skype{{ PAGING.getCurrentPage == page ? ' active' }}" href="{{ pagingURL }}{{ page==1?'':'?page='~page }}" title="{{ LANG.t('global_paging_no', 'Trang') }} {{ page }}">
                {{ page }}
            </a>
        {% endif %}
    {% endfor %}
</nav>
<div class="clearfix"></div>
{% endif %}