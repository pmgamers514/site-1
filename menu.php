
<?php
include 'includes/header.php';

/*
|--------------------------------------------------------------------------
| Rasoi Royale - Complete Indian Restaurant Menu
|--------------------------------------------------------------------------
| Previous menu data is preserved.
| Dish-specific thumbnails are searched through Wikimedia Commons.
| Prices are sample demonstration prices in INR.
|--------------------------------------------------------------------------
*/

$menu = [
    'Vegetarian Starters' => [
        ['Crispy Corn', 'Golden sweet corn tossed with herbs and house spices.', 179, 'veg'],
        ['Veg Spring Rolls', 'Crisp rolls filled with seasoned vegetables.', 189, 'veg'],
        ['Paneer Tikka', 'Yoghurt-marinated paneer grilled with peppers and spices.', 269, 'veg'],
        ['Hara Bhara Kebab', 'Spinach and green-pea patties with Indian spices.', 219, 'veg'],
        ['Dahi Ke Kebab', 'Hung-curd kebabs with herbs and a crisp coating.', 239, 'veg'],
        ['Chilli Paneer', 'Paneer tossed with peppers, onions and tangy sauce.', 259, 'veg'],
        ['Onion Pakora', 'Crispy onion fritters with ajwain and gram flour.', 129, 'veg'],
        ['Aloo Tikki Chaat', 'Potato patties topped with yoghurt and chutneys.', 159, 'veg'],
    ],

    'Non-Vegetarian Starters' => [
        ['Chicken Tikka', 'Boneless chicken marinated in yoghurt and tandoori spices.', 319, 'nonveg'],
        ['Tandoori Chicken', 'Classic spiced chicken roasted until smoky and tender.', 349, 'nonveg'],
        ['Chicken Malai Tikka', 'Chicken in a creamy mild marinade with herbs.', 339, 'nonveg'],
        ['Chicken Seekh Kebab', 'Minced chicken with fresh herbs grilled on skewers.', 329, 'nonveg'],
        ['Fish Amritsari', 'Crisp fish bites with traditional Punjabi seasoning.', 369, 'nonveg'],
        ['Chicken Lollipop', 'Chicken wings coated in a spicy Indo-Chinese glaze.', 299, 'nonveg'],
        ['Chilli Chicken', 'Chicken tossed with peppers, onions and chilli sauce.', 319, 'nonveg'],
    ],

    'Soups & Salads' => [
        ['Tomato Shorba', 'Indian tomato soup finished with herbs and warming spices.', 139, 'veg'],
        ['Sweet Corn Soup', 'Comforting sweet corn soup with vegetables.', 149, 'veg'],
        ['Hot & Sour Soup', 'Tangy soup with vegetables, pepper and a chilli kick.', 159, 'veg'],
        ['Creamy Mushroom Soup', 'Smooth mushroom soup finished with herbs.', 169, 'veg'],
        ['Green Garden Salad', 'Fresh seasonal vegetables with lemon dressing.', 129, 'veg'],
        ['Kachumber Salad', 'Cucumber, tomato and onion with lemon and chaat masala.', 99, 'veg'],
    ],

    'Tandoori & Grill' => [
        ['Paneer Tikka Platter', 'Grilled paneer, peppers and onions with mint chutney.', 349, 'veg'],
        ['Tandoori Chicken Full', 'Whole chicken portions with house tandoori spices.', 599, 'nonveg'],
        ['Tandoori Chicken Half', 'Half portion of smoky yoghurt-marinated chicken.', 329, 'nonveg'],
        ['Chicken Tangdi Kebab', 'Spiced chicken drumsticks roasted tandoor-style.', 359, 'nonveg'],
        ['Tandoori Fish Tikka', 'Fish pieces marinated with Indian spices and grilled.', 399, 'nonveg'],
    ],

    'Vegetarian Main Course' => [
        ['Paneer Butter Masala', 'Paneer in silky tomato, butter and cream gravy.', 329, 'veg'],
        ['Shahi Paneer', 'Paneer in a rich mildly sweet cashew-style gravy.', 339, 'veg'],
        ['Kadai Paneer', 'Paneer with capsicum, onion and kadai masala.', 329, 'veg'],
        ['Palak Paneer', 'Paneer simmered in smooth spinach gravy.', 299, 'veg'],
        ['Matar Paneer', 'Paneer and green peas in homestyle curry.', 289, 'veg'],
        ['Dal Makhani', 'Slow-cooked black lentils finished with butter and cream.', 279, 'veg'],
        ['Dal Tadka', 'Yellow lentils tempered with cumin and garlic.', 229, 'veg'],
        ['Chole Masala', 'Chickpeas simmered in hearty Punjabi-style masala.', 249, 'veg'],
        ['Mix Veg Curry', 'Seasonal vegetables in flavourful Indian gravy.', 249, 'veg'],
        ['Malai Kofta', 'Vegetable and paneer dumplings in creamy gravy.', 319, 'veg'],
        ['Aloo Gobi', 'Potato and cauliflower with ginger and Indian spices.', 229, 'veg'],
        ['Mushroom Masala', 'Mushrooms cooked in spiced onion-tomato gravy.', 289, 'veg'],
    ],

    'Non-Vegetarian Main Course' => [
        ['Butter Chicken', 'Chicken tikka pieces in creamy tomato-butter gravy.', 389, 'nonveg'],
        ['Chicken Curry', 'Homestyle chicken curry with onions, tomatoes and spices.', 349, 'nonveg'],
        ['Kadai Chicken', 'Chicken cooked with peppers and freshly ground kadai masala.', 369, 'nonveg'],
        ['Chicken Tikka Masala', 'Grilled chicken tikka in rich spiced tomato gravy.', 389, 'nonveg'],
        ['Chicken Handi', 'Slow-cooked chicken in traditional-style handi gravy.', 379, 'nonveg'],
        ['Mutton Rogan Josh', 'Mutton in an aromatic Kashmiri-inspired curry.', 449, 'nonveg'],
        ['Mutton Curry', 'Tender mutton simmered in robust Indian masala.', 429, 'nonveg'],
        ['Egg Curry', 'Boiled eggs in comforting onion-tomato curry.', 229, 'nonveg'],
        ['Fish Curry', 'Fish cooked in tangy, gently spiced Indian gravy.', 369, 'nonveg'],
        ['Prawn Masala', 'Prawns cooked with onion, tomato and fragrant spices.', 429, 'nonveg'],
    ],

    'Biryani & Pulao' => [
        ['Veg Dum Biryani', 'Basmati rice layered with vegetables, herbs and whole spices.', 299, 'veg'],
        ['Paneer Tikka Biryani', 'Fragrant rice layered with paneer tikka and masala.', 329, 'veg'],
        ['Chicken Dum Biryani', 'Aromatic basmati rice cooked dum-style with spiced chicken.', 379, 'nonveg'],
        ['Chicken Boneless Biryani', 'Boneless chicken and basmati rice with biryani spices.', 389, 'nonveg'],
        ['Mutton Dum Biryani', 'Tender mutton layered with basmati rice and spices.', 449, 'nonveg'],
        ['Egg Biryani', 'Basmati rice with boiled eggs, herbs and biryani masala.', 279, 'nonveg'],
        ['Peas Pulao', 'Basmati rice cooked with green peas and whole spices.', 199, 'veg'],
        ['Jeera Rice', 'Steamed basmati rice tempered with cumin.', 179, 'veg'],
        ['Steamed Basmati Rice', 'Fluffy long-grain basmati rice.', 149, 'veg'],
    ],

    'Indian Breads' => [
        ['Tandoori Roti', 'Whole-wheat flatbread cooked in a traditional tandoor.', 39, 'veg'],
        ['Butter Tandoori Roti', 'Whole-wheat tandoori roti finished with butter.', 49, 'veg'],
        ['Plain Naan', 'Soft leavened Indian bread baked in the tandoor.', 59, 'veg'],
        ['Butter Naan', 'Classic naan brushed with butter.', 69, 'veg'],
        ['Garlic Naan', 'Naan topped with garlic and fresh herbs.', 89, 'veg'],
        ['Cheese Naan', 'Soft naan filled with melted cheese.', 129, 'veg'],
        ['Lachha Paratha', 'Flaky layered whole-wheat flatbread.', 69, 'veg'],
        ['Aloo Paratha', 'Whole-wheat bread stuffed with seasoned potato.', 99, 'veg'],
        ['Missi Roti', 'Gram-flour and wheat bread with herbs and spices.', 69, 'veg'],
        ['Kulcha', 'Soft leavened bread baked until lightly golden.', 69, 'veg'],
    ],

    'Thalis & Combos' => [
        ['Veg Executive Thali', 'Dal, seasonal vegetable, rice, roti, salad and dessert.', 249, 'veg'],
        ['Royal Veg Thali', 'Paneer curry, dal, vegetables, rice, breads and dessert.', 349, 'veg'],
        ['North Indian Meal Combo', 'Paneer curry, dal, rice and two rotis.', 279, 'veg'],
        ['Chicken Meal Combo', 'Chicken curry, steamed rice, two rotis and salad.', 329, 'nonveg'],
        ['Biryani Combo', 'Veg or chicken biryani served with raita.', 229, 'veg'],
        ['Family Veg Feast', 'Sharing selection of paneer curry, dal, rice and breads.', 899, 'veg'],
        ['Family Chicken Feast', 'Chicken curry, biryani, breads and salad for sharing.', 1199, 'nonveg'],
    ],

    'Indian Desserts' => [
        ['Gulab Jamun', 'Soft milk-solid dumplings in fragrant sugar syrup.', 119, 'veg'],
        ['Rasmalai', 'Soft chenna patties in lightly sweetened saffron milk.', 159, 'veg'],
        ['Gajar Ka Halwa', 'Traditional carrot pudding prepared with milk and nuts.', 149, 'veg'],
        ['Moong Dal Halwa', 'Slow-cooked lentil dessert with ghee and nuts.', 169, 'veg'],
        ['Kulfi', 'Traditional Indian frozen dessert.', 99, 'veg'],
        ['Vanilla Ice Cream', 'Classic vanilla ice cream.', 89, 'veg'],
        ['Brownie with Ice Cream', 'Chocolate brownie served with ice cream.', 179, 'veg'],
    ],

    'Beverages' => [
        ['Sweet Lassi', 'Chilled yoghurt drink blended until smooth.', 99, 'veg'],
        ['Salted Lassi', 'Refreshing salted yoghurt drink with roasted cumin.', 99, 'veg'],
        ['Mango Lassi', 'Yoghurt blended with mango.', 129, 'veg'],
        ['Masala Chaas', 'Spiced buttermilk with cumin and herbs.', 69, 'veg'],
        ['Fresh Lime Soda', 'Fresh lime with soda, served sweet or salted.', 89, 'veg'],
        ['Masala Chai', 'Indian tea brewed with milk and warming spices.', 49, 'veg'],
        ['Cold Coffee', 'Chilled coffee blended with milk.', 129, 'veg'],
        ['Packaged Drinking Water', 'Sealed drinking water bottle.', 30, 'veg'],
    ],
];

