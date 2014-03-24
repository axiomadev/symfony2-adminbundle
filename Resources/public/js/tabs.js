jQuery(function ($) {
    $(window).unbind("beforeunload");

    id = $('.object-id').val();

    $.handleLinks();

    $(".nav-tabs a").click(function (e) {

        $(".tab-pane").removeClass("active");
    });

    $("body").on("click",".field-image-container a.delete", function(e){
        $($(this).parent()).html($(this).parent().data('prototype'));
    });

    $("body").on("click", '.ax_tab', function (e) {
        e.preventDefault();
        var dataIndex = $(this).attr('data-index');
        if ($(this).closest('#all_content').length == 0) {
            history.pushState(null,null,'?selectedTab='+dataIndex);
        }
        tabId = $(this).attr('id');

        //$(".is-ajax-loaded").length == 1 - this check need when loaded edit form of related object
        //and happends click on first tab in nav bar. it is necessary, because edit form also has ("div#" + $(this).attr('id'))
        if ($(this).closest('#all_content').length == 0 && ($(this).attr('data-index') == 1 && $(".is-ajax-loaded").length == 1) || $('div .tab-pane[data-tab="'+tabId+'"]').length < 1) {
              showLoader();
              $.ajax({
                  url: $(this).attr('data-href') + "?forceStandard=1",
                  success: function(data) {
                    $("#all_content").html($(data).find('#all_content'))
                    $('.select2').select2({width : 'resolve'});
                    //$(".tab-pane").removeClass("active");
                    // update id in nav tabs href - it needs for html5 validation
                    if ($(".tab-pane").length > 0) {
                        $(".tab-pane").each(function() {
                           var tabPaneId = $(this).attr('id');
                           var navTabId = $(this).attr('data-tab');
                           $('#' + navTabId).attr('href', '#' + tabPaneId);
                        });
                    }
                    $('div .tab-pane[data-tab="'+tabId+'"]').addClass('active')
                    $('.has-errors').addClass('hide');
                    hideLoader();
                  }
              });
          }
          else {
              $('div .tab-pane[data-tab="'+tabId+'"]').addClass("active");
          }
    });


    /*$("body").on("click", ".tab-content a", function (e) {
        e.preventDefault();
        $("#all_content").empty().load($(this).attr('href') + "?forceStandard=1 #all_content");
    })*/


    if(getURLParameter("selectedTab")!="null"){
        var index = parseInt(getURLParameter("selectedTab")) - 1;
        $($(".nav-tabs li")[index]).children()[0].click();
    }



});


// Ajax Links Handling Function
$.handleLinks = function(){

    // Saving
    $("body").on("click","#all_content input[type=submit]", function(e){
        var isSpecialTab = parseInt($("li.active a").attr('special-tab'));

        if (isSpecialTab == 1) {
            afterSubmit = $(this).attr('after-submit');
            e.preventDefault();

            showLoader();
            $(".sonata-ba-form form").ajaxSubmit({
                success: function(data){
                    hideLoader();
                    //show error
                    if ($(data).find('.alert-error').length) {
                        $("#all_content").html($(data).find('.tabbable-nav'));
                        $("#all_content").append($(data).find('#all_content'))
                        $("#all_content").append('<div class="is-ajax-loaded"></div>');
                        $('.select2').select2({width : 'resolve'});
                        afterLoad(true, false);
                    }
                    //edit this object
                    else if (afterSubmit == 'to-edit') {
                        $("#all_content").html($(data).find('.tabbable-nav'));
                        $("#all_content").append($(data).find('#all_content'))
                        $("#all_content").append('<div class="is-ajax-loaded"></div>');
                        $('.select2').select2({width : 'resolve'});
                        afterLoad(true, true);
                    }
                    //go to list of objects
                    else if (afterSubmit == 'to-list') {
                        $("#messageBox").html($(data).find("div.alert"));
                        setTimeout('$("#messageBox").empty()',5000);
                        var href = $('li.active a').attr('data-href');
                        $("#all_content").empty().load(href + " #all_content");
                    }
                    //go to new object creation
                    else if (afterSubmit == "to-create") {
                        $("#messageBox").html($(data).find("div.alert"));
                        setTimeout('$("#messageBox").empty()',5000);
                        $('.sonata-action-element .icon-plus').parent().trigger('click');
                        $('.select2').select2({width : 'resolve'});
                        afterLoad(false, false);
                    }
                    else {
                        $("#all_content").html($(data).find('.tabbable-nav'));
                        $("#all_content").append($(data).find('#all_content'))
                        if (isSpecialTab == 0) {
                            if(getURLParameter("selectedTab")!="null"){
                                var index = parseInt(getURLParameter("selectedTab")) - 1;
                                $($(".nav-tabs li")[index]).children()[0].click();
                            }
                        }
                        $('.select2').select2({width : 'resolve'});
                    }
                }
            })
        }
    });


    // Set Filters
    $("body").on("click",".filter_container input.btn-primary", function(e){
        e.preventDefault();
        showLoader();
        $(".sonata-filter-form").ajaxSubmit({
            success: function(data){
                $("#all_content").html(data);
                hideLoader();
            }
        });
    });

    // Batch
    $("body").on("click",".btn-danger-batch", function(e){
        e.preventDefault();
        showLoader();
        $("div.form-actions form").ajaxSubmit({
            success: function(data){
                $("#messageBox").html($(data).find("div.alert"));
                var href = $('li.active a').attr('data-href');
                $("#all_content").empty().load(href + " #all_content");
                setTimeout('$("#messageBox").empty();', 3000);
                hideLoader();
            }
        });
    });

    // Handle Links
    $("body").on("click","#all_content a",function(e){
        if ($(this).hasClass('ax_tab')) {
            e.preventDefault();
            return false;
        }
        var href = $(this).attr('href');

        //case: opened edit form of related object with own tabs
//        if ($("li.active a").length > 1) {
//            var isSpecialTab = parseInt($("li.active a").eq(1).attr('special-tab'));
//        }
//        else {
            var isSpecialTab = parseInt($("li.active a").attr('special-tab'));
   //     }


        if (isSpecialTab == 1 && !($(this).hasClass('no-ajax'))) {
            e.preventDefault();

            var idParam = '';
            if (id !== undefined) {
                idParam = '&objectId='+id;
            }

            if ($(this).hasClass('sonata-action-element') && $(this).find('.icon-list').length) {
                href = $("li.active a").attr('data-href');
            }

            if (href.indexOf('?filters=reset') + 1) {
                return;
            }

            //if href already has some parameters
            var delimiter = '?';
            var params = href.split('?');
            if (params.length > 1) {
                delimiter = '&';
            }

            showLoader();
            $.ajax({
                url: href + delimiter + "isAjax=1&forceStandard=1"+idParam,
                success: function(data) {
                    $("#all_content").html($(data).find('.tabbable-nav'));
                    $("#all_content").append($(data).find('#all_content'));
                    $("#all_content").append('<div class="is-ajax-loaded"></div>');
                    afterLoad(true, true);
                    hideLoader();
                    $('.select2').select2({width : 'resolve'});
                }
            });
        }
    })

    // Delete
    $("body").on("click",".btn-danger", function(e){
        if (!($(this).hasClass('no-ajax'))) {
            e.preventDefault();
            showLoader();
            $("div.form-actions form").ajaxSubmit({
                success: function(data){
                    $("#messageBox").html($(data).find("div.alert"));
                    var href = $('li.active a').attr('data-href');
                    $("#all_content").empty().load(href + " #all_content");
                    setTimeout('$("#messageBox").empty();', 3000);
                    hideLoader();
                }
            });
        }
    });


    // Set Filters
    $("body").on("click",".filter_container a.btn", function(e){
        e.preventDefault();
        showLoader();
        $("#all_content").empty().load($("li.active a").attr('data-href')+ "?forceStandard=1 #all_content");
        hideLoader();
    });

    // Inline Form
    // Set Filters
    $("body").on("click",".form-inline input[type=submit]", function(e){
        e.preventDefault();
        showLoader();
        $("#loader form").ajaxSubmit({
            success: function(data){
                $("#all_content").html(data);
                hideLoader();
                $("#batchDelete").click(function(e){
                    e.preventDefault();
                    $("#all_content").empty().load($("li.active a").attr('data-href')+ "?forceStandard=1 #all_content");
                })
            }
        });


    });

}

