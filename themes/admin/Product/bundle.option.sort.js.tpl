<script type="text/javascript">
// Drag & drop rows
var $tabs=$('.option-draggable');
// Making dragging element and its children having same width
var fixHelper = function(e, ui) {
    ui.children().each(function() {
        $(this).width($(this).width());
    });

    return ui;
};

var changeCalled = false; // Catching change event called
$( "div.connected-option" )
    .sortable({
        axis: "y",
        handle: "i.draggable-handler",
        connectWith: ".connected-option",
        items: "div.bundle-option",
        appendTo: $tabs,
        helper: fixHelper,
        zIndex: 999990,
        containment: 'parent',
        change: function(e,ui) {
            changeCalled = true;
            ui.position.top += $('body').scrollTop();
            ui.helper[0].style.top = ui.position.top+'px';
        },
        sort: function(e,ui) {
            if(changeCalled === true){
                ui.position.top += $('body').scrollTop();
                ui.helper[0].style.top = ui.position.top+'px';
            }
        },
        update: function(e,ui) {
            if(ui.item.data('id') > 0) {
                var url = '{{ MODULE_URL }}updatebundleitemorder';
                $.post(url,{
                    id: ui.item.data('id'),
                    order: ui.item.index()
                })
                .done(function(data){
                    if(data.status == 'error') {
                        notie.alert(3,data.msg,3);
                    }
                })
                .fail(function(jqXHR, textStatus) {
                    notie.alert(3, "Request failed: " + textStatus,3 );
                });
            }
        }
    })
    .disableSelection();

// var $tab_items = $( ".nav-tabs > li", $tabs ).droppable({
//   accept: ".connected-sortable tr",
//   hoverClass: "ui-state-hover",
//
//   drop: function( event, ui ) {
//     return false;
//   }
// });
</script>
