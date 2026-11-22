{extends file='parent:frontend/checkout/cart.tpl'}

{* hide row for children from entry article *}
{block name='frontend_checkout_cart_item'}
    {if $sBasketItem.fv_seminar_child_article|boolval === true}
        {* children *}
    {else}
        {$smarty.block.parent}
    {/if}
{/block}
