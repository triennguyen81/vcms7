{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_headers', 'Thống kê chi phí') }}
{% endblock header %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
<style type="text/css">
    #costs_stores_id{
        width: 170px;
    }
</style>
{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box box-info box-infomartion">
        <div class="box-body">
            <form action="" class="pull-left form-inline">
                    <select class="form-control" id="costs_type" name="costs_type">
                            <option value="">Tất cả</option>
                            {% for key, item in type %}
                                <option value="{{key}}">
                                    {{item}}
                                </option>
                            {% endfor %}
                    </select>
                     <select class="form-control" id="costs_stores_id" name="costs_stores_id">
                     <option value="">Tất cả</option>
                            {% for row in listStore %}  
                                <option value="{{ row.getId }}" {% if row.getId == idStore %} selected {% endif %}>
                                    {{ row.getName }}
                                </option>
                            {% endfor %}
                    </select>
                         <div class="form-group">
                        <label for="costs-special_from">{% lang costs_from_date = "Từ ngày" %}</label>
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <input id="from" type="text" value="{{ REQUEST.get('from')}}" name="from" class="form-control datepicker"/>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="costs-special_to">{% lang costs_to_date = "Đến ngày" %}</label>
                        <div class="input-group">
                            <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <input id="to" type="text" value="{{ REQUEST.get('to') }}" name="to" class="form-control datepicker" />
                        </div>
                    </div>
                    <div class="input-group">
                        <span class="input-group-btn">
                        <button type="button" class="btn btn-primary btn-search">
                        {% lang article_search = 'Lọc' %}
                    </button>
                        </span>
                    </div>
                    {% if search %}
                  <!--   <div class="messeage" style="background :#00a65a; width:100%; display: block; color:white;height:33px; margin-left: 30px;text-align: center;  font-size: 18px;">Đang tìm kiếm {{store.getName}} </div> -->
                    {% endif %}
                    {% for item in listLabel %}
                <input type="hidden" id='label_id' name="{{item.getName}}" value="{{item.getTitle}}">
                {% endfor %}
            </form>
        </div><!-- .box-body -->
    </div><!-- .box.box-info -->
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang cost_list = 'Danh sách Chi phí' %}</h3>
        <!--     <div class="pull-right">
                <a href="{{ MODULE_URL }}create{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" class="btn btn-info">
                    {% lang store_btn_create = "Thêm mới" %}
                </a>
            </div> -->
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form id="form_multi_update_articles" action="{{ MODULE_URL }}MultiUpdate" method="post">
            <div class="col-md-2">
                <div id="sticker">
                    {% if SETTING.s(REQUEST.vs(0) ~ '_order_by', 'published_at') == 'order' %}
                    <button name="action_multi_change_order" class="btn btn-info btn-multi" type="submit" value="1" title="{% lang noedit global_btn_order_title = 'Cập nhật thứ tự' %}"><i class="fa fa-save"></i></button>
                    {% endif %}
                   <!--  <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button> -->
                </div>
            </div>
            <div> </div>
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th>
                        </th>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <th>ID</th>
                        {% endif %}
                        <th>{% lang costs_titles='Tên cửa hàng' %}</th>
                        <th>{% lang costs_names='Tên chi phí' %}</th>
                        <th>{% lang costs_values='Số tiền' %}</th>
                        <th>{%lang costs_days='Ngày'%}</th>
                       
                    </tr>
                </thead>
                <tbody>
                {% set sum=0 %}
                {% for key, row in costs %}
                    {% if listStore[row.getStoresId].getName %}
                    <tr>
                        <td>
                        </td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_id', 1) %}
                            <td>{{ row.getId }}</td>
                        {% endif %}
                         <td>
                             {{listStore[row.getStoresId].getName}} 
                        </td>
                         <td>
                                {{row.getName}}
                        </td>
                        <td>
                            {{row.getValue|number_format('2','.',',') }}
                            {% set sum=sum +row.getValue %}
                        </td>
                        {% if SETTING.s(REQUEST.vs(0) ~ '_show_publish_datetime', 1) %}
                            <td>{{ row.getCreatedAt|date('d/m/Y')}}</td>
                        {% endif %}                         
                    </tr>
                    {% endif %}
                {% endfor %}
                </tbody>
                  <div>
                <span style="float: right;margin-right: 34px;"><strong>{% lang costs_sum = "Số tiền tổng cộng" %}</strong> {{sum |number_format('2','.',',')}}</span>
                </div>
            </table>
          
            </form>
              <div class="box-footer">
            {% include 'partials/paging.tpl' %}
            </div>
        </div><!-- .box-body -->
      
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/date.picker.tpl' %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
    
        $('.btn-search').click(function(){            
            var type = $('#costs_type').val();
            var store = $('#costs_stores_id').val();
            var from = $('#from').val();
            var to = $('#to').val();
            if(to =='' || from ==''){
                alert("Please enter date before submit form");
                return false;
            }
            var url = '{{ MODULE_URL }}info&costs_type='  +type + '&store=' + store  + '&from='+ from + '&to=' + to;
            $(location).attr('href',url);
        });
    });
});
</script>

{% endblock custom_js %}
