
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
            showIdColumn: false,
            addButton: false,
            detailWindow: 'Shopware.apps.FvSeminarWaitingList.view.detail.Window',
            displayProgressOnSingleDelete: false,
            rowEditing: true,
            columns: {
                seminarId: {
                    header: 'SeminarID',
                    dataIndex: 'seminarId',
                    align: 'left',
                    sortable: false,
                    editor: {
                        disabled: true,
                    }
                },
                seminarStartDate: {
                    header: '{s name="FvSeminarWaitingListListSeminarStartDate"}Seminar{/s}',
                    dataIndex: 'seminarStartDate',
                    align: 'left',
                    sortable: false,
                    renderer: function (value) {
                        return value ? Ext.util.Format.date(value, 'd.m.Y') : '';
                    },
                    editor: {
                        disabled: true,
                    },
                },
                seminarDuration: {
                    header: '{s name="FvSeminarWaitingListListSeminarDuration"}Dauer{/s}',
                    dataIndex: 'seminarDuration',
                    align: 'left',
                    sortable: false,
                    renderer: function (value) {
                        return value ? value + ' {s name="FvSeminarWaitingListListSeminarDurationDays"}Tage{/s}' : '';
                    },
                    editor: {
                        disabled: true,
                    },
                },
                articleNumber: {
                    header: '{s name="FvSeminarWaitingListListArticleNumber"}Artikelnummer{/s}',
                    dataIndex: 'articleNumber',
                    align: 'left',
                    flex: 1,
                    sortable: false,
                    editor: {
                        disabled: true,
                    },
                },
                seminarName: {
                    header: '{s name="FvSeminarWaitingListListSeminarName"}Seminar Name{/s}',
                    dataIndex: 'seminarName',
                    align: 'left',
                    flex: 2,
                    sortable: false,
                    editor: {
                        disabled: true,
                    },
                },
                seminarVariant: {
                    header: '{s name="FvSeminarWaitingListListSeminarVariant"}Variante{/s}',
                    dataIndex: 'seminarVariant',
                    align: 'left',
                    flex: 1,
                    sortable: false,
                    editor: {
                        disabled: true,
                    },
                },
                customerName: {
                    header: '{s name="FvSeminarWaitingListListName"}Name{/s}',
                    dataIndex: 'customerName',
                    align: 'left',
                    flex: 2,
                    sortable: false,
                    renderer: function (value, meta, record) {
                        let salutation = '';
                        if (record.get('salutation') === 'mr') {
                            salutation = '{s namespace="frontend/salutation" name="mr"}{/s}';
                        } else if (record.get('salutation') === 'ms') {
                            salutation = '{s namespace="frontend/salutation" name="ms"}{/s}';
                        }

                        return [salutation, record.get('firstName'), record.get('lastName')]
                            .filter(function (part) { return !!part; })
                            .join(' ');
                    },
                    editor: {
                        disabled: true,
                    },
                },
                email : {
                    align: 'left',
                    flex: 2,
                    header: '{s name="FvSeminarWaitingListListEmail"}E-Mail{/s}',
                    editor: {
                        disabled: false,
                    }
                },
                phone : {
                    align: 'left',
                    flex: 1,
                    header: '{s name="FvSeminarWaitingListListPhone"}Telefon{/s}',
                    editor: {
                        disabled: false,
                    }
                },
                birthplace : {
                    align: 'left',
                    flex: 1,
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
                createdAt: {
                    align: 'left',
                    header: '{s name="FvSeminarWaitingListListCreatedAt"}Erstellt am{/s}',
                    renderer: function (value) {
                        return value ? Ext.util.Format.date(value, 'd.m.Y H:i') : '';
                    },
                    editor: {
                        disabled: true,
                    }
                },
                contacted: {
                    align: 'left',
                    header: '{s name="FvSeminarWaitingListListContacted"}kontaktiert{/s}',
                }
            }
        };
    },

    createActionColumnItems: function () {
        let me = this,
            items = me.callParent(arguments);

        items.push({
            iconCls: 'sprite-inbox',
            tooltip: '{s name="FvSeminarWaitingListListOpenArticle"}Artikel öffnen{/s}',
            getClass: function (value, meta, record) {
                return record.get('articleId') ? 'sprite-inbox' : 'x-hidden';
            },
            handler: function (view, rowIndex, colIndex, item, opts, record) {
                if (!record.get('articleId')) {
                    return;
                }

                Shopware.app.Application.addSubApplication({
                    name: 'Shopware.apps.Article',
                    action: 'detail',
                    params: {
                        articleId: record.get('articleId')
                    }
                });
            }
        });

        return items;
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
