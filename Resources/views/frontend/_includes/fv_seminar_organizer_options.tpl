{namespace name="frontend/plugins/fv_seminar"}

<option value="">
    {s name="fvSeminarOrganizerNrPlaceholder"}----- Veranstalter auswählen / zurücksetzen -----{/s}
</option>
{foreach $fvSeminarConfig.organizers as $organizer}
    <option value="{$organizer.olAddressNr}" {if $selectedOrganizerNr == $organizer.olAddressNr}selected{/if}>
        {$organizer.name}
        ({$organizer.street}, {$organizer.zipcode} {$organizer.city} {$organizer.countryName})
    </option>
{/foreach}