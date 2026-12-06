<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use function Capitola\Helpers\Block_Attributes\animation_attributes;

$animations = animation_attributes( $attributes );

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'alignfull is-layout-constrained has-global-padding --theme-' . $attributes['colorTheme'],
	)
);

?>

<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="wp-block-capitola-three-image-block__width alignwide --has-<?php echo esc_attr( $attributes['introAlign'] ); ?>-intro <?php echo esc_attr( $animations['block-class'] ); ?><?php echo ( 'top' === $attributes['verticalAlign'] ? ' --align-top' : '' ); ?>" style="<?php echo $animations['block-styles']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="wp-block-capitola-three-image-block__imagecol <?php echo esc_attr( $animations['figure-class'] ); ?> --rear-position-<?php echo esc_attr( $attributes['rearImagePosition'] ); ?>" style="aspect-ratio: var(--wp--preset--aspect-ratio--<?php echo esc_attr( $attributes['gridAspectRatio'] ); ?>); --wp--custom--figure-col-width: <?php echo esc_attr( $attributes['mediaWidth'] ); ?>%; <?php echo $animations['figure-styles']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>">
			<figure class="wp-block-capitola-three-image-block__rear-image" style="--wp--custom--image-height: <?php echo esc_attr( $attributes['rearImageHeight'] ); ?>; --wp--custom--image-width:<?php echo esc_attr( $attributes['rearImageWidth'] ); ?>; --wp--custom--object-position:<?php echo esc_attr( $attributes['rearImageFocalPoint'] ); ?>;">
				<?php echo wp_get_attachment_image( $attributes['rearImage']['id'], 'large', false, array( 'style' => 'border-radius: var(--wp--preset--border-radius--' . esc_attr( $attributes['rearImageRadius'] ) . ')' ) ); ?>
			</figure>
			<figure class="wp-block-capitola-three-image-block__middle-image" style="--wp--custom--image-top-pos: <?php echo esc_attr( $attributes['middleImageTopPos'] ); ?>; --wp--custom--image-left-pos: <?php echo esc_attr( $attributes['middleImageLeftPos'] ); ?>; --wp--custom--image-height: <?php echo esc_attr( $attributes['middleImageHeight'] ); ?>; --wp--custom--image-width:<?php echo esc_attr( $attributes['middleImageWidth'] ); ?>; --wp--custom--object-position:<?php echo esc_attr( $attributes['middleImageFocalPoint'] ); ?>;">
				<?php echo wp_get_attachment_image( $attributes['middleImage']['id'], 'large', false, array( 'style' => 'border-radius: var(--wp--preset--border-radius--' . esc_attr( $attributes['middleImageRadius'] ) . ')' ) ); ?>
			</figure>
			<figure class="wp-block-capitola-three-image-block__front-image" style="--wp--custom--image-height: <?php echo esc_attr( $attributes['frontImageHeight'] ); ?>; --wp--custom--image-width: <?php echo esc_attr( $attributes['frontImageWidth'] ); ?>; --wp--custom--object-position:<?php echo esc_attr( $attributes['frontImageFocalPoint'] ); ?>">
				<?php echo wp_get_attachment_image( $attributes['frontImage']['id'], 'large', false, array( 'style' => 'border-radius: var(--wp--preset--border-radius--' . esc_attr( $attributes['frontImageRadius'] ) . ')' ) ); ?>
			</figure>
		</div>
	</div>
</section>
