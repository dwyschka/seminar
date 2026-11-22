{extends file='frontend/account/index.tpl'}
{namespace name="frontend/plugins/fv_seminar"}

{block name='frontend_index_start'}
    {$smarty.block.parent}
    {s name="FvSeminarAccountSeminarsTitle" assign="snippetMySeminarsTitle"}Meine Seminare{/s}
    {$sBreadcrumb[] = ['name' => $snippetMySeminarsTitle, 'link' => {url}]}
{/block}

{block name="frontend_index_content"}
    <div class="content account--content account--fv-seminar-content">

        <div class="account--welcome panel">
            <h1 class="panel--title">{s name="FvSeminarAccountSeminarsHeadline"}Seminare{/s}</h1>
            <div class="panel--body is--wide">
                <p>{s name="FvSeminarAccountSeminarsWelcomeText"}Hier finden Sie ihre Seminare nach Datum sortiert.{/s}</p>
            </div>
        </div>

        <div class="account--welcome panel">
            <h1 class="panel--title">{s name="FvSeminarAccountDownloadSeminarsHeadlineKto"}Kundendokumente{/s}</h1>
            <div class="panel--body is--wide">
                <div class="fv-seminar-entry--account-download">
                    <a href="javascript:void(0);"
                    data-modalbox="true"
                    data-content="{url module=frontend controller="FvSeminarAccount" action="accountDownloads"}"
                    data-mode="ajax"
                    data-width="1000"
                    data-additionalClass="fv-seminar--modal"
                    data-title="{"{s name="FvSeminarOrderActionProcessCustomerDownloadsKto"}Downloads für Kunden{/s}"|escape}""
                    data-closeOnOverlay="false"
                    data-sizing="auto"
                    title="{"{s name="FvSeminarOrderActionProcessCustomerDownloadsKto"}Downloads für Kunden{/s}"|escape}"
                    class="btn is--small is--secondary" title="{s name="FvSeminarAccountCustomerDownload"}Kundendokumente anzeigen{/s} ">
                        {s name="FvSeminarAccountCustomerDownload"}{/s}
                    </a>
                </div>

            </div>
        </div>

        {if !$orders}
            <div class="account--no-orders-info account--no-seminars-info">
                {s name="FvSeminarAccountSeminarsInfoEmpty" assign="snippetSeminarsInfoEmpty"}Sie haben noch keine Bestellung durchgeführt.{/s}
                {include file="frontend/_includes/messages.tpl" type="warning" content=$snippetSeminarsInfoEmpty}
            </div>
        {else}
            <div class="account--orders-overview fv-seminar--account-seminars-overview panel is--rounded">
                <div class="panel--table">
                    <div class="orders--table-header panel--tr">
                        <div class="panel--th column--date">
                            {s name="FvSeminarAccountSeminarsColumnDate"}Datum{/s}
                        </div>

                        <div class="panel--th column--id">
                            {s name="FvSeminarAccountSeminarsColumnId"}Bestellnummer{/s}
                        </div>

                        <div class="panel--th column--dispatch">
                            {s name="FvSeminarAccountSeminarsAmount"}Gesamtsumme{/s}
                        </div>

                        <div class="panel--th column--status">
                            {s name="FvSeminarAccountSeminarsComment"}Kommentar{/s}
                        </div>

                        <div class="panel--th column--actions is--align-center">
                            {s name="FvSeminarAccountSeminarsColumnActions"}Aktionen{/s}
                        </div>
                    </div>

                    {foreach $orders as $order}
                        {include file="frontend/fv_seminar_account/seminar_item.tpl"}
                    {/foreach}
                </div>

                <div class="account--paging panel--paging">
                    {if $sPages.previous}
                        <a href="{$sPages.previous}" class="btn paging--link paging--prev">
                            <i class="icon--arrow-left"></i>
                        </a>
                    {/if}

                    {foreach $sPages.numbers as $page}
                        {if $page.markup}
                            <a class="paging--link is--active">{$page.value}</a>
                            {$sPage=$page.value}
                        {else}
                            <a href="{$page.link}" class="paging--link">{$page.value}</a>
                        {/if}
                    {/foreach}

                    {if $sPages.next}
                        <a href="{$sPages.next}" class="btn paging--link paging--next">
                            <i class="icon--arrow-right"></i>
                        </a>
                    {/if}

                    <div class="paging--display">
                        {s name="ListingTextSite" namespace="frontend/listing/listing_actions"}{/s}
                        <span class="is--bold">{if $sPage}{$sPage}{else}1{/if}</span>
                        {s name="ListingTextFrom" namespace="frontend/listing/listing_actions"}{/s}
                        <span class="is--bold">{$sNumberPages}</span>
                    </div>
                </div>
            </div>
        {/if}
    </div>
{/block}
