<div id="sticker">
    <div class="row">
        <div class="col-md-4">
            <div class="input-group input-group-xs">
                <span class="input-group-btn">
                    <!-- <button name="action_multi_copy" class="btn btn-info" type="button" value="1" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_copy_title', "Sao chép file") }}">
                        <i class="fa fa-copy"></i> {{ LANG.t(REQUEST.vs(0) ~ '_button_copy', "Sao chép") }}
                    </button> -->
                    <button id="btn-multi-move" class="btn btn-primary" type="button" title="{% lang file_folder_move_selected = 'Di chuyển file & folder đã chọn' %}">
                        <i class="fa fa-mail-forward"></i> {% lang file_folder_move = 'Di chuyển' %}
                    </button>
                    <button data-type="delete" data-url="{{ MODULE_URL }}multidelete" class="btn btn-danger btn-file-multi-update" type="button" title="{% lang file_folder_delete_selected = 'Xoá file & folder đã chọn' %}">
                        <i class="fa fa-remove"></i> {% lang global_delete = 'Xoá' %}</i>
                    </button>
                </span>
            </div>
        </div>
        <div class="col-md-5 pull-right">
            <div class="pull-right">
                <form action="{{ MODULE_URL }}search" method="post">
                    <input type="hidden" name="container" value="index" />
                    <div class="input-group">
                        <select name="type" class="vs-select form-control" style="width: 80px">
                            {% for type, text in constant('VSFileSearch::TYPE') %}
                            <option value="{{ type }}"{{ type == searchType?' selected'}}>{{ LANG.t('file_search_type_'~type, text) }}</option>
                            {% endfor %}
                        </select>
                        <input style="width: 235px; float: none; display: inline; vertical-align: top" name="keyword" class="inline form-control" placeholder="{% lang noedit file_search_placeholder = 'Nhập vào tên folder hoặc file cần tìm' %}" value="{{ keyword }}" />
                        <span class="input-group-btn inline">
                            <button class="btn btn-default"><i class="fa fa-search"></i></button>
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="toolbar-extend" class="row" style="display: none;">
        <div class="col-md-12">
            <div class="input-group">
            <select id="select-destination" data-placeholder="{% lang noedit file_select_folder_placeholder = 'Nhập vào tên thư mục' %}" class="form-control" style="width: 400px">
                <option></option>
            </select>
            <span class="input-group-btn inline">
                <button data-url="{{ MODULE_URL }}multimove" class="btn btn-default btn-file-multi-update"><i class="fa fa-search"></i></button>
            </span>
            </div>
        </div>
    </div>
</div>
