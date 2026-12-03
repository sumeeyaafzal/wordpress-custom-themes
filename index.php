<?php get_header(); ?>
<main id="main-content" tabindex="-1">
<?php if ( ! bs_location( is_singular() || is_404() ? 'single' : 'archive' ) ) : ?>
<div class="bs-wrap bs-content">
<?php if ( is_archive() ) { the_archive_title( '<h1>', '</h1>' ); the_archive_description(); } ?>
<?php if ( is_search() ) : ?><h1><?php printf( esc_html__( 'Search results for: %s', 'booster-starter' ), esc_html( get_search_query( false ) ) ); ?></h1><?php endif; ?>
<?php if ( is_home() && ! is_front_page() ) : ?><h1><?php single_post_title(); ?></h1><?php endif; ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'bs-entry' ); ?>>
<?php if ( is_singular() ) : ?>
<?php the_title( '<h1>', '</h1>' ); the_content(); wp_link_pages(); ?>
<?php else : ?>
<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } the_excerpt(); ?>
<?php endif; ?>
</article>
<?php endwhile; if ( ! is_singular() ) { the_posts_pagination(); } else { if ( comments_open() || get_comments_number() ) { comments_template(); } } ?>
<?php else : ?><h1><?php esc_html_e( 'Nothing found', 'booster-starter' ); ?></h1><?php get_search_form(); ?><?php endif; ?>
</div>
<?php endif; ?>
</main>
<?php get_footer(); ?>
