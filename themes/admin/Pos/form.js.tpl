<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script src="{{ GLOBAL_ASSETS_URL }}js/vs.string.js" type="text/javascript"></script>
<script type="text/javascript">
$("#sticker").sticky({topSpacing: 60, zIndex: 999});
// Initialize select search for user and product
var $userIgnoreIds = '{{ (pos.users|keys)|join(',') }}';
var $userSearchData = {
    container: $('.pos-select-user'),
    url: '{{ BASE_URL }}admin/suggest',
    ignoreIds: function() {
        return $userIgnoreIds;
    }
}

var $productIgnoreIds = '{% for target in pos.targets %}{{ target.getProductId }}{% if not loop.last %},{% endif %}{% endfor %}';
var $productSearchData = {
    container: $('.select-product'),
    url: '{{ BASE_URL }}product/suggest',
    ignoreIds: function() {
        return $productIgnoreIds;
    },
    displaySelectedMessage: true,
    language: {
        errorLoading: function() {
            return '{% lang product_search_not_found_message = 'Không tìm thấy sản phẩm. Bạn muốn thêm sản phẩm mới, <a class="create-product-link" href="#" data-toggle="modal" data-target="#modal-product" data-callback="targetCreateProduct">bấm vào đây</a>.' %}';
        },
        selectedMessage: function() {
            return '{% lang product_suggestion_seleted = 'Sản phẩm mà bạn nhập đã được thêm trước đây. Vui lòng kiểm tra danh sách đã nhập.' %}';
        }
    }
}

$(document).ready(function(){
    $vsAdmin.selectSearch($userSearchData);
    $vsAdmin.selectSearch($productSearchData);
});
/**
 * Warehouse functions.
 */
 // Synchronize input of deposit to quantity when typing
 $('body').on('keyup','.warehouse-deposit', function() {
     if($('#sync-deposit-quantity').is(':checked')) {
         $(this).parents('tr').find('.warehouse-quantity').val($(this).val());
     }
 });
/**
 * Target functions.
 */
// Toggle target type tab
$('.target-type').on('ifChecked', function(e) {
    $('.target-type-container').hide();
    $('#'+$(this).val()).show();
});

$('body').on('click','.create-product-link', function(){
    $('.select-product').select2('close');
});

var targetCreateProduct = function(data) {
    var $product = data.product;
    $lastSelect = $('.select-product').last();
    if($lastSelect.val() == '') {
        $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
        $lastSelect.val($product.id).trigger('change');
    }
    else {
        $('.btn-target-add').trigger('click');
        $lastSelect = $('.select-product').last();
        $lastSelect.select2({ data: [{ id: $product.id, text: $product.title }] });
        $lastSelect.val($product.id).trigger('change');
    }
};
// Auto save for old target
$('body').on('change','.target-autosave', function() {
    var $url = '{{ MODULE_URL }}changetarget';
    var $input = $(this);
    $.post($url, { weekdays_target_id: $(this).data('id'), day: $(this).data('day'), target: $(this).val() })
    .done(function(data) {
        if(false == data.status) {
            var $message = $('<span class="text-red"/>');
            $message.text(data.message);
            $input.parent('td:nth-child(2)').append($message);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        var $message = $('<span class="text-red"/>');
        $message.text(textStatus);
        $input.parent('td:nth-child(2)').append($message);
    });
});

// Auto save product for old target
$('body').on('change','.product-autosave', function() {
    var $url = '{{ MODULE_URL }}changeproduct';
    var $select = $(this);
    $.post($url, { target_id: $(this).data('id'), product_id: $(this).val() })
    .done(function(data) {
        if(false == data.status) {
            var $message = $('<span class="text-red"/>');
            $message.text(data.message);
            $select.parent('td').append($message);
        }
        else {
            $select.attr('data-product-id', $select.val());
        }
    })
    .fail(function( jqXHR, textStatus ) {
        var $message = $('<span class="text-red"/>');
        $message.text(textStatus);
        $select.parent('td').append($message);
    });
});

$('body').on('change','.select-product', function() {
    // When ignore ids is empty
    if($vsSystem.isEmpty($productIgnoreIds)) {
        $productIgnoreIds = $(this).val();
    }
    else {
         if($vsSystem.isEmpty($(this).data('product-id'))) {
             $productIgnoreIds += ',' + $(this).val();
         }
         else {
             $productIgnoreIds = $vsString.replace($(this).data('product-id'), $(this).val(), $productIgnoreIds, ',');
         }
    }

    $(this).attr('data-product-id', $(this).val());
});

$('body').on('click','.btn-target-delete', function(){
    var $row = $(this).parents('tr');

    $productIgnoreIds = $vsString.remove($(this).data('id'), $productIgnoreIds, ',');
    // For editing
    if($vsSystem.isDefined($(this).data('id'))) {
        var $url = '{{ MODULE_URL }}removetarget';

        $.post($url, { target_id: $(this).data('id') })
        .done(function(data) {
            if(false == data.status) {
                var $message = $('<span class="text-red"/>');
                $message.text(data.message);
                $row.children('td:nth-child(2)').append($message);
            }
            else {
                $row.remove();
                $vsAdmin.resetNumber('.target-no');
            }
        })
        .fail(function( jqXHR, textStatus ) {
            var $message = $('<span class="text-red"/>');
            $message.text(textStatus);
            $row.children('td:nth-child(2)').append($message);
        });
    } else {
        $row.remove();
        $vsAdmin.resetNumber('.target-no');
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
            $selectProduct.attr('data-product-id','');
        });
        $newRow.find('input').val('');
        $selector.parents('tbody').append($newRow);
    }).done(function(){
        $productSearchData.container = $selectProduct;
        $vsAdmin.selectSearch($productSearchData);
    });

    $differ.resolve();

    // Change plus button to delete button
    $(this).replaceWith($('<button title="{% lang pos_btn_delete_target_title = 'Xoá chỉ tiêu cho sản phẩm này' %}" type="button" class="btn-target-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
    $vsAdmin.resetNumber('.target-no');
});
/**
 * Role functions.
 */
