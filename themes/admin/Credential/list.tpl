<div class="box box-info">
    <div class="box-header width-border">
        <i class="fa fa-bars text-light-blue"></i>
        <h3 class="box-title">{% lang credential_list = 'Danh sách thông tin đăng nhập' %}</h3>
        <div class="col-md-6 box-tools pull-right">
            <form method="post" action="{{ MODULE_URL }}search">
                <div class="input-group row">
                    <input name="keyword" class="form-control" placeholder="{% lang noedit credential_search_placeholder = 'Nhập vào từ khoá cần tìm' %}" value="{{ REQUEST.get('keyword') }}" />
                    <span class="input-group-btn">
                        <button class="btn btn-default"><i class="fa fa-search"></i></button>
                    </span>
                </div>
            </form>
        </div>
    </div>
    <div class="box-body table-responsive">
        <div id="credential-tab" class="nav-tabs-custom">
            <ul class="nav nav-tabs">
                <li{{ REQUEST.vs(2) != 'request'?' class="active"' }}>
                    <a{{ REQUEST.vs(2)==''?' data-loaded=true' }} href="{{ MODULE_URL }}tab" data-target="#credential-list" data-toggle="tab">{% lang credential_tab_list = 'Danh sách tài khoản' %}</a>
                </li>
                <li{{ REQUEST.vs(2) == 'request'?' class="active"' }}>
                    <a{{ REQUEST.vs(2) == 'request'?' data-loaded=true' }} href="{{ MODULE_URL }}tab/request" data-target="#credential-request" data-toggle="tab">{% lang credential_tab_request = 'Yêu cầu chia sẻ' %}</a>
                </li>
            </ul><!-- .nav nav-tabs -->
            <div class="tab-content">
                <div id="credential-list" class="tab-pane{{ REQUEST.vs(2) != 'request'?' active' }}">
                    {% if REQUEST.vs(2) != 'request' %}{% include 'Credential/list.credentials.tpl' %}{% endif %}
                </div>
                <div id="credential-request" class="tab-pane{{ REQUEST.vs(2) == 'request'?' active' }}">
                    {% if REQUEST.vs(2) == 'request' %}{% include 'Credential/list.request.tpl' %}{% endif %}
                </div>
            </div><!-- .tab-content -->
        </div><!-- .nav-tabs-custom -->
    </div><!-- .box-body -->
    
</div><!-- .box-info -->
