$('#feed-container').feeds({
    // Feeds to retrieve
    feeds: {
        blog: 'http://rest.vietsol.net/rss/index.php'
    },

    // Maximum number of entries to fetch per feed, -1 for maximum available
    max: 1,

    // Use SSL connection. Option;
    //  - true: use https
    //  - false: use http
    //  - 'auto': use same as current domain
    ssl: 'auto',

    // Retrieve and parse XML elements when true
    xml: false,

    // Called when all entries are rendered
    onComplete: function( entries ) {},

    // Called for each entry
    preprocess : function(feed) {
        var date = new Date(this.publishedDate);
        var pieces = [date.getDate(), date.getMonth(), date.getFullYear()]
        this.publishedDate = pieces.join('-');
    },

    // Template injected to container while feeds are loaded
    loadingTemplate: '<p class="feeds-loader">Loading entries ...</p>',

    // Template used to render each entry
    entryTemplate:  '<li>' +
                    '<a target="_blank" href="<!=link!>" title="<!=title!>"><!=title!> [<!=publishedDate!>]</a>' +
                    '</li>'
});