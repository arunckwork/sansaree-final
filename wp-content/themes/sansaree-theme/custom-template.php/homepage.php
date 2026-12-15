<?php
/* Template Name: Homepage */

get_header();
?>

<!-- slider -->
<?php
$slider_query = new WP_Query(array(
    'post_type' => 'home_slider',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'orderby' => 'menu_order date',
    'order' => 'ASC',
));

if ($slider_query->have_posts()): ?>
    <div class="tf-slideshow slider-effect-fade position-relative">
        <div dir="ltr" class="swiper tf-sw-slideshow" data-preview="1" data-tablet="1" data-mobile="1" data-centered="false"
            data-space="0" data-loop="true" data-auto-play="true" data-delay="2000" data-speed="1000">
            <div class="swiper-wrapper">
                <?php
                $slide_index = 1;
                while ($slider_query->have_posts()):
                    $slider_query->the_post();
                    $image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    $alt_text = esc_attr(get_the_title());
                    ?>
                    <div class="swiper-slide">
                        <a href="#" class="wrap-slider">
                            <?php if ($image_url): ?>
                                <img class="lazyload" data-src="<?php echo esc_url($image_url); ?>"
                                    src="<?php echo esc_url($image_url); ?>" alt="<?php echo $alt_text; ?>">
                            <?php endif; ?>
                            <div class="box-content"></div>
                        </a>
                    </div>
                    <?php
                    $slide_index++;
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        </div>
        <div class="wrap-pagination">
            <div class="container">
                <div class="sw-dots line-white-pagination sw-pagination-slider justify-content-center"></div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- categories -->
<section class="flat-spacing-20">
    <div class="container">
        <div class="tf-categories-wrap">
            <div class="tf-categories-container">
                <?php

                $uncategorized = get_term_by('slug', 'uncategorized', 'product_cat');
                $exclude_ids = $uncategorized ? array($uncategorized->term_id) : array();

                $product_categories = get_terms(array(
                    'taxonomy' => 'product_cat',
                    'hide_empty' => false,
                    'exclude' => $exclude_ids,
                    // 'parent'  => 0,
                    'orderby' => 'ID',
                    'order' => 'ASC',
                ));

                if (!empty($product_categories) && !is_wp_error($product_categories)):

                    foreach ($product_categories as $category):

                        $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
                        $image = wp_get_attachment_url($thumbnail_id);

                        ?>
                        <div class="collection-item-circle hover-img">
                            <a href="<?php echo esc_url(get_term_link($category)); ?>" class="collection-image img-style">
                                <?php if ($image): ?>
                                    <img class="lazyload" data-src="<?php echo esc_url($image); ?>"
                                        src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($category->name); ?>">
                                <?php endif; ?>
                            </a>
                            <div class="collection-content text-center">
                                <a href="<?php echo esc_url(get_term_link($category)); ?>"
                                    class="link title fw-6"><?php echo esc_html($category->name); ?></a>
                            </div>
                        </div>
                        <?php

                    endforeach;

                endif;

                ?>

            </div>
            <div class="tf-shopall-wrap">
                <div class="collection-item-circle tf-shopall">
                    <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"
                        class="collection-image img-style tf-shopall-icon">
                        <i class="icon icon-arrow1-top-left"></i>
                    </a>
                    <div class="collection-content text-center">
                        <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="link title fw-6">Shop
                            all</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /categories -->




