<div class="box box-warning">
            <div class="box-header with-border">
              <h3 class="box-title">Bài viết Mới Nhất</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <ul class="products-list product-list-in-box">
              {% for item in recentArticle|slice(0, 10) %}
                <li class="item">
                <div class="product-img">
                    <i class="fa fa-newspaper-o" aria-hidden="true"></i>
                  </div>
                  <div class="product-info"><a href="{{ ROOT_URL }}{{ languageBase }}{{ item.getItemSlug }}" target="_blank" title="{% lang noedit article_view_public_title = "Xem nội dung ngoài website" %}"><i class="fa fa-external-link"></i></a>
                  <a title="{% lang noedit article_edit_hint = "Bấm vào đây để chỉnh sửa tiêu đề" %}" data-name="title" class="editable-text product-title" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getTitle }}" data-url="{{ BASE_URL }}/article/updateField" href="javascript:void(0);">
                  {{ STRING.safeTruncate(item.getTitle, 80) }}
                      <span class="label label-warning pull-right">{{item.getCreatedAt}}</span></a>
                  </div>
                </li>
                {% endfor %}
                <!-- /.item -->
              </ul>
            </div>
  </div>