{#
* Usage:
* 1. Copy this file to partials folder of using theme.
* 2. Put the code {% include 'partials/link.rel.tpl' %} below <base> tag on the <head> of layout.tpl.
* 3. Remember to remove the <link href="{{ CANONICAL }}" rel="canonical"> in layout.tpl.
#}
{% if SETTING.s('global_favicon', '') is not empty %}
<link rel="icon" href="{{ ROOT_URL }}{{ SETTING.s('global_favicon', '') }}" type="image/png">
{% endif %}
<link href="{{ CANONICAL }}" rel="canonical">
{# Uncomment this if there is AMP version enabled #}
{# <link href="{{ AMP_URL }}" rel="amphtml"> #}

{# for prev & next #}
{% if PAGING.hasBuilt is not empty %}
    {% set currentPage = PAGING.getCurrentPage %}
    {% set pagingURL = CANONICAL|replace({'?page=':'',currentPage:''}) %}
    {% if PAGING.getCurrentPage > 2 %}<link rel="prev" href="{{ pagingURL }}?page={{ PAGING.getCurrentPage - 1 }}" />{% endif %}
    {# First page doesn't have `page` parameter #}
    {% if PAGING.getCurrentPage == 2 %}<link rel="prev" href="{{ pagingURL }}" />{% endif %}
    {% if PAGING.isLastPage %}<link rel="next" href="{{ pagingURL }}?page={{ PAGING.getCurrentPage + 1 }}" />{% endif %}
{% endif %}
