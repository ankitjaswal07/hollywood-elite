<?php
/**
 * Blog article card.
 *
 * @package HollywoodsElite
 */

$he_categories = get_the_category();
$he_read_time  = (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 );
?>
<article <?php post_class( 'he-card he-card--article' ); ?>>
	<a class="he-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php hollywoods_img( get_the_ID(), 'he-wide', array( 'alt' => '', 'sizes' => hollywoods_default_sizes( 'he-wide' ) ) ); ?>
		<?php else : ?>
			<span class="he-card-placeholder" aria-hidden="true"><?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?></span>
		<?php endif; ?>
	</a>

	<div class="he-card-body">
		<p class="he-card-eyebrow">
			<?php if ( ! empty( $he_categories ) ) : ?>
				<a href="<?php echo esc_url( get_category_link( $he_categories[0] ) ); ?>"><?php echo esc_html( $he_categories[0]->name ); ?></a>
				<span aria-hidden="true">·</span>
			<?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</p>

		<h3 class="he-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<p class="he-card-excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 22, '…' ) ); ?></p>

		<span class="he-card-link" aria-hidden="true">
			<?php
			printf(
				/* translators: %d: minutes */
				esc_html( _n( '%d min read', '%d min read', max( 1, $he_read_time ), 'hollywoods-elite' ) ),
				max( 1, $he_read_time )
			);
			?>
		</span>
	</div>
</article>
