<div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Tin tức từ Viet Solution</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <ul class="products-list product-list-in-box">
              {% for item in vsnew|slice(0, 10) %}
                <li class="item">
                <div class="product-img">
                    <i class="fa fa-paper-plane-o" aria-hidden="true"></i>
                  </div>
                  <div class="product-info">
                    <a href="{{item.link}}" class="product-title">{{item.title}}
                      <span class="label label-warning pull-right">{{item.pubDate}}</span></a>
                  </div>
                </li>
                {% endfor %}
                <!-- /.item -->
              </ul>
            </div>
  </div>