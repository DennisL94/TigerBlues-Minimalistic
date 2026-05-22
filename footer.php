<?php
/**
 * footer.php — Tiger Blues
 * Optimized 2026: light design system, Barba-aware, single gallery modal
 */
?>
<footer class="py-8 bg-gray-50 border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <p class="text-gray-500 text-sm">
            &copy; <?php echo date('Y'); ?> Tiger Blues. All rights reserved. |
            <a href="https://www.google.com/maps/place/Tiger+Blues/@43.6352585,-79.4366317,3291m/data=!3m1!1e3!4m6!3m5!1s0x882b35db73e7626b:0xa3e63a5859232aba!8m2!3d43.6460436!4d-79.4090096!16s%2Fg%2F11lzk_9wk0?entry=ttu&g_ep=EgoyMDI2MDUwMi4wIKXMDSoASAFQAw%3D%3D" 
               target="_blank" rel="noopener noreferrer"
               class="text-blues-400 hover:underline font-medium">
                811 Queen Street West, Toronto
            </a>
        </p>
    </div>

    <!-- ========== SHARED GALLERY MODAL ========== -->
    <div id="item-modal" class="modal fixed inset-0 z-[200] flex items-center justify-center bg-black/90 opacity-0 pointer-events-none transition-opacity duration-300"
         role="dialog" aria-modal="true" aria-label="Gallery image" aria-labelledby="modal-title">
        <div class="relative max-w-7xl w-full mx-4 p-4">
            <button id="modal-close" 
                    class="absolute top-4 right-4 text-white bg-tiger-500 rounded-full w-12 h-12 flex items-center justify-center text-2xl hover:bg-tiger-600 transition z-10 focus:outline-none focus-visible:ring-2 focus-visible:ring-tiger-500" 
                    aria-label="Close modal">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
            <img id="modal-img" src="" alt="" class="w-auto max-w-full max-h-[75vh] object-contain rounded-xl mx-auto block">
            <!-- Menu item details (hidden for gallery images) -->
            <div class="p-6 hidden" id="modal-details">
                <h4 id="modal-title" class="text-3xl font-bold text-white mb-2"></h4>
                <p id="modal-desc" class="text-gray-400 mb-4"></p>
                <div class="flex justify-between items-center">
                    <span id="modal-price" class="text-2xl font-bold text-tiger-500"></span>
                    <a id="modal-ubereats" href="#" target="_blank" rel="noopener noreferrer" 
                       class="px-4 py-2 bg-blues-400 text-white rounded-full hover:bg-blues-400/90 transition text-sm font-semibold">
                        Order on Uber Eats <i class="fas fa-external-link-alt ml-1" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
