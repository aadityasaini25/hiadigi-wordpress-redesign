<?php
/**
 * How we work: steps list + funnel that fills as you scroll (sticky on desktop).
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class HD_Process extends HD_Widget {

	public function get_name() {
		return 'hd_process';
	}

	public function get_title() {
		return __( 'HiaDigi · Process + funnel', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-flow';
	}

	protected function register_controls() {
		$this->start_controls_section( 'c', array( 'label' => __( 'Content', 'hiadigi' ) ) );
		$this->text( 'chip', __( 'Label', 'hiadigi' ), '' );
		$this->textarea( 'title', __( 'Heading', 'hiadigi' ), '' );
		$this->textarea( 'text', __( 'Text', 'hiadigi' ), '' );
		$r = new Repeater();
		$r->add_control( 'title', array( 'label' => __( 'Step', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'tag', array( 'label' => __( 'Tag', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'text', array( 'label' => __( 'Text', 'hiadigi' ), 'type' => Controls_Manager::TEXTAREA ) );
		$r->add_control( 'stage', array( 'label' => __( 'Funnel label', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'word', array( 'label' => __( 'Funnel word', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$this->repeater( 'steps', __( 'Steps (4 recommended)', 'hiadigi' ), $r, array(), '{{{ title }}}' );
		$this->text( 'note', __( 'Note under funnel', 'hiadigi' ), '' );
		$this->toggle( 'scroll_steps', __( 'Advance steps on scroll (desktop)', 'hiadigi' ) );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$steps = array_slice( (array) $s['steps'], 0, 6 );
		$n     = count( $steps );
		$this->open( 'sec sec--process' . ( 'yes' === ( $s['scroll_steps'] ?? '' ) ? ' is-sticky' : '' ), 'light', array( 'data-process' => '', 'style' => '--steps:' . max( 1, $n ) ) );
		?>
		<div class="process__sticky"><div class="container process">
			<div class="process__text">
				<?php echo hd_chip( $s['chip'] ); // phpcs:ignore ?>
				<h2 class="h2" data-reveal><?php echo hd_hl( $s['title'] ); // phpcs:ignore ?></h2>
				<?php if ( $s['text'] ) : ?>
					<p class="body"><?php echo esc_html( $s['text'] ); ?></p>
				<?php endif; ?>
				<ol class="steps">
					<?php foreach ( $steps as $i => $st ) : ?>
						<li class="step<?php echo 0 === $i ? ' is-active' : ''; ?>" data-step="<?php echo (int) $i; ?>">
							<span class="step__num"><?php echo esc_html( hd_num( $i + 1 ) ); ?></span>
							<div>
								<div class="step__head"><h3 class="step__title"><?php echo esc_html( $st['title'] ); ?></h3><?php echo $st['tag'] ? '<span class="tag">' . esc_html( $st['tag'] ) . '</span>' : ''; ?></div>
								<?php if ( $st['text'] ) : ?>
									<p><?php echo esc_html( $st['text'] ); ?></p>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
			<div class="process__viz" aria-hidden="true">
				<div class="funnel">
					<?php foreach ( $steps as $i => $st ) : ?>
						<div class="funnel__stage<?php echo 0 === $i ? ' is-active' : ''; ?>" style="--i:<?php echo (int) $i; ?>" data-stage="<?php echo (int) $i; ?>">
							<span class="funnel__fill"></span>
							<?php if ( 0 === $i ) : ?><span class="funnel__dots"></span><?php endif; ?>
							<span class="funnel__label"><b><?php echo esc_html( hd_num( $i + 1 ) ); ?></b><?php echo esc_html( $st['stage'] ?: $st['title'] ); ?></span>
							<?php if ( $st['word'] ) : ?>
								<strong class="funnel__word"><?php echo esc_html( $st['word'] ); ?></strong>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
				<?php if ( $s['note'] ) : ?>
					<p class="funnel__note mono"><span class="dot dot--signal"></span><?php echo esc_html( $s['note'] ); ?></p>
				<?php endif; ?>
			</div>
		</div></div>
		</section>
		<?php
	}
}
