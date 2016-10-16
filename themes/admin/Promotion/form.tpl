{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style type="text/css">
    .sticky-wrapper{
        width: 113px
    }
    #promotions_number_codes{
        width:100px;display: inline-block;float: left;margin-right: 10px
    }
    #code-one,#group-code-n{
        display: none;
    }
    .item-pr{
        border: 1px solid #bbb;
        padding:1px;
        display: inline-block;
        width: 100%
    }
    .item-pr img{
        display: inline-block;
        float: left;
    }
    .item-pr .intro{
        display: inline-block;
        width: calc(100% - 105px);
        padding-left: 10px;
    }
    #showcoden{
        margin-top: 20px;
    }
</style>
{% endblock %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý chương trình') }}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}new{%else%}edit{% endif %}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not edit %}{% lang promotion_create_title = 'Tạo chương trình mới' %}
                {% else %}{% lang promotion_edit_title = 'Chỉnh sửa chương trình: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>

            <div id="sticker" class="btn-group pull-right">
                <button type="submit" class="btn btn-primary">{% lang promotion_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'">{% lang promotion_cancel = 'Bỏ qua' %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="row">
                <div class="col-md-6"><!--md-6 title-->
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label for="promotions_title">{% lang promotion_title = 'Tiêu đề' %} <small class="label bg-red">{% lang promotion_required = 'Bắt buộc' %}</small></label>
                            <input type="text" class="form-control inputSlug" id="promotions_title" name="promotions_title" placeholder="{% lang noedit promotion_title_placeholder = 'Nhập vào tên chương trình' %}" value="{{ data.getTitle }}">
                            <p class="help-block">{% lang promotion_title_help = "Ví dụ: Chương trình khuyến mãi 25% Noel 2016" %}.</p>
                        </div>
                        <div class="form-group col-md-6">
                            <label>{% lang promotion_type = 'Hình thức khuyến mãi' %}</label>
                            <select class="form-control" name="promotions_type">
                                <option value="0">{% lang promotion_type_select = "---Chọn hình thức---" %}</option>
                                {% for key,type in types %}
                                    <option{%if edit and data.getType==key %} selected{%endif%} value="{{key}}">{{ LANG.t('promotion_type_'~key, type) }}</option>
                                {% endfor %}
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>{% lang promotion_min_value='Giá trị thấp nhất' %}</label>
                            <div class="input-group">
                                <input type="text" value="{{ data.getValue }}" name="promotions_value" class="vsnumber form-control">
                                <span class="input-group-addon">{% lang product_currency_default = 'đ' %}</span>
                            </div>
                            <p class="help-block">{% lang promotion_min_value_help = "Giá trị thấp nhất áp dụng chương trình" %}.</p>
                        </div>
                        <div class="form-group col-md-6">
                            <label>{% lang promotion_apply_type = 'Hình thức áp dụng' %}</label>
                            <select class="form-control" name="promotions_type">
                                <option value="0">{% lang promotion_type_select = "---Chọn hình thức---" %}</option>
                                {% for key,type in types %}
                                    <option{%if edit and data.getType==key %} selected{%endif%} value="{{key}}">{{ LANG.t('promotion_type_'~key, type) }}</option>
                                {% endfor %}
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>{% lang promotion_value='Giá trị khuyến mãi' %}</label>
                            <input type="text" value="{{ data.getValue }}" name="promotions_value" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>{% lang promotion_type_code='Loại Mã khuyến mãi' %}</label>
                            <select id="type-code" class="form-control" name="promotions_type">
                                <option value="0">{% lang promotion_type_code_chose='---Chọn loại mã khuyến mãi---'%}</option>
                                {% for key,typ in typeCode %}
                                    <option {%if edit and data.getType==key %} selected {%endif%} value="{{key}}">{{typ}}</option>
                                {% endfor %}
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>{% lang promotion_status = 'Trạng thái' %}</label>
                            <div class="checkbox">
                                <input type="hidden" name="promotions_status" value="0">
                                <input type="checkbox" id="articles_status" name="promotions_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {% lang promotion_active = 'Kích hoạt' %}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row picker-container">
                        <div class="form-group col-md-6">
                            <label>{% lang promotion_start_day = "Thời gian bắt đầu" %}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input {% if edit %} value="{{data.startDay | slice(0,10)}}" {%endif%} type="text" name="promotions_start_date" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format',"dd/mm/yyyy") }}" />
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label>{% lang promotion_end_day = "Thời gian kết thúc" %}</label>
                            <div class="input-group">
                                <div class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </div>
                                <input {% if edit %}  value="{{data.endDay | slice(0,10)}}" {%endif%} type="text" name="promotions_end_date" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format',"dd/mm/yyyy") }}" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <div class="input-group bootstrap-timepicker timepicker">
                                <div class="input-group-addon">
                                    <i class="fa fa-clock-o"></i>
                                </div>
                                <input id="timepicker" {% if edit %} value="{{data.startDay | slice(11,8)}}" {%endif%} type="text" name="promotions_start_time" class="form-control" />
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <div class="input-group bootstrap-timepicker timepicker">
                                <div class="input-group-addon">
                                    <i class="fa fa-clock-o"></i>
                                </div>
                                <input id="timepicker2" {% if edit %} value="{{data.endDay | slice(11,8)}}" {%endif%} type="text" name="promotions_end_time" class="form-control" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label for="promotions_intro">{% lang promotion_intro = 'Giới thiệu ngắn' %}</label>
                            <textarea rows="3" class="form-control" id="articles_intro" name="promotions_intro" placeholder="{% lang noedit promotion_intro_placeholder = 'Nhập vào mô tả chương trình' %}">{{ data.getIntro }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="form-group col-md-12" id="group-code-n">
                <a id="chose-product" class="btn btn-primary">{% lang promotion_select_product ='Chọn sản phẩm' %}</a>
                <a id="creatcode-n" class="btn btn-primary">{% lang promotion_create_code ='Tạo Mã' %}</a>
                <div id="showcoden" class="row"></div>
            </div>
            <div id="code-one"><!--code-one-->
               <div class="form-group col-md-6">
                    <label>{% lang promotion_quantity_code_label ='Nhập số lượng mã khuyến mãi cần tạo'%}</label>
                    <input type="number"  class="form-control inputSlug" name="promotions_number_codes" id="promotions_number_codes" min="1">
                    <a id="create-code-one" class="btn btn-primary">{% lang promotion_create_code ='Tạo Mã' %}</a>
                </div>
                <div class="col-md-12" id="codes-show"></div>
                <div class="col-md-12" id="codes-show-edit">
                    {%if edit%}{% include 'Promotion/code.tpl' %}{%endif%}
                </div>
            </div><!--code-one-->
        </div><!-- /.box-body -->
        {% if data.getId %}<input type="hidden" id="articles_id" name="promotions_id" value="{{ data.getId }}" />{% endif %}
    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/filer.tpl' %}
{% include 'Promotion/listproduct.tpl' %}
<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-number-input/bootstrap-number-input.js" type="text/javascript"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
// autoNumeric with defaults
$('.vsnumber').autoNumeric('init');
$("#sticker").sticky({topSpacing: 60, zIndex: 999});
//select product
$('#list_products').select2({
    language: 'vi',
    ajax: {
        url: "{{ REQUEST.r }}product/searchByTitle",
        dataType: 'json',
        delay: 500,
        tags: true,
        data: function (params) {
            return {
                kw: params.term, // search term
                page: params.page
            };
        },
        processResults: function (data, params) {
            // parse the results into the format expected by Select2
            // since we are using custom formatting functions we do not need to
            // alter the remote JSON data, except to indicate that infinite
            // scrolling can be used
            params.page = params.page || 1;

            return {
                results: data,
                pagination: {
                    more: (params.page * 30) < data.total_count
                }
            };
        },
        cache: true
    },
    escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
    minimumInputLength: 1,
    templateResult: formatProduct, // omitted for brevity, see the source of this page
    templateSelection: formatProductSelection // omitted for brevity, see the source of this page
});

function formatProduct (product) {
    var markup = '';

    if (product['image'] != undefined && product['title'] != undefined) {
        markup = "<div class='select2-result-product clearfix'>" +
        "<div class='select2-result-product__avatar'><img src='" + product['image'] + "' /></div>" +
        "<div class='select2-result-product__meta'>" +
        "<div class='select2-result-product__title'>" + product['title'] + "</div>";
    } else {
        if (product['error'] != undefined) {
            markup = "<div class='select2-result-product clearfix'>" + product['error'] + "</div>";
        } else {
            markup = '{% lang global_find_not_found = "Không tìm thấy kết quả nào phù hợp." %}';
        }
    }

    return markup;
}

function formatProductSelection (product) {
    return product['title'];
}
</script>
<!--selsect type code-->
<script type="text/javascript">
    $("#type-code").change(function(){
        if($(this).val()=='2')
        {
            $('#group-code-n').css('display','block');
            $('#code-one').css('display','none');
        }
        if($(this).val()=='1')
        {
            $('#code-one').css('display','block');
            $('#group-code-n').css('display','none');
        }
    });
</script>
<!--Creat code-->
<script type="text/javascript">
    $("#create-code-one").click(function(){
        var num=$('#promotions_number_codes').val();
        if(num==''){
            alert('{% lang promotion_no_quatity="Bạn chưa nhập số lượng mã"%}');
            return false;
        }
        if(parseInt(num)<1){
            alert('{% lang promotion_quatity_code_less_1="Số lượng mã không được nhỏ hơn 1"%}');
            return false;
        }
        $.ajax({url: "{{ REQUEST.r }}/promotion/creatcode/"+ num, success: function(result){
            $("#codes-show").html(result);
        }});
    });

    $("#creatcode-n").click(function(){
        // var flag=0;
        // $('#list_products option').each(function() {
        //     flag=1;
        // });
        // if(flag==0){
        //     alert("{% lang promotion_not_chose_product='Bạn chưa chọn sản phẩm'%}");
        //     return false;
        // }
        // var string='';
        $.post("{{ REQUEST.r }}promotion/creatCodeN", $('#showcoden input').serialize(),function(data, status){
            $("#showcoden").html(data);
        });
    });
</script>
{% include 'partials/daterange.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
{% endblock %}
