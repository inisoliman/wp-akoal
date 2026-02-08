<?php
/**
 * Template for displaying a single father's quotes
 */

get_header();

?>
<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <?php
        // This will trigger the render_single_father logic in the shortcode class
        // because the 'father_name' query var is set.
        echo do_shortcode('[fathers_quotes]');
        ?>
    </main>
</div>
<?php

get_footer();
