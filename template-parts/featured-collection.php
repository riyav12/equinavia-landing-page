<?php
$img = get_field('featured_img');
$sub = get_field('featured_sub');
$head = get_field('featured_head');
$btn = get_field('featured_btn');
$url = get_field('featured_url');
?>

<?php if($img): ?>
<section class="featured-collection">
    <div class="featured-image" style="background-image: url('<?php echo esc_url($img); ?>');">
        <div class="featured-content container">
            <?php if($sub): ?><span class="featured-subheadline"><?php echo esc_html($sub); ?></span><?php endif; ?>
            <?php if($head): ?><h2 class="featured-headline"><?php echo esc_html($head); ?></h2><?php endif; ?>
            <?php if($btn && $url): ?><a href="<?php echo esc_url($url); ?>" class="featured-btn"><?php echo esc_html($btn); ?></a><?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>
