<?php
/**
 * Widgets that list records edited in the admin: people, research, projects, publications,
 * events, news, achievements, best graduating students, alumni, opportunities, collections.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

class TL_People_Widget extends TL_Listing_Widget {
	public function get_name() {
		return 'tl-people';
	}
	public function get_title() {
		return __( 'People directory', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-person';
	}
	protected function type() {
		return 'tl_person';
	}
	protected function defaults() {
		return array( 'eyebrow' => '', 'title' => __( 'Lecturers', 'tasued-lis' ), 'count' => 8, 'cols' => '4', 'link_text' => __( 'All lecturers and staff', 'tasued-lis' ) );
	}
	protected function source_controls() {
		$this->multi( 'groups', __( 'Groups to show', 'tasued-lis' ), $this->term_choices( 'tl_group' ), array( 'lecturers' ), array( 'description' => __( 'Leave empty to show everyone.', 'tasued-lis' ) ) );
		$this->multi( 'areas', __( 'Only these research areas', 'tasued-lis' ), $this->term_choices( 'tl_area' ) );
		$this->toggle( 'supervisors', __( 'Only postgraduate supervisors', 'tasued-lis' ), '' );
		$this->toggle( 'featured', __( 'Only people marked "Feature in spotlights"', 'tasued-lis' ), '' );
		$this->select( 'style', __( 'Card style', 'tasued-lis' ), array( 'card' => __( 'Photo card', 'tasued-lis' ), 'compact' => __( 'Compact row', 'tasued-lis' ) ), 'card' );
	}
	protected function query_args( $s ) {
		$args = array( 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ), 'tax_query' => array_merge( $this->tax_query( 'tl_group', $s['groups'] ), $this->tax_query( 'tl_area', $s['areas'] ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$meta = array();
		if ( 'yes' === $s['supervisors'] ) {
			$meta[] = array( 'key' => '_tl_supervises', 'value' => '1' );
		}
		if ( 'yes' === $s['featured'] ) {
			$meta[] = array( 'key' => '_tl_featured', 'value' => '1' );
		}
		if ( $meta ) {
			$args['meta_query'] = $meta; // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		return $args;
	}
	protected function filters( $s ) {
		$f = array( 'area' => array( __( 'All research areas', 'tasued-lis' ), tl_term_options( 'tl_area' ) ) );
		if ( count( (array) $s['groups'] ) !== 1 ) {
			$f = array( 'group' => array( __( 'Everyone', 'tasued-lis' ), tl_term_options( 'tl_group' ) ) ) + $f;
		}
		$f['supervises'] = array( __( 'Supervision', 'tasued-lis' ), array( 'yes' => __( 'Supervises postgraduate research', 'tasued-lis' ), 'no' => __( 'Other staff', 'tasued-lis' ) ) );
		return $f;
	}
	protected function search_label() {
		return __( 'Search by name, role or research interest', 'tasued-lis' );
	}
	protected function grid_class( $s ) {
		return 'compact' === $s['style'] ? 'tl-grid--compact' : '';
	}
	protected function card( $post, $s ) {
		return tl_card_person( $post, $s['style'] );
	}
}

class TL_Research_Widget extends TL_Listing_Widget {
	public function get_name() {
		return 'tl-research';
	}
	public function get_title() {
		return __( 'Research showcase', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-library-open';
	}
	protected function type() {
		return 'tl_research';
	}
	protected function defaults() {
		return array( 'eyebrow' => '', 'title' => __( 'Student and postgraduate research', 'tasued-lis' ), 'count' => 6, 'link_text' => __( 'Browse all research', 'tasued-lis' ) );
	}
	protected function source_controls() {
		$this->multi( 'types', __( 'Types', 'tasued-lis' ), array( 'Undergraduate project' => __( 'Undergraduate projects', 'tasued-lis' ), "Master's dissertation" => __( "Master's dissertations", 'tasued-lis' ), 'PhD thesis' => __( 'PhD theses', 'tasued-lis' ) ) );
		$this->multi( 'areas', __( 'Only these research areas', 'tasued-lis' ), $this->term_choices( 'tl_area' ) );
	}
	protected function query_args( $s ) {
		$args = array( 'meta_key' => '_tl_year', 'orderby' => array( 'meta_value' => 'DESC', 'date' => 'DESC' ), 'tax_query' => $this->tax_query( 'tl_area', $s['areas'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( ! empty( $s['types'] ) ) {
			$args['meta_query'] = array( array( 'key' => '_tl_research_type', 'value' => (array) $s['types'], 'compare' => 'IN' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		return $args;
	}
	protected function filters( $s ) {
		return array(
			'level' => array( __( 'All levels', 'tasued-lis' ), array( 'Undergraduate project' => __( 'Undergraduate', 'tasued-lis' ), "Master's dissertation" => __( "Master's", 'tasued-lis' ), 'PhD thesis' => 'PhD' ) ),
			'year'  => array( __( 'Any year', 'tasued-lis' ), tl_meta_options( 'tl_research', 'year' ) ),
			'area'  => array( __( 'All research areas', 'tasued-lis' ), tl_term_options( 'tl_area' ) ),
		);
	}
	protected function search_label() {
		return __( 'Search titles, researchers, supervisors, keywords', 'tasued-lis' );
	}
	protected function card( $post, $s ) {
		return tl_card_research( $post );
	}
}

class TL_Projects_Widget extends TL_Listing_Widget {
	public function get_name() {
		return 'tl-projects';
	}
	public function get_title() {
		return __( 'Departmental projects', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-gallery-grid';
	}
	protected function type() {
		return 'tl_project';
	}
	protected function defaults() {
		return array( 'eyebrow' => '', 'title' => __( 'Departmental projects', 'tasued-lis' ), 'count' => 4, 'link_text' => __( 'All projects', 'tasued-lis' ) );
	}
	protected function source_controls() {
		$this->multi( 'status', __( 'Status', 'tasued-lis' ), array( 'Ongoing' => __( 'Ongoing', 'tasued-lis' ), 'Completed' => __( 'Completed', 'tasued-lis' ), 'Planned' => __( 'Planned', 'tasued-lis' ) ) );
		$this->toggle( 'featured_first', __( 'First project large', 'tasued-lis' ), 'yes' );
		$this->toggle( 'featured', __( 'Only projects marked "Feature on the home page"', 'tasued-lis' ), '' );
	}
	protected function query_args( $s ) {
		$meta = array();
		if ( ! empty( $s['status'] ) ) {
			$meta[] = array( 'key' => '_tl_status', 'value' => (array) $s['status'], 'compare' => 'IN' );
		}
		if ( 'yes' === $s['featured'] ) {
			$meta[] = array( 'key' => '_tl_featured', 'value' => '1' );
		}
		return array( 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'meta_query' => $meta ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	protected function filters( $s ) {
		return array(
			'status' => array( __( 'Any status', 'tasued-lis' ), tl_meta_options( 'tl_project', 'status', false ) ),
			'area'   => array( __( 'All research areas', 'tasued-lis' ), tl_term_options( 'tl_area' ) ),
		);
	}
	protected function grid_class( $s ) {
		return 'yes' === $s['featured_first'] ? 'tl-grid--lead' : '';
	}
	protected function card( $post, $s, $i = 0 ) {
		return tl_card_project( $post, 'yes' === $s['featured_first'] && 0 === $i );
	}
}

class TL_Publications_Widget extends TL_Listing_Widget {
	public function get_name() {
		return 'tl-publications';
	}
	public function get_title() {
		return __( 'Publications', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-document-file';
	}
	protected function type() {
		return 'tl_publication';
	}
	protected function defaults() {
		return array( 'eyebrow' => '', 'title' => __( 'Recent publications', 'tasued-lis' ), 'count' => 6, 'cols' => '2', 'link_text' => __( 'All publications', 'tasued-lis' ) );
	}
	protected function source_controls() {
		$this->multi( 'areas', __( 'Only these research areas', 'tasued-lis' ), $this->term_choices( 'tl_area' ) );
	}
	protected function query_args( $s ) {
		return array( 'meta_key' => '_tl_year', 'orderby' => array( 'meta_value' => 'DESC', 'date' => 'DESC' ), 'tax_query' => $this->tax_query( 'tl_area', $s['areas'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	protected function filters( $s ) {
		return array(
			'type' => array( __( 'All types', 'tasued-lis' ), tl_meta_options( 'tl_publication', 'pub_type', false ) ),
			'year' => array( __( 'Any year', 'tasued-lis' ), tl_meta_options( 'tl_publication', 'year' ) ),
			'area' => array( __( 'All research areas', 'tasued-lis' ), tl_term_options( 'tl_area' ) ),
		);
	}
	protected function search_label() {
		return __( 'Search titles and authors', 'tasued-lis' );
	}
	protected function card( $post, $s ) {
		return tl_card_publication( $post );
	}
}

class TL_Events_Widget extends TL_Listing_Widget {
	public function get_name() {
		return 'tl-events';
	}
	public function get_title() {
		return __( 'Events', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-calendar';
	}
	protected function type() {
		return 'tl_event';
	}
	protected function defaults() {
		return array( 'eyebrow' => '', 'title' => __( 'Upcoming events', 'tasued-lis' ), 'count' => 3, 'cols' => '1', 'link_text' => __( 'All events', 'tasued-lis' ) );
	}
	protected function source_controls() {
		$this->select( 'when', __( 'Which events', 'tasued-lis' ), array( 'upcoming' => __( 'Upcoming', 'tasued-lis' ), 'past' => __( 'Past', 'tasued-lis' ), 'all' => __( 'All', 'tasued-lis' ) ), 'upcoming' );
		$this->toggle( 'fallback', __( 'Show the latest past events when nothing is coming up', 'tasued-lis' ), 'yes' );
		$this->multi( 'types', __( 'Event types', 'tasued-lis' ), $this->term_choices( 'tl_event_type' ) );
		$this->select( 'style', __( 'Layout', 'tasued-lis' ), array( 'row' => __( 'Date list', 'tasued-lis' ), 'card' => __( 'Cards', 'tasued-lis' ) ), 'row' );
	}
	protected function query_args( $s ) {
		$args              = tl_events_args( $s['when'], (int) $s['count'] );
		$args['tax_query'] = $this->tax_query( 'tl_event_type', $s['types'] ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( 'upcoming' === $s['when'] && 'yes' === $s['fallback'] ) {
			$check = new WP_Query( array_merge( $args, array( 'post_type' => 'tl_event', 'posts_per_page' => 1, 'fields' => 'ids', 'no_found_rows' => true ) ) );
			if ( ! $check->have_posts() ) {
				$args = array_merge( tl_events_args( 'past', (int) $s['count'] ), array( 'tax_query' => $args['tax_query'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			}
		}
		return $args;
	}
	protected function filters( $s ) {
		return array(
			'type' => array( __( 'All event types', 'tasued-lis' ), tl_term_options( 'tl_event_type' ) ),
			'when' => array( __( 'Upcoming and past', 'tasued-lis' ), array( 'upcoming' => __( 'Upcoming', 'tasued-lis' ), 'past' => __( 'Past', 'tasued-lis' ) ) ),
		);
	}
	protected function grid_class( $s ) {
		return 'tl-grid--events-' . $s['style'];
	}
	protected function card( $post, $s ) {
		return tl_card_event( $post, $s['style'] );
	}
}

class TL_News_Widget extends TL_Listing_Widget {
	public function get_name() {
		return 'tl-news';
	}
	public function get_title() {
		return __( 'News and stories', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-post-list';
	}
	protected function type() {
		return 'post';
	}
	protected function admin_hint() {
		return __( 'Stories come from Posts in the WordPress admin. Pick a category for each story so it appears in the right sections.', 'tasued-lis' );
	}
	protected function defaults() {
		return array( 'eyebrow' => '', 'title' => __( 'Latest news', 'tasued-lis' ), 'count' => 4, 'link_text' => __( 'All news', 'tasued-lis' ) );
	}
	protected function source_controls() {
		$this->multi( 'cats', __( 'Categories', 'tasued-lis' ), $this->term_choices( 'category' ), array(), array( 'description' => __( 'Leave empty for all stories.', 'tasued-lis' ) ) );
		$this->multi( 'areas', __( 'Only these research areas', 'tasued-lis' ), $this->term_choices( 'tl_area' ) );
		$this->select( 'layout', __( 'Layout', 'tasued-lis' ), array( 'feature' => __( 'Lead story + list', 'tasued-lis' ), 'grid' => __( 'Card grid', 'tasued-lis' ), 'list' => __( 'Headlines only', 'tasued-lis' ) ), 'feature' );
		$this->field( 'offset', __( 'Skip the newest', 'tasued-lis' ), 0, 'number', array( 'min' => 0, 'max' => 20 ) );
	}
	protected function query_args( $s ) {
		return array( 'offset' => (int) $s['offset'], 'tax_query' => array_merge( $this->tax_query( 'category', $s['cats'] ), $this->tax_query( 'tl_area', $s['areas'] ) ), 'ignore_sticky_posts' => false ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	protected function filters( $s ) {
		return array(
			'cat'  => array( __( 'All categories', 'tasued-lis' ), tl_term_options( 'category' ) ),
			'year' => array( __( 'Any year', 'tasued-lis' ), array_combine( range( (int) gmdate( 'Y' ), (int) gmdate( 'Y' ) - 6 ), range( (int) gmdate( 'Y' ), (int) gmdate( 'Y' ) - 6 ) ) ),
		);
	}
	protected function search_label() {
		return __( 'Search stories', 'tasued-lis' );
	}
	protected function grid_class( $s ) {
		return 'tl-grid--news-' . $s['layout'];
	}
	protected function card( $post, $s, $i = 0 ) {
		if ( 'feature' === $s['layout'] ) {
			return 0 === $i ? tl_card_news( $post, 'feature' ) : tl_card_news( $post, 'list' );
		}
		return tl_card_news( $post, 'list' === $s['layout'] ? 'list' : 'card' );
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		if ( 'feature' !== $s['layout'] ) {
			parent::render();
			return;
		}
		// Lead story beside a list of headlines.
		$q = new WP_Query( array_merge( array( 'post_type' => 'post', 'posts_per_page' => max( 2, (int) $s['count'] ), 'no_found_rows' => true, 'post_status' => 'publish' ), $this->query_args( $s ) ) );
		$this->open_section( $s, 'tl-listing tl-listing--news' );
		$this->heading( $s );
		if ( ! $q->have_posts() ) {
			echo tl_empty( $s['empty_text'] ); // phpcs:ignore WordPress.Security.EscapeOutput
			$this->editor_note( $this->admin_hint() );
			$this->close_section();
			return;
		}
		$posts = $q->posts;
		$lead  = array_shift( $posts );
		echo '<div class="tl-newsfeature">' . tl_card_news( $lead, 'feature' ) . '<div class="tl-newsfeature__list">'; // phpcs:ignore WordPress.Security.EscapeOutput
		foreach ( $posts as $p ) {
			echo tl_card_news( $p, 'list' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div></div>';
		$this->close_section();
	}
}

class TL_Achievements_Widget extends TL_Listing_Widget {
	public function get_name() {
		return 'tl-achievements';
	}
	public function get_title() {
		return __( 'Achievements', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-star';
	}
	protected function type() {
		return 'tl_achievement';
	}
	protected function defaults() {
		return array( 'eyebrow' => '', 'title' => __( 'Achievements', 'tasued-lis' ), 'count' => 3, 'link_text' => __( 'All achievements', 'tasued-lis' ) );
	}
	protected function source_controls() {
		$this->multi( 'who', __( 'Achieved by', 'tasued-lis' ), array( 'Student' => __( 'Students', 'tasued-lis' ), 'Lecturer' => __( 'Lecturers', 'tasued-lis' ), 'Alumnus' => __( 'Alumni', 'tasued-lis' ), 'Department' => __( 'The department', 'tasued-lis' ) ) );
		$this->multi( 'types', __( 'Types', 'tasued-lis' ), $this->term_choices( 'tl_award_type' ) );
	}
	protected function query_args( $s ) {
		$args = array( 'meta_key' => '_tl_date', 'orderby' => array( 'meta_value' => 'DESC', 'date' => 'DESC' ), 'tax_query' => $this->tax_query( 'tl_award_type', $s['types'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( ! empty( $s['who'] ) ) {
			$args['meta_query'] = array( array( 'key' => '_tl_who', 'value' => (array) $s['who'], 'compare' => 'IN' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		return $args;
	}
	protected function filters( $s ) {
		return array(
			'type' => array( __( 'All types', 'tasued-lis' ), tl_term_options( 'tl_award_type' ) ),
			'who'  => array( __( 'Everyone', 'tasued-lis' ), array( 'student' => __( 'Students', 'tasued-lis' ), 'lecturer' => __( 'Lecturers', 'tasued-lis' ), 'alumnus' => __( 'Alumni', 'tasued-lis' ), 'department' => __( 'Department', 'tasued-lis' ) ) ),
		);
	}
	protected function card( $post, $s ) {
		return tl_card_achievement( $post );
	}
}

class TL_Graduates_Widget extends TL_Listing_Widget {
	public function get_name() {
		return 'tl-graduates';
	}
	public function get_title() {
		return __( 'Best graduating students', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-rating';
	}
	protected function type() {
		return 'tl_graduate';
	}
	protected function defaults() {
		return array( 'eyebrow' => '', 'title' => __( 'Best graduating students', 'tasued-lis' ), 'count' => 4, 'cols' => '4', 'link_text' => __( 'See every year', 'tasued-lis' ) );
	}
	protected function query_args( $s ) {
		return array( 'meta_key' => '_tl_year', 'orderby' => 'meta_value', 'order' => 'DESC' ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	protected function filters( $s ) {
		return array( 'year' => array( __( 'Every year', 'tasued-lis' ), tl_meta_options( 'tl_graduate', 'year' ) ) );
	}
	protected function card( $post, $s ) {
		return tl_card_graduate( $post );
	}
}

class TL_Alumni_Widget extends TL_Listing_Widget {
	public function get_name() {
		return 'tl-alumni';
	}
	public function get_title() {
		return __( 'Alumni stories', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-testimonial';
	}
	protected function type() {
		return 'tl_alumni';
	}
	protected function defaults() {
		return array( 'eyebrow' => '', 'title' => __( 'Alumni stories', 'tasued-lis' ), 'count' => 3, 'link_text' => __( 'More alumni stories', 'tasued-lis' ) );
	}
	protected function filters( $s ) {
		return array( 'sector' => array( __( 'All sectors', 'tasued-lis' ), tl_meta_options( 'tl_alumni', 'sector', false ) ) );
	}
	protected function card( $post, $s ) {
		return tl_card_alumni( $post );
	}
}

class TL_Opportunities_Widget extends TL_Listing_Widget {
	public function get_name() {
		return 'tl-opportunities';
	}
	public function get_title() {
		return __( 'Opportunities', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-alert';
	}
	protected function type() {
		return 'tl_opportunity';
	}
	protected function defaults() {
		return array( 'eyebrow' => '', 'title' => __( 'Opportunities', 'tasued-lis' ), 'count' => 6, 'link_text' => __( 'All opportunities', 'tasued-lis' ) );
	}
	protected function source_controls() {
		$this->multi( 'types', __( 'Types', 'tasued-lis' ), $this->term_choices( 'tl_opp_type' ) );
		$this->toggle( 'hide_closed', __( 'Hide closed opportunities', 'tasued-lis' ), 'yes' );
	}
	protected function query_args( $s ) {
		$args = array( 'tax_query' => $this->tax_query( 'tl_opp_type', $s['types'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( 'yes' === $s['hide_closed'] ) {
			$args['meta_query'] = array( 'relation' => 'OR', array( 'key' => '_tl_deadline', 'compare' => 'NOT EXISTS' ), array( 'key' => '_tl_deadline', 'value' => '' ), array( 'key' => '_tl_deadline', 'value' => wp_date( 'Y-m-d' ), 'compare' => '>=', 'type' => 'DATE' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		return $args;
	}
	protected function filters( $s ) {
		return array(
			'type'  => array( __( 'All types', 'tasued-lis' ), tl_term_options( 'tl_opp_type' ) ),
			'state' => array( __( 'Any status', 'tasued-lis' ), array( 'open' => __( 'Open', 'tasued-lis' ), 'soon' => __( 'Closing soon', 'tasued-lis' ), 'closed' => __( 'Closed', 'tasued-lis' ) ) ),
		);
	}
	protected function card( $post, $s ) {
		return tl_card_opportunity( $post );
	}
}

class TL_Collections_Widget extends TL_Listing_Widget {
	public function get_name() {
		return 'tl-collections';
	}
	public function get_title() {
		return __( 'Digital collections', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-photo-library';
	}
	protected function type() {
		return 'tl_collection';
	}
	protected function defaults() {
		return array( 'eyebrow' => '', 'title' => __( 'From the digital collections', 'tasued-lis' ), 'count' => 8, 'cols' => '4', 'link_text' => __( 'Explore the collections', 'tasued-lis' ) );
	}
	protected function source_controls() {
		$this->multi( 'sets', __( 'Collections', 'tasued-lis' ), $this->term_choices( 'tl_collection_set' ) );
	}
	protected function query_args( $s ) {
		return array( 'tax_query' => $this->tax_query( 'tl_collection_set', $s['sets'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	protected function filters( $s ) {
		return array(
			'set'  => array( __( 'All collections', 'tasued-lis' ), tl_term_options( 'tl_collection_set' ) ),
			'kind' => array( __( 'All item types', 'tasued-lis' ), tl_meta_options( 'tl_collection', 'item_type', false ) ),
		);
	}
	protected function search_label() {
		return __( 'Search titles, people, places', 'tasued-lis' );
	}
	protected function card( $post, $s ) {
		return tl_card_collection( $post );
	}
}
