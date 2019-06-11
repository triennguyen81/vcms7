$vsBrowser = {
    validNavigation: false,
    close: function($callback) {
        /*
        * For a list of events that triggers onbeforeunload on IE
        * check http://msdn.microsoft.com/en-us/library/ms536907(VS.85).aspx
        */
        window.onbeforeunload = function() {
            if (!this.validNavigation) {
               $vsSystem.call($callback);
            }
        }

        // Attach the event keypress to exclude the F5 refresh
        $(document).bind('keypress', function(e) {
          if (e.keyCode == 116){
            this.validNavigation = true;
          }
        });

        // Attach the event click for all links in the page
        $("a").bind("click", function() {
          this.validNavigation = true;
        });

        // Attach the event submit for all forms in the page
        $("form").bind("submit", function() {
          this.validNavigation = true;
        });

        // Attach the event click for all inputs in the page
        $("input[type=submit]").bind("click", function() {
          this.validNavigation = true;
        });
    }
}
