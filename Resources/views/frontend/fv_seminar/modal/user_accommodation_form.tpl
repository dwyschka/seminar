{namespace name="frontend/plugins/fv_seminar"}

<script type="text/javascript">
    $("#fvSeminarAccommodationSelection").fvPrettyRadio();
</script>


<div class="is--align-center">
    <img class="fv-seminar--step-image" src="{link file='frontend/_public/src/img/assets/fv_seminar_step2.png'}">
</div>

<div class="account--profile fv-seminar--user-register">
    <form action="{url module='frontend' controller=FvSeminarCart action=ajaxUserCateringFormLoad}"
          method="post"
          class="fv-seminar--user-register-form fv-seminar--accommodation-form"
          data-fvSeminarUserRegister="true"
          data-step="2">
        <div class="panel">
            {include file="frontend/fv_seminar/modal/total_price_info.tpl"}
            <div class="fv-seminar--user-register-info">
                {s name="fvSeminarAccommodationInfo"}Bitte wählen Sie Ihre Unterkunft aus.{/s}
            </div>
            <div class="panel--body is--wide">
                <div id="fvSeminarAccommodationSelection">
                    {foreach $accommodations as $accommodation}
                        {if $accommodation.cover}
                            {assign var="imagePath" value="{$accommodation->getCoverFullPath()}"}
                        {else}
                            {assign var="imagePath" value="{link file='frontend/_public/src/img/assets/fv_seminar_no_picture.png'}"}
                        {/if}

                        {assign var="accommodationAddress" value="(`$accommodation.zipcode` `$accommodation.city` `$accommodation.countryName`)"}
                        {assign var="accommodationTitle"
                                value="<b>`$accommodation.name`</b><div class='fv-seminar--accommodation-info'>`$accommodation.description`</div><div class='fv-seminar--accommodation-info'></div>{if $accommodation.price > 0}<div><b>+`$accommodation.price|currency`</b></div>{/if}"}
                        <input required="required"
                               aria-required="true"
                               type="radio"
                               value="{$accommodation.olAddressNr}"
                               data-accommodation="{$accommodation.olAddressNr}"
                               data-image="{$imagePath}"
                               data-catering="0"
                               name="accommodationNr"
                               title="{$accommodationTitle}">
                    {/foreach}
                </div>
                <div class="required-info required_fields" style="margin-top:15px">
                {s name="fvSeminarAccommodationTax"}Für Teilnehmer unter 18 Jahren fällt eine zusätzliche Beherbergungssteuer in Höhe von 3,00 € pro Person an. Diese wird gemäß den lokalen steuerlichen Bestimmungen erhoben und ist nicht im angegebenen Grundpreis enthalten. Die Steuer wird bei der Buchung automatisch hinzugefügt oder vor Ort in der Unterkunft entrichtet.{/s}
                </div>
            </div>

            <input type="hidden" readonly="readonly" name="orderNumber" value="{$orderNumber}">
            <input type="hidden" readonly="readonly" name="organizerNr" value="{$organizerNr}">
            <input type="hidden" readonly="readonly" name="seminarNr" value="{$seminarNr}">


            {include file="frontend/fv_seminar/modal/user_form_actions.tpl" step=2}
        </div>
    </form>
</div>
