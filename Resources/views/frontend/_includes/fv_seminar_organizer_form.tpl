{namespace name="frontend/plugins/fv_seminar"}

<div class="panel has--border is--rounded" id="fvSeminarOrganizerPanel">
    <div class="panel--title is--underline">
        <i class="icon--screen"></i>&nbsp;&nbsp;{s name="fvSeminarOrganizerPanelTitle"}Ihre Seminar-Auswahl{/s}
    </div>
    <div class="panel--body is--wide">
        {action module=widgets controller=FvSeminarSelection action=loginHint}
        <p>
            {s name="fvSeminarOrganizerPanelInfo"}Bitte wählen Sie den Veranstalter und/oder den Termin aus:{/s}
        </p>
        <form data-seminarFetchUrl="{url module='widgets' controller=FvSeminarSelection action=ajaxSeminarLoad}"
              data-organizerFetchUrl="{url module='widgets' controller=FvSeminarSelection action=ajaxOrganizerLoad}"
              data-cartCapabilityUrl="{url module='widgets' controller=FvSeminarSelection action=ajaxCartCapability}"
              data-cartUserRegisterFormUrl="{url module='frontend' controller=FvSeminarCart action=ajaxUserPersonalDataFormLoad}"
              data-cartAccommodationFormUrl="{url module='frontend' controller=FvSeminarCart action=ajaxUserAccommodationFormLoad}"
              data-orderNumber="{$sArticle.ordernumber}"
              data-clearFormDataUrl="{url module='frontend' controller=FvSeminarCart action=ajaxClearFormData}"
              data-calculateTotalPriceUrl="{url module='frontend' controller=FvSeminarCart action=ajaxCalculateTotalPrice}"
              data-currencySymbol="{$Shop->getCurrency()->getSymbol()}"
              data-fvSeminarSelection="true">
            <div class="field--select select-field fv-seminar-select-field">
                <select name="fvOrganizerNr" id="fvOrganizerNr" class="fv-seminar-select">
                    {include file="frontend/_includes/fv_seminar_organizer_options.tpl" fvSeminarConfig=$fvSeminarConfig}
                </select>
            </div>

            <div class="field--select select-field fv-seminar-select-field">
                <select name="fvSeminarNr" id="fvSeminarNr" class="fv-seminar-select">
                    {include file="frontend/_includes/fv_seminar_seminar_options.tpl" fvSeminarConfig=$fvSeminarConfig}
                </select>
            </div>
        </form>
        <div class="fv-seminar--seminar-overview" id="fvSeminarOverview"></div>
    </div>
</div>
