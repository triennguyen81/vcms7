{% set helper_url = REQUEST.vs() %}
<div id="modal-helper" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body">
        {% include 'Helper/form.tpl' %}
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
{% include 'partials/rte.tpl' %}