$totalDishes = 0;

foreach ($menu as $dishes) {
    $totalDishes += count($dishes);
}
?>



<section class="page-hero">
    <span class="eyebrow">From our kitchen</span>
    <h1>Authentic Indian food, full of flavour.</h1>
    <p>
        Explore the Rasoi Royale menu: Indian starters, tandoori favourites,
        rich vegetarian and non-vegetarian curries, biryani, breads, thalis,
        desserts and refreshing drinks.
    </p>
</section>

<section class="content">

    <div class="menu-notice">
        <strong>Menu information:</strong>
        Confirm final prices, portion sizes, ingredients and availability
        with the restaurant before publishing.
    </div>

    <div class="menu-intro">
        <span class="eyebrow">A royal dining experience</span>
        <h2>A feast for every craving</h2>
        <p>
            From traditional Indian starters and delicious North Indian
            curries to aromatic dum biryani, freshly baked breads and
            traditional desserts, discover something special for every meal.
        </p>

        <div class="menu-stats">
            <div class="menu-stat">
                <strong><?php echo $totalDishes; ?>+</strong>
                <span>Menu Choices</span>
            </div>

            <div class="menu-stat">
                <strong><?php echo count($menu); ?></strong>
                <span>Food Categories</span>
            </div>

            <div class="menu-stat">
                <strong>100%</strong>
                <span>Indian Flavours</span>
            </div>
        </div>
    </div>

    <?php foreach ($menu as $category => $dishes): ?>

        <div class="menu-category">

            <div class="menu-category-heading">
                <span class="eyebrow">Rasoi Royale favourites</span>
                <h2><?php echo htmlspecialchars($category); ?></h2>
            </div>

            <div class="menu-dishes-grid">

                <?php foreach ($dishes as $dish): ?>

                    <?php
                    $dishName = $dish[0];
                    $description = $dish[1];
                    $price = $dish[2];
                    $type = $dish[3];
                    ?>

                    <article class="menu-dish-card">

                        <div class="menu-dish-image">

                            <img
                                class="rr-dish-thumbnail"
                                src=""
                                alt="<?php echo htmlspecialchars($dishName); ?>"
                                data-dish="<?php echo htmlspecialchars($dishName); ?>"
                                loading="lazy"
                                decoding="async"
                            >

                        </div>

                        <div class="menu-dish-content">

                            <div class="menu-dish-title-row">
                                <h3>
                                    <?php echo htmlspecialchars($dishName); ?>
                                </h3>

                                <span class="menu-dish-price">
                                    ₹<?php echo number_format($price); ?>
                                </span>
                            </div>

                            <p>
                                <?php echo htmlspecialchars($description); ?>
                            </p>

                            <span class="menu-dish-tag <?php echo htmlspecialchars($type); ?>">
                                <?php echo $type === 'veg' ? 'Vegetarian' : 'Non-Vegetarian'; ?>
                            </span>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>
        </div>

    <?php endforeach; ?>

    <div class="menu-ordering-note">
        <h3>Ordering Information</h3>
        <p>
            Prices are in INR and may vary by location, portion size and season.
            Please inform our team about food allergies or dietary requirements
            before ordering. Some dishes may contain dairy, gluten, nuts or
            other allergens.
        </p>
    </div>

