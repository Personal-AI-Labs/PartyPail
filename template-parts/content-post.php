<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="entry-header">
        <?php if ( is_singular() ) : ?>
            <h1 class="entry-title"><?php the_title(); ?></h1>
        <?php else : ?>
            <h2 class="entry-title">
                <a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
            </h2>
        <?php endif; ?>
        <div class="entry-meta">
            <span>Posted on <?php the_date(); ?> by <?php the_author(); ?></span>
        </div>
    </header>

    <div class="entry-content">
        <?php the_content(); ?>
    </div>
</article>