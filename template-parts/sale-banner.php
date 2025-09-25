<section class="eos-section">
    <div class="container">
        <div class="eos-wrapper">

            <!-- Left Banner -->
            <div class="eos-banner">
                <img src="<?php the_field('eos_banner_image'); ?>" alt="<?php the_field('eos_banner_title'); ?>" class="eos-banner-img">
                <div class="eos-banner-content">
                    <span class="eos-badge"><?php the_field('eos_banner_title'); ?></span>
                    <h2 class="eos-title"><?php the_field('eos_banner_subtitle'); ?></h2>
                    <p class="eos-subtitle"><?php the_field('eos_banner_description'); ?></p>
                    <a href="<?php the_field('eos_banner_button_url'); ?>" class="btn eos-btn"><?php the_field('eos_banner_button_text'); ?></a>
                </div>
            </div>

            <!-- Right Products -->
            <div class="eos-products" style="margin-left:-207px;">

                <!-- Product 1 -->
                <div class="eos-card">
                    <div class="eos-actions">
                        <img class="eos-heart" src="<?php echo get_template_directory_uri(); ?>/assets/icons/heart.svg" alt="Add to wishlist">
                    </div>
                    <img class="eos-img" src="<?php the_field('eos_product_1_image'); ?>" alt="<?php the_field('eos_product_1_name'); ?>">
                    <div class="eos-details">
                        <span class="eos-brand" style="font-weight: 400; font-size: 10px; color: #717171;"><?php the_field('eos_product_1_brand'); ?></span>
                        <div class="eos-rating" style="margin-left:159px;margin-top: -19px;">
                            <span class="eos-stars">&#9733;</span>
                            <span class="eos-rating-value"><?php the_field('eos_product_1_rating'); ?></span>
                        </div>
                        <p class="eos-name" style="color:#2A2A2A"><?php the_field('eos_product_1_name'); ?></p>
                        <ul class="eos-colors">
                            <?php
                            $colors1 = explode(',', get_field('eos_product_1_colors'));
                            foreach ($colors1 as $color) {
                                echo '<li style="background-color:' . trim($color) . ';"></li>';
                            }
                            ?>
                        </ul>
                        <div class="eos-price"><?php the_field('eos_product_1_price'); ?> <span class="eos-old-price"><?php the_field('eos_product_1_old_price'); ?></span></div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="eos-card">
                    <div class="eos-actions">
                        <img class="eos-heart" src="<?php echo get_template_directory_uri(); ?>/assets/icons/heart.svg" alt="Add to wishlist">
                    </div>
                    <img class="eos-img" src="<?php the_field('eos_product_2_image'); ?>" alt="<?php the_field('eos_product_2_name'); ?>">
                    <div class="eos-details">
                        <span class="eos-brand" style="font-weight: 400; font-size: 10px; color: #717171;"><?php the_field('eos_product_2_brand'); ?></span>
                        <div class="eos-rating" style="margin-left:159px;margin-top: -19px;">
                            <span class="eos-stars">&#9733;</span>
                            <span class="eos-rating-value"><?php the_field('eos_product_2_rating'); ?></span>
                        </div>
                        <p class="eos-name" style="color:#2A2A2A"><?php the_field('eos_product_2_name'); ?></p>
                        <ul class="eos-colors">
                            <?php
                            $colors2 = explode(',', get_field('eos_product_2_colors'));
                            foreach ($colors2 as $color) {
                                echo '<li style="background-color:' . trim($color) . ';"></li>';
                            }
                            ?>
                        </ul>
                        <div class="eos-price"><?php the_field('eos_product_2_price'); ?> <span class="eos-old-price"><?php the_field('eos_product_2_old_price'); ?></span></div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="eos-card">
                    <div class="eos-actions">
                        <img class="eos-heart" src="<?php echo get_template_directory_uri(); ?>/assets/icons/heart.svg" alt="Add to wishlist">
                    </div>
                    <img class="eos-img" src="<?php the_field('eos_product_3_image'); ?>" alt="<?php the_field('eos_product_3_name'); ?>">
                    <div class="eos-details">
                        <span class="eos-brand" style="font-weight: 400; font-size: 10px; color: #717171;"><?php the_field('eos_product_3_brand'); ?></span>
                        <div class="eos-rating" style="margin-left:159px;margin-top: -19px;">
                            <span class="eos-stars">&#9733;</span>
                            <span class="eos-rating-value"><?php the_field('eos_product_3_rating'); ?></span>
                        </div>
                        <p class="eos-name" style="color:#2A2A2A"><?php the_field('eos_product_3_name'); ?></p>
                        <ul class="eos-colors">
                            <?php
                            $colors3 = explode(',', get_field('eos_product_3_colors'));
                            foreach ($colors3 as $color) {
                                echo '<li style="background-color:' . trim($color) . ';"></li>';
                            }
                            ?>
                        </ul>
                        <div class="eos-price"><?php the_field('eos_product_3_price'); ?> <span class="eos-old-price"><?php the_field('eos_product_3_old_price'); ?></span></div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
