<?php
/**
 * Appearance → Doruva Thema welcome screen.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;

/**
 * Slug of the optional companion plugin.
 */
const DORUVA_THEMA_COMPANION = 'doruva-starter-sites';

/**
 * Registers the theme page.
 */
function doruva_thema_admin_menu() {
	$hook = add_theme_page(
		__( 'Doruva Thema', 'doruva-thema' ),
		__( 'Doruva Thema', 'doruva-thema' ),
		'edit_theme_options',
		'doruva-thema',
		'doruva_thema_render_admin_page'
	);
	add_action( 'admin_print_styles-' . $hook, 'doruva_thema_admin_styles' );
}
add_action( 'admin_menu', 'doruva_thema_admin_menu' );

/**
 * Enqueues the page stylesheet (only on this screen).
 */
function doruva_thema_admin_styles() {
	wp_enqueue_style( 'doruva-thema-admin', get_theme_file_uri( 'assets/css/admin.css' ), array(), DORUVA_THEMA_VERSION );

	$faces = '';
	foreach ( doruva_thema_get_variations() as $variation ) {
		foreach ( $variation['fonts'] as $font ) {
			$faces .= sprintf(
				'@font-face{font-family:"%1$s";src:url("%2$s") format("woff2");font-weight:%3$s;font-style:normal;font-display:swap}',
				esc_attr( $font['family'] ),
				esc_url( $font['url'] ),
				esc_attr( $font['weight'] )
			);
		}
	}
	wp_add_inline_style( 'doruva-thema-admin', $faces );
}

/**
 * Describes the bundled style variations and their matching starter sites.
 *
 * @return array[]
 */
