
Ext.define('Shopware.apps.FvSeminarWaitingList.view.list.List', {
    extend: 'Shopware.grid.Panel',
    alias:  'widget.fv-seminar-waiting-list-listing-grid',
    region: 'center',

    registerEvents: function () {
        let me = this;
        me.callParent(arguments);
    },
    
    configure: function () {
        let me = this;

        return {
            editColumn: false,
            showIdColumn: true,
            addButton: false,
            detailWindow: 'Shopware.apps.FvSeminarWaitingList.view.detail.Window',
            displayProgressOnSingleDelete: false,
            rowEditing: true,
            columns: {
                seminarId: {
                    header: 'SeminarID',
                    dataIndex: 'seminarId',
                    align: 'left',
                    flex: 1,
                    editor: {
                        disabled: true,
                    }
                },
                seminarName: {
                    header: 'Seminar Name',
                    dataIndex: 'seminarName',
                    align: 'left',
                    flex: 1,
                    editor: {
                        disabled: true,
                    },
                },
                shopId: {
                    header: '{s name="FvSeminarWaitingListListShop"}Shop{/s}',
                    dataIndex: null,
                    align: 'left',
                    renderer: function (value, meta, record) {
                        let shopStore = me.subApp.shopStore.getById(record.data.shopId);
                        if (shopStore) {
                            return shopStore.get('name');
                        } else {
                            return record.data.shopId;
                        }
                    },
                    flex: 1,
                    editor: {
                        disabled: true,
                    }
                },
                salutation: {
                    dataIndex: 'salutation',
                    align: 'left',
                    header: '{s name="FvSeminarWaitingListListSalutation"}Anrede{/s}',
                    editor: {
                        disabled: true,
                    },
                    renderer: function (value, meta, record) {
                        if (value === 'mr') {
                            return '{s namespace="frontend/salutation" name="mr"}{/s}';
                        } else if (value === 'ms') {
                            return '{s namespace="frontend/salutation" name="ms"}{/s}';
                        } else {
                            return '{s namespace="frontend/salutation" name="not_defined"}{/s}';
                        }
                    },
                },
                firstName : {
                    align: 'left',
                    header: '{s name="FvSeminarWaitingListListFirstName"}Vorname{/s}',
                    editor: {
                        disabled: false,
                    }
                },
                lastName : {
                    align: 'left',
                    header: '{s name="FvSeminarWaitingListListLastName"}Nachname{/s}',
                    editor: {
                        disabled: false,
                    }
                },
                email : {
                    align: 'left',
                    header: '{s name="FvSeminarWaitingListListEmail"}E-Mail{/s}',
                    editor: {
                        disabled: false,
                    }
                },
                phone : {
                    align: 'left',
                    header: '{s name="FvSeminarWaitingListListPhone"}Telefon{/s}',
                    editor: {
                        disabled: false,
                    }
                },
                birthplace : {
                    align: 'left',
                    header: '{s name="FvSeminarWaitingListListBirthplace"}Geburtsort{/s}',
                    editor: {
                        disabled: false,
                    }
                },
                birthday : {
                    align: 'left',
                    header: '{s name="FvSeminarWaitingListListBirthday"}Geburtstag{/s}',
                    editor: {
                        disabled: true,
                    }
                },
                seminarDescription  : {
                    align: 'left',
                    header: '{s name="FvSeminarWaitingListListSeminarDescription"}Seminar{/s}',
                    editor: {
                        disabled: false,
                    }
                },
                contacted: {
                    align: 'left',
                    header: '{s name="FvSeminarWaitingListListContacted"}kontaktiert{/s}',
                }
            }
        };
    },

    createPlugins: function () {
        return [
            Ext.create('Ext.grid.plugin.RowEditing', {
                clicksToEdit: 2,
                listeners: {
                    edit: function (editor, opts) {
                        opts.record.save();
                    }
                }
            })
        ];
    }
});
