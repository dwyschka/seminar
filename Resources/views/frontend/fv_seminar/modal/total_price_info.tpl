{namespace name="frontend/plugins/fv_seminar"}

<div class="fv-seminar--user-price-info">
    {s name="fvSeminarUserRegisterPriceInfo"}Gesamtpreis:{/s}
    <span class="is--bold" data-fvSeminarModalTotalPrice="true">
        {$fvSeminarTotalPrice|currency}
    </span>
</div>
