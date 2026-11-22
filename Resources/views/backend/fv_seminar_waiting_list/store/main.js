
Ext.define('Shopware.apps.FvSeminarWaitingList.store.Main', {
    extend:'Shopware.store.Listing',

    configure: function () {
        return {
            controller: 'FvSeminarWaitingList'
        };
    },
    model: 'Shopware.apps.FvSeminarWaitingList.model.Main',
    pageSize: 100
});
