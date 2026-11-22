{namespace name="frontend/plugins/fv_seminar"}

<div class="panel--actions is--wide">
    <table class="fv-seminar--modal-actions">
        <tr>
            <td class="column-action-left">
                {if $step > 1}
                    <button class="btn is--secondary" type="button" data-fvSeminarPreviousStep="true">
                        {s name="fvSeminarUserRegisterBackButton"}Zurück{/s}
                    </button>
                {else}
                    <a class="btn is--secondary" data-fvSeminarCloseModal="true">
                        {s name="fvSeminarUserRegisterCancelButton"}Abbrechen{/s}
                    </a>
                {/if}
            </td>
            <td class="column-action-right">
                {if ($step === 2 and $accommodations->count() > 0) or ($step === 3 and $caterings->count() > 0) or $step !== 2 and $step !== 3}
                    <button class="btn is--primary {if $step === 3}{else}is--icon-right{/if} pull-right"
                            type="submit"
                            data-fvSeminarUserRegisterButton="true">
                        {if $isSeminarBuyable === false}
                            {s name="fvSeminarUserWaitingListSaveButton"}Speichern{/s}
                        {elseif $step === 3}
                            {s name="fvSeminarUserRegisterLastStepButton"}Speichern{/s}
                        {else}
                            {s name="fvSeminarUserRegisterGoNextStepButton"}Weiter{/s}
                            <i class="icon--arrow-right"></i>
                        {/if}
                    </button>
                {else}
                    <div class="alert is--error two-line-error">
                        {if $step === 2}
                            <span>{s name="fvSeminarNoAccommodationsAvailable1"}Keine Unterkünfte verfügbar.{/s}</span>
                            <span>{s name="fvSeminarNoAccommodationsAvailable2"}Sie können nicht fortfahren.{/s}</span>
                        {elseif $step === 3}
                            <span>{s name="fvSeminarNoCateringsAvailable1"}Keine Verpflegungsoptionen verfügbar.{/s}</span>
                            <span>{s name="fvSeminarNoCateringsAvailable2"}Sie können nicht fortfahren.{/s}</span>
                        {/if}
                    </div>
                {/if}
            </td>
        </tr>
    </table>
</div>