$('body').on('change','.group-autosave', function() {
    var $url = '{{ MODULE_URL }}changegroup';
    var $select = $(this);
    $.post($url, { pos_id: $(this).data('id'), user_id: $(this).data('user-id'), group_id: $(this).val() })
    .done(function(data) {
        if(false == data.status) {
            var $message = $('<span class="text-red"/>');
            $message.text(data.message);
            $select.parent('td').append($message);
        }
        else {
            $select.attr('data-current-user-id', $select.val());
            $select.attr('data-user-id', $select.val());
            $($select.data('group-target')).attr('data-user-id',$select.val());
        }
    })
    .fail(function( jqXHR, textStatus ) {
        var $message = $('<span class="text-red"/>');
        $message.text(textStatus);
        $select.parent('td').append($message);
    });
});

$('body').on('change','.user-autosave', function() {
    var $url = '{{ MODULE_URL }}changeuser';
    var $select = $(this);
    $.post($url, { pos_id: $(this).data('id'), user_id: $(this).data('current-user-id'), new_user_id: $(this).val() })
    .done(function(data) {
        if(false == data.status) {
            var $message = $('<span class="text-red"/>');
            $message.text(data.message);
            $select.parent('td').append($message);
        }
        else {
            $select.attr('data-current-user-id', $select.val());
            $select.attr('data-user-id', $select.val());
            $($select.data('group-target')).attr('data-user-id',$select.val());
        }
    })
    .fail(function( jqXHR, textStatus ) {
        var $message = $('<span class="text-red"/>');
        $message.text(textStatus);
        $select.parent('td').append($message);
    });
});

/**
 * Action called when user selected.
 */
$('body').on('change','.pos-select-user', function() {
    if($userIgnoreIds == '') $userIgnoreIds = $(this).val();
    else {
         if(false == $vsSystem.isDefined($(this).data('user-id'))) {
            $userIgnoreIds += ',' + $(this).val();
         }
         else {
            $userIgnoreIds = $vsString.replace($(this).data('user-id'), $(this).val(), $userIgnoreIds, ',');
         }
    }

    $(this).data('user-id', $(this).val());
});

/**
 * Action call when click delete role row button.
 */
$('body').on('click','.pos-role-btn-delete', function(){
    var $row = $(this).parents('tr');
    var $btnDetele = $(this);

    $row.find('.pos-select-user').each(function() {
        $userIgnoreIds = $vsString.remove($(this).data('user-id'), userIgnoreIds, ',');
        // For editing
        if($vsSystem.isDefined($btnDetele.data('id'))) {
            var $url = '{{ MODULE_URL }}removerole';

            $vsAdmin.post($url, {
                data: { pos_id: $(this).data('id'), user_id: $(this).val() },
                success: function($response) {
                    $row.remove();
                    $vsAdmin.resetNumber('.pos-role-no');
                },
                fail: function($response) {
                    var $message = $('<span class="text-red"/>');
                    $message.text($response.message);
                    $row.children('td:nth-child(2)').append($message);
                }
            });
        } else {
            $row.remove();
            $vsAdmin.resetNumber('.pos-role-no');
        }
    });
});

/**
 * Action called when click on add new row for assign role.
 */
$('body').on('click','.pos-role-btn-add',function(){
    var $differ = $.Deferred();
    var $selector = $(this);
    var $selectUser = null;
    var $selectGroup = null;

    $differ.done(function(){
        var $row = $selector.parents('tr');
        var $newRow = $row.clone();
        // Make select function for select user
        $newRow.find('.pos-select-user').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectUser = $select;
            $selectUser.data('user-id', '');
        });
        // Make select function for select group
        $newRow.find('.pos-select-group').each(function(){
            var $select = $(this).clone();
            $select.removeClass('select2-hidden-accessible');
            $select.attr('aria-hidden',false);
            $(this).parent().html($select);
            $selectGroup = $select;
        });
        $selector.parents('tbody').append($newRow);
    }).done(function(){
        $userSearchData.container = $selectUser;
        $vsAdmin.selectSearch($userSearchData);
        $selectGroup.select2();
    });

    $differ.resolve();

    // Change plus button to delete button
    $(this).replaceWith($('<button title="{% lang pos_btn_delete_role_title = 'Xoá vai trò này trong cửa hàng' %}" type="button" class="btn-role-delete btn btn-danger"><i class="fa fa-close"></i></button>'));
    $vsAdmin.resetNumber('.pos-role-no');
});

/**
 * Callback function after admin created.
 * @param  {Object} data - Data of created admin.
 */
var adminCreateCallback = function($data) {
    var $admin = $data.admin;
    $lastSelect = $('.pos-select-user').last();
    // If last select has been selected admin, create new row
    if($lastSelect.val() != '') {
        // Create new row
        $('.pos-role-btn-add').trigger('click');
        $lastSelect = $('.pos-select-user').last();
    }

    $lastSelect.select2({ data: [{ id: $admin.id, text: $admin.first_name + ' ' + $admin.last_name }] });
    $lastSelect.val($admin.id).trigger('change');
    // Reset modal
    $('#modal-admin').modal('hide');
    $('#frm-admin').trigger('reset');
};

// Pos form validate
$("#frm-pos").validate({
    rules: {
        name: {
            required: true
        }
    },
    messages: {
        name: {
            required: "{% lang noedit pos_require_title = 'Bạn chưa nhập vào tên cửa hàng' %}",
        }
    }
});
</script>
