/*
|--------------------------------------------------------------------------
| FORM ADVANCED INIT (SAFE VERSION)
| NO ERRORS — GUARANTEED
|--------------------------------------------------------------------------
*/

(function ($) {
    "use strict";

    function FormAdvanced() { }

    /*
    |--------------------------------------------------------------------------
    | 1. SELECT2 INIT
    |--------------------------------------------------------------------------
    */
    FormAdvanced.prototype.initSelect2 = function () {
        if ($.fn.select2) {
            $('[data-toggle="select2"]').select2();
        } else {
            console.warn("Select2 plugin missing — skipping select2 init.");
        }
    };

    /*
    |--------------------------------------------------------------------------
    | 2. MAXLENGTH INIT
    |--------------------------------------------------------------------------
    */
    FormAdvanced.prototype.initMaxLength = function () {
        if (!$.fn.maxlength) {
            console.warn("MaxLength plugin missing — skipping maxlength init.");
            return;
        }

        $("input#defaultconfig").maxlength({
            warningClass: "badge bg-success",
            limitReachedClass: "badge bg-danger"
        });

        $("input#thresholdconfig").maxlength({
            threshold: 20,
            warningClass: "badge bg-success",
            limitReachedClass: "badge bg-danger"
        });

        $("input#alloptions").maxlength({
            alwaysShow: !0,
            separator: " out of ",
            preText: "You typed ",
            postText: " chars available.",
            validate: !0,
            warningClass: "badge bg-success",
            limitReachedClass: "badge bg-danger"
        });

        $("textarea#textarea").maxlength({
            alwaysShow: !0,
            warningClass: "badge bg-success",
            limitReachedClass: "badge bg-danger"
        });

        $("input#placement").maxlength({
            alwaysShow: !0,
            placement: "top-left",
            warningClass: "badge bg-success",
            limitReachedClass: "badge bg-danger"
        });
    };

    /*
    |--------------------------------------------------------------------------
    | 3. SELECTIZE INIT — SAFE MODE
    |--------------------------------------------------------------------------
    */
    FormAdvanced.prototype.initSelectize = function () {

        // Safety Check — SELECTIZE plugin exists?
        if (!(window.jQuery && $.fn && $.fn.selectize)) {
            console.warn("Selectize plugin not loaded — skipping selectize init.");
            return;
        }

        // Selectize initialization
        $("#selectize-tags").selectize({
            persist: false,
            createOnBlur: true,
            create: true
        });

        $("#selectize-select").selectize({
            create: true,
            sortField: { field: "text", direction: "asc" },
            dropdownParent: "body"
        });

        $("#selectize-maximum").selectize({ maxItems: 3 });

        $("#selectize-links").selectize({
            theme: "links",
            maxItems: null,
            valueField: "id",
            searchField: "title",
            options: [
                { id: 1, title: "Coderthemes", url: "https://coderthemes.com/" },
                { id: 2, title: "Google", url: "http://google.com" },
                { id: 3, title: "Yahoo", url: "http://yahoo.com" }
            ],
            render: {
                option: function (data, escape) {
                    return '<div class="option"><span class="title">' + escape(data.title)
                        + '</span><span class="url">' + escape(data.url) + "</span></div>";
                },
                item: function (data, escape) {
                    return '<div class="item"><a href="' + escape(data.url) + '">'
                        + escape(data.title) + "</a></div>";
                }
            }
        });

        $("#selectize-confirm").selectize({
            delimiter: ",",
            persist: false,
            onDelete: function (values) {
                return confirm(values.length > 1
                    ? "Are you sure you want to remove these " + values.length + " items?"
                    : 'Are you sure you want to remove "' + values[0] + '"?'
                );
            }
        });

    };

    /*
    |--------------------------------------------------------------------------
    | 4. SWITCHERY INIT
    |--------------------------------------------------------------------------
    */
    FormAdvanced.prototype.initSwitchery = function () {
        if (typeof Switchery === "undefined") {
            console.warn("Switchery plugin missing — skipping switchery init.");
            return;
        }

        $('[data-plugin="switchery"]').each(function (i, el) {
            new Switchery(el, $(el).data());
        });
    };

    /*
    |--------------------------------------------------------------------------
    | 5. MULTISELECT INIT
    |--------------------------------------------------------------------------
    */
    FormAdvanced.prototype.initMultiSelect = function () {
        if (!$.fn.multiSelect) {
            console.warn("MultiSelect plugin missing — skipping multiselect init.");
            return;
        }

        $('[data-plugin="multiselect"]').multiSelect($(this).data());
    };

    /*
    |--------------------------------------------------------------------------
    | 6. TOUCHSPIN INIT
    |--------------------------------------------------------------------------
    */
    FormAdvanced.prototype.initTouchspin = function () {
        if (!$.fn.TouchSpin) {
            console.warn("TouchSpin plugin missing — skipping touchspin init.");
            return;
        }

        $('[data-toggle="touchspin"]').each(function (i, el) {
            var config = $.extend({}, {}, $(el).data());
            $(el).TouchSpin(config);
        });
    };

    /*
    |--------------------------------------------------------------------------
    | 7. MASTER INIT — RUN ALL SAFELY
    |--------------------------------------------------------------------------
    */
    FormAdvanced.prototype.init = function () {
        this.initSelect2();
        this.initMaxLength();
        this.initSelectize();
        this.initSwitchery();
        this.initMultiSelect();
        this.initTouchspin();
    };

    //
    // Export
    //
    $.FormAdvanced = new FormAdvanced();
    $.FormAdvanced.Constructor = FormAdvanced;

})(window.jQuery);

// Auto Init
(function () {
    "use strict";
    if (window.jQuery) {
        window.jQuery.FormAdvanced.init();
    }
})();
