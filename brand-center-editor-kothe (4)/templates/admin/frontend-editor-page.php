<?php
/**
 * Template para o editor de templates no front-end.
 */
if ( ! defined( 'WPINC' ) ) { die; }

$current_page_url = remove_query_arg( array('action', 'template_id', '_wpnonce') );
?>
<div id="template-editor">
    <div class="flex justify-between items-center mb-6">
        <a href="<?php echo esc_url($current_page_url); ?>" id="back-to-list-btn" class="text-gray-600 font-semibold hover:text-gray-900 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
            Voltar
        </a>
        <button id="save-template-btn" class="bg-blue-500 text-white font-semibold py-2 px-5 rounded-full hover:bg-blue-600 transition-colors">Salvar Template</button>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <div class="flex-1 flex items-center justify-center p-8 bg-gray-200 rounded-2xl">
            <div id="editor-preview-container" class="relative rounded-lg shadow-lg overflow-hidden transition-all duration-300 bg-white" style="width: 400px; height: 400px;">
                <img id="base-image-preview" src="<?php echo esc_url($template_data->base_image_url ?? 'https://placehold.co/1200x1200/e2e8f0/cccccc?text=Escolha+uma+imagem'); ?>" class="absolute w-full h-full object-contain">
                </div>
        </div>

        <aside class="w-full lg:w-96 bg-white rounded-2xl shadow-lg p-6 flex flex-col">
            <div class="flex-1 overflow-y-auto custom-scrollbar -mr-6 pr-6">
                <div class="space-y-4" id="settings-container">
                    <div>
                        <label for="template-name" class="block text-sm font-medium text-gray-700 mb-1">Nome do Template</label>
                        <input type="text" id="template-name" value="<?php echo esc_attr($template_data->name ?? 'Novo Template'); ?>" class="w-full bg-gray-100 text-gray-800 rounded-lg border-none focus:ring-2 focus:ring-blue-500 py-2 px-3">
                    </div>
                    <div>
                        <label for="base-image-upload" class="block text-sm font-medium text-gray-700 mb-1">Imagem Base</label>
                        <input type="file" id="base-image-upload" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        <input type="hidden" id="base-image-id" value="<?php echo esc_attr($template_data->base_image_id ?? 0); ?>">
                        <input type="hidden" id="base-image-url" value="<?php echo esc_attr($template_data->base_image_url ?? ''); ?>">
                    </div>
                    <div id="fields-list" style="display: none;">
                        </div>
                    </div>
                    
                    <div id="upload-prompt" class="text-center p-4 border-2 border-dashed rounded-lg mt-6">
                        <p class="text-gray-500">Por favor, carregue uma imagem base para começar a adicionar campos.</p>
                    </div>

                    <button id="add-field-btn" class="mt-6 w-full bg-gray-100 text-gray-700 font-semibold py-2 px-5 rounded-lg hover:bg-gray-200 transition-colors flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                    Adicionar Campo
                </button>
            </div>
        </aside>
    </div>
</div>