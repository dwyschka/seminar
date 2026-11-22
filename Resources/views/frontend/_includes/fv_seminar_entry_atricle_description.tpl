{namespace name="frontend/plugins/fv_seminar"}

<p>
    <u>{s name="FvSeminarConfigCartYourConfiguration"}Ihre Auswahl{/s}</u>
</p>

<ul class="content--list is--rounded">
    {assign var="itemSelection" value=$sBasketItem.fv_seminar_selection|json_decode:true}
    {assign var="participantSalutation" value="{$itemSelection.salutation|snippet:$itemSelection.salutation:"frontend/salutation"}"}

    <li class="list--entry">{s name="FvSeminarConfigCartOrganizer"}Termin:{/s}
        {$itemSelection.organizerTitle} ({$itemSelection.seminarTitle})
    </li>

    <li class="list--entry">{s name="FvSeminarConfigCartParticipant"}Teilnehmer:{/s}
        {$participantSalutation} {$itemSelection.firstname} {$itemSelection.lastname} ({$itemSelection.birthday}) {$itemSelection.email}
    </li>

    <li class="list--entry">{s name="FvSeminarConfigCartAccommodation"}Unterkunft:{/s}
        {foreach $sBasketItem.fv_seminar_bundle_configuration as $fv_bundle_item}
            {if $fv_bundle_item.fv_seminar_accommodation_article|boolval === true}
                {$fv_bundle_item.articlename}
                {assign var="accommodationFound" value=true}
            {/if}
        {/foreach}
        {if !$accommodationFound}
            {s name="FvSeminarConfigCartAccommodationNoSelection"}keine Auswahl{/s}
        {/if}
    </li>

    <li class="list--entry">{s name="FvSeminarConfigCartCatering"}Verpflegung:{/s}
        {foreach $sBasketItem.fv_seminar_bundle_configuration as $fv_bundle_item}
            {if $fv_bundle_item.fv_seminar_catering_article|boolval === true}
                {$fv_bundle_item.articlename}
                {assign var="cateringFound" value=true}
            {/if}
        {/foreach}
        {if !$cateringFound}
            {s name="FvSeminarConfigCartCateringNoSelection"}keine Auswahl{/s}
        {/if}
    </li>

    {if strlen($itemSelection.examArticleNumber) > 1}
        <li class="list--entry">{s name="FvSeminarConfigCartFinalExam"}Abschlussprüfung:{/s}
            {s name="FvSeminarConfigCartFinalExamYes"}Ja{/s}
        </li>
    {/if}
</ul>
