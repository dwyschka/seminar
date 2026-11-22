
Ext.define('Shopware.apps.FvSeminarWaitingList.model.Main', {
    extend: 'Shopware.data.Model',

    configure: function () {
        return {
            controller: 'FvSeminarWaitingList',
            detail: 'Shopware.apps.FvSeminarWaitingList.view.detail.Container'
        };
    },

    fields: [
        { name: 'id', type: 'int', useNull: true },
        { name: 'seminarId', type: 'int', useNull: true },
        { name: 'seminarName', type: 'string', useNull: true },
        { name: 'shopId', type: 'int', useNull: false, defaultValue: 1 },
        { name: 'salutation', type: 'string', useNull: true },
        { name: 'firstName', type: 'string', useNull: true },
        { name: 'lastName', type: 'string', useNull: false },
        { name: 'email', type: 'string', useNull: false },
        { name: 'phone', type: 'string', useNull: true },
        { name: 'birthplace', type: 'string', useNull: true },
        { name: 'birthday', type: 'date', useNull: true },
        { name: 'seminarDescription', type: 'string', useNull: true },
        { name: 'contacted', type: 'boolean' },
    ]
});

