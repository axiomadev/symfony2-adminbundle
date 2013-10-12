var axiomaAdmin = new function () {


    // Hide Unneeded last and first arrows
    this.hideLR = function () {
        this.getFirstShowingChild().children(".l").css("display", "none");
        this.getLastShowingChild().children(".r").css("display", "none")
    }


    this.getFirstShowingChild = function () {

        for (var i = 1; i < $("#sonata_list thead tr").children().length; i++) {
            if ($($("#sonata_list thead tr th")[i]).is(":visible")) {
                return $($("#sonata_list thead tr th")[i])

            }

        }
    }


    this.getLastShowingChild = function () {

        for (var i = $("#sonata_list thead tr").children().length-2;i>0; i--) {
            if ($($("#sonata_list thead tr th")[i]).is(":visible")) {
                return $($("#sonata_list thead tr th")[i])
            }
        }
    }


    // Unique an JS Array
    this.unique = function (array) {
        return array.filter(function (el, index, arr) {
            return index == arr.indexOf(el);
        });
    }


    //Bootstrap Controller
    this.sortCtrl = function () {
        $(document).ready(function () {
                $.tablesorter.defaults.widgets = ['zebra'];

                $.tablesorter.defaults.sortList = [
                    [0, 0]
                ];

                $("ul.dragtable-sortable").remove();

                $("#sonata_list").tablesorter();
                $("th.header span.x").on("click", function () {
                    // at last one column should be showed
                    if ($("#column_filter #hidden_cols").children().length + 4 == $("#sonata_list thead tr").children().length) {
                        return alert("Вы не можете закрыть все столбцы");
                    }
                    var index = $(this).attr("data-index");
                    axiomaAdmin.hideCoulumn(index);
                    axiomaAdmin.updateSortDB();
                    axiomaAdmin.hideLR();

                })

                $("th.header span.l").click(function () {
                    var elementToBeMoved = $(this).parent("th");


                    $("#sonata_list tbody tr").each(function (index, data) {

                        var el = $($(data).children()[elementToBeMoved.index()]);
                        var prevel = axiomaAdmin.getPrevEl(el, "td")
                        $(el).insertBefore(prevel);
                    });
                    $(elementToBeMoved).insertBefore(axiomaAdmin.getPrevEl(elementToBeMoved, "th"));
                    axiomaAdmin.saveOrder();

                })


                $("th.header span.r").click(function () {
                    var elementToBeMoved = $(this).parent("th");

                    $("#sonata_list tbody tr").each(function (index, data) {
                        var el = $($(data).children()[elementToBeMoved.index()]);
                        var nextel = axiomaAdmin.getNextEl(el, "td")
                        $(el).insertAfter(nextel);
                    });

                    $(elementToBeMoved).insertAfter(axiomaAdmin.getNextEl(elementToBeMoved, "th"));
                    axiomaAdmin.saveOrder();

                })


            }

        );
    }


    // Get Next Showing Element
    this.getNextEl = function (el, name) {
        for (var i = 0; i < 1000; i++) {
            el = el.next(name);
            if (el.is(":visible")) {
                return el;
            }
        }

    }


    // Get Previous Showing Element
    this.getPrevEl = function (el, name) {
        for (var i = 0; i < 1000; i++) {
            el = el.prev(name);
            if (el.is(":visible")) {
                return el;
            }
        }

    }

    this.appendShowHandler = function () {
        $(".showColumn").on('click', function (e) {
            e.preventDefault();
            axiomaAdmin.showCoulumn($(this).attr("data-index"));
        });
    }


    this.loadTableData = function (el) {


        el = el.closest("a");
        $.sortData.sortIndex = el.attr("data-index");
        src = el.attr("href");
        //show loading
        jQuery.ajax({

            method: "GET",
            url: src + "?t=" + Math.random(),
            success: function (data) {
                jQuery("#load").html(data);
                this.sortCtrl();
                this.RefreshTable();
            }

        });
    };

    this.updateSortDB = function () {

        if (typeof $.sortData === 'undefined') {
            $.sortData = {};
        }

        jQuery.ajax({
            type: "POST",
            url: sortPath + "?t=" + Math.random(),
            contentType: 'application/json',
            data: JSON.stringify($.sortData),
            processData: false,
            dataType: 'json',
            success: function (data) {
                console.log("XHR Finished SuccessFully");
                setTimeout('$("span.btn-mini").css("visibility","visible");', 1000);
                axiomaAdmin.busy = false;
            }
        });
    }

    // Get Start Sorting
    this.getSortDB = function () {
        $("span.btn-mini").css("visibility", "hidden").show();
        jQuery.ajax({
            type: "GET",
            url: GetSortPath + "?t=" + Math.random(),
            contentType: 'application/json',
            dataType: 'json',
            success: function (data) {
                $.sortData = data;
                $.sortData.hidden = axiomaAdmin.unique($.sortData.hidden);
                axiomaAdmin.sortCtrl();

                if ($.sortData.sortIndex != null) {

                } else {

                    axiomaAdmin.RefreshTable();
                }
                $("span.btn-mini").css("visibility", "visible");
            }
        });
    }


    // Refresh The Table
    this.RefreshTable = function () {

        $.sortData.hidden = this.unique($.sortData.hidden);

        $.each($.sortData.hidden, function (index, data) {
            axiomaAdmin.hideCoulumn(data);
        });
        this.updateSortDB();
        $("ul.dragtable-sortable").remove();
        $("#load").show(0);

        this.ArrangeTableElements();
    }


    // Show and Hide Table Columns
    this.hideCoulumn = function (index) {

        $.sortData.hidden = this.unique($.sortData.hidden);
        $("tr th[data-index=" + index + "]").hide(0);
        $("tr td[data-index=" + index + "]").hide(0);
        $("#hidden_cols").append("<a href=\"\" class=\"showColumn\" data-index=\"" + index + "\" id=\"hiddenCol_" + index + "\">" + $("tr th[data-index=" + index + "] span.title").text() + "</a>&nbsp;&nbsp;");
        $.sortData.hidden.unshift(index);
        this.appendShowHandler();
    }

    this.showCoulumn = function (index) {
        $("tr th[data-index=" + index + "]").show(0);
        $("tr td[data-index=" + index + "]").show(0);
        $("#hiddenCol_" + index).remove();
        $.sortData.hidden.remove(index);
        $.sortData.hidden = this.unique($.sortData.hidden);
        this.updateSortDB();
        axiomaAdmin.hideLR();

    }


    // Watcher for Hidden columns
    $(function () {
        var $div = $("#column_filter");
        var html = $div.html();
        var checking = setInterval(function () {
            var newhtml = $div.html();
            if (html != newhtml) {
                myCallback();
                html = newhtml;
            }
        }, 100);

        function myCallback() {
            if ($("#column_filter #hidden_cols").children().length < 1) {
                $div.hide(0);
            } else {
                $div.show(0);
            }
        }
    });


    // Save Ordering
    this.saveOrder = function () {

        $.sortData.order = [];
        $.each($("#sonata_list thead tr th"), function (index, data) {
            if (index != 0 && index < $("#sonata_list thead tr th").length - 1) {

                $.sortData.order.push($(data).attr("data-index"));
            }
        });

        $.sortData.order = this.unique($.sortData.order)

        $("span.btn-mini").css("visibility", "hidden").show();

        console.log("Ordering Saved", $.sortData.order);
        axiomaAdmin.updateSortDB();
        axiomaAdmin.hideLR();
    }

    this.arraySearch  = function (needle, haystack, argStrict) {

        var strict = !!argStrict,
            key = '';

        if (haystack && typeof haystack === 'object' && haystack.change_key_case) { // Duck-type check for our own array()-created PHPJS_Array
            return haystack.search(needle, argStrict);
        }
        if (typeof needle === 'object' && needle.exec) { // Duck-type for RegExp
            if (!strict) { // Let's consider case sensitive searches as strict
                var flags = 'i' + (needle.global ? 'g' : '') +
                    (needle.multiline ? 'm' : '') +
                    (needle.sticky ? 'y' : ''); // sticky is FF only
                needle = new RegExp(needle.source, flags);
            }
            for (key in haystack) {
                if (needle.test(haystack[key])) {
                    return key;
                }
            }
            return false;
        }

        for (key in haystack) {
            if ((strict && haystack[key] === needle) || (!strict && haystack[key] == needle)) {
                return key;
            }
        }

        return false;
    }

    // Pre Arrange Table Elements
    this.ArrangeTableElements = function () {
        if (typeof  $.sortData.order != "undefined" && $.sortData.order != null) {

            $('#sonata_list thead tr th').each(function (index, data) {
                if (!$(data).hasAttr("data-sid")) {
                    var key = axiomaAdmin.arraySearch($(data).attr("data-index"), $.sortData.order);
                    $(data).attr("data-sid", key + 10);
                }

            })

            $('#sonata_list thead tr>th').tsort({
                attr: "data-sid"
            });


            $('#sonata_list tbody tr').each(function (index, data) {
                $(data).children().each(function (index2, data2) {
                    if (!$(data2).hasAttr("data-sid")) {
                        var key = axiomaAdmin.arraySearch($(data2).attr("data-index"), $.sortData.order);
                        $(data2).attr("data-sid", key + 10)
                    }

                });

                $(this).children("td").tsort({
                    attr: "data-sid"
                });
            })
        }


        this.hideLR();
    }

};

//Some Usable Functions
$.fn.hasAttr = function (name) {
    return this.attr(name) !== undefined;
};

// Removes an item From JS Array
Array.prototype.remove = function () {
    var what, a = arguments, L = a.length, ax;
    while (L && this.length) {
        what = a[--L];
        while ((ax = this.indexOf(what)) !== -1) {
            this.splice(ax, 1);
        }
    }
    return this;
};

//Initialisation
axiomaAdmin.getSortDB();
