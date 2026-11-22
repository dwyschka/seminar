{namespace name="frontend/plugins/fv_seminar"}

<div class="order--item panel--tr">
    <div class="order--date panel--td column--date">
        <div class="column--label">
            {s name="OrderColumnDate" namespace="frontend/account/orders"}{/s}:
        </div>
        <div class="column--value">
            {$order.datum|date}
        </div>
    </div>

    <div class="order--number panel--td column--id is--bold">
        <div class="column--label">
            {s name="OrderColumnId" namespace="frontend/account/orders"}{/s}:
        </div>

        <div class="column--value">
            {$order.ordernumber}
        </div>
    </div>

    <div class="order--dispatch panel--td column--dispatch">
        <div class="column--label">
            {s name="FvSeminarAccountSeminarsAmount"}Gesamtsumme{/s}:
        </div>

        <div class="column--value">
            {if $order.net}
                {$order.invoice_amount_net|currency}
            {else}
                {$order.invoice_amount|currency}
            {/if}
        </div>
    </div>

    <div class="order--status panel--td column--status">
        <div class="column--label">
            {s name="FvSeminarAccountSeminarsComment"}Kommentar{/s}:
        </div>

        <div class="column--value">
            {$order.comment}
        </div>
    </div>

    <div class="order--actions panel--td column--actions">
        {s name="FvSeminarAccountActionSlide" assign="snippetOrderActionSlide"}Anzeigen{/s}
        <a href="#order{$order.ordernumber}"
           title="{$snippetOrderActionSlide|escape} {$order.ordernumber}"
           class="btn is--small is--primary is--active"
           data-collapse-panel="true"
           data-collapseTarget="#order{$order.ordernumber}">
            {s name="FvSeminarAccountActionSlide"}Anzeigen{/s}
        </a>
    </div>
</div>

{include file="frontend/fv_seminar_account/seminar_item_details.tpl"}