</section>

<section class="cta-band">
    <div>
        <h2>Ready for a royal meal?</h2>
        <p>Reserve your table and enjoy the flavours of Rasoi Royale.</p>
    </div>

    <a class="button" href="contact.php#reservation">
        Reserve Now
    </a>
</section>

<script>
/* Dish thumbnails: lazy loading, bounded requests, cache, and local fallback. */
document.addEventListener('DOMContentLoaded', () => {
    const images = [...document.querySelectorAll('.rr-dish-thumbnail')];
    const fallback = 'assets/images/menu-cover.webp';
    const cachePrefix = 'rr-dish-image:';
    const terms = {
        'Paneer Tikka':'paneer tikka Indian food', 'Butter Chicken':'butter chicken Indian curry',
        'Chicken Dum Biryani':'chicken dum biryani', 'Veg Dum Biryani':'vegetable dum biryani',
        'Gulab Jamun':'gulab jamun Indian dessert', 'Rasmalai':'rasmalai Indian dessert',
        'Tandoori Chicken':'tandoori chicken', 'Dal Makhani':'dal makhani Indian food',
        'Chilli Paneer':'chilli paneer Indian food', 'Chicken Tikka':'chicken tikka Indian food',
        'Paneer Butter Masala':'paneer butter masala', 'Mango Lassi':'mango lassi drink'
    };
    const normalise = s => String(s || '').toLowerCase().replace(/[^a-z0-9]+/g,' ').trim();
    const applyFallback = img => {
        img.onerror = null;
        img.src = fallback;
        img.classList.add('using-fallback');
        img.closest('.menu-dish-image')?.classList.add('image-fallback');
    };
    const loadOne = async img => {
        const dish = img.dataset.dish || img.alt;
        const key = cachePrefix + normalise(dish);
        let url = null;
        try { url = sessionStorage.getItem(key); } catch(e) {}
        if (!url) {
            const params = new URLSearchParams({action:'query',generator:'search',gsrsearch:terms[dish] || (dish+' Indian food'),gsrnamespace:'6',gsrlimit:'8',prop:'imageinfo',iiprop:'url',iiurlwidth:'640',format:'json',origin:'*'});
            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 6500);
            try {
                const response = await fetch('https://commons.wikimedia.org/w/api.php?'+params,{signal:controller.signal});
                if (!response.ok) throw new Error('Image search failed');
                const data = await response.json();
                const pages = Object.values(data.query?.pages || {});
                const words = normalise(dish).split(' ').filter(w => w.length > 2);
                pages.sort((a,b) => {
                    const score = p => { const t=normalise(p.title); return words.reduce((n,w)=>n+(t.includes(w)?3:0),0); };
                    return score(b)-score(a);
                });
                url = pages[0]?.imageinfo?.[0]?.thumburl || pages[0]?.imageinfo?.[0]?.url || null;
                if (url) { try { sessionStorage.setItem(key,url); } catch(e) {} }
            } catch(e) { /* Local fallback below keeps the card image visible. */ }
            finally { clearTimeout(timeout); }
        }
        if (url) {
            img.onload = () => img.dataset.imageLoaded = 'true';
            img.onerror = () => applyFallback(img);
            img.src = url;
        } else applyFallback(img);
    };
    let queue = images.slice();
    let active = 0;
    const pump = () => {
        while (active < 4 && queue.length) {
            const img = queue.shift(); active++;
            loadOne(img).finally(() => { active--; pump(); });
        }
    };
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) { observer.unobserve(entry.target); entry.target.dataset.queued='true'; } });
            queue = images.filter(img => img.dataset.queued === 'true' && img.dataset.started !== 'true');
            queue.forEach(img => img.dataset.started='true'); pump();
        }, {rootMargin:'350px 0px'});
        images.forEach(img => observer.observe(img));
    } else { images.forEach(img => img.dataset.started='true'); pump(); }
});
</script>

<?php include 'includes/footer.php'; ?>
