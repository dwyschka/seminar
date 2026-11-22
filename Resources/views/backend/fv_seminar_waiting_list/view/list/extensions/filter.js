
Ext.define('Shopware.apps.FvSeminarWaitingList.view.list.extensions.Filter', {
    extend: 'Shopware.listing.FilterPanel',
    alias:  'widget.fv-seminar-waiting-list-filter-panel',
    width: 270,
    collapsed: true,

    initComponent: function () {
        let me = this;

        me.shopStore = Ext.create('Shopware.apps.Base.store.Shop');
        me.shopStore.clearFilter();
        me.shopStore.load();

        me.callParent(arguments);
    },

    configure: function () {
        return {
            controller: 'FvSeminarWaitingList',
            model: 'Shopware.apps.FvSeminarWaitingList.model.Main',
            fields: {
                shopId: this.createShopSelect,
                contacted: this.createContactedField
            }
        };
    },

    createContactedField: function (model, formField) {
        formField.fieldLabel = '{s name="FvSeminarWaitingListDetailContacted"}kontaktiert:{/s}';

        return formField;
    },

    createShopSelect: function (model, formField) {
        let me = this;

        formField.xtype = 'combobox';
        formField.fieldLabel = '{s name="FvSeminarWaitingListDetailShop"}Shop:{/s}';
        formField.name = 'shopId';
        formField.editable = false;
        formField.displayField = 'name';
        formField.valueField = 'id';
        formField.allowBlank = false;
        formField.store = me.shopStore;
        formField.forceSelection = true;

        return formField;
    }
});



