<?php get_header(); ?>

<main class="container" id="main">
    <div class="fash_gridbox">
        <div class="fash_singular">
            <article id="post-<?php the_ID(); ?>" class="fash_singular_main">
                <div class="fash_singular_header">
                    <div class="fash_breadc">
                        <a href="<?php echo home_url('/'); ?>" class="_breadc_uri">
                            <i class="fa-regular fa-house"></i>
                            Home
                        </a>
                        <span class="_breadc_sparator">
                            <i class="fa-solid fa-angle-right"></i>
                        </span>
                        <span class="_breadc_sparator">
                            <?php the_title(); ?>
                        </span>
                    </div>

                    <div class="fash_singular_info">
                        <?php the_title('<h2 class="fash_single_post_title">', '</h2>'); ?>
                    </div>

                    <?php if(has_post_thumbnail()){
                        the_post_thumbnail( 'full', array(
                            'class'     =>  'fash_singular_thumb',
                            'loading'   =>  'eager'
                        ));
                    } ?>
                </div>

                <div class="fash_content">
                    <?php the_content(); ?>
                </div>
            </article>
        </div>

        <?php get_sidebar(); ?>
    </div>
</main>

<?php get_footer();