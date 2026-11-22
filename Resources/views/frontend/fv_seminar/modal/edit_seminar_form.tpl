{namespace name="frontend/plugins/fv_seminar"}
<div class="account--profile fv-seminar--user-register">
    <form method="post" data-fvSeminarEditForm="true"
          action="{url module='frontend' controller='FvSeminarCart' action='ajaxUpdateSeminar'}">
        <div class="panel">
            <div class="panel--body is--wide">
                {* Personal information fields *}
                {getSalutations variable="salutations"}

                <div class="profile--salutation field--select select-field">
                    <select name="salutation" required="required" aria-required="true" class="is--required">
                        <option value=""
                                disabled="disabled" {if $seminarSelection.salutation eq ""} selected="selected"{/if}>
                            {s name='fvSeminarUserRegisterSalutation'}Anrede{/s}{s name="RequiredField" namespace="frontend/register/index"}{/s}
                        </option>
                        {foreach $salutations as $key => $label}
                            <option value="{$key}"{if $seminarSelection.salutation eq $key} selected="selected"{/if}>{$label}</option>
                        {/foreach}
                    </select>
                </div>

                <div class="profile--firstname">
                    <label>
                        {s name='fvSeminarUserRegisterFirstname'}Vorname{/s}
                        <input name="firstname" type="text" required="required" aria-required="true"
                               placeholder="{s name='fvSeminarUserRegisterFirstname'}Vorname{/s}"
                               value="{$seminarSelection.firstname|escape}"
                               class="profile--field is--required{if $errorFlags.firstname} has--error{/if}">
                    </label>
                </div>

                <div class="profile--lastname">
                    <label>
                        {s name='fvSeminarUserRegisterLastname'}Nachname{/s}
                        <input name="lastname" type="text" required="required" aria-required="true"
                               placeholder="{s name='fvSeminarUserRegisterLastname'}Nachname{/s}"
                               value="{$seminarSelection.lastname|escape}"
                               class="profile--field is--required{if $errorFlags.lastname} has--error{/if}">
                    </label>
                </div>

                <div class="profile--email">
                    <label>
                        {s name='fvSeminarUserRegisterEmail'}E-Mail{/s}
                        <input required="required" aria-required="true" name="email" type="email"
                               value="{$seminarSelection.email}"
                               placeholder="{s name='fvSeminarUserRegisterEmail'}E-Mail{/s}"
                               class="profile--field is--required {if $errorFlags.email}has--error{/if}"/>
                    </label>
                </div>

                <div class="profile--phone">
                    <label>
                        {s name='fvSeminarUserRegisterPhone'}Telefon{/s}
                        <input name="phone" type="text" placeholder="{s name='fvSeminarUserRegisterPhone'}Telefon{/s}"
                               value="{$seminarSelection.phone|escape}" class="profile--field">
                    </label>
                </div>

                <div class="profile--birthplace">
                    <label>
                        {s name='fvSeminarUserRegisterBirthplace'}Geburtsort{/s}
                        <input name="birthplace" type="text" required="required" aria-required="true"
                               placeholder="{s name='fvSeminarUserRegisterBirthplace'}Geburtsort{/s}"
                               value="{$seminarSelection.birthplace|escape}"
                               class="profile--field is--required{if $errorFlags.birthplace} has--error{/if}">
                    </label>
                </div>

                <div class="profile--birthdate">
                    <label>
                        {s name='fvSeminarUserRegisterBirtdate'}Geboren am:{/s}
                        <input type="date" name="birthday" required="required" class="profile--field is--required"
                               value="{$seminarSelection.birthday|escape}">
                    </label>
                </div>
            </div>
            {* Accommodation selection *}
            <div class="panel--title">
                {s name="fvSeminarAccommodationSelection"}Unterkunft{/s}
            </div>
            <div class="panel--body is--wide">
                <div id="fvSeminarAccommodationSelection">
                    {if $accommodations}
                        {foreach $accommodations as $accommodation}
                            {if $accommodation.cover}
                                {assign var="imagePath" value="{$accommodation->getCoverFullPath()}"}
                            {else}
                                {assign var="imagePath" value="{link file='frontend/_public/src/img/assets/fv_seminar_no_picture.png'}"}
                            {/if}

                            {assign var="accommodationAddress" value="(`$accommodation.zipcode` `$accommodation.city` `$accommodation.countryName`)"}
                            {assign var="accommodationTitle"
                            value="<b>`$accommodation.name`</b><div class='fv-seminar--accommodation-info'>`$accommodation.description`</div><div class='fv-seminar--accommodation-info'>`$accommodationAddress`</div>{if $accommodation.price > 0}<div><b>+`$accommodation.price|currency`</b></div>{/if}"}
                            <input required="required"
                                   aria-required="true"
                                   type="radio"
                                   value="{$accommodation.olAddressNr}"
                                   data-accommodation="{$accommodation.olAddressNr}"
                                   data-image="{$imagePath}"
                                   name="accommodationNr"
                                   {if $selectedAccommodationNr == $accommodation.product->getId() }checked{/if}
                                   title="{$accommodationTitle}">
                        {/foreach}
                    {else}
                        <p>{s name="fvSeminarNoAccommodationsAvailable"}Keine Unterkünfte verfügbar{/s}</p>
                    {/if}
                </div>
            </div>

            {* Catering selection *}
            <div class="panel--title">
                {s name="fvSeminarCateringSelection"}Verpflegung{/s}
            </div>
            <div class="panel--body is--wide">
                <div id="fvSeminarCateringSelection">
                    {if $caterings}
                        {foreach $caterings as $catering}
                            {if $catering.cover}
                                {assign var="imagePath" value="{$catering->getCoverFullPath()}"}
                            {else}
                                {assign var="imagePath" value="{link file='frontend/_public/src/img/assets/fv_seminar_no_picture.png'}"}
                            {/if}
                            {assign var="cateringTitle"
                            value="<b>`$catering.name`</b><div class='fv-seminar--catering-info'>`$catering.description`</div>{if $catering.price > 0}<div><b>+`$catering.price|currency`</b></div>{/if}"}
                            <input required="required"
                                   aria-required="true"
                                   type="radio"
                                   value="{$catering.olCateringNr}"
                                   data-image="{$imagePath}"
                                   data-catering="{$catering.olCateringNr}"
                                   name="cateringNr"
                                   {if !is_null($catering.product) && $selectedCateringNr == $catering.product->getId() }checked{/if}
                                   title="<b>{$catering.description}</b>{if $catering.price > 0}<div><b>+{$catering.price|currency}</b></div>{/if}">
                        {/foreach}
                    {else}
                        <p>{s name="fvSeminarNoCateringsAvailable"}Keine Verpflegungsoptionen verfügbar{/s}</p>
                    {/if}
                </div>
            </div>

            <input type="hidden" name="seminarNr" value="{$seminarSelection.seminarNr}">
            <input type="hidden" name="organizerNr" value="{$seminarSelection.organizerNr}">
            <input type="hidden" name="seminarOrderNumber" value="{$seminarSelection.seminarOrderNumber}">
            <input type="hidden" name="basketItemId" value="{$basketItemId}">
            <input type="hidden" name="organizerTitle" value="{$seminarSelection.organizerTitle|escape}">
            <input type="hidden" name="seminarTitle" value="{$seminarSelection.seminarTitle|escape}">
            <input type="hidden" name="orderNumber" value="{$seminarSelection.seminarOrderNumber}">
            <input type="hidden" name="organizerNr" value="{$seminarSelection.organizerNr}">


            <div class="panel--actions is--wide">
                <button type="submit" class="btn is--primary is--icon-right" name="fvSeminarEditSubmit">
                    {s name="fvSeminarEditSubmit"}Änderungen speichern{/s} <i class="icon--arrow-right"></i>
                </button>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        $("#fvSeminarAccommodationSelection").fvPrettyRadio();
        $("#fvSeminarCateringSelection").fvPrettyRadio();
    });
</script>