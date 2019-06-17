<form id="frm-menu-image" method="post" action="{{ MODULE_URL }}saveimage">
    <input type="hidden" name="id" value="{{ menu.getId }}">
    {% fileinput 'Menu' = menu.getId group = 'image' responsive = false %}
    <div class="row">
        <div id="menu-image-message" class="text-red col-md-12"></div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="pull-right">
                <button class="btn-menu-save-image btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
            </div>
        </div>
    </div>
</form>
<script>initVSBox();</script>
