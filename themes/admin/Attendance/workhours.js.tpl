<script src="{{ VENDOR_THEME_URL }}bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('.workhour-time').timepicker({
        showMeridian: false
    });
});

$('body').on('click', '.workhour-btn-add', function(){
    var $differ = $.Deferred();
    var $selector = $(this);
    var $selectProduct = null;

    $differ.done(function(){
        var $row = $selector.parents('tr');
        var $newRow = $row.clone();
        // Make select function for select user
        $newRow.find('.vs-select').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $select.select2();
        });
        $newRow.find('input.workhour-title').val('');
        $newRow.find('input.workhour-time').timepicker({
            showMeridian: false
        });
        $selector.parents('tbody').append($newRow);
    });

    $differ.resolve();

    // Change plus button to delete button
    $(this).replaceWith($('<button title="{% lang employee_workhour_btn_delete_title = 'Xoá thời gian làm việc này' %}" type="button" class="workhour-btn-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
    $vsAdmin.resetNumber('.workhour-no');
});
</script>
