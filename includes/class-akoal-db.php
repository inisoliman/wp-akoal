<?php

class Akoal_DB
{

    /**
     * Get table name with prefix
     */
    public static function get_table_name()
    {
        global $wpdb;
        return $wpdb->prefix . AKOAL_DB_TABLE;
    }

    /**
     * Run on plugin activation
     */
    public static function on_activation()
    {
        self::create_table();
        self::import_data();
    }

    /**
     * Create database table
     */
    private static function create_table()
    {
        global $wpdb;
        $table_name = self::get_table_name();
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            father_name varchar(255) NOT NULL,
            quote_text text NOT NULL,
            image_url varchar(255) NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    /**
     * Import data from JSON file
     */
    private static function import_data()
    {
        global $wpdb;
        $table_name = self::get_table_name();

        // Check if table is empty
        $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        if ($count > 0) {
            return; // Data already exists
        }

        $json_file = AKOAL_PLUGIN_DIR . 'data/quotes_data.json';
        if (!file_exists($json_file)) {
            error_log('Akoal Plugin: JSON data file not found.');
            return;
        }

        $json_data = file_get_contents($json_file);
        $quotes = json_decode($json_data, true);

        if (!is_array($quotes)) {
            error_log('Akoal Plugin: Invalid JSON data.');
            return;
        }

        foreach ($quotes as $quote) {
            // Clean Image URL (remove android prefix)
            $image_file = basename($quote['img']);

            $wpdb->insert(
                $table_name,
                array(
                    'father_name' => sanitize_text_field($quote['title']),
                    'quote_text' => sanitize_textarea_field($quote['quote']),
                    'image_url' => sanitize_text_field($image_file)
                )
            );
        }
    }

    /**
     * Get all unique fathers with their images
     */
    public static function get_fathers()
    {
        global $wpdb;
        $table_name = self::get_table_name();
        // Group by father_name to get one entry per father
        return $wpdb->get_results("SELECT father_name, image_url, COUNT(*) as quote_count FROM $table_name GROUP BY father_name");
    }

    /**
     * Get quotes by father name
     */
    public static function get_quotes_by_father($father_name)
    {
        global $wpdb;
        $table_name = self::get_table_name();
        return $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_name WHERE father_name = %s", $father_name));
    }

    /**
     * Get a random quote
     */
    public static function get_random_quote()
    {
        global $wpdb;
        $table_name = self::get_table_name();
        return $wpdb->get_row("SELECT * FROM $table_name ORDER BY RAND() LIMIT 1");
    }
}
