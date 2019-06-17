<div class="col-md-4">    <!-- USERS LIST -->
    <!-- USERS LIST -->
    <div class="box box-danger">
        <div class="box-header with-border">
            <h3 class="box-title">Thống kê đơn hàng</h3>

            <div class="box-tools pull-right">
                <span class="label label-danger">{{totalOrder}} Đơn hàng</span>
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                    </button>
            </div>
        </div>     
         <div class="box-body">

                  <div class="progress-group">
                    <span class="progress-text">Hoàn Thành</span>
                    <span class="progress-number"><b>{{finishedOrder}}</b>/{{totalOrder}}</span>

                    <div class="progress sm">
                      <div class="progress-bar progress-bar-aqua" style="width: {{finishedOrder}}%"></div>
                    </div>
                  </div>
                  <!-- /.progress-group -->
                  <div class="progress-group">
                    <span class="progress-text">Chờ xử lý (COD)</span>
                    <span class="progress-number"><b>{{codOrder}}</b>/{{totalOrder}}</span>

                    <div class="progress sm">
                      <div class="progress-bar progress-bar-red" style="width: {{codOrder}}%"></div>
                    </div>
                  </div>
                  <!-- /.progress-group -->
                  <div class="progress-group">
                    <span class="progress-text">Chờ chuyển khoản</span>
                    <span class="progress-number"><b>{{atmOrder}}</b>/{{totalOrder}}</span>

                    <div class="progress sm">
                      <div class="progress-bar progress-bar-blue" style="width: {{atmOrder}}%"></div>
                    </div>
                  </div>
                   <!-- /.progress-group -->
                  <div class="progress-group">
                    <span class="progress-text">Chưa thanh toán</span>
                    <span class="progress-number"><b>{{unpaidOrder}}</b>/{{totalOrder}}</span>

                    <div class="progress sm">
                      <div class="progress-bar progress-bar-green" style="width: {{unpaidOrder}}%"></div>
                    </div>
                  </div>
                   <!-- /.progress-group -->
                  <div class="progress-group">
                    <span class="progress-text">Đang giao hàng</span>
                    <span class="progress-number"><b>{{deliveOrder}}</b>/{{totalOrder}}</span>

                    <div class="progress sm">
                      <div class="progress-bar progress-bar-aqua" style="width: {{deliveOrder}}%"></div>
                    </div>
                  </div>
                  <!-- /.progress-group -->
                  <div class="progress-group">
                    <span class="progress-text">Huỷ</span>
                    <span class="progress-number"><b>{{cancelOrder}}</b>/{{totalOrder}}</span>

                    <div class="progress sm">
                      <div class="progress-bar progress-bar-yellow" style="width: {{cancelOrder}}%"></div>
                    </div>
                  </div>
                  <!-- /.progress-group -->
        </div>
        </div>
</div>