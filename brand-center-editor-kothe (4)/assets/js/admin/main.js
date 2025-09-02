jQuery(document).ready(function($) {
    'use strict';

    if (BCEK_Admin_State.dom.editor) {
        
        function initializeEditor() {
            const { bcekData, fieldsState, dom } = BCEK_Admin_State;
            
            // Passo 1: Preenche os dados do template e carrega os campos para a memória
            if (bcekData.template) {
                document.getElementById('template-name').value = bcekData.template.name || 'Novo Template';
            }
            if (bcekData.fields && bcekData.fields.length > 0) {
                bcekData.fields.forEach(field => {
                    const config = {
                        id: field.field_id, name: field.name || `Campo ${field.field_id}`,
                        field_type: field.field_type, default_text: field.default_text,
                        pos_x: parseInt(field.pos_x, 10), pos_y: parseInt(field.pos_y, 10),
                        width: parseInt(field.width, 10), height: parseInt(field.height, 10),
                        font_color: field.font_color, font_size: parseInt(field.font_size, 10),
                        font_family: field.font_family, font_weight: field.font_weight || '700',
                        alignment: field.alignment, z_index_order: parseInt(field.z_index_order, 10)
                    };
                    fieldsState[config.id] = config;
                    BCEK_Admin_UI.createFieldSettings(config);
                });
            }
            
            // Passo 2 (Crucial): Prepara a lógica de renderização e espera pela imagem.
            const baseImg = dom.baseImagePreview;
            const onImageReady = () => {
                BCEK_Admin_UI.updatePreviewSize(baseImg.src); 
                Object.values(fieldsState).forEach(config => {
                    document.getElementById(`field_${config.id}_preview`)?.remove();
                    BCEK_Admin_UI.createFieldPreview(config);
                });
            };

            baseImg.addEventListener('load', onImageReady, { once: true });
            baseImg.addEventListener('error', () => { BCEK_Admin_UI.updatePreviewSize(null); }, { once: true });

            const imageUrl = bcekData.template ? bcekData.template.base_image_url : '';
            if (imageUrl) {
                baseImg.src = imageUrl;
            } else {
                BCEK_Admin_UI.updatePreviewSize(null);
            }

            if (baseImg.complete && baseImg.naturalWidth > 0) {
                onImageReady();
            }

            if (bcekData.template && bcekData.template.base_image_url) {
                BCEK_Admin_State.imageIsLoaded = true;
                BCEK_Admin_UI.showFieldControls();
            }
        }

        // Inicializa os módulos
        BCEK_Admin_UI.init(BCEK_Admin_State);
        BCEK_Admin_Events.init(BCEK_Admin_State, BCEK_Admin_UI);
        BCEK_Admin_Interact.init(BCEK_Admin_State, BCEK_Admin_UI);

        // Inicia todo o processo
        initializeEditor();
    }
});