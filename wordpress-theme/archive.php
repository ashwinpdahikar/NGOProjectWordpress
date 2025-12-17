<?php get_header(); ?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1><?php post_type_archive_title(); ?></h1>
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <div class="post-item">
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <?php the_excerpt(); ?>
                </div>
            <?php endwhile; endif; ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>