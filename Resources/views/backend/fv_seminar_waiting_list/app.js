
Ext.define('Shopware.apps.FvSeminarWaitingList', {
    extend: 'Enlight.app.SubApplication',

    name:'Shopware.apps.FvSeminarWaitingList',

    loadPath: '{url action=load}',
    bulkLoad: true,

    controllers: [ 'Main' ],

    views: [
        'list.Window',
        'list.List',
        'list.extensions.Filter',

        'detail.Container',
        'detail.Window'
    ],

    models: [ 'Main' ],
    stores: [ 'Main' ],

    onBeforeLaunch: function () {
        let me = this;

        me.shopStore = Ext.create('Shopware.apps.Base.store.Shop');
        me.shopStore.clearFilter();
        me.shopStore.load();

        me.callParent(arguments);
    },

    launch: function () {
        return this.getController('Main').mainWindow;
    }
});
