// ===============================
// Safe Parsley init (replace old code with this)
// ===============================
(function($){
  "use strict";

  $(function(){
    // safety: only run if parsley plugin exists
    if (!($.fn && $.fn.parsley)) {
      console.warn("Parsley.js not found — skipping parsley initialization.");
      return;
    }

    // 1) init elements with class .parsley-examples (if exist)
    try {
      var $examples = $(".parsley-examples");
      if ($examples.length) {
        $examples.parsley();
      }
    } catch (err) {
      console.warn("Error initializing .parsley-examples:", err);
    }

    // 2) init #demo-form with event handlers, but only if element exists
    try {
      var $demo = $("#demo-form");
      if ($demo.length) {
        // initialize parsley for demo form if not already
        var parsleyInstance;
        try {
          parsleyInstance = $demo.parsley();
        } catch (e) {
          console.warn("Unable to init parsley on #demo-form:", e);
        }

        if (parsleyInstance) {
          // field validated event
          try {
            parsleyInstance.on("field:validated", function() {
              var valid = ($(".parsley-error").length === 0);
              $(".alert-info").toggleClass("d-none", !valid);
              $(".alert-warning").toggleClass("d-none", valid);
            });

            // prevent actual submit (original code returned false)
            parsleyInstance.on("form:submit", function() {
              return false;
            });
          } catch (e) {
            console.warn("Error attaching parsley handlers to #demo-form:", e);
          }
        }
      }
    } catch (err) {
      console.warn("Error initializing #demo-form parsley:", err);
    }
  });

})(window.jQuery);
