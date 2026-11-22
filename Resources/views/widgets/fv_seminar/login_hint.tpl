{namespace name="frontend/plugins/fv_seminar"}

{if !$fvSeminarUserLoggedIn}
    <p class="fv-seminar--login-hint">
        {s name="fvSeminarLoginHintText"}Hier geht es{/s}
        <a href="{url controller=account}" class="fv-seminar--login-hint-link">{s name="fvSeminarLoginHintLink"}zum Login{/s}</a>
    </p>
{/if}
