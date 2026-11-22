{namespace name="frontend/plugins/fv_seminar"}

<option value="">
    {s name="fvSeminarSeminarNrPlaceholder"}----- Termin auswählen / zurücksetzen -----{/s}
</option>
{foreach $fvSeminarConfig.seminars as $seminar}
    <option value="{$seminar.olSeminarNr}" {if $selectedSeminarNr == $seminar.olSeminarNr}selected{/if}>
        {$seminar.startDate|date_format:'%d.%m.%Y'}
        {if $seminar.durationDays > 0}
            &nbsp; - {s name="fvSeminarOrganizerPanelDuration"}Dauer{/s} {$seminar.durationDays} {s name="fvSeminarOrganizerPanelDays"}Tag/e{/s}
        {/if}
        {if $seminar.participantsNumber > 0}
            &nbsp;({$seminar.participantsNumber} {s name="fvSeminarOrganizerPanelPartecipants"}Teilnehmer{/s})
        {/if}
    </option>
{/foreach}