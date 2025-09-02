<?php
/**
 * Classe para gerir requisições AJAX do painel de administração (front-end e back-end).
 */

if ( ! defined( 'WPINC' ) ) {
    die;
}

class BCEK_Admin_Ajax {

    public function __construct() {
        add_action( 'wp_ajax_bcek_save_template_data', array( $this, 'save_template_data_handler' ) );
        add_action( 'wp_ajax_bcek_handle_base_image_upload', array( $this, 'handle_base_image_upload' ) ); // Adicione esta linha
    }

    /**
     * Manipulador AJAX para salvar os dados do template a partir da interface de administração.
     */
    public function save_template_data_handler() {
        check_ajax_referer( 'bcek_save_template_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) { wp_send_json_error(['message' => 'Permissão negada.']); return; }
        
        bcek_log_to_file($_POST, 'DADOS COMPLETOS RECEBIDOS VIA AJAX');

        $template_id = isset( $_POST['template_id'] ) ? intval( $_POST['template_id'] ) : 0;
        $name = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : 'Novo Template';
        $base_image_id = isset( $_POST['base_image_id'] ) ? intval( $_POST['base_image_id'] ) : 0;
        $base_image_url = isset( $_POST['base_image_url'] ) ? esc_url_raw( $_POST['base_image_url'] ) : '';
        // --- PONTO DE DEBUG NO PHP (SALVAMENTO) ---
        bcek_log_to_file(
            [
                'base_image_id_recebido' => $base_image_id,
                'base_image_url_recebida' => $base_image_url
            ],
            'DADOS DA IMAGEM BASE RECEBIDOS NO AJAX'
        );
        // --- FIM DO PONTO DE DEBUG ---
        $fields = isset( $_POST['fields'] ) && is_array( $_POST['fields'] ) ? $_POST['fields'] : [];
        $removed_ids = isset( $_POST['removed_ids'] ) && is_array( $_POST['removed_ids'] ) ? array_map('intval', $_POST['removed_ids']) : [];

        $template_data = ['name' => $name, 'base_image_id' => $base_image_id, 'base_image_url' => $base_image_url];
        
        bcek_log_to_file($template_data, 'DADOS DO TEMPLATE PRESTES A SEREM SALVOS');
        
        $saved_template_id = BCEK_Database::insert_update_template( $template_data, $template_id ?: null );

        if ( ! $saved_template_id ) { wp_send_json_error( ['message' => 'Falha ao salvar o template principal.'] ); return; }

        foreach ( $removed_ids as $removed_id ) { if ( $removed_id > 0 ) BCEK_Database::delete_field( $removed_id ); }
        
        foreach ( $fields as $index => $field ) {
            $field_id = strpos($field['id'], 'new_') === 0 ? 0 : intval($field['id']);
            
            // CORREÇÃO: Mapeia as chaves do JS para as colunas do DB
            $field_data = [
                'template_id'    => $saved_template_id,
                'name'           => sanitize_text_field($field['name']),
                'field_type'     => sanitize_text_field( $field['field_type'] ),
                'pos_x'          => intval( $field['pos_x'] ), 'pos_y' => intval( $field['pos_y'] ),
                'width'          => intval( $field['width'] ), 'height' => intval( $field['height'] ),
                'font_family'    => sanitize_text_field( $field['font_family'] ),
                'font_weight'    => sanitize_text_field( $field['font_weight'] ?? '400' ),
                'font_size'      => intval( $field['font_size'] ),
                'font_color'     => sanitize_hex_color( $field['font_color'] ),
                'alignment'      => sanitize_text_field( $field['alignment'] ),
                'default_text'   => sanitize_textarea_field( $field['default_text'] ),
                'z_index_order'  => intval( $field['z_index_order'] ?? 1 ),
                'field_order'    => $index,
            ];
            BCEK_Database::insert_update_field($field_data, $field_id ?: null);
        }

        wp_send_json_success( ['message' => 'Template salvo com sucesso!', 'new_template_id' => $saved_template_id, 'is_new' => ($template_id === 0)] );
    }
    
    public function handle_base_image_upload() {
        check_ajax_referer('bcek_save_template_nonce', 'nonce');

        if (!function_exists('wp_handle_upload')) {
            require_once(ABSPATH . 'wp-admin/includes/file.php');
        }

        $uploadedfile = $_FILES['base_image_file'];
        $upload_overrides = array('test_form' => false);
        $movefile = wp_handle_upload($uploadedfile, $upload_overrides);

        if ($movefile && !isset($movefile['error'])) {
            $attachment = array(
                'guid'           => $movefile['url'],
                'post_mime_type' => $movefile['type'],
                'post_title'     => preg_replace('/\.[^.]+$/', '', basename($movefile['file'])),
                'post_content'   => '',
                'post_status'    => 'inherit'
            );

            $attach_id = wp_insert_attachment($attachment, $movefile['file']);
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            $attach_data = wp_generate_attachment_metadata($attach_id, $movefile['file']);
            wp_update_attachment_metadata($attach_id, $attach_data);

            wp_send_json_success(array(
                'id' => $attach_id,
                'url' => $movefile['url']
            ));
        } else {
            wp_send_json_error(array('message' => $movefile['error']));
        }
    }
}