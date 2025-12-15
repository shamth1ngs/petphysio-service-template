<?php

class ServicesTMP1 {

    private static $acf_data = null;

    function __construct() {
        add_action( 'init', array( $this, 'register_shortcodes' ) );

    }
	function register_shortcodes() {
		add_shortcode( 'services_tmp1_banner_text_shortcode', array( $this, 'get_banner_text' ));
		add_shortcode( 'services_tmp1_section_2_shortcode', array( $this, 'get_section_2' ));
		add_shortcode( 'services_tmp1_section_3_shortcode', array( $this, 'get_section_3' ));
		add_shortcode( 'services_tmp1_section_4_shortcode', array( $this, 'get_section_4' ));
		add_shortcode( 'services_tmp1_section_6_shortcode', array( $this, 'get_section_6' ));
		add_shortcode( 'services_tmp1_section_7_shortcode', array( $this, 'get_section_7' ));
		add_shortcode( 'services_tmp1_section_8_shortcode', array( $this, 'get_section_8' ));
		add_shortcode( 'services_tmp1_section_9_shortcode', array( $this, 'get_section_9' ));
		add_shortcode( 'services_tmp1_section_10_shortcode', array( $this, 'get_section_10' ));
		add_shortcode( 'services_tmp1_section_11_shortcode', array( $this, 'get_section_11' ));
	}

	
function run_data_once(){
	if ( self::$acf_data !== null ){
		return;
	}

	self::$acf_data = [];

	if ( have_rows('services_template') ) {
		while ( have_rows('services_template') ) {
			the_row();
			if ( get_row_layout() === 'services_template_metabox' ) {
				self::$acf_data = [
					// Banner
					'banner_text'  => get_sub_field('banner_h1_heading'),

					// Section 2
					'section_2_bg_img' => get_sub_field('section_2_background_image'),
					'section_2_text_1_heading' => get_sub_field('section_2_text_1'),
					'section_2_text_2_heading' => get_sub_field('section_2_text_2'),

					// Section 3
					'section_3_bg_img' => get_sub_field('section_3_background_image'),
					'section_3_h2_heading' => get_sub_field('section_3_h2_heading'),
					'section_3_subtext_heading' => get_sub_field('section_3_subtext_heading'),
					'section_3_cards' => get_sub_field( 'section_3_cards' ),
					'section_3_button_text' => get_sub_field( 'section_3_button_text' ),
					'section_3_button_url' => get_sub_field( 'section_3_button_url' ),
					
					// Section 4
					'section_4_bg_img' => get_sub_field( 'section_4_background_image' ),
					'section_4_h2_heading' => get_sub_field( 'section_4_h2_heading' ),

					'section_4_image_box' => get_sub_field( 'section_4_image_box' ),
					'section_4_image_box_image' => get_sub_field( 'section_4_image_box_image' ),
					'section_4_image_box_image_title' => get_sub_field( 'section_4_image_box_image_title' ),

					'section_4_conditions_modal' => get_sub_field( 'section_4_conditions_modal' ),
					'conditions_modal_h3_heading' => get_sub_field( 'conditions_modal_h3_heading' ),
					'conditions_symptoms' => get_sub_field( 'conditions_symptoms' ),
					'conditions_symptoms_description' => get_sub_field( 'conditions_symptoms_description' ),
					'conditions_modal_text_3' => get_sub_field( 'conditions_modal_text_3' ),

					'conditions_treatment' => get_sub_field( 'conditions_treatment' ),
					'treatment_lists' => get_sub_field( 'treatment_lists' ),				

					// Section 6
					'section_6_h2_heading' => get_sub_field('section_6_h2_heading'),
					'section_6_subtext_heading' => get_sub_field('section_6_subtext_heading'),
					'section_6_container_background_image' => get_sub_field('section_6_container_background_image'),
					'section_6_list' => get_sub_field('section_6_list'),
					'section_6_button_text' => get_sub_field('section_6_button_text'),
					'section_6_button_url' => get_sub_field('section_6_button_url'),
					
					// Section 7
					'section_7_background_image' => get_sub_field('section_7_background_image'),
					'section_7_h2_heading' => get_sub_field('section_7_h2_heading'),
					'section_7_slides' => get_sub_field('section_7_slides'),
					'slide_image' => get_sub_field('slide_image'),
					'slide_text' => get_sub_field('slide_text'),
					'slide_author' => get_sub_field('slide_author'),

					// Section 8
					'section_8_h2_heading' => get_sub_field('section_8_h2_heading'),
					'section_8_subtext_heading' => get_sub_field('section_8_subtext_heading'),
					'section_8_h3_heading' => get_sub_field('section_8_h3_heading'),
					'section_8_lists' => get_sub_field('section_8_lists'),
					'section_8_right_column_image' => get_sub_field('section_8_right_column_image'),
					
					// Section 9
					'section_9_background_image' => get_sub_field('section_9_background_image'),
					'section_9_h2_heading' => get_sub_field('section_9_h2_heading'),
					'section_9_lists' => get_sub_field('section_9_lists'),
					's9_list_icon' => get_sub_field('s9_list_icon'),
					's9_list_title' => get_sub_field('s9_list_title'),
					's9_list_description' => get_sub_field('s9_list_description'),
					'section_9_button_text' => get_sub_field('section_9_button_text'),
					'section_9_button_url' => get_sub_field('section_9_button_url'),

					// Section 10
					'section_10_background_image'=>get_sub_field('section_10_background_image'),
					'section_10_h2_heading'=>get_sub_field('section_10_h2_heading'),
					'section_10_accordion'=>get_sub_field('section_10_accordion'),
					'accordion_title'=>get_sub_field('accordion_title'),
					'accordion_description'=>get_sub_field('accordion_description'),
				];

				/* ========= Section 5/11 – Pricing (supports Group or flat fields) ========= */
				// Section 5: Cost of Treatment
				$__s11 = get_sub_field('section_11_pricing'); // If you used a Group
				if ( is_array($__s11) && ! empty($__s11) ) {
					self::$acf_data['section_11_h2_heading'] = $__s11['section_11_h2_heading'] ?? '';
					self::$acf_data['section_11_h3_heading'] = $__s11['section_11_h3_heading'] ?? '';
					self::$acf_data['section_11_top_note']   = $__s11['section_11_top_note']   ?? '';
					self::$acf_data['section_11_blocks']     = $__s11['section_11_blocks']     ?? [];
				} else {
					// Fallback if fields were created flat (not wrapped in a Group)
					self::$acf_data['section_11_h2_heading'] = get_sub_field('section_11_h2_heading') ?: '';
					self::$acf_data['section_11_h3_heading'] = get_sub_field('section_11_h3_heading') ?: '';
					self::$acf_data['section_11_top_note']   = get_sub_field('section_11_top_note')   ?: '';
					self::$acf_data['section_11_blocks']     = get_sub_field('section_11_blocks')     ?: [];
				}
				/* ======================================================================== */

				break; 
			}
		}
	}
}


