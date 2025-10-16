<?php get_header(); ?>

    <main id="main-content">

        <section class="hero-section">
            <div class="container">
                <h1>Welcome to Our Store</h1>
                <p class="hero-subtitle">Find the best products and amazing deals right here.</p>
                <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="cta-button">Shop Now</a>
            </div>
        </section>

        <section class="features-section">
            <div class="container">
                <div class="feature-column">
                    <h3>Quality Products</h3>
                    <p>We source the best materials to create products that last.</p>
                </div>
                <div class="feature-column">
                    <h3>Fast Shipping</h3>
                    <p>Get your order delivered to your door in record time.</p>
                </div>
                <div class="feature-column">
                    <h3>Top-Notch Support</h3>
                    <p>Our team is always here to help you with any questions.</p>
                </div>
            </div>
        </section>

        <?php
        // This will display any content you add in the WordPress editor for the "Home" page.
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                the_content();
            endwhile;
        endif;
        ?>

    </main>

<?php get_footer(); ?>