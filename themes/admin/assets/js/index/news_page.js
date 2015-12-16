jQuery(function ($) {
    $.fn.editable.defaults.mode = 'popup';
    $('.status').editable({
        source: [
            {value: 1, text: lblShow },
            {value: 0, text: lblHide }
        ]
    });
    $('.show_home').editable({
        source: [
            {value: 1, text: lblShow },
            {value: 0, text: lblHide }
        ]
    });
    $('.order').editable({
        success: function(response, newValue) {
            window.location.reload();
        }
    });
    $("#search_page_id").select2();
    $('#search_page_id').on("change", function(e) {
        document.frmSearch.submit();
    });
    $("#search").select2({
        minimumInputLength: 2,
        id: function (item) { return item.text },
        text: function (item) { return item.text },
        ajax: {
            url: url,
            dataType: 'json',
            quietMillis: 100,
            data: function (title, page) {
                return {
                    title: title, //search term
                };
            },
            results: function (data, page) {
                return { results: data };
            }
        },
        formatResult: function (item) { return item.text },
        formatSelection: function (item) { return item.text },
        initSelection: function (item) { return item },
    });
    $('#search').on("change", function(e) {
        document.frmSearch.submit();
    });
    $('#selUpdate').selectpicker();
    $("#selUpdate").change(function() {
        if($("#selUpdate").val()){
            doUpdate(baseURL + '/admin/news_page/action');
        }
    });
    $(document).ready(function() {
        checkAll();
    });
});