	function get_banner_text(){
		$this->run_data_once();
		return esc_html( self::$acf_data['banner_text'] ?? '' ) ;
	}
	
	function get_section_2( $atts ) {
		$this->run_data_once();

		$atts = shortcode_atts( [
			'param' => '',
		], $atts );

		if ( $atts['param'] === 'bg_img' ) {
			$raw = self::$acf_data['section_2_bg_img'] ?? '';

			if ( is_array( $raw ) && ! empty( $raw['url'] ) ) {
				$url = $raw['url'];
			} elseif ( is_numeric( $raw ) ) {
				$url = wp_get_attachment_image_url( (int) $raw, 'full' );
			} else {
				$url = $raw;
			}

			if ( $url ) {
				$url_esc = esc_url( $url );
				return sprintf(
					'<div class="section-2-bg-img" style="background-image:url(%1$s); background-size:cover; background-position:center;"></div>',
					$url_esc
				);
			}

			return '';
		}

		if ( $atts['param'] === 'text_1_heading' ) {
			return esc_html( self::$acf_data['section_2_text_1_heading'] ?? '' );
		}

		if ( $atts['param'] === 'text_2_heading' ) {
			return esc_html( self::$acf_data['section_2_text_2_heading'] ?? '' );
		}

		return '';
	}

	
	function get_section_3( $atts ) {
		$this->run_data_once();
		$atts = shortcode_atts( [
			'param' => '',
		], $atts );

		if ( $atts['param'] === 'bg_img' ) {
			$url = self::$acf_data['section_3_bg_img'] ?? '';
			if ( ! empty( $url ) ) {
				$image = esc_url( $url );
				return '<div class="section-3-bg-img" style="background-image:url('. $image .'); background-size:cover;"></div>';
			}
			return '';
		}

		if ( $atts['param'] === 'h2_heading' ) {
			return esc_html( self::$acf_data['section_3_h2_heading'] ?? '' );
		}

		if ( $atts['param'] === 'subtext_heading' ) {
			return esc_html( self::$acf_data['section_3_subtext_heading'] ?? '' );
		}

		if ( $atts['param'] === 'button_text' ) {
			return esc_html( self::$acf_data['section_3_button_text'] ?? '' );
		}

		if ( $atts['param'] === 'button_url' ) {
			return esc_url( self::$acf_data['section_3_button_url'] ?? '' );
		}

		if ( $atts['param'] === 'cards' ) {
			$cards = self::$acf_data['section_3_cards'] ?? [];

			if ( ! empty( $cards ) ) {
				ob_start();
				?>
				<ul class="services-card-wrapper wrapper-1">
					<?php foreach ( $cards as $card ) : ?>
						<li class="card">
							<section class="services-card">
								<?php if ( ! empty( $card['section_3_card_h3_heading'] ) ) : ?>
									<h3><?php echo esc_html( $card['section_3_card_h3_heading'] ); ?></h3>
								<?php endif; ?>

								<?php if ( ! empty( $card['section_3_card_subtext_heading'] ) ) : ?>
									<p><?php echo esc_html( $card['section_3_card_subtext_heading'] ); ?></p>
								<?php endif; ?>
							</section>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php
				return ob_get_clean();
			}

			return '';
		}

		return '';
	}
	
