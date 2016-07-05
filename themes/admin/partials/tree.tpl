<!-- jQuery.filer -->
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}fancytree/dist/skin-bootstrap/ui.fancytree.min.css">
<script src="{{ VENDOR_THEME_URL }}fancytree/dist/jquery.fancytree-all.min.js"></script>
<script type="text/javascript">
glyph_opts = {
    map: {
        doc: "glyphicon glyphicon-file",
        docOpen: "glyphicon glyphicon-file",
        checkbox: "glyphicon glyphicon-unchecked",
        checkboxSelected: "glyphicon glyphicon-check",
        checkboxUnknown: "glyphicon glyphicon-share",
        dragHelper: "glyphicon glyphicon-play",
        dropMarker: "glyphicon glyphicon-arrow-right",
        error: "glyphicon glyphicon-warning-sign",
        expanderClosed: "glyphicon glyphicon-plus-sign",
        expanderLazy: "glyphicon glyphicon-plus-sign",  // glyphicon-expand
        expanderOpen: "glyphicon glyphicon-minus-sign",  // glyphicon-collapse-down
        folder: "glyphicon glyphicon-folder-close",
        folderOpen: "glyphicon glyphicon-folder-open",
        loading: "glyphicon glyphicon-refresh glyphicon-spin"
    }
};
$("#treetable").fancytree({
    extensions: ["dnd", "edit", "glyph", "table"],
    checkbox: true,
    dnd: {
        focusOnClick: true,
        dragStart: function(node, data) {
            return true;
        },
        dragEnter: function(node, data) {
            return true;
        },
        dragDrop: function(node, data) {
            data.otherNode.copyTo(node, data.hitMode);
        }
    },
    glyph: glyph_opts,
    source: {
        url: "ajax-tree-taxonomy.json",
        debugDelay: 1000
    },
    table: {
        checkboxColumnIdx: 1,
        nodeColumnIdx: 2
    },
    activate: function(event, data) {},
    lazyLoad: function(event, data) {
        data.result = {
            url: "ajax-sub2.json",
            debugDelay: 1000
        };
    },
    renderColumns: function(event, data) {
        var node = data.node,
            $tdList = $(node.tr).find(">td");
        $tdList.eq(0).text(node.getIndexHier());
        $tdList.eq(3).text(!!node.folder);
    }
});
</script>