function doruva_thema_get_variations() {
	$meta = array(
		'kerte'      => array(
			'demo'     => __( 'Management consultancy', 'doruva-thema' ),
			'category' => __( 'Corporate', 'doruva-thema' ),
			'text'     => __( 'Editorial and confident: petrol and amber tones, Newsreader with Geist and Geist Mono, a framed hero with key figures, contour section edges, case studies and an explicit fee model.', 'doruva-thema' ),
		),
		'mesnet'     => array(
			'demo'     => __( 'Engineering and contracting group', 'doruva-thema' ),
			'category' => __( 'Engineering', 'doruva-thema' ),
			'text'     => __( 'Precision and scale: concrete, steel and graphite with one signal orange, condensed Archivo with JetBrains Mono for data, blueprint grids, truss section edges, project data sheets, a filterable project grid, a safety dashboard, job listings and a drawn office map.', 'doruva-thema' ),
		),
		'zivana'     => array(
			'demo'     => __( 'Furniture workshop', 'doruva-thema' ),
			'category' => __( 'Furniture', 'doruva-thema' ),
			'text'     => __( 'Material and craft: walnut, linen and clay tones, Brygada 1918 with Instrument Sans, a measured-drawing emphasis, dovetail section edges, product cards with a second angle, finish swatches and dimension sheets.', 'doruva-thema' ),
		),
		'hasiye'     => array(
			'demo'     => __( 'Culture and ideas magazine', 'doruva-thema' ),
			'category' => __( 'Magazine', 'doruva-thema' ),
			'text'     => __( 'Print heritage on the web: newsprint and ink with one duplicator violet, a condensed Noto Serif Display with Faustina for long reads and Schibsted Grotesk for kickers, a cover-story front, issue contents, a mixed-size story grid, sidenotes in the margin, issue covers, author pages and a reading-progress bar.', 'doruva-thema' ),
		),
		'mevsimlik'  => array(
			'demo'     => __( 'Personal blog', 'doruva-thema' ),
			'category' => __( 'Blog', 'doruva-thema' ),
			'text'     => __( 'A field notebook from a small Aegean town: notebook paper and fountain-pen ink with one indigo and a red pen for handwritten notes, Alegreya with Alegreya Sans and a sparing Caveat hand, taped photos, a now page, a reading list, a year-by-year archive timeline, series and a photo diary.', 'doruva-thema' ),
		),
		'hamle'      => array(
			'demo'     => __( 'Brand and digital product studio', 'doruva-thema' ),
			'category' => __( 'Creative', 'doruva-thema' ),
			'text'     => __( 'Award-site energy, editor-safe: paper and ink with a signature lime and an ultra blue, oversized Bricolage Grotesque with DM Mono labels, a kinetic headline, a work grid with a second frame on hover and a pointer label, word and client marquees, still reels, case studies with credits, and a drawn awards list.', 'doruva-thema' ),
		),
		'revak'      => array(
			'demo'     => __( 'Architecture and urban design office', 'doruva-thema' ),
			'category' => __( 'Architecture', 'doruva-thema' ),
			'text'     => __( 'Quiet and precise, like a gallery: lime plaster, travertine and basalt with one muted oxide, Spectral in light weights with Albert Sans, large calm photographs, hand-drafted plans and sections in a tabbed drawing viewer with scale bars and north arrows, a filterable project index table, a material palette and project data panels.', 'doruva-thema' ),
		),
		'cira'       => array(
			'demo'     => __( 'Restaurant and meyhane', 'doruva-thema' ),
			'category' => __( 'Restaurant', 'doruva-thema' ),
			'text'     => __( 'Appetite and evening light: tahini, pepper red and aubergine night with an ember glow, Young Serif with Karla, a home page that turns from dusk to night as it scrolls, a menu set like a printed one with prices, diet and allergen markers, a reservation band with a live open-now line, a WhatsApp booking form, a sticky booking bar on phones, tasting nights and opening hours.', 'doruva-thema' ),
		),
		'argac'      => array(
			'demo'     => __( 'Fashion label', 'doruva-thema' ),
			'category' => __( 'Fashion', 'doruva-thema' ),
			'text'     => __( 'Editorial and image-led: raw cloth, soot ink and one plum dye with a buckthorn yellow on charcoal, a sharp Gloock Didone with Jost, asymmetric campaign layouts, a lookbook viewer with look numbers, product pages with fabric, fit and care, a size guide with a cm / inch switch, a traceability panel and a stockists list.', 'doruva-thema' ),
		),
		'ayar'       => array(
			'demo'     => __( 'B2B software product', 'doruva-thema' ),
			'category' => __( 'Technology', 'doruva-thema' ),
			'text'     => __( 'A modern product site: chalk and forest ink with one emerald and a vermilion "now line", wide Funnel Display with Funnel Sans and Martian Mono timestamps, time-ruler section edges, drawn SVG product screens in browser and phone frames, a tabbed product tour, a price table with a monthly / yearly switch that works without JavaScript, a feature comparison matrix, filterable integrations, a changelog and a status strip.', 'doruva-thema' ),
		),
		'pus'        => array(
			'demo'     => __( 'Photographer and photography studio', 'doruva-thema' ),
			'category' => __( 'Portfolio', 'doruva-thema' ),
			'text'     => __( 'The photographs are the hero: near-monochrome paper and graphite with one chinagraph red, light Host Grotesk with Fragment Mono captions like wall labels, square corners, paper and darkroom viewing modes that meet in a band of haze, series as paced sequences with a full-screen viewer (arrow keys, Esc) and a contact-sheet view that works without JavaScript, grease-pencil contact sheets and a print editions table with enquiry links.', 'doruva-thema' ),
		),
		'civil'      => array(
			'demo'     => __( 'Content creator and influencer', 'doruva-thema' ),
			'category' => __( 'Influencer & content creator', 'doruva-thema' ),
			'text'     => __( 'Clean, airy and confident: a white base with one rose-to-coral signature gradient, navy ink, Plus Jakarta Sans with DM Sans, people photos in arch and circle frames with floating stat chips, white cards with soft shadows, a followers-per-platform strip, a vertical reels rail, a feed grid with a lightbox, discount codes with a copy button, media kit progress bars, a separate link-in-bio page and a navy footer.', 'doruva-thema' ),
		),
		'aheste'     => array(
			'demo'     => __( 'Medical clinic', 'doruva-thema' ),
			'category' => __( 'Health', 'doruva-thema' ),
			'text'     => __( 'Warm and calm: olive and linen tones, a soft serif with 18 px body text, a split hero, doctor profiles, opening hours and a transparent package comparison.', 'doruva-thema' ),
		),
	);

	$out = array();
	foreach ( $meta as $slug => $info ) {
		$file = get_theme_file_path( 'styles/' . $slug . '.json' );
		if ( ! file_exists( $file ) ) {
			continue;
		}
		$json = wp_json_file_decode( $file, array( 'associative' => true ) );
		if ( ! is_array( $json ) ) {
			continue;
		}
		$colors = array();
		foreach ( (array) ( $json['settings']['color']['palette'] ?? array() ) as $color ) {
			$colors[ $color['slug'] ] = $color['color'];
		}
		$families = array();
		$fonts    = array();
		foreach ( (array) ( $json['settings']['typography']['fontFamilies'] ?? array() ) as $family ) {
			$families[ $family['slug'] ] = $family['fontFamily'];
			foreach ( (array) ( $family['fontFace'] ?? array() ) as $face ) {
				if ( 'normal' !== ( $face['fontStyle'] ?? 'normal' ) || empty( $face['src'][0] ) ) {
					continue;
				}
				$fonts[] = array(
					'family' => $face['fontFamily'],
					'weight' => $face['fontWeight'] ?? '400',
					'url'    => get_theme_file_uri( str_replace( 'file:./', '', $face['src'][0] ) ),
				);
			}
		}
		$out[ $slug ] = array_merge(
			$info,
			array(
				'slug'     => $slug,
				'title'    => $json['title'] ?? $slug,
				'colors'   => $colors,
				'families' => $families,
				'fonts'    => $fonts,
			)
		);
	}

	/**
	 * Filters the style variations shown on the theme page.
	 *
	 * The companion plugin uses this to add preview images.
	 *
	 * @param array $out Variations keyed by slug.
	 */
	return apply_filters( 'doruva_thema_variations', $out );
}

