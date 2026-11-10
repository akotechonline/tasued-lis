<?php
/**
 * Page-building section widgets: hero, page header, stats, cards, text and media, steps,
 * call to action, contact, forms, ticker, logos, spotlight, person card, research areas,
 * courses, FAQs, timeline, jump links, notice, and the site header and footer.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/* ---------------------------------------------------------------------
 * Hero
 * ------------------------------------------------------------------- */

class TL_Hero_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-hero';
	}
	public function get_title() {
		return __( 'Hero (home page)', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-banner';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Text and buttons', 'tasued-lis' ) ) );
		$this->select( 'style', __( 'Style', 'tasued-lis' ), array( 'cover' => __( 'Full photo with colour overlay', 'tasued-lis' ), 'split' => __( 'Text beside photo', 'tasued-lis' ) ), 'cover' );
		$this->field( 'notice', __( 'Announcement ribbon (optional)', 'tasued-lis' ), __( '2026/2027 admission: see how to apply', 'tasued-lis' ) );
		$this->field( 'notice_link', __( 'Ribbon link', 'tasued-lis' ), $this->link( 'how-to-apply' ), 'url' );
		$this->field( 'eyebrow', __( 'Small label', 'tasued-lis' ), '{university}' );
		$this->field( 'title', __( 'Heading', 'tasued-lis' ), __( 'Department of Library and Information Science', 'tasued-lis' ), 'textarea', array( 'rows' => 3, 'description' => __( 'Wrap words in stars to highlight them in gold.', 'tasued-lis' ) ) );
		$this->field( 'intro', __( 'Intro text', 'tasued-lis' ), __( 'We prepare graduates to organise, manage, preserve and share information in libraries, archives, records offices, schools, research institutions, government and technology companies.', 'tasued-lis' ), 'textarea' );
		$this->field( 'btn1_text', __( 'Main button text', 'tasued-lis' ), __( 'Explore our programmes', 'tasued-lis' ) );
		$this->field( 'btn1_link', __( 'Main button link', 'tasued-lis' ), $this->link( 'programmes' ), 'url' );
		$this->field( 'btn2_text', __( 'Second button text', 'tasued-lis' ), __( 'Discover research', 'tasued-lis' ) );
		$this->field( 'btn2_link', __( 'Second button link', 'tasued-lis' ), $this->link( 'research' ), 'url' );
		$this->field( 'image', __( 'Photograph', 'tasued-lis' ), $this->media( 'home-hero.jpg' ), 'media' );
		$this->field( 'image_alt', __( 'Photo description (for screen readers)', 'tasued-lis' ), __( 'Library and Information Science students working together in the department', 'tasued-lis' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_stats', array( 'label' => __( 'Key numbers', 'tasued-lis' ) ) );
		$this->repeater(
			'stats',
			__( 'Numbers', 'tasued-lis' ),
			array(
				'value' => array( __( 'Number', 'tasued-lis' ), Controls_Manager::TEXT ),
				'label' => array( __( 'Label', 'tasued-lis' ), Controls_Manager::TEXT ),
			),
			array(
				array( 'value' => '3', 'label' => __( 'Degree programmes: BLIS, MLIS and PhD', 'tasued-lis' ) ),
				array( 'value' => '14', 'label' => __( 'Research areas', 'tasued-lis' ) ),
				array( 'value' => '6', 'label' => __( 'Months of SIWES work placement', 'tasued-lis' ) ),
			),
			'{{{ value }}} {{{ label }}}'
		);
		$this->end_controls_section();

		$this->start_controls_section( 'section_paths', array( 'label' => __( 'Quick paths (cards under the hero)', 'tasued-lis' ) ) );
		$this->toggle( 'show_paths', __( 'Show quick paths', 'tasued-lis' ), 'yes' );
		$this->repeater(
			'paths',
			__( 'Cards', 'tasued-lis' ),
			array(
				'icon'  => array( __( 'Icon', 'tasued-lis' ), Controls_Manager::SELECT, array( 'options' => tl_icon_choices(), 'default' => 'graduation' ) ),
				'title' => array( __( 'Title', 'tasued-lis' ), Controls_Manager::TEXT ),
				'text'  => array( __( 'Text', 'tasued-lis' ), Controls_Manager::TEXTAREA ),
				'link'  => array( __( 'Link', 'tasued-lis' ), Controls_Manager::URL ),
			),
			array(
				array( 'icon' => 'school', 'title' => __( 'Undergraduate', 'tasued-lis' ), 'text' => __( 'Four-year BLIS degree with practical training.', 'tasued-lis' ), 'link' => $this->link( 'undergraduate' ) ),
				array( 'icon' => 'graduation', 'title' => __( 'Postgraduate', 'tasued-lis' ), 'text' => __( 'MLIS and PhD research with expert supervisors.', 'tasued-lis' ), 'link' => $this->link( 'postgraduate' ) ),
				array( 'icon' => 'search-check', 'title' => __( 'Research', 'tasued-lis' ), 'text' => __( 'Areas, projects, theses and publications.', 'tasued-lis' ), 'link' => $this->link( 'research' ) ),
				array( 'icon' => 'users', 'title' => __( 'Alumni', 'tasued-lis' ), 'text' => __( 'Stories, mentoring and the alumni network.', 'tasued-lis' ), 'link' => $this->link( 'alumni' ) ),
			),
			'{{{ title }}}'
		);
		$this->end_controls_section();
	}
	protected function render() {
		$s     = $this->get_settings_for_display();
		$style = $this->pick( $s['style'], array( 'cover', 'split' ) );
		$img   = tl_image( $s['image'], tl_tokens( $s['image_alt'] ), 'tl-hero__img', 'tl-wide', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '100vw' ) );
		echo '<section class="tl-w tl-hero tl-hero--' . esc_attr( $style ) . ( 'yes' === $s['show_paths'] && $s['paths'] ? ' has-paths' : '' ) . '">';
		if ( 'cover' === $style && $img ) {
			echo '<div class="tl-hero__bg">' . $img . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '<div class="tl-hero__pattern" aria-hidden="true"></div><div class="tl-container tl-hero__inner"><div class="tl-hero__text">';
		if ( $s['notice'] ) {
			echo '<a class="tl-hero__notice"' . tl_link_attrs( $s['notice_link'] ) . '><span class="tl-hero__dot" aria-hidden="true"></span>' . esc_html( tl_tokens( $s['notice'] ) ) . tl_icon( 'arrow-right', 15 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		if ( $s['eyebrow'] ) {
			echo '<p class="tl-eyebrow">' . esc_html( tl_tokens( $s['eyebrow'] ) ) . '</p>';
		}
		echo '<h1 class="tl-hero__title">' . $this->title_html( $s['title'] ) . '</h1>'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( $s['intro'] ) {
			echo '<p class="tl-hero__lead">' . esc_html( tl_tokens( $s['intro'] ) ) . '</p>';
		}
		echo '<div class="tl-actions">' . $this->button( $s['btn1_text'], $s['btn1_link'], 'gold' ) . $this->button( $s['btn2_text'], $s['btn2_link'], 'cover' === $style ? 'ghost-light' : 'ghost' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( $s['stats'] ) {
			echo '<dl class="tl-hero__stats">';
			foreach ( $s['stats'] as $st ) {
				echo '<div><dt>' . esc_html( $st['label'] ) . '</dt><dd data-count>' . esc_html( $st['value'] ) . '</dd></div>';
			}
			echo '</dl>';
		}
		echo '</div>';
		if ( 'split' === $style && $img ) {
			echo '<div class="tl-hero__media"><div class="tl-hero__frame">' . $img . '</div><span class="tl-hero__ring" aria-hidden="true"></span></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div>';
		if ( 'yes' === $s['show_paths'] && $s['paths'] ) {
			echo '<div class="tl-container"><ul class="tl-paths">';
			foreach ( $s['paths'] as $p ) {
				echo '<li><a class="tl-path"' . tl_link_attrs( $p['link'] ) . '><span class="tl-path__icon">' . tl_icon( $p['icon'], 22 ) . '</span><span class="tl-path__text"><strong>' . esc_html( $p['title'] ) . '</strong><span>' . esc_html( $p['text'] ) . '</span></span>' . tl_icon( 'arrow-up-right', 18, 'tl-path__arrow' ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul></div>';
		}
		echo '</section>';
	}
}

/* ---------------------------------------------------------------------
 * Page header
 * ------------------------------------------------------------------- */

class TL_Page_Header_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-page-header';
	}
	public function get_title() {
		return __( 'Page header', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-header';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Page header', 'tasued-lis' ) ) );
		$this->field( 'eyebrow', __( 'Small label', 'tasued-lis' ), '' );
		$this->field( 'title', __( 'Page title (H1)', 'tasued-lis' ), __( 'About TASUED LIS', 'tasued-lis' ), 'textarea', array( 'rows' => 2 ) );
		$this->field( 'intro', __( 'Intro text', 'tasued-lis' ), '', 'textarea' );
		$this->field( 'btn1_text', __( 'Button text', 'tasued-lis' ), '' );
		$this->field( 'btn1_link', __( 'Button link', 'tasued-lis' ), $this->link( 'contact' ), 'url' );
		$this->field( 'btn2_text', __( 'Second button text', 'tasued-lis' ), '' );
		$this->field( 'btn2_link', __( 'Second button link', 'tasued-lis' ), $this->link( 'contact' ), 'url' );
		$this->field( 'image', __( 'Photograph (optional)', 'tasued-lis' ), array( 'url' => '' ), 'media' );
		$this->select( 'tone', __( 'Colour', 'tasued-lis' ), array( 'brand' => __( 'Deep purple', 'tasued-lis' ), 'light' => __( 'Soft purple', 'tasued-lis' ) ), 'brand' );
		$this->toggle( 'crumbs', __( 'Show breadcrumbs', 'tasued-lis' ), 'yes' );
		$this->end_controls_section();
	}
	protected function render() {
		$s   = $this->get_settings_for_display();
		$img = ! empty( $s['image']['url'] ) || ! empty( $s['image']['id'] ) ? tl_image( $s['image'], '', 'tl-hero-page__img', 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ) : '';
		echo tl_page_hero( // phpcs:ignore WordPress.Security.EscapeOutput
			array(
				'eyebrow' => esc_html( tl_tokens( $s['eyebrow'] ) ),
				'title'   => $this->title_html( $s['title'] ),
				'lead'    => tl_tokens( $s['intro'] ),
				'actions' => $this->button( $s['btn1_text'], $s['btn1_link'], 'gold' ) . $this->button( $s['btn2_text'], $s['btn2_link'], 'light' === $s['tone'] ? 'ghost' : 'ghost-light' ),
				'media'   => $img,
				'class'   => 'tl-w tl-hero-page--' . $this->pick( $s['tone'], array( 'brand', 'light' ) ),
				'crumbs'  => 'yes' === $s['crumbs'],
			)
		);
	}
}

/* ---------------------------------------------------------------------
 * Stats
 * ------------------------------------------------------------------- */

class TL_Stats_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-stats';
	}
	public function get_title() {
		return __( 'Numbers / counters', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-counter';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_heading', array( 'label' => __( 'Heading', 'tasued-lis' ) ) );
		$this->add_heading_controls( array( 'align' => 'center' ) );
		$this->end_controls_section();
		$this->start_controls_section( 'section_items', array( 'label' => __( 'Numbers', 'tasued-lis' ) ) );
		$this->select( 'style', __( 'Style', 'tasued-lis' ), array( 'band' => __( 'Band', 'tasued-lis' ), 'cards' => __( 'Cards', 'tasued-lis' ) ), 'band' );
		$this->repeater(
			'items',
			__( 'Numbers', 'tasued-lis' ),
			array(
				'icon'  => array( __( 'Icon', 'tasued-lis' ), Controls_Manager::SELECT, array( 'options' => tl_icon_choices(), 'default' => 'users' ) ),
				'value' => array( __( 'Number', 'tasued-lis' ), Controls_Manager::TEXT, array( 'description' => __( 'e.g. 1,200+ or 98%. Numbers count up when scrolled into view.', 'tasued-lis' ) ) ),
				'label' => array( __( 'Label', 'tasued-lis' ), Controls_Manager::TEXT ),
			),
			array(
				array( 'icon' => 'graduation', 'value' => '3', 'label' => __( 'Degree programmes', 'tasued-lis' ) ),
				array( 'icon' => 'search-check', 'value' => '14', 'label' => __( 'Research areas', 'tasued-lis' ) ),
				array( 'icon' => 'briefcase', 'value' => '6', 'label' => __( 'Months of SIWES placement', 'tasued-lis' ) ),
				array( 'icon' => 'users', 'value' => '4', 'label' => __( 'Years of BLIS study', 'tasued-lis' ) ),
			),
			'{{{ value }}} {{{ label }}}'
		);
		$this->end_controls_section();
		$this->add_layout_controls( array( 'bg' => 'brand', 'pt' => 'm', 'pb' => 'm' ) );
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-stats-w' );
		$this->heading( $s );
		echo '<dl class="tl-stats tl-stats--' . esc_attr( $this->pick( $s['style'], array( 'band', 'cards' ) ) ) . '">';
		foreach ( (array) $s['items'] as $it ) {
			echo '<div class="tl-stat tl-reveal"><span class="tl-stat__icon">' . tl_icon( $it['icon'], 22 ) . '</span><dd class="tl-stat__value" data-count>' . esc_html( $it['value'] ) . '</dd><dt class="tl-stat__label">' . esc_html( $it['label'] ) . '</dt></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</dl>';
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Feature cards (programmes, areas, careers, values, audiences…)
 * ------------------------------------------------------------------- */

class TL_Cards_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-cards';
	}
	public function get_title() {
		return __( 'Feature cards', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-info-box';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_heading', array( 'label' => __( 'Heading', 'tasued-lis' ) ) );
		$this->add_heading_controls( array( 'title' => __( 'Why study LIS', 'tasued-lis' ) ), true );
		$this->end_controls_section();
		$this->start_controls_section( 'section_items', array( 'label' => __( 'Cards', 'tasued-lis' ) ) );
		$this->select(
			'style',
			__( 'Card style', 'tasued-lis' ),
			array(
				'icon'   => __( 'Icon cards', 'tasued-lis' ),
				'image'  => __( 'Photo cards', 'tasued-lis' ),
				'number' => __( 'Numbered', 'tasued-lis' ),
				'tile'   => __( 'Purple tiles', 'tasued-lis' ),
				'line'   => __( 'Simple list', 'tasued-lis' ),
			),
			'icon'
		);
		$this->select( 'cols', __( 'Columns on desktop', 'tasued-lis' ), array( '2' => '2', '3' => '3', '4' => '4' ), '3' );
		$this->toggle( 'lightbox', __( 'Open photos in a gallery when clicked (photo cards)', 'tasued-lis' ), '' );
		$this->repeater(
			'items',
			__( 'Cards', 'tasued-lis' ),
			array(
				'icon'      => array( __( 'Icon', 'tasued-lis' ), Controls_Manager::SELECT, array( 'options' => tl_icon_choices(), 'default' => 'book' ) ),
				'image'     => array( __( 'Photo (photo cards)', 'tasued-lis' ), Controls_Manager::MEDIA ),
				'tag'       => array( __( 'Small tag (optional)', 'tasued-lis' ), Controls_Manager::TEXT ),
				'title'     => array( __( 'Title', 'tasued-lis' ), Controls_Manager::TEXT ),
				'text'      => array( __( 'Text', 'tasued-lis' ), Controls_Manager::TEXTAREA ),
				'points'    => array( __( 'Bullet points (one per line, optional)', 'tasued-lis' ), Controls_Manager::TEXTAREA ),
				'link_text' => array( __( 'Link text', 'tasued-lis' ), Controls_Manager::TEXT ),
				'link'      => array( __( 'Link', 'tasued-lis' ), Controls_Manager::URL ),
			),
			array(
				array( 'icon' => 'library', 'title' => __( 'Libraries and information centres', 'tasued-lis' ), 'text' => __( 'Organise knowledge and help people find what they need, in print and online.', 'tasued-lis' ) ),
				array( 'icon' => 'archive', 'title' => __( 'Archives and records', 'tasued-lis' ), 'text' => __( 'Protect the evidence and memory of organisations, governments and communities.', 'tasued-lis' ) ),
				array( 'icon' => 'database', 'title' => __( 'Data and digital information', 'tasued-lis' ), 'text' => __( 'Manage, describe and preserve data, websites and digital collections.', 'tasued-lis' ) ),
			),
			'{{{ title }}}'
		);
		$this->end_controls_section();
		$this->add_layout_controls();
	}
	protected function render() {
		$s     = $this->get_settings_for_display();
		$style = $this->pick( $s['style'], array( 'icon', 'image', 'number', 'tile', 'line' ) );
		$this->open_section( $s, 'tl-cards-w' );
		$this->heading( $s );
		echo '<div class="tl-grid tl-grid--' . (int) $s['cols'] . ' tl-fcards tl-fcards--' . esc_attr( $style ) . '">';
		foreach ( (array) $s['items'] as $i => $it ) {
			$has_link = ! empty( $it['link']['url'] );
			echo '<article class="tl-fcard tl-reveal' . ( $has_link ? ' is-linked' : '' ) . '">';
			if ( 'image' === $style && ( ! empty( $it['image']['url'] ) || ! empty( $it['image']['id'] ) ) ) {
				$full = ! empty( $it['image']['id'] ) ? wp_get_attachment_image_url( (int) $it['image']['id'], 'tl-wide' ) : $it['image']['url'];
				$img  = tl_image( $it['image'], $it['title'], 'tl-fcard__img', 'tl-card' );
				echo '<div class="tl-fcard__media">' . ( 'yes' === $s['lightbox'] ? '<a href="' . esc_url( $full ) . '" data-lightbox="' . esc_attr( $this->get_id() ) . '" data-caption="' . esc_attr( $it['title'] . ( $it['text'] ? ': ' . $it['text'] : '' ) ) . '" aria-label="' . esc_attr( sprintf( /* translators: %s: photo title */ __( 'Open photo: %s', 'tasued-lis' ), $it['title'] ) ) . '">' . $img . '<span class="tl-fcard__zoom" aria-hidden="true">' . tl_icon( 'search', 18 ) . '</span></a>' : $img ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
			} elseif ( 'number' === $style ) {
				echo '<span class="tl-fcard__num" aria-hidden="true">' . esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ) . '</span>';
			} elseif ( 'line' !== $style ) {
				echo '<span class="tl-fcard__icon">' . tl_icon( $it['icon'], 24 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '<div class="tl-fcard__body">';
			if ( ! empty( $it['tag'] ) ) {
				echo tl_pill( $it['tag'] ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			$title = esc_html( tl_tokens( $it['title'] ) );
			echo '<h3 class="tl-fcard__title">' . ( $has_link ? '<a' . tl_link_attrs( $it['link'] ) . '>' . $title . '</a>' : $title ) . '</h3>'; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( ! empty( $it['text'] ) ) {
				echo '<p>' . esc_html( tl_tokens( $it['text'] ) ) . '</p>';
			}
			$points = tl_lines( isset( $it['points'] ) ? $it['points'] : '' );
			if ( $points ) {
				echo '<ul class="tl-ticks">';
				foreach ( $points as $p ) {
					echo '<li>' . tl_icon( 'check', 15 ) . '<span>' . esc_html( $p ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '</ul>';
			}
			if ( $has_link && ! empty( $it['link_text'] ) ) {
				echo '<span class="tl-more" aria-hidden="true">' . esc_html( $it['link_text'] ) . ' ' . tl_icon( 'arrow-right', 16 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div></article>';
		}
		echo '</div>';
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Text and media (about, HOD message, programme intro…)
 * ------------------------------------------------------------------- */

class TL_Text_Media_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-text-media';
	}
	public function get_title() {
		return __( 'Text and photo', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-image-box';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Text', 'tasued-lis' ) ) );
		$this->select( 'style', __( 'Style', 'tasued-lis' ), array( 'default' => __( 'Standard', 'tasued-lis' ), 'message' => __( 'Message with signature (e.g. HOD welcome)', 'tasued-lis' ) ), 'default' );
		$this->field( 'eyebrow', __( 'Small label', 'tasued-lis' ), '' );
		$this->field( 'title', __( 'Heading', 'tasued-lis' ), __( 'About the department', 'tasued-lis' ), 'textarea', array( 'rows' => 2 ) );
		$this->select( 'title_tag', __( 'Heading level (SEO)', 'tasued-lis' ), array( 'h2' => 'H2', 'h1' => 'H1', 'h3' => 'H3' ), 'h2' );
		$this->field( 'text', __( 'Text', 'tasued-lis' ), '<p>' . __( 'The Department of Library and Information Science prepares graduates to manage information in every form.', 'tasued-lis' ) . '</p>', 'wysiwyg' );
		$this->field( 'points', __( 'Highlights (one per line, optional)', 'tasued-lis' ), '', 'textarea' );
		$this->field( 'sign_name', __( 'Signature name (message style)', 'tasued-lis' ), '{hod}' );
		$this->field( 'sign_role', __( 'Signature role', 'tasued-lis' ), '{hod_title}, {department}' );
		$this->field( 'btn1_text', __( 'Button text', 'tasued-lis' ), '' );
		$this->field( 'btn1_link', __( 'Button link', 'tasued-lis' ), $this->link( 'about' ), 'url' );
		$this->field( 'btn2_text', __( 'Second button text', 'tasued-lis' ), '' );
		$this->field( 'btn2_link', __( 'Second button link', 'tasued-lis' ), $this->link( 'contact' ), 'url' );
		$this->end_controls_section();
		$this->start_controls_section( 'section_media', array( 'label' => __( 'Photo', 'tasued-lis' ) ) );
		$this->field( 'image', __( 'Photograph', 'tasued-lis' ), $this->media( 'tasued-lis-hero.jpg' ), 'media', array( 'description' => __( 'For the HOD message, leave as is to use the photo in Department Profile.', 'tasued-lis' ) ) );
		$this->field( 'image_alt', __( 'Photo description', 'tasued-lis' ), '' );
		$this->select( 'side', __( 'Photo position', 'tasued-lis' ), array( 'right' => __( 'Right', 'tasued-lis' ), 'left' => __( 'Left', 'tasued-lis' ) ), 'right' );
		$this->field( 'badge_value', __( 'Badge number (optional)', 'tasued-lis' ), '' );
		$this->field( 'badge_label', __( 'Badge label', 'tasued-lis' ), '' );
		$this->end_controls_section();
		$this->add_layout_controls();
	}
	protected function render() {
		$s    = $this->get_settings_for_display();
		$msg  = 'message' === $s['style'];
		$tag  = $this->pick( $s['title_tag'], array( 'h2', 'h1', 'h3' ) );
		$swap = array( '{hod}' => tl_opt( 'hod_name' ), '{hod_title}' => tl_opt( 'hod_title' ) );
		$img  = $msg && tl_opt( 'hod_photo' ) && ( empty( $s['image']['id'] ) || (int) $s['image']['id'] === (int) tl_media( 'tasued-lis-hero.jpg' )['id'] ) ? wp_get_attachment_image( (int) tl_opt( 'hod_photo' ), 'tl-portrait', false, array( 'class' => 'tl-tm__img', 'loading' => 'lazy', 'alt' => tl_opt( 'hod_name' ) ) ) : tl_image( $s['image'], tl_tokens( $s['image_alt'] ), 'tl-tm__img', 'large' );
		$this->open_section( $s, 'tl-tm-w' );
		echo '<div class="tl-tm tl-tm--' . esc_attr( $this->pick( $s['side'], array( 'right', 'left' ) ) ) . ( $msg ? ' tl-tm--message' : '' ) . '"><div class="tl-tm__text tl-reveal">';
		if ( $s['eyebrow'] ) {
			echo '<p class="tl-eyebrow">' . esc_html( tl_tokens( $s['eyebrow'] ) ) . '</p>';
		}
		if ( $s['title'] ) {
			echo '<' . $tag . ' class="tl-h2">' . $this->title_html( $s['title'] ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo $msg ? tl_icon( 'quote', 34, 'tl-tm__quote' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<div class="tl-prose">' . wp_kses_post( tl_tokens( $s['text'] ) ) . '</div>';
		$points = tl_lines( $s['points'] );
		if ( $points ) {
			echo '<ul class="tl-ticks tl-ticks--grid">';
			foreach ( $points as $p ) {
				echo '<li>' . tl_icon( 'check-circle', 18 ) . '<span>' . esc_html( $p ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		if ( $msg && $s['sign_name'] ) {
			echo '<p class="tl-tm__sign"><strong>' . esc_html( tl_tokens( strtr( $s['sign_name'], $swap ) ) ) . '</strong><span>' . esc_html( tl_tokens( strtr( $s['sign_role'], $swap ) ) ) . '</span></p>';
		}
		$btns = $this->button( $s['btn1_text'], $s['btn1_link'], 'primary' ) . $this->button( $s['btn2_text'], $s['btn2_link'], 'ghost' );
		echo $btns ? '<div class="tl-actions">' . $btns . '</div>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</div>';
		if ( $img ) {
			echo '<div class="tl-tm__media tl-reveal"><div class="tl-tm__frame">' . $img . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( $s['badge_value'] ) {
				echo '<p class="tl-tm__badge"><strong data-count>' . esc_html( $s['badge_value'] ) . '</strong><span>' . esc_html( $s['badge_label'] ) . '</span></p>';
			}
			echo '</div>';
		}
		echo '</div>';
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Steps (how to apply…)
 * ------------------------------------------------------------------- */

class TL_Steps_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-steps';
	}
	public function get_title() {
		return __( 'Steps', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-number-field';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_heading', array( 'label' => __( 'Heading', 'tasued-lis' ) ) );
		$this->add_heading_controls( array( 'title' => __( 'How to apply', 'tasued-lis' ) ), true );
		$this->end_controls_section();
		$this->start_controls_section( 'section_items', array( 'label' => __( 'Steps', 'tasued-lis' ) ) );
		$this->select( 'layout', __( 'Layout', 'tasued-lis' ), array( 'row' => __( 'Across the page', 'tasued-lis' ), 'list' => __( 'Down the page', 'tasued-lis' ) ), 'row' );
		$this->repeater(
			'items',
			__( 'Steps', 'tasued-lis' ),
			array(
				'title'     => array( __( 'Title', 'tasued-lis' ), Controls_Manager::TEXT ),
				'text'      => array( __( 'Text', 'tasued-lis' ), Controls_Manager::TEXTAREA ),
				'link_text' => array( __( 'Link text', 'tasued-lis' ), Controls_Manager::TEXT ),
				'link'      => array( __( 'Link', 'tasued-lis' ), Controls_Manager::URL ),
			),
			array(
				array( 'title' => __( 'Check the requirements', 'tasued-lis' ), 'text' => __( 'Confirm the UTME subjects, O’Level credits and cut-off mark on the official university admissions page.', 'tasued-lis' ) ),
				array( 'title' => __( 'Choose TASUED and LIS', 'tasued-lis' ), 'text' => __( 'Select Tai Solarin Federal University of Education and Library and Information Science on JAMB.', 'tasued-lis' ) ),
				array( 'title' => __( 'Complete post-UTME screening', 'tasued-lis' ), 'text' => __( 'Watch the university portal for screening dates and upload your documents on time.', 'tasued-lis' ) ),
				array( 'title' => __( 'Accept and register', 'tasued-lis' ), 'text' => __( 'Accept your offer on JAMB CAPS, pay acceptance and complete departmental registration.', 'tasued-lis' ) ),
			),
			'{{{ title }}}'
		);
		$this->end_controls_section();
		$this->add_layout_controls();
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-steps-w' );
		$this->heading( $s );
		echo '<ol class="tl-steps tl-steps--' . esc_attr( $this->pick( $s['layout'], array( 'row', 'list' ) ) ) . '">';
		foreach ( (array) $s['items'] as $i => $it ) {
			echo '<li class="tl-step tl-reveal"><span class="tl-step__num" aria-hidden="true">' . (int) ( $i + 1 ) . '</span><div class="tl-step__body"><h3 class="tl-step__title">' . esc_html( $it['title'] ) . '</h3>' . ( $it['text'] ? '<p>' . esc_html( tl_tokens( $it['text'] ) ) . '</p>' : '' );
			if ( ! empty( $it['link_text'] ) && ! empty( $it['link']['url'] ) ) {
				echo '<a class="tl-more"' . tl_link_attrs( $it['link'] ) . '>' . esc_html( $it['link_text'] ) . ' ' . tl_icon( 'arrow-right', 16 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div></li>';
		}
		echo '</ol>';
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Call to action
 * ------------------------------------------------------------------- */

class TL_CTA_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-cta';
	}
	public function get_title() {
		return __( 'Call to action', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-call-to-action';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Call to action', 'tasued-lis' ) ) );
		$this->select( 'tone', __( 'Style', 'tasued-lis' ), array( 'brand' => __( 'Deep purple', 'tasued-lis' ), 'gold' => __( 'Gold', 'tasued-lis' ), 'photo' => __( 'Photo background', 'tasued-lis' ) ), 'brand' );
		$this->field( 'eyebrow', __( 'Small label', 'tasued-lis' ), '' );
		$this->field( 'title', __( 'Heading', 'tasued-lis' ), __( 'Apply to study LIS', 'tasued-lis' ), 'textarea', array( 'rows' => 2 ) );
		$this->field( 'text', __( 'Text', 'tasued-lis' ), __( 'Find out what you need to apply, or talk to the department’s admissions contact.', 'tasued-lis' ), 'textarea' );
		$this->field( 'btn1_text', __( 'Button text', 'tasued-lis' ), __( 'How to apply', 'tasued-lis' ) );
		$this->field( 'btn1_link', __( 'Button link', 'tasued-lis' ), $this->link( 'how-to-apply' ), 'url' );
		$this->field( 'btn2_text', __( 'Second button text', 'tasued-lis' ), __( 'Ask a question', 'tasued-lis' ) );
		$this->field( 'btn2_link', __( 'Second button link', 'tasued-lis' ), $this->link( 'contact' ), 'url' );
		$this->field( 'image', __( 'Photo (photo style)', 'tasued-lis' ), $this->media( 'student-leadership-campus.jpg' ), 'media' );
		$this->end_controls_section();
		$this->add_layout_controls( array( 'pt' => 'm', 'pb' => 'm' ) );
	}
	protected function render() {
		$s    = $this->get_settings_for_display();
		$tone = $this->pick( $s['tone'], array( 'brand', 'gold', 'photo' ) );
		$this->open_section( $s, 'tl-cta-w' );
		echo '<div class="tl-cta tl-cta--' . esc_attr( $tone ) . ' tl-reveal">';
		if ( 'photo' === $tone ) {
			echo '<div class="tl-cta__bg">' . tl_image( $s['image'], '', 'tl-cta__img', 'tl-wide' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '<div class="tl-cta__text">' . ( $s['eyebrow'] ? '<p class="tl-eyebrow">' . esc_html( tl_tokens( $s['eyebrow'] ) ) . '</p>' : '' ) . '<h2 class="tl-h2">' . $this->title_html( $s['title'] ) . '</h2>' . ( $s['text'] ? '<p>' . esc_html( tl_tokens( $s['text'] ) ) . '</p>' : '' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<div class="tl-actions">' . $this->button( $s['btn1_text'], $s['btn1_link'], 'gold' === $tone ? 'primary' : 'gold' ) . $this->button( $s['btn2_text'], $s['btn2_link'], 'gold' === $tone ? 'ghost' : 'ghost-light' ) . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Contact
 * ------------------------------------------------------------------- */

class TL_Contact_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-contact';
	}
	public function get_title() {
		return __( 'Contact details and form', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-envelope';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Contact', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Address, email, phone, office hours and map come from Appearance → Department Profile.', 'tasued-lis' ) . '</p>' );
		$this->add_heading_controls( array( 'title' => __( 'Contact us', 'tasued-lis' ), 'intro' => __( 'Questions about admission, postgraduate study, partnerships or the department? Send a message and the right person will reply.', 'tasued-lis' ) ) );
		$this->select( 'form', __( 'Form', 'tasued-lis' ), array( 'enquiry' => __( 'Built-in enquiry form', 'tasued-lis' ), 'shortcode' => __( 'Shortcode (e.g. Contact Form 7)', 'tasued-lis' ), 'none' => __( 'No form', 'tasued-lis' ) ), 'enquiry' );
		$this->field( 'shortcode', __( 'Form shortcode', 'tasued-lis' ), '', 'text', array( 'condition' => array( 'form' => 'shortcode' ) ) );
		$this->toggle( 'map', __( 'Show map', 'tasued-lis' ), 'yes' );
		$this->toggle( 'admissions', __( 'Show the admissions contact', 'tasued-lis' ), 'yes' );
		$this->end_controls_section();
		$this->add_layout_controls();
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-contact-w' );
		echo '<div class="tl-contact"><div class="tl-contact__info">';
		$this->heading( $s );
		$rows = array(
			array( 'map-pin', __( 'Visit', 'tasued-lis' ), esc_html( tl_opt( 'address' ) ) ),
			array( 'mail', __( 'Email', 'tasued-lis' ), tl_opt( 'email' ) ? '<a href="mailto:' . esc_attr( antispambot( tl_opt( 'email' ) ) ) . '">' . esc_html( antispambot( tl_opt( 'email' ) ) ) . '</a>' : '' ),
			array( 'phone', __( 'Call', 'tasued-lis' ), tl_opt( 'phone' ) ? '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', tl_opt( 'phone' ) ) ) . '">' . esc_html( tl_opt( 'phone' ) ) . '</a>' : '' ),
			array( 'whatsapp', 'WhatsApp', tl_opt( 'whatsapp' ) ? '<a href="https://wa.me/' . esc_attr( preg_replace( '/\D/', '', tl_opt( 'whatsapp' ) ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Chat with the department', 'tasued-lis' ) . '</a>' : '' ),
			array( 'clock', __( 'Office hours', 'tasued-lis' ), esc_html( tl_opt( 'office_hours' ) ) ),
		);
		echo '<ul class="tl-contact__list">';
		foreach ( $rows as $r ) {
			if ( $r[2] ) {
				echo '<li><span class="tl-contact__icon">' . tl_icon( $r[0], 20 ) . '</span><span><strong>' . esc_html( $r[1] ) . '</strong>' . $r[2] . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
		echo '</ul>';
		if ( 'yes' === $s['admissions'] && tl_opt( 'admission_name' ) ) {
			echo tl_person_card_html( 'admissions' ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo tl_social_html(); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</div>';
		if ( 'none' !== $s['form'] ) {
			echo '<div class="tl-contact__form tl-formbox">' . ( 'shortcode' === $s['form'] ? do_shortcode( wp_kses_post( $s['shortcode'] ) ) : '<h3 class="tl-h3">' . esc_html( tl_forms()['enquiry']['title'] ) . '</h3>' . tl_form_html( 'enquiry' ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div>';
		if ( 'yes' === $s['map'] && tl_opt( 'map_embed' ) ) {
			echo '<div class="tl-map"><iframe src="' . esc_url( tl_opt( 'map_embed' ) ) . '" title="' . esc_attr__( 'Map showing the department', 'tasued-lis' ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>';
		}
		$this->close_section();
	}
}

/**
 * HOD / admissions contact card from the Department Profile.
 */
function tl_person_card_html( $who = 'admissions', $custom = array() ) {
	if ( 'custom' === $who ) {
		$name  = $custom['name'];
		$role  = $custom['role'];
		$email = $custom['email'];
		$phone = $custom['phone'];
		$photo = ! empty( $custom['photo']['id'] ) ? (int) $custom['photo']['id'] : 0;
	} elseif ( 'hod' === $who ) {
		$name  = tl_opt( 'hod_name' );
		$role  = tl_opt( 'hod_title' );
		$email = tl_opt( 'email' );
		$phone = '';
		$photo = (int) tl_opt( 'hod_photo' );
	} else {
		$name  = tl_opt( 'admission_name' );
		$role  = tl_opt( 'admission_role' );
		$email = tl_opt( 'admission_email' ) ? tl_opt( 'admission_email' ) : tl_opt( 'email' );
		$phone = tl_opt( 'admission_phone' );
		$photo = (int) tl_opt( 'admission_photo' );
	}
	if ( ! $name ) {
		return '';
	}
	$img  = $photo ? wp_get_attachment_image( $photo, 'thumbnail', false, array( 'class' => 'tl-pcard__img', 'alt' => $name, 'loading' => 'lazy' ) ) : '<span class="tl-initials tl-pcard__img" aria-hidden="true">' . esc_html( tl_initials( $name ) ) . '</span>';
	$out  = '<div class="tl-pcard">' . $img . '<div class="tl-pcard__body"><strong>' . esc_html( $name ) . '</strong><span>' . esc_html( $role ) . '</span><div class="tl-pcard__links">';
	$out .= $email ? '<a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . tl_icon( 'mail', 15 ) . esc_html( antispambot( $email ) ) . '</a>' : '';
	$out .= $phone ? '<a href="https://wa.me/' . esc_attr( preg_replace( '/\D/', '', $phone ) ) . '" target="_blank" rel="noopener">' . tl_icon( 'whatsapp', 15 ) . esc_html( $phone ) . '</a>' : '';
	return $out . '</div></div></div>';
}

class TL_Person_Card_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-person-card';
	}
	public function get_title() {
		return __( 'Contact person', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-person';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Contact person', 'tasued-lis' ) ) );
		$this->add_heading_controls( array( 'title' => __( 'Questions about admission?', 'tasued-lis' ), 'tag' => 'h3' ) );
		$this->select( 'who', __( 'Person', 'tasued-lis' ), array( 'admissions' => __( 'Admissions contact (Department Profile)', 'tasued-lis' ), 'hod' => __( 'Head of Department (Department Profile)', 'tasued-lis' ), 'custom' => __( 'Someone else', 'tasued-lis' ) ), 'admissions' );
		$this->field( 'name', __( 'Name', 'tasued-lis' ), '', 'text', array( 'condition' => array( 'who' => 'custom' ) ) );
		$this->field( 'role', __( 'Role', 'tasued-lis' ), '', 'text', array( 'condition' => array( 'who' => 'custom' ) ) );
		$this->field( 'email', __( 'Email', 'tasued-lis' ), '', 'text', array( 'condition' => array( 'who' => 'custom' ) ) );
		$this->field( 'phone', __( 'WhatsApp number', 'tasued-lis' ), '', 'text', array( 'condition' => array( 'who' => 'custom' ) ) );
		$this->field( 'photo', __( 'Photo', 'tasued-lis' ), array( 'url' => '' ), 'media', array( 'condition' => array( 'who' => 'custom' ) ) );
		$this->end_controls_section();
		$this->add_layout_controls( array( 'width' => 'flush', 'pt' => 'none', 'pb' => 'none' ) );
	}
	protected function render() {
		$s    = $this->get_settings_for_display();
		$card = tl_person_card_html( $s['who'], $s );
		if ( ! $card ) {
			// Nothing for visitors until a named contact is added; editors see where to add one.
			$this->editor_note( __( 'Add the admissions contact under Appearance → Department Profile → HOD & admissions. This section stays hidden until then.', 'tasued-lis' ) );
			return;
		}
		$this->open_section( $s, 'tl-pcard-w' );
		$this->heading( $s );
		echo $card; // phpcs:ignore WordPress.Security.EscapeOutput
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Form
 * ------------------------------------------------------------------- */

class TL_Form_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-form';
	}
	public function get_title() {
		return __( 'Form', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-form-horizontal';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Form', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Messages are saved under Form Inbox in the admin and emailed to the department email.', 'tasued-lis' ) . '</p>' );
		$this->add_heading_controls( array( 'title' => __( 'Share your news', 'tasued-lis' ) ) );
		$this->select( 'form', __( 'Form', 'tasued-lis' ), array( 'news' => __( 'Submit news or an achievement', 'tasued-lis' ), 'alumni' => __( 'Alumni registration', 'tasued-lis' ), 'mentee' => __( 'Apply for a mentor (students)', 'tasued-lis' ), 'enquiry' => __( 'Enquiry', 'tasued-lis' ), 'shortcode' => __( 'Shortcode (e.g. Contact Form 7)', 'tasued-lis' ) ), 'news' );
		$this->field( 'shortcode', __( 'Form shortcode', 'tasued-lis' ), '', 'text', array( 'condition' => array( 'form' => 'shortcode' ) ) );
		$this->field( 'success', __( 'Thank-you message', 'tasued-lis' ), '', 'textarea', array( 'condition' => array( 'form!' => 'shortcode' ) ) );
		$this->field( 'aside', __( 'Side note (optional)', 'tasued-lis' ), '', 'wysiwyg' );
		$this->end_controls_section();
		$this->add_layout_controls( array( 'width' => 'medium' ) );
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-form-w' );
		$this->heading( $s );
		$form = 'shortcode' === $s['form'] ? do_shortcode( wp_kses_post( $s['shortcode'] ) ) : tl_form_html( $s['form'], array( 'success' => $s['success'] ) );
		echo '<div class="tl-formlayout' . ( $s['aside'] ? ' has-aside' : '' ) . '"><div class="tl-formbox">' . $form . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo $s['aside'] ? '<aside class="tl-formlayout__aside tl-prose">' . wp_kses_post( tl_tokens( $s['aside'] ) ) . '</aside>' : '';
		echo '</div>';
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Announcement ticker
 * ------------------------------------------------------------------- */

class TL_Ticker_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-ticker';
	}
	public function get_title() {
		return __( 'Announcement ticker', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-animation-text';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Announcements', 'tasued-lis' ) ) );
		$this->field( 'label', __( 'Label', 'tasued-lis' ), __( 'Announcements', 'tasued-lis' ) );
		$this->select( 'source', __( 'Source', 'tasued-lis' ), array( 'posts' => __( 'Latest news in a category', 'tasued-lis' ), 'manual' => __( 'Typed here', 'tasued-lis' ) ), 'posts' );
		$this->select( 'cat', __( 'Category', 'tasued-lis' ), array( '' => __( 'All news', 'tasued-lis' ) ) + wp_list_pluck( tl_terms( 'category' ), 'name', 'slug' ), 'opportunities-and-announcements', array( 'condition' => array( 'source' => 'posts' ) ) );
		$this->repeater(
			'items',
			__( 'Announcements', 'tasued-lis' ),
			array(
				'text' => array( __( 'Text', 'tasued-lis' ), Controls_Manager::TEXT ),
				'link' => array( __( 'Link', 'tasued-lis' ), Controls_Manager::URL ),
			),
			array( array( 'text' => __( 'Welcome to the new departmental website', 'tasued-lis' ), 'link' => array( 'url' => '' ) ) ),
			'{{{ text }}}'
		);
		$this->end_controls_section();
	}
	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = array();
		if ( 'posts' === $s['source'] ) {
			$args = array( 'post_type' => 'post', 'posts_per_page' => 6, 'no_found_rows' => true );
			if ( $s['cat'] ) {
				$args['category_name'] = $s['cat'];
			}
			foreach ( get_posts( $args ) as $p ) {
				$items[] = array( get_the_title( $p ), get_permalink( $p ) );
			}
			if ( ! $items && $s['cat'] ) {
				foreach ( get_posts( array( 'post_type' => 'post', 'posts_per_page' => 6 ) ) as $p ) {
					$items[] = array( get_the_title( $p ), get_permalink( $p ) );
				}
			}
		} else {
			foreach ( (array) $s['items'] as $it ) {
				$items[] = array( $it['text'], isset( $it['link']['url'] ) ? $it['link']['url'] : '' );
			}
		}
		if ( ! $items ) {
			return;
		}
		$list = '';
		foreach ( $items as $it ) {
			$list .= '<li>' . ( $it[1] ? '<a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a>' : '<span>' . esc_html( $it[0] ) . '</span>' ) . '</li>';
		}
		echo '<div class="tl-w tl-ticker" role="region" aria-label="' . esc_attr( $s['label'] ) . '"><div class="tl-container tl-ticker__inner"><p class="tl-ticker__label">' . tl_icon( 'megaphone', 16 ) . esc_html( $s['label'] ) . '</p><div class="tl-ticker__viewport"><ul class="tl-ticker__track">' . $list . '</ul><ul class="tl-ticker__track" aria-hidden="true">' . str_replace( '<a ', '<a tabindex="-1" ', $list ) . '</ul></div></div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/* ---------------------------------------------------------------------
 * Logos / partners
 * ------------------------------------------------------------------- */

class TL_Logos_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-logos';
	}
	public function get_title() {
		return __( 'Partners and affiliations', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-logo';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Partners', 'tasued-lis' ) ) );
		$this->add_heading_controls( array( 'title' => __( 'Professional bodies and partners', 'tasued-lis' ), 'align' => 'center', 'tag' => 'h3' ) );
		$this->repeater(
			'items',
			__( 'Partners', 'tasued-lis' ),
			array(
				'name'  => array( __( 'Name', 'tasued-lis' ), Controls_Manager::TEXT ),
				'logo'  => array( __( 'Logo (optional)', 'tasued-lis' ), Controls_Manager::MEDIA ),
				'link'  => array( __( 'Website', 'tasued-lis' ), Controls_Manager::URL ),
			),
			array(
				array( 'name' => 'Nigerian Library Association', 'link' => array( 'url' => 'https://nla.ng/' ) ),
				array( 'name' => 'Librarians’ Registration Council of Nigeria', 'link' => array( 'url' => 'https://lrcn.gov.ng/' ) ),
				array( 'name' => 'IFLA', 'link' => array( 'url' => 'https://www.ifla.org/' ) ),
				array( 'name' => 'National Library of Nigeria', 'link' => array( 'url' => 'https://www.nln.gov.ng/' ) ),
				array( 'name' => 'TASUED University Library', 'link' => array( 'url' => 'https://tasued.edu.ng/' ) ),
			),
			'{{{ name }}}'
		);
		$this->end_controls_section();
		$this->add_layout_controls( array( 'pt' => 'm', 'pb' => 'm' ) );
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-logos-w' );
		$this->heading( $s );
		echo '<ul class="tl-logos">';
		foreach ( (array) $s['items'] as $it ) {
			$inner = ! empty( $it['logo']['url'] ) ? tl_image( $it['logo'], $it['name'], 'tl-logos__img', 'medium' ) : '<span>' . esc_html( $it['name'] ) . '</span>';
			echo '<li>' . ( ! empty( $it['link']['url'] ) ? '<a' . tl_link_attrs( array_merge( $it['link'], array( 'is_external' => 'on' ) ) ) . '>' . $inner . '</a>' : $inner ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Spotlight (featured lecturer, project, thesis or alumnus)
 * ------------------------------------------------------------------- */

class TL_Spotlight_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-spotlight';
	}
	public function get_title() {
		return __( 'Spotlight', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-featured-image';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Spotlight', 'tasued-lis' ) ) );
		$this->field( 'eyebrow', __( 'Small label', 'tasued-lis' ), '' );
		$this->select( 'source', __( 'Show', 'tasued-lis' ), array( 'tl_person' => __( 'A featured lecturer', 'tasued-lis' ), 'tl_project' => __( 'A featured project', 'tasued-lis' ), 'tl_research' => __( 'The newest PhD or master’s research', 'tasued-lis' ), 'tl_alumni' => __( 'The newest alumni story', 'tasued-lis' ), 'tl_achievement' => __( 'The newest achievement', 'tasued-lis' ) ), 'tl_person' );
		$this->field( 'post_id', __( 'Or a specific record ID', 'tasued-lis' ), '', 'number', array( 'description' => __( 'The number in the address bar when editing the record (post=123).', 'tasued-lis' ) ) );
		$this->select( 'side', __( 'Photo position', 'tasued-lis' ), array( 'left' => __( 'Left', 'tasued-lis' ), 'right' => __( 'Right', 'tasued-lis' ) ), 'left' );
		$this->end_controls_section();
		$this->add_layout_controls( array( 'bg' => 'tint' ) );
	}
	protected function pick_post( $s ) {
		if ( ! empty( $s['post_id'] ) && get_post_status( (int) $s['post_id'] ) === 'publish' ) {
			return get_post( (int) $s['post_id'] );
		}
		$args = array( 'post_type' => $s['source'], 'numberposts' => 1, 'post_status' => 'publish' );
		if ( in_array( $s['source'], array( 'tl_person', 'tl_project' ), true ) ) {
			$featured = get_posts( array_merge( $args, array( 'meta_key' => '_tl_featured', 'meta_value' => '1', 'orderby' => 'rand' ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			if ( $featured ) {
				return $featured[0];
			}
		}
		if ( 'tl_research' === $s['source'] ) {
			$args['meta_query'] = array( array( 'key' => '_tl_research_type', 'value' => array( 'PhD thesis', "Master's dissertation" ), 'compare' => 'IN' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$p = get_posts( $args );
		return $p ? $p[0] : null;
	}
	protected function render() {
		$s    = $this->get_settings_for_display();
		$post = $this->pick_post( $s );
		if ( ! $post ) {
			$this->editor_note( __( 'Nothing to spotlight yet. Tick "Feature in spotlights" on a person or project.', 'tasued-lis' ) );
			return;
		}
		$id    = $post->ID;
		$type  = $post->post_type;
		$url   = get_permalink( $post );
		$title = get_the_title( $post );
		$sub   = '';
		$facts = array();
		$cta   = __( 'Read more', 'tasued-lis' );
		switch ( $type ) {
			case 'tl_person':
				$sub   = implode( ' · ', array_filter( array( tl_meta( 'position', $id ), tl_meta( 'rank', $id ) ) ) );
				$facts = array_slice( array_merge( tl_term_names( $id, 'tl_area' ), tl_lines( tl_meta( 'interests', $id ) ) ), 0, 4 );
				$cta   = __( 'View profile', 'tasued-lis' );
				break;
			case 'tl_project':
				$sub   = implode( ' · ', array_filter( array( tl_meta( 'status', $id ), tl_meta( 'period', $id ) ) ) );
				$facts = array_slice( tl_lines( tl_meta( 'objectives', $id ) ), 0, 3 );
				$cta   = __( 'Explore the project', 'tasued-lis' );
				break;
			case 'tl_research':
				$sub   = implode( ' · ', array_filter( array( tl_meta( 'research_type', $id ), tl_meta( 'researcher', $id ), tl_meta( 'year', $id ) ) ) );
				$facts = array_slice( tl_lines( tl_meta( 'keywords', $id ) ), 0, 4 );
				$cta   = __( 'Read the abstract', 'tasued-lis' );
				break;
			case 'tl_alumni':
				$title = tl_meta( 'name', $id ) ? tl_meta( 'name', $id ) : $title;
				$sub   = implode( ', ', array_filter( array( tl_meta( 'role', $id ), tl_meta( 'organisation', $id ) ) ) );
				$facts = array_slice( tl_lines( tl_meta( 'skills', $id ) ), 0, 4 );
				$cta   = __( 'Read the story', 'tasued-lis' );
				break;
			case 'tl_achievement':
				$sub = implode( ' · ', array_filter( array( tl_meta( 'person_name', $id ), tl_meta( 'organisation', $id ) ) ) );
				break;
		}
		$quote = 'tl_alumni' === $type && tl_meta( 'quote', $id ) ? tl_meta( 'quote', $id ) : tl_summary( $post, 260 );
		$this->open_section( $s, 'tl-spot-w' );
		echo '<article class="tl-spot tl-spot--' . esc_attr( $this->pick( $s['side'], array( 'left', 'right' ) ) ) . ' tl-reveal"><a class="tl-spot__media" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . tl_thumb( $id, 'tl_person' === $type || 'tl_alumni' === $type ? 'tl-portrait' : 'large', 'tl-spot__img', tl_initials( $title ) ) . '</a><div class="tl-spot__body">'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<p class="tl-eyebrow">' . esc_html( $s['eyebrow'] ) . '</p>' . tl_demo_note( $id ) . '<h2 class="tl-h2"><a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a></h2>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo $sub ? '<p class="tl-spot__sub">' . esc_html( $sub ) . '</p>' : '';
		echo $quote ? '<p class="tl-spot__text">' . esc_html( $quote ) . '</p>' : '';
		if ( $facts ) {
			echo '<div class="tl-chips">';
			foreach ( $facts as $f ) {
				echo '<span class="tl-chip">' . esc_html( $f ) . '</span>';
			}
			echo '</div>';
		}
		echo '<div class="tl-actions">' . tl_btn( $url, $cta, 'primary' ) . '</div></div></article>'; // phpcs:ignore WordPress.Security.EscapeOutput
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Research areas
 * ------------------------------------------------------------------- */

function tl_area_icon( $slug ) {
	$map = array(
		'information-behaviour'                         => 'users',
		'information-retrieval'                         => 'search-check',
		'digital-libraries'                             => 'monitor',
		'archives-and-records-management'               => 'archive',
		'information-literacy'                          => 'book',
		'knowledge-management'                          => 'network',
		'indigenous-knowledge'                          => 'leaf',
		'artificial-intelligence-and-information'       => 'cpu',
		'digital-preservation'                          => 'database',
		'information-management'                        => 'layers',
		'cataloguing-and-metadata'                      => 'file-text',
		'school-and-public-librarianship'               => 'library',
		'research-support-and-scholarly-communication'  => 'graduation',
		'user-experience'                               => 'compass',
	);
	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'book';
}

class TL_Areas_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-areas';
	}
	public function get_title() {
		return __( 'Research areas', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-apps';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Research areas', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Areas come from Research → Research Areas. Each links to a page gathering its lecturers, projects, theses, publications and news.', 'tasued-lis' ) . '</p>' );
		$this->add_heading_controls( array( 'title' => __( 'Research areas', 'tasued-lis' ) ), true );
		$this->select( 'style', __( 'Style', 'tasued-lis' ), array( 'cards' => __( 'Cards', 'tasued-lis' ), 'chips' => __( 'Compact chips', 'tasued-lis' ) ), 'cards' );
		$this->field( 'count', __( 'How many', 'tasued-lis' ), 14, 'number', array( 'min' => 1, 'max' => 50 ) );
		$this->toggle( 'counts', __( 'Show how many items each area has', 'tasued-lis' ), 'yes' );
		$this->end_controls_section();
		$this->add_layout_controls();
	}
	protected function render() {
		$s     = $this->get_settings_for_display();
		$terms = array_slice( tl_terms( 'tl_area' ), 0, max( 1, (int) $s['count'] ) );
		$this->open_section( $s, 'tl-areas-w' );
		$this->heading( $s );
		if ( 'chips' === $s['style'] ) {
			echo '<div class="tl-chips tl-chips--lg">';
			foreach ( $terms as $t ) {
				echo '<a class="tl-chip" href="' . esc_url( get_term_link( $t ) ) . '">' . tl_icon( tl_area_icon( $t->slug ), 15 ) . esc_html( $t->name ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div>';
		} else {
			echo '<ul class="tl-areas">';
			foreach ( $terms as $t ) {
				$desc = $t->description ? tl_trim( $t->description, 110 ) : '';
				echo '<li class="tl-reveal"><a class="tl-area" href="' . esc_url( get_term_link( $t ) ) . '"><span class="tl-area__icon">' . tl_icon( tl_area_icon( $t->slug ), 22 ) . '</span><span class="tl-area__name">' . esc_html( $t->name ) . '</span>' . ( $desc ? '<span class="tl-area__desc">' . esc_html( $desc ) . '</span>' : '' ) . ( 'yes' === $s['counts'] && $t->count ? '<span class="tl-area__count">' . esc_html( sprintf( /* translators: %d: items */ _n( '%d item', '%d items', $t->count, 'tasued-lis' ), $t->count ) ) . '</span>' : '' ) . tl_icon( 'arrow-up-right', 17, 'tl-area__arrow' ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Courses, FAQs, timeline
 * ------------------------------------------------------------------- */

class TL_Courses_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-courses';
	}
	public function get_title() {
		return __( 'Courses by level', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-table';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Courses', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Courses come from Academics → Courses. Give each course a programme level.', 'tasued-lis' ) . '</p>' );
		$this->add_heading_controls( array( 'title' => __( 'Courses by level', 'tasued-lis' ) ) );
		$levels = array();
		foreach ( tl_terms( 'tl_level' ) as $t ) {
			$levels[ $t->slug ] = $t->name;
		}
		$this->multi( 'levels', __( 'Levels', 'tasued-lis' ), $levels, array(), array( 'description' => __( 'Leave empty for all levels.', 'tasued-lis' ) ) );
		$this->field( 'note', __( 'Note under the table', 'tasued-lis' ), __( 'Course lists follow the approved curriculum and may be updated by the university. Check with your level adviser each session.', 'tasued-lis' ), 'textarea' );
		$this->end_controls_section();
		$this->add_layout_controls();
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-courses-w' );
		$this->heading( $s );
		echo tl_courses_html( array_filter( (array) $s['levels'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo $s['note'] ? '<p class="tl-note">' . tl_icon( 'info', 16 ) . esc_html( $s['note'] ) . '</p>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput
		$this->close_section();
	}
}

class TL_FAQs_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-faqs';
	}
	public function get_title() {
		return __( 'FAQs', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-accordion';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'FAQs', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Questions come from Academics → FAQs. They are also shared with Google as FAQ results.', 'tasued-lis' ) . '</p>' );
		$this->add_heading_controls( array( 'title' => __( 'Frequently asked questions', 'tasued-lis' ), 'link_text' => __( 'Ask us something else', 'tasued-lis' ), 'link' => 'contact' ), true );
		$groups = array( '' => __( 'All questions', 'tasued-lis' ) );
		foreach ( tl_terms( 'tl_faq_group' ) as $t ) {
			$groups[ $t->slug ] = $t->name;
		}
		$this->select( 'group', __( 'Group', 'tasued-lis' ), $groups, '' );
		$this->field( 'count', __( 'How many', 'tasued-lis' ), 8, 'number', array( 'min' => 1, 'max' => 50 ) );
		$this->select( 'layout', __( 'Layout', 'tasued-lis' ), array( 'split' => __( 'Heading beside questions', 'tasued-lis' ), 'stack' => __( 'Heading above questions', 'tasued-lis' ) ), 'split' );
		$this->end_controls_section();
		$this->add_layout_controls();
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-faqs-w' );
		echo '<div class="tl-faqlayout tl-faqlayout--' . esc_attr( $this->pick( $s['layout'], array( 'split', 'stack' ) ) ) . '">';
		$this->heading( $s );
		echo tl_faqs_html( $s['group'], max( 1, (int) $s['count'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</div>';
		$this->close_section();
	}
}

class TL_Timeline_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-timeline';
	}
	public function get_title() {
		return __( 'History timeline', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-time-line';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Timeline', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Milestones come from Academics → History Milestones.', 'tasued-lis' ) . '</p>' );
		$this->add_heading_controls( array( 'title' => __( 'Milestones', 'tasued-lis' ) ) );
		$this->end_controls_section();
		$this->add_layout_controls();
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-timeline-w' );
		$this->heading( $s );
		echo tl_timeline_html(); // phpcs:ignore WordPress.Security.EscapeOutput
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Jump links and notice
 * ------------------------------------------------------------------- */

class TL_Jump_Links_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-jump-links';
	}
	public function get_title() {
		return __( 'On this page (jump links)', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-anchor';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Links', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Give sections an Anchor ID (Style → Section layout), then list them here.', 'tasued-lis' ) . '</p>' );
		$this->repeater(
			'items',
			__( 'Links', 'tasued-lis' ),
			array(
				'label'  => array( __( 'Label', 'tasued-lis' ), Controls_Manager::TEXT ),
				'anchor' => array( __( 'Anchor ID', 'tasued-lis' ), Controls_Manager::TEXT ),
			),
			array( array( 'label' => __( 'Overview', 'tasued-lis' ), 'anchor' => 'overview' ) ),
			'{{{ label }}}'
		);
		$this->end_controls_section();
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['items'] ) ) {
			return;
		}
		echo '<nav class="tl-w tl-jumpnav" aria-label="' . esc_attr__( 'On this page', 'tasued-lis' ) . '"><div class="tl-container">';
		foreach ( $s['items'] as $it ) {
			echo '<a href="#' . esc_attr( sanitize_html_class( $it['anchor'] ) ) . '">' . esc_html( $it['label'] ) . '</a>';
		}
		echo '</div></nav>';
	}
}

class TL_Notice_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-notice';
	}
	public function get_title() {
		return __( 'Notice box', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-alert';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Notice', 'tasued-lis' ) ) );
		$this->select( 'tone', __( 'Tone', 'tasued-lis' ), array( 'info' => __( 'Information', 'tasued-lis' ), 'gold' => __( 'Important', 'tasued-lis' ), 'success' => __( 'Good news', 'tasued-lis' ) ), 'info' );
		$this->icon_select( 'icon', __( 'Icon', 'tasued-lis' ), 'info' );
		$this->field( 'title', __( 'Title', 'tasued-lis' ), __( 'Always check the official requirements', 'tasued-lis' ) );
		$this->field( 'text', __( 'Text', 'tasued-lis' ), __( 'Admission requirements, cut-off marks and fees are set by the university each year. The official admissions page is the final authority.', 'tasued-lis' ), 'textarea' );
		$this->field( 'link_text', __( 'Link text', 'tasued-lis' ), __( 'Official admissions page', 'tasued-lis' ) );
		$this->field( 'link_url', __( 'Link', 'tasued-lis' ), array( 'url' => tl_opt( 'admissions_url' ), 'is_external' => 'on' ), 'url' );
		$this->end_controls_section();
		$this->add_layout_controls( array( 'width' => 'medium', 'pt' => 's', 'pb' => 's' ) );
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-notice-w' );
		echo '<div class="tl-notice tl-notice--' . esc_attr( $this->pick( $s['tone'], array( 'info', 'gold', 'success' ) ) ) . '" role="note"><span class="tl-notice__icon">' . tl_icon( $s['icon'], 22 ) . '</span><div><p class="tl-notice__title">' . esc_html( tl_tokens( $s['title'] ) ) . '</p>' . ( $s['text'] ? '<p>' . esc_html( tl_tokens( $s['text'] ) ) . '</p>' : '' ) . ( $s['link_text'] && ! empty( $s['link_url']['url'] ) ? '<a class="tl-more"' . tl_link_attrs( $s['link_url'] ) . '>' . esc_html( $s['link_text'] ) . ' ' . tl_icon( 'arrow-right', 15 ) . '</a>' : '' ) . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Site header and footer (used in Appearance → Site Templates)
 * ------------------------------------------------------------------- */

class TL_Site_Header_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-site-header';
	}
	public function get_title() {
		return __( 'Site header', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-header';
	}
	public function get_categories() {
		return array( 'tasued-lis-site' );
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Header', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Menu items: Appearance → Menus (Main menu, Top bar quick links). Logo, email and social links: Appearance → Department Profile. Add a description to a sub-menu item to show it in the large dropdown.', 'tasued-lis' ) . '</p>' );
		$this->toggle( 'topbar', __( 'Show the top bar', 'tasued-lis' ), 'yes' );
		$this->toggle( 'search', __( 'Show search', 'tasued-lis' ), 'yes' );
		$this->toggle( 'sticky', __( 'Stay at the top when scrolling', 'tasued-lis' ), 'yes' );
		$this->field( 'cta_text', __( 'Button text', 'tasued-lis' ), __( 'How to apply', 'tasued-lis' ) );
		$this->field( 'cta_link', __( 'Button link', 'tasued-lis' ), $this->link( 'how-to-apply' ), 'url' );
		$this->end_controls_section();
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		echo tl_header_html( array( 'topbar' => 'yes' === $s['topbar'], 'search' => 'yes' === $s['search'], 'sticky' => 'yes' === $s['sticky'], 'cta_text' => $s['cta_text'], 'cta_link' => $s['cta_link'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

class TL_Site_Footer_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-site-footer';
	}
	public function get_title() {
		return __( 'Site footer', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-footer';
	}
	public function get_categories() {
		return array( 'tasued-lis-site' );
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Footer', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Columns: Appearance → Menus (Footer column 1–3, Footer bottom links). Contact details: Appearance → Department Profile.', 'tasued-lis' ) . '</p>' );
		$this->field( 'about', __( 'Short description', 'tasued-lis' ), tl_opt( 'tagline' ), 'textarea' );
		$this->toggle( 'cta', __( 'Show the "Submit news" band', 'tasued-lis' ), 'yes' );
		$this->end_controls_section();
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		echo tl_footer_html( array( 'about' => tl_tokens( $s['about'] ), 'cta' => 'yes' === $s['cta'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/* ---------------------------------------------------------------------
 * At a glance (programme facts) and quote
 * ------------------------------------------------------------------- */

class TL_Glance_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-glance';
	}
	public function get_title() {
		return __( 'At a glance (key facts)', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-bullet-list';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_items', array( 'label' => __( 'Key facts', 'tasued-lis' ) ) );
		$this->add_heading_controls( array() );
		$this->repeater(
			'items',
			__( 'Facts', 'tasued-lis' ),
			array(
				'icon'  => array( __( 'Icon', 'tasued-lis' ), Controls_Manager::SELECT, array( 'options' => tl_icon_choices(), 'default' => 'info' ) ),
				'label' => array( __( 'Label', 'tasued-lis' ), Controls_Manager::TEXT ),
				'value' => array( __( 'Value', 'tasued-lis' ), Controls_Manager::TEXT ),
			),
			array(
				array( 'icon' => 'award', 'label' => __( 'Award', 'tasued-lis' ), 'value' => 'BLIS' ),
				array( 'icon' => 'clock', 'label' => __( 'Duration', 'tasued-lis' ), 'value' => __( '4 years', 'tasued-lis' ) ),
				array( 'icon' => 'school', 'label' => __( 'Mode', 'tasued-lis' ), 'value' => __( 'Full time, on campus', 'tasued-lis' ) ),
			),
			'{{{ label }}}: {{{ value }}}'
		);
		$this->end_controls_section();
		$this->add_layout_controls( array( 'pt' => 'none', 'pb' => 'm' ) );
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-glance-w' );
		$this->heading( $s );
		echo '<dl class="tl-glance">';
		foreach ( (array) $s['items'] as $it ) {
			echo '<div>' . tl_icon( $it['icon'], 20 ) . '<span><dt>' . esc_html( $it['label'] ) . '</dt><dd>' . esc_html( tl_tokens( $it['value'] ) ) . '</dd></span></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</dl>';
		$this->close_section();
	}
}

class TL_Quote_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-quote';
	}
	public function get_title() {
		return __( 'Quote / testimonial', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-blockquote';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Quote', 'tasued-lis' ) ) );
		$this->field( 'quote', __( 'Quote', 'tasued-lis' ), __( 'SIWES showed me that LIS is about solving real problems for real people.', 'tasued-lis' ), 'textarea' );
		$this->field( 'name', __( 'Name', 'tasued-lis' ), __( 'Student name (sample)', 'tasued-lis' ) );
		$this->field( 'role', __( 'Role', 'tasued-lis' ), __( '400 Level, BLIS', 'tasued-lis' ) );
		$this->field( 'photo', __( 'Photo (optional)', 'tasued-lis' ), array( 'url' => '' ), 'media' );
		$this->end_controls_section();
		$this->add_layout_controls( array( 'width' => 'medium', 'pt' => 'm', 'pb' => 'm' ) );
	}
	protected function render() {
		$s     = $this->get_settings_for_display();
		$photo = ! empty( $s['photo']['url'] ) || ! empty( $s['photo']['id'] ) ? tl_image( $s['photo'], $s['name'], '', 'thumbnail' ) : '';
		$this->open_section( $s, 'tl-quote-w' );
		echo '<figure class="tl-quote' . ( $photo ? ' has-photo' : '' ) . ' tl-reveal">' . ( $photo ? '<div class="tl-quote__photo">' . $photo . '</div>' : '' ) . '<div><blockquote>' . tl_icon( 'quote', 32 ) . '<p>' . esc_html( tl_tokens( $s['quote'] ) ) . '</p></blockquote><figcaption><cite><strong>' . esc_html( $s['name'] ) . '</strong><span>' . esc_html( $s['role'] ) . '</span></cite></figcaption></div></figure>'; // phpcs:ignore WordPress.Security.EscapeOutput
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Repository and paid download
 * ------------------------------------------------------------------- */

class TL_Repository_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-repository';
	}
	public function get_title() {
		return __( 'Research repository', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-library-open';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Repository', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Items come from Research → Student & postgraduate research and Research → Publications. Visitors can search, browse by collection, year, subject and access, and download open-access files.', 'tasued-lis' ) . '</p>' );
		$this->add_heading_controls( array() , true );
		$this->select( 'mode', __( 'Show', 'tasued-lis' ), array( 'full' => __( 'Full search and browse', 'tasued-lis' ), 'recent' => __( 'A list (recent or filtered)', 'tasued-lis' ) ), 'full' );
		$cols = array( '' => __( 'All collections', 'tasued-lis' ) );
		foreach ( tl_repo_collections() as $k => $c ) {
			$cols[ $k ] = $c[0];
		}
		$this->select( 'collection', __( 'Only this collection (list mode)', 'tasued-lis' ), $cols, '', array( 'condition' => array( 'mode' => 'recent' ) ) );
		$areas = array( '' => __( 'All research areas', 'tasued-lis' ) );
		foreach ( tl_terms( 'tl_area' ) as $t ) {
			$areas[ $t->slug ] = $t->name;
		}
		$this->select( 'area', __( 'Only this research area (list mode)', 'tasued-lis' ), $areas, '', array( 'condition' => array( 'mode' => 'recent' ) ) );
		$this->toggle( 'search_box', __( 'Show the search box (list mode)', 'tasued-lis' ), 'yes', array( 'condition' => array( 'mode' => 'recent' ) ) );
		$this->field( 'per_page', __( 'Items per page', 'tasued-lis' ), 10, 'number', array( 'min' => 3, 'max' => 50 ) );
		$this->end_controls_section();
		$this->add_layout_controls();
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-repo-w' );
		$this->heading( $s );
		if ( 'recent' === $s['mode'] ) {
			$q = tl_repo_query( array( 'q' => '', 'col' => $s['collection'], 'year' => '', 'area' => $s['area'], 'access' => '', 'sort' => 'newest', 'page' => 1 ), max( 1, (int) $s['per_page'] ) );
			if ( 'yes' === $s['search_box'] ) {
			echo '<form class="tl-ir-search tl-ir-search--compact" method="get" action="' . esc_url( tl_type_url( 'tl_research' ) ) . '#tl-repo" role="search"><label class="screen-reader-text" for="tl-rq-c">' . esc_html__( 'Search the repository', 'tasued-lis' ) . '</label>' . tl_icon( 'search', 20 ) . '<input id="tl-rq-c" type="search" name="rq" placeholder="' . esc_attr__( 'Search theses, dissertations, projects and publications', 'tasued-lis' ) . '"><button class="tl-btn tl-btn--primary" type="submit">' . esc_html__( 'Search', 'tasued-lis' ) . '</button></form>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '<div class="tl-ir-recent">';
			if ( ! $q->have_posts() ) {
				echo tl_empty( __( 'Items will appear here as they are added to the repository.', 'tasued-lis' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			foreach ( $q->posts as $p ) {
				echo tl_card_repo( $p ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div>';
		} else {
			echo tl_repository_html( max( 3, (int) $s['per_page'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		$this->close_section();
	}
}

class TL_Buy_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-buy';
	}
	public function get_title() {
		return __( 'Paid download (buy box)', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-price-table';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Paid download', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Price, file and contents come from the project’s “Sell the full content” box (Projects). Payment keys: Appearance → Department Profile → Payments.', 'tasued-lis' ) . '</p>' );
		$this->add_heading_controls( array( 'title' => __( 'Get the full collection', 'tasued-lis' ) ) );
		$choices = array( '' => __( 'First project on sale', 'tasued-lis' ) );
		foreach ( get_posts( array( 'post_type' => 'tl_project', 'numberposts' => 50 ) ) as $p ) {
			$choices[ (string) $p->ID ] = $p->post_title;
		}
		$this->select( 'project', __( 'Project', 'tasued-lis' ), $choices, '' );
		$this->end_controls_section();
		$this->add_layout_controls( array( 'bg' => 'tint' ) );
	}
	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = (int) $s['project'];
		if ( ! $id ) {
			$on = get_posts( array( 'post_type' => 'tl_project', 'numberposts' => 1, 'meta_key' => '_tl_price', 'meta_compare' => '!=', 'meta_value' => '' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			$id = $on ? $on[0]->ID : 0;
		}
		$this->open_section( $s, 'tl-buy-w' );
		$this->heading( $s );
		echo tl_buy_box( $id ); // phpcs:ignore WordPress.Security.EscapeOutput
		$this->close_section();
	}
}

class TL_Councils_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-councils';
	}
	public function get_title() {
		return __( 'Student executive councils', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-person';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Councils', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Councils come from Students & Alumni → Student Executive Councils: one record per session, with the president’s photo and the list of executives.', 'tasued-lis' ) . '</p>' );
		$this->add_heading_controls( array( 'title' => __( 'Student executive councils', 'tasued-lis' ) ) );
		$this->field( 'count', __( 'How many sessions', 'tasued-lis' ), 8, 'number', array( 'min' => 1, 'max' => 50 ) );
		$this->end_controls_section();
		$this->add_layout_controls();
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$q = get_posts( array( 'post_type' => 'tl_council', 'numberposts' => max( 1, (int) $s['count'] ), 'meta_key' => '_tl_session', 'orderby' => 'meta_value', 'order' => 'DESC' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$this->open_section( $s, 'tl-councils-w' );
		$this->heading( $s );
		echo $q ? tl_grid( implode( '', array_map( 'tl_card_council', $q ) ), 4 ) : tl_empty( __( 'Executive councils will appear here.', 'tasued-lis' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		$this->close_section();
	}
}

class TL_Donate_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-donate';
	}
	public function get_title() {
		return __( 'Donation box', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-heart';
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Donation', 'tasued-lis' ) ) );
		$this->note( 'hint', '<p>' . esc_html__( 'Online gifts use Paystack (Appearance → Department Profile → Payments). Bank details shown here are added on the same tab. Gifts are listed under Payments in the admin.', 'tasued-lis' ) . '</p>' );
		$this->add_heading_controls( array( 'title' => __( 'Make a gift', 'tasued-lis' ) ) );
		$this->field( 'amounts', __( 'Suggested amounts (naira, comma separated)', 'tasued-lis' ), '5000, 10000, 25000, 50000' );
		$this->end_controls_section();
		$this->add_layout_controls( array( 'bg' => 'tint' ) );
	}
	protected function render() {
		$s       = $this->get_settings_for_display();
		$amounts = array_values( array_filter( array_map( 'absint', explode( ',', (string) $s['amounts'] ) ) ) );
		$this->open_section( $s, 'tl-donate-w' );
		$this->heading( $s );
		echo tl_donate_html( $amounts ? $amounts : array( 5000, 10000, 25000, 50000 ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		$this->close_section();
	}
}

/* ---------------------------------------------------------------------
 * Downloads (templates, forms, guides)
 * ------------------------------------------------------------------- */

class TL_Downloads_Widget extends TL_Widget_Base {
	public function get_name() {
		return 'tl-downloads';
	}
	public function get_title() {
		return __( 'Downloads (templates and files)', 'tasued-lis' );
	}
	public function get_icon() {
		return 'eicon-download-button';
	}
	public function get_keywords() {
		return array( 'download', 'template', 'file', 'docx', 'pdf', 'cv' );
	}
	protected function register_controls() {
		$this->start_controls_section( 'section_text', array( 'label' => __( 'Heading', 'tasued-lis' ) ) );
		$this->add_heading_controls( array( 'title' => __( 'Downloads', 'tasued-lis' ) ) );
		$this->select( 'cols', __( 'Columns', 'tasued-lis' ), array( '2' => '2', '3' => '3', '4' => '4' ), '3' );
		$this->end_controls_section();
		$this->start_controls_section( 'section_items', array( 'label' => __( 'Files', 'tasued-lis' ) ) );
		$this->repeater(
			'items',
			__( 'Files', 'tasued-lis' ),
			array(
				'title'   => array( __( 'Title', 'tasued-lis' ), Controls_Manager::TEXT ),
				'tag'     => array( __( 'Label (e.g. Best for academic libraries)', 'tasued-lis' ), Controls_Manager::TEXT ),
				'text'    => array( __( 'Short description', 'tasued-lis' ), Controls_Manager::TEXTAREA ),
				'file'    => array( __( 'File (Word, PDF…)', 'tasued-lis' ), Controls_Manager::MEDIA, array( 'media_types' => array( 'application', 'image' ) ) ),
				'preview' => array( __( 'Preview image (optional)', 'tasued-lis' ), Controls_Manager::MEDIA ),
				'button'  => array( __( 'Button text', 'tasued-lis' ), Controls_Manager::TEXT, array( 'default' => __( 'Download', 'tasued-lis' ) ) ),
			),
			array(),
			'{{{ title }}}'
		);
		$this->end_controls_section();
		$this->add_layout_controls();
	}
	protected function render() {
		$s = $this->get_settings_for_display();
		$this->open_section( $s, 'tl-downloads-w' );
		$this->heading( $s );
		echo '<div class="tl-grid tl-grid--' . esc_attr( $this->pick( (string) $s['cols'], array( '3', '2', '4' ) ) ) . ' tl-downloads">';
		foreach ( (array) $s['items'] as $it ) {
			$id   = ! empty( $it['file']['id'] ) ? (int) $it['file']['id'] : 0;
			$url  = $id ? wp_get_attachment_url( $id ) : ( ! empty( $it['file']['url'] ) ? $it['file']['url'] : '' );
			if ( ! $url ) {
				continue;
			}
			$path = $id ? get_attached_file( $id ) : '';
			$ext  = strtoupper( pathinfo( wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
			$size = $path && file_exists( $path ) ? size_format( filesize( $path ), 0 ) : '';
			$prev = ! empty( $it['preview']['id'] ) ? wp_get_attachment_image( (int) $it['preview']['id'], 'medium_large', false, array( 'class' => 'tl-download__img', 'alt' => '', 'loading' => 'lazy' ) ) : '';
			echo '<article class="tl-download tl-reveal">';
			if ( $prev ) {
				echo '<div class="tl-download__media">' . $prev . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '<div class="tl-download__body">';
			if ( ! empty( $it['tag'] ) ) {
				echo tl_pill( $it['tag'] ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '<h3 class="tl-download__title">' . esc_html( $it['title'] ) . '</h3>';
			if ( ! empty( $it['text'] ) ) {
				echo '<p>' . esc_html( $it['text'] ) . '</p>';
			}
			echo '<p class="tl-download__meta">' . tl_icon( 'file-text', 15 ) . esc_html( trim( $ext . ( $size ? ' · ' . $size : '' ) ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
			/* translators: 1: file title 2: format */
			echo '<a class="tl-btn tl-btn--primary tl-btn--sm" href="' . esc_url( $url ) . '" download aria-label="' . esc_attr( sprintf( __( 'Download %1$s (%2$s)', 'tasued-lis' ), $it['title'], $ext ) ) . '">' . esc_html( $it['button'] ? $it['button'] : __( 'Download', 'tasued-lis' ) ) . tl_icon( 'download', 16 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '</div></article>';
		}
		echo '</div>';
		$this->close_section();
	}
}