<!-- Shop -->
<section class="flat-spacing-5 pt_0 flat-seller">
    <div class="container">
        <div class="flat-title">
            <span class="title wow fadeInUp" data-wow-delay="0s"
                style="visibility: visible; animation-delay: 0s; animation-name: fadeInUp;">Best Seller</span>
            <p class="sub-title wow fadeInUp" data-wow-delay="0s"
                style="visibility: visible; animation-delay: 0s; animation-name: fadeInUp;">Shop the Latest Styles: Stay
                ahead of the
                curve with our newest arrivals</p>
        </div>
        <div id="product-grid" class="grid-layout loadmore-item wow fadeInUp" data-wow-delay="0s" data-grid="grid-4"
            style="visibility: visible; animation-delay: 0s; animation-name: fadeInUp;">
            <?php

            $args = array(
                'post_type' => 'product',
                'posts_per_page' => 4,
                'post_status' => 'publish',
                'tax_query' => array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field' => 'slug',
                        'terms' => 'sarees'
                    ),
                    array(
                        'taxonomy' => 'product_tag',
                        'field' => 'slug',
                        'terms' => 'new'
                    )
                ),
                'meta_key' => '_stock',
                'orderby' => 'meta_value',
                'order' => 'DESC',
                'meta_query' => array(
                    array(
                        'key' => '_stock_status',
                        'value' => 'instock',
                        'compare' => '=',
                    ),
                ),
            );


            $products = new WP_Query($args);


            if ($products->have_posts()):

                while ($products->have_posts()):
                    $products->the_post();

                    global $product;

                    $main_image_url = get_the_post_thumbnail_url($product->get_id(), 'woocommerce_thumbnail');
                    if (!$main_image_url) {
                        $main_image_url = wc_placeholder_img_src('woocommerce_thumbnail');
                    }

                    $gallery_image_ids = $product->get_gallery_image_ids();
                    $has_hover_img = !empty($gallery_image_ids) && !empty($gallery_image_ids[0]);
                    $hover_image_url = $has_hover_img ? wp_get_attachment_image_url($gallery_image_ids[0], 'woocommerce_thumbnail') : '';
                    ?>
                    <!-- card product 1 -->
                    <div class="card-product fl-item <?php echo !$has_hover_img ? ' none-hover' : ''; ?>"
                        style="display: block;">
                        <div class="card-product-wrapper">
                            <a href="<?php the_permalink(); ?>" class="product-img">
                                <img class="img-product ls-is-cached lazyloaded"
                                    data-src="<?php echo esc_url($main_image_url); ?>"
                                    src="<?php echo esc_url($main_image_url); ?>"
                                    alt="<?php echo esc_attr(get_the_title()); ?>">
                                <?php if ($has_hover_img): ?>
                                    <img class="img-hover ls-is-cached lazyloaded"
                                        data-src="<?php echo esc_url($hover_image_url); ?>"
                                        src="<?php echo esc_url($hover_image_url); ?>"
                                        alt="<?php echo esc_attr(get_the_title()); ?>">
                                <?php endif; ?>
                            </a>
                            <div class="list-product-btn">
                                <a href="#quick_add"
                                    data-bs-toggle="modal"
                                    class="box-icon bg_white quick-add tf-btn-loading"
                                    data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
                                    data-product-title="<?php echo esc_attr( get_the_title() ); ?>"
                                    data-product-price="<?php echo esc_attr( $product->get_price() ); ?>"
                                    data-product-image="<?php echo esc_url( $main_image_url ); ?>"
                                    data-product-url="<?php echo esc_url( get_permalink() ); ?>"
                                    data-product-stock="<?php echo esc_attr( $product->get_stock_quantity() ); ?>">
                                    <span class="icon icon-bag"></span>
                                    <span class="tooltip">Quick Add</span>
                                </a>
                                <a href="#" class="box-icon bg_white wishlist btn-icon-action">
                                    <span class="icon icon-heart"></span>
                                    <span class="tooltip">Add to Wishlist</span>
                                    <span class="icon icon-delete"></span>
                                </a>

                                <a href="#quick_view"
                                    data-bs-toggle="modal"
                                    class="box-icon bg_white quickview tf-btn-loading"
                                    data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
                                    <span class="icon icon-view"></span>
                                    <span class="tooltip">Quick View</span>
                                </a>
                            </div>

                        </div>
                        <div class="card-product-info">
                            <a href="<?php the_permalink(); ?>" class="title link">
                                <?php the_title(); ?>
                            </a>

                            <span class="price">
                                <span class="old-price">
                                    <?php echo wc_price($product->get_regular_price()); ?>
                                </span>
                                <?php echo wc_price($product->get_price()); ?>
                            </span>

                        </div>
                    </div>
                <?php endwhile;
            endif; ?>
            <!-- card product 2 -->
            <!-- <div class="card-product fl-item" style="display: block;">
                <div class="card-product-wrapper">
                    <a href="product-detail.html" class="product-img">
                        <img class="img-product ls-is-cached lazyloaded"
                            data-src="<?php echo get_template_directory_uri(); ?>/images/sree-img/img/pr/IDN-66339_LIGHT_20PURPLE_19710_TGC15229834-pic1.JPG"
                            src="<?php echo get_template_directory_uri(); ?>/images/sree-img/img/pr/IDN-66339_LIGHT_20PURPLE_19710_TGC15229834-pic1.JPG"
                            alt="image-product">
                        <img class="img-hover ls-is-cached lazyloaded"
                            data-src="<?php echo get_template_directory_uri(); ?>/images/sree-img/img/pr/IDN-66339_LIGHT_20PURPLE_74451_TGC15229834-pic2.JPG"
                            src="<?php echo get_template_directory_uri(); ?>/images/sree-img/img/pr/IDN-66339_LIGHT_20PURPLE_74451_TGC15229834-pic2.JPG"
                            alt="image-product">
                    </a>
                    <div class="list-product-btn">
                        <a href="#quick_add" data-bs-toggle="modal" class="box-icon bg_white quick-add tf-btn-loading">
                            <span class="icon icon-bag"></span>
                            <span class="tooltip">Quick Add</span>
                        </a>
                        <a href="#" class="box-icon bg_white wishlist btn-icon-action">
                            <span class="icon icon-heart"></span>
                            <span class="tooltip">Add to Wishlist</span>
                            <span class="icon icon-delete"></span>
                        </a>

                        <a href="#quick_view" data-bs-toggle="modal" class="box-icon bg_white quickview tf-btn-loading">
                            <span class="icon icon-view"></span>
                            <span class="tooltip">Quick View</span>
                        </a>
                    </div>


                </div>
                <div class="card-product-info">
                    <a href="product-detail.html" class="title link">Girls 2 Pc Set </a>
                    <span class="price">From ₹ 18.95</span>

                </div>
            </div> -->



        </div>
        <?php if ($products->max_num_pages > 1): ?>
            <div class="tf-pagination-wrap view-more-button text-center">
                <button class="tf-btn-loading tf-loading-default style-2 btn-loadmore " id="load-more-products"
                    data-page="1" data-max-pages="<?php echo $products->max_num_pages; ?>"
                    data-nonce="<?php echo wp_create_nonce('load_more_products'); ?>"><span class="text">Load
                        more</span></button>
            </div>
        <?php endif; ?>
    </div>
