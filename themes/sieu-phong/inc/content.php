<?php
/**
 * Latest projects, news cards, and homepage brand picks.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @return array<int,WP_Post>
 */
function sp_latest_posts( string $post_type, int $count ): array {
	if ( ! post_type_exists( $post_type ) ) {
		return array();
	}
	$posts = get_posts(
		array(
			'post_type'           => $post_type,
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		)
	);
	return is_array( $posts ) ? $posts : array();
}

function sp_project_place( int $post_id ): string {
	$terms = get_the_terms( $post_id, 'location' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	$names = array();
	foreach ( $terms as $term ) {
		$names[] = $term->name;
	}
	return implode( ', ', $names );
}

function sp_project_image( int $post_id ): string {
	$url = get_the_post_thumbnail_url( $post_id, 'large' );
	return $url ? $url : '';
}

/**
 * Introduction HTML from the project metabox field «Giới thiệu».
 */
function sp_project_intro_html( int $post_id ): string {
	$intro = get_post_meta( $post_id, '_lamda_gioi_thieu_duan', true );
	if ( ! is_string( $intro ) || '' === trim( wp_strip_all_tags( $intro ) ) ) {
		$intro = get_post_meta( $post_id, '_lamda_wysiwyg_uz5q', true );
	}
	if ( ! is_string( $intro ) || '' === trim( $intro ) ) {
		$post  = get_post( $post_id );
		$intro = $post ? (string) $post->post_content : '';
	}
	return $intro;
}

/**
 * Gallery attachment IDs from the project field «Hình ảnh».
 *
 * @return array<int,int>
 */
function sp_project_gallery_ids( int $post_id ): array {
	$raw = get_post_meta( $post_id, '_lamda_gallery_duan', true );
	if ( '' === $raw || false === $raw || array() === $raw ) {
		$raw = get_post_meta( $post_id, '_lamda_gallery_a9y7', true );
	}
	$ids = array();
	if ( is_array( $raw ) ) {
		foreach ( $raw as $id ) {
			$id = absint( $id );
			if ( $id > 0 ) {
				$ids[] = $id;
			}
		}
	} elseif ( is_string( $raw ) && '' !== $raw ) {
		foreach ( preg_split( '/\s*,\s*/', $raw ) as $id ) {
			$id = absint( $id );
			if ( $id > 0 ) {
				$ids[] = $id;
			}
		}
	}
	$post = get_post( $post_id );
	if ( $post && is_string( $post->post_content ) && preg_match_all( '/<img[^>]+src=["\']([^"\']+)["\']/', $post->post_content, $matches ) ) {
		foreach ( $matches[1] as $src ) {
			$attachment_id = attachment_url_to_postid( html_entity_decode( $src ) );
			if ( $attachment_id > 0 ) {
				$ids[] = $attachment_id;
			}
		}
	}
	$ids   = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
	$thumb = (int) get_post_thumbnail_id( $post_id );
	if ( count( $ids ) > 1 && $thumb > 0 ) {
		$ids = array_values( array_diff( $ids, array( $thumb ) ) );
	}
	if ( ! $ids && $thumb > 0 ) {
		$ids[] = $thumb;
	}
	return $ids;
}

/**
 * Other published projects, newest first.
 *
 * @return array<int,WP_Post>
 */
function sp_related_projects( int $post_id, int $count ): array {
	if ( ! post_type_exists( 'portfolio' ) ) {
		return array();
	}
	$posts = get_posts(
		array(
			'post_type'           => 'portfolio',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'post__not_in'        => array( $post_id ),
			'ignore_sticky_posts' => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		)
	);
	return is_array( $posts ) ? $posts : array();
}

/**
 * Homepage-style project card.
 */
function sp_render_project_card( WP_Post $post, bool $main = false, bool $more = false ): void {
	$image = sp_project_image( (int) $post->ID );
	$place = sp_project_place( (int) $post->ID );
	$class = $main ? 'project project-main' : 'project';
	?>
	<figure class="<?php echo esc_attr( $class ); ?>">
		<a class="project-link" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
			<?php if ( $image ) : ?>
				<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title( $post ) ); ?>">
			<?php endif; ?>
			<figcaption>
				<?php if ( $place ) : ?>
					<small><?php echo esc_html( $place ); ?></small>
				<?php endif; ?>
				<h3><?php echo esc_html( get_the_title( $post ) ); ?></h3>
				<?php if ( $more ) : ?>
					<span class="more">Xem chi tiết <?php echo sp_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php endif; ?>
			</figcaption>
		</a>
	</figure>
	<?php
}

/**
 * Homepage mosaic: one large project and up to three beside it.
 *
 * @param array<int,WP_Post> $projects Projects.
 */