	function get_section_4( $atts ) {
		$this->run_data_once();
		$atts = shortcode_atts( [
			'param' => '',
		], $atts );

		if ( $atts['param'] === 'bg_img' ) {
			$url = self::$acf_data['section_4_background_image'] ?? '';
			if ( $url ) {
				$image = esc_url( $url );
				return sprintf(
					'<div class="section-4-bg-img" style="background-image:url(%1$s); background-size:cover;"></div>',
					$image
				);
			}
			return '';
		}

		if ( $atts['param'] === 'h2_heading' ) {
			return esc_html( self::$acf_data['section_4_h2_heading'] ?? '' );
		}


		if ( $atts['param'] === 'image_boxes' ) {
			$boxes    = self::$acf_data['section_4_image_box'] ?? [];
			$condsTop = self::$acf_data['section_4_conditions_modal'] ?? []; // parallel fallback
			$text3Top = self::$acf_data['conditions_modal_text_3'] ?? '';
			$treatsTop= self::$acf_data['conditions_treatment'] ?? [];

			// helpers
			$find_key_like = function(array $arr, array $candidates){
				foreach ($candidates as $k) {
					if (isset($arr[$k]) && $arr[$k] !== '' && $arr[$k] !== null) return $arr[$k];
				}
				foreach ($arr as $k => $v) {
					foreach ($candidates as $needle) {
						if (stripos($k, $needle) !== false && $v !== '' && $v !== null) return $v;
					}
				}
				return null;
			};
			$normalize_cond = function($raw){
				if (is_array($raw) && isset($raw[0]) && is_array($raw[0])) {
					foreach ($raw as $row) {
						if (!empty(array_filter($row, fn($v)=>$v!=='' && $v!==null))) return $row;
					}
					return $raw[0];
				}
				return is_array($raw) ? $raw : [];
			};
			$normalize_treats = function($value){
				// Accept: repeater rows, array of strings, or newline-separated text
				if (is_string($value)) {
					$lines = preg_split('/\r\n|\r|\n/', trim($value));
					return array_values(array_filter(array_map('trim', $lines)));
				}
				if (is_array($value)) {
					// If repeater: each row is array with a subfield
					$out = [];
					foreach ($value as $row) {
						if (is_array($row)) {
							$txt = $row['treatment_lists'] ?? $row['item'] ?? $row['text'] ?? '';
							if ($txt) $out[] = $txt;
						} elseif (is_string($row) && trim($row) !== '') {
							$out[] = trim($row);
						}
					}
					return $out;
				}
				return [];
			};

			if ( ! empty( $boxes ) ) {
				ob_start(); ?>
				<ul class="tps4-icon-grid" data-widget="section4">
					<?php foreach ( $boxes as $i => $box ) :
						// icon
						$img   = $box['section_4_image_box_image'] ?? [];
						$url   = $img['url'] ?? '';
						$alt   = $img['alt'] ?? '';
						$title = $box['section_4_image_box_image_title'] ?? ($box['title'] ?? '');

						// condition block: nested or parallel
						$rawCond = $box['section_4_conditions_modal']
								   ?? $box['conditions_modal']
								   ?? ($condsTop[$i] ?? []);
						$cond    = $normalize_cond($rawCond);
				echo '<!-- NESTED KEYS: '. esc_html( implode(',', array_keys($cond)) ) .' -->';


						// subfields
						$heading     = $find_key_like($cond, ['conditions_modal_h3_heading','h3_heading','heading','title']);
						$symptom     = $find_key_like($cond, ['conditions_symptoms','symptoms','symptom']);
						$description = $find_key_like($cond, ['conditions_symptoms_description','description','desc','details']);

						// NEW: text3 and treatments (prefer nested; fallback to top)
						$text3Local  = $find_key_like($cond, ['conditions_modal_text_3','text3','note','footer','footnote']);
						$treatsLocal = $cond['conditions_treatment'] ?? $cond['conditions_treatments'] ?? $cond['treatments'] ?? [];

						$text3   = $text3Local ?: $text3Top;
						$treats  = !empty($treatsLocal) ? $normalize_treats($treatsLocal) : $normalize_treats($treatsTop);

						$has_card = ($heading || $symptom || $description || $text3 || ! empty($treats));
						?>
						<li class="icon-box" tabindex="0">
							<?php if ( $url ) : ?>
								<div class="image-wrapper">
									<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $alt ?: $title ); ?>">
								</div>
							<?php endif; ?>

							<?php if ( $title ) : ?>
								<div class="icon-title"><?php echo esc_html( $title ); ?></div>
							<?php endif; ?>

							<?php if ( $has_card ) : ?>
								<div class="condition-item" aria-hidden="true">
									<?php if ( $heading ) : ?>
										<h4 class="condition-title"><?php echo esc_html( $heading ); ?></h4>
									<?php endif; ?>
									
									<?php if ( $symptom || $description ) : ?>
									  <p class="condition-desc">
										<?php if ( $symptom ) : ?>
										  <span class="condition-label">
											<?php echo esc_html( $symptom ); ?><?php echo $description ? ': ' : ''; ?>
										  </span>
										<?php endif; ?>

										<?php if ( $description ) : ?>
										  <span class="condition-text">
											<?php echo esc_html( $description ); ?>
										  </span>
										<?php endif; ?>
									  </p>
									<?php endif; ?>

									<?php if ( $text3 ) : ?>
										<p class="conditions-text-3"><?php echo esc_html( $text3 ); ?></p>
									<?php endif; ?>

									<?php if ( ! empty( $treats ) ) : ?>
										<ul class="section-4-treatments">
											<?php foreach ( $treats as $item ) :
												if ( $item ) : ?>
													<li class="treatment-item"><?php echo esc_html( $item ); ?></li>
												<?php endif;
											endforeach; ?>
										</ul>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<?php
							// Expanded debug
							echo '<!-- i='.(int)$i
							   .' nested='.(isset($box['section_4_conditions_modal'])?'yes':'no')
							   .' parallel='.(isset($condsTop[$i])?'yes':'no')
							   .' heading='.( $heading ? 'yes' : 'no' )
							   .' symptom='.( $symptom ? 'yes' : 'no' )
							   .' desc='.( $description ? 'yes' : 'no' )
							   .' text3_src='.( $text3Local ? 'nested' : ($text3Top ? 'top' : 'none') )
							   .' treats_src='.( !empty($treatsLocal) ? 'nested' : (!empty($treatsTop) ? 'top' : 'none') )
							   .' treats_count='.(int)count($treats)
							   .' -->';
							?>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php
				return ob_get_clean();
			}
			return '';
		}

