{#
* Usage:
* 1. Copy this file to partials folder of using theme.
* 2. Put the code {% include 'partials/link.rel.tpl' %} below <base> tag on the <head> of layout.tpl.
* 3. Remember to remove the <link href="{{ CANONICAL }}" rel="canonical"> in layout.tpl.
#}
<link href="{{ CANONICAL }}" rel="canonical">
{# Uncomment this if there is AMP version enabled
<link href="{{ AMP_URL }}" rel="amphtml">
#}
{# for prev & next #}
{% if paging is not empty %}
    {% set currentPage = REQUEST.get('page') is not empty?REQUEST.get('page'):1 %}
    {% set pagingURL = CANONICAL|replace({'?page=':'',currentPage:''}) %}
    {% if currentPage > 2 %}<link rel="prev" href="{{ pagingURL }}?page={{ currentPage-1 }}" />{% endif %}
    {# First page doesn't have `page` parameter #}
    {% if currentPage == 2 %}<link rel="prev" href="{{ pagingURL }}" />{% endif %}
    {% if currentPage < paging|last %}<link rel="next" href="{{ pagingURL }}?page={{ currentPage+1 }}" />{% endif %}
{% endif %}
