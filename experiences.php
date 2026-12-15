<?php
$pageTitle = 'Experiences | Living Local Logic';
$pageDescription = 'Korean food experiences with Chef Lee Tak: The Busan Foodie Experience at Gijang Seafood Market, hands-on Korean cooking workshops in Busan, and Korean cooking workshops for restaurants abroad.';

// ---------------------------------------------------------------
// BOOKING LINKS - edit here only.
// Put each experience's own listing URL in when it is live.
// Leave a value empty ('') to hide that button (e.g. Klook until approved).
// ---------------------------------------------------------------
$booking = [
    'food-tours' => [
        'Viator'       => 'https://www.viator.com',
        'GetYourGuide' => 'https://www.getyourguide.com',
        'Klook'        => '',
    ],
    'workshops-busan' => [
        'Viator'       => 'https://www.viator.com',
        'GetYourGuide' => 'https://www.getyourguide.com',
        'Klook'        => '',
    ],
];

function otaButtons($links) {
    foreach ($links as $name => $url) {
        if (!$url) continue;
        echo '<a href="' . htmlspecialchars($url) . '" target="_blank" rel="noopener" class="glass px-6 py-3 rounded-full text-sm font-bold hover:border-[#c5a059]/60 hover:text-[#c5a059] transition">Book on ' . htmlspecialchars($name) . ' →</a>' . "\n";
    }
}

