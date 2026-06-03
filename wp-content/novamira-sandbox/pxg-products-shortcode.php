<?php
/**
 * Dynamic PXG WooCommerce product grid shortcode.
 *
 * Usage in Elementor shortcode widget:
 *   [pxg_product_grid limit="8"]
 */

if (!defined('ABSPATH')) {
    exit;
}

add_shortcode('pxg_product_grid', function ($atts) {
    if (!class_exists('WooCommerce')) {
        return '';
    }

    $atts = shortcode_atts([
        'limit' => 8,
        'category' => '',
    ], $atts, 'pxg_product_grid');

    $tax_query = [];
    if (!empty($atts['category'])) {
        $tax_query[] = [
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => array_map('trim', explode(',', $atts['category'])),
        ];
    }

    $query = new WP_Query([
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => (int) $atts['limit'],
        'orderby' => 'menu_order date',
        'order' => 'DESC',
        'tax_query' => $tax_query,
    ]);

    if (!$query->have_posts()) {
        return '';
    }

    ob_start();
    ?>
    <style>
      .pxg-dynamic-products {
        --pxg-gold: #c9952f;
        --pxg-card: #141414;
        --pxg-card-media: #202020;
        --pxg-border: #2e2e2e;
        --pxg-text: #ffffff;
        --pxg-muted: #a3a3a3;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        width: 100%;
      }

      .pxg-product-card {
        display: flex;
        flex-direction: column;
        min-height: 295px;
        padding: 24px 16px 22px;
        background: var(--pxg-card);
        border: 1px solid var(--pxg-border);
        color: var(--pxg-text);
        text-decoration: none;
        transition: border-color 180ms ease, transform 180ms ease;
      }

      .pxg-product-card:hover {
        border-color: rgba(201, 149, 47, .7);
        transform: translateY(-2px);
      }

      .pxg-product-meta {
        display: flex;
        align-items: center;
        gap: 18px;
        min-height: 18px;
        margin-bottom: 22px;
        font-family: Oswald, sans-serif;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 4px;
        line-height: 1;
        text-transform: uppercase;
        color: var(--pxg-muted);
      }

      .pxg-product-badge {
        color: var(--pxg-gold);
      }

      .pxg-product-image {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 142px;
        margin-bottom: 20px;
        background: var(--pxg-card-media);
        border: 1px solid var(--pxg-border);
        overflow: hidden;
      }

      .pxg-product-image img {
        width: auto;
        max-width: 82%;
        height: auto;
        max-height: 128px;
        object-fit: contain;
        display: block;
      }

      .pxg-product-title {
        margin: 0 0 10px;
        font-family: Oswald, sans-serif;
        font-size: 23px;
        font-weight: 700;
        line-height: 1.05;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--pxg-text);
      }

      .pxg-product-price {
        margin-top: auto;
        font-family: Oswald, sans-serif;
        font-size: 16px;
        font-weight: 700;
        letter-spacing: 1px;
        color: var(--pxg-gold);
      }

      .pxg-products-action {
        margin-top: 24px;
        text-align: center;
      }

      .pxg-products-action a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 276px;
        min-height: 42px;
        padding: 11px 24px;
        border: 1px solid var(--pxg-gold);
        color: var(--pxg-gold);
        font-family: Oswald, sans-serif;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        text-decoration: none;
      }

      .pxg-products-action a:hover {
        background: rgba(201, 149, 47, .1);
      }

      @media (max-width: 1024px) {
        .pxg-dynamic-products {
          grid-template-columns: repeat(2, minmax(0, 1fr));
        }
      }

      @media (max-width: 640px) {
        .pxg-dynamic-products {
          grid-template-columns: 1fr;
          gap: 14px;
        }

        .pxg-product-card {
          min-height: 270px;
        }

        .pxg-product-title {
          font-size: 21px;
        }
      }
    </style>

    <div class="pxg-dynamic-products">
      <?php while ($query->have_posts()) : $query->the_post(); ?>
        <?php
        $product = wc_get_product(get_the_ID());
        if (!$product) {
            continue;
        }
        $terms = wp_get_post_terms(get_the_ID(), 'product_cat');
        $category = !empty($terms) && !is_wp_error($terms) ? $terms[0]->name : '';
        $badge = get_post_meta(get_the_ID(), '_pxg_badge', true);
        ?>
        <a class="pxg-product-card" href="<?php echo esc_url(get_permalink()); ?>">
          <div class="pxg-product-meta">
            <?php if ($category) : ?><span><?php echo esc_html($category); ?></span><?php endif; ?>
            <?php if ($badge) : ?><span class="pxg-product-badge"><?php echo esc_html($badge); ?></span><?php endif; ?>
          </div>
          <div class="pxg-product-image">
            <?php if (has_post_thumbnail()) : ?>
              <?php echo get_the_post_thumbnail(get_the_ID(), 'medium_large', ['loading' => 'lazy']); ?>
            <?php endif; ?>
          </div>
          <h3 class="pxg-product-title"><?php echo esc_html($product->get_name()); ?></h3>
          <div class="pxg-product-price"><?php echo wp_kses_post($product->get_price_html()); ?></div>
        </a>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
    <div class="pxg-products-action">
      <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>">Alle Produkte auf LS-GOLF.CH</a>
    </div>
    <?php

    return ob_get_clean();
});
