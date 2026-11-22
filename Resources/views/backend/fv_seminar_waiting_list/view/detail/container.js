
Ext.define('Shopware.apps.FvSeminarWaitingList.view.detail.Container', {
    extend: 'Shopware.model.Container',
    padding: 20,

    configure: function () {
        return {
            controller: 'FvSeminarWaitingList',
            fieldSets: [{
                splitFields: false,
                border: false,
                padding: 0,
                title: '',
                fields: {
                    contacted: {
                        fieldLabel: '{s name="FvSeminarWaitingListListContacted"}kontaktiert{/s}'
                    },
                }
            }]
        };
    }
});
