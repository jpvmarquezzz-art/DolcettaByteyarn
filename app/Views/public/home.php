<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<section class="hero-section">
    <div class="bg-swirl-watermark" aria-hidden="true">
        <svg viewBox="0 0 900 600" fill="none">
            <path d="M220 490c-75-110-40-265 80-335 125-72 280-25 340 95 45 90-5 205-100 230-80 20-165-30-175-110-10-70 48-132 118-124" stroke="currentColor" stroke-width="92" stroke-linecap="round"/>
        </svg>
    </div>

    <div class="container hero-grid">
        <div class="hero-copy-col">
            <span class="eyebrow">Artisanal Gelateria</span>
            <h1 class="hero-title">A little scoop of <em>happiness.</em></h1>
            <p class="hero-copy">
                Velvety, slow-churned gelato crafted in small batches with <strong>thoughtful flavor pairings</strong>—bright fruit sorbetti, roasted nuts, and rich cocoa meant to be savored unhurriedly.
            </p>
            <div class="hero-actions">
                <a href="#flavors" class="btn btn-primary btn-pill btn-uppercase">Explore Our Flavors</a>
                <a href="#our-story" class="link-underline">Our Story</a>
            </div>
            <div class="hero-note" aria-hidden="true">
                <span>Come taste the difference</span>
                <svg width="36" height="18" viewBox="0 0 36 18" fill="none">
                    <path d="M2 13c10-9 22-9 31-3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    <path d="M28 5l5.5 5-6.5 2.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>

        <div class="hero-media">
            <div class="hero-arch-frame">
                <img
                    src="<?= base_url('assets/images/hero-gelato.jpg') ?>"
                    alt="Two scoops of pistachio and strawberry gelato served in a ceramic cup with fresh cherries"
                    width="1400"
                    height="933"
                >
            </div>
        </div>
    </div>

    <div class="scroll-cue" aria-hidden="true">
        <span class="scroll-cue-line"></span>
        <span>Scroll</span>
    </div>
</section>

<section id="flavors" class="section-block section-butter-soft">
    <div class="container">
        <div class="section-header-center">
            <span class="eyebrow-badge">Today's Selection</span>
            <h2 class="section-title">Fresh from the gelato counter</h2>
            <p class="section-subtitle">
                Crafted in small batches and served straight from our counter tubs. <strong>Availability updates live</strong> as scoops are served.
            </p>
        </div>

        <div style="text-align:center;">
            <div class="craft-pill-bar" aria-hidden="true">
                <span>Traditional Gelato</span>
                <span class="craft-pill-sep">|</span>
                <span>Genuine Sorbetto</span>
                <span class="craft-pill-sep">|</span>
                <span>Small-Batch Craft</span>
            </div>
        </div>

        <?php if ($products === []) : ?>
            <div class="empty-state-box">
                <h3>Our gelato counter is currently being prepared</h3>
                <p>New small-batch flavors will appear here as soon as they are ready for service.</p>
            </div>
        <?php else : ?>
            <div class="flavor-grid">
                <?php foreach ($products as $product) : ?>
                    <?php $isInStock = ! empty($product['in_stock']); ?>
                    <article class="flavor-card <?= $isInStock ? '' : 'is-sold-out' ?>">
                        <div class="flavor-tub-halo">
                            <div class="flavor-tub-inner">
                                <img
                                    src="<?= esc(product_image_url($product['image'] ?? null)) ?>"
                                    alt="<?= esc($product['name']) ?>"
                                    width="800"
                                    height="800"
                                    loading="lazy"
                                >
                            </div>
                            <?php if (! $isInStock) : ?>
                                <span class="flavor-soldout-tag">
                                    <svg class="icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"/>
                                        <line x1="8" y1="12" x2="16" y2="12"/>
                                    </svg>
                                    Sold Out
                                </span>
                            <?php endif; ?>
                        </div>
                        <h3 class="flavor-name">
                            <span class="flavor-accent-mark" aria-hidden="true">&amp;</span><?= esc($product['name']) ?>
                        </h3>
                        <p class="flavor-price"><?= esc(format_peso((string) $product['price'])) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section id="our-story" class="section-block section-butter">
    <div class="bg-swirl-watermark" aria-hidden="true">
        <svg viewBox="0 0 900 600" fill="none">
            <path d="M120 120c140-80 310-40 390 95 75 125 25 280-100 335-105 46-230-10-255-120" stroke="currentColor" stroke-width="84" stroke-linecap="round"/>
        </svg>
    </div>

    <div class="container story-grid">
        <div class="story-arch-frame">
            <img
                src="<?= base_url('assets/images/story-gelato.jpg') ?>"
                alt="Freshly churned dark chocolate, vanilla bean, and raspberry swirl gelato in chilled steel tubs"
                width="1200"
                height="900"
                loading="lazy"
            >
        </div>

        <div class="story-text">
            <span class="eyebrow">Our Story</span>
            <h2 class="section-title">Thoughtful flavors, unhurried joy.</h2>
            <p>
                <strong>Dolcetta is built around a simple pleasure:</strong> taking a quiet pause over a cool, creamy cup of gelato whose flavor feels unmistakable from the very first spoonful.
            </p>
            <p>
                We focus on clean, balanced pairings—nutty toasted pistachio alongside bright berries, deep bittersweet cocoa beside fragrant vanilla bean, and smooth caramel finished with just enough sea salt to keep every bite lively.
            </p>
            <p>
                Served slightly warmer and churned slower for a dense, silky texture, every batch is made to celebrate simple ingredients and unhurried conversation.
            </p>
            <div style="margin-top:1.5rem;">
                <a href="#flavors" class="btn btn-primary btn-pill btn-uppercase">Explore Our Flavors</a>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
