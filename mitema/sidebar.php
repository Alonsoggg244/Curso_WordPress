<aside class="site-sidebar">
    <?php if ( is_active_sidebar( 'lateral' ) ) : ?>
        <?php dynamic_sidebar( 'lateral' ); ?>
    <?php endif; ?>
    <?php get_template_part( 'template-parts/ultimos-libros' ); ?>
</aside>
