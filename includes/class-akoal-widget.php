<?php

class Akoal_Quotes_Widget extends WP_Widget
{

    public function __construct()
    {
        parent::__construct(
            'akoal_quotes_widget',
            'أقوال الآباء (Akoal)',
            array('description' => 'عرض قول عشوائي أو لأب معين من أقوال الآباء')
        );
    }

    public function widget($args, $instance)
    {
        echo $args['before_widget'];

        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }

        $quote = Akoal_DB::get_random_quote();

        if ($quote) {
            $img_url = AKOAL_PLUGIN_URL . 'assets/img/' . $quote->image_url;
            // SEO: Father Link
            $father_slug = str_replace(' ', '-', $quote->father_name);
            $father_link = home_url('/father/' . urlencode($father_slug) . '/');
            ?>
            <div class="akoal-widget-content">
                <div class="akoal-widget-quote">
                    "<?php echo esc_html(wp_trim_words($quote->quote_text, 25, '...')); ?>"
                </div>
                <div class="akoal-widget-author">
                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($quote->father_name); ?>">
                    <a href="<?php echo esc_url($father_link); ?>" style="text-decoration:none; color:inherit;">
                        <?php echo esc_html($quote->father_name); ?>
                    </a>
                </div>
            </div>
            <?php
        } else {
            echo '<p>لا توجد أقوال حالياً.</p>';
        }

        echo $args['after_widget'];
    }

    public function form($instance)
    {
        $title = !empty($instance['title']) ? $instance['title'] : 'حكمة اليوم';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">العنوان:</label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text"
                value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        return $instance;
    }
}
