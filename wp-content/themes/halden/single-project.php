<?php
get_header();

if (have_posts()) :
    while (have_posts()) :
        the_post();

        // ACF project details group
        $project = get_field('project_details');

        if (!is_array($project)) {
            $project = [];
        }

        // Support both flat and nested ACF group values
        $details = $project['basic_details'] ?? [];
        $content = $project['content'] ?? [];
        $images = $project['images'] ?? [];
        $statistics = $project['statistics'] ?? [];

        if (!is_array($details)) $details = [];
        if (!is_array($content)) $content = [];
        if (!is_array($images)) $images = [];
        if (!is_array($statistics)) $statistics = [];

        // Your current ACF output is flat, so check that first
        $client = $project['client'] ?? $details['client'] ?? '';
        $discipline = $project['discipline'] ?? $details['discipline'] ?? '';
        $year = $project['year'] ?? $details['year'] ?? '';

        $lead = $project['lead'] ?? $content['lead'] ?? '';
        $brief = $project['brief'] ?? $content['brief'] ?? '';
        $approach = $project['approach'] ?? $content['approach'] ?? '';

        $hero_image = $project['hero_image'] ?? $images['hero_image'] ?? '';
        $gallery_image_1 = $project['gallery_image_1'] ?? $images['gallery_image_1'] ?? '';
        $gallery_image_2 = $project['gallery_image_2'] ?? $images['gallery_image_2'] ?? '';

        $stat_1_value = $project['stat_1_value'] ?? $statistics['stat_1_value'] ?? '';
        $stat_1_label = $project['stat_1_label'] ?? $statistics['stat_1_label'] ?? '';
        $stat_2_value = $project['stat_2_value'] ?? $statistics['stat_2_value'] ?? '';
        $stat_2_label = $project['stat_2_label'] ?? $statistics['stat_2_label'] ?? '';
        $stat_3_value = $project['stat_3_value'] ?? $statistics['stat_3_value'] ?? '';
        $stat_3_label = $project['stat_3_label'] ?? $statistics['stat_3_label'] ?? '';

        // ACF image fields may return URL, array or attachment ID
        $get_image_url = function ($image) {
            if (is_array($image)) {
                return $image['url'] ?? '';
            }

            if (is_numeric($image)) {
                return wp_get_attachment_image_url((int) $image, 'full') ?: '';
            }

            return is_string($image) ? $image : '';
        };

        $hero_url = $get_image_url($hero_image);
        $gallery_url_1 = $get_image_url($gallery_image_1);
        $gallery_url_2 = $get_image_url($gallery_image_2);

        // Find next project
        $next_query = new WP_Query([
            'post_type'      => get_post_type(),
            'posts_per_page' => 1,
            'post_status'    => 'publish',
            'post__not_in'   => [get_the_ID()],
            'orderby'        => 'date',
            'order'          => 'ASC',
        ]);
?>

        <div data-view="project">
            <div class="view__inner">

                <div class="crumbs" style="--d:0">
                    <a class="crumbs__back"
                        href="<?php echo esc_url(get_post_type_archive_link(get_post_type()) ?: home_url('/')); ?>"
                        aria-label="Back to work">←</a>

                    <span class="label">
                        <a href="<?php echo esc_url(get_post_type_archive_link(get_post_type()) ?: home_url('/')); ?>">Work</a>
                        &nbsp;/&nbsp;
                        <em><?php the_title(); ?></em>
                    </span>
                </div>

                <h1 class="p-title">
                    <?php echo esc_html(get_the_title()); ?>
                </h1>

                <dl class="p-meta">

                    <div style="--d:350">
                        <dt class="label">Client</dt>
                        <dd><?php echo esc_html($client); ?></dd>
                    </div>

                    <div style="--d:440">
                        <dt class="label">Discipline</dt>
                        <dd><?php echo esc_html($discipline); ?></dd>
                    </div>

                    <div style="--d:530">
                        <dt class="label">Year</dt>
                        <dd><?php echo esc_html($year); ?></dd>
                    </div>

                    <div style="--d:530">
                        <dt class="label">Case</dt>
                        <dd>02 / 04</dd>
                    </div>

                    <div style="--d:700">
                        <p><?php echo esc_html($lead); ?></p>
                    </div>

                </dl>

                <?php if ($hero_url) : ?>
                    <div class="p-hero" style="--d:800">
                        <div class="art">
                            <img
                                src="<?php echo esc_url($hero_url); ?>"
                                alt="<?php echo esc_attr(get_the_title()); ?>">
                        </div>
                    </div>
                <?php endif; ?>

                <section class="p-body" style="--d:900">

                    <div>
                        <span class="label"><b>(01)</b> Brief</span>
                        <h3><?php echo esc_html($brief); ?></h3>
                    </div>

                    <div>
                        <span class="label"><b>(02)</b> Approach</span>
                        <p style="margin-top:18px">
                            <?php echo esc_html($approach); ?>
                        </p>
                        <p>
                            <?php echo esc_html($brief); ?>
                        </p>
                    </div>

                </section>

                <?php if ($gallery_url_1 || $gallery_url_2) : ?>
                  <div class="p-pair" style="--d:1000">

                        <?php if ($gallery_url_1) : ?>
                            <div class="art">
                                <img src="<?php echo esc_url($gallery_url_1); ?>"
                                    alt="<?php echo esc_attr(get_the_title()); ?>">
                            </div>
                        <?php endif; ?>

                        <?php if ($gallery_url_2) : ?>
                            <div class="art">
                                <img src="<?php echo esc_url($gallery_url_2); ?>"
                                    alt="<?php echo esc_attr(get_the_title()); ?>">
                            </div>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>

               <section class="p-stats" style="--d:1100">

                    <?php if ($stat_1_value || $stat_1_label) : ?>
                        <div>
                            <strong><?php echo esc_html($stat_1_value); ?></strong>
                            <span class="label"><?php echo esc_html($stat_1_label); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($stat_2_value || $stat_2_label) : ?>
                        <div>
                            <strong><?php echo esc_html($stat_2_value); ?></strong>
                            <span class="label"><?php echo esc_html($stat_2_label); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($stat_3_value || $stat_3_label) : ?>
                        <div>
                            <strong><?php echo esc_html($stat_3_value); ?></strong>
                            <span class="label"><?php echo esc_html($stat_3_label); ?></span>
                        </div>
                    <?php endif; ?>

                </section>

                <?php if ($next_query->have_posts()) : ?>
                    <?php while ($next_query->have_posts()) : $next_query->the_post(); ?>

                        <a class="next" href="<?php the_permalink(); ?>" data-cursor>

                            <div>
                                <span class="label"><b>(Next)</b> Project</span>
                                <span class="next__name"><?php the_title(); ?></span>
                            </div>

                            <div class="next__thumb">
                                <?php
                                $next_project = get_field('project_details', get_the_ID());
                                $next_image = $next_project['hero_image'] ?? '';

                                if (is_array($next_image)) {
                                    $next_image = $next_image['url'] ?? '';
                                } elseif (is_numeric($next_image)) {
                                    $next_image = wp_get_attachment_image_url($next_image, 'medium_large');
                                }

                                if ($next_image) :
                                ?>
                                    <img
                                        src="<?php echo esc_url($next_image); ?>"
                                        alt="<?php echo esc_attr(get_the_title()); ?>">
                                <?php endif; ?>
                            </div>

                        </a>

                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php endif; ?>

            </div>
        </div>

<?php
    endwhile;
endif;

get_footer();
