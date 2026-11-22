{extends file='parent:frontend/account/sidebar.tpl'}
{namespace name="frontend/plugins/fv_seminar"}

{block name='frontend_account_menu_link_orders'}
    {if $fvSeminarSettings.fv_seminar_active}
        <li class="navigation--entry">
            <a href="{url module='frontend' controller='FvSeminarAccount' action='seminars'}" title="{s name="FvSeminarAccountLinkSeminars"}meine Seminare{/s}" class="navigation--link{if $sAction == 'seminars'} is--active{/if}" rel="nofollow">
                {s name="FvSeminarAccountLinkSeminars"}meine Seminare{/s}
            </a>
        </li>
    {else}
        {$smarty.block.parent}
    {/if}
{/block}
