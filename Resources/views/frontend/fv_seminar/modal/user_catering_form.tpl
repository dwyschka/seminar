{namespace name="frontend/plugins/fv_seminar"}

<script type="text/javascript">
    $("#fvSeminarCateringSelection").fvPrettyRadio();
</script>


<div class="is--align-center">
    <img class="fv-seminar--step-image" src="{link file='frontend/_public/src/img/assets/fv_seminar_step3.png'}">
</div>

<div class="account--profile fv-seminar--user-register">
    <form action="{url module='frontend' controller=FvSeminarCart action=ajaxUserFinishRegistration}"
          method="post"
          class="fv-seminar--user-register-form fv-seminar--catering-form"
          data-fvSeminarUserRegister="true"
          data-step="3">
        <div class="panel">
            {include file="frontend/fv_seminar/modal/total_price_info.tpl"}
            <div class="fv-seminar--user-register-info">
                {s name="fvSeminarCateringInfo"}Bitte wählen Sie Ihre Verpflegung aus.{/s}
            </div>
            <div class="panel--body is--wide">
                <div id="fvSeminarCateringSelection">

                    {foreach $caterings as $catering}
                        {if $catering.cover}
                            {assign var="imagePath" value="{$catering->getCoverFullPath()}"}
                        {else}
                            {assign var="imagePath" value="{link file='frontend/_public/src/img/assets/fv_seminar_no_picture.png'}"}
                        {/if}

                        <input required="required"
                               aria-required="true"
                               type="radio"
                               value="{$catering.olCateringNr}"
                               data-image="{$imagePath}"
                               data-accommodation="{$accommodationNr}"
                               data-catering="{$catering.olCateringNr}"
                               name="cateringNr"
                               title="<b>{$catering.description}</b>{if $catering.price > 0}<div><b>+{$catering.price|currency}</b></div>{/if}">
                    {/foreach}
                </div>
            </div>

            <input type="hidden" readonly="readonly" name="orderNumber" value="{$orderNumber}">
            <input type="hidden" readonly="readonly" name="organizerNr" value="{$organizerNr}">
            <input type="hidden" readonly="readonly" name="seminarNr" value="{$seminarNr}">

            {include file="frontend/fv_seminar/modal/user_form_actions.tpl" step=3}
        </div>
    </form>
</div>
