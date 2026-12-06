<?php

/**
 * Section "Guides" — grille 
 *
 * @package Travel_Dams
 */
$guides = travel_dams_get_homepage_guides();

?>


<section class="guides-section">

    <div class="container container--wide">

        <div class="guides-section__panel">

            <div class="section-header">
                <div>
                    <span class="eyebrow eyebrow--secondary"><?= __('Itinéraires testés', 'travel-dams') ?></span>
                    <h2 class="section-title"><?php esc_html_e('Guides pour préparer son voyage', 'travel-dams'); ?></h2>
                    <p class="section-header__lead">
                        <?php esc_html_e("Itinéraires, budget, hébergement : ce que j'aurais aimé savoir avant de partir, tiré de mes propres voyages.", 'travel-dams'); ?>
                    </p>
                </div>
                <a href="<?= td_get_guides_page_url() ?>" class="section-header__link"><?= __('Tous les guides', 'travel-dams') ?> →</a>
            </div>

            <div class=" guides-section__grid">
                <?php foreach ($guides as $index => $guide) : ?>

                    <?php
                    $is_main = $index === 0 ? true : false;
                    $category = get_the_category($guide->ID)[0];
                    $class = '';
                    if (td_in_category(TD_SLUG_DESTINATIONS_GUIDES, $guide->ID)) $class = 'badge--secondary';
                    if (td_in_category(TD_SLUG_GUIDES, $guide->ID)) $class = 'badge--accent';
                    ?>

                    <a href="<?= get_permalink($guide->ID) ?>" class="guides-section__item <?= $is_main ? 'guides-section__item--main' : '' ?>">
                        <div class="guides-section__item-thumbnail">
                            <?php echo get_the_post_thumbnail($guide->ID, 'large',  array('class' => 'guides-section__image')); ?>
                        </div>
                        <div class="guides-section__item-body">
                            <div class="guides-section__item-eyebrow">

                                <span class="badge <?= $class ?>">
                                    <?= td_get_category_card_label($category) ?>
                                </span>
                                <?php if (td_get_country($guide->ID)) : ?>
                                    <span class="guides-section__item-country">
                                        <?= td_get_country($guide->ID)->name ?>
                                    </span>
                                <?php endif ?>
                            </div>
                            <h3 class="guides-section__item-title">
                                <?php if (carbon_get_post_meta($guide->ID, 'breadcrumb_title')) {
                                    echo carbon_get_post_meta($guide->ID, 'breadcrumb_title');
                                } else {
                                    echo $guide->post_title;
                                }
                                ?>
                            </h3>
                            <p class="guides-section__item-desc">
                                <?= $index === 0 ? $guide->post_excerpt : wp_trim_words($guide->post_excerpt, 10, '...') ?>
                            </p>

                            <?php
                            $pastilles = carbon_get_post_meta($guide->ID, 'td_pastilles');
                            ?>
                            <?php if (!empty($pastilles)) : ?>
                                <div class="guides-section__pills">

                                    <?php foreach ($pastilles as $pastille) : ?>
                                        <span class="badge badge--light ">
                                            <?php echo esc_html($pastille['label']); ?>
                                        </span>
                                    <?php endforeach ?>

                                </div>
                            <?php endif ?>
                        </div>

                    </a>

                <?php endforeach ?>
            </div>


        </div>
    </div>
</section>