/**
 * Returns the state of the companion plugin: active, installed or missing.
 *
 * @return string
 */
function doruva_thema_companion_state() {
	$file = DORUVA_THEMA_COMPANION . '/' . DORUVA_THEMA_COMPANION . '.php';
	if ( ! function_exists( 'is_plugin_active' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	if ( is_plugin_active( $file ) ) {
		return 'active';
	}
	if ( file_exists( WP_PLUGIN_DIR . '/' . $file ) ) {
		return 'installed';
	}
	return 'missing';
}

/**
 * Renders the companion plugin call to action.
 */
function doruva_thema_companion_button() {
	$state = doruva_thema_companion_state();
	$file  = DORUVA_THEMA_COMPANION . '/' . DORUVA_THEMA_COMPANION . '.php';

	if ( 'active' === $state ) {
		printf( '<a class="dt-btn dt-btn--primary" href="%s">%s</a>', esc_url( admin_url( 'themes.php?page=doruva-starter-sites' ) ), esc_html__( 'Open Starter Sites', 'doruva-thema' ) );
		return;
	}
	if ( 'installed' === $state ) {
		if ( current_user_can( 'activate_plugins' ) ) {
			$url = wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $file ) ), 'activate-plugin_' . $file );
			printf( '<a class="dt-btn dt-btn--primary" href="%s">%s</a>', esc_url( $url ), esc_html__( 'Activate Doruva Starter Sites', 'doruva-thema' ) );
		}
		return;
	}
	if ( current_user_can( 'install_plugins' ) ) {
		$url = admin_url( 'plugin-install.php?s=' . rawurlencode( 'Doruva Starter Sites' ) . '&tab=search&type=term' );
		printf( '<a class="dt-btn dt-btn--primary" href="%s">%s</a>', esc_url( $url ), esc_html__( 'Install Doruva Starter Sites', 'doruva-thema' ) );
	}
}

/**
 * Prints the inline SVG logo mark.
 */
function doruva_thema_logo_mark() {
	echo '<svg class="dt-mark" width="32" height="32" viewBox="0 0 32 32" aria-hidden="true" focusable="false"><rect width="32" height="32" rx="7" fill="#0F172A"/><path d="M10 8h6.5a8 8 0 0 1 0 16H10z" fill="none" stroke="#5EEAD4" stroke-width="2.5"/><circle cx="16.5" cy="16" r="2.5" fill="#5EEAD4"/></svg>';
}

/**
 * Renders the page.
 */
