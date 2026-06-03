<?php
/**
 * PXG WooCommerce product seeder.
 *
 * Usage:
 *   wp pxg seed-products
 *   wp pxg seed-products --dry-run
 *
 * Idempotent by SKU. It creates/updates product data only; images are left for manual setup.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (defined('WP_CLI') && WP_CLI && class_exists('WooCommerce')) {
    WP_CLI::add_command('pxg seed-products', function ($args, $assoc_args) {
        $dry_run = !empty($assoc_args['dry-run']);

        $products = [
            [
                'name' => 'PXG Wildcat Komboset',
                'sku' => 'PXG-WILDCAT-KOMBOSET',
                'price' => '1999.00',
                'category' => 'Komboset',
                'short' => 'Premium PXG Wildcat Komboset für maximale Spielbarkeit und Performance.',
                'description' => 'PXG Wildcat Komboset mit leistungsstarker Kombination aus Fehlerverzeihung, Distanz und Kontrolle. Ideal für Golfer, die ein hochwertiges Komplettset mit PXG Performance suchen.',
                'badge' => 'Top',
            ],
            [
                'name' => 'PXG Gen8 0311T 5-PW',
                'sku' => 'PXG-GEN8-0311T-5PW',
                'price' => '1494.00',
                'category' => 'Eisen',
                'short' => 'Tour-inspiriertes PXG Gen8 0311T Eisen Set von 5-PW.',
                'description' => 'PXG Gen8 0311T 5-PW Eisen für Spieler, die präzise Kontrolle, kompaktes Profil und Tour-Level-Feedback wünschen.',
                'badge' => 'Neu',
            ],
            [
                'name' => 'PXG Gen8 0311P 5-PW',
                'sku' => 'PXG-GEN8-0311P-5PW',
                'price' => '1494.00',
                'category' => 'Eisen',
                'short' => 'PXG Gen8 0311P Eisen Set mit ausgewogener Performance.',
                'description' => 'PXG Gen8 0311P 5-PW Eisen kombinieren Distanz, Gefühl und Kontrolle für ein breites Spektrum anspruchsvoller Spieler.',
                'badge' => 'Neu',
            ],
            [
                'name' => 'PXG Gen8 0311XP 5-PW',
                'sku' => 'PXG-GEN8-0311XP-5PW',
                'price' => '1494.00',
                'category' => 'Eisen',
                'short' => 'PXG Gen8 0311XP Eisen Set mit zusätzlicher Fehlerverzeihung.',
                'description' => 'PXG Gen8 0311XP 5-PW Eisen liefern hohe Ballgeschwindigkeit, Stabilität und einfache Spielbarkeit für maximale Unterstützung.',
                'badge' => 'Neu',
            ],
            [
                'name' => 'PXG Gen7 0311XP Black 5-PW',
                'sku' => 'PXG-GEN7-0311XP-BLACK-5PW',
                'price' => '1314.00',
                'category' => 'Eisen',
                'short' => 'PXG Gen7 0311XP Black Eisen Set mit markantem Finish.',
                'description' => 'PXG Gen7 0311XP Black 5-PW Eisen mit spielunterstützender Konstruktion, kraftvoller Optik und verlässlicher Performance.',
                'badge' => '',
            ],
            [
                'name' => 'PXG Gen7 0311XP 5-PW',
                'sku' => 'PXG-GEN7-0311XP-5PW',
                'price' => '1314.00',
                'category' => 'Eisen',
                'short' => 'PXG Gen7 0311XP Eisen Set für leichte Spielbarkeit.',
                'description' => 'PXG Gen7 0311XP 5-PW Eisen bieten hohe Fehlerverzeihung, starke Distanz und ein angenehmes Schlaggefühl.',
                'badge' => '',
            ],
            [
                'name' => 'PXG Gen7 0311P 5-PW',
                'sku' => 'PXG-GEN7-0311P-5PW',
                'price' => '1314.00',
                'category' => 'Eisen',
                'short' => 'PXG Gen7 0311P Eisen Set mit ausgewogenem Profil.',
                'description' => 'PXG Gen7 0311P 5-PW Eisen stehen für eine starke Mischung aus Kontrolle, Distanz und klassischem Spielgefühl.',
                'badge' => '',
            ],
            [
                'name' => 'PXG Black Ops 5-PW',
                'sku' => 'PXG-BLACK-OPS-5PW',
                'price' => '1134.00',
                'category' => 'Eisen',
                'short' => 'PXG Black Ops Eisen Set für moderne Performance.',
                'description' => 'PXG Black Ops 5-PW Eisen mit stabiler Konstruktion, moderner Spielbarkeit und kraftvoller Distanzleistung.',
                'badge' => '',
            ],
            [
                'name' => 'PXG Lightning Tour Mid',
                'sku' => 'PXG-LIGHTNING-TOUR-MID',
                'price' => '699.00',
                'category' => 'Driver',
                'short' => 'PXG Lightning Tour Mid Driver für präzise Tee-Shots.',
                'description' => 'PXG Lightning Tour Mid Driver mit kontrollierter Flugbahn, kraftvoller Ballgeschwindigkeit und hochwertigem Tour-Feeling.',
                'badge' => '',
            ],
            [
                'name' => 'PXG Lightning Max Lite',
                'sku' => 'PXG-LIGHTNING-MAX-LITE',
                'price' => '699.00',
                'category' => 'Driver',
                'short' => 'PXG Lightning Max Lite Driver mit leichter Spielbarkeit.',
                'description' => 'PXG Lightning Max Lite Driver für einfache Schwunggeschwindigkeit, Stabilität und verlässliche Länge vom Tee.',
                'badge' => '',
            ],
            [
                'name' => 'PXG Lightning Max 10K',
                'sku' => 'PXG-LIGHTNING-MAX-10K',
                'price' => '699.00',
                'category' => 'Driver',
                'short' => 'PXG Lightning Max 10K Driver mit maximaler Stabilität.',
                'description' => 'PXG Lightning Max 10K Driver entwickelt für hohe MOI-Stabilität, konstante Ballgeschwindigkeit und beeindruckende Fehlerverzeihung.',
                'badge' => '',
            ],
            [
                'name' => 'PXG Allan Putter - Xtreme Dark',
                'sku' => 'PXG-ALLAN-PUTTER-XD',
                'price' => '649.00',
                'category' => 'Putter',
                'short' => 'PXG Allan Putter im Xtreme Dark Finish.',
                'description' => 'PXG Allan Putter - Xtreme Dark für präzises Alignment, hochwertiges Feedback und konstante Performance auf dem Grün.',
                'badge' => '',
            ],
        ];

        $created = 0;
        $updated = 0;

        foreach ($products as $item) {
            $term = term_exists($item['category'], 'product_cat');
            if (!$term && !$dry_run) {
                $term = wp_insert_term($item['category'], 'product_cat');
            }
            $term_id = is_array($term) ? (int) $term['term_id'] : 0;

            $existing_id = wc_get_product_id_by_sku($item['sku']);
            $action = $existing_id ? 'update' : 'create';

            WP_CLI::log(sprintf('%s %s (%s)', strtoupper($action), $item['name'], $item['sku']));

            if ($dry_run) {
                continue;
            }

            $product = $existing_id ? wc_get_product($existing_id) : new WC_Product_Simple();
            if (!$product) {
                $product = new WC_Product_Simple();
            }

            $product->set_name($item['name']);
            $product->set_slug(sanitize_title($item['name']));
            $product->set_status('publish');
            $product->set_catalog_visibility('visible');
            $product->set_sku($item['sku']);
            $product->set_regular_price($item['price']);
            $product->set_price($item['price']);
            $product->set_short_description($item['short']);
            $product->set_description($item['description']);
            $product->set_category_ids($term_id ? [$term_id] : []);
            $product->set_manage_stock(false);
            $product->set_stock_status('instock');
            $product->save();

            update_post_meta($product->get_id(), '_pxg_badge', $item['badge']);
            update_post_meta($product->get_id(), '_pxg_seeded', '1');

            if ($existing_id) {
                $updated++;
            } else {
                $created++;
            }
        }

        if ($dry_run) {
            WP_CLI::success('Dry run complete. No products changed.');
            return;
        }

        WP_CLI::success(sprintf('PXG seed complete. Created: %d. Updated: %d.', $created, $updated));
    });
}