include('header.php');
?>

    <!-- Hero -->
    <section class="relative flex items-center justify-center text-center px-6 md:px-8 pt-16 pb-10 md:pt-20 md:pb-12 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-[#041611] via-[#062218] to-[#041611] z-0"></div>
        <div class="relative z-10 max-w-3xl">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">With Chef Lee Tak</p>
            <h1 class="text-5xl md:text-7xl font-bold mb-6">Experiences</h1>
            <p class="text-slate-400 font-light text-lg leading-relaxed max-w-xl mx-auto">Explore a Busan seafood market, cook Korean food with a chef, or bring Korean cuisine into your restaurant.</p>
            <div class="flex flex-wrap justify-center gap-3 mt-8 text-sm">
                <a href="#food-tours" class="glass px-5 py-2 rounded-full hover:text-[#c5a059] hover:border-[#c5a059]/50 transition">Food Tours in Busan</a>
                <a href="#workshops-busan" class="glass px-5 py-2 rounded-full hover:text-[#c5a059] hover:border-[#c5a059]/50 transition">Cooking Workshops in Busan</a>
                <a href="#workshops-abroad" class="glass px-5 py-2 rounded-full hover:text-[#c5a059] hover:border-[#c5a059]/50 transition">Workshops Abroad</a>
            </div>
        </div>
    </section>

    <!-- ============================================================
         1. FOOD TOURS IN BUSAN
         ============================================================ -->
    <section id="food-tours" class="py-16 px-6 md:px-8 max-w-6xl mx-auto scroll-mt-24">
        <div class="mb-10">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-3">01 · Food Tours in Busan</p>
            <h2 class="text-3xl md:text-5xl font-bold mb-4">The Busan Foodie Experience</h2>
            <p class="text-slate-400 font-light text-lg leading-relaxed max-w-3xl">Explore Gijang Seafood Market with Chef Lee Tak. Meet local vendors, learn how to choose fresh Korean seafood, pick your own ingredients and sit down to a meal built around your selections. Book a private tour, or join a public group.</p>
        </div>

        <!-- USP -->
        <div class="border-l-2 border-[#c5a059] pl-5 mb-10">
            <p class="text-xl md:text-2xl italic chef-name text-[#c5a059]">Shop a real Busan seafood market with a chef who knows the vendors.</p>
        </div>

        <!-- Two options -->
        <div class="grid md:grid-cols-2 gap-6 mb-10">
            <div class="glass rounded-2xl overflow-hidden flex flex-col">
                <div class="h-60 overflow-hidden">
                    <img src="chef-tak-market.jpg" alt="Chef Lee Tak buying from a vendor at a local market stall" loading="lazy" class="w-full h-full object-cover object-[50%_12%]">
                </div>
                <div class="p-7 flex flex-col flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-2">Option 1</p>
                    <h3 class="text-2xl font-bold mb-3">The Market Foodie Experience</h3>
                    <p class="text-slate-400 font-light leading-relaxed">A guided walk through Gijang Seafood Market. Choose your seafood, then prepare it together and eat at the market food court.</p>
                </div>
            </div>
            <!-- Photo: live king crab in a tank, Unsplash (free under the Unsplash License): https://unsplash.com/photos/NvrdZacw7e0 -->
            <div class="glass rounded-2xl overflow-hidden flex flex-col border border-[#c5a059]/30">
                <div class="h-60 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1746964245797-651bcfebc9bf?auto=format&fit=crop&w=1200&q=75" alt="A live king crab in a seafood tank" loading="lazy" class="w-full h-full object-cover object-center">
                </div>
                <div class="p-7 flex flex-col flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-2">Option 2</p>
                    <h3 class="text-2xl font-bold mb-3">The Premium King Crab Experience</h3>
                    <p class="text-slate-400 font-light leading-relaxed">Select your own live king crab and watch it weighed and steamed. Explore the market while it cooks, then enjoy it at a dedicated crab restaurant.</p>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mb-10">
            <!-- Agenda -->
            <div class="glass rounded-2xl p-7">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-5">Agenda · About 4.5 hours</p>
                <ol class="space-y-4 text-sm">
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-12 flex-shrink-0">10:20</span><span class="text-slate-300">Meet at Gijang Seafood Market (private tours: hotel pickup at 09:50).</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-12 flex-shrink-0">10:30</span><span class="text-slate-300">Market walk with Chef Lee Tak: local seafood, market traditions, how to choose fresh ingredients.</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-12 flex-shrink-0">10:50</span><span class="text-slate-300">Visit the stalls and select your seafood or live king crab.</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-12 flex-shrink-0">11:30</span><span class="text-slate-300">Your meal: market food court (Option 1) or crab restaurant (Option 2).</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-12 flex-shrink-0">13:20</span><span class="text-slate-300">Explore and shop local products: seaweed, dried seafood, side dishes.</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-12 flex-shrink-0">14:20</span><span class="text-slate-300">Tour ends (private tours: return to your hotel).</span></li>
                </ol>
                <p class="text-slate-500 text-xs italic mt-5">Times may change depending on market conditions. The market is closed on Tuesdays and national holidays.</p>
            </div>

            <!-- Pricing -->
            <div class="glass rounded-2xl p-7 border border-[#c5a059]/30 flex flex-col">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-5">Pricing · Both options</p>
                <div class="pb-5 mb-5 border-b border-white/10">
                    <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between gap-1 sm:gap-4 mb-2">
                        <h3 class="text-lg font-bold">Join a Public Group</h3>
                        <p class="sm:text-right whitespace-nowrap"><span class="text-3xl font-bold text-[#c5a059]">₩97,000</span> <span class="text-slate-400 text-sm">/ person</span></p>
                    </div>
                    <p class="text-slate-400 text-sm font-light">Meet at the market. No pickup or transport.</p>
                </div>
                <div class="pb-5 mb-5 border-b border-white/10">
                    <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between gap-1 sm:gap-4 mb-2">
                        <h3 class="text-lg font-bold">Private Tour</h3>
                        <p class="sm:text-right whitespace-nowrap"><span class="text-3xl font-bold text-[#c5a059]">₩480,000</span> <span class="text-slate-400 text-sm">/ group</span></p>
                    </div>
                    <p class="text-slate-400 text-sm font-light">Your own group with car and hotel pickup in Busan. Stops can be customised.</p>
                </div>
                <ul class="space-y-2 text-sm text-slate-300 mb-2">
                    <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Groups of 2–10 guests</li>
                    <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Free cancellation up to 24 hours before</li>
                    <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Seafood and meal are paid at market prices on the day, with no mark-ups</li>
                </ul>
            </div>
        </div>

        <!-- Booking -->
        <div class="flex flex-wrap items-center gap-3">
            <?php otaButtons($booking['food-tours']); ?>
            <a href="food-tour.php" class="btn-gold px-6 py-3 rounded-full text-sm font-bold">Full Food Tour Details →</a>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-6 md:px-8"><div class="h-px bg-white/10"></div></div>

    <!-- ============================================================
         2. COOKING WORKSHOPS IN BUSAN
         ============================================================ -->
    <section id="workshops-busan" class="py-16 px-6 md:px-8 max-w-6xl mx-auto scroll-mt-24">
        <div class="grid md:grid-cols-2 gap-10 items-start mb-10">
            <div>
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-3">02 · Cooking Workshops in Busan</p>
                <h2 class="text-3xl md:text-5xl font-bold mb-4">Cook Korean Food with a Chef</h2>
                <p class="text-slate-400 font-light text-lg leading-relaxed mb-6">A hands-on Korean cooking workshop for travellers visiting Busan. Cook classic Korean dishes side by side with Chef Lee Tak, then sit down and eat what you made.</p>
                <div class="border-l-2 border-[#c5a059] pl-5">
                    <p class="text-xl md:text-2xl italic chef-name text-[#c5a059]">Learn from a working head chef and President of the Korean Professional Culinary Education Association (KPCEA).</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <img src="salmon-cutting.png" alt="A chef slicing fresh salmon on a wooden board" loading="lazy" class="rounded-2xl w-full h-64 md:h-80 object-cover">
                <img src="royal-feast-small.jpg" alt="A table of Korean dishes" loading="lazy" class="rounded-2xl w-full h-64 md:h-80 object-cover">
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mb-10">
            <!-- Agenda -->
            <div class="glass rounded-2xl p-7">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-5">Agenda</p>
                <ol class="space-y-4 text-sm">
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-6 flex-shrink-0">1.</span><span class="text-slate-300"><span class="font-bold text-white">Welcome and the Korean table.</span> The five colours and five flavours behind every Korean meal.</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-6 flex-shrink-0">2.</span><span class="text-slate-300"><span class="font-bold text-white">Taste the foundations.</span> Compare the core Korean pastes and sauces: doenjang, ganjang and gochujang.</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-6 flex-shrink-0">3.</span><span class="text-slate-300"><span class="font-bold text-white">Cook side by side.</span> Prepare classic Korean dishes with Chef Lee Tak, hands-on from start to finish.</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-6 flex-shrink-0">4.</span><span class="text-slate-300"><span class="font-bold text-white">Set the table.</span> Arrange your dishes the Korean way.</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-6 flex-shrink-0">5.</span><span class="text-slate-300"><span class="font-bold text-white">Sit down and eat.</span> Enjoy the meal you made, together.</span></li>
                </ol>
            </div>

            <!-- Pricing (TBC: fill in price, duration and group size) -->
            <div class="glass rounded-2xl p-7 border border-[#c5a059]/30">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-5">Pricing</p>
                <p class="text-3xl font-bold text-[#c5a059] mb-2">Price coming soon</p>
                <p class="text-slate-400 text-sm font-light mb-6">Dates and prices will be announced shortly on our booking partners.</p>
                <ul class="space-y-2 text-sm text-slate-300">
                    <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Hands-on cooking with Chef Lee Tak</li>
                    <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> The meal you cook</li>
                </ul>
            </div>
        </div>

        <!-- Booking -->
        <div class="flex flex-wrap items-center gap-3">
            <?php otaButtons($booking['workshops-busan']); ?>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-6 md:px-8"><div class="h-px bg-white/10"></div></div>

    <!-- ============================================================
         3. WORKSHOPS ABROAD
         ============================================================ -->
    <section id="workshops-abroad" class="py-16 px-6 md:px-8 max-w-6xl mx-auto scroll-mt-24">
        <div class="grid md:grid-cols-2 gap-10 items-start mb-10">
            <div class="order-2 md:order-1">
                <img src="hero-salmon.png" alt="A chef preparing a whole salmon in a professional kitchen" loading="lazy" class="rounded-2xl w-full h-72 md:h-96 object-cover">
            </div>
            <div class="order-1 md:order-2">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-3">03 · Workshops Abroad</p>
                <h2 class="text-3xl md:text-5xl font-bold mb-4">Korean Cuisine for Your Restaurant</h2>
                <p class="text-slate-400 font-light text-lg leading-relaxed mb-6">We run Korean cooking workshops outside Korea for restaurants that want to bring Korean food into their kitchen. Chef Lee Tak works with your team in your own kitchen.</p>
                <div class="border-l-2 border-[#c5a059] pl-5">
                    <p class="text-xl md:text-2xl italic chef-name text-[#c5a059]">A Korean head chef in your kitchen, training your team on your equipment, for your menu.</p>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mb-10">
            <!-- What the workshop covers -->
            <div class="glass rounded-2xl p-7">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-5">Agenda</p>
                <ol class="space-y-4 text-sm">
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-6 flex-shrink-0">1.</span><span class="text-slate-300"><span class="font-bold text-white">Plan together.</span> We learn about your restaurant, your menu and what you want to achieve.</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-6 flex-shrink-0">2.</span><span class="text-slate-300"><span class="font-bold text-white">Korean foundations.</span> Core sauces, pastes and seasonings, and how to use them.</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-6 flex-shrink-0">3.</span><span class="text-slate-300"><span class="font-bold text-white">Hands-on in your kitchen.</span> Your team cooks classic Korean dishes with Chef Lee Tak.</span></li>
                    <li class="flex gap-4"><span class="text-[#c5a059] font-bold w-6 flex-shrink-0">4.</span><span class="text-slate-300"><span class="font-bold text-white">Make it yours.</span> Ideas for bringing Korean flavours into your own menu.</span></li>
                </ol>
            </div>

            <!-- Pricing + CTA -->
            <div class="glass rounded-2xl p-7 border border-[#c5a059]/30 flex flex-col justify-center text-center">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-5">Pricing</p>
                <p class="text-3xl font-bold text-[#c5a059] mb-2">Price on request</p>
                <p class="text-slate-400 text-sm font-light mb-8">Every workshop is planned around your restaurant, team and location.</p>
                <p class="text-2xl font-bold leading-snug">Want to bring Korean food into your restaurant? Book with us.</p>
            </div>
        </div>
    </section>

<?php include('footer.php'); ?>
