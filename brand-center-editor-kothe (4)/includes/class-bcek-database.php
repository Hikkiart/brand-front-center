<?php
/**
 * Classe para gerir todas as interações com o banco de dados do plugin.
 */

// Medida de segurança
if ( ! defined( 'WPINC' ) ) {
    die;
}

class BCEK_Database {

    /**
     * Insere ou atualiza um template no banco de dados.
     * @param array $data Dados do template.
     * @param int|null $template_id ID do template para atualizar.
     * @return int|false ID do template inserido/atualizado ou false em caso de erro.
     */
    public static function insert_update_template( $data, $template_id = null ) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'bcek_templates';
        
        $defaults = array( 'name' => '', 'base_image_id' => 0, 'base_image_url' => '' );
        $data = wp_parse_args( $data, $defaults );
        $data['name'] = sanitize_text_field($data['name']);
        $data['base_image_url'] = esc_url_raw($data['base_image_url']);
        $data['base_image_id'] = intval($data['base_image_id']);

        if ( $template_id ) { 
            $result = $wpdb->update( $table_name, $data, array( 'template_id' => $template_id ) );
            return $result !== false ? $template_id : false;
        } else { 
            $result = $wpdb->insert( $table_name, $data );
            return $result !== false ? $wpdb->insert_id : false;
        }
    }

    /**
     * Busca um template pelo ID.
     * @param int $template_id ID do template.
     * @return object|null Objeto do template ou nulo se não for encontrado.
     */
    public static function get_template_by_id( $template_id ) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'bcek_templates';
        return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table_name WHERE template_id = %d", $template_id ) );
    }

    /**
     * Busca todos os templates.
     * @return array Array de objetos de template.
     */
    public static function get_all_templates() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'bcek_templates';
        return $wpdb->get_results( "SELECT * FROM $table_name ORDER BY name ASC" );
    }

    /**
     * Deleta um template e seus campos associados.
     * @param int $template_id ID do template a ser deletado.
     * @return bool True se bem-sucedido, false caso contrário.
     */
    public static function delete_template( $template_id ) {
        global $wpdb;
        $table_templates = $wpdb->prefix . 'bcek_templates';
        $table_fields = $wpdb->prefix . 'bcek_fields';
        $wpdb->delete( $table_fields, array( 'template_id' => $template_id ), array( '%d' ) );
        $result = $wpdb->delete( $table_templates, array( 'template_id' => $template_id ), array( '%d' ) );
        return $result !== false;
    }

    /**
     * Insere ou atualiza um campo de template.
     * @param array $data Dados do campo.
     * @param int|null $field_id ID do campo para atualizar.
     * @return int|false ID do campo inserido/atualizado ou false em caso de erro.
     */
    public static function insert_update_field( $data, $field_id = null ) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'bcek_fields';
        
        // Dados e seus padrões
        $defaults = array(
            'template_id' => 0, 'field_type' => 'text', 'pos_x' => 0, 'pos_y' => 0, 'width' => 100, 'height' => 50,
            'font_family' => 'Montserrat-Regular', 'font_size' => 16, 'font_color' => '#000000',
            'alignment' => 'left', 'line_height_multiplier' => 1.3, 'default_text' => '',
            'container_shape' => 'rectangle', 'z_index_order' => 0, 'field_order' => 0
        );
        $data = wp_parse_args( $data, $defaults );

        if ( $field_id && $field_id > 0 ) { 
            $result = $wpdb->update( $table_name, $data, array( 'field_id' => $field_id ) );
            return $result !== false ? $field_id : false;
        } else {
            $result = $wpdb->insert( $table_name, $data );
            return $result !== false ? $wpdb->insert_id : false;
        }
    }

    /**
     * Busca todos os campos de um template específico.
     * @param int $template_id ID do template.
     * @return array Array de objetos de campo.
     */
    public static function get_fields_for_template( $template_id ) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'bcek_fields';
        return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table_name WHERE template_id = %d ORDER BY field_order ASC, field_id ASC", $template_id ) );
    }

    /**
     * Deleta um campo específico pelo seu ID.
     * @param int $field_id ID do campo.
     * @return bool True se bem-sucedido, false caso contrário.
     */
    public static function delete_field( $field_id ) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'bcek_fields';
        return $wpdb->delete( $table_name, array( 'field_id' => $field_id ), array( '%d' ) ) !== false;
    }

    /**
     * Atualiza a ordem de um campo.
     * @param int $field_id ID do campo.
     * @param int $order Nova posição de ordem.
     * @return bool|int False em erro, número de linhas atualizadas em sucesso.
     */
    public static function update_field_order($field_id, $order) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'bcek_fields';
        return $wpdb->update(
            $table_name,
            array('field_order' => intval($order)),
            array('field_id' => intval($field_id))
        );
    }
}