function doruva_thema_render_admin_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$variations = doruva_thema_get_variations();
	$state      = doruva_thema_companion_state();
	$editor     = admin_url( 'site-editor.php' );
	?>
	<div class="wrap dt-wrap">
		<h1 class="screen-reader-text"><?php esc_html_e( 'Doruva Thema', 'doruva-thema' ); ?></h1>

		<header class="dt-top">
			<div class="dt-brand">
				<?php doruva_thema_logo_mark(); ?>
				<span class="dt-brand__name"><?php esc_html_e( 'Doruva Thema', 'doruva-thema' ); ?></span>
				<span class="dt-chip"><?php echo esc_html( 'v' . DORUVA_THEMA_VERSION ); ?></span>
			</div>
			<nav class="dt-top__links" aria-label="<?php esc_attr_e( 'Theme resources', 'doruva-thema' ); ?>">
				<a href="<?php echo esc_url( __( 'https://doruva.com/en/products/wordpress-themes/doruva-thema/docs/', 'doruva-thema' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Documentation', 'doruva-thema' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'doruva-thema' ); ?></span></a>
				<a href="<?php echo esc_url( 'https://wordpress.org/support/theme/doruva-thema/' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Support', 'doruva-thema' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'doruva-thema' ); ?></span></a>
			</nav>
		</header>

		<section class="dt-hero">
			<div class="dt-hero__text">
				<p class="dt-eyebrow"><?php esc_html_e( 'Welcome', 'doruva-thema' ); ?></p>
				<h2 class="dt-hero__title"><?php esc_html_e( 'One theme, thirteen distinct personalities.', 'doruva-thema' ); ?></h2>
				<p class="dt-hero__lead"><?php esc_html_e( 'Doruva Thema is a block theme. Everything — header, footer, colours, fonts and page layouts — is edited visually in the Site Editor. Pick a style variation to change the whole look in one click, then start from the patterns.', 'doruva-thema' ); ?></p>
				<div class="dt-actions">
					<a class="dt-btn dt-btn--primary" href="<?php echo esc_url( $editor ); ?>"><?php esc_html_e( 'Open the Site Editor', 'doruva-thema' ); ?></a>
					<a class="dt-btn" href="<?php echo esc_url( add_query_arg( 'p', '/styles', $editor ) ); ?>"><?php esc_html_e( 'Browse styles', 'doruva-thema' ); ?></a>
					<a class="dt-btn" href="<?php echo esc_url( add_query_arg( 'p', '/pattern', $editor ) ); ?>"><?php esc_html_e( 'View patterns', 'doruva-thema' ); ?></a>
				</div>
			</div>
			<ol class="dt-steps">
				<li><strong><?php esc_html_e( 'Choose a style', 'doruva-thema' ); ?></strong><span><?php esc_html_e( 'Site Editor → Styles → pick one of the thirteen variations.', 'doruva-thema' ); ?></span></li>
				<li><strong><?php esc_html_e( 'Set your identity', 'doruva-thema' ); ?></strong><span><?php esc_html_e( 'Add a logo and site icon, then adjust the accent colour.', 'doruva-thema' ); ?></span></li>
				<li><strong><?php esc_html_e( 'Build pages from patterns', 'doruva-thema' ); ?></strong><span><?php esc_html_e( 'Heroes, services, team, pricing, FAQ and more — all under “Doruva”.', 'doruva-thema' ); ?></span></li>
			</ol>
		</section>

		<section class="dt-section" aria-labelledby="dt-starters">
			<div class="dt-section__head">
				<div>
					<p class="dt-eyebrow"><?php esc_html_e( 'Starter sites', 'doruva-thema' ); ?></p>
					<h2 id="dt-starters" class="dt-section__title"><?php esc_html_e( 'Style variations and their starter sites', 'doruva-thema' ); ?></h2>
				</div>
				<p class="dt-section__note"><?php esc_html_e( 'Each style variation has a matching starter site with pages, posts, menus and images. Style variations work without any plugin; importing the full starter site uses the optional Doruva Starter Sites plugin.', 'doruva-thema' ); ?></p>
			</div>

			<ul class="dt-grid">
				<?php foreach ( $variations as $v ) : ?>
					<?php
					$c       = $v['colors'];
					$heading = $v['families']['heading'] ?? 'serif';
					$body    = $v['families']['body'] ?? 'sans-serif';
					$style   = sprintf(
						'--dt-bg:%1$s;--dt-fg:%2$s;--dt-accent:%3$s;--dt-surface:%4$s;--dt-heading:%5$s;--dt-body:%6$s;',
						$c['base'] ?? '#fff',
						$c['contrast'] ?? '#111',
						$c['accent'] ?? '#333',
						$c['surface'] ?? '#eee',
						$heading,
						$body
					);
					?>
					<li class="dt-card">
						<div class="dt-card__preview">
							<?php if ( ! empty( $v['image'] ) ) : ?>
								<img src="<?php echo esc_url( $v['image'] ); ?>" alt="" loading="lazy" width="600" height="420">
							<?php else : ?>
								<div class="dt-specimen" style="<?php echo esc_attr( $style ); ?>" aria-hidden="true">
									<span class="dt-specimen__aa">Aa</span>
									<span class="dt-specimen__line"><?php echo esc_html( $v['title'] ); ?></span>
									<span class="dt-specimen__body"><?php echo esc_html( 'Ağaç, ışık, gölge — Şile’den İzmir’e çözüm.' ); ?></span>
									<span class="dt-specimen__swatches">
										<?php foreach ( array( 'contrast', 'accent', 'surface', 'line' ) as $sw ) : ?>
											<?php if ( isset( $c[ $sw ] ) ) : ?>
												<i style="background:<?php echo esc_attr( $c[ $sw ] ); ?>"></i>
											<?php endif; ?>
										<?php endforeach; ?>
									</span>
								</div>
							<?php endif; ?>
						</div>
						<div class="dt-card__body">
							<p class="dt-card__meta"><span class="dt-chip"><?php echo esc_html( $v['category'] ); ?></span> <?php echo esc_html( $v['demo'] ); ?></p>
							<h3 class="dt-card__title"><?php echo esc_html( $v['title'] ); ?></h3>
							<p class="dt-card__text"><?php echo esc_html( $v['text'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="dt-split">
			<div class="dt-panel">
				<p class="dt-eyebrow"><?php esc_html_e( 'Style variations', 'doruva-thema' ); ?></p>
				<h2 class="dt-panel__title"><?php esc_html_e( 'How variations work', 'doruva-thema' ); ?></h2>
				<p><?php esc_html_e( 'A style variation changes colours, font pairing, type scale and a few details such as button shape. Your content stays exactly where it is, so you can try them all safely.', 'doruva-thema' ); ?></p>
				<ul class="dt-list">
					<li><?php esc_html_e( 'Open Appearance → Editor → Styles and click a variation.', 'doruva-thema' ); ?></li>
					<li><?php esc_html_e( 'Fine-tune colours and typography; changes are saved as your own global styles.', 'doruva-thema' ); ?></li>
					<li><?php esc_html_e( 'All fonts are self-hosted and include Turkish characters. Nothing is loaded from external servers.', 'doruva-thema' ); ?></li>
				</ul>
				<a class="dt-btn" href="<?php echo esc_url( add_query_arg( 'p', '/styles', $editor ) ); ?>"><?php esc_html_e( 'Open Styles', 'doruva-thema' ); ?></a>
			</div>
			<div class="dt-panel dt-panel--ink">
				<p class="dt-eyebrow"><?php esc_html_e( 'Optional companion plugin', 'doruva-thema' ); ?></p>
				<h2 class="dt-panel__title"><?php esc_html_e( 'Import a complete starter site', 'doruva-thema' ); ?></h2>
				<p><?php esc_html_e( 'Doruva Starter Sites imports the pages, posts, menus, images and matching style of any starter site in one click — and can remove the imported content again. The theme works perfectly without it.', 'doruva-thema' ); ?></p>
				<div class="dt-actions">
					<?php doruva_thema_companion_button(); ?>
				</div>
				<?php if ( 'active' === $state ) : ?>
					<p class="dt-small"><?php esc_html_e( 'The plugin is active.', 'doruva-thema' ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<section class="dt-section" aria-labelledby="dt-shortcuts">
			<h2 id="dt-shortcuts" class="dt-section__title"><?php esc_html_e( 'Shortcuts', 'doruva-thema' ); ?></h2>
			<ul class="dt-links">
				<li><a href="<?php echo esc_url( add_query_arg( 'p', '/wp_template_part/all', $editor ) ); ?>"><strong><?php esc_html_e( 'Headers & footers', 'doruva-thema' ); ?></strong><span><?php esc_html_e( 'Four headers and three footers ready to swap.', 'doruva-thema' ); ?></span></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'p', '/template', $editor ) ); ?>"><strong><?php esc_html_e( 'Templates', 'doruva-thema' ); ?></strong><span><?php esc_html_e( 'Blog, single post, landing page, 404 and more.', 'doruva-thema' ); ?></span></a></li>
				<li><a href="<?php echo esc_url( add_query_arg( 'p', '/navigation', $editor ) ); ?>"><strong><?php esc_html_e( 'Navigation', 'doruva-thema' ); ?></strong><span><?php esc_html_e( 'Edit menus visually.', 'doruva-thema' ); ?></span></a></li>
				<li><a href="<?php echo esc_url( admin_url( 'options-reading.php' ) ); ?>"><strong><?php esc_html_e( 'Homepage settings', 'doruva-thema' ); ?></strong><span><?php esc_html_e( 'Choose a static front page and a posts page.', 'doruva-thema' ); ?></span></a></li>
			</ul>
		</section>
	</div>
	<?php
}
