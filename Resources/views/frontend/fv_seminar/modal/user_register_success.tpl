{namespace name="frontend/plugins/fv_seminar"}

<div class="fv-seminar--user-register-success">
    {s name="fvSeminarUserRegisterSuccess" assign="userRegisterSuccessSnippet"}Vielen Dank. Der Teilnehmer ist erfolgreich registriert.{/s}
    {include file="frontend/_includes/messages.tpl" type="success" content=$userRegisterSuccessSnippet}

    <table class="fv-seminar--user-register-success-navi">
        <tr>
            <td align="left" width="33%">
                <button class="btn is--secondary" data-fvSeminarUserRegisterNewParticipantButton="true">
                    {s name="fvSeminarUserRegisterSuccessNewPartecipant"}Weitere Teilnehmer hinzufügen{/s}
                </button>
            </td>
            <td align="center" width="34%">
                <a class="btn is--secondary fv-seminar--more-seminars-button" href="/lehrgaenge/">
                    {s name="fvSeminarUserRegisterSuccessMoreSeminars"}Weitere Lehrgänge anzeigen{/s}
                </a>
            </td>
            <td align="right" width="33%">
                <a class="btn is--primary" href="{url module='frontend' controller=checkout action=cart }">
                    {s name="fvSeminarUserRegisterSuccessCart"}Zum Warenkorb{/s}
                    <i class="icon--arrow-right"></i>
                </a>
            </td>
        </tr>
    </table>
</div>

