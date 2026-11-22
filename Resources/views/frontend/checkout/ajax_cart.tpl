{extends file='parent:frontend/checkout/ajax_cart.tpl'}

{* hide row for children from entry article *}
{block name='frontend_checkout_ajax_cart_row'}
    {if $sBasketItem.fv_seminar_child_article|boolval === true}
        {* children *}
    {else}
        {$smarty.block.parent}
    {/if}
{/block}
