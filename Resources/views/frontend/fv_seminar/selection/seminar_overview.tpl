{namespace name="frontend/plugins/fv_seminar"}

{if $fvSeminarTranslation}
    <div class="fv-seminar--seminar-overview-headline">
        {$fvSeminarTranslation.description}
    </div>
{/if}

<div class="fv-seminar--seminar-overview-general">
    <div class="fv-seminar--seminar-overview-general-title">
        {s name="fvSeminarOverviewGeneralTitle"}Seminardaten{/s}
    </div>
    <ul>
        {if $fvSeminarVenue}
            <li>
                <span>{s name="fvSeminarOverviewVenue"}Veranstaltungsort:{/s}</span>
                {$fvSeminarVenue.name} ({$fvSeminarVenue.deliveryStreet}, {$fvSeminarVenue.deliveryZipcode} {$fvSeminarVenue.deliveryCity})
            </li>
        {/if}
        {if $fvSeminar.registrationEnd}
            <li>
                <span>{s name="fvSeminarOverviewRegistrationEnd"}Anmeldeschluß:{/s}</span>
                {$fvSeminar.registrationEnd|date_format:'%d.%m.%Y'}
            </li>
        {/if}
        {if $fvSeminar.participantsNumber}
            <li>
                <span>{s name="fvSeminarOverviewParticipantsNumber"}Teilnehmerplätze insgesamt:{/s}</span>
                {$fvSeminar.participantsNumber}
            </li>
        {/if}
        {if $fvSeminarStock}
            <li>
                <span>{s name="fvSeminarAvailableStock"}Teilnehmerplätze verfügbar:{/s}</span>
                {$fvSeminarStock}
            </li>
        {/if}
        {if $fvSeminar.certificateId}
            <li>
                <span>{s name="fvSeminarOverviewCertificateParticipation"}Zertifikat über Teilnahme:{/s}</span>
                {s name="fvSeminarOverviewCertificateParticipationYes"}Ja{/s}
            </li>
        {/if}
        {if strlen($fvSeminar.examArticleNumber) > 1}
            <li>
                <span>{s name="fvSeminarOverviewFinalExam"}Abschlussprüfung:{/s}</span>
                {s name="fvSeminarOverviewFinalExamYes"}Ja{/s}
            </li>
        {/if}
    </ul>
</div>

{if $fvSeminarContacts}
    <div class="fv-seminar--seminar-overview-contact">
        <div class="fv-seminar--seminar-overview-contact-title">
            {s name="fvSeminarOverviewContactTitle"}Ansprechpartner{/s}
        </div>
        <ul>
            {foreach $fvSeminarContacts as $contact}
                <li>
                    {if $contact.salutation === 'mr'}
                        {s namespace="frontend/salutation" name="mr"}{/s}
                    {elseif $contact.salutation === 'ms'}
                        {s namespace="frontend/salutation" name="ms"}{/s}
                    {/if}
                    {$contact.firstname} {$contact.lastname}
                    {if $contact.phone|strlen > 1}, {s name="fvSeminarOverviewContactPhone"}Tel.{/s} {$contact.phone}{/if}
                    {if $contact.mobile|strlen > 1}, {s name="fvSeminarOverviewContactMobile"}Handy{/s} {$contact.mobile}{/if}
                    {if $contact.email|strlen > 1}, {s name="fvSeminarOverviewContactEmail"}E-Mail{/s} {$contact.email}{/if}
                </li>
            {/foreach}
        </ul>
    </div>
{/if}

{if $fvSeminarInstructors}
    <div class="fv-seminar--seminar-overview-contact">
        <div class="fv-seminar--seminar-overview-contact-title">
            {s name="fvSeminarOverviewContactTitle2"}Dozent{/s}
        </div>
        <ul>
            {foreach $fvSeminarInstructors as $instructor}
                <li>
                    {if $instructor.salutation === 'mr'}
                        {s namespace="frontend/salutation" name="mr"}{/s}
                    {elseif $instructor.salutation === 'ms'}
                        {s namespace="frontend/salutation" name="ms"}{/s}
                    {/if}
                    {$instructor.firstname} {$instructor.lastname}
                    {if $instructor.phone|strlen > 1}, {s name="fvSeminarOverviewContactPhone"}Tel.{/s} {$instructor.phone}{/if}
                    {if $instructor.mobile|strlen > 1}, {s name="fvSeminarOverviewContactMobile"}Handy{/s} {$instructor.mobile}{/if}
                    {if $instructor.email|strlen > 1}, {s name="fvSeminarOverviewContactEmail"}E-Mail{/s} {$instructor.email}{/if}
                </li>
            {/foreach}
        </ul>
    </div>	
{/if}
