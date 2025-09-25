<section class="bestsellers-section">
    <div class="container">
        <div class="bestsellers-header">
            <h2 class="bestsellers-heading"><?php echo get_field('bestsellers_heading'); ?></h2>
            <div class="bestsellers-toggle">
                <button class="toggle-btn active"><?php echo get_field('toggle_btn_1'); ?></button>
                <button class="toggle-btn"><?php echo get_field('toggle_btn_2'); ?></button>
            </div>
        </div>

        <div class="bestsellers-grid">

            <?php 
            // Loop through 4 products manually
            for ($i = 1; $i <= 4; $i++) :
                $badge = get_field("product_{$i}_badge");
                $badge_class = get_field("product_{$i}_badge_class");
                $img = get_field("product_{$i}_img");
                $brand = get_field("product_{$i}_brand");
                $rating = get_field("product_{$i}_rating");
                $name = get_field("product_{$i}_name");
                $colors = explode(',', get_field("product_{$i}_colors"));
                $price = get_field("product_{$i}_price");
            ?>
                <div class="product-card">
                    <?php if($badge): ?>
                        <div class="product-badge <?php echo esc_attr($badge_class); ?>">
                            <?php echo esc_html($badge); ?>
                        </div>
                    <?php endif; ?>

                    <div class="product-actions" style="width:32px; height:32px;">
                        <img class="heart-icon" src="<?php echo get_template_directory_uri(); ?>/assets/icons/heart.svg" alt="Add to wishlist">
                    </div>

                    <img class="product-main-img" src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>">

                    <div class="product-details">
                        <span class="product-brand" style="margin-bottom:-20px;"><?php echo esc_html($brand); ?></span>
                        <div class="product-rating" style="margin-left:179px;">
                            <span class="stars">&#9733;</span>
                            <span class="rating-value"><?php echo esc_html($rating); ?></span>
                        </div>
                        <p class="product-name" style="color: #2A2A2A"><?php echo esc_html($name); ?></p>

                        <ul class="product-colors">
                            <?php foreach($colors as $color): ?>
                                <li style="background-color: <?php echo esc_attr($color); ?>;"></li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="product-price">
                            <?php echo esc_html($price); ?>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>

        </div>
    </div>
</section>
