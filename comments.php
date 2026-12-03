<?php if ( post_password_required() ) { return; } ?>
<section id="comments" aria-label="<?php esc_attr_e( 'Comments', 'booster-starter' ); ?>">
<?php if ( have_comments() ) : ?>
<h2><?php esc_html_e( 'Comments', 'booster-starter' ); ?></h2>
<ol><?php wp_list_comments( array( 'style' => 'ol' ) ); ?></ol>
<?php the_comments_pagination(); endif; comment_form(); ?>
</section>
