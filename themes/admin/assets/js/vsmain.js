/**
 * VCMS javascript framework. All script that are common use should be here.
 * This file need to use together with jquery.
 * @since 7.4.1
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
*/
/**
 * Checking if JQuery is loaded and declare some global functions using Jquery.
*/
window.onload = function() {
  if (!window.jQuery) {
      console.log("Jquery is not included. Please include it before using this script to have full VCMS' Javasript functions.");
  }
  else {
      /**
       * Jquery global action
       */
      $('.vs-back').click(function(e) {
          window.history.back();
          e.preventDefault();
      });
  }
}
$vsAdmin = {
    /**
     * Check if a variable is defined
     * @param  {mixed} $variable
     * @return {boolean}
     */
    isDefined: function($variable) {
        return typeof $variable !== 'undefined';
    },
    selectSearch: function($data) {
        if(!$vsAdmin.isDefined($data.container)) {
            console.log('$data.container is not defined');
            return;
        }

        if(!$vsAdmin.isDefined($data.url)) {
            console.log('$data.url is not defined');
            return;
        }
        // Set default format if format callback is not set
        if(!$vsAdmin.isDefined($data.formatCallback)) {
            $data.formatCallback = function(data) {
                var markup = "<div class='select2-result-product clearfix'>" +
                "<div class='select2-result-product__meta'>" +
                "<div class='select2-result-product__title'>" + data.text + "</div></div></div>";

                return markup;
            };
        }

        if(!$vsAdmin.isDefined($data.formatSelectionCallback)) {
            $data.formatSelectionCallback = function(data) {
                return data.text;
            };
        }

        $($data.container).select2({
            ajax: {
                url: $data.url,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        keyword: params.term, // search term
                        page: params.page
                    };
                },
                processResults: function (data, params) {
                    // parse the results into the format expected by Select2
                    // since we are using custom formatting functions we do not need to
                    // alter the remote JSON data, except to indicate that infinite
                    // scrolling can be used
                    params.page = params.page || 1;
                    return {
                        results: data,
                        pagination: {
                            more: (params.page * 30) < data.total_count
                        }
                    };
                },
                cache: true
            },
            escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
            minimumInputLength: 3,
            templateResult: $data.formatCallback, // omitted for brevity, see the source of this page
            templateSelection: $data.formatSelectionCallback // omitted for brevity, see the source of this page
        });
    }
}
