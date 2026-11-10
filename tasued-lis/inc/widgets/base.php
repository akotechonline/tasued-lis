<?php
/**
 * Shared base classes for the TASUED LIS Elementor widgets.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

abstract class TL_Widget_Base extends \Elementor\Widget_Base {

	public function get_categories() {
		return array( 'tasued-lis' );
	}

	public function get_keywords() {
		return array( 'tasued', 'lis', 'department' );
	}

	public function get_style_depends() {
		return array( 'tl-theme' );
	}

	/**
	 * Output is cached by the page; nothing in these widgets needs per-request refresh in the editor.
	 */
	protected function is_dynamic_content(): bool {
		return true;
	}

	protected function media( $file ) {
		return tl_media( $file );
	}

	protected function link( $slug ) {
		return array( 'url' => 0 === strpos( $slug, 'http' ) || 0 === strpos( $slug, '#' ) || 0 === strpos( $slug, 'mailto:' ) ? $slug : tl_page_url( $slug ), 'is_external' => '', 'nofollow' => '' );
	}

	protected function field( $id, $label, $default = '', $type = 'text', $extra = array() ) {
		$types = array(
			'text'     => Controls_Manager::TEXT,
			'textarea' => Controls_Manager::TEXTAREA,
			'wysiwyg'  => Controls_Manager::WYSIWYG,
			'url'      => Controls_Manager::URL,
			'media'    => Controls_Manager::MEDIA,
			'number'   => Controls_Manager::NUMBER,
		);
		$args  = array(
			'label'       => $label,
			'type'        => $types[ $type ],
			'default'     => $default,
			'label_block' => 'number' !== $type,
		);
		if ( in_array( $type, array( 'text', 'textarea', 'wysiwyg', 'url', 'media' ), true ) ) {
			$args['dynamic'] = array( 'active' => true );
		}
		$this->add_control( $id, array_merge( $args, $extra ) );
	}

	protected function select( $id, $label, $options, $default, $extra = array() ) {
		$this->add_control( $id, array_merge( array( 'label' => $label, 'type' => Controls_Manager::SELECT, 'options' => $options, 'default' => $default ), $extra ) );
	}

	protected function multi( $id, $label, $options, $default = array(), $extra = array() ) {
		$this->add_control( $id, array_merge( array( 'label' => $label, 'type' => Controls_Manager::SELECT2, 'multiple' => true, 'options' => $options, 'default' => $default, 'label_block' => true ), $extra ) );
	}

	protected function toggle( $id, $label, $default = 'yes', $extra = array() ) {
		$this->add_control( $id, array_merge( array( 'label' => $label, 'type' => Controls_Manager::SWITCHER, 'default' => $default, 'return_value' => 'yes' ), $extra ) );
	}

	protected function note( $id, $html ) {
		$this->add_control( $id, array( 'type' => Controls_Manager::RAW_HTML, 'raw' => $html, 'content_classes' => 'elementor-descriptor' ) );
	}

	protected function icon_select( $id, $label, $default ) {
		$this->select( $id, $label, tl_icon_choices(), $default );
	}

	/**
	 * Eyebrow / heading / intro / link controls.
	 */
	protected function add_heading_controls( $defaults = array(), $with_link = false ) {
		$d = wp_parse_args( $defaults, array( 'eyebrow' => '', 'title' => '', 'intro' => '', 'link_text' => '', 'link' => '', 'tag' => 'h2', 'align' => 'left' ) );
		$this->field( 'eyebrow', __( 'Small label above the heading', 'tasued-lis' ), $d['eyebrow'] );
		$this->field( 'title', __( 'Heading', 'tasued-lis' ), $d['title'], 'textarea', array( 'rows' => 2, 'description' => __( 'Wrap words in *stars* to highlight them in gold.', 'tasued-lis' ) ) );
		$this->select( 'title_tag', __( 'Heading level (SEO)', 'tasued-lis' ), array( 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3' ), $d['tag'], array( 'description' => __( 'Use H1 once per page, for the main title.', 'tasued-lis' ) ) );
		$this->field( 'intro', __( 'Intro text', 'tasued-lis' ), $d['intro'], 'textarea' );
		$this->select( 'heading_align', __( 'Heading alignment', 'tasued-lis' ), array( 'left' => __( 'Left', 'tasued-lis' ), 'center' => __( 'Centre', 'tasued-lis' ) ), $d['align'] );
		if ( $with_link ) {
			$this->field( 'link_text', __( 'Link text', 'tasued-lis' ), $d['link_text'] );
			$this->field( 'link_url', __( 'Link', 'tasued-lis' ), $this->link( $d['link'] ), 'url' );
		}
	}

	/**
	 * Style tab: background, width, spacing and anchor.
	 */
	protected function add_layout_controls( $defaults = array() ) {
		$d       = wp_parse_args( $defaults, array( 'bg' => 'default', 'width' => 'wide', 'pt' => 'l', 'pb' => 'l' ) );
		$spacing = array(
			'none' => __( 'None', 'tasued-lis' ),
			'xs'   => __( 'Extra small', 'tasued-lis' ),
			's'    => __( 'Small', 'tasued-lis' ),
			'm'    => __( 'Medium', 'tasued-lis' ),
			'l'    => __( 'Large', 'tasued-lis' ),
			'xl'   => __( 'Extra large', 'tasued-lis' ),
		);
		$this->start_controls_section( 'section_tl_layout', array( 'label' => __( 'Section layout', 'tasued-lis' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->select(
			'tl_bg',
			__( 'Background', 'tasued-lis' ),
			array(
				'default' => __( 'White', 'tasued-lis' ),
				'surface' => __( 'Soft grey', 'tasued-lis' ),
				'tint'    => __( 'Soft purple', 'tasued-lis' ),
				'cream'   => __( 'Warm cream', 'tasued-lis' ),
				'brand'   => __( 'Deep purple', 'tasued-lis' ),
			),
			$d['bg']
		);
		$this->select( 'tl_width', __( 'Content width', 'tasued-lis' ), array( 'wide' => __( 'Wide', 'tasued-lis' ), 'medium' => __( 'Medium', 'tasued-lis' ), 'narrow' => __( 'Narrow (reading)', 'tasued-lis' ), 'flush' => __( 'Fill the column (inside multi-column layouts)', 'tasued-lis' ) ), $d['width'] );
		$this->select( 'tl_pt', __( 'Space above', 'tasued-lis' ), $spacing, $d['pt'] );
		$this->select( 'tl_pb', __( 'Space below', 'tasued-lis' ), $spacing, $d['pb'] );
		$this->field( 'tl_anchor', __( 'Anchor ID (for jump links)', 'tasued-lis' ), '', 'text', array( 'description' => __( 'e.g. "requirements", then link to #requirements.', 'tasued-lis' ) ) );
		$this->end_controls_section();
	}

	protected function pick( $value, $allowed ) {
		return in_array( $value, $allowed, true ) ? $value : $allowed[0];
	}

	protected function open_section( $s, $class = '', $label = '' ) {
		$bg    = $this->pick( isset( $s['tl_bg'] ) ? $s['tl_bg'] : '', array( 'default', 'surface', 'tint', 'cream', 'brand' ) );
		$width = $this->pick( isset( $s['tl_width'] ) ? $s['tl_width'] : '', array( 'wide', 'medium', 'narrow', 'flush' ) );
		$space = array( 'l', 'none', 'xs', 's', 'm', 'xl' );
		$pt    = $this->pick( isset( $s['tl_pt'] ) ? $s['tl_pt'] : '', $space );
		$pb    = $this->pick( isset( $s['tl_pb'] ) ? $s['tl_pb'] : '', $space );
		$id    = ! empty( $s['tl_anchor'] ) ? sanitize_html_class( $s['tl_anchor'] ) : '';
		printf(
			'<section%1$s class="tl-w tl-bg--%2$s tl-pt--%3$s tl-pb--%4$s %5$s"%6$s><div class="tl-container tl-container--%7$s">',
			$id ? ' id="' . esc_attr( $id ) . '"' : '',
			esc_attr( $bg ),
			esc_attr( $pt ),
			esc_attr( $pb ),
			esc_attr( $class ),
			$label ? ' aria-label="' . esc_attr( $label ) . '"' : '',
			esc_attr( $width )
		);
	}

	protected function close_section() {
		echo '</div></section>';
	}

	/**
	 * Heading text with *highlight* markup.
	 */
	protected function title_html( $text ) {
		$text = tl_kses_inline( nl2br( tl_tokens( $text ) ) );
		return preg_replace( '/\*([^*]+)\*/', '<em class="tl-hl">$1</em>', $text );
	}

	protected function heading( $s, $class = '' ) {
		$tag   = $this->pick( isset( $s['title_tag'] ) ? $s['title_tag'] : 'h2', array( 'h2', 'h1', 'h3' ) );
		$link  = ! empty( $s['link_text'] ) && ! empty( $s['link_url']['url'] ) ? '<a class="tl-more"' . tl_link_attrs( $s['link_url'] ) . '>' . esc_html( $s['link_text'] ) . ' ' . tl_icon( 'arrow-right', 16 ) . '</a>' : '';
		$has   = ! empty( $s['eyebrow'] ) || ! empty( $s['title'] ) || ! empty( $s['intro'] );
		if ( ! $has && ! $link ) {
			return;
		}
		$center = isset( $s['heading_align'] ) && 'center' === $s['heading_align'];
		echo '<div class="tl-heading ' . esc_attr( $class ) . ( $center ? ' tl-heading--center' : '' ) . ( $link && ! $center ? ' tl-heading--split' : '' ) . '"><div class="tl-heading__text">';
		if ( ! empty( $s['eyebrow'] ) ) {
			echo '<p class="tl-eyebrow">' . esc_html( tl_tokens( $s['eyebrow'] ) ) . '</p>';
		}
		if ( ! empty( $s['title'] ) ) {
			echo '<' . $tag . ' class="' . ( 'h1' === $tag ? 'tl-display' : ( 'h3' === $tag ? 'tl-h3' : 'tl-h2' ) ) . '">' . $this->title_html( $s['title'] ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		if ( ! empty( $s['intro'] ) ) {
			echo '<p class="tl-lead">' . esc_html( tl_tokens( $s['intro'] ) ) . '</p>';
		}
		echo '</div>' . $link . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	protected function button( $text, $link, $variant = 'primary', $icon = 'arrow-right' ) {
		if ( ! $text || empty( $link['url'] ) ) {
			return '';
		}
		return '<a class="tl-btn tl-btn--' . esc_attr( $variant ) . '"' . tl_link_attrs( $link ) . '>' . esc_html( tl_tokens( $text ) ) . ( $icon ? tl_icon( $icon, 16 ) : '' ) . '</a>';
	}

	protected function repeater( $id, $label, $fields, $default, $title_field ) {
		$repeater = new \Elementor\Repeater();
		foreach ( $fields as $key => $field ) {
			$args = array( 'label' => $field[0], 'type' => $field[1], 'label_block' => true );
			if ( isset( $field[2] ) ) {
				$args = array_merge( $args, $field[2] );
			}
			$repeater->add_control( $key, $args );
		}
		$this->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'default' => $default, 'title_field' => $title_field ) );
	}

	protected function in_editor() {
		return class_exists( '\Elementor\Plugin' ) && ( \Elementor\Plugin::$instance->editor->is_edit_mode() || \Elementor\Plugin::$instance->preview->is_preview_mode() );
	}

	/**
	 * Tip shown only to editors (for example where records are added).
	 */
	protected function editor_note( $text ) {
		if ( $this->in_editor() ) {
			echo '<p class="tl-editor-note">' . tl_icon( 'info', 15 ) . esc_html( $text ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
}

/**
 * Base for widgets that list records (people, research, events…) with optional filters.
 */
abstract class TL_Listing_Widget extends TL_Widget_Base {

	/** Post type shown. */
	abstract protected function type();

	/** Card HTML for one post. */
	abstract protected function card( $post, $s );

	/** Defaults: title, eyebrow, intro, count, cols, link text. */
	protected function defaults() {
		return array();
	}

	/** Extra content controls (sources and filters). */
	protected function source_controls() {}

	/** Query arguments from the settings. */
	protected function query_args( $s ) {
		return array();
	}

	/** Filter bar definition. */
	protected function filters( $s ) {
		return array();
	}

	protected function search_label() {
		return __( 'Search', 'tasued-lis' );
	}

	protected function grid_class( $s ) {
		return '';
	}

	protected function columns() {
		return array( '1' => '1', '2' => '2', '3' => '3', '4' => '4' );
	}

	protected function admin_hint() {
		$obj = get_post_type_object( $this->type() );
		/* translators: %s: content type */
		return $obj ? sprintf( __( 'Items come from %s in the WordPress admin menu. Add or edit them there; this section updates itself.', 'tasued-lis' ), $obj->labels->name ) : '';
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	protected function register_controls() {
		$d = wp_parse_args( $this->defaults(), array( 'eyebrow' => '', 'title' => '', 'intro' => '', 'count' => 6, 'cols' => '3', 'link_text' => '', 'filters' => '', 'order' => '' ) );
		$this->start_controls_section( 'section_heading', array( 'label' => __( 'Heading', 'tasued-lis' ) ) );
		$this->add_heading_controls( array( 'eyebrow' => $d['eyebrow'], 'title' => $d['title'], 'intro' => $d['intro'], 'link_text' => $d['link_text'], 'link' => isset( tl_post_types()[ $this->type() ] ) ? tl_post_types()[ $this->type() ][2] : '' ), true );
		$this->end_controls_section();

		$this->start_controls_section( 'section_items', array( 'label' => __( 'Items', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html( $this->admin_hint() ) . '</p>' );
		$this->source_controls();
		$this->field( 'count', __( 'How many to show', 'tasued-lis' ), $d['count'], 'number', array( 'min' => 1, 'max' => 300, 'description' => __( 'Use a large number (e.g. 200) on directory pages.', 'tasued-lis' ) ) );
		$this->select( 'cols', __( 'Columns on desktop', 'tasued-lis' ), $this->columns(), $d['cols'] );
		$this->toggle( 'show_filters', __( 'Show search and filters', 'tasued-lis' ), $d['filters'] );
		$this->field( 'empty_text', __( 'Message when there is nothing to show', 'tasued-lis' ), __( 'Nothing to show here yet. Check back soon.', 'tasued-lis' ) );
		$this->end_controls_section();
		$this->add_layout_controls();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$count = max( 1, min( 300, (int) $s['count'] ) );
		$q     = new WP_Query(
			array_merge(
				array(
					'post_type'           => $this->type(),
					'posts_per_page'      => $count,
					'post_status'         => 'publish',
					'no_found_rows'       => true,
					'ignore_sticky_posts' => true,
				),
				$this->query_args( $s )
			)
		);
		$this->open_section( $s, 'tl-listing tl-listing--' . str_replace( 'tl_', '', $this->type() ) );
		$this->heading( $s );
		if ( ! $q->have_posts() ) {
			echo tl_empty( $s['empty_text'] ); // phpcs:ignore WordPress.Security.EscapeOutput
			$this->editor_note( $this->admin_hint() );
			$this->close_section();
			return;
		}
		$html = '';
		foreach ( $q->posts as $i => $p ) {
			$html .= $this->card( $p, $s, $i );
		}
		echo '<div data-filter-scope>';
		if ( 'yes' === $s['show_filters'] && count( $q->posts ) > 3 ) {
			echo tl_filter_bar( $this->filters( $s ), $this->search_label() ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo tl_grid( $html, (int) $s['cols'], $this->grid_class( $s ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</div>';
		$this->close_section();
	}

	/** Taxonomy filter helper for source controls. */
	protected function term_choices( $tax ) {
		$out = array();
		foreach ( tl_terms( $tax ) as $t ) {
			$out[ $t->slug ] = $t->name;
		}
		return $out;
	}

	protected function tax_query( $tax, $slugs ) {
		$slugs = array_filter( (array) $slugs );
		return $slugs ? array( array( 'taxonomy' => $tax, 'field' => 'slug', 'terms' => $slugs ) ) : array();
	}
}
