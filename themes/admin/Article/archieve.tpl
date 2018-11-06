<div class="row">
    <div class="col-md-12">
        <table class="table table-hover table-striped">
            <tr>
                <th style="width: 150px">{{ LANG.t(REQUEST.vs(0) ~ '_title', 'Tiêu đề') }}</th><td>{{ archievedArticle.getTitle }}</td>
            </tr>
            <tr>
                <th>{% lang article_intro = 'Giới thiệu ngắn' %}</th><td>{{ archievedArticle.getDescription|raw }}</td>
            </tr>
            <tr>
                <th>{% lang article_title_tag = 'Thẻ tiêu đề' %}</th><td>{{ archievedArticle.getTitleTag }}</td>
            </tr>
            <tr>
                <th>{% lang article_keyword = 'Từ khóa' %}</th><td>{{ archievedArticle.getMetaKeyword }}</td>
            </tr>
            <tr>
                <th>{% lang article_description = 'Mô tả' %}</th><td>{{ archievedArticle.getDescription }}</td>
            </tr>
            <tr>
                <th>{% lang article_archieved_edit_time = 'Thời gian chỉnh sửa' %}</th><td>{{ archievedArticle.getCreatedAt|date('d/m/Y H:i:s') }}</td>
            </tr>
            <tr>
                <th>{% lang article_content = 'Nội dung' %}</th><td>{{ archievedArticle.getContent|raw }}</td>
            </tr>
        </table>
        <div class="pull-right btn-group">
            <a href="{{ MODULE_URL }}revertArchieve/{{ archievedArticle.getId }}&return={{ REQUEST.get('return') }}" class="btn btn-primary"><i class="fa fa-refresh"></i> {% lang article_btn_revertArchieve = 'Phục hồi lại phiên bản này' %}</a>
            <a href="#" data-dismiss="modal" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
        </div>
    </div>
</div>
