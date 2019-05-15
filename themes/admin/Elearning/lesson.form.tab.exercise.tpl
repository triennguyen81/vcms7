{% if SETTING.s(REQUEST.vs(0) ~ '_has_related_exercises',0) %}
<div id="exercises" class="tab-pane">
    {% set exerciseObject = lesson %}
    {% include 'Elearning/exercise.tab.content.tpl' %}
</div>
{% endif %}