(function() {
    // =========================================
    // MENU DATA
    // =========================================
    const menuData = {
        bites: [
            { name: 'Sogogi Beef Tacos (2 pcs)', desc: 'Soy-braised beef, jalapeño chojang salsa, flour tortillas.', price: '14', image: '/tb-white/assets/food.jpg' },
            { name: 'Kimchi Chicharron', desc: 'Crispy pork rinds tossed in house kimchi seasoning.', price: '9', image: '/tb-white/assets/food.jpg' },
            { name: 'Hama Ceviche', desc: 'Yellowtail, citrus, gochugaru, sesame.', price: '16', image: '/tb-white/assets/food.jpg' },
            { name: 'Fries with Wasabi Aioli', desc: 'Crispy fries served with house wasabi aioli.', price: '8', image: '/tb-white/assets/food.jpg' },
            { name: 'Spicy Crab Roll (8 pcs)', desc: 'Crab mix, avocado, cucumber, sushi roll.', price: '18', image: '/tb-white/assets/food.jpg' },
            { name: 'Kanpung Shrimp', desc: 'Crispy shrimp with sweet soy glaze and soboro crumble.', price: '15', image: '/tb-white/assets/food.jpg' },
            { name: 'Edamame', desc: 'Steamed soybeans with sea salt.', price: '7', image: '/tb-white/assets/food.jpg' },
            { name: 'Kimchi Pancake', desc: 'Crispy kimchi pancake with soy dipping sauce.', price: '12', image: '/tb-white/assets/food.jpg' }
        ],
        mains: [
            { name: 'Macbokki', desc: 'Mac & cheese with spicy tteokbokki sauce and rice cakes.', price: '17', image: '/tb-white/assets/food.jpg' },
            { name: 'Crunch Cupbap', desc: 'Fried chicken, pork cutlet, kimchi fried rice.', price: '16', image: '/tb-white/assets/food.jpg' },
            { name: 'Soy Lover Cupbap', desc: 'Beef bulgogi, dumplings, garlic mayo, steamed rice.', price: '15', image: '/tb-white/assets/food.jpg' },
            { name: 'Tteokbokki', desc: 'Spicy rice cakes, fish cakes, boiled egg.', price: '13', image: '/tb-white/assets/food.jpg' },
            { name: 'Bibimbap', desc: 'Rice bowl, vegetables, egg, gochujang.', price: '14', image: '/tb-white/assets/food.jpg' },
            { name: 'Bulgogi Bowl', desc: 'Marinated beef, rice, lettuce, kimchi, gochujang.', price: '16', image: '/tb-white/assets/food.jpg' },
            { name: 'Korean Fried Chicken (Half)', desc: 'Double-fried chicken with sweet spicy glaze.', price: '18', image: '/tb-white/assets/food.jpg' },
            { name: 'Korean Fried Chicken (Whole)', desc: 'Double-fried chicken with sweet spicy glaze.', price: '32', image: '/tb-white/assets/food.jpg' }
        ],
        brunch: [
            { name: 'Gochujang Toast', desc: 'Sourdough, gochujang butter, fried egg, scallions.', price: '12', image: '/tb-white/assets/food.jpg' },
            { name: 'Chicken Scallion Pancake', desc: 'Crispy pancake with shredded chicken and soy dip.', price: '14', image: '/tb-white/assets/food.jpg' },
            { name: 'Bibimbap Brunch Bowl', desc: 'Rice, bacon, kimchi, egg, gochujang.', price: '15', image: '/tb-white/assets/food.jpg' },
            { name: 'Brunch Ssam', desc: 'Lettuce wraps, spicy pork, rice, ssamjang.', price: '14', image: '/tb-white/assets/food.jpg' }
        ],
        cocktails: [
            { name: 'Yuzu Sour', desc: 'Yuzu, whiskey, lemon, egg white.', price: '13', image: '/tb-white/assets/drinks.jpg' },
            { name: 'Dirty Matcha', desc: 'Matcha, vodka, coffee liqueur, cream.', price: '12', image: '/tb-white/assets/drinks.jpg' },
            { name: 'Pear Colada', desc: 'Asian pear, coconut, rum, lime.', price: '12', image: '/tb-white/assets/drinks.jpg' },
            { name: 'Soju Flight', desc: 'Three-flavour soju tasting.', price: '15', image: '/tb-white/assets/drinks.jpg' },
            { name: 'Seoul Mule', desc: 'Soju, ginger beer, lime, mint.', price: '11', image: '/tb-white/assets/drinks.jpg' }
        ],
        beer: [
            { name: 'Kagua Blanc (Draft)', desc: 'Japanese-style ale with citrus notes.', price: '8', image: '/tb-white/assets/drinks.jpg' },
            { name: 'Blood Brothers (Draft)', desc: 'Rotating Toronto craft beer.', price: '8', image: '/tb-white/assets/drinks.jpg' },
            { name: '$5 Draft Special', desc: 'House draught beer (Tues–Sun).', price: '5', image: '/tb-white/assets/drinks.jpg' },
            { name: 'Domestic Bottles', desc: 'Selection of Canadian beers.', price: '6', image: '/tb-white/assets/drinks.jpg' }
        ],
        drinks: [
            { name: 'Coke / Diet Coke', desc: '355 ml can.', price: '3', image: '/tb-white/assets/drinks.jpg' },
            { name: 'Sprite', desc: '355 ml can.', price: '3', image: '/tb-white/assets/drinks.jpg' },
            { name: 'Ginger Ale', desc: '355 ml can.', price: '3', image: '/tb-white/assets/drinks.jpg' },
            { name: 'Iced Green Tea', desc: 'House brewed, unsweetened.', price: '4', image: '/tb-white/assets/drinks.jpg' },
            { name: 'Yuja Lemonade', desc: 'Korean citron tea soda.', price: '5', image: '/tb-white/assets/drinks.jpg' },
            { name: 'San Pellegrino', desc: 'Sparkling water (750 ml).', price: '6', image: '/tb-white/assets/drinks.jpg' }
        ],
        secret: [
            { name: 'Korean Sliders', desc: 'Ask for today\'s off-menu slider selection.', price: 'MP', image: '/tb-white/assets/food.jpg' },
            { name: 'Midnight Cupbap', desc: 'Spicy pork, egg, crispy rice.', price: '18', image: '/tb-white/assets/food.jpg' },
            { name: 'Ghost Wings', desc: 'Extra spicy gochujang wings.', price: '15', image: '/tb-white/assets/food.jpg' },
            { name: 'DM Cocktail', desc: 'Bartender\'s choice based on your flavour.', price: '14', image: '/tb-white/assets/drinks.jpg' }
        ]
    };

    // =========================================
    // MODAL LOGIC
    // =========================================
    const modal = document.getElementById('item-modal');
    const modalImg = document.getElementById('modal-img');
    const modalTitle = document.getElementById('modal-title');
    const modalDesc = document.getElementById('modal-desc');
    const modalPrice = document.getElementById('modal-price');
    const modalUberBtn = document.getElementById('modal-ubereats');
    const modalClose = document.getElementById('modal-close');
    const modalDetails = document.getElementById('modal-details');

    const openModal = (content) => {
        const isGallery = !content.price;
        
        modalImg.src = content.image;
        modalImg.className = isGallery 
            ? 'w-auto max-w-full max-h-[75vh] object-contain rounded-xl mx-auto block' 
            : 'w-full h-64 object-cover rounded-xl';
        
        if (isGallery) {
            modalDetails.classList.add('hidden');
            modal.setAttribute('aria-label', 'Gallery image');
            modal.removeAttribute('aria-labelledby');
        } else {
            modalDetails.classList.remove('hidden');
            modalTitle.textContent = content.name;
            modalDesc.textContent = content.desc;
            modalPrice.textContent = content.price === 'MP' ? 'Market Price' : `$${content.price}`;
            modal.setAttribute('aria-labelledby', 'modal-title');
            modal.removeAttribute('aria-label');
        }
        
        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100');
        document.body.style.overflow = 'hidden';
        modalClose?.focus();
    };

    const closeModal = () => {
        modal.classList.add('opacity-0', 'pointer-events-none');
        modal.classList.remove('opacity-100');
        document.body.style.overflow = '';
        
        modalDetails.classList.remove('hidden');
        modalImg.className = 'w-full h-64 object-cover rounded-xl';
        modal.setAttribute('aria-labelledby', 'modal-title');
    };

    // =========================================
    // EVENT DELEGATION
    // =========================================
    document.body.addEventListener('click', (e) => {
        const menuCard = e.target.closest('.menu-item');
        if (menuCard) {
            const { category, index } = menuCard.dataset;
            const item = menuData[category]?.[index];
            if (item) openModal(item);
            return;
        }
        
        const galleryCard = e.target.closest('.gallery-img');
        if (galleryCard?.dataset.src) {
            openModal({ image: galleryCard.dataset.src, price: null });
        }
    });

    document.body.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            const menuCard = e.target.closest('.menu-item');
            if (menuCard) {
                e.preventDefault();
                const { category, index } = menuCard.dataset;
                const item = menuData[category]?.[index];
                if (item) openModal(item);
            }
        }
    });

    // =========================================
    // MODAL CONTROLS
    // =========================================
    modalClose?.addEventListener('click', closeModal);
    
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && !modal.classList.contains('opacity-0')) {
            closeModal();
        }
    });

    // =========================================
    // MENU TABS — EXPOSED GLOBALLY FOR BARBA
    // =========================================
    window.initMenuTabs = function() {
        const menuContainer = document.getElementById('menu-items');
        const tabsContainer = document.getElementById('menu-tabs');

        if (!menuContainer || !tabsContainer) {
            return; // Not on menu page — exit silently
        }

        const tabs = tabsContainer.querySelectorAll('.menu-tab');
        if (!tabs.length) return;

        const renderMenu = (category) => {
            const items = menuData[category] || [];
            if (items.length === 0) {
                menuContainer.innerHTML = '<p class="text-gray-500 text-center col-span-full py-12">No items found for this category.</p>';
                return;
            }
            menuContainer.innerHTML = items.map((item, idx) => `
                <div class="bg-white rounded-xl p-6 hover:shadow-md transition-shadow cursor-pointer menu-item border border-gray-100 focus-within:ring-2 focus-within:ring-tiger-500"
                     data-index="${idx}" data-category="${category}" tabindex="0" role="button" 
                     aria-label="View details for ${item.name.replace(/"/g, '&quot;')}">
                    <div class="flex justify-between items-start mb-2">
                        <h5 class="text-xl font-semibold text-gray-900">${item.name}</h5>
                        <span class="text-tiger-500 font-semibold whitespace-nowrap ml-2">$${item.price}</span>
                    </div>
                    <p class="text-gray-500 text-sm line-clamp-2">${item.desc}</p>
                </div>
            `).join('');
        };

        const activateTab = (btn) => {
            tabs.forEach(b => {
                const isActive = b === btn;
                b.classList.toggle('bg-tiger-500', isActive);
                b.classList.toggle('text-white', isActive);
                b.classList.toggle('bg-gray-200', !isActive);
                b.classList.toggle('text-gray-700', !isActive);
                b.setAttribute('aria-selected', String(isActive));
            });
            renderMenu(btn.dataset.category);
        };

        // Remove old listeners by cloning
        tabs.forEach(btn => {
            const clone = btn.cloneNode(true);
            btn.parentNode.replaceChild(clone, btn);
        });

        // Re-query and attach
        const freshTabs = tabsContainer.querySelectorAll('.menu-tab');
        freshTabs.forEach(btn => {
            btn.addEventListener('click', () => activateTab(btn));
        });

        // Activate first tab
        const activeTab = tabsContainer.querySelector('.menu-tab.bg-tiger-500') || freshTabs[0];
        if (activeTab) activateTab(activeTab);
    };

    // =========================================
    // AUTO-INIT ON FIRST LOAD
    // =========================================
    if (document.getElementById('menu-items')) {
        window.initMenuTabs();
    }

    // =========================================
    // STRUCTURED DATA (SEO)
    // =========================================
    (function() {
        const script = document.createElement('script');
        script.type = 'application/ld+json';
        script.textContent = JSON.stringify({
            "@context": "https://schema.org",
            "@type": "Restaurant",
            "name": "Tiger Blues",
            "description": "Korean fusion restaurant and bar on Queen West, Toronto. Bold flavours, creative cocktails, and private buy-outs.",
            "image": "https://tigerblues.ca/tigerblues/assets/logo.png",
            "url": "https://tigerblues.ca",
            "telephone": "+1-416-555-0199",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "811 Queen Street West",
                "addressLocality": "Toronto",
                "addressRegion": "ON",
                "postalCode": "M6J 1G1",
                "addressCountry": "CA"
            },
            "geo": { "@type": "GeoCoordinates", "latitude": 43.6445, "longitude": -79.4098 },
            "openingHoursSpecification": [
                { "@type": "OpeningHoursSpecification", "dayOfWeek": "Sunday", "opens": "13:00", "closes": "22:30" },
                { "@type": "OpeningHoursSpecification", "dayOfWeek": "Monday", "opens": "00:00", "closes": "00:00" },
                { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Tuesday","Wednesday","Thursday"], "opens": "17:00", "closes": "23:00" },
                { "@type": "OpeningHoursSpecification", "dayOfWeek": "Friday", "opens": "17:00", "closes": "23:59" },
                { "@type": "OpeningHoursSpecification", "dayOfWeek": "Saturday", "opens": "13:00", "closes": "23:59" }
            ],
            "servesCuisine": "Korean, Fusion",
            "priceRange": "$$",
            "sameAs": [
                "https://www.instagram.com/tiger_blues_/",
                "https://www.tiktok.com/@tiger_blues_",
                "https://www.facebook.com/profile.php?id=61574458763575"
            ]
        });
        document.head.appendChild(script);
    })();
})();
</script>
</body>
</html>