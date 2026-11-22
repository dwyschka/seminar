
Ext.define('Shopware.apps.FvSeminarWaitingList.view.list.Window', {
    extend: 'Shopware.window.Listing',
    alias: 'widget.fv-seminar-waiting-list-list-window',
    border: false,
    autoShow: true,
    layout: 'border',
    height: 650,
    width: 1024,
    title : '{s name=window_title}Warteliste{/s}',

    configure: function () {
        return {
            listingGrid: 'Shopware.apps.FvSeminarWaitingList.view.list.List',
            listingStore: 'Shopware.apps.FvSeminarWaitingList.store.Main',

            extensions: [
                { xtype: 'fv-seminar-waiting-list-filter-panel' }
            ]
        };
    }
});
