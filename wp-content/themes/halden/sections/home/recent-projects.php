<?php
$projects = new WP_Query(array(
    'post_type'      => 'project',
    'posts_per_page' => 4,
    'post_status'    => 'publish',
    // 'orderby'        => 'date',
    'order'          => 'ASC',
));

$total_projects = $projects->post_count;
$current_project = 0;
?>

<!-- Selected Works -->
<section class="works" id="works">

    <div class="works__head">

        <div>
            <span class="label">
                <b>(02)</b>Selected work
            </span>

            <h2 class="works__title">
                Selected <span class="serif">works</span>
            </h2>
        </div>

        <div>

            <p class="works__intro">
                Four recent projects — rooms, records and machines — each
                built around one sound worth keeping.
            </p>

            <div class="works__ctrl">

                <span class="works__count">
                    <span data-current>01</span> /
                    <?php echo esc_html(str_pad($total_projects, 2, '0', STR_PAD_LEFT)); ?>
                </span>

                <span class="works__bar">
                    <i data-bar></i>
                </span>

                <span class="works__arrows">

                    <button type="button" data-prev aria-label="Previous project">
                        ←
                    </button>

                    <button type="button" data-next aria-label="Next project">
                        →
                    </button>

                </span>

            </div>

        </div>

    </div>


    <div class="swiper project-swiper">

        <div class="swiper-wrapper" data-track>

            <?php if ($projects->have_posts()) : ?>

                <?php while ($projects->have_posts()) : $projects->the_post(); ?>

                    <?php
                    $current_project++;

                    // Get ACF Group field
                    $project = get_field('project_details');

                    $project_title = get_the_title();
                    $project_image = $project['hero_image'] ?? '';
                    $project_discipline = $project['discipline'] ?? '';
                    $project_year = $project['year'] ?? '';

                    $project_number = str_pad($current_project, 2, '0', STR_PAD_LEFT);
                    $project_total = str_pad($total_projects, 2, '0', STR_PAD_LEFT);
                    ?>

                    <div class="swiper-slide">

                        <a
                            class="card"
                            href="<?php echo esc_url(get_permalink()); ?>"
                            data-cursor>

                            <div class="card__media">

                                <div class="card__parallax">

                                    <div class="card__art">

                                        <?php if ($project_image) : ?>

                                            <img
                                                src="<?php echo esc_url($project_image); ?>"
                                                alt="<?php echo esc_attr($project_title); ?> project" />

                                        <?php endif; ?>

                                    </div>

                                </div>

                                <div class="card__shade"></div>

                                <span class="card__tag">
                                    <?php echo esc_html($project_number . ' / ' . $project_total); ?>
                                </span>

                            </div>


                            <div class="card__info">

                                <div class="card__name">
                                    <span><?php echo esc_html($project_title); ?></span>
                                    <span><?php echo esc_html($project_title); ?></span>
                                </div>

                                <div class="card__meta">

                                    <span>
                                        <?php echo esc_html($project_discipline); ?>
                                    </span>

                                    <span>
                                        <?php echo esc_html($project_year); ?>
                                    </span>

                                </div>

                            </div>

                        </a>

                    </div>

                <?php endwhile; ?>

                <?php wp_reset_postdata(); ?>

            <?php else : ?>

                <p>No projects found.</p>

            <?php endif; ?>

        </div>

    </div>

</section>