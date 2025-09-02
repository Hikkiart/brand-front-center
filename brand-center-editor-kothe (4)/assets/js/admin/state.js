// Módulo para gerir o estado da aplicação do editor
const BCEK_Admin_State = {
    fieldCounter: 0,
    fieldsState: {},
    removedFieldIds: [],
    currentScale: 1,
    imageIsLoaded: false,
    bcekData: window.bcek_admin_data || { template: null, fields: [], ajax_url: '', nonce: '' },
    googleFonts: {
        'Poppins': [{value: '400', name: 'Regular'}, {value: '400i', name: 'Italic'}, {value: '700', name: 'Bold'}, {value: '700i', name: 'Bold Italic'}, {value: '900', name: 'Black'}],
        'Roboto': [{value: '400', name: 'Regular'}, {value: '400i', name: 'Italic'}, {value: '700', name: 'Bold'}, {value: '700i', name: 'Bold Italic'}, {value: '900', name: 'Black'}],
        'Montserrat': [{value: '400', name: 'Regular'}, {value: '400i', name: 'Italic'}, {value: '700', name: 'Bold'}, {value: '700i', name: 'Bold Italic'}, {value: '900', name: 'Black'}],
        'Lobster': [{value: '400', name: 'Regular'}],
        'Playfair Display': [{value: '400', name: 'Regular'}, {value: '400i', name: 'Italic'}, {value: '700', name: 'Bold'}, {value: '700i', name: 'Bold Italic'}]
    },
    dom: {
        editor: document.getElementById('template-editor'),
        addFieldBtn: document.getElementById('add-field-btn'),
        previewContainer: document.getElementById('editor-preview-container'),
        baseImagePreview: document.getElementById('base-image-preview'),
        baseImageUpload: document.getElementById('base-image-upload'),
        fieldsList: document.getElementById('fields-list'),
        saveButton: document.getElementById('save-template-btn')
    }
};