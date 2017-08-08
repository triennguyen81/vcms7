<div class="box box-default">
    <div class="box-header with-border">
        <h3 class="box-title">Dung Lượng</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
        </div>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
        <div class="info-box bg-red">
            <span class="info-box-icon"><i class="fa fa-hdd-o" aria-hidden="true"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Tổng Dung Lượng</span>
                <span class="info-box-number">{{totalDisk}}</span>
                <div class="progress">
                    <div class="progress-bar" style="width: 100%"></div>
                </div>
                <span class="progress-description">
                        Bạn có {{totalDisk}} trên hosting
                        </span>
            </div>
        </div>
        <!-- /.info-box-content -->

        <div class="info-box bg-yellow">
            <span class="info-box-icon"><i class="fa fa-hdd-o" aria-hidden="true"></i></span>

            <div class="info-box-content">
                <span class="info-box-text">Dung Lượng Đã Dùng</span>
                <span class="info-box-number">{{usedDisk}}</span>

                <div class="progress">
                    <div class="progress-bar" style="width: {{percentUsed}}%"></div>
                </div>
                <span class="progress-description">
                    Đã dùng {{percentUsed}}%
                  </span>
            </div>
            <!-- /.info-box-content -->
        </div>


        <div class="info-box bg-green">
            <span class="info-box-icon"><i class="fa fa-battery-empty" aria-hidden="true"></i></span>

            <div class="info-box-content">
                <span class="info-box-text">Dung Lượng Trống</span>
                <span class="info-box-number">{{freeDisk}}</span>

                <div class="progress">
                    <div class="progress-bar" style="width: {{percentFree}}%"></div>
                </div>
                <span class="progress-description">
                    Còn Trống {{percentFree}}%
                  </span>
            </div>
            <!-- /.info-box-content -->
        </div>

    </div>
    <!-- /.col -->
</div>