<?php
$pageTitle = 'Dining In & Contact – Tiger Blues';
$pageNamespace = 'contact';
include '../includes/head.php';
?>

<body data-barba="wrapper">

    <!-- ========== PAGE CONTENT ========== -->
    <main data-barba="container" data-barba-namespace="contact" id="main-content" role="main">

        <!-- ========== HERO ========== -->
        <section class="relative py-28 md:py-36 bg-black overflow-hidden border-b border-black" aria-labelledby="contact-hero-heading">
            <div class="absolute inset-0">
                <img src="/tb-white/assets/fullhouse.jpg"
                     alt="Tiger Blues bar with neon lights"
                     class="w-full h-full object-cover"
                     loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-black/75"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 id="contact-hero-heading" class="text-5xl md:text-7xl font-bold uppercase text-white mb-6 tracking-tight">
                    Dining In <span class="text-tiger-500">& Contact</span>
                </h1>
                <div class="w-24 h-1 bg-blues-400 mx-auto mb-6" aria-hidden="true"></div>
                <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                    Everything you need to know before you arrive. How we dine, what's happening, and where to find us.
                </p>
            </div>
        </section>

        <!-- ========== HOW WE DINE ========== -->
        <section id="dine-info" class="py-20 bg-white" aria-labelledby="dine-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 id="dine-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider mb-6">How We Dine</h2>
                        <div class="w-24 h-1 bg-blues-400 mb-8" aria-hidden="true"></div>

                        <p class="text-lg text-gray-600 leading-relaxed mb-6">
                            <span class="text-gray-900 font-semibold">We don't take reservations.</span> Tiger Blues is a walk‑in‑only spot, just like our favourite haunts in Seoul. Come by, grab a drink at the bar, and we'll seat you as soon as we can. The energy is part of the experience.
                        </p>

                        <p class="text-lg text-gray-600 leading-relaxed mb-6">
                            <span class="text-gray-900 font-semibold">For groups of 5 or more?</span> We ask that you reach out ahead of time so we can prepare. Shoot us an email at <a href="mailto:bakemono.ca@gmail.com" class="text-blues-400 hover:underline font-semibold">bakemono.ca@gmail.com</a> and David will make sure you're set.
                        </p>

                        <p class="text-lg text-gray-600 leading-relaxed mb-8">
                            <span class="text-gray-900 font-semibold">Vegan, vegetarian, or gluten‑free?</span> We've got you. Our menu is built for sharing, and many dishes are naturally plant‑based or easily adapted. Just let your server know and we will do our absolute best to accommodate so everyone leaves full and happy.
                        </p>

                        <div class="flex items-start space-x-3 text-gray-500">
                            <i class="fas fa-utensils text-tiger-500 mt-1" aria-hidden="true"></i>
                            <p class="text-sm italic">"If you have a serious allergy, please mention it when you arrive. Our kitchen handles soy, wheat, sesame, and other common allergens, but we're pros at working around them."</p>
                        </div>
                    </div>

                    <div class="rounded-xl overflow-hidden shadow-lg">
                        <img src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/2e/dc/4c/77/korean-fusion-dishes.jpg?w=900&h=500&s=1"
                             alt="Assortment of Korean fusion dishes on a colourful table"
                             class="w-full h-80 object-cover"
                             loading="lazy" decoding="async">
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== WHILE YOU'RE HERE ========== -->
        <section id="dine-events" class="py-20 bg-gray-50" aria-labelledby="while-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div class="md:order-1 rounded-xl overflow-hidden shadow-lg">
                        <img src="/tb-white/assets/consumables/canopy.jpg"
                             alt="Tiger Blues interior with colourful stools"
                             class="w-full h-80 object-cover"
                             loading="lazy" decoding="async">
                    </div>
                    <div>
                        <h2 id="while-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider mb-6">While You're Here</h2>
                        <div class="w-24 h-1 bg-blues-400 mb-8" aria-hidden="true"></div>

                        <p class="text-lg text-gray-600 leading-relaxed mb-6">
                            Tiger Blues isn't just a place to eat — it's a night out. Every <span class="text-gray-900 font-semibold">Friday and Saturday from 9 PM</span>, our lights dim, the DJ booth fires up, and the dining room shifts into a buzzing late-night lounge. Think K-Pop, House, Funk, and Old-School Hip-Hop, all curated to match your soju flight and crispy chicken.
                        </p>

                        <p class="text-lg text-gray-600 leading-relaxed mb-6">
                            We also host <span class="text-gray-900 font-semibold">monthly events</span> like Soju Tasting Nights, Art + Eats pop-ups, and Industry Mondays. Check our <a href="/tb-white/events/" class="text-blues-400 hover:underline font-semibold">Events page</a> for this month's lineup — there's always something new.
                        </p>

                        <p class="text-lg text-gray-600 leading-relaxed">
                            Want the whole space for your own celebration? We do <span class="text-gray-900 font-semibold">private buy-outs</span> for birthdays, launches, and big nights. Inquire directly — we'd love to make it unforgettable.
                        </p>

                        <a href="/tb-white/events/" class="inline-block mt-8 px-6 py-2.5 border border-blues-400 text-blues-400 font-semibold rounded-full hover:bg-blues-400/10 transition-all">
                            <i class="fas fa-calendar-alt mr-2" aria-hidden="true"></i> See All Events
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== THE SPACE (GALLERY) ========== -->
        <section id="the-space" class="py-20 bg-white" aria-labelledby="space-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 id="space-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider">The Space</h2>
                    <div class="w-24 h-1 bg-blues-400 mx-auto mt-4" aria-hidden="true"></div>
                    <p class="text-gray-600 mt-4 max-w-2xl mx-auto text-lg">
                        Multi‑colour stools, neon prints, and a bar that feels like a secret you've just discovered. Click any image to see it full‑size.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <!-- Gallery images -->
                    <div class="overflow-hidden rounded-xl gallery-img cursor-pointer shadow-sm hover:shadow-md transition-shadow"
                         data-src="/tb-white/assets/consumables/canopy.jpg"
                         tabindex="0" role="button" aria-label="View full-size image of Tiger Blues interior with colourful stools">
                        <img src="/tb-white/assets/consumables/canopy.jpg"
                             alt="Tiger Blues interior with colourful stools"
                             class="w-full h-48 object-cover hover:scale-110 transition-transform duration-300"
                             loading="lazy" decoding="async">
                    </div>
                    <div class="overflow-hidden rounded-xl gallery-img cursor-pointer shadow-sm hover:shadow-md transition-shadow"
                         data-src="/tb-white/assets/back-patio.jpg"
                         tabindex="0" role="button" aria-label="View full-size image of dining area with neon tiger artwork">
                        <img src="/tb-white/assets/back-patio.jpg"
                             alt="Dining area with neon tiger artwork"
                             class="w-full h-48 object-cover hover:scale-110 transition-transform duration-300"
                             loading="lazy" decoding="async">
                    </div>
                    <div class="overflow-hidden rounded-xl gallery-img cursor-pointer shadow-sm hover:shadow-md transition-shadow"
                         data-src="/tb-white/assets/food-home-clean.jpg"
                         tabindex="0" role="button" aria-label="View full-size image of the bar and neon signage">
                        <img src="/tb-white/assets/food-home-clean.jpg"
                             alt="Close-up of the bar and neon signage"
                             class="w-full h-48 object-cover hover:scale-110 transition-transform duration-300"
                             loading="lazy" decoding="async">
                    </div>
                    <div class="overflow-hidden rounded-xl gallery-img cursor-pointer shadow-sm hover:shadow-md transition-shadow"
                         data-src="/tb-white/assets/patio-1.jpg"
                         tabindex="0" role="button" aria-label="View full-size image of Tiger Blues interior">
                        <img src="/tb-white/assets/patio-1.jpg"
                             alt="Tiger Blues interior detail"
                             class="w-full h-48 object-cover hover:scale-110 transition-transform duration-300"
                             loading="lazy" decoding="async">
                    </div>
                    <div class="overflow-hidden rounded-xl gallery-img cursor-pointer shadow-sm hover:shadow-md transition-shadow"
                         data-src="/tb-white/assets/food-table.jpg"
                         tabindex="0" role="button" aria-label="View full-size image of bar and neon signage">
                        <img src="/tb-white/assets/food-table.jpg"
                             alt="Close-up of the bar and neon signage"
                             class="w-full h-48 object-cover hover:scale-110 transition-transform duration-300"
                             loading="lazy" decoding="async">
                    </div>
                    <div class="overflow-hidden rounded-xl gallery-img cursor-pointer shadow-sm hover:shadow-md transition-shadow"
                         data-src="/tb-white/assets/consumables/icecream.jpg"
                         tabindex="0" role="button" aria-label="View full-size image of Tiger Blues atmosphere">
                        <img src="/tb-white/assets/consumables/icecream.jpg"
                             alt="Tiger Blues atmosphere"
                             class="w-full h-48 object-cover hover:scale-110 transition-transform duration-300"
                             loading="lazy" decoding="async">
                    </div>
                    <div class="overflow-hidden rounded-xl gallery-img cursor-pointer shadow-sm hover:shadow-md transition-shadow"
                         data-src="/tb-white/assets/back-patio-2.jpg"
                         tabindex="0" role="button" aria-label="View full-size image of Tiger Blues interior">
                        <img src="/tb-white/assets/back-patio-2.jpg"
                             alt="Tiger Blues interior with decor"
                             class="w-full h-48 object-cover hover:scale-110 transition-transform duration-300"
                             loading="lazy" decoding="async">
                    </div>
                    <div class="overflow-hidden rounded-xl gallery-img cursor-pointer shadow-sm hover:shadow-md transition-shadow"
                         data-src="/tb-white/assets/chill-day.jpg"
                         tabindex="0" role="button" aria-label="View full-size image of Tiger Blues dining">
                        <img src="/tb-white/assets/chill-day.jpg"
                             alt="Tiger Blues dining area"
                             class="w-full h-48 object-cover hover:scale-110 transition-transform duration-300"
                             loading="lazy" decoding="async">
                    </div>
                    <div class="overflow-hidden rounded-xl gallery-img cursor-pointer shadow-sm hover:shadow-md transition-shadow"
                         data-src="/tb-white/assets/consumables/karage-drinks.jpg"
                         tabindex="0" role="button" aria-label="View full-size image of Tiger Blues interior">
                        <img src="/tb-white/assets/consumables/karage-drinks.jpg"
                             alt="Tiger Blues interior with neon lighting"
                             class="w-full h-48 object-cover hover:scale-110 transition-transform duration-300"
                             loading="lazy" decoding="async">
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== HOURS & LOCATION ========== -->
        <section id="hours-location" class="py-20 bg-gray-50" aria-labelledby="hours-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 id="hours-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider">Hours & Location</h2>
                    <div class="w-24 h-1 bg-blues-400 mx-auto mt-4" aria-hidden="true"></div>
                </div>

                <div class="grid md:grid-cols-2 gap-12">
                    <!-- Hours -->
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Opening Hours</h3>
                        <div class="space-y-4 text-gray-600">
                            <div class="flex justify-between"><span class="font-semibold">Sunday</span><span>1:00 PM – 10:30 PM</span></div>
                            <div class="flex justify-between"><span class="font-semibold">Monday</span><span class="text-red-500">Closed</span></div>
                            <div class="flex justify-between"><span class="font-semibold">Tuesday – Thursday</span><span>5:00 PM – 11:00 PM</span></div>
                            <div class="flex justify-between"><span class="font-semibold">Friday</span><span>5:00 PM – 11:59 PM</span></div>
                            <div class="flex justify-between"><span class="font-semibold">Saturday</span><span>1:00 PM – 11:59 PM</span></div>
                        </div>
                        <p class="text-sm text-gray-500 mt-4">Weekend Brunch: Sat & Sun, 10 AM – 3 PM</p>
                        <p class="text-sm text-gray-500">Hours may vary on holidays. Please call ahead.</p>
                    </div>

                    <!-- Location -->
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Find Us</h3>
                        <p class="text-gray-600 mb-2">
                            <i class="fas fa-map-marker-alt text-tiger-500 mr-2" aria-hidden="true"></i>
                            <a href="https://www.google.com/maps/place/Tiger+Blues/@43.6460436,-79.4090096,17z"
                               target="_blank" rel="noopener noreferrer" class="hover:text-blues-400 underline font-medium">
                                811 Queen Street West, Toronto, ON M6J 1G1
                            </a>
                        </p>
                        <p class="text-gray-600 mb-4">
                            <i class="fas fa-phone text-tiger-500 mr-2" aria-hidden="true"></i>
                            <a href="tel:+14165550199" class="hover:text-blues-400 font-medium">(416) 555‑0199</a>
                        </p>
                        <a href="https://www.google.com/maps/place/Tiger+Blues/@43.6460436,-79.4090096,17z"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-block px-6 py-2.5 bg-blues-400 text-white font-semibold rounded-full hover:bg-blues-400/90 transition-all mb-6 shadow-md shadow-blues-400/20">
                            <i class="fas fa-directions mr-2" aria-hidden="true"></i> Get Directions
                        </a>
                        <div class="rounded-xl overflow-hidden shadow-md">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3582.5626902790546!2d-79.41158452334771!3d43.64604745289277!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x882b35db73e7626b%3A0xa3e63a5859232aba!2sTiger%20Blues!5e1!3m2!1sen!2sus!4v1778215091678!5m2!1sen!2sus"
                                    width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                    title="Google Maps location of Tiger Blues"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== GET IN TOUCH ========== -->
        <section id="contact-cta" class="py-20 bg-white" aria-labelledby="contact-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 id="contact-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider mb-4">Get In Touch</h2>
                <div class="w-24 h-1 bg-blues-400 mx-auto mb-12" aria-hidden="true"></div>

                <div class="grid md:grid-cols-3 gap-8 mb-12">
                    <!-- Phone -->
                    <div class="p-6 rounded-xl bg-gray-50 shadow-sm">
                        <div class="text-tiger-500 text-4xl mb-4"><i class="fas fa-phone-alt" aria-hidden="true"></i></div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Phone</h3>
                        <p><a href="tel:+14165550199" class="text-gray-600 hover:text-blues-400 text-lg font-medium">(416) 555‑0199</a></p>
                    </div>

                    <!-- Email -->
                    <div class="p-6 rounded-xl bg-gray-50 shadow-sm">
                        <div class="text-tiger-500 text-4xl mb-4"><i class="fas fa-envelope" aria-hidden="true"></i></div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Email</h3>
                        <p><a href="mailto:hello@tb-white.ca" class="text-gray-600 hover:text-blues-400 text-lg font-medium">hello@tb-white.ca</a></p>
                        <p class="text-xs text-gray-500 mt-2">Groups 5+ & private events:<br>
                            <a href="mailto:bakemono.ca@gmail.com" class="text-blues-400 hover:underline font-medium">bakemono.ca@gmail.com</a>
                        </p>
                    </div>

                    <!-- Social -->
                    <div class="p-6 rounded-xl bg-gray-50 shadow-sm">
                        <div class="text-tiger-500 text-4xl mb-4"><i class="fas fa-share-alt" aria-hidden="true"></i></div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Follow Us</h3>
                        <div class="flex justify-center space-x-4 text-2xl">
                            <a href="https://www.instagram.com/tiger_blues_/" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-tiger-500 transition-colors" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.tiktok.com/@tiger_blues_" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-tiger-500 transition-colors" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                            <a href="https://www.facebook.com/profile.php?id=61574458763575" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-tiger-500 transition-colors" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Also find us on -->
                <div class="mt-8">
                    <p class="text-sm text-gray-500">Also find us on:</p>
                    <div class="flex justify-center flex-wrap gap-4 mt-3">
                        <a href="https://www.google.com/maps/place/Tiger+Blues/@43.6445,-79.4098,17z/data=!4m6!3m5!1s0x882b35db73e7626b:0xa3e63a5859232aba!8m2!3d43.6460436!4d-79.4090096!16s%2Fg%2F11lzk_9wk0?entry=ttu&g_ep=EgoyMDI2MDQyOS4wIKXMDSoASAFQAw%3D%3D" 
                           target="_blank" rel="noopener noreferrer" 
                           class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200 transition-colors text-sm font-medium">
                            <i class="fab fa-google mr-1"></i> Google
                        </a>
                        <a href="https://www.tripadvisor.ca/Restaurant_Review-g155019-d32907907-Reviews-Tiger_Blues-Toronto_Ontario.html" 
                           target="_blank" rel="noopener noreferrer" 
                           class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200 transition-colors text-sm font-medium">
                            <i class="fab fa-tripadvisor mr-1"></i> TripAdvisor
                        </a>
                        <a href="https://www.yelp.ca/biz/tiger-blues-toronto" 
                           target="_blank" rel="noopener noreferrer" 
                           class="px-4 py-2 bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200 transition-colors text-sm font-medium">
                            <i class="fab fa-yelp mr-1"></i> Yelp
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