function getArticles(catalogId, clearSelected) {
    $.post(
        Routing.generate('get_catalog_articles', {id: catalogId}),
        function (data) {
            $('option', $('.catalog-article')).remove();

            if (clearSelected == true) {
                $($('.catalog-article')).select2('data',null);
            }

            count = 1;
            $.each(data, function(id, title) {
                $(".catalog-article").append($('<option>', {value: id, text: title}));
                if (count == 1) {
                    $(".catalog-article").select2('val',id);
                }
                count++;
            });
        }
    )
}

function loadCatalogArticles(refreshSelect, toEdit)
{
    // load catalog articles depending on catalog (user bookmark)
    if ($('.catalog-new-bookmark').length > 0) {

        if (refreshSelect == true) {
            if ($('.catalog-new-bookmark').val() == '') {
                $('option', $('.catalog-article')).remove();
                $($('.catalog-article')).select2('data',null);
            }
            else {
                getArticles($('.catalog-new-bookmark').val(), true);
            }
        }
        else {
            $('option', $('.catalog-article')).remove();
            $($('.catalog-article')).select2('data',null);
        }

        $('.catalog-new-bookmark').change(function() {
            if ($(this).val() == '') {
                $('option', $('.catalog-article')).remove();
                $($('.catalog-article')).select2('data',null);
            }
            else {
                getArticles($(this).val(), true);
            }
        });
    }

    if ($('.catalog-existed-bookmark').length > 0) {

        if (refreshSelect == true) {
            if ($('.catalog-existed-bookmark').val() == '') {
                $('option', $('.catalog-article')).remove();
                $($('.catalog-article')).select2('data',null);
            }
            else {
                if (toEdit == false) {
                    getArticles($('.catalog-existed-bookmark').val(), true);
                }
            }
        }

        $('.catalog-existed-bookmark').change(function() {
            if ($(this).val() == '') {
                $('option', $('.catalog-article')).remove();
                $($('.catalog-article')).select2('data',null);
            }
            else {
                getArticles($(this).val(), true);
            }
        });
    }
}

function afterLoad(refreshSelect, toEdit) {
    loadCatalogArticles(refreshSelect, toEdit);
}

function showLoader() {
    $('#loader-container').show();
    $('#all_content').hide();
}

function hideLoader() {
    $('#loader-container').hide();
    $('#all_content').show();
}

// Function to get query string parameter
function getURLParameter(name) {
    return decodeURI(
        (RegExp(name + '=' + '(.+?)(&|$)').exec(location.search)||[,null])[1]
    );
}