<?php
/**
 * Plugin Name:     Flickr Widget
 * Plugin URI:      https://gitlab.com/carboncoop/wp-flickr-widget
 * Description:     Modified Swift Framework Flickr photos widget
 * Author:          Swift Framework / Anna Sidwell
 * Version:         0.1.0
 * GitLab Plugin URI: carboncoop/wp-flickr-widget
 */

class flickr_widget extends WP_Widget {

	function __construct() {
		parent::__construct(
			'flickr-widget',
			'Flickr Widget',
			[
				'classname' => 'flickr-widget',
				'description' => 'Show off your favorite Flickr photos'
			]);
	}

	function form($instance) {

		$instance = wp_parse_args( (array) $instance, array('title' => 'Flickr Photos', 'number' => 6, 'flickr_api' => '', 'flickr_id' => '') );
		$title = esc_attr($instance['title']);
		$flickr_api = $instance['flickr_api'];
		$flickr_id = $instance['flickr_id'];
		$number = absint($instance['number']);

		$id_getter_url = "http://idgettr.com";

?>
	<p>
		<label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title', 'swift-framework-admin');?>:</label>
		<input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo $title; ?>" />
	</p>

	<p>
		<label for="<?php echo $this->get_field_id('flickr_id'); ?>"><?php _e('Flickr ID', 'swift-framework-admin');?>:</label>
		<input class="widefat" id="<?php echo $this->get_field_id('flickr_id'); ?>" name="<?php echo $this->get_field_name('flickr_id'); ?>" type="text" value="<?php echo $flickr_id; ?>" />
		<small>Don't know your ID? Head on over to <a href="<?php echo $id_getter_url; ?>">idgettr</a> to find it.</small>
	</p>

	<p>
		<label for="<?php echo $this->get_field_id('number'); ?>"><?php _e('Number of Photos', 'swift-framework-admin');?>:</label>
		<input class="widefat" id="<?php echo $this->get_field_id('number'); ?>" name="<?php echo $this->get_field_name('number'); ?>" type="text" value="<?php echo $number; ?>" />
	</p>

<?php
	}

	function update($new_instance, $old_instance) {

		$instance = $old_instance;

		$instance['title'] = strip_tags($new_instance['title']);
		$instance['flickr_api']=$new_instance['flickr_api'];
		$instance['flickr_id']=$new_instance['flickr_id'];
		$instance['number']=$new_instance['number'];

		return $instance;
	}

	function widget($args, $instance) {

		extract($args);

		$title = apply_filters('widget_title', $instance['title']);
		$flickrid = $instance['flickr_id'];
		$count = (int) $instance['number'];
		$widget_id = "flickr-". rand();

		if ( $title ) {
			echo $before_title . $title . $after_title;
		}

		echo $before_widget;

		?>

		<ul id="<?php echo $widget_id; ?>" class="flickr_images clearfix"></ul>

		<script>
		jQuery(document).ready(function($) {
			var count = <?= $count ?>;
			var url = "//api.flickr.com/services/feeds/photos_public.gne?ids=<?= $flickrid ?>&lang=en-us&format=json&jsoncallback=?";

			$.getJSON(url, function(data) {
				$.each(data.items, function(index, item) {
					// Scale down
					var src = item.media.m.replace('_m.jpg', '_s.jpg');

					$('<img class="flickr">')
						.attr("src", src)
						.attr('alt', item.title)
						.attr('width', 81)
						.attr('height', 81)
						.appendTo('#<?php echo $widget_id; ?>')
						.wrap("<li><a href='" + item.link + "' class='flickr-img-link' target='_blank'></a></li>");

					return index+1<count;
				});
			});
		});
		</script>

		<?php

		echo $after_widget;
	}

}

/* Low priority means we override the Dante theme's built in version */
add_action( 'widgets_init', 'load_flickr_widget', 100 );

function load_flickr_widget() {
	register_widget('flickr_widget');
}

?>
