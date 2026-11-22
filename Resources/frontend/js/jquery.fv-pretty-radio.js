$.fn.fvPrettyRadio = function (action) {
    if (action === 'update') {
        return this.each(function() {
            $(this).find('input[type="radio"]').each(function() {
                let $radio = $(this);
                let $prettyRadio = $radio.closest('.fvPrettyRadio');
                if ($radio.prop('checked')) {
                    $prettyRadio.addClass('fvPrettyRadioSelected');
                } else {
                    $prettyRadio.removeClass('fvPrettyRadioSelected');
                }
            });
        });
    }

    return this.each(function() {
        let $container = $(this);
        let $inputs = $container.find(":radio");
        $inputs.css('opacity', '0');
        let inputNames = $.unique($inputs.map(function () {
            return $(this).attr('name');
        }).get());

        $.each(inputNames, function (index, value) {
            let $element = $container.find("input[name='" + value + "']");
            let elementType = $element.attr("type");
            $element.wrapAll('<div class="fvPrettyRadioWrapper" />');
            if (elementType === "radio") {
                $element.wrap(function () {
                    let title = $(this).attr("title");
                    let imageDiv = '<div class="fvPrettyRadioImg"><img src="' + $(this).data('image') + '"></div>';

                    return '<div class="fvPrettyRadio">' +
                        '<span class="fvPrettyRadioItem">' +
                        '<span class="fvPrettyRadioItemInner">' + title + imageDiv + '</span>' +
                        '</span>' +
                        '</div>';
                });
            }
        });

        $container.on('click', '.fvPrettyRadio', function () {
            let $button = $(this);
            $button.siblings().removeClass("fvPrettyRadioSelected");
            $button.addClass("fvPrettyRadioSelected");
            $button.find(":radio").prop("checked", true).change();
        });

        // Initial update to set correct classes
        $container.find('input[type="radio"]:checked').closest('.fvPrettyRadio').addClass('fvPrettyRadioSelected');
    });
};