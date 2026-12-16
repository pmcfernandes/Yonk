<?php

    if (!defined('ABSPATH')) {
        exit;
    }

    if (is_active_sidebar('page')):
        dynamic_sidebar('page');
    else:
?>
	<div class="no-widgets">
		<p><?php _e('This is a widget ready area. Add some and they will appear here.', 'yonktheme'); ?></p>
	</div>
<?php 
	endif; 
?>
