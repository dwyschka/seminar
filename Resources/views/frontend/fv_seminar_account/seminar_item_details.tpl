{namespace name="frontend/account/order_item"}

<div id="order{$order.ordernumber}" class="order--details panel--table is--collapsed" style="display:block">
    <div class="orders--table-header panel--tr is--secondary">
        <div class="panel--th column--name">
            {s name="FvSeminarAccountSeminarsColumnName" namespace="frontend/plugins/fv_seminar"}Beschreibung{/s}
        </div>
        <div class="panel--th column--quantity is--align-center">&nbsp;</div>
        <div class="panel--th column--price is--align-right">&nbsp;</div>
        <div class="panel--th column--total is--align-right">{s name="OrderItemColumnTotal"}{/s}</div>
    </div>

    {foreach $order.details as $article}
        <div class="panel--tr">
            <div class="panel--td order--info column--name">
                <p class="order--name is--strong">
                    {$article.name}
                </p>

                <div class="fv-seminar-entry-article--account-configuration-content">
                    {include file="frontend/_includes/fv_seminar_entry_atricle_description.tpl" sBasketItem=$article}
                </div>

                {if $article.purchaseunit}
                    <div class="order--price-unit">
                        <p>{s name="OrderItemInfoContent"}{/s}: {$article.purchaseunit} {$article.sUnit.description}</p>

                        {if $article.purchaseunit != $article.referenceunit}
                            <p>
                                {if $article.referenceunit}
                                    <span class="order--base-price">{s name="OrderItemInfoBaseprice"}{/s}:</span>
                                    {$article.referenceunit} {$article.sUnit.description} = {$article.referenceprice|currency}
                                    {s name="Star" namespace="frontend/listing/box_article"}{/s}
                                {/if}
                            </p>
                        {/if}
                    </div>
                {/if}
            </div>

            <div class="panel--td order--quantity column--quantity">
                <div class="column--label">&nbsp;</div>
                <div class="column--value">&nbsp;</div>
            </div>

            <div class="panel--td order--price column--price">
                <div class="column--label">&nbsp;</div>
                <div class="column--value">&nbsp;</div>
            </div>

            <div class="panel--td order--amount column--total">
                <div class="column--label">{s name="OrderItemColumnTotal"}{/s}</div>

                <div class="column--value">
                    {if $article.amount}
                        {if $order.currency_position == "32"}
                            {$order.currency_html} {$article.amount}  *
                        {else}
                            {$article.amount} {$order.currency_html} *
                        {/if}
                    {else}
                        {s name="OrderItemInfoFree"}{/s}
                    {/if}
                </div>
            </div>
        </div>

        <div class="panel--tr is--odd">
            <div class="fv-seminar-entry-article--account-download">
                <a href="javascript:void(0);"
                   data-modalbox="true"
                   data-content="{url module=frontend controller="FvSeminarAccount" action="seminarDownloads" bundleHash=$article.fv_seminar_bundle_hash}"
                   data-mode="ajax"
                   data-width="1000"
                   data-additionalClass="fv-seminar--modal"
                   data-title="{"{s name="FvSeminarOrderActionProcessDownloads"}Downloads für Bestellung{/s}"|escape} {$order.ordernumber}"
                   data-closeOnOverlay="false"
                   data-sizing="auto"
                   title="{"{s name="FvSeminarOrderActionProcessDownloads"}Downloads für Bestellung{/s}"|escape} {$order.ordernumber}"
                   class="btn is--small is--secondary" title="{s name="FvSeminarAccountSeminarDocumentsDownload"}Seminardokumente anzeigen{/s} {$order.ordernumber}">
                    {s name="FvSeminarAccountSeminarDocumentsDownload"}{/s}
                </a>
            </div>
        </div>
    {/foreach}
</div>
