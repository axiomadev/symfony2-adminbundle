jQuery(function ($) {
    $(window).unbind("beforeunload");

    $.handleLinks();

    $(".nav-tabs a").click(function (e) {

        $(".tab-pane").removeClass("active");
    });


    $("body").on("click", '.ax_tab', function (e) {
        e.preventDefault();

        $(".tab-pane").removeClass("active");
          if ($("div#" + $(this).attr('id')).length < 1) {
              $("#all_content").empty().load($(this).attr('data-href') + "?forceStandard=1 #all_content");
          }

        $("div#" + $(this).attr('id')).addClass("active");

    });


    $("body").on("click", ".tab-content a", function (e) {
        e.preventDefault();
        $("#all_content").empty().load($(this).attr('href') + "?forceStandard=1 #all_content");
    })


    if(getURLParameter("selectedTab")!="null"){
        var index = parseInt(getURLParameter("selectedTab"));
        $($(".nav-tabs li")[index]).children()[0].click();
    }



});


// Ajax Links Handling Function
$.handleLinks = function(){

    // Saving
    $("body").on("click","#all_content input[type=submit]", function(e){
        e.preventDefault();
        $(".sonata-ba-form form").ajaxSubmit({
            success: function(data){
                $("#messageBox").html($(data).find("div.alert"));
                setTimeout('$("#messageBox").empty()',5000);
            }
        })
    });


    // Set Filters
    $("body").on("click",".filter_container input.btn-primary", function(e){
        e.preventDefault();
        $(".sonata-filter-form").ajaxSubmit({
            success: function(data){
                $("#all_content").html(data);
            }
        });
    });

    // Set Filters
    $("body").on("click",".filter_container a.btn", function(e){
        e.preventDefault();
        window.location.href = axModuleBaseURL + "?selectedTab=" + (parseInt($("li.active").index())-1);
    });


    // Delete
    $("body").on("click",".btn-danger", function(e){
        e.preventDefault();
        $("div.form-actions form").ajaxSubmit({
            success: function(data){
                $("#messageBox").html($(data).find("div.alert"));
                setTimeout('$("#messageBox").empty();  window.location.href = window.location.href.split(\'?\')[0] + "?selectedTab="+$(".nav-tabs li.active").index()',1000);
            }
        });
    });


    // Handle Links
    $("body").on("click","#all_content a",function(e){
        e.preventDefault();
        $("#all_content").empty().load($(this).attr('href') + "?forceStandard=1 #all_content");
    })

    // Inline Form
    // Set Filters
    $("body").on("click",".form-inline input[type=submit]", function(e){
        e.preventDefault();
        $("#loader form").ajaxSubmit({
            success: function(data){
                $("#all_content").html(data);
                $("#batchDelete").click(function(e){
                    e.preventDefault();
                    window.location.href = axModuleBaseURL+"?selectedTab=" + (parseInt($("li.active").index())-1);
                })
            }
        });


    });

}

// Function to get query string parameter
function getURLParameter(name) {
    return decodeURI(
        (RegExp(name + '=' + '(.+?)(&|$)').exec(location.search)||[,null])[1]
    );
}