<div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang note_recent = 'Những ghi chú gần đây' %}</h3>
        </div>
        <div class="box-body no-padding">
            <div class="col-md-12">
                <form action="{{ MODULE_URL }}save" method="post">
                <input type="hidden" name="list_id" value="{{ currentList.getId }}" />
                <div class="row">
                    <div class="col-md-12 form-group">
                        <textarea placeholder="New note" name="content" class="vcms-note form-control"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 form-group">
                        <div class="pull-right">
                            <button class="btn btn-primary">Lưu</button>
                        </div>
                    </div>
                </div>
                </form>
                <ul class="col-md-12 list-group">
                    {% for note in notes %}
                    <li class="list-group-item">{{ STRING.safeTruncate(STRING.htmlDecode((note.getContent|raw)|striptags),100) }}</li>
                    {% endfor %}
                </ul>
            </div>
        </div>
        <div class="box-footer"></div>
</div>
