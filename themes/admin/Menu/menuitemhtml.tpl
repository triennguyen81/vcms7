{{ menuitem.getTitle }}
<div class="btn-group btn-group-xs pull-right">
    <a disabled class="btn-default btn">{{ menuitem.getObjectType }}</a>
    <a data-id="{{ menuitem.getId }}" class="btn-edit btn btn-info"><i class="clickable fa fa-edit"></i></a>
    <a class="btn btn-danger"><i class="clickable fa fa-remove"></i></a>
</div>
<script type="text/javascript">
$('.btn-edit').click(function() {
    editItem($(this));
});
</script>
