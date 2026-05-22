<?php
$pageTitle = 'Press & Partnerships – Tiger Blues';
$pageNamespace = 'press';
include '../includes/head.php';
?>

<body data-barba="wrapper">

    <!-- ========== PAGE CONTENT ========== -->
    <main data-barba="container" data-barba-namespace="press" id="main-content" role="main">

        <!-- ========== HERO ========== -->
        <section class="relative py-56 md:py-72 bg-black overflow-hidden border-b border-black" aria-labelledby="press-hero-heading">
            <div class="absolute inset-0">
                <img src="/tb-white/assets/partnership.jpg"
                     alt="Tiger Blues interior with neon and bar seating"
                     class="w-full h-full object-cover"
                     loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-black/75"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 id="press-hero-heading" class="text-5xl md:text-7xl font-bold uppercase text-white mb-6 tracking-tight">
                    Press <span class="text-tiger-500">& Partnerships</span>
                </h1>
                <div class="w-24 h-1 bg-blues-400 mx-auto mb-6" aria-hidden="true"></div>
                <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                    The stories, the people, and the collaborations that shape Tiger Blues.
                </p>
            </div>
        </section>

        <!-- ========== PHILOSOPHY ========== -->
        <section id="intro" class="py-20 bg-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-4xl font-bold text-gray-900 uppercase tracking-wider mb-6">Built on Relationships</h2>
                <div class="w-24 h-1 bg-blues-400 mx-auto mb-8" aria-hidden="true"></div>
                <p class="text-lg text-gray-600 leading-relaxed mb-6">
                    Tiger Blues is a small restaurant with a big heart. Every plate that hits your table is the result of real relationships — with the farmers who grow our greens, the bakers who craft our desserts, the brewers who pour our beer, and the Toronto food community that inspires us daily.
                </p>
                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    We love telling our story, and we're always open to new ones. Whether you're a writer, a maker, a grower, or a dreamer with an idea, we'd love to hear from you.
                </p>
                <a href="#contact-cta" class="inline-block px-8 py-3.5 bg-tiger-500 text-white font-semibold rounded-full hover:bg-tiger-600 transition-all transform hover:scale-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500 shadow-lg shadow-tiger-500/20">
                    <i class="fas fa-arrow-down mr-2" aria-hidden="true"></i> Get In Touch
                </a>
            </div>
        </section>

        <!-- ========== PRESS ========== -->
        <section id="press" class="py-20 bg-gray-50" aria-labelledby="press-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 id="press-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider">As Seen In</h2>
                    <div class="w-24 h-1 bg-blues-400 mx-auto mt-4" aria-hidden="true"></div>
                    <p class="text-gray-600 mt-4 max-w-2xl mx-auto text-lg">
                        We're still young, but the word is getting out. Here's where you might have spotted us.
                    </p>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                    <!-- Streets of Toronto -->
                    <a href="https://streetsoftoronto.com/food/tiger-blues-korean-fusion-queen-west/" 
                       target="_blank" rel="noopener noreferrer"
                       class="group bg-white rounded-xl p-6 border-t-4 border-tiger-500 hover:border-blues-400 transition-all duration-300 no-underline flex flex-col items-center text-center shadow-sm hover:shadow-md">
                        <img src="/tb-white/assets/social/sot.png"
                             alt="Streets of Toronto logo"
                             class="h-20 mb-3 object-contain"
                             loading="lazy">
                        <p class="text-lg font-bold text-gray-900 group-hover:text-tiger-500 transition-colors mb-2">Streets of Toronto</p>
                        <p class="text-gray-500 text-xs italic flex-1">"From kimchi chicharron to macbokki, this new Toronto restaurant is a game changer."</p>
                        <span class="text-tiger-500 text-xs mt-4 font-semibold uppercase tracking-wider group-hover:underline">Read the article →</span>
                    </a>

                    <!-- Toronto Life -->
                    <a href="https://torontolife.com/food/torontos-best-new-patios-summer-2025/" 
                       target="_blank" rel="noopener noreferrer"
                       class="group bg-white rounded-xl p-6 border-t-4 border-blues-400 hover:border-tiger-500 transition-all duration-300 no-underline flex flex-col items-center text-center shadow-sm hover:shadow-md">
                        <img src="/tb-white/assets/social/torontolife.jpg"
                             alt="Toronto Life logo"
                             class="h-20 mb-3 object-contain"
                             loading="lazy">
                        <p class="text-lg font-bold text-gray-900 group-hover:text-blues-400 transition-colors mb-2">Toronto Life</p>
                        <p class="text-gray-500 text-xs italic flex-1">"Tiger Blues is redefining comfort food with playful, Korean-inflected plates."</p>
                        <span class="text-blues-400 text-xs mt-4 font-semibold uppercase tracking-wider group-hover:underline">See our profile →</span>
                    </a>

                    <!-- blogTO -->
                    <a href="https://www.blogto.com/restaurants/tiger-blues-toronto/" 
                       target="_blank" rel="noopener noreferrer"
                       class="group bg-white rounded-xl p-6 border-t-4 border-tiger-500 hover:border-blues-400 transition-all duration-300 no-underline flex flex-col items-center text-center shadow-sm hover:shadow-md">
                        <img src="/tb-white/assets/social/blogto.png"
                             alt="blogTO logo"
                             class="h-20 mb-3 object-contain"
                             loading="lazy">
                        <p class="text-lg font-bold text-gray-900 group-hover:text-tiger-500 transition-colors mb-2">blogTO</p>
                        <p class="text-gray-500 text-xs italic flex-1">"Queen West just got a neon-lit Korean fusion hideout you need to try."</p>
                        <span class="text-tiger-500 text-xs mt-4 font-semibold uppercase tracking-wider group-hover:underline">Find us on blogTO →</span>
                    </a>

                    <!-- Corner.inc -->
                    <a href="https://www.corner.inc/place/570367" 
                       target="_blank" rel="noopener noreferrer"
                       class="group bg-white rounded-xl p-6 border-t-4 border-blues-400 hover:border-tiger-500 transition-all duration-300 no-underline flex flex-col items-center text-center shadow-sm hover:shadow-md">
                        <img src="/tb-white/assets/social/corner.png"
                             alt="Corner logo"
                             class="h-20 mb-3 object-contain"
                             loading="lazy">
                        <p class="text-lg font-bold text-gray-900 group-hover:text-blues-400 transition-colors mb-2">Corner</p>
                        <p class="text-gray-500 text-xs italic flex-1">"Discover Tiger Blues and other standout local spots on Corner."</p>
                        <span class="text-blues-400 text-xs mt-4 font-semibold uppercase tracking-wider group-hover:underline">View our listing →</span>
                    </a>
                </div>

                <p class="text-center text-gray-500 text-sm mt-8">
                    More to come — watch this space. For press inquiries, reach out to 
                    <a href="mailto:partner@tb-white.ca" class="text-blues-400 hover:underline font-medium">partner@tb-white.ca</a>.
                </p>
            </div>
        </section>

        <!-- ========== OUR PARTNERS ========== -->
        <section id="partners" class="py-20 bg-white" aria-labelledby="partners-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 id="partners-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider">Our Partners</h2>
                    <div class="w-24 h-1 bg-blues-400 mx-auto mt-4" aria-hidden="true"></div>
                    <p class="text-gray-600 mt-4 max-w-2xl mx-auto text-lg">
                        Good food starts with good people. These are the folks who help make Tiger Blues what it is.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Hodo Kwaja -->
                    <div class="bg-gray-50 rounded-xl overflow-hidden shadow-sm p-6 flex flex-col items-center text-center group hover:shadow-md transition-shadow">
                        <div class="w-[300px] h-[300px] mb-4 rounded-lg overflow-hidden">
                            <img src="/tb-white/assets/team/dean.jpg"
                                 alt="Dean with the Hodo Kwaja team outside their Koreatown bakery"
                                 class="w-full h-full object-cover"
                                 loading="lazy" decoding="async">
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">Hodo Kwaja</h3>
                        <div class="w-8 h-0.5 bg-tiger-500 mb-3" aria-hidden="true"></div>
                        <p class="text-tiger-500 text-sm font-semibold mb-3">Koreatown bakery, established 1997</p>
                        <p class="text-gray-600 leading-relaxed max-w-prose">
                            Our dessert menu wouldn't be the same without Hodo Kwaja. Their handmade hotteok and walnut cakes, made just up the street, bring a taste of 25-year-old Korean tradition to every dinner.
                        </p>
                    </div>

                    <!-- 100km Foods -->
                    <div class="bg-gray-50 rounded-xl overflow-hidden shadow-sm p-6 flex flex-col items-center text-center group hover:shadow-md transition-shadow">
                        <div class="w-[300px] h-[300px] mb-4 rounded-lg overflow-hidden">
                            <img src="/tb-white/assets/team/dean.jpg"
                                 alt="Dean shaking hands with a farmer from the 100km Foods network"
                                 class="w-full h-full object-cover"
                                 loading="lazy" decoding="async">
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">100km Foods</h3>
                        <div class="w-8 h-0.5 bg-blues-400 mb-3" aria-hidden="true"></div>
                        <p class="text-blues-400 text-sm font-semibold mb-3">Local food distributor</p>
                        <p class="text-gray-600 leading-relaxed max-w-prose">
                            Through 100km Foods, we connect with over 140 Ontario farms. That means the greens in your Ssam Platter were likely in the ground a day ago, not a week.
                        </p>
                    </div>

                    <!-- Haven Greens -->
                    <div class="bg-gray-50 rounded-xl overflow-hidden shadow-sm p-6 flex flex-col items-center text-center group hover:shadow-md transition-shadow">
                        <div class="w-[300px] h-[300px] mb-4 rounded-lg overflow-hidden">
                            <img src="/tb-white/assets/team/dean.jpg"
                                 alt="Dean holding fresh lettuce with the Haven Greens team in their greenhouse"
                                 class="w-full h-full object-cover"
                                 loading="lazy" decoding="async">
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">Haven Greens</h3>
                        <div class="w-8 h-0.5 bg-tiger-500 mb-3" aria-hidden="true"></div>
                        <p class="text-tiger-500 text-sm font-semibold mb-3">Pesticide-free greenhouse</p>
                        <p class="text-gray-600 leading-relaxed max-w-prose">
                            The crisp, clean lettuces in our wraps and bowls? That's Haven Greens, a hyper-local greenhouse growing without pesticides. They make our vegetables sing.
                        </p>
                    </div>

                    <!-- Blood Brothers Brewing -->
                    <div class="bg-gray-50 rounded-xl overflow-hidden shadow-sm p-6 flex flex-col items-center text-center group hover:shadow-md transition-shadow">
                        <div class="w-[300px] h-[300px] mb-4 rounded-lg overflow-hidden">
                            <img src="/tb-white/assets/team/dean.jpg"
                                 alt="Dean toasting with the Blood Brothers crew at the brewery"
                                 class="w-full h-full object-cover"
                                 loading="lazy" decoding="async">
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">Blood Brothers Brewing</h3>
                        <div class="w-8 h-0.5 bg-blues-400 mb-3" aria-hidden="true"></div>
                        <p class="text-blues-400 text-sm font-semibold mb-3">Toronto craft brewery</p>
                        <p class="text-gray-600 leading-relaxed max-w-prose">
                            Blood Brothers isn't just on tap — they're part of the family. Their bold, boundary-pushing beers match our food perfectly, and we've got a few collaboration ideas brewing for later this year.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== COLLABORATION OPPORTUNITIES ========== -->
        <section id="opportunities" class="py-20 bg-gray-50" aria-labelledby="opportunities-heading">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 id="opportunities-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider">Let's Work Together</h2>
                    <div class="w-24 h-1 bg-blues-400 mx-auto mt-4" aria-hidden="true"></div>
                    <p class="text-gray-600 mt-4 text-lg">
                        We're always looking for new ways to create, connect, and share. Here's what we're open to — and we're all ears for ideas you don't see on this list.
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 gap-5">
                    <!-- Food & Drink -->
                    <div class="bg-white rounded-xl p-5 border-l-4 border-tiger-500 hover:border-blues-400 transition-all duration-300 group shadow-sm hover:shadow-md">
                        <span class="text-2xl mb-2 inline-block group-hover:scale-110 transition-transform" aria-hidden="true">🍸</span>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Food & Drink Collabs</h3>
                        <p class="text-gray-600 text-sm">Guest chef dinners, custom beer or soju, pairing menus, and pop-ups that bring something unexpected to Queen West.</p>
                    </div>

                    <!-- Farm & Producer -->
                    <div class="bg-white rounded-xl p-5 border-l-4 border-blues-400 hover:border-tiger-500 transition-all duration-300 group shadow-sm hover:shadow-md">
                        <span class="text-2xl mb-2 inline-block group-hover:scale-110 transition-transform" aria-hidden="true">🥬</span>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Farm & Producer Features</h3>
                        <p class="text-gray-600 text-sm">Seasonal ingredient spotlights, takeovers, or rotating "Farm to Ssam" features that put our producers front and centre.</p>
                    </div>

                    <!-- Community -->
                    <div class="bg-white rounded-xl p-5 border-l-4 border-tiger-500 hover:border-blues-400 transition-all duration-300 group shadow-sm hover:shadow-md">
                        <span class="text-2xl mb-2 inline-block group-hover:scale-110 transition-transform" aria-hidden="true">🎉</span>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Community Events & Festivals</h3>
                        <p class="text-gray-600 text-sm">Vending, cultural showcases, cooking demos. If it brings people together around good food, we want to be there.</p>
                    </div>

                    <!-- Wholesale & Buyouts -->
                    <div class="bg-white rounded-xl p-5 border-l-4 border-blues-400 hover:border-tiger-500 transition-all duration-300 group shadow-sm hover:shadow-md">
                        <span class="text-2xl mb-2 inline-block group-hover:scale-110 transition-transform" aria-hidden="true">🏠</span>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Wholesale & Buyouts</h3>
                        <p class="text-gray-600 text-sm">Private events, catering, and full restaurant takeovers for groups who want Tiger Blues all to themselves.</p>
                    </div>

                    <!-- Creative Collabs -->
                    <div class="bg-white rounded-xl p-5 border-l-4 border-tiger-500 hover:border-blues-400 transition-all duration-300 group shadow-sm hover:shadow-md sm:col-span-2">
                        <span class="text-2xl mb-2 inline-block group-hover:scale-110 transition-transform" aria-hidden="true">🎨</span>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Creative Collabs</h3>
                        <p class="text-gray-600 text-sm">Ceramics, photography, illustration, music, merch. If you're an artist with a vision, our space is your canvas.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== CONTACT & PRESS KIT ========== -->
        <section id="contact-cta" class="py-20 bg-white">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-4xl font-bold text-gray-900 uppercase tracking-wider mb-4">Got something in mind?</h2>
                <div class="w-24 h-1 bg-blues-400 mx-auto mb-8" aria-hidden="true"></div>
                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    We'd love to hear it. Reach out to start the conversation — whether it's a press inquiry, a partnership pitch, or just a crazy idea you think might work.
                </p>

                <div class="grid md:grid-cols-2 gap-8 mb-12">
                    <div class="p-8 rounded-xl bg-gray-50 flex flex-col items-center shadow-sm">
                        <div class="text-tiger-500 text-5xl mb-4"><i class="fas fa-envelope" aria-hidden="true"></i></div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Press & Partnerships</h3>
                        <a href="mailto:partner@tb-white.ca" class="inline-block px-6 py-2 mt-3 bg-tiger-500 text-white font-semibold rounded-full hover:bg-tiger-600 transition-all text-sm shadow-md shadow-tiger-500/20">
                            partner@tb-white.ca
                        </a>
                        <p class="text-xs text-gray-500 mt-3">We typically reply within a day or two.</p>
                    </div>
                    <div class="p-8 rounded-xl bg-gray-50 flex flex-col items-center shadow-sm">
                        <div class="text-blues-400 text-5xl mb-4"><i class="fas fa-download" aria-hidden="true"></i></div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Press Kit</h3>
                        <p class="text-gray-500 text-sm">Download high-res images, logos, and key facts.</p>
                        <a href="mailto:partner@tb-white.ca" class="inline-block px-6 py-2 mt-3 border border-blues-400 text-blues-400 font-semibold rounded-full hover:bg-blues-400/10 transition-all text-sm">
                            Request early access
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php include '../includes/nav.php'; ?>
    <?php include '../footer.php'; ?>
    <script src="/tb-white/assets/barba.js"></script>
</body>
</html>