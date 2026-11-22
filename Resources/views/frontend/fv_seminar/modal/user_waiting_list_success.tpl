{namespace name="frontend/plugins/fv_seminar"}

<div class="fv-seminar--user-waiting-list-success">
    {s name="fvSeminarUserWaitingListSuccess" assign="userWaitingListSuccessSnippet"}Vielen Dank. Sie werden von uns kontaktiert, falls ein Teilnehmer ausfällt.{/s}
    {include file="frontend/_includes/messages.tpl" type="success" content=$userWaitingListSuccessSnippet}

    <table class="fv-seminar--user-waiting-list-success-navi">
        <tr>
            <td align="left" width="50%">&nbsp;</td>
            <td align="right" width="50%">
                <a class="btn is--secondary" data-fvSeminarCloseModal="true">
                    {s name="fvSeminarUserWaitingListCloseButton"}Schließen{/s}
                </a>
            </td>
        </tr>
    </table>
</div>

