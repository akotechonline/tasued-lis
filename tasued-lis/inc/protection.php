<?php
/**
 * Content protection: the site stays free to read, share and cite, but AI training
 * crawlers, site-copying tools and bulk scrapers are refused, and the department's
 * rights are stated in machine-readable form.
 *
 * Switch it off in Appearance → Department Profile → Search & display.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_protect_on() {
	return '0' !== (string) tl_opt( 'protect_content' );
}

/**
 * Crawlers that collect pages to train AI models or to copy whole sites. Search engines
 * (Googlebot, Bingbot), link previews (WhatsApp, Facebook, X, LinkedIn) and visitors
 * are not affected.
 */
function tl_protect_bots() {
	return array(
		// AI training and AI answer crawlers.
		'GPTBot', 'ChatGPT-User', 'OAI-SearchBot', 'ClaudeBot', 'Claude-Web', 'Claude-User', 'Claude-SearchBot', 'anthropic-ai', 'CCBot', 'Google-Extended', 'GoogleOther', 'Applebot-Extended', 'Bytespider', 'PerplexityBot', 'Perplexity-User', 'Amazonbot', 'meta-externalagent', 'meta-externalfetcher', 'FacebookBot', 'Diffbot', 'cohere-ai', 'cohere-training-data-crawler', 'AI2Bot', 'Ai2Bot-Dolma', 'YouBot', 'Timpibot', 'ImagesiftBot', 'Omgilibot', 'Omgili', 'img2dataset', 'Kangaroo Bot', 'PanguBot', 'Webzio-Extended', 'MistralAI-User', 'DuckAssistBot', 'iaskspider', 'TikTokSpider', 'VelenPublicWebCrawler', 'Scrapy', 'SemrushBot-OCOB', 'FriendlyCrawler', 'Sidetrade indexer bot',
		// Tools that download a whole website.
		'HTTrack', 'WebCopier', 'WebZIP', 'Offline Explorer', 'Teleport', 'SiteSnagger', 'WebStripper', 'WebReaper', 'Website Quester', 'Wget',
	);
}

/* robots.txt: polite crawlers stop here (used once the site has its own domain). */
add_filter(
	'robots_txt',
	function ( $output ) {
		if ( ! tl_protect_on() ) {
			return $output;
		}
		$rules = "\n# AI training and site-copying crawlers are not permitted.\n";
		foreach ( tl_protect_bots() as $bot ) {
			$rules .= 'User-agent: ' . $bot . "\nDisallow: /\n\n";
		}
		return $output . $rules;
	},
	20
);

/* Server rules: crawlers that ignore robots.txt are refused (added to the security block). */
function tl_protect_htaccess_rules() {
	if ( ! tl_protect_on() ) {
		return array();
	}
	$names = array_map(
		function ( $b ) {
			return str_replace( array( '.', ' ' ), array( '\\.', '\\s' ), $b );
		},
		array_diff( tl_protect_bots(), array( 'Google-Extended', 'Applebot-Extended', 'Webzio-Extended' ) ) // Robots tokens, not real visitors.
	);
	$host  = preg_quote( preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) ), '' );
	return array(
		'<IfModule mod_rewrite.c>',
		'RewriteEngine On',
		'# AI crawlers and site copiers.',
		'RewriteCond %{HTTP_USER_AGENT} (' . implode( '|', $names ) . ') [NC]',
		'RewriteRule .* - [F,L]',
		'# Images may not be shown on other websites (search engines and social previews still can).',
		'RewriteCond %{HTTP_REFERER} !^$',
		'RewriteCond %{HTTP_REFERER} !^https?://([^/]+\.)?' . $host . '/ [NC]',
		'RewriteCond %{HTTP_REFERER} !(google|bing|yahoo|duckduckgo|facebook|whatsapp|twitter|x\.com|linkedin|instagram|t\.co)\. [NC]',
		'RewriteRule \.(jpe?g|png|gif|webp|avif)$ - [F,NC,L]',
		'</IfModule>',
	);
}
add_filter(
	'tl_security_root_rules',
	function ( $rules ) {
		return array_merge( $rules, tl_protect_htaccess_rules() );
	}
);

/* Rules are rewritten as soon as the setting changes. */
add_action(
	'update_option_tl_profile',
	function () {
		if ( function_exists( 'tl_sec_write_rules' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			tl_sec_write_rules( true );
		}
	}
);

/* "noai, noimageai" and a text-and-data-mining reservation on every page and file. */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( tl_protect_on() ) {
			$robots['noai']      = true;
			$robots['noimageai'] = true;
		}
		return $robots;
	},
	20
);

function tl_protect_headers() {
	if ( ! tl_protect_on() || headers_sent() ) {
		return;
	}
	header( 'X-Robots-Tag: noai, noimageai', false );
	header( 'tdm-reservation: 1' );
	$terms = tl_protect_terms_url();
	if ( $terms ) {
		header( 'tdm-policy: ' . esc_url_raw( $terms ) );
	}
}
add_action( 'send_headers', 'tl_protect_headers' );

