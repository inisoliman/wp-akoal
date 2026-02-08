<?php

class Akoal_Shortcode
{

    public function __construct()
    {
        add_shortcode('fathers_quotes', array($this, 'render_shortcode'));
        add_action('wp_ajax_get_father_quotes', array($this, 'ajax_get_quotes'));
        add_action('wp_ajax_nopriv_get_father_quotes', array($this, 'ajax_get_quotes'));
    }

    /**
     * Render the shortcode
     */
    public function render_shortcode($atts)
    {
        // SEO: Check if we are on a single father page
        $father_name_query = get_query_var('father_name');

        if (!empty($father_name_query)) {
            $father_name = urldecode($father_name_query);
            // Replace dashes back to spaces if needed (simplified)
            $father_name = str_replace('-', ' ', $father_name);
            return $this->render_single_father($father_name);
        }

        return $this->render_grid();
    }

    /**
     * Render the Fathers Grid
     */
    private function render_grid()
    {
        ob_start();
        ?>
        <div class="akoal-container">
            <div id="akoal-fathers-grid" class="akoal-grid">
                <?php
                $fathers = Akoal_DB::get_fathers();
                foreach ($fathers as $father) {
                    $img_url = AKOAL_PLUGIN_URL . 'assets/img/' . $father->image_url;
                    // SEO: Create SEO friendly URL
                    $father_slug = str_replace(' ', '-', $father->father_name);
                    $father_link = home_url('/father/' . urlencode($father_slug) . '/');
                    ?>
                    <a href="<?php echo esc_url($father_link); ?>" class="akoal-father-card-link"
                        onclick="akoalOpenFather(event, '<?php echo esc_js($father->father_name); ?>', '<?php echo esc_url($img_url); ?>', '<?php echo esc_url($father_link); ?>')">
                        <div class="akoal-father-card">
                            <div class="akoal-card-inner">
                                <div class="akoal-card-front">
                                    <img src="<?php echo esc_url($img_url); ?>"
                                        alt="<?php echo esc_attr($father->father_name); ?>">
                                    <h3><?php echo esc_html($father->father_name); ?></h3>
                                    <span class="quote-count"><?php echo esc_html($father->quote_count); ?> أقوال</span>
                                </div>
                            </div>
                        </div>
                    </a>
                    <?php
                }
                ?>
            </div>

            <!-- Modal for Quotes -->
            <div id="akoal-modal" class="akoal-modal">
                <div class="akoal-modal-content">
                    <span class="akoal-close" onclick="akoalCloseModal()">&times;</span>
                    <div class="akoal-modal-header">
                        <img id="akoal-modal-img" src="" alt="">
                        <h2 id="akoal-modal-title"></h2>
                    </div>
                    <div id="akoal-quotes-list" class="akoal-quotes-list">
                        <div class="akoal-loader">Loading...</div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Render Single Father Page (SEO View / Direct Link)
     */
    private function render_single_father($father_name)
    {
        $quotes = Akoal_DB::get_quotes_by_father($father_name);
        // Get father image from first quote or DB lookup (simplified here)
        $img_url = '';
        if (!empty($quotes)) {
            $img_url = AKOAL_PLUGIN_URL . 'assets/img/' . $quotes[0]->image_url;
        }

        ob_start();
        ?>
        <div class="akoal-container akoal-single-page">
            <a href="<?php echo esc_url(home_url('/fathers-quotes/')); ?>" class="akoal-back-btn">&larr; العودة للأباء</a>
            <div class="akoal-modal-header">
                <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($father_name); ?>">
                <h2><?php echo esc_html($father_name); ?></h2>
            </div>
            <div class="akoal-quotes-list is-static">
                <?php $this->render_quotes_list($quotes, $father_name, $img_url); ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Helper to render the list of quotes
     */
    private function render_quotes_list($quotes, $father_name, $img_url)
    {
        if (empty($quotes)) {
            echo '<p>لا توجد أقوال لهذا الأب.</p>';
            return;
        }

        $site_name = get_bloginfo('name');
        $site_url = home_url();

        foreach ($quotes as $quote) {
            ?>
            <div class="akoal-quote-item">
                <p class="akoal-quote-text">"<?php echo nl2br(esc_html($quote->quote_text)); ?>"</p>
                <div class="akoal-quote-actions">
                    <button class="akoal-btn akoal-btn-copy" data-quote="<?php echo esc_attr($quote->quote_text); ?>"
                        data-author="<?php echo esc_attr($father_name); ?>" data-link="<?php echo esc_url($site_url); ?>"
                        onclick="akoalCopyQuote(this)">
                        📋 نسخ
                    </button>
                    <button class="akoal-btn akoal-btn-img" data-quote="<?php echo esc_attr($quote->quote_text); ?>"
                        data-author="<?php echo esc_attr($father_name); ?>" data-img="<?php echo esc_url($img_url); ?>"
                        data-site="<?php echo esc_attr($site_name); ?>" onclick="akoalGenerateImage(this)">
                        🖼️ تحميل صورة
                    </button>
                </div>
            </div>
            <?php
        }
    }

    /**
     * AJAX handler to get quotes
     */
    public function ajax_get_quotes()
    {
        if (!isset($_POST['father_name'])) {
            wp_send_json_error('Missing father name');
        }

        $father_name = sanitize_text_field($_POST['father_name']);
        $quotes = Akoal_DB::get_quotes_by_father($father_name);

        // Get image for buttons
        $img_url = '';
        if (!empty($quotes)) {
            $img_url = AKOAL_PLUGIN_URL . 'assets/img/' . $quotes[0]->image_url;
        }

        ob_start();
        $this->render_quotes_list($quotes, $father_name, $img_url);
        $html = ob_get_clean();

        wp_send_json_success(array('html' => $html));
    }
}

new Akoal_Shortcode();
