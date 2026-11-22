(function ($) {
    $.plugin('fvSeminarSelection', {
        defaults: {
            organizerFetchUrl: '',
            seminarFetchUrl: '',
            cartCapabilityUrl: '',
            cartUserRegisterFormUrl: '',
            cartAccommodationFormUrl: '',
            editSeminarFormUrl: '',
            clearFormDataUrl: '',
            calculateTotalPriceUrl: '',
            orderNumber: '',
            currencySymbol: '',
            closeModalSelector: '*[data-fvSeminarCloseModal="true"]',
            cartContainerSelector: '*[data-fvSeminarCartContainer="true"]',
            modalTotalPriceSelector: '*[data-fvSeminarModalTotalPrice="true"]',
            cartUserRegisterFormSelector: '*[data-fvSeminarUserRegister="true"]',
            fvSeminarEditForm: '*[data-fvSeminarEditForm="true"]',
            cartUserRegisterButtonSelector: '*[data-fvSeminarUserRegisterButton="true"]',
            cartUserRegisterNewParticipantButtonSelector: '*[data-fvSeminarUserRegisterNewParticipantButton="true"]',
            buyFormSelector: '*[data-add-article="true"]',
            buyButtonSelector: '*[data-fvSeminarBuyButton="true"]',
            fieldsSelector: 'select.fv-seminar-select',
            organizerFieldId: 'fvOrganizerNr',
            seminarFieldId: 'fvSeminarNr',
            selectionModalPanelSelector: '.fv-seminar-selection--modal-panel',
            seminarOverviewId: 'fvSeminarOverview',
            seminarDescriptionId: 'fvSeminarDescription',
        },

        init: function () {
            let me = this;
            this.applyDataAttributes(false);

            me.seminarField = me.$el.find('#' + me.opts.seminarFieldId);
            me.organizerField = me.$el.find('#' + me.opts.organizerFieldId);
            me.registerListeners();

            setTimeout(function() {
                me.loadFormData();
            }, 100);
        },

        loadFormData: function() {
            let formData = localStorage.getItem('fvSeminarFormData');
            if (formData) {
                formData = JSON.parse(formData);
                Object.keys(formData).forEach(function(key) {
                    let field = $('input[name="' + key + '"], select[name="' + key + '"], textarea[name="' + key + '"]');
                    if (field.length) {
                        if (field.is('select')) {
                            field.val(formData[key]).trigger('change');
                        } else if (field.attr('type') === 'radio' || field.attr('type') === 'checkbox') {
                            field.filter('[value="' + formData[key] + '"]').prop('checked', true).trigger('change');
                        } else {
                            field.val(formData[key]).trigger('change');
                        }
                    } else {
                    }
                });
            } else {
                console.log('No form data found in localStorage');
            }
        },
        registerListeners: function () {
            let me = this;
            me._on(me.opts.fieldsSelector, 'change', $.proxy(me._onChangeSeminarSelection, me));
            me._on(me.opts.cartUserRegisterFormSelector, 'submit', $.proxy(me._onFormSubmit, me));
            me._on(me.opts.fvSeminarEditForm, 'submit', $.proxy(me._onEditFormSubmit, me));
            me._on(me.opts.cartUserRegisterNewParticipantButtonSelector, 'click', $.proxy(me._onLoadNewParticipantForm, me));
            me._on(me.opts.closeModalSelector, 'click', $.proxy(me._onCloseModalWindow, me));
            me._on('*[data-fvSeminarPreviousStep="true"]', 'click', $.proxy(me._onLoadPreviousStep, me));
            me._on(me.opts.cartUserRegisterFormSelector, 'change', $.proxy(me._onFormChange, me));
            $(document).off('click', '*[data-seminar-edit="true"]');
            $(document).on('click', '*[data-seminar-edit="true"]', function(event) {
                event.stopPropagation();
                me._onEditButtonClick(event);
            });

            let selectionModalPanel = $(me.opts.selectionModalPanelSelector).first();
            if (selectionModalPanel.length) {
                selectionModalPanel.find('.fvPrettyRadio').each(function () {
                    $(this).on('click', $.proxy(me._onSelectModalPanelChoice, me));
                });
            }
        },
        _onFormChange: function (event) {
            let me = this;
            let $form = $(event.currentTarget).closest('form');
            let formData = {};

            $form.find('input, select, textarea').each(function() {
                let $field = $(this);
                let name = $field.attr('name');
                if (name) {
                    let value = $field.val();
                    if ($field.attr('type') === 'radio' || $field.attr('type') === 'checkbox') {
                        if ($field.is(':checked')) {
                            formData[name] = value;
                        }
                    } else {
                        formData[name] = value;
                    }
                }
            });

            localStorage.setItem('fvSeminarFormData', JSON.stringify(formData));

            // Recalculate total price when accommodation or catering changes
            if (event.target.name === 'accommodationNr' || event.target.name === 'cateringNr') {
                me._recalculateTotalPrice();
            }
        },
        _recalculateTotalPrice: function() {
            let me = this;
            $.ajax({
                type: 'POST',
                url: me.opts.calculateTotalPriceUrl,
                data: {
                    orderNumber: String(me.opts.orderNumber),
                    organizerNr: me.organizerField.val(),
                    seminarNr: me.seminarField.val(),
                    accommodationNr: $('input[name="accommodationNr"]:checked').val(),
                    cateringNr: $('input[name="cateringNr"]:checked').val()
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                },
                success: function (data) {
                    if (data && data.totalPriceNumeric > 0) {
                        $(me.opts.modalTotalPriceSelector).html(data.totalPrice + ' ' + me.opts.currencySymbol);
                    }
                }
            });
        },

        clearFormData: function(callback) {
            $.ajax({
                type: 'POST',
                url: this.opts.clearFormDataUrl,
                data: {
                    orderNumber: String(this.opts.orderNumber)
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                },
                success: function(response) {
                    if(response.success) {
                        localStorage.removeItem('fvSeminarFormData');
                        if (typeof callback === 'function') {
                            callback();
                        }
                    } else {
                        console.error('Failed to clear form data');
                    }
                }
            });
        },

        _onLoadPreviousStep: function (event) {
            let me = this;
            let currentStep = $(event.target).closest('form').data('step');
            let previousStep = currentStep - 1;

            let url;
            switch (previousStep) {
                case 1:
                    url = me.opts.cartUserRegisterFormUrl;
                    break;
                case 2:
                    url = me.opts.cartAccommodationFormUrl;
                    break;
                default:
                    return;
            }

            $.ajax({
                type: 'POST',
                url: url,
                data: {
                    orderNumber: String(me.opts.orderNumber),
                    organizerNr: me.organizerField.val(),
                    seminarNr: me.seminarField.val(),
                    isSeminarBuyable: 1,
                    step: previousStep
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                    $.modal.setContent(me._getLoadingIndicatorContent());
                },
                success: function (data) {
                    $.modal.setTitle(data.title);
                    $.modal.setContent(data.content);
                    me.registerListeners();

                    if (data.formData) {
                        me.fillFormWithData(data.formData);
                    }
                }
            });
        },

        fillFormWithData: function(formData) {
            Object.keys(formData).forEach(function(key) {
                let field = $('[name="' + key + '"]');
                if (field.length) {
                    if (field.is('select')) {
                        field.val(formData[key]).trigger('change');
                    } else if (field.attr('type') === 'radio' || field.attr('type') === 'checkbox') {
                        field.filter('[value="' + formData[key] + '"]').prop('checked', true).trigger('change');
                    } else if (field.attr('type') === 'date') {
                        let date = new Date(formData[key]);
                        let formattedDate = date.getFullYear() + '-' +
                            ('0' + (date.getMonth() + 1)).slice(-2) + '-' +
                            ('0' + date.getDate()).slice(-2);
                        field.val(formattedDate).trigger('change');
                    } else {
                        field.val(formData[key]).trigger('change');
                    }
                } else {
                }
            });
        },

        _onEditButtonClick: function(event) {
            event.preventDefault();
            let me = this;
            let $button = $(event.currentTarget);
            let seminarData = $button.data('seminar-data');
            let seminarSelection = $button.data('seminar-selection');
            let basketItemId = $button.data('basket-item-id');

            $.ajax({
                type: 'POST',
                url: me.opts.editSeminarFormUrl,
                data: {
                    orderNumber: $button.data('ordernumber'),
                    organizerNr: $button.data('organizernr'),
                    seminarNr: $button.data('seminarnr'),
                    isSeminarBuyable: 1,
                    editMode: true,
                    seminarData: seminarData,
                    seminarSelection: seminarSelection,
                    basketItemId: basketItemId
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                    $.loadingIndicator.open({
                        closeOverlay: false,
                        closeOnClick: false
                    });
                },
                success: function (data) {
                    $.loadingIndicator.close(function () {
                        $.modal.open(data.content, {
                            title: data.title,
                            modalbox: true,
                            width: 700,
                            sizing: 'content',
                            closeOnOverlay: false,
                            showCloseButton: true,
                            additionalClass: 'fv-seminar-selection--modal-panel'
                        });

                        setTimeout(function() {
                            me._fillFormWithSeminarData(seminarData, seminarSelection, basketItemId);
                        }, 100);

                        me.registerListeners();
                    });
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    $.loadingIndicator.close();
                    $.modal.open('<div class="error-message">An error occurred. Please try again later.</div>', {
                        title: 'Error',
                        modalbox: true,
                        width: 700,
                        sizing: 'content',
                        closeOnOverlay: false,
                        showCloseButton: true
                    });
                }
            });
        },

        _fillFormWithSeminarData: function(seminarData, seminarSelection, basketItemId) {
            $('select[name="salutation"]').val(seminarSelection.salutation);
            $('input[name="firstname"]').val(seminarSelection.firstname);
            $('input[name="lastname"]').val(seminarSelection.lastname);
            $('input[name="email"]').val(seminarSelection.email);
            $('input[name="phone"]').val(seminarSelection.phone);
            $('input[name="birthplace"]').val(seminarSelection.birthplace);
            $('input[name="basketItemId"]').val(basketItemId);

            // Convert date from "dd.MM.yyyy" to "yyyy-MM-dd"
            let birthdayParts = seminarSelection.birthday.split(".");
            let formattedBirthday = birthdayParts[2] + '-' + birthdayParts[1] + '-' + birthdayParts[0];
            $('input[name="birthday"]').val(formattedBirthday);

            let accommodationFound = false;
            let cateringFound = false;

            if (Array.isArray(seminarData) && seminarData.length > 0) {
                for (let i = 0; i < seminarData.length; i++) {
                    if (seminarData[i].fv_seminar_accommodation_article === "1") {
                        $('input[name="accommodationNr"][value="' + seminarData[i].ordernumber + '"]').prop('checked', true);
                        accommodationFound = true;
                    }
                    if (seminarData[i].fv_seminar_catering_article === "1") {
                        $('input[name="cateringNr"][value="' + seminarData[i].ordernumber + '"]').prop('checked', true);
                        cateringFound = true;
                    }
                }
            }
            if (!accommodationFound) {
                $('input[name="accommodationNr"][value="0"]').prop('checked', true);
            }

            if (!cateringFound) {
                $('input[name="cateringNr"][value="0"]').prop('checked', true);
            }
            $('input[name="accommodationNr"]:checked, input[name="cateringNr"]:checked').change();
            $("#fvSeminarAccommodationSelection, #fvSeminarCateringSelection").fvPrettyRadio('update');
        },
        _onChangeSeminarSelection: function (event) {
            let me = this
            let $el = $(event.currentTarget);
            let id = $el.attr('id');

            if (id === me.opts.organizerFieldId) {
                me._reloadSeminarField($el.val());
            } else if (id === me.opts.seminarFieldId) {
                me._reloadOrganizerField($el.val());
            }

            me._enableCartCapability(
                (me.seminarField.val() !== '' &&  me.organizerField.val() !== '')
            );
        },

        _reloadSeminarField: function (organizerNr) {
            let me = this;

            $.ajax({
                type: 'POST',
                url: me.opts.seminarFetchUrl,
                data: {
                    orderNumber: String(me.opts.orderNumber),
                    organizerNr: organizerNr,
                    selectedSeminarNr: me.seminarField.val()
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                },
                success: function (response) {
                    me.seminarField.html(response);
                }
            });
        },

        _reloadOrganizerField: function (seminarNr) {
            let me = this;

            $.ajax({
                type: 'POST',
                url: me.opts.organizerFetchUrl,
                data: {
                    orderNumber: String(me.opts.orderNumber),
                    seminarNr: seminarNr,
                    selectedOrganizerNr: me.organizerField.val()
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                },
                success: function (response) {
                    me.organizerField.html(response);
                }
            });
        },

        _enableCartCapability: function (enabled) {
            let me = this;
            $(me.opts.buyButtonSelector).prop('disabled', !enabled);

            $.ajax({
                type: 'POST',
                url: me.opts.cartCapabilityUrl,
                data: {
                    orderNumber: String(me.opts.orderNumber),
                    cartCapability: enabled ? 1 : 0,
                    selectedSeminarNr: me.seminarField.val(),
                    selectedOrganizerNr: me.organizerField.val()
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                    $('#' + me.opts.seminarOverviewId).html('');
                    $('#' + me.opts.seminarDescriptionId).html('');
                    let notBuyableInfo = $('#fvSeminarNotBuyableInfo');
                    if (notBuyableInfo.length) {
                        notBuyableInfo.remove();
                    }
                },
                success: function (response) {
                    $(me.opts.cartContainerSelector).html(response.content);

                    if (enabled) {
                        let $buyButtonSelector = $(me.opts.buyButtonSelector);
                        $buyButtonSelector.removeClass('is--primary');
                        $buyButtonSelector.removeClass('is--secondary');

                        $('#' + me.opts.seminarOverviewId).html(response.seminarOverview);
                        $('#' + me.opts.seminarDescriptionId).html(response.seminarDescription);

                        if (response.isSeminarBuyable) {
                            $buyButtonSelector.html($buyButtonSelector.data('fvseminarbuyablelabel'));
                            $buyButtonSelector.addClass('is--primary');
                            $buyButtonSelector.unbind('click').on('click', $.proxy(me._onClickBuyButton, me, true));
                        } else {
                            let notBuyableInfoText = $buyButtonSelector.data('fvseminarwaitinglisttext');
                            $('<div id="fvSeminarNotBuyableInfo" class="alert">' + notBuyableInfoText + '</div>').insertBefore($buyButtonSelector);
                            $buyButtonSelector.html($buyButtonSelector.data('fvseminarwaitinglistlabel'));
                            $buyButtonSelector.addClass('is--secondary');
                            $buyButtonSelector.unbind('click').on('click', $.proxy(me._onClickBuyButton, me, false));
                        }
                    }
                }
            });
        },

        _onSelectModalPanelChoice: function (event) {
            let me = this
            let $el = $(event.currentTarget);
            let input = $el.find('input');
            if (input.length) {
                $.ajax({
                    type: 'POST',
                    url: me.opts.calculateTotalPriceUrl,
                    data: {
                        orderNumber: String(me.opts.orderNumber),
                        organizerNr: me.organizerField.val(),
                        seminarNr: me.seminarField.val(),
                        accommodationNr: String(input.data('accommodation')),
                        cateringNr: String(input.data('catering'))
                    },
                    beforeSend: function (xhr) {
                        xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                    },
                    success: function (data) {
                        if (data && data.totalPriceNumeric > 0) {
                            $(me.opts.modalTotalPriceSelector).html(data.totalPrice + ' ' + me.opts.currencySymbol);
                        }
                    }
                });
            }
        },

        _onClickBuyButton: function (isSeminarBuyable, event) {
            this.clearFormData();
            event.preventDefault();
            event.stopPropagation();
            let me = this

            $.ajax({
                type: 'POST',
                url: me.opts.cartUserRegisterFormUrl,
                data: {
                    orderNumber: String(me.opts.orderNumber),
                    organizerNr: me.organizerField.val(),
                    seminarNr: me.seminarField.val(),
                    isSeminarBuyable: (isSeminarBuyable ? 1 : 0)
                },
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                    $.loadingIndicator.open({
                        closeOverlay: false,
                        closeOnClick: false
                    });
                },
                success: function (data) {
                    $.loadingIndicator.close(function () {
                        $.modal.open(data.content, {
                            title: data.title,
                            modalbox: true,
                            width: 700,
                            sizing: 'content',
                            closeOnOverlay: false,
                            showCloseButton: true,
                            additionalClass: 'fv-seminar-selection--modal-panel'
                        });
                        me.registerListeners();
                    });
                }
            });
        },

        _onFormSubmit: function (event) {
            event.preventDefault();
            let me = this;
            let $el = $(event.currentTarget);

            me._onFormChange(event);

            $.ajax({
                type: 'POST',
                url: $el.attr('action'),
                data: $el.serialize(),
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                    $.modal.setContent(me._getLoadingIndicatorContent());
                },
                success: function (data) {
                    $.modal.setTitle(data.title);
                    $.modal.setContent(data.content);
                    me.registerListeners();
                    me.loadFormData();
                }
            });
        },

        _onEditFormSubmit: function (event) {
            event.preventDefault();
            let me = this;
            let $el = $(event.currentTarget);

            me._onFormChange(event);

            // Prepare the form data
            let formData = new FormData($el[0]);

            // Ensure radio button values are included, even if "0" is selected
            $('input[type="radio"][name="accommodationNr"]').each(function() {
                if ($(this).is(':checked')) {
                    formData.set('accommodationNr', $(this).val());
                }
            });
            $('input[type="radio"][name="cateringNr"]').each(function() {
                if ($(this).is(':checked')) {
                    formData.set('cateringNr', $(this).val());
                }
            });

            // Add stored data to the form data
            ['orderNumber', 'organizerNr', 'seminarNr'].forEach(function(key) {
                let value = me.$el.data(key);
                if (value !== undefined && !formData.has(key)) {
                    formData.append(key, value);
                }
            });

            // Log the form data for debugging
            console.log('Form data before submission:');
            for (let pair of formData.entries()) {
                console.log(pair[0] + ': ' + pair[1]);
            }

            $.ajax({
                type: 'POST',
                url: $el.attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function (xhr) {
                    xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                    $.modal.setContent(me._getLoadingIndicatorContent());
                },
                success: function (data) {
                    console.log('Form submission successful, response:', data);
                    $.modal.close();
                    location.reload();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('Form submission failed:', textStatus, errorThrown);
                    alert('An error occurred while submitting the form. Please try again.');
                }
            });
        },

        _onLoadNewParticipantForm: function (event) {
            let me = this;
            me.clearFormData(function() {
                $.ajax({
                    type: 'POST',
                    url: me.opts.cartUserRegisterFormUrl,
                    data: {
                        orderNumber: String(me.opts.orderNumber),
                        organizerNr: me.organizerField.val(),
                        seminarNr: me.seminarField.val(),
                        isSeminarBuyable: 1
                    },
                    beforeSend: function (xhr) {
                        xhr.setRequestHeader('X-CSRF-Token', CSRF.getToken());
                        $.modal.setContent(me._getLoadingIndicatorContent());
                    },
                    success: function (data) {
                        $.modal.setContent(data.content);
                        me.registerListeners();
                    }
                });
            });
        },

        _getLoadingIndicatorContent: function () {
            return '<div class="fv-seminar--loading-indicator-wrapper" style="height: 150px">' +
                '<i class="emotion--loading-indicator"></i>' +
                '</div>';
        },

        destroy: function () {
            let me = this;
            me._destroy();
        },

        _onCloseModalWindow: function () {
            this.clearFormData();
            $.modal.close();
        },
    });

    $('*[data-fvSeminarSelection="true"]').fvSeminarSelection();
})(jQuery);
