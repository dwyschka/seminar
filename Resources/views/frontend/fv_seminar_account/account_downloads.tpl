{namespace name="frontend/plugins/fv_seminar"}

<div class="fv-seminar--modal-inner">
    {if $fvSeminarDownloads|count > 0}
        <p class="fv-seminar--modal-note">
            {s name='FvSeminarAccountDownloadsListAccountTxt'}Hier sehen Sie die Liste der Downloads zur Kundennummer:{/s}
        </p>

        <table class="fv-seminar--modal-list fv-seminar--downloads-list">
            {foreach $fvSeminarDownloads as $fvSeminarDownload}
                <tr>
                    <td class="fv-seminar--downloads-list-icon">
                        <a href="{url module=frontend controller="FvSeminarAccount" action="getDownload" file=$fvSeminarDownload['fileRealPath']}"
                           target="_blank"
                           title="{$fvSeminarDownload['basename']}">
                            <i class="icon--download"></i>
                        </a>
                    </td>
                    <td>
                        <a href="{url module=frontend controller="FvSeminarAccount" action="getDownload" file=$fvSeminarDownload['fileRealPath']}"
                           target="_blank"
                           title="{$fvSeminarDownload['basename']}">
                            {$fvSeminarDownload['basename']}
                        </a>
                    </td>
                    <td class="fv-seminar--downloads-list-filesize">
                        ({$fvSeminarDownload['filesize']})
                    </td>
                </tr>
            {/foreach}
        </table>
    {else}
        <p>
            {s name='FvSeminarAccountNoAvailableDownloadsKto'}Es gibt keine Downloads zu dieser Kundennummer.{/s}
        </p>
    {/if}
</div>

