<?php get_header(); ?>

<div class="container mx-auto px-4 py-12">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            the_content();
        endwhile;
    else :
        echo '<p>Nenhum conteúdo encontrado.</p>';
    endif;
    ?>
</div>

<?php get_footer(); ?>
