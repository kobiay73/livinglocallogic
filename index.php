<?php
$pageTitle = 'Living Local Logic | Korean Food Experiences in Busan and Abroad';
$pageDescription = 'Korean food experiences with Chef Lee Tak: market food tours in Busan, hands-on Korean cooking workshops for travellers, and Korean cooking workshops for restaurants abroad.';
include('header.php');
?>

    <!-- Hero -->
    <section class="relative flex items-center px-6 md:px-16" style="min-height: 60vh;">
        <div class="absolute inset-0 z-0">
            <img src="hero-feast.jpg" alt="Korean feast table" class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-[#041611]/95 via-[#041611]/80 to-[#041611]/30"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#041611] via-transparent to-transparent"></div>
        </div>
        <div class="relative z-10 max-w-2xl pt-16 pb-16">
            <div class="inline-flex items-center gap-2 bg-[#c5a059]/15 border border-[#c5a059]/30 rounded-full px-4 py-2 mb-8">
                <span class="w-2 h-2 rounded-full bg-[#c5a059]"></span>
                <span class="text-[#c5a059] text-xs font-bold tracking-widest uppercase">Busan, South Korea · and Abroad</span>
            </div>
            <h1 class="text-5xl md:text-7xl mb-6 leading-[1.1]">
                Korean food experiences<br>in <span class="italic font-light text-[#c5a059]">Busan</span> and abroad
            </h1>
            <p class="text-lg md:text-xl text-slate-300 font-light mb-10 leading-relaxed">
                Explore a local seafood market, cook Korean food with a chef, or bring Korean cuisine into your own restaurant. Every experience is led by Chef Lee Tak.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="#offerings" class="btn-gold px-10 py-4 rounded-full text-base font-bold text-center">Explore Our Experiences →</a>
                <a href="#videos" class="glass px-10 py-4 rounded-full text-base font-bold text-center hover:bg-white/5 transition">Watch the Videos</a>
            </div>
        </div>
    </section>

    <!-- Our Offerings -->
    <section id="offerings" class="py-20 px-6 md:px-8 max-w-7xl mx-auto scroll-mt-24">
        <div class="text-center mb-14">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">What We Offer</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Three ways to experience Korean food</h2>
            <div class="h-1 w-24 bg-[#c5a059] mx-auto mt-6"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">

            <!-- 1. Food Tours in Busan -->
            <a href="food-tour.php" class="glass rounded-2xl overflow-hidden border border-white/5 hover:border-[#c5a059]/50 transition flex flex-col group">
                <div class="h-64 overflow-hidden">
                    <img src="chef-tak-market.jpg" alt="Chef Lee Tak buying from a vendor at a local market stall" class="w-full h-full object-cover object-[50%_15%] group-hover:scale-105 transition duration-500">
                </div>
                <div class="p-8 flex flex-col flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-3">Food Tours in Busan</p>
                    <h3 class="text-2xl font-bold mb-3">The Busan Foodie Experience</h3>
                    <p class="text-slate-400 font-light leading-relaxed mb-5">Explore Gijang Seafood Market with Chef Lee Tak. Choose the Market Foodie Experience or the Premium King Crab Experience. Book a private tour or join a public group.</p>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">🦀 2 tour options</span>
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">💰 From ₩97,000 per person</span>
                    </div>
                    <span class="mt-auto text-[#c5a059] font-bold text-sm group-hover:translate-x-1 transition">See the food tours →</span>
                </div>
            </a>

            <!-- 2. Cooking Workshops in Busan -->
            <a href="experiences.php#workshops-busan" class="glass rounded-2xl overflow-hidden border border-white/5 hover:border-[#c5a059]/50 transition flex flex-col group">
                <div class="h-64 overflow-hidden">
                    <img src="royal-feast-small.jpg" alt="A table of Korean dishes" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
                <div class="p-8 flex flex-col flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-3">Cooking Workshops in Busan</p>
                    <h3 class="text-2xl font-bold mb-3">Cook Korean Food with a Chef</h3>
                    <p class="text-slate-400 font-light leading-relaxed mb-5">A hands-on Korean cooking workshop for travellers visiting Busan. Cook classic Korean dishes side by side with Chef Lee Tak, then sit down and eat what you made.</p>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">🍳 Hands-on</span>
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">✈️ For tourists</span>
                    </div>
                    <span class="mt-auto text-[#c5a059] font-bold text-sm group-hover:translate-x-1 transition">See the workshop →</span>
                </div>
            </a>

            <!-- 3. Workshops Abroad -->
            <a href="experiences.php#workshops-abroad" class="glass rounded-2xl overflow-hidden border border-white/5 hover:border-[#c5a059]/50 transition flex flex-col group">
                <div class="h-64 overflow-hidden">
                    <img src="hero-salmon.png" alt="A chef preparing a whole salmon in a professional kitchen" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500">
                </div>
                <div class="p-8 flex flex-col flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-3">Workshops Abroad</p>
                    <h3 class="text-2xl font-bold mb-3">Korean Cuisine for Your Restaurant</h3>
                    <p class="text-slate-400 font-light leading-relaxed mb-5">We run Korean cooking workshops outside Korea for restaurants that want to bring Korean food into their kitchen.</p>
                    <p class="text-white font-semibold mb-6">Want to bring Korean food into your restaurant? Book with us.</p>
                    <span class="mt-auto text-[#c5a059] font-bold text-sm group-hover:translate-x-1 transition">See the workshops abroad →</span>
                </div>
            </a>

        </div>
    </section>

    <!-- YouTube Shorts Section -->
    <section id="videos" class="py-20 px-6 md:px-8 max-w-7xl mx-auto scroll-mt-24">
        <div class="text-center mb-12">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">See It For Yourself</p>
            <h2 class="text-4xl font-bold mb-4">A Taste of What's Waiting</h2>
            <p class="text-slate-400 font-light">A glimpse into the food, the people, and the experience.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="rounded-2xl overflow-hidden aspect-[9/16] relative">
                <iframe class="w-full h-full" src="https://www.youtube.com/embed/0LBL0F5_OgU" title="Living Local Logic" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="rounded-2xl overflow-hidden aspect-[9/16] relative">
                <iframe class="w-full h-full" src="https://www.youtube.com/embed/8zmyz2A_6sQ" title="Living Local Logic" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="rounded-2xl overflow-hidden aspect-[9/16] relative">
                <iframe class="w-full h-full" src="https://www.youtube.com/embed/I4vekTo4stg" title="Living Local Logic" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        </div>
        <div class="text-center mt-10">
            <a href="https://www.youtube.com/@livinglocallogic" target="_blank" rel="noopener" class="glass px-8 py-3 rounded-full text-sm font-bold hover:border-[#c5a059]/50 hover:text-[#c5a059] transition">
                See All Videos on YouTube →
            </a>
        </div>
    </section>

<?php include('footer.php'); ?>
