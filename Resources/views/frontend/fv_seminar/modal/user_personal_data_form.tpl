{namespace name="frontend/plugins/fv_seminar"}

{if $isSeminarBuyable}
    <div class="is--align-center">
        <img class="fv-seminar--step-image" src="{link file='frontend/_public/src/img/assets/fv_seminar_step1.png'}">
    </div>
{/if}

<script>

function fillFormWithData() {
    {literal}

  const sourceFields = document.querySelectorAll('input[name^="me_"], select[name^="me_"], textarea[name^="me_"]');
  
  sourceFields.forEach(sourceField => {
    const targetFieldName = sourceField.name.replace('me_', '');
    const targetField = document.querySelector(`[name="${targetFieldName}"]`);
    targetField.value = sourceField.value;
  });
  {/literal}

}
</script>
<div class="account--profile fv-seminar--user-register">

    {if $fvUserLoggedIn}
        <input type="hidden" name="me_salutation" value="{$user_data.additional.user.salutation}" />
        <input type="hidden" name="me_firstname" value="{$user_data.additional.user.firstname}" />
        <input type="hidden" name="me_lastname" value="{$user_data.additional.user.lastname}" />
        <input type="hidden" name="me_email" value="{$user_data.additional.user.email}" />
        <input type="hidden" name="me_birthday" value="{$user_data.additional.user.birthday}" />
        <input type="hidden" name="me_birthplace" value="{$user_data.additional.user.fv_geburtsort}" />
    {/if}
    <form
        method="post"
        data-fvSeminarUserRegister="true"
        data-step="1"
        {if $isSeminarBuyable}
            action="{url module='frontend' controller=FvSeminarCart action=ajaxUserAccommodationFormLoad}"
        {else}
            action="{url module='frontend' controller=FvSeminarCart action=ajaxUserWaitingListSave}"
        {/if}
        class="fv-seminar--user-register-form fv-seminar--personal-data-form">
        <div class="panel">
            {include file="frontend/fv_seminar/modal/total_price_info.tpl"}
            <div class="fv-seminar--user-register-info">
                {s name="fvSeminarUserRegisterInfo"}Bitte geben Sie die Teilnehmer-Daten ein.{/s}
            </div>
            <div class="panel--body is--wide">
            {if $fvUserLoggedIn}
                <div class="profile--firstname" style="padding-bottom: 15px" >
                <button class="btn is--secondary" type="button" onclick="fillFormWithData()" >
                    {s name="fvSeminarUserAddOwnData"}Eigene Daten übernehmen{/s}
                </button>
                </div>
            {/if}

                {getSalutations variable="salutations"}
                <div class="profile--salutation field--select select-field">
                    <select name="salutation"
                            required="required"
                            aria-required="true"
                            class="is--required">
                        <option value="" disabled="disabled" {if $form_data.salutation eq ""} selected="selected"{/if}>
                            {s name='fvSeminarUserRegisterSalutation'}Anrede{/s}{s name="RequiredField" namespace="frontend/register/index"}{/s}
                        </option>
                        {foreach $salutations as $key => $label}
                            <option value="{$key}"{if $form_data.salutation eq $key} selected="selected"{/if}>{$label}</option>
                        {/foreach}
                    </select>
                </div>

                <div class="profile--firstname">
                    <input name="firstname"
                           type="text"
                           required="required"
                           aria-required="true"
                           placeholder="{s name='fvSeminarUserRegisterFirstname'}Vorname{/s}{s name="RequiredField" namespace="frontend/register/index"}{/s}"
                           value="{$form_data.firstname|escape}"
                           class="profile--field is--required{if $errorFlags.firstname} has--error{/if}">
                </div>

                <div class="profile--lastname">
                    <input name="lastname"
                           type="text"
                           required="required"
                           aria-required="true"
                           placeholder="{s name='fvSeminarUserRegisterLastname'}Nachname{/s}{s name="RequiredField" namespace="frontend/register/index"}{/s}"
                           value="{$form_data.lastname|escape}"
                           class="profile--field is--required{if $errorFlags.lastname} has--error{/if}">
                </div>

                <div class="profile--email">
                    <input required="required"
                           aria-required="true"
                           name="email"
                           type="email"
                           value="{$form_data.email}"
                           placeholder="{s name='fvSeminarUserRegisterEmail'}E-Mail{/s}{s name="RequiredField" namespace="frontend/register/index"}{/s}"
                           class="profile--field is--required {if $errorFlags.email}has--error{/if}" />
                </div>

                <div class="profile--lastname">
                    <input name="phone"
                           type="text"
                           placeholder="{s name='fvSeminarUserRegisterPhone'}Telefon{/s}"
                           value="{$form_data.phone|escape}"
                           class="profile--field">
                </div>

                <div class="profile--birthdate">
                    <div>
                        {s name='fvSeminarUserRegisterBirthday'}Geburtsdatum{/s}{s name="RequiredField" namespace="frontend/register/index"}{/s}
                    </div>
                    <input type="date"
                           name="birthday"
                           required="required"
                           class="text is--required {if isset($error_flags.birthday)} has--error{/if} profile--field"
                           min="{date('Y')-120}-1-1"
                           max="{$smarty.now|date_format:'%Y-%m-%d'}"
                           value="{$form_data.birthday|escape}"
                           placeholder="{s name='fvSeminarUserRegisterBirthday'}Geburtsdatum{/s}{s name="RequiredField" namespace="frontend/register/index"}{/s}">
                           <br />   
                </div>

                <div class="profile--lastname">
                    <input name="birthplace"
                           type="text"
                           required="required"
                           aria-required="true"
                           placeholder="{s name='fvSeminarUserRegisterBirthplace'}Geburtsort{/s}{s name="RequiredField" namespace="frontend/register/index"}{/s}"
                           value="{$form_data.birthplace|escape}"
                           class="profile--field is--required{if $errorFlags.birthplace} has--error{/if}">
                </div>
                <div class="required-info required_fields">
                    {s name='RegisterPersonalRequiredText' namespace='frontend/register/personal_fieldset'}{/s}
                </div>
            </div>

            <input type="hidden" readonly="readonly" name="orderNumber" value="{$orderNumber}">
            <input type="hidden" readonly="readonly" name="organizerNr" value="{$organizerNr}">
            <input type="hidden" readonly="readonly" name="seminarNr" value="{$seminarNr}">

            {include file="frontend/fv_seminar/modal/user_form_actions.tpl" step=1 isSeminarBuyable=$isSeminarBuyable}
        </div>
    </form>
</div>
