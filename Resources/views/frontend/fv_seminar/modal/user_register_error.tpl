{namespace name="frontend/plugins/fv_seminar"}

<div class="fv-seminar--user-register-error">
    {s name="fvSeminarUserRegisterError" assign="userRegisterErrorSnippet"}Beim Laden der Inhalte ist ein Fehler aufgetreten.{/s}
    {include file="frontend/_includes/messages.tpl" type="error" content=$userRegisterErrorSnippet}
</div>