</section>
<!-- /shop -->

<!-- Icon box -->
<section class="flat-spacing-11 pb_15 flat-iconbox wow fadeInUp" data-wow-delay="0s">
    <div class="container">
        <div class="wrap-carousel wrap-mobile">
            <div dir="ltr" class="swiper tf-sw-mobile" data-preview="1" data-space="15">
                <div class="swiper-wrapper wrap-iconbox">
                    <div class="swiper-slide">
                        <div class="tf-icon-box style-border-line text-center">
                            <div class="icon">
                                <i class="icon-shipping"></i>
                            </div>
                            <div class="content">
                                <div class="title">Fast Shipping</div>
                                <p>Free shipping over order ₹ 120</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tf-icon-box style-border-line text-center">
                            <div class="icon">
                                <i class="icon-payment fs-22"></i>
                            </div>
                            <div class="content">
                                <div class="title">Flexible Payment</div>
                                <p>Pay with Multiple Credit Cards</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tf-icon-box style-border-line text-center">
                            <div class="icon">
                                <i class="icon-return fs-22"></i>
                            </div>
                            <div class="content">
                                <div class="title">Instant In-Store Experience </div>
                                <p>Instant In-Store Experience </p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="tf-icon-box style-border-line text-center">
                            <div class="icon">
                                <i class="icon-suport"></i>
                            </div>
                            <div class="content">
                                <div class="title">Premium Support</div>
                                <p>24 hours a day, 7 days a week</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="sw-dots style-2 sw-pagination-mb justify-content-center"></div>
        </div>
    </div>
</section>
<!-- /Icon box -->



<?php
get_footer();
?>