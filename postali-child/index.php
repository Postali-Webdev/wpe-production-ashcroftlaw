<?php
/**
 * Template Name: Updates
 * 
 * @package Postali Child
 * @author Postali LLC
 */

$args = array (
	'post_type' => 'post',
	'posts_per_page' => '9',
	'post_status' => 'publish',
	'paged' => $paged,
	'order' => 'DESC',
);
$query = new WP_Query($args);
get_header(); ?>

<?php get_template_part('block', 'right-bar');?>

<div class="page-left">
    <section class="title-section">
        <div class="container">
            <div class="columns">
                <div class="column-66 centered">
                    <?php
                        if ( function_exists('yoast_breadcrumb') ) {
                        yoast_breadcrumb( '<p id="breadcrumbs">','</p>' );
                        }
                    ?>
                    <div class="spacer-30"></div>
                    <h1><?php the_title(); ?></h1>
                </div>
            </div>
		</div> 
	</section>

	<section class="blog-grid">
		<div class="container">
			<div class="columns">
				<?php while( $query->have_posts() ) : $query->the_post(); ?>
				<div class="column-33 blog-box">
					<a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>">
						<div class="blog-content">
							<h2><?php the_title(); ?></h2>
							<div class="spacer-15"></div>
							<?php the_excerpt(); ?>
						</div>
						<div class="read-article">
							<div class="link-text">Read Article <span class="icon-right-arrow"></span></div>
						</div>
					</a>
				</div>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
	</section>

	<?php if ($query->max_num_pages > 1) : // custom pagination  ?>
    <section class="pagination">
    	<div class="container ">      
			<div class="columns">
				<div class="column-full centered">    

					<?php
						$orig_query = $wp_query; // fix for pagination to work
						$wp_query = $query;
					?>
						<div class="container posts">
						<?php the_posts_pagination( array(
							'mid_size' => 2,
							'prev_text' => __( '<span class="icon-left-arrow"></span>', 'textdomain' ),
							'next_text' => __( '<span class="icon-right-arrow"></span>', 'textdomain' ),
						) ); ?>
						</div>
					<?php
						$wp_query = $orig_query; // fix for pagination to work
					?>
						   
				</div>
			</div>
    	</div>
    </section>
	<?php endif; ?>

</div>

<?php get_footer();?>
