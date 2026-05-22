<?php
$pageTitle = 'Menu – Tiger Blues';
$pageNamespace = 'menu';
include '../includes/head.php';
?>

<body data-barba="wrapper">

    <!-- ========== PAGE CONTENT ========== -->
    <main data-barba="container" data-barba-namespace="menu" id="main-content" role="main">

        <!-- ========== MENU HERO ========== -->
        <section class="relative py-20 md:py-28 bg-white overflow-hidden border-b border-gray-200" aria-labelledby="menu-hero-heading">
            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-96 h-96 bg-tiger-500/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 id="menu-hero-heading" class="text-5xl md:text-6xl font-bold uppercase text-tiger-500 tracking-wider">Menu</h1>
                <div class="w-24 h-1 bg-blues-400 mx-auto mt-4 mb-6" aria-hidden="true"></div>
                <p class="text-lg text-gray-600 max-w-xl mx-auto">
                    Tap a category, tap a dish — explore our Korean fusion flavours.
                </p>
                <div class="mt-3 flex justify-center items-center space-x-2 text-lg">
                    <a href="/tb-white/assets/food.jpg" target="_blank" rel="noopener noreferrer" class="text-blues-400 hover:text-blues-400/80 underline font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500">
                        Full Food Menu
                    </a>
                    <span class="text-gray-400">/</span>
                    <a href="/tb-white/assets/drinks.jpg" target="_blank" rel="noopener noreferrer" class="text-blues-400 hover:text-blues-400/80 underline font-semibold focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500">
                        Full Drinks Menu
                    </a>
                </div>
            </div>
        </section>

        <!-- ========== MENU (TABBED) ========== -->
        <section id="menu" class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Category Tabs -->
                <div class="flex flex-wrap justify-center gap-3 mb-12" id="menu-tabs" role="tablist" aria-label="Menu categories">
                    <button class="px-6 py-2.5 bg-tiger-500 text-white font-semibold rounded-full menu-tab active focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500 transition-colors" data-category="bites" role="tab" aria-selected="true">Bites & Shares</button>
                    <button class="px-6 py-2.5 bg-gray-200 text-gray-700 font-semibold rounded-full menu-tab hover:bg-gray-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500 transition-colors" data-category="mains" role="tab" aria-selected="false">Mains</button>
                    <button class="px-6 py-2.5 bg-gray-200 text-gray-700 font-semibold rounded-full menu-tab hover:bg-gray-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500 transition-colors" data-category="brunch" role="tab" aria-selected="false">Brunch</button>
                    <button class="px-6 py-2.5 bg-gray-200 text-gray-700 font-semibold rounded-full menu-tab hover:bg-gray-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500 transition-colors" data-category="cocktails" role="tab" aria-selected="false">Cocktails</button>
                    <button class="px-6 py-2.5 bg-gray-200 text-gray-700 font-semibold rounded-full menu-tab hover:bg-gray-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500 transition-colors" data-category="beer" role="tab" aria-selected="false">Beer</button>
                    <button class="px-6 py-2.5 bg-gray-200 text-gray-700 font-semibold rounded-full menu-tab hover:bg-gray-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500 transition-colors" data-category="drinks" role="tab" aria-selected="false">Drinks</button>
                    <button class="px-6 py-2.5 bg-gray-200 text-gray-700 font-semibold rounded-full menu-tab hover:bg-gray-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500 transition-colors" data-category="secret" role="tab" aria-selected="false">🤫 Secret Menu</button>
                </div>

                <!-- Menu Items (filled by JS) -->
                <div id="menu-items" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" role="tabpanel" aria-label="Menu items">
                    <!-- Filled by footer.js -->
                </div>

                <p class="text-center text-gray-500 text-sm mt-8">
                    Vegetarian & gluten‑free options available — just ask your server.
                </p>
            </div>
        </section>

        <!-- ========== LEAVE A REVIEW ========== -->
        <section id="review" class="py-16 bg-white">
            <div class="max-w-2xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold text-blues-400 uppercase tracking-wider mb-4">Loved It? Let Us Know.</h2>
                <div class="w-16 h-0.5 bg-tiger-500 mx-auto mb-6" aria-hidden="true"></div>
                <p class="text-gray-600 leading-relaxed mb-6">
                    If you enjoyed the food, the vibe, and the neon, we'd be so grateful if you left us a quick review on Google. It helps other folks find our little corner of Queen West — and it means the world to our team.
                </p>
                <a href="https://search.google.com/local/writereview?placeid=ChIJa2Lnc9s1K4gRuiojWVg65qM" target="_blank" rel="noopener noreferrer"
                   class="inline-block px-8 py-3.5 bg-tiger-500 text-white font-semibold rounded-full hover:bg-tiger-600 transition-all transform hover:scale-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500 shadow-lg shadow-tiger-500/20">
                    <i class="fab fa-google mr-2" aria-hidden="true"></i> Write a Google Review
                </a>
                <p class="text-xs text-gray-500 mt-4">We read every single review and take your words to heart. Your feedback helps us grow, tweak the menu, and make Tiger Blues the best it can be for you.</p>
            </div>
        </section>

        <!-- ========== WHO WE ARE ========== -->
        <section id="about-qr" class="py-16 bg-gray-50" aria-labelledby="about-heading">
            <div class="max-w-3xl mx-auto px-4 text-center">
                <h2 id="about-heading" class="text-3xl font-bold text-tiger-500 uppercase tracking-wider mb-4">Who We Are</h2>
                <div class="w-16 h-0.5 bg-blues-400 mx-auto mb-6" aria-hidden="true"></div>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Tiger Blues is a small Korean fusion restaurant and bar on Queen West, built by friends who believe in bold flavours, local ingredients, and a room that feels like a celebration. Our kitchen reinvents comfort food, from Macbokki to Sogogi Tacos, while our bar pours craft cocktails, soju flights, and Japanese-inspired beers.
                </p>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Curious? Read more about our <a href="/tigerblues/team/" class="text-blues-400 hover:underline font-medium">team</a>, our <a href="/tigerblues/press/" class="text-blues-400 hover:underline font-medium">partners</a>, and the <a href="/tigerblues/events/" class="text-blues-400 hover:underline font-medium">events</a> that fill our space with music and art.
                </p>
                <p class="text-xs text-gray-500">
                    Want to collaborate or feature us? Head over to our <a href="/tigerblues/press/" class="text-blues-400 hover:underline font-medium">Press & Partnerships page</a> — we'd love to hear from you.
                </p>
            </div>
        </section>

    </main>

    <?php include '../includes/nav.php'; ?>
    <?php include '../footer.php'; ?>
    <script src="/tb-white/assets/barba.js"></script>
</body>
</html>