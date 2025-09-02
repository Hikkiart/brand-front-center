// Módulo para gerir todos os event listeners da interface
const BCEK_Admin_Events = {
    init(state, ui) {
        this.state = state;
        this.ui = ui;
        
        if (this.state.dom.addFieldBtn) {
            this.state.dom.addFieldBtn.addEventListener('click', () => {
                if (!this.state.imageIsLoaded) {
                    alert('Por favor, carregue uma imagem base primeiro.');
                    return;
                }
                this.ui.createField();
            });
        }
        if (this.state.dom.saveButton) {
            this.state.dom.saveButton.addEventListener('click', () => this.handleSaveTemplate());
        }

        if (this.state.dom.baseImageUpload) {
            this.state.dom.baseImageUpload.addEventListener('change', (e) => this.handleBaseImageUpload(e));
        }

        if (this.state.dom.fieldsList) {
            this.state.dom.fieldsList.addEventListener('click', (e) => this.handleFieldsListClick(e));
            this.state.dom.fieldsList.addEventListener('input', (e) => this.handleFieldsListInput(e));
            this.state.dom.fieldsList.addEventListener('change', (e) => this.handleFieldsListChange(e));
        }
        
        window.addEventListener('resize', () => {
            if (this.state.imageIsLoaded) {
                this.ui.updatePreviewSize(this.state.dom.baseImagePreview.src);
            }
        });
    },

    handleBaseImageUpload(e) {
        const file = e.target.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('action', 'bcek_handle_base_image_upload');
        formData.append('nonce', this.state.bcekData.nonce);
        formData.append('base_image_file', file);

        this.state.dom.baseImagePreview.style.opacity = '0.5';

        jQuery.ajax({
            url: this.state.bcekData.ajax_url,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: response => {
                if (response.success) {
                    const { id, url } = response.data;
                    document.getElementById('base-image-id').value = id;
                    document.getElementById('base-image-url').value = url;
                    this.state.dom.baseImagePreview.src = url;
                    this.ui.updatePreviewSize(url);
                    
                    this.state.imageIsLoaded = true;
                    this.ui.showFieldControls();
                } else {
                    alert('Erro ao fazer upload da imagem: ' + response.data.message);
                }
            },
            error: () => {
                alert('Erro de comunicação ao fazer upload da imagem.');
            },
            complete: () => {
                this.state.dom.baseImagePreview.style.opacity = '1';
            }
        });
    },

    handleFieldsListClick(e) {
        const accordionHeader = e.target.closest('.accordion-header');
        if (accordionHeader) {
            const content = accordionHeader.nextElementSibling;
            const icon = accordionHeader.querySelector('svg:last-child');
            const isOpening = !content.style.maxHeight;
            document.querySelectorAll('.accordion-content').forEach(c => { c.style.maxHeight = null; });
            document.querySelectorAll('.accordion-header svg:last-child').forEach(i => { i.style.transform = 'rotate(0deg)'; });
            if (isOpening) {
                content.style.maxHeight = content.scrollHeight + "px";
                if(icon) icon.style.transform = 'rotate(180deg)';
            }
        }

        const deleteBtn = e.target.closest('.delete-field-btn');
        if (deleteBtn) {
            const id = deleteBtn.closest('.accordion-item').dataset.fieldId;
            if (confirm('Tem certeza que deseja remover este campo?')) {
                this.ui.deleteField(id);
            }
        }
        
        const alignBtn = e.target.closest('.align-btn-group.field-text-align button');
        if(alignBtn) {
            const id = alignBtn.closest('.accordion-item').dataset.fieldId;
            alignBtn.parentElement.querySelectorAll('button').forEach(b => b.classList.remove('is-active'));
            alignBtn.classList.add('is-active');
            this.state.fieldsState[id].alignment = alignBtn.dataset.value;
            this.ui.updateElementFromState(id);
        }

        const fieldAlignBtn = e.target.closest('.field-align button');
        if(fieldAlignBtn) {
            const id = fieldAlignBtn.closest('.accordion-item').dataset.fieldId;
            const alignType = fieldAlignBtn.dataset.align;
            
            const { previewContainer, baseImagePreview } = this.state.dom;
            const containerWidth = baseImagePreview.naturalWidth || previewContainer.offsetWidth;
            const containerHeight = baseImagePreview.naturalHeight || previewContainer.offsetHeight;

            const fieldConfig = this.state.fieldsState[id];
            
            switch(alignType) {
                case 'left': fieldConfig.pos_x = 0; break;
                case 'h-center': fieldConfig.pos_x = (containerWidth / 2) - (fieldConfig.width / 2); break;
                case 'right': fieldConfig.pos_x = containerWidth - fieldConfig.width; break;
                case 'top': fieldConfig.pos_y = 0; break;
                case 'v-center': fieldConfig.pos_y = (containerHeight / 2) - (fieldConfig.height / 2); break;
                case 'bottom': fieldConfig.pos_y = containerHeight - fieldConfig.height; break;
            }
            this.ui.updateElementFromState(id);
        }
    },

    handleFieldsListInput(e) {
        const item = e.target.closest('.accordion-item');
        if (!item) return;
        const id = item.dataset.fieldId;
        const configKey = e.target.dataset.config;

        if (e.target.matches('.field-font-size-slider') || e.target.matches('.field-font-size-input')) {
            const value = e.target.value;
            item.querySelector('.field-font-size-slider').value = value;
            item.querySelector('.field-font-size-input').value = value;
        }

        if (this.state.fieldsState[id] && configKey) {
            this.state.fieldsState[id][configKey] = e.target.value;
            if (configKey === 'name') {
                item.querySelector('.field-name-display').textContent = e.target.value;
            }
            this.ui.updateElementFromState(id);
        }
    },

    handleFieldsListChange(e) {
         const item = e.target.closest('.accordion-item');
         if (!item) return;
         const id = item.dataset.fieldId;
         const configKey = e.target.dataset.config;
          if (this.state.fieldsState[id] && configKey) {
            this.state.fieldsState[id][configKey] = e.target.value;

            if(e.target.matches('.field-font-family')) {
                const newFont = e.target.value;
                const styleSelect = item.querySelector('.field-font-style');
                this.ui.populateFontStyleSelect(item, newFont, this.state.googleFonts[newFont][0].value);
                this.state.fieldsState[id].font_weight = styleSelect.value;
            }

            if(e.target.matches('.field-type')) {
                this.ui.updateFieldTypeUI(item);
            }
            this.ui.updateElementFromState(id);
        }
    },

    handleSaveTemplate() {
        this.state.dom.saveButton.textContent = 'A Salvar...';
        this.state.dom.saveButton.disabled = true;

        const fieldsArray = Object.values(this.state.fieldsState).map(field => {
            return {
                id: field.id, name: field.name, field_type: field.field_type,
                pos_x: Math.round(field.pos_x), pos_y: Math.round(field.pos_y),
                width: Math.round(field.width), height: Math.round(field.height),
                font_family: field.font_family, font_weight: field.font_weight,
                font_size: field.font_size, font_color: field.font_color,
                alignment: field.alignment, default_text: field.default_text,
                z_index_order: field.z_index_order
            };
        });

        const dataToSend = {
            action: 'bcek_save_template_data',
            nonce: this.state.bcekData.nonce,
            template_id: this.state.bcekData.template ? this.state.bcekData.template.template_id : 0,
            name: document.getElementById('template-name').value,
            base_image_id: document.getElementById('base-image-id').value,
            base_image_url: document.getElementById('base-image-url').value,
            fields: fieldsArray,
            removed_ids: this.state.removedFieldIds
        };

        jQuery.post(this.state.bcekData.ajax_url, dataToSend)
            .done(response => {
                if (response.success) {
                    alert(response.data.message);
                    if (response.data.is_new) {
                        const newUrl = new URL(window.location.href);
                        newUrl.searchParams.set('action', 'edit');
                        newUrl.searchParams.set('template_id', response.data.new_template_id);
                        window.location.href = newUrl.href;
                    } else {
                        window.location.reload();
                    }
                } else {
                    alert('Erro ao salvar: ' + response.data.message);
                    this.state.dom.saveButton.textContent = 'Salvar Template';
                    this.state.dom.saveButton.disabled = false;
                }
            })
            .fail(() => {
                alert('Ocorreu um erro de comunicação com o servidor.');
                this.state.dom.saveButton.textContent = 'Salvar Template';
                this.state.dom.saveButton.disabled = false;
            });
    }
};