		return '';
	}

	
	function get_section_6( $atts ) {
		$this->run_data_once();
		$atts = shortcode_atts( [
			'param' => '',
		], $atts );

		if ( $atts['param'] === 'h2_heading' ) {
			return esc_html( self::$acf_data['section_6_h2_heading'] ?? '' );
		}

		if ( $atts['param'] === 'subtext_heading' ) {
			return esc_html( self::$acf_data['section_6_subtext_heading'] ?? '' );
		}

		if ( $atts['param'] === 'bg_img' ) {
			$url = self::$acf_data['section_6_container_background_image'] ?? '';
			if ( $url ) {
				$image = esc_url( $url );
				return sprintf(
					'<div class="section-6-container-bg" style="background-image:url(%1$s); background-size:cover;"></div>',
					$image
				);
			}
			return '';
		}

		if ( $atts['param'] === 'list' ) {
			$steps = self::$acf_data['section_6_list'] ?? [];
			if ( ! empty( $steps ) ) {
				ob_start(); ?>
				<ul class="section-6-steps">
					<?php foreach ( $steps as $step ) : ?>
						<li class="step-item">
							<?php if ( ! empty( $step['list_item_title'] ) ) : ?>
								<h4 class="step-title"><?php echo esc_html( $step['list_item_title'] ); ?></h4>
							<?php endif; ?>

							<?php if ( ! empty( $step['list_item_description'] ) ) : ?>
								<p class="step-desc"><?php echo esc_html( $step['list_item_description'] ); ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php
				return ob_get_clean();
			}
			return '';
		}

		if ( $atts['param'] === 'button_text' ) {
			return esc_html( self::$acf_data['section_6_button_text'] ?? '' );
		}

		if ( $atts['param'] === 'button_url' ) {
			return esc_url( self::$acf_data['section_6_button_url'] ?? '' );
		}

		return '';
	}
	
	function get_section_7( $atts ) {
		$this->run_data_once();
		$atts = shortcode_atts( [ 'param' => '' ], $atts );
		$data = self::$acf_data;

		switch ( $atts['param'] ) {

			case 'bg_image':
				$bg = $data['section_7_background_image'] ?? '';
				$url = is_array($bg) && ! empty( $bg['url'] )
					 ? $bg['url']
					 : $bg;

				if ( $url ) {
					return sprintf(
						'<div class="section-7-bg" style="background-image:url(%1$s); background-size:cover;"></div>',
						esc_url( $url )
					);
				}
				return '';

			case 'h2_heading':
				return esc_html( $data['section_7_h2_heading'] ?? '' );

			case 'slides':
				$slides = $data['section_7_slides'] ?? [];
				if ( empty( $slides ) ) {
					return '';
				}

				ob_start(); ?>
				<div class="section-7-slider">
				  <?php foreach ( $slides as $slide ) :
					$img    = $slide['slide_image'] ?? [];
					$text   = $slide['slide_text']   ?? '';
					$author = $slide['slide_author'] ?? '';
				  ?>
					<div class="section-7-slide">
					  <?php if ( ! empty( $img['ID'] ) ) : ?>
						<div class="slide-image">
						  <?php 
							echo wp_get_attachment_image(
							  $img['ID'],
							  'large',
							  false,
							  [ 'alt' => esc_attr( $author ) ]
							);
						  ?>
						</div>
					  <?php endif; ?>

					  <div class="slide-content">
						<?php if ( $text ) : ?>
						  <blockquote class="slide-text">
							<?php echo wp_kses_post( wpautop( $text ) ); ?>
						  </blockquote>
						<?php endif; ?>

						<?php if ( $author ) : ?>
						  <p class="slide-author"><?php echo esc_html( $author ); ?></p>
						<?php endif; ?>
					  </div>
					</div>
				  <?php endforeach; ?>
				</div>

				<div class="section-7-slider-dots"></div>
				<?php
				return ob_get_clean();

			default:
				return '';
		}
	}


	
	function get_section_8( $atts ) {
		$this->run_data_once();

		$atts = shortcode_atts( [
			'param' => '',
		], $atts );

		if ( $atts['param'] === 'h2_heading' ) {
			return esc_html( self::$acf_data['section_8_h2_heading'] ?? '' );
		}

		if ( $atts['param'] === 'subtext_heading' ) {
			return esc_html( self::$acf_data['section_8_subtext_heading'] ?? '' );
		}

		if ( $atts['param'] === 'h3_heading' ) {
			return esc_html( self::$acf_data['section_8_h3_heading'] ?? '' );
		}

		if ( $atts['param'] === 'lists' ) {
			$items = self::$acf_data['section_8_lists'] ?? [];
			if ( ! empty( $items ) ) {
				ob_start(); ?>
				<ul class="section-8-equipment-list">
					<?php foreach ( $items as $item ) :
						$icon = $item['s8_image_list_type'] ?? [];
						$icon_url = $icon['url'] ?? '';
					?>
						<li class="equipment-item">
							<?php if ( $icon_url ) : ?>
								<div class="equipment-icon-wrapper">
									<img 
										src="<?php echo esc_url( $icon_url ); ?>" 
										alt="" 
										class="equipment-icon"
									>
								</div>
							<?php endif; ?>

							<div class="equipment-content">
								<?php if ( ! empty( $item['s8_list_item_title'] ) ) : ?>
									<h4 class="equipment-title">
										<?php echo esc_html( $item['s8_list_item_title'] ); ?>
									</h4>
								<?php endif; ?>

								<?php if ( ! empty( $item['s8_list_item_description'] ) ) : ?>
									<p class="equipment-desc">
										<?php echo esc_html( $item['s8_list_item_description'] ); ?>
									</p>
								<?php endif; ?>
							</div>
						</li>

					<?php endforeach; ?>
				</ul>
				<?php
				return ob_get_clean();
			}
			return '';
		}

		if ( $atts['param'] === 'right_column_image' ) {
			$img   = self::$acf_data['section_8_right_column_image'] ?? [];
			$url   = $img['url'] ?? '';
			$alt   = $img['alt'] ?? '';
			if ( $url ) {
				return sprintf(
					'<img src="%1$s" alt="%2$s" class="section-8-right-img">',
					esc_url( $url ),
					esc_attr( $alt )
				);
			}
			return '';
		}

		return '';
	}
	
	function get_section_9( $atts ) {
		$this->run_data_once();
		$atts = shortcode_atts( [
			'param' => '',
		], $atts );

		if ( $atts['param'] === 'h2_heading' ) {
			return esc_html( self::$acf_data['section_9_h2_heading'] ?? '' );
		}

		if ( $atts['param'] === 'bg_img' ) {
			$url = self::$acf_data['section_9_background_image'] ?? '';
			if ( $url ) {
				$image = esc_url( $url );
				return sprintf(
					'<div class="section-9-bg" style="background-image:url(%1$s); background-size:cover;"></div>',
					$image
				);
			}
			return '';
		}

		if ( $atts['param'] === 'list' ) {
			$contacts = self::$acf_data['section_9_lists'] ?? [];
			if ( ! empty( $contacts ) ) {
				ob_start(); ?>
				<ul class="section-9-contacts">
					<?php foreach ( $contacts as $c ) :
						$icon = $c['s9_list_icon'] ?? [];
						$url  = $icon['url'] ?? '';
						$title= $c['s9_list_title'] ?? '';
						$desc = $c['s9_list_description'] ?? '';
					?>
						<li class="contact-item">

							<?php if ( $url ) : ?>
								<div class="contact-icon-wrapper">
									<img 
										src="<?php echo esc_url( $url ); ?>" 
										alt="" 
										class="contact-icon"
									>
								</div>
							<?php endif; ?>

							<div class="contact-content">
								<?php if ( $title ) : ?>
									<p class="contact-title">								
										<?php echo esc_html( $title ); ?>
									</p>
								<?php endif; ?>

								<?php if ( $desc ) : ?>
									<p class="contact-desc">
										<?php echo esc_html( $desc ); ?>
									</p>
								<?php endif; ?>
							</div>

						</li>

					<?php endforeach; ?>
				</ul>
				<?php
				return ob_get_clean();
			}
			return '';
		}

		if ( $atts['param'] === 'button_text' ) {
			return esc_html( self::$acf_data['section_9_button_text'] ?? '' );
		}

		if ( $atts['param'] === 'button_url' ) {
			return esc_url( self::$acf_data['section_9_button_url'] ?? '' );
		}

		return '';
	}

	function get_section_10( $atts ) {
		$this->run_data_once();

		$atts = shortcode_atts( [
			'param' => '',
		], $atts );

		if ( $atts['param'] === 'h2_heading' ) {
			return esc_html( self::$acf_data['section_10_h2_heading'] ?? '' );
		}

		if ( $atts['param'] === 'bg_img' ) {
			$url = self::$acf_data['section_10_background_image'] ?? '';
			if ( $url ) {
				$image = esc_url( $url );
				return sprintf(
					'<div class="section-10-bg" style="background-image:url(%1$s); background-size:cover;"></div>',
					$image
				);
			}
			return '';
		}

		if ( $atts['param'] === 'accordion' ) {
			$items = self::$acf_data['section_10_accordion'] ?? [];
			if ( ! empty( $items ) ) {
				ob_start(); ?>
				<ul class="faq-accordion">
					<?php foreach ( $items as $item ) : ?>
						<li class="faq-item">
							<?php if ( ! empty( $item['accordion_title'] ) ) : ?>
								<h3 class="faq-question">
									<?php echo esc_html( $item['accordion_title'] ); ?>
								</h3>
							<?php endif; ?>

							<?php if ( ! empty( $item['accordion_description'] ) ) : ?>
								<div class="faq-answer">
									<?php echo wp_kses_post( wpautop( $item['accordion_description'] ) ); ?>
								</div>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php
				return ob_get_clean();
			}
			return '';
		}

		return '';
	}
	
	
	function get_section_11( $atts ) {
	$this->run_data_once();

	$atts = shortcode_atts( [ 'param' => '' ], $atts );
		
	if ( $atts['param'] === 'h2_heading_main' ) {
		return esc_html( self::$acf_data['section_11_h2_heading'] ?? '' );
	}
		
	// Top-level atoms
	if ( $atts['param'] === 'h3_heading' ) {
		return esc_html( self::$acf_data['section_11_h3_heading'] ?? '' );
	}

	if ( $atts['param'] === 'top_note' ) {
		$txt = self::$acf_data['section_11_top_note'] ?? '';
		return $txt ? '<p class="s11-top-note"><em>' . esc_html( $txt ) . '</em></p>' : '';
	}

	// Full block renderer (most useful)
	if ( $atts['param'] === 'blocks' ) {
		$blocks = self::$acf_data['section_11_blocks'] ?? [];
		if ( empty( $blocks ) ) {
			return '';
		}

		ob_start(); ?>
		<div class="s11-pricing">
			<div class="s11-grid">
				<?php foreach ( $blocks as $block ) :
					$block_title  = $block['block_title']  ?? '';
					$block_kicker = $block['block_kicker'] ?? '';
					$sections     = $block['sections']     ?? [];
				?>
				<section class="s11-block">
					<?php if ( $block_title || $block_kicker ) : ?>
						<div class="s11-block-head">
							<?php if ( $block_title ) : ?>
								<h3 class="s11-block-title"><?php echo esc_html( $block_title ); ?></h3>
							<?php endif; ?>

							<?php if ( $block_kicker ) : ?>
								<p class="s11-block-kicker"><em><?php echo esc_html( $block_kicker ); ?></em></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $sections ) ) : ?>
						<?php foreach ( $sections as $sec ) :
							$sec_title = $sec['section_title'] ?? '';
							$sec_note  = $sec['section_note']  ?? '';
							$items     = $sec['items']         ?? [];
						?>
						<div class="s11-section">
							<?php if ( $sec_title || $sec_note ) : ?>
								<div class="s11-section-head">
									<?php if ( $sec_title ) : ?>
										<h4 class="s11-section-title"><?php echo esc_html( $sec_title ); ?></h4>
									<?php endif; ?>

									<?php if ( $sec_note ) : ?>
										<p class="s11-section-note"><?php echo esc_html( $sec_note ); ?></p>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $items ) ) : ?>
								<ul class="s11-list">
									<?php foreach ( $items as $it ) :
										$title       = $it['item_title']       ?? '';
										$subtext     = $it['item_subtext']     ?? '';
										$price       = $it['item_price']       ?? '';
										$strike_price= $it['item_strike_price']?? '';
									?>
									<li class="s11-row">
										<div class="s11-row-left">
											<?php if ( $title ) : ?>
												<p class="s11-item-title"><?php echo esc_html( $title ); ?></p>
											<?php endif; ?>
											<?php if ( $subtext ) : ?>
												<p class="s11-item-sub"><?php echo esc_html( $subtext ); ?></p>
											<?php endif; ?>
										</div>

										<div class="s11-row-right">
											<?php if ( $price ) : ?>
												<p class="s11-item-price"><?php echo esc_html( $price ); ?></p>
											<?php endif; ?>
											<?php if ( $strike_price ) : ?>
												<p class="s11-item-strike"><?php echo esc_html( $strike_price ); ?></p>
											<?php endif; ?>
										</div>
									</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</section>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	return '';
}



	
}
new ServicesTMP1;