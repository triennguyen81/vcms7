<div id="product_bundle" class="tab-pane">
    <div class="row">
        <div class="col-md-12 form-group">
            <div class="pull-right">
                <button type="button" id="bundle-add-option" class="btn btn-info">Thêm tuỳ chọn</button>
            </div>
        </div>
    </div>
    <div id="bundle-option-template" class="row bundle-option" style="display:none;">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header with-border">
                    <i data-widget="collapse" class="text-light-blue fa fa-chevron-circle-down"></i>
                    <h3 class="box-title">Tuỳ chọn mới</h3>
                </div>
                <div class="box-body option-content">
                    <div class="form-group col-md-4">
                        <label>Option title</label>
                        <input type="text" class="form-control" />
                    </div>
                    <div class="form-group col-md-4">
                        <label>Input type</label>
                        <select class="form-control">
                            <option>Drop-down</option>
                            <option>Radio button</option>
                            <option>Checkbox</option>
                            <option>Multiple select</option>
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label>&nbsp;</label>
                        <div class="checkbox">
                            <input type="checkbox" class="option-require" /> Required
                        </div>
                    </div>
                    <div class="form-group col-md-2">
                        <label>&nbsp;</label>
                        <div>
                            <button type="button" class="remove-option btn btn-danger"><i class="fa fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="col-md-12">
                    </div>
                </div>
                <div class="box-footer">
                    <button data-url="{{ MODULE_URL }}bundle" data-toggle="modal" data-target="#modal-ajax" type="button" class="add-product btn btn-info">Add products to option</button>
                </div>
            </div>
        </div>
    </div>
</div>
