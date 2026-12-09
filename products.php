<?php
require_once 'config.php'; $pageTitle='Our Collection';
$products = [];
if ($pdo) { try { $products = $pdo->query("SELECT * FROM products WHERE is_active=1 ORDER BY is_featured DESC, id DESC")->fetchAll(); } catch (PDOException $e) {} }
$defaults = [
 ['name'=>'The Everyday Edit','category'=>'Women','description'=>'Versatile silhouettes and considered details for effortless everyday dressing.','image_url'=>'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=85'],
 ['name'=>'Modern Classics','category'=>'Men','description'=>'Clean, confident styles designed to move comfortably through your day.','image_url'=>'https://images.unsplash.com/photo-1516257984-b1b4d707412e?auto=format&fit=crop&w=900&q=85'],
 ['name'=>'Occasion Wear','category'=>'Women','description'=>'Distinctive looks for celebrations, gatherings and memorable moments.','image_url'=>'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=900&q=85'],
 ['name'=>'Casual Comfort','category'=>'Men','description'=>'Relaxed wardrobe favourites with a polished, easy-going feel.','image_url'=>'https://images.unsplash.com/photo-1523398002811-999ca8dec234?auto=format&fit=crop&w=900&q=85'],
 ['name'=>'Little Moments','category'=>'Kids','description'=>'Comfort-first styles for busy days, play and family occasions.','image_url'=>'https://images.unsplash.com/photo-1519238263530-99d7c2f7b4f0?auto=format&fit=crop&w=900&q=85'],
 ['name'=>'Finishing Touches','category'=>'Accessories','description'=>'Thoughtful finishing touches to bring your look together.','image_url'=>'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=900&q=85']
];
if (!$products) $products=$defaults;
require 'includes/header.php';
?>
<section class="page-hero collection-hero"><div class="container"><span class="eyebrow light-eyebrow">THE DIAMOND EDIT</span><h1>Find your<br><em>next favourite.</em></h1><p>Explore versatile essentials, expressive pieces and styles for every occasion.</p></div></section>
<section class="section container"><div class="section-heading"><div><span class="eyebrow">A CURATED SELECTION</span><h2>Our <em>collection</em></h2></div><span class="muted"><?= count($products) ?> PICKS TO EXPLORE</span></div>
<div class="filter-row"><button class="filter-btn active" data-filter="All">All pieces</button><button class="filter-btn" data-filter="Men">Men</button><button class="filter-btn" data-filter="Women">Women</button><button class="filter-btn" data-filter="Kids">Kids</button><button class="filter-btn" data-filter="Accessories">Accessories</button></div>
<div class="product-grid catalog-grid">
<?php foreach ($products as $i=>$p): ?>
<article class="product-card catalog-card" data-category="<?= e($p['category'] ?? 'All') ?>">
 <div class="catalog-image"><img src="<?= e($p['image_url'] ?? '') ?>" alt="<?= e($p['name'] ?? 'Clothing collection') ?>" loading="lazy"></div>
 <div class="product-meta"><div><span class="muted"><?= e(strtoupper($p['category'] ?? 'COLLECTION')) ?></span><h3><?= e($p['name'] ?? 'Featured style') ?></h3><p><?= e($p['description'] ?? '') ?></p><?php if(isset($p['price']) && (float)$p['price']>0): ?><strong><?= money($p['price']) ?></strong><?php endif; ?></div><span class="product-number"><?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></span></div>
 <a class="text-link" href="enquiry.php?product=<?= urlencode($p['name'] ?? '') ?>">Enquire about this ↗</a>
</article>
<?php endforeach; ?>
</div></section>
<?php require 'includes/footer.php'; ?>
