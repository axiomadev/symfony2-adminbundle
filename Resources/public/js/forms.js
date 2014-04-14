;(function($){
    /**
     * Set form image type as prototype to jQuery
     */
    $.fn.formAttachType = function()
    {
        $(this).each(function(){
            var $this = $(this),
                widgetPrototype = $(this).attr('data-prototype');

            $(this).find('a.delete').click(function(){
                $($this.parent()).html(widgetPrototype);
            });

            return false;
        })
    }
})(jQuery);