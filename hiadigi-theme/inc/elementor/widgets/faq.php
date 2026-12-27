<?php
/**
 * FAQ: heading + dark "still unsure" card on the left, accordion on the right.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class HD_FAQ extends HD_Widget {

	public function get_name() {
		return 'hd_faq';
	}

	public function get_title() {
		return __( 'HiaDigi · FAQ', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-help-o';
	}

	protected function register_controls() {
		$this->start_controls_section( 'c', array( 'label' => __( 'Heading', 'hiadigi' ) ) );
		$this->text( 'chip', __( 'Label', 'hiadigi' ), '' );
		$this->textarea( 'title', __( 'Heading', 'hiadigi' ), '' );
		$this->select( 'title_tag', __( 'Heading level', 'hiadigi' ), array( 'h1' => 'H1', 'h2' => 'H2' ), 'h2' );
		$this->end_controls_section();

		$this->start_controls_section( 'a', array( 'label' => __( '"Still unsure" card', 'hiadigi' ) ) );
		$this->toggle( 'show_ask', __( 'Show card', 'hiadigi' ) );
		$this->text( 'ask_label', __( 'Label', 'hiadigi' ), __( 'Still unsure?', 'hiadigi' ) );
		$this->text( 'ask_title', __( 'Title', 'hiadigi' ), '' );
		$this->textarea( 'ask_text', __( 'Text', 'hiadigi' ), '' );
		$this->text( 'ask_btn', __( 'Button', 'hiadigi' ), '' );
		$this->url( 'ask_link', __( 'Button link', 'hiadigi' ) );
		$this->text( 'ask_note', __( 'Note', 'hiadigi' ), '' );
		$this->end_controls_section();

		$this->start_controls_section( 'q', array( 'label' => __( 'Questions', 'hiadigi' ) ) );
		$r = new Repeater();
		$r->add_control( 'q', array( 'label' => __( 'Question', 'hiadigi' ), 'type' => Controls_Manager::TEXT, 'label_block' => true ) );
		$r->add_control( 'a', array( 'label' => __( 'Answer', 'hiadigi' ), 'type' => Controls_Manager::WYSIWYG ) );
		$r->add_control( 'tag', array( 'label' => __( 'Tag', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$this->repeater( 'items', __( 'Questions', 'hiadigi' ), $r, array(), '{{{ q }}}' );
		$this->toggle( 'schema', __( 'Output FAQ structured data', 'hiadigi' ), '' );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = (array) $s['items'];
		$uid   = 'faq-' . $this->get_id();
		$tag   = 'h1' === $s['title_tag'] ? 'h1' : 'h2';
		$email = hd_opt( 'email' );
		$this->open( 'sec sec--faq', 'light' );
		?>
		<div class="container faq">
			<div class="faq__side">
				<?php echo hd_chip( $s['chip'] ); // phpcs:ignore ?>
				<<?php echo $tag; // phpcs:ignore ?> class="h2" data-reveal><?php echo hd_hl( $s['title'] ); // phpcs:ignore ?></<?php echo $tag; // phpcs:ignore ?>>
				<?php if ( 'yes' === $s['show_ask'] ) : ?>
					<div class="ask" data-theme="dark" data-reveal style="--d:.1s">
						<p class="mono"><span class="ring" aria-hidden="true"></span><?php echo esc_html( $s['ask_label'] ); ?></p>
						<h3><?php echo esc_html( $s['ask_title'] ); ?></h3>
						<?php if ( $s['ask_text'] ) : ?><p><?php echo esc_html( $s['ask_text'] ); ?></p><?php endif; ?>
						<?php echo hd_el_button( $s['ask_btn'], $s['ask_link'], 'accent', 'calendar' ); // phpcs:ignore ?>
						<?php if ( $email ) : ?>
							<p class="ask__mail"><?php esc_html_e( 'Or write to', 'hiadigi' ); ?> <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
						<?php endif; ?>
						<?php if ( $s['ask_note'] ) : ?><p class="mono"><span class="dot dot--signal" aria-hidden="true"></span><?php echo esc_html( $s['ask_note'] ); ?></p><?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="faq__list" data-accordion>
				<span class="faq__line" aria-hidden="true"><i></i></span>
				<?php foreach ( $items as $i => $it ) : ?>
					<div class="faq__item<?php echo 0 === $i ? ' is-open' : ''; ?>">
						<h3 class="faq__q">
							<button type="button" id="<?php echo esc_attr( "$uid-q$i" ); ?>" aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( "$uid-a$i" ); ?>">
								<span class="mono faq__n"><?php echo esc_html( hd_num( $i + 1 ) ); ?></span>
								<span class="faq__qt"><?php echo esc_html( $it['q'] ); ?></span>
								<?php echo $it['tag'] ? '<span class="tag faq__tag">' . esc_html( $it['tag'] ) . '</span>' : '<span></span>'; ?>
								<span class="faq__icon" aria-hidden="true"><?php echo hd_icon( 'plus' ); // phpcs:ignore ?></span>
							</button>
						</h3>
						<div class="faq__a" id="<?php echo esc_attr( "$uid-a$i" ); ?>" role="region" aria-labelledby="<?php echo esc_attr( "$uid-q$i" ); ?>">
							<div class="faq__a-inner"><?php echo wp_kses_post( wpautop( $it['a'] ) ); ?></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
		if ( 'yes' === $s['schema'] && $items ) {
			$data = array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array() );
			foreach ( $items as $it ) {
				$data['mainEntity'][] = array( '@type' => 'Question', 'name' => $it['q'], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $it['a'] ) ) );
			}
			echo '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>';
		}
		echo '</section>';
	}
}
