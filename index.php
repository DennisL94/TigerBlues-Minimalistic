<?php include 'includes/head.php'; ?>

<body data-barba="wrapper">

    <!-- Transition overlay is created by JS -->
    
    <main data-barba="container" data-barba-namespace="home">
        
        <!-- ========== HERO SECTION ========== -->
        <section id="home" class="relative h-screen flex items-center justify-center overflow-hidden bg-black">
            <video autoplay muted loop playsinline oncontextmenu="return false;" class="absolute inset-0 w-full h-full object-cover" poster="/tb-white/assets/media/hero-poster.png">
                <source src="/tb-white/assets/media/hero-bg.mp4" type="video/mp4">
                <p class="sr-only">Video showing highlights of Tiger Blues: colourful dishes, cocktails being poured, and the vibrant interior.</p>
            </video>
            
            <div class="absolute bottom-0 left-0 right-0 h-64 bg-gradient-to-t from-black to-transparent pointer-events-none"></div>
            
            <div class="relative z-10 text-center px-4 max-w-4xl">
                <h2 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    KOREAN FUSION<br><span class="text-tiger-500">WITH BITE</span>
                </h2>
                <p class="text-lg md:text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                    Korean fusion, with no confusion. Creativity going beyond just the kitchen.
                </p>
            </div>
        </section>
        
        
    </main>

    <?php include 'includes/nav.php'; ?>
    <?php include 'footer.php'; ?>
    <script src="/tb-white/assets/barba.js"></script>
</body>
</html>