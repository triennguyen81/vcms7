{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style type="text/css">
    .sticky-wrapper{
        width: 113px
    }
    #events_number_codes{
        width:100px;display: inline-block;float: left;margin-right: 10px
    }
    #code-one{
        display: none;
    }
    #creatcode-n{
        display: none;
    }
</style>
{% endblock %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý sự kiện') }}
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
                {% if not edit %}{% lang event_create_title = 'Tạo sự kiện mới' %}
                {% else %}{% lang event_edit_title = 'Chỉnh sửa sự kiện: ' %} <b>{{ data.getTitle }}</b>{% endif %}
            </h3>

            <div id="sticker" class="btn-group pull-right">
                <button type="submit" class="btn btn-primary">{% lang event_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'">{% lang event_cancel = 'Bỏ qua' %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="col-md-6"><!--md-6 title-->
                <div class="row">
                    <div class="form-group col-md-12">
                        <label for="events_title">{% lang event_title = 'Tiêu đề' %} <small class="label bg-red">{% lang event_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control inputSlug" id="events_title" name="events_title" placeholder="{% lang noedit event_title_placeholder = 'Nhập vào tên sự kiện' %}" value="{{ data.getTitle }}">
                    </div>
                    <div class="form-group col-md-12">
                        <label for="events_intro">{% lang event_intro = 'Giới thiệu ngắn' %}</label>
                        <textarea rows="3" class="form-control" id="articles_intro" name="events_intro" placeholder="">{{ data.getIntro }}</textarea>
                    </div>
                    <div class="form-group col-md-12">
                        <label for="list_products">{% lang event_select_product = 'Chọn sản phẩm' %}</label>
                        <select disabled id="list_products" name="list_products[]" class="form-control" multiple="multiple">
                        {% for key, product in products %}
                            <option value="{{ product.getId }}" selected="selected" title="{{ product.getTitle }}">{{ product.getTitle }}</option>
                        {% endfor %}
                        </select>
                    </div>
                    <div id="code-one"><!--code-one-->
                       <div class="form-group col-md-6">
                            <label>{% lang event_quantity_code_label ='Nhập số lượng mã khuyến mãi cần tạo'%}</label>
                            <input type="number"  class="form-control inputSlug" name="events_number_codes" id="events_number_codes" min="1">
                            <a id="create-code-one" class="btn btn-primary">{% lang event_create_code ='Tạo Mã' %}</a>
                        </div>
                        <div class="col-md-12" id="codes-show"></div>
                        <div class="col-md-12" id="codes-show-edit">
                            {%if edit%}{% include 'Event/code.tpl' %}{%endif%}
                        </div>
                    </div><!--code-one-->
                    <div class="form-group col-md-6">
                        <a id="creatcode-n" class="btn btn-primary">{% lang event_create_code ='Tạo Mã' %}</a>
                        <div id="showcoden"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3"><!--start day-->
                <div class="form-group">
                    <label>{% lang event_start_day = "Thời gian bắt đầu" %}</label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input id="datepicker" {% if edit %} value="{{data.startDay | slice(0,10)}}" {%endif%} type="text" name="events_start_date" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format',"dd/mm/yyyy") }}" />
                    </div>
                    <div class="input-group bootstrap-timepicker timepicker">
                        <div class="input-group-addon">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <input id="timepicker" {% if edit %} value="{{data.startDay | slice(11,8)}}" {%endif%} type="text" name="events_start_time" class="form-control" />
                    </div>
                </div>
                <div class="form-group">
                    <label>{% lang events_type='Loại Event' %}</label>
                    <select class="form-control" name="events_type">
                        {% for key,typ in type %}
                            <option {%if edit and data.getType==key %} selected {%endif%} value="{{key}}">{{typ}}</option>
                        {% endfor %}
                    </select>
                </div>
                <div class="form-group">
                    <label>{% lang events_value='Giá trị khuyến mãi' %}</label>
                    <input type="text" value="{{data.getValue}}" name="events_value" class="form-control">
                </div>                
            </div>
            <div class="col-md-3"><!--end day-->
                <div class="form-group">
                    <label>{% lang event_end_day = "Thời gian kết thúc" %}</label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <input {% if edit %}  value="{{data.endDay | slice(0,10)}}" {%endif%} type="text" name="events_end_date" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format',"dd/mm/yyyy") }}" />
                    </div>
                    <div class="input-group bootstrap-timepicker timepicker">
                        <div class="input-group-addon">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <input id="timepicker2" {% if edit %} value="{{data.endDay | slice(11,8)}}" {%endif%} type="text" name="events_end_time" class="form-control" />
                    </div>                    
                </div>
                <div class="form-group">
                    <label>{% lang events_type_code='Loại Mã khuyến mãi' %}</label>
                    <select id="type-code" class="form-control" name="events_type">
                        <option>{% lang events_type_code_chose='----Chọn loại mã khuyến mãi----'%}</option>
                        {% for key,typ in typeCode %}
                            <option {%if edit and data.getType==key %} selected {%endif%} value="{{key}}">{{typ}}</option>
                        {% endfor %}
                    </select>
                </div>
                <div class="form-group">
                    <label>{% lang event_status = 'Trạng thái' %}</label>
                    <div class="checkbox">
                        <input type="hidden" name="events_status" value="0">
                        <input type="checkbox" id="articles_status" name="events_status" class="minimal" value="1" {% if not data or data.getStatus %} checked {% endif %}> {% lang event_active = 'Kích hoạt' %}
                    </div>
                </div>
            </div>            
        </div><!-- /.box-body -->
        {% if data.getId %}<input type="hidden" id="articles_id" name="events_id" value="{{ data.getId }}" />{% endif %}
    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/filer.tpl' %}

<script src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js" type="text/javascript"></script>
<script src="{{ VENDOR_THEME_URL }}bootstrap-number-input/bootstrap-number-input.js" type="text/javascript"></script>
<script type="text/javascript">
$(document).ready(function(){
    
    $('#date_choose').change(function() {
        if($(this).is(':checked')) {
            $('#datepicker').focus();
        }
    });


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
            $('#code-one').css('display','none');
            $('#list_products').removeAttr('disabled');

            $('#creatcode-n').css('display','block');
        }
        if($(this).val()=='1')
        {
            $('#code-one').css('display','block');            
            $('#list_products').attr('disabled','disabled');

            $('#creatcode-n').css('display','none');
        }
        $(this).attr('disabled','disabled');
    });
</script>
<!--Creat code-->
<script type="text/javascript">
    $("#create-code-one").click(function(){
        var num=$('#events_number_codes').val();
        if(num==''){
            alert('{% lang event_no_quatity="Bạn chưa nhập số lượng mã"%}');
            return false;
        }
        if(parseInt(num)<1){
            alert('{% lang event_quatity_code_less_1="Số lượng mã không được nhỏ hơn 1"%}');
            return false;
        }
        $.ajax({url: "{{ REQUEST.r }}/event/creatcode/"+ num, success: function(result){
            $("#codes-show").html(result);
        }});
    });

    $("#creatcode-n").click(function(){
        var flag=0;
        $('#list_products option').each(function() {
            flag=1;
        });
        if(flag==0){
            alert("{% lang event_not_chose_product='Bạn chưa chọn sản phẩm'%}");
            return false;
        }
        var string='';
        $('#list_products option').each(function() {
            string=string+'&?product[]='+$(this).val();
        });
        $.post("{{ REQUEST.r }}event/creatCodeN?"+string, function(data, status){
            $("#showcoden").html(data);
        });
    });
</script>
{% include 'partials/date.picker.tpl' %}
{% include 'partials/time.picker.tpl' %}
{% if not edit %}
{% include 'partials/slug.tpl' %}
{% endif %}
{% endblock %}