function tl_protect_terms_url() {
	foreach ( array( 'terms-of-use', 'terms', 'copyright' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}
	return (int) get_option( 'wp_page_for_privacy_policy' ) ? get_permalink( (int) get_option( 'wp_page_for_privacy_policy' ) ) : '';
}

/* Copyright stated for search engines and in the page head. */
add_action(
	'wp_head',
	function () {
		if ( ! tl_protect_on() ) {
			return;
		}
		$owner = tl_opt( 'department' ) . ', ' . tl_opt( 'university' );
		echo '<meta name="copyright" content="' . esc_attr( '© ' . wp_date( 'Y' ) . ' ' . $owner ) . '">' . "\n";
		echo '<meta name="tdm-reservation" content="1">' . "\n";
	},
	4
);

/* ---------------------------------------------------------------------
 * Bulk copying through the back doors
 * ------------------------------------------------------------------- */

/**
 * The REST API can list every page and post in one request. Visitors and the editor
 * do not need it while logged out, so the content lists are closed to anonymous use.
 */
add_filter(
	'rest_authentication_errors',
	function ( $result ) {
		if ( ! empty( $result ) || ! tl_protect_on() || is_user_logged_in() ) {
			return $result;
		}
		$route = isset( $GLOBALS['wp']->query_vars['rest_route'] ) ? (string) $GLOBALS['wp']->query_vars['rest_route'] : '';
		if ( '' === $route && isset( $_SERVER['REQUEST_URI'] ) ) {
			$route = (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
			$route = substr( $route, strpos( $route, '/' . rest_get_url_prefix() ) + strlen( rest_get_url_prefix() ) + 1 );
		}
		if ( preg_match( '#^/?wp/v2/#', $route ) ) {
			return new WP_Error( 'tl_rest_closed', __( 'This content is available on the website itself.', 'tasued-lis' ), array( 'status' => 401 ) );
		}
		return $result;
	}
);

/* Feeds carry a summary and a link back, not the full text. */
add_filter(
	'pre_option_rss_use_excerpt',
	function ( $v ) {
		return tl_protect_on() ? 1 : $v;
	}
);
add_filter(
	'the_excerpt_rss',
	function ( $text ) {
		if ( ! tl_protect_on() ) {
			return $text;
		}
		/* translators: 1: link 2: owner */
		return $text . ' ' . sprintf( __( 'Read the full story at %1$s. © %2$s.', 'tasued-lis' ), get_permalink(), tl_opt( 'department' ) . ', ' . tl_opt( 'university_short' ) );
	}
);

/**
 * Scrapers fetch hundreds of pages a minute; people do not. More than 120 page requests
 * a minute from one address (outside search engines and logged-in users) gets a short
 * "slow down" answer.
 */
add_action(
	'template_redirect',
	function () {
		if ( ! tl_protect_on() || is_user_logged_in() ) {
			return;
		}
		$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
		if ( preg_match( '/(Googlebot|bingbot|DuckDuckBot|YandexBot|Baiduspider|Applebot|facebookexternalhit|WhatsApp|Twitterbot|LinkedInBot|Slackbot|TelegramBot)/i', $ua ) ) {
			return;
		}
		$key   = 'tl_rate_' . md5( tl_sec_ip() . '|' . floor( time() / 60 ) );
		$count = (int) get_transient( $key ) + 1;
		set_transient( $key, $count, 90 );
		if ( $count > 120 ) {
			if ( 121 === $count ) {
				tl_sec_log( 'rate-limit', $ua );
			}
			status_header( 429 );
			header( 'Retry-After: 60' );
			nocache_headers();
			echo esc_html__( 'Too many requests. Please wait a minute and try again.', 'tasued-lis' );
			exit;
		}
	},
	0
);

/* ---------------------------------------------------------------------
 * Credit when text is copied
 * ------------------------------------------------------------------- */

/**
 * Copying stays allowed (students quote and cite the site). Longer passages carry a
 * source line so the department is credited wherever the text is pasted.
 */
add_action(
	'wp_footer',
	function () {
		if ( ! tl_protect_on() ) {
			return;
		}
		$owner = '© ' . tl_opt( 'department' ) . ', ' . tl_opt( 'university' );
		?>
<script>document.addEventListener('copy',function(e){var s=window.getSelection();if(!s||!e.clipboardData)return;var t=s.toString();if(t.length<160)return;var n=document.activeElement;if(n&&/^(INPUT|TEXTAREA)$/.test(n.tagName))return;var src=<?php echo wp_json_encode( __( 'Source:', 'tasued-lis' ) ); ?>+' '+document.title+' – '+location.href.split('#')[0]+'\n'+<?php echo wp_json_encode( $owner ); ?>;e.clipboardData.setData('text/plain',t+'\n\n'+src);e.preventDefault();});</script>
		<?php
	},
	99
);
