{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style type="text/css">
    .sticky-wrapper{
        width: 113px
    }
}
</style>
{% endblock %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Bài viết') }}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}{% if not edit %}new{%else%}edit{% endif %}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
    <div class="box">
        <div class="box-header with-border">
        {% if not label.getId %}<i class="fa fa-plus-circle text-light-blue text-light-red"></i>
            {% else %}<i class="fa fa-edit text-light-blue text-light-red"></i>{% endif %}
            <h3 class="box-title">
                {% if not label.getId %}<b>{% lang costs_add_titles = 'Thêm chi phí mới' %}</b>
                {% else %}{% lang costs_update_titless = 'Chỉnh sửa chi phí : ' %} <b>{{ label.getTitle }}</b>{% endif %}
            </h3>

            <div id="sticker" class="btn-group pull-right">
                <button type="submit" class="btn btn-primary btn-add">{% lang article_save = 'Lưu' %}</button>
                <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL ~ (REQUEST.get('page') ? '&page=' ~ REQUEST.get('page')) }}'">{% lang article_cancel = 'Bỏ qua' %}</button>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="col-md-9">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="title">{% lang costs_form_title = 'Tên chi phí' %} <small class="label bg-red">{% lang costs_required = 'Bắt buộc' %}</small></label>
                        <input type="text" class="form-control inputSlug" id="labels_title" name="labels_title" placeholder="{% lang noedit costs_title_placeholder = "Nhập vào tên chi phí" %}" value="{{label['labels_title']}}{{label.getTitle}}">
                        <p class="help-block">{% lang costs_title_help = "Tên chi phí hiển thị trên trang nội dung" %}.</p>
                         <label for="intro">
                        {% lang costs_form_note = 'Tóm tắt' %}<small class="label bg-red">{% lang costs_required = 'Bắt buộc' %}</small> </label>

                        <textarea name="labels_intro" id="labels_intro" class="form-control inputSlug" placeholder="{% lang noedit costs_intro_placeholder = 'Nhập vào tóm tắt' %}">{{ label['labels_intro']}}{{label.getIntro}}</textarea>
                        <p class="help-block">{% lang costs_intro_help = "Tóm tắt hiển thị trên trang nội dung" %}.</p>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="slug">{% lang costs_stores_id = 'Tên cửa hàng' %}</label>
                        <select {% if edit %} {% endif %} class="form-control" id="costs_stores_id" 
                        name="costs_stores_id">  
                            {% for row in listStore %}                           
                                <option value="{{ row.getId }}{{label['costs_stores_id']}}" {% if row.getId == idStore %} selected {% endif %}>
                                    {{ row.getName }}
                                </option>
                            {% endfor %}
                        </select>
                              <div class="row">
                              <div class="form-group col-md-5">
                                <label style="margin-top: 36px;" for="slug">{% lang costs_titlesss = 'Loại chi phí' %}</label>
                                <select  class="form-control" id="cost_type" 
                                name="cost_type">
                                <option disabled selected value>---Chọn chi phí---  </option>
                                    {% for keys,item in type %}                               
                                        <option value="{{keys}}">
                                            {{ item }}
                                        </option>
                                    {% endfor %}
                                </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label style="margin-left: 70px;font-size: 18px;" for="title">{% lang costs_title = 'Tên chi phí' %}</label>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size: 18px;" for="title">{% lang costs_value = 'Số tiền' %} </label>
                                </div>
                            </div>
                            <div id="cost-item">
                                
                            </div>
                    {% if edit  %}
                        <input type="hidden" id='label_id' name="label_id" value="{{label.getId}}">
                        <input type="hidden" name="labels_parent_id" value="{{label.getParentId}}">
                        {% if datacosts %}
                        {% for item in datacosts %}
                        <input type="hidden" name="cost_id[]" value="{{item.getId}}">

                        <div class="row">
                            <div class="forms-group col-md-5">
                                <label style="margin-left:72px;margin-top:5px;">{{item.getName}}</label>
                            </div>
                            <div class="forms-group col-md-5">
                                <input style="margin-bottom: 5px;" type="text" class="form-control inputSlug vsnumber"  id="costs_value{{item.getType}}" name="value_old[{{item.getId}}]" 
                                value="{{item.getValue}}{{label['value_old']}}"/>
                            </div>
                            <a data-cost='{{item.getId}}' title="{% lang article_btn_delete_hint = "Xoá bài này" %}" data-objact="delete" class="costs_delete" data-objname="{{ row.getTitle }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                        </div>
                        {% endfor %}
                        {% endif %}
                    {% endif %}
                    </div>
                </div>
            </div>
        </div><!-- /.box-body -->
    </form>
</div>
{% endblock %}
{% block custom_js %}

<script type="text/javascript">
$('#frm').submit(function(){
        $('.vsnumber').each(function(){
            $(this).val($(this).autoNumeric('get'));
        });
    });

$(document).ready(function(){
    $('body').on('click','.add-cost',function(){
        var html='<input style="margin-bottom:10px" type="text" class="form-control inputSlug" name="cost[]"/>';
        $(html).insertAfter("#costs_name");
        var html2='<input style="margin-bottom:10px" type="text" class="form-control inputSlug" name="value[]"/>';
        $(html2).insertAfter("#costs_value");

    })
});
</script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
<script type="text/javascript">
jQuery(function ($) {
$('.vsnumber').autoNumeric('init');
    $(document).ready(function() { 
       
        $("#cost_type").on('change', function(){
            val=$(this).val();
            var name= $(this).find(":selected").text().replace(/ \s/g, '');
            if($("#costs_value" + val).length){
                return false;
            }
            var html='';
            html=html+'<div class="row costs-add"><div class="col-md-5 style="margin-bottom:10px;" forms-group">'
                    +'<label style="margin-left:72px;margin-top:5px;margin-bottom:10px;">'+ name+'</label></div>'

                        +'<div class="col-md-5  forms-group">'
                        +'   <input style="margin-bottom:5px;" class="form-control vsnumber"'
                        +' id="costs_value'+ val +'" name="value['+val+']" value="{{label.value}}"" /></div>'
                        +'<div><a data-objact="delete" class="delete_costs" data-objname=""  data-toggle="modal" data-target="#modal-confirm"><i style="margin-top:5px;" class="text-red fa-2x fa fa-close">&nbsp;</i></a></div></div>'; 
            // itemhtml= $("#cost-item").html()+html;
            $("#cost-item").append(html);
            $('#cost-item').find('.vsnumber').autoNumeric('init');

        });
    }); 
});

</script>
<script type="text/javascript">
    $(document).ready(function(){
    $("body").on("click",".delete_costs",function(){
        $(this).parent().parent().remove();
    });
})
</script>
<script type="text/javascript">
    $(".costs_delete").click(function(){
        cost_id=$(this).attr('data-cost');
        label_id=$("#label_id").val();
        // $.ajax({
        //     type: "POST",
        //     url: "{{ MODULE_URL }}remove",
        //     data: {id_cost:cost_id,id_label:label_id},
        //  });
        rm=$(this).parent();
        var url = '{{ MODULE_URL }}remove';
        $.post(url, {id_cost:cost_id,id_label:label_id})
        .done(function(data){
            
            rm.remove();
              location.reload();
            // if(data.result != true) {
            //     notie.alert(3, data.message, 3);
            // }
            // else productItem.remove();
        })
        .fail(function( jqXHR, textStatus ) {console.log('fail');
            alert("Xoa ko dc");
        });
    });
</script>
{% endblock %}
