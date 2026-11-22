{extends file='parent:frontend/detail/buy.tpl'}

{block name="frontend_detail_buy"}
    {if $sArticle.fv_seminar_type == 1}
        {include file="frontend/_includes/fv_seminar_organizer_form.tpl" config=$fvSeminarConfig sArticle=$sArticle}
    {/if}

    {$smarty.block.parent}
{/block}

{block name="frontend_detail_buy_button"}
    {s namespace="frontend/plugins/fv_seminar" name="fvSeminarDetailBuyButton" assign="fvSeminarBuyableLabelSnippet"}Seminar buchen{/s}
    {s namespace="frontend/plugins/fv_seminar" name="fvSeminarDetailWaitingListButton" assign="fvSeminarWaitingListLabelSnippet"}Auf die Warteliste setzen{/s}
    {s namespace="frontend/plugins/fv_seminar" name="fvSeminarDetailWaitingListText" assign="fvSeminarWaitingListTextSnippet"}Dieses Seminar ist leider ausgebucht. Bitte klicken Sie auf den Button unten, um sich auf die Warteliste zu setzen.{/s}
    {if $sArticle.sConfigurator && !$activeConfiguratorSelection}
        <button
                {if $sArticle.fv_seminar_type == 1}
                    data-fvSeminarBuyButton="true"
                    data-fvSeminarBuyableLabel="{$fvSeminarBuyableLabelSnippet|strip_tags|escape}"
                    data-fvSeminarWaitingListLabel="{$fvSeminarWaitingListLabelSnippet|strip_tags|escape}"
                    data-fvSeminarWaitingListText="{$fvSeminarWaitingListTextSnippet|strip_tags|escape}"
                {/if}
                class="buybox--button block btn is--disabled is--icon-right is--large"
                disabled="disabled"
                aria-disabled="true"
                name="{s name="DetailBuyActionAddName"}{/s}"
                {if $buy_box_display} style="{$buy_box_display}"{/if}>
            {if $sArticle.fv_seminar_type == 1}
                {s namespace="frontend/plugins/fv_seminar" name="fvSeminarDetailBuyButton"}Seminar buchen{/s}
            {else}
                {s name="DetailBuyActionAdd"}{/s} <i class="icon--arrow-right"></i>
            {/if}
        </button>
    {else}
        <button
                {if $sArticle.fv_seminar_type == 1}
                    disabled="disabled"
                    aria-disabled="true"
                    data-fvSeminarBuyButton="true"
                    data-fvSeminarBuyableLabel="{$fvSeminarBuyableLabelSnippet|strip_tags|escape}"
                    data-fvSeminarWaitingListLabel="{$fvSeminarWaitingListLabelSnippet|strip_tags|escape}"
                    data-fvSeminarWaitingListText="{$fvSeminarWaitingListTextSnippet|strip_tags|escape}"
                {/if}
                class="buybox--button block btn is--primary is--icon-right is--center is--large"
                name="{s name="DetailBuyActionAddName"}{/s}"
                {if $buy_box_display}style="{$buy_box_display}"{/if}>
            {if $sArticle.fv_seminar_type == 1}
                {s namespace="frontend/plugins/fv_seminar" name="fvSeminarDetailBuyButton"}Seminar buchen{/s}
            {else}
                {s name="DetailBuyActionAdd"}{/s} <i class="icon--arrow-right"></i>
            {/if}
        </button>
    {/if}
{/block}

{block name='frontend_detail_buy_quantity_select'}
    {if $sArticle.fv_seminar_type == 1}
        <input type="hidden" id="sQuantity" name="sQuantity" value="1">
    {else}
        {$smarty.block.parent}
    {/if}
{/block}
