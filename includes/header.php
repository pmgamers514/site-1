<?php
$page = basename($_SERVER['PHP_SELF']);
$descriptions = [
    'index.php' => 'Visit Rasoi Royale for flavourful Indian dining, regional favourites, freshly prepared meals and warm hospitality. Explore our menu and plan your visit.',
    'about.php' => 'Discover the Rasoi Royale story, inspired by India’s rich culinary traditions, regional recipes, fresh ingredients and gracious hospitality.',
    'menu.php' => 'Explore the Rasoi Royale Indian restaurant menu featuring North Indian classics, biryani, tandoori favourites, vegetarian dishes and desserts.',
    'offers.php' => 'Discover dining deals, family meal packages and seasonal food experiences at Rasoi Royale. Contact us to confirm current offers.',
    'space.php' => 'Explore Rasoi Royale dining for family dinners, celebrations, group gatherings and special occasions.',
    'catering.php' => 'Make your celebration special with Rasoi Royale Indian catering for weddings, birthdays, family functions and corporate events.',
    'gift-cards.php' => 'Gift a memorable Indian dining experience with Rasoi Royale gift vouchers for birthdays, festivals and special occasions.',
    'news.php' => 'Explore Indian food stories, regional cuisine guides, ingredient notes and dining inspiration from Rasoi Royale.',
    'contact.php' => 'Contact Rasoi Royale for table reservations, catering enquiries, private dining and general restaurant information.',
];
$descriptions['privacy.php'] = 'Read the Rasoi Royale privacy policy to understand how information shared through this website may be handled.';
$descriptions['terms.php'] = 'Review the Rasoi Royale website terms, menu information, enquiry details and conditions of use.';
$titleMap = [
    'index.php' => 'Indian Restaurant for Authentic Flavours & Royal Hospitality',
    'about.php' => 'About Rasoi Royale | Our Indian Restaurant Story',
    'menu.php' => 'Indian Food Menu | North Indian, Biryani & Tandoori',
    'offers.php' => 'Restaurant Offers & Family Dining Deals | Rasoi Royale',
    'space.php' => 'Family Dining & Celebration Venue | Rasoi Royale',
    'catering.php' => 'Indian Catering for Weddings & Events | Rasoi Royale',
    'gift-cards.php' => 'Restaurant Gift Vouchers | Rasoi Royale',
    'news.php' => 'Indian Food Journal & Cuisine Stories | Rasoi Royale',
    'contact.php' => 'Contact & Table Reservations | Rasoi Royale',
    'privacy.php' => 'Privacy Policy | Rasoi Royale',
    'terms.php' => 'Terms & Conditions | Rasoi Royale',
    'article-pasta.php' => 'A Guide to Indian Biryani | Rasoi Royale',
    'article-seasonal.php' => 'The Importance of Fresh Indian Ingredients | Rasoi Royale',
    'article-sharing.php' => 'The Joy of Sharing an Indian Thali | Rasoi Royale',
];
$title = $titleMap[$page] ?? $titleMap['index.php'];
$description = $descriptions[$page] ?? $descriptions['index.php'];
$nav = ['index.php' => 'Home', 'about.php' => 'About Us', 'menu.php' => 'Menu', 'offers.php' => 'Offers', 'space.php' => 'Our Space', 'catering.php' => 'Catering', 'gift-cards.php' => 'Gift Vouchers', 'news.php' => 'Food Journal', 'contact.php' => 'Contact'];
?>
<!doctype html>
<html lang="en-IN">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> | Rasoi Royale</title>
    <meta name="description" content="<?= htmlspecialchars($description) ?>">
    <meta name="robots" content="index,follow,max-image-preview:large">
    <link rel="canonical" href="https://www.yourdomain.com/<?= htmlspecialchars($page === 'index.php' ? '' : $page) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_IN">
    <meta property="og:title" content="<?= htmlspecialchars($title) ?> | Rasoi Royale">
    <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
    <meta property="og:image" content="assets/images/food-pasta.webp">
    <meta name="theme-color" content="#42151d">
    <?php if ($page === 'index.php'): ?><link rel="preload" as="image" href="assets/images/food-pasta.webp" fetchpriority="high"><?php endif; ?>
    <link rel="icon" href="assets/images/food-drink.webp" type="image/webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if ($page === 'menu.php'): ?><link rel="stylesheet" href="assets/css/menu.css"><?php endif; ?>
    <script type="application/ld+json">
        <?= json_encode(['@context' => 'https://schema.org', '@type' => 'Restaurant', 'name' => 'Rasoi Royale', 'servesCuisine' => ['Indian', 'North Indian', 'South Indian'], 'priceRange' => '₹₹', 'description' => 'Indian dining inspired by regional recipes, freshly prepared dishes and warm hospitality.', 'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'IN'], 'url' => 'https://www.yourdomain.com'], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?>
    </script>
</head>

<body>
    <div class="topline"><span>Indian flavours · Rasoi Royal</span><span>Visit us : support@rasoiroyale.com</span></div>
    <header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">RR</span><span>RASOI ROYALE<small>INDIAN KITCHEN</small></span></a><button class="menu-toggle" aria-label="Open navigation" onclick="document.querySelector('.nav').classList.toggle('open')">☰</button>
        <nav class="nav"><?php foreach ($nav as $url => $label): ?><a class="<?= $page === $url ? 'active' : '' ?>" href="<?= $url ?>"><?= $label ?></a><?php endforeach; ?><a class="nav-cta" href="contact.php#reservation">Book a Table</a></nav>
    </header>
    <main>