<?php get_header(); ?>

    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?>>
            <h2><a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a></h2>
            <p>Por <?php the_author(); ?></p>
            <?php the_content(); ?>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p>No hay entradas.</p>
    <?php endif; ?>

<?php get_footer(); ?>
