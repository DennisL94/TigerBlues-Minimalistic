<?php
$pageTitle = 'Events – Tiger Blues';
$pageNamespace = 'events';
include '../includes/head.php';
?>

<body data-barba="wrapper">

    <!-- ========== PAGE CONTENT ========== -->
    <main data-barba="container" data-barba-namespace="events" id="main-content" role="main">

        <!-- ========== EVENTS HERO ========== -->
        <section class="relative py-28 md:py-36 overflow-hidden border-b border-black" aria-labelledby="events-hero-heading">
            <!-- Decorative element – hidden from screen readers -->
            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-96 h-96 bg-tiger-500/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

            <div class="absolute inset-0">
                <img src="/tigerblues/assets/hangout.jpg"
                     alt="Tiger Blues bar with neon lights"
                     class="w-full h-full object-cover"
                     loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-black/70"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 id="events-hero-heading" class="text-5xl md:text-7xl font-bold uppercase text-white mb-6 tracking-tight">
                    Events <span class="text-tiger-500">& Vibes</span>
                </h1>
                <div class="w-24 h-1 bg-blues-400 mx-auto mb-6" aria-hidden="true"></div>
                <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                    From dinner to dance floor. Discover what's on at Queen West's most electric Korean fusion hideout.
                </p>
            </div>
        </section>

        <!-- ========== WEEKLY RHYTHMS (DJ NIGHTS) ========== -->
        <section id="weekly-dj" class="py-20 bg-gray-200" aria-labelledby="weekly-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 id="weekly-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider">Weekly Rhythms</h2>
                    <div class="w-24 h-1 bg-blues-400 mx-auto mt-4" aria-hidden="true"></div>
                    <p class="text-gray-600 mt-4 text-lg">The energy shifts as the sun goes down. Join us every weekend.</p>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Friday Card -->
                    <div class="bg-gray-50 rounded-xl p-8 border-l-4 border-tiger-500 hover:border-blues-400 transition-all duration-300 group shadow-sm hover:shadow-md">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-2xl font-bold text-gray-900 group-hover:text-tiger-500 transition-colors">Friday: Neon Nights</h3>
                            <span class="text-xs font-bold uppercase tracking-widest text-tiger-500 bg-tiger-500/10 px-3 py-1 rounded-full">9 PM – Late</span>
                        </div>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            High‑energy sets blending K‑Pop, House, and Electro swung by our resident DJs. The neon glows brighter, the soju flows colder, and the secret slider menu comes alive. Perfect for kicking off your weekend with a bang.
                        </p>
                        <div class="flex items-center space-x-2 text-sm text-gray-500">
                            <i class="fas fa-music text-blues-400" aria-hidden="true"></i>
                            <span>Rotating guest DJs every 3rd Friday</span>
                        </div>
                    </div>

                    <!-- Saturday Card -->
                    <div class="bg-gray-50 rounded-xl p-8 border-l-4 border-blues-400 hover:border-tiger-500 transition-all duration-300 group shadow-sm hover:shadow-md">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-2xl font-bold text-gray-900 group-hover:text-blues-400 transition-colors">Saturday: Blues & Beats</h3>
                            <span class="text-xs font-bold uppercase tracking-widest text-blues-400 bg-blues-400/10 px-3 py-1 rounded-full">9 PM – Late</span>
                        </div>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            A soulful blend of Funk, R&B, and Old‑School Hip‑Hop. Settle into a booth with a Yuzu Sour or Pear Colada, share a round of Korean Fried Chicken, and let the vinyl‑inspired sets carry you through the night.
                        </p>
                        <div class="flex items-center space-x-2 text-sm text-gray-500">
                            <i class="fas fa-wine-glass-alt text-tiger-500" aria-hidden="true"></i>
                            <span>Late‑night food menu available until 11 PM</span>
                        </div>
                    </div>
                </div>

                <p class="text-center text-gray-500 text-sm mt-8">
                    Want a taste of the vibe? Follow our <a href="https://www.instagram.com/tiger_blues_/" target="_blank" rel="noopener noreferrer" class="text-blues-400 hover:underline font-medium" aria-label="Tiger Blues Instagram (opens in new tab)">Instagram</a> for weekly set times and last‑minute guest DJ announcements.
                </p>
            </div>
        </section>

        <!-- ========== TIGER HOSTED EVENTS ========== -->
        <section id="hosted-events" class="py-20 bg-gray-50" aria-labelledby="hosted-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 id="hosted-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider">Tiger Hosted Events</h2>
                    <div class="w-24 h-1 bg-blues-400 mx-auto mt-4" aria-hidden="true"></div>
                    <p class="text-gray-600 mt-4 max-w-2xl mx-auto text-lg">
                        Beyond the weekend, we craft monthly experiences that bring our community together over food, art, and a little bit of Seoul.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Event 1: Soju School -->
                    <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow group">
                        <div class="text-4xl mb-4 group-hover:scale-110 transition-transform inline-block" aria-hidden="true">🍶</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Soju & Supersized</h3>
                        <p class="text-tiger-500 text-sm font-semibold mb-3">First Thursday of every month</p>
                        <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                            A guided tasting of four unique soju varieties paired with exclusive, off‑menu bites. Learn, laugh, and leave with a new appreciation for Korea's favourite spirit. Limited to 20 seats.
                        </p>
                        <span class="text-xs text-tiger-500 font-bold uppercase tracking-wider">$35 per Person</span>
                    </div>

                    <!-- Event 2: Art & Eats -->
                    <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow group">
                        <div class="text-4xl mb-4 group-hover:scale-110 transition-transform inline-block" aria-hidden="true">🎨</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Art + Eats Pop‑Up</h3>
                        <p class="text-blues-400 text-sm font-semibold mb-3">Last Sunday of every month</p>
                        <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                            Min‑ji transforms the dining room into a mini‑gallery showcasing local Toronto artists. Enjoy a fixed‑price brunch menu while browsing photography, prints, and street‑art that echo our vibrant aesthetic.
                        </p>
                        <span class="text-xs text-tiger-500 font-bold uppercase tracking-wider">No Cover • Brunch Menu Available</span>
                    </div>

                    <!-- Event 3: Industry Service -->
                    <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow group">
                        <div class="text-4xl mb-4 group-hover:scale-110 transition-transform inline-block" aria-hidden="true">🍸</div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Industry Mondays <span class="text-xs text-gray-400 font-normal">(Coming Soon)</span></h3>
                        <p class="text-tiger-500 text-sm font-semibold mb-3">Monday evenings (select dates)</p>
                        <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                            A late‑night hang for chefs, bartenders, and hospitality folk. Live acoustic sets, staff‑created test cocktails on tap, and a family‑meal‑style spread from Jae's kitchen. Show your ServeSafe card for a complimentary welcome drink.
                        </p>
                        <span class="text-xs text-tiger-500 font-bold uppercase tracking-wider">Exclusive for Industry</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== PRIVATE BUY-OUTS (YOUR EVENT) ========== -->
        <section id="private-events" class="py-20 bg-white" aria-labelledby="private-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div class="rounded-xl overflow-hidden shadow-lg">
                        <img src="https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                             alt="Private event at Tiger Blues with custom table settings" 
                             class="w-full h-80 object-cover" 
                             loading="lazy" decoding="async">
                    </div>
                    <div>
                        <h2 id="private-heading" class="text-3xl font-bold text-gray-900 mb-2">Make It Yours</h2>
                        <p class="text-tiger-500 font-semibold text-lg mb-4">Private Buy‑Outs & Full‑Venue Hosting</p>
                        <p class="text-gray-600 leading-relaxed mb-6">
                            Whether it's a milestone birthday, a product launch, or a corporate celebration, taking over Tiger Blues means getting the whole night to yourself. Our full buy‑outs include exclusive access to our bold, colourful space, a private bar with signature cocktails, and custom catering that brings Jae's Korean fusion flair to your guests.
                        </p>
                        <div class="space-y-3 text-gray-600 mb-8">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-blues-400" aria-hidden="true"></i>
                                <span>Capacity for up to 50 guests seated, 80 standing</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-blues-400" aria-hidden="true"></i>
                                <span>Customizable set menus & premium soju/cocktail packages</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-blues-400" aria-hidden="true"></i>
                                <span>In‑house DJ / AV setup available</span>
                            </div>
                        </div>
                        <a href="mailto:bakemono.ca@gmail.com?subject=Private Event Inquiry – Tiger Blues" 
                           class="inline-block px-8 py-3.5 bg-tiger-500 text-white font-semibold rounded-full hover:bg-tiger-600 transition-all transform hover:scale-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500 shadow-lg shadow-tiger-500/20">
                            <i class="fas fa-envelope mr-2" aria-hidden="true"></i> Inquire About a Buy‑Out
                        </a>
                        <p class="text-sm text-gray-500 mt-4">Contact Us directly: <a href="mailto:bakemono.ca@gmail.com" class="text-blues-400 hover:underline font-medium">bakemono.ca@gmail.com</a></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========== DJ OPPORTUNITIES ========== -->
        <section id="dj-opportunity" class="py-20 bg-gray-50" aria-labelledby="dj-heading">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 id="dj-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider mb-6">Spin With Us</h2>
                <div class="w-24 h-1 bg-blues-400 mx-auto mb-8" aria-hidden="true"></div>
                <p class="text-lg text-gray-600 leading-relaxed mb-6">
                    Our Friday and Saturday nights live and breathe on the energy behind the decks. If you're a Toronto-area DJ, whether you're just starting out or you've been moving dance floors for years, we want to hear from you.
                </p>
                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    We're building a rotating roster of guest DJs who can bring something fresh to Queen West. K-Pop, House, Funk, R&B, Old-School Hip-Hop, obscure vinyl cuts — if it makes the room move, it belongs at Tiger Blues. Beginners get real club experience, veterans get a packed, neon-lit room to play with.
                </p>

                <div class="mb-10">
                    <img src="/tigerblues/assets/dj.jpg"
                         alt="DJ spinning at Tiger Blues under neon lights"
                         class="mx-auto rounded-xl shadow-lg w-full max-w-2xl h-64 object-cover"
                         loading="lazy" decoding="async">
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-10 text-left">
                    <div class="bg-white rounded-xl p-6 border-l-4 border-tiger-500 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">First-Time DJs</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Never played a club set? No problem. We'll give you a slot, a mentor from our resident crew, and a room full of people ready to dance. All you need is a USB and a vibe.
                            <br><br>
                            This is a perfect opportunity to grow your confidence, build your name in the Toronto scene, and walk away with photos and videos you can actually use to promote yourself. We love being the first stage for new talent.
                        </p>
                    </div>
                    <div class="bg-white rounded-xl p-6 border-l-4 border-blues-400 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Experienced DJs</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Looking for a new residency or a one-off guest night? Our booth is open. Bring your own flavour to our weekend rotation and play to one of the most energetic crowds on the strip.
                            <br><br>
                            It's also a great way to reach a fresh audience, cross‑promote your upcoming projects, and connect with other artists in our growing community. We'll share your set across our channels so the whole city hears what you're about.
                        </p>
                    </div>
                </div>

                <a href="mailto:bakemono.ca@gmail.com?subject=DJ%20Opportunity%20-%20Tiger%20Blues" 
                   class="inline-block px-8 py-3.5 bg-tiger-500 text-white font-semibold rounded-full hover:bg-tiger-600 transition-all transform hover:scale-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500 shadow-lg shadow-tiger-500/20">
                    <i class="fas fa-envelope mr-2" aria-hidden="true"></i> Reach Out About DJing
                </a>
                <p class="text-sm text-gray-500 mt-4">Send us a note with a bit about yourself and a sample set if you have one. We'll get back to you shortly.</p>
            </div>
        </section>

        <!-- ========== HEAR THE VIBE ========== -->
        <section class="py-20 bg-white" aria-labelledby="vibe-heading">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 id="vibe-heading" class="text-4xl font-bold text-gray-900 uppercase tracking-wider mb-4">Hear the Vibe</h2>
                <p class="text-gray-600 mb-8 max-w-xl mx-auto text-lg">
                    Can't wait until Friday? Listen to our curated <a href="https://open.spotify.com/" target="_blank" rel="noopener noreferrer" class="text-tiger-500 hover:underline font-medium">Spotify Playlist</a> to get into the Tiger Blues spirit.
                </p>
                <div class="relative inline-block w-full max-w-5xl overflow-hidden border border-gray-200 rounded-xl shadow-sm">
                    <iframe
                        title="Tiger Blues Spotify Playlist"
                        style="width: 100%; height: 500px;"
                        src="https://open.spotify.com/embed/playlist/7eKzeqQmXOakladqoegQ8B?utm_source=generator&theme=0"
                        frameborder="0"
                        allowfullscreen=""
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                        loading="lazy"
                    ></iframe>
                </div>
            </div>
        </section>

    </main>

    <?php include '../includes/nav.php'; ?>
    <?php include '../footer.php'; ?>
    <script src="/tb-white/assets/barba.js"></script>
</body>
</html>