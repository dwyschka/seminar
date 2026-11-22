{extends file='parent:frontend/checkout/items/product.tpl'}
{namespace name="frontend/plugins/fv_seminar"}

{* show configuration *}
{block name='frontend_checkout_cart_item_details_inline'}
    {$smarty.block.parent}

    {if $sBasketItem.fv_seminar_entry_article|boolval === true && isset($sBasketItem.fv_seminar_bundle_configuration)}
<div class="fv-seminar-entry-article--cart-configuration-content">
    {include file="frontend/_includes/fv_seminar_entry_atricle_description.tpl" sBasketItem=$sBasketItem}
    <div data-fvSeminarSelection="true"
         data-seminarFetchUrl="{url module='widgets' controller=FvSeminarSelection action=ajaxSeminarLoad}"
         data-organizerFetchUrl="{url module='widgets' controller=FvSeminarSelection action=ajaxOrganizerLoad}"
         data-cartCapabilityUrl="{url module='widgets' controller=FvSeminarSelection action=ajaxCartCapability}"
         data-calculateTotalPriceUrl="{url module='frontend' controller=FvSeminarCart action=ajaxCalculateTotalPrice}"
         data-editSeminarFormUrl="{url module='frontend' controller=FvSeminarCart action=ajaxEditSeminarFormLoad}"
         data-currencySymbol="{$Shop->getCurrency()->getSymbol()}"
         class="fv-seminar-edit">
        <button class="btn is--primary fv-seminar-edit-button"
                data-seminar-edit="true"
                data-seminar-data='{$sBasketItem.fv_seminar_bundle_configuration|json_encode}'
                data-seminar-selection='{$sBasketItem.fv_seminar_selection}'
                data-ordernumber="{$sBasketItem.ordernumber}"
                data-organizernr="{$sBasketItem.fv_seminar_bundle_configuration[0].organizerNr}"
                data-seminarnr="{$sBasketItem.fv_seminar_bundle_configuration[0].seminarNr}"
                data-basket-item-id="{$sBasketItem.id}"
                id="edit-seminar-{$sBasketItem.id}">
            {s name="FvSeminarEditButton"}Bearbeiten{/s}
        </button>
    </div>
</div>
    {/if}
{/block}

{block name='frontend_checkout_cart_item_quantity_selection'}
    {if $sBasketItem.fv_seminar_entry_article|boolval === true}
        {$sBasketItem.quantity}
    {else}
        {$smarty.block.parent}
    {/if}
{/block}
