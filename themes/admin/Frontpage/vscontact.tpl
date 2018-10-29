 <div class="box box-warning">
            <div class="box-header with-border">
              <h3 class="box-title">Yêu cầu hỗ trợ</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="box-body">
              <form action="{{MODULE_URL}}send" method="post">
                <div class="form-group">
                  <input type="email" class="form-control" value="info@vietsol.net" name="emailto" placeholder="info@vietsol.net">
                </div>
                <div class="form-group">
                  <input type="text" class="form-control" name="subject" placeholder="[Cusommer] gửi VIETSOL: Hỗ trợ kỹ thuật website">
                </div>
                <div>
                  <textarea class="textarea" placeholder="Message"
                            style="width: 100%; height: 125px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"></textarea>
                </div>
                <div class="box-footer clearfix">
              <button type="submit" class="pull-right btn btn-default" id="sendEmail">Send
                <i class="fa fa-arrow-circle-right"></i></button>
            </div>
              </form>
            </div>
            

            </div>
            <!-- /.box-body -->