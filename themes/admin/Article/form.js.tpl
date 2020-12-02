{% include 'Profile/form.select.js.tpl' %}
{% if article.getId %}
<script>
$(document).ready(function() {
    var $removeEditActionOnClosing = true;
    {% if editingPerson is not empty %}
    $removeEditActionOnClosing = false;
    $vsAdmin.blockPage(
        '<h4 class="text-yellow"><i class="fa fa-warning"></i> {% lang article_editing = '<b>%s</b> đang chỉnh sửa bài viết này' editingPerson.getFullname %}</h4>'
        + '<h2>{% lang article_editing_question = 'Bạn muốn lấy quyền chỉnh sửa?' %}</h2>'
        + '<div class="btn-group">'
        + '<a href="{{ MODULE_URL }}index" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>'
        + '<a id="btn-take-over" href="#" class="btn btn-primary"><i class="fa fa-arrow-circle-up"></i> {% lang global_btn_accept = 'Đồng ý' %}</a>'
        + '</div>'
    );

    $('body').on('click', '#btn-take-over', function() {
        $vsAdmin.post('{{ MODULE_URL }}takeOverAction', {
            data: { articleId: {{ article.getId }}},
            success: function() {
                $allowUpdate = true;
                $vsAdmin.unblockPage();
            },
            fail: function() {}
        });
    });

    {% endif %}
    $vsBrowser.close(function() {
        if(!$removeEditActionOnClosing) return;

        $vsAdmin.post('{{ MODULE_URL }}removeEditAction', {
            data: { articleId: {{ article.getId }}},
            success: function() {},
            fail: function() {}
        });
    });
});
</script>
{% endif %}

{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 1) %}
    {% include 'Attribute/form.input.js.tpl' %}
{% endif %}

{% set categoryPrefix = 'articles_' %}
{% set data = article %}
{% include 'Category/checklist.js.tpl' %}

{% if SETTING.s(REQUEST.vs(0)~'_has_related_article',0) %}
    {% include 'partials/ajax.modal.tpl'%}
    {# List articles javascript #}
    {% set articleContainerId = "article-list" %}
    {% include 'Article/list.articles.js.tpl' %}
{% endif %}

{% if SETTING.s(REQUEST.vs(0)~'_has_related_product',0) %}
    {% include 'partials/ajax.modal.tpl'%}
    {# List products javascript #}
    {% set productContainerId = "product-list" %}
    {% include 'Product/list.products.js.tpl' %}

<script>

$('#product-list').on('click','.remove-product',function(){
    var $productItem = $(this).parents('.product-item');
    {% if article.getId %}
    var $url = "{{ BASE_URL }}product/deleterelated/{{ article.getId }}";
    var $productId = $(this).data('id');
    $.get($url, { product_id: $productId, type: 'Article' })
    .done(function(data){
        if(data.status == false) notie.alert(3, data.message, 3);
        else $productItem.remove();
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
    {% else %} $productItem.remove();
    {% endif %}
});
</script>
{% endif %}

{% include 'File/Input/container.js.tpl' %}

{% if SETTING.s(REQUEST.vs(0) ~ '_show_tags', 0) %}
    {% include 'Tag/input.js.tpl' %}
{% endif %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-number-input/bootstrap-number-input.js" type="text/javascript"></script>
<script src="{{ GLOBAL_ASSETS_URL }}js/vs.system.js" type="text/javascript"></script>
<script src="{{ GLOBAL_ASSETS_URL }}js/vs.browser.js" type="text/javascript"></script>
<script src="{{ GLOBAL_ASSETS_URL }}js/vs.url.js" type="text/javascript"></script>
<script>
// Delcare allow update variable
var $allowUpdate = {{ editingPerson is not empty?'false':'true' }};
// Flag to check if user has input any data
var $hasInput = false;
$(document).ready(function(){
    $vsAdmin.selectSearch({
            container: $('.article-faqs'),
            url: '{{ BASE_URL }}faqs/suggest',
            tags: false,
            multiple: false
        });
    $('.form-control').keyup(function() {
        $hasInput = true;
    });

    // Set interval for auto update (auto save article)
    var $intervalUpdate = setInterval(function() {
        if(!$hasInput) return;
        if(!$allowUpdate) return;

        $('#btn-submit').prop('disabled', true).text('{% lang global_btn_auto_saving = 'Đang lưu' %}');
        $vsAdmin.post('{{ MODULE_URL }}update', {
            data: $('#frm-article').serialize(),
            success: function($response) {
                if($response.isTakenOver == true) {
                    clearInterval($intervalUpdate);
                    $vsAdmin.blockPage(
                        '<h4 class="text-yellow"><i class="fa fa-warning"></i> <b>' + $response.takener + '</b>{% lang article_taken_over = 'đã lấy quyền chỉnh sửa và đang chỉnh sửa bài viết này' %}</h4>'
                        + '<p>{% lang article_taken_over_message = 'Bài viết của bạn đã được lưu thành một phiên bản trong lịch sử bài viết để có thể xem và phục hồi' %}'
                        + '<div class="btn-group">'
                        + '<a href="{{ MODULE_URL }}index" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>'
                        + '</div>'
                    );
                }
                if($('#article-id').val() == '' && $response.data.articleId > 0) {
                    $('#article-id').val($response.data.articleId);
                    $vsURL.change('{{ MODULE_URL }}edit/' + $response.data.articleId);
                }

                $('#btn-submit').prop('disabled', false).html('<i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}');
                // Change input state
                $hasInput = false;
            },
            fail: function() {}
        });
    }, 10000); // 10 seconds

    $('.ch-count').keyup(function(){
        var $id = $(this).attr('id');
        var $maxLength = $(this).data('max-length');
        var $length = $(this).val().length;
        var $counter = $('#'+$id+'_count');
        $counter.text($length);
        if($length > $maxLength) {
            $counter.removeClass('text-green');
            $counter.addClass('text-red');
        }
        else {
            $counter.removeClass('text-red');
            $counter.addClass('text-green');
        }
    });
    $('#date_choose').change(function() {
        if($(this).is(':checked')) {
            $('#datepicker').focus();
        }
    });
    $('#order').bootstrapNumber();
    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
</script>
{% include 'partials/date.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
{% if not article.getId %}
{% include 'partials/slug.tpl' %}
{% endif %}
{% if SETTING.s('seo_enable_hreflang', 0) %}
{% include 'Article/form.js.hreflang.tpl' %}
{% endif %}
