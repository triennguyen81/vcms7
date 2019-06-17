<div class="box box-warning">
            <div class="box-header with-border">
              <h3 class="box-title">Bài viết mới</h3>
              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <ul class="products-list product-list-in-box">
              {% for item in recentArticles|slice(0, 10) %}
                <li class="item">
                <div class="product-img">
                    <img class="thumbnail" src="{{ FILE.getFeatured(item).getThumbURL(50,50) }}">
                  </div>
                  <div class="product-info">
                      <div class="pull-right text-right">
                          <span class="label label-warning">{{item.getCreatedAt}}</span><br />
                          {% if item.getVirtual is not empty %}
                            <a href="{{ BASE_URL }}{{ item.getVirtual }}" class="label label-info">{{ LANG.t(item.getVirtual~'_module_name', VIRTUAL.getByClass(item.getVirtual).getName) }}</a>
                          {% else %}
                            <a href="{{ BASE_URL }}article" class="label label-info">{{ LANG.t('article_module_name', 'Bài viết') }}</a>
                          {% endif %}
                      </div>
                      <a title="{% lang noedit article_edit_hint = 'Bấm vào đây để chỉnh sửa tiêu đề' %}" data-name="title" class="editable-text product-title" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getTitle }}" data-url="{{ BASE_URL }}/article/updateField" href="javascript:void(0);">
                          {{ STRING.safeTruncate(item.getTitle, 80) }}
                      </a>
                      <i class="help-block">{% lang frontpage_article_posted_by = 'Gửi bởi' %}: {{ item.author.getFirstName }}</i>
                  </div>
                </li>
                {% endfor %}
                <!-- /.item -->
              </ul>
            </div>
  </div>