function sp_render_project_mosaic( array $projects ): void {
	if ( ! $projects ) {
		return;
	}
	$first = array_shift( $projects );
	?>
	<div class="project-grid">
		<?php sp_render_project_card( $first, true, true ); ?>
		<?php if ( $projects ) : ?>
			<div class="project-side">
				<?php
				$side = array_shift( $projects );
				if ( $side ) {
					sp_render_project_card( $side );
				}
				?>
				<?php if ( $projects ) : ?>
					<div class="project-row">
						<?php foreach ( $projects as $project ) : ?>
							<?php sp_render_project_card( $project ); ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Other published posts, newest first.
 *
 * @return array<int,WP_Post>
 */
function sp_related_posts( int $post_id, int $count ): array {
	$posts = get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'post__not_in'        => array( $post_id ),
			'ignore_sticky_posts' => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
		)
	);
	return is_array( $posts ) ? $posts : array();
}

function sp_render_news_card( WP_Post $post ): void {
	$thumb = get_the_post_thumbnail_url( $post, 'large' );
	$excerpt = $post->post_excerpt ? $post->post_excerpt : $post->post_content;
	?>
	<article class="news-card">
		<?php if ( $thumb ) : ?>
			<a href="<?php echo esc_url( get_permalink( $post ) ); ?>">
				<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $post ) ); ?>">
			</a>
		<?php endif; ?>
		<h3><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $excerpt ), 24 ) ); ?></p>
		<a href="<?php echo esc_url( get_permalink( $post ) ); ?>">Xem Thêm <?php echo sp_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	</article>
	<?php
}

/**
 * @return array<int,WP_Post>
 */
function sp_published_brands(): array {
	if ( ! post_type_exists( 'brand' ) ) {
		return array();
	}
	$posts = get_posts(
		array(
			'post_type'      => 'brand',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
	return is_array( $posts ) ? $posts : array();
}

function sp_brand_id_by_slug( string $slug ): int {
	$post = get_page_by_path( $slug, OBJECT, 'brand' );
	return $post ? (int) $post->ID : 0;
}

function sp_brand_logo_url( int $post_id ): string {
	$thumb = get_the_post_thumbnail_url( $post_id, 'medium' );
	if ( $thumb ) {
		return $thumb;
	}
	if ( function_exists( 'sp_get_brand_meta' ) ) {
		$meta = sp_get_brand_meta( $post_id );
		$id   = absint( $meta['hero_image_id'] ?? 0 );
		if ( $id > 0 ) {
			$url = wp_get_attachment_image_url( $id, 'medium' );
			if ( $url ) {
				return $url;
			}
		}
	}
	return '';
}

function sp_home_center_brand_id(): int {
	$id = absint( sp_home( 'brand_center_id', 0 ) );
	if ( $id > 0 && 'brand' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) {
		return $id;
	}
	return sp_brand_id_by_slug( 'wilo' );
}

/**
 * @return array<int,int>
 */
function sp_home_child_brand_ids(): array {
	$stored = sp_home( 'brand_child_ids', array() );
	$ids    = array();
	if ( is_array( $stored ) ) {
		foreach ( $stored as $id ) {
			$id = absint( $id );
			if ( $id > 0 && 'brand' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) {
				$ids[] = $id;
			}
		}
	}
	if ( $ids ) {
		return array_values( array_unique( $ids ) );
	}
	$center = sp_home_center_brand_id();
	foreach ( sp_published_brands() as $brand ) {
		if ( (int) $brand->ID !== $center ) {
			$ids[] = (int) $brand->ID;
		}
	}
	return $ids;
}

/**
 * Orbit coordinates reused from the homepage layout.
 *
 * @return array<int,array{x:string,y:string}>
 */
function sp_brand_orbit_slots(): array {
	$slots = array();
	foreach ( sp_home_defaults()['brands'] as $brand ) {
		$slots[] = array(
			'x' => (string) $brand['x'],
			'y' => (string) $brand['y'],
		);
	}
	return $slots;
}

function sp_render_orbit_brand( int $post_id, float $angle ): void {
	$title = get_the_title( $post_id );
	$logo  = sp_brand_logo_url( $post_id );
	echo '<a class="bo" style="--a:' . esc_attr( (string) round( $angle, 2 ) ) . 'deg" href="' . esc_url( get_permalink( $post_id ) ) . '">';
	echo '<span class="bo-upright"><span class="bo-face">';
	if ( $logo ) {
		printf( '<img src="%1$s" alt="%2$s">', esc_url( $logo ), esc_attr( $title ) );
	} else {
		printf( '<i class="brand-text">%1$s</i>', esc_html( $title ) );
	}
	echo '</span></span></a>';
}

/**
 * Place brand ids evenly around a ring, starting at the top.
 *
 * @param array<int,int> $brand_ids Brand post ids.
 */
function sp_render_orbit_ring( array $brand_ids, string $ring_class ): void {
	$count = count( $brand_ids );
	if ( $count < 1 ) {
		return;
	}
	echo '<div class="brand-ring ' . esc_attr( $ring_class ) . '">';
	foreach ( $brand_ids as $index => $brand_id ) {
		$angle = -90 + ( 360 * $index / $count );
		sp_render_orbit_brand( (int) $brand_id, (float) $angle );
	}
	echo '</div>';
}
