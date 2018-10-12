          <!-- TABLE: LATEST ORDERS -->
<div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Trạng thái đơn hàng</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="table-responsive">
                <table class="table no-margin">
                  <thead>
                  <tr>
                    <th>Mã Hàng</th>
                    <th>Khách hàng</th>
                    <th>Trạng thái</th>
                    <th>Thời gian</th>
                  </tr>
                  </thead>
                  <tbody>
                  {% set flagStatus = { 1: 'danger', 
                                        2: 'danger', 
                                        9: 'danger',
                                        0: 'danger',
                                        100: 'danger', } 
                  %}
                  {% for item in itemOrders %}
                    {% set orderStatus = item.getStatus %}
                      {% if orderStatus == 1 %}
                        {% set orderStatus = 'Chờ xử lý (COD)' %}
                      {% elseif item.getStatus == 2 %}
                        {% set orderStatus = 'Chờ xử lý (Chưa thanh toán)' %}
                      {% elseif item.getStatus == 3 %}
                        {% set orderStatus = 'Chờ xử lý (Đã thanh toán)' %}  
                      {% elseif item.getStatus == 9 %}
                        {% set orderStatus = 'Huỷ' %}
                      {% elseif item.getStatus == 4 %}
                        {% set orderStatus = 'Đang giao hàng' %}
                      {% elseif item.getStatus == 5 %}
                        {% set orderStatus = 'Đã nhận hàng' %} 
                      {% elseif item.getStatus == 10 %}
                        {% set orderStatus = 'Chờ chuyển khoản' %}
                      {% elseif item.getStatus == 6 %}
                        {% set orderStatus = 'Hoàn tất giao dịch' %}
                      {% elseif item.getStatus == 0 %}
                        {% set orderStatus = 'Đang đặt hàng' %}  
                      {% elseif item.getStatus == 100 %}
                        {% set orderStatus = 'Không xác định' %}  
                      {% endif %}

                    {% if item.getStatus in flagStatus|keys %}
                      {% set flagStatus = flagStatus.1 %}
                    {% elseif item.getStatus == 4 %}
                      {% set flagStatus = 'warning' %}
                    {% elseif item.getStatus == 5 %}
                      {% set flagStatus = 'info' %}
                    {% elseif item.getStatus == 10 %}
                      {% set flagStatus = 'success' %}
                    {% endif %}
                  <tr>
                    <td><a href="#">{{item.getCode}}</a></td>
                    <td>{{item.getName}}</td>
                    <td><span class="label label-{{flagStatus}}">{{orderStatus}}</span></td>
                    <td>
                      <div class="sparkbar" data-color="#00a65a" data-height="20">{{item.getCreatedAt}}</div>
                    </td>
                  </tr>
                  {% endfor %}
                  </tbody>
                </table>
              </div>
              <!-- /.table-responsive -->
            </div>
            <!-- /.box-body -->
            <!-- /.box-footer -->
          </div>
          <!-- /.box -->