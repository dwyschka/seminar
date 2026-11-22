{extends file='parent:frontend/checkout/ajax_cart_item.tpl'}
{namespace name="frontend/plugins/fv_seminar"}

{* detail link for entry article *}
{block name='frontend_checkout_ajax_cart_articlename'}
    {if $sBasketItem.fv_seminar_entry_article|boolval === true}
        {$detailLink="{url controller="detail" sArticle=$sBasketItem.articleID number=$sBasketItem.ordernumber fvArtConfigHash=$sBasketItem.fv_seminar_bundle_hash}"}
    {/if}
    {$smarty.block.parent}
{/block}
