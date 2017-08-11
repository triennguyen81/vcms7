<script type="text/javascript">
$("#frm-store").validate({
    rules: {
        name: {
            required: true
        }
    },
    messages: {
        name: {
            required: "{% lang noedit store_require_title = 'Bạn chưa nhập vào tên cửa hàng' %}",
        }
    }
});

$('body').on('click','.btn-target-add',function(){
    var $differ = $.Deferred();
    var $selector = $(this);
    var $selectProduct = null;

    $differ.done(function(){
        var $row = $selector.parents('tr');
        var $newRow = $row.clone();
        // Make select function for select user
        $newRow.find('.select-product').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectProduct = $select;
        });
        $selector.parents('tbody').append($newRow);
    }).done(function(){
        $vsAdmin.selectSearch({
            container: $selectProduct,
            url: '{{ BASE_URL }}product/suggest',
        });
    });

    $differ.resolve();

    // Change plus button to delete button
    $(this).replaceWith($('<button title="{% lang store_btn_delte_target_title = 'Xoá chỉ tiêu cho sản phẩm này' %}" type="button" class="btn-target-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
    $vsAdmin.resetNumber('.target-no');
});

$(document).ready(function(){
    $vsAdmin.selectSearch({
        container: $('.select-user'),
        url: '{{ BASE_URL }}admin/suggest',
    });
    $vsAdmin.selectSearch({
        container: $('.select-product'),
        url: '{{ BASE_URL }}product/suggest',
    });
});

$('body').on('click','.btn-role-delete', function(){
    $(this).parents('tr').remove();
    $vsAdmin.resetNumber('.role-no');
});

$('body').on('click','.btn-role-add',function(){
    var $differ = $.Deferred();
    var $selector = $(this);
    var $selectUser = null;
    var $selectGroup = null;

    $differ.done(function(){
        var $row = $selector.parents('tr');
        var $newRow = $row.clone();
        // Make select function for select user
        $newRow.find('.select-user').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectUser = $select;
        });
        // Make select function for select group
        $newRow.find('.select-group').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectGroup = $select;
        });
        $selector.parents('tbody').append($newRow);
    }).done(function(){
        $vsAdmin.selectSearch({
            container: $selectUser,
            url: '{{ BASE_URL }}admin/suggest',
        });
        $selectGroup.select2();
    });

    $differ.resolve();

    // Change plus button to delete button
    $(this).replaceWith($('<button title="{% lang store_btn_delete_role_title = 'Xoá vai trò này trong cửa hàng' %}" type="button" class="btn-role-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
    $vsAdmin.resetNumber('.role-no');
});

var $adminQuickCreateCallback = function(data) {
    var $admin = data.admin;
    $lastSelect = $('.select-user').last();
    if($lastSelect.val() == '') {
        $lastSelect.select2({ data: [{ id: $admin.id, text: $admin.first_name + ' ' + $admin.last_name }] });
        $lastSelect.val($admin.id).trigger('change');
    }
    else {
        $('.btn-role-add').trigger('click');
        $lastSelect = $('.select-user').last();
        $lastSelect.select2({ data: [{ id: $admin.id, text: $admin.first_name + ' ' + $admin.last_name }] });
        $lastSelect.val($admin.id).trigger('change');
    }

    $('#modal-admin').modal('hide');
    $('#frm-admin').trigger('reset');
};

var $productQuickCreateCallback = function(data) {
    var $product = data.product;
    $lastSelect = $('.select-product').last();
    if($lastSelect.val() == '') {
        $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
        $lastSelect.val($product.id).trigger('change');
    }
    else {
        $('.btn-role-add').trigger('click');
        $lastSelect = $('.select-user').last();
        $lastSelect.select2({ data: [{ id: $product.id, text: $admin.title }] });
        $lastSelect.val($product.id).trigger('change');
    }

    $('#modal-product').modal('hide');
    $('#frm-product').trigger('reset');
};
</script>
