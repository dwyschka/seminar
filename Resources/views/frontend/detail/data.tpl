{extends file='parent:frontend/detail/data.tpl'}

{block name="frontend_detail_data"}
    {if $sArticle.fv_seminar_type == 1}
        <div data-fvSeminarCartContainer="true">
            {if $fvSeminarCartCapability}
                {$smarty.block.parent}
            {else}
                {s name="fvSeminarOrganizerPanelPriceSelectInfo" assign="infotext"}Bitte wählen Sie zuerst Termin und Veranstalter um den Preis zu sehen{/s}
                {include file="frontend/_includes/messages.tpl" type="info" content=$infotext}
            {/if}
        </div>
    {else}
        {$smarty.block.parent}
    {/if}
{/block}

{block name='frontend_detail_data_price_configurator'}
    {if $fvSeminarConfig}
        {s name="fvSeminarDetailPriceStartingFrom"}ab{/s}
    {/if}

    {$smarty.block.parent}
{/block}
