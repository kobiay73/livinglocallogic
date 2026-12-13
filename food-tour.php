<?php
$pageTitle = 'The Busan Foodie Experience with Chef Lee Tak | Living Local Logic';
$pageDescription = 'Discover Korean seafood culture with a local chef. Explore Gijang Seafood Market with Chef Lee Tak, meet local vendors and choose your own ingredients. Private, 2-9 guests, hotel pickup in Busan.';
include('header.php');
?>

    <style>
        .stop-line { position: absolute; left: 23px; top: 48px; bottom: -24px; width: 1px; background: linear-gradient(to bottom, rgba(197,160,89,0.5), rgba(197,160,89,0.05)); }
        .faq-item summary { list-style: none; cursor: pointer; }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item[open] .faq-icon { transform: rotate(45deg); }
        .faq-icon { transition: transform 0.2s ease; }
        #mobile-book-bar { transform: translateY(110%); transition: transform 0.3s ease; }
        #mobile-book-bar.show { transform: translateY(0); }
    </style>

    <!-- Hero photo: seafood vendors at a Busan market, Unsplash (free under the Unsplash License): https://unsplash.com/photos/74oaPt-NooE -->
    <section class="relative flex items-center justify-center text-center px-6 md:px-8 pt-12 pb-12 md:pt-16 md:pb-14 min-h-[72vh] overflow-hidden">
        <img src="https://images.unsplash.com/photo-1597409244351-79ff2d5da5ee?auto=format&fit=crop&w=1920&q=75"
             srcset="https://images.unsplash.com/photo-1597409244351-79ff2d5da5ee?auto=format&fit=crop&w=828&q=70 828w,
                     https://images.unsplash.com/photo-1597409244351-79ff2d5da5ee?auto=format&fit=crop&w=1280&q=75 1280w,
                     https://images.unsplash.com/photo-1597409244351-79ff2d5da5ee?auto=format&fit=crop&w=1920&q=75 1920w,
                     https://images.unsplash.com/photo-1597409244351-79ff2d5da5ee?auto=format&fit=crop&w=2560&q=75 2560w"
             sizes="100vw" alt="Seafood vendors at a traditional Busan seafood market" fetchpriority="high"
             class="absolute inset-0 w-full h-full object-cover object-center z-0">
        <div class="absolute inset-0 z-0 bg-gradient-to-b from-[#041611]/80 via-[#041611]/60 to-[#041611]"></div>
        <div class="absolute inset-0 z-0 bg-[radial-gradient(ellipse_at_center,rgba(4,22,17,0.6)_0%,rgba(4,22,17,0)_70%)]"></div>
        <div class="relative z-10 max-w-4xl w-full">
            <h1 class="text-4xl md:text-7xl font-bold mb-4 leading-tight drop-shadow-lg">The Busan Foodie Experience</h1>
            <p class="text-[#c5a059] text-lg md:text-2xl italic chef-name mb-6 drop-shadow">Discover Korean Seafood Culture with a Local Chef</p>
            <p class="text-slate-200 font-light text-lg leading-relaxed max-w-2xl mx-auto mb-4 drop-shadow"><span class="font-bold text-white">Explore</span> Gijang Seafood Market with Chef Lee Tak. <span class="font-bold text-white">Meet</span> local vendors. <span class="font-bold text-white">Discover</span> fresh Korean seafood. <span class="font-bold text-white">Choose</span> your own ingredients and enjoy a meal prepared around your selections.</p>
            <p class="text-slate-300 font-light leading-relaxed max-w-2xl mx-auto mb-2 drop-shadow">Choose between two experiences. Prepare and enjoy your own seafood at the market food court, or enjoy a premium king crab experience at a dedicated crab restaurant.</p>
            <p class="text-slate-300 font-light leading-relaxed max-w-2xl mx-auto mb-8 drop-shadow">Both experiences offer a private market tour with a professional Korean chef.</p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-10">
                <a href="#book" class="btn-gold px-10 py-4 rounded-full text-base font-bold text-center">Book Your Experience</a>
                <a href="#options" class="bg-black/40 backdrop-blur border border-white/20 px-10 py-4 rounded-full text-base font-bold text-center hover:bg-black/60 transition">Explore the Two Options</a>
            </div>

            <!-- Your Experience at a Glance -->
            <div class="bg-black/40 backdrop-blur border border-white/15 rounded-2xl px-6 py-5 text-left">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4 text-center">Your Experience at a Glance</p>
                <dl class="grid grid-cols-2 md:grid-cols-5 gap-4 text-sm">
                    <div><dt class="text-slate-400 text-xs uppercase tracking-wider mb-1">Location</dt><dd class="font-semibold">Gijang Seafood Market, Busan</dd></div>
                    <div><dt class="text-slate-400 text-xs uppercase tracking-wider mb-1">Duration</dt><dd class="font-semibold">Approximately 4.5 hours</dd></div>
                    <div><dt class="text-slate-400 text-xs uppercase tracking-wider mb-1">Group size</dt><dd class="font-semibold">2–9 guests</dd></div>
                    <div><dt class="text-slate-400 text-xs uppercase tracking-wider mb-1">Language</dt><dd class="font-semibold">English</dd></div>
                    <div><dt class="text-slate-400 text-xs uppercase tracking-wider mb-1">Pickup</dt><dd class="font-semibold">Your hotel</dd></div>
                </dl>
            </div>
        </div>
    </section>

    <!-- Choose your food experience -->
    <section id="options" class="py-12 md:py-16 px-6 md:px-8 max-w-6xl mx-auto scroll-mt-24">
        <div class="text-center mb-10">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Choose Your Food Experience</p>
            <h2 class="text-3xl md:text-5xl font-bold max-w-3xl mx-auto leading-tight">Two ways to explore Korean seafood. One local market. One unforgettable meal.</h2>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Option 1 -->
            <div class="glass rounded-2xl overflow-hidden flex flex-col">
                <div class="h-64 md:h-72 overflow-hidden">
                    <img src="chef-tak-market.jpg" alt="Chef Lee Tak buying from a vendor at a local market stall" loading="lazy" class="w-full h-full object-cover object-[50%_12%]">
                </div>
                <div class="p-8 flex flex-col flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-2">Option 1</p>
                    <h3 class="text-2xl md:text-3xl font-bold mb-2">The Market Foodie Experience</h3>
                    <p class="text-[#c5a059] italic chef-name text-lg mb-4">Explore. Choose. Prepare. Eat.</p>
                    <p class="text-slate-200 font-semibold mb-3">Get hands-on with Korean seafood culture.</p>
                    <div class="space-y-3 text-slate-400 font-light leading-relaxed mb-6">
                        <p>Start with a guided walk through Gijang Seafood Market. Your chef will introduce you to local vendors, explain the different seafood and show you how to select fresh ingredients.</p>
                        <p>Choose the seafood you want to eat.</p>
                        <p>Then head to the market food court. Prepare your seafood together and enjoy the meal you created.</p>
                        <p>This experience is about discovery, participation and sharing good food.</p>
                    </div>
                    <p class="text-sm font-bold mb-3">Your experience includes:</p>
                    <ul class="space-y-2 text-sm text-slate-300 mb-6">
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> A private guided market tour.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Introduction to local seafood and market culture.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Help selecting and buying fresh seafood.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> A visit to the market food court.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> A hands-on seafood meal.</li>
                    </ul>
                    <p class="text-sm text-slate-400 mb-8"><span class="font-bold text-white">Best for:</span> Curious travelers, food lovers, couples and friends who enjoy trying something new.</p>
                    <a href="#book" class="btn-gold mt-auto text-center py-4 rounded-full text-sm font-bold uppercase tracking-widest">Book the Market Foodie Experience</a>
                </div>
            </div>

            <!-- Option 2 -->
            <!-- Photo: live king crab in a tank, Unsplash (free under the Unsplash License): https://unsplash.com/photos/NvrdZacw7e0 -->
            <div class="glass rounded-2xl overflow-hidden flex flex-col border border-[#c5a059]/30">
                <div class="h-64 md:h-72 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1746964245797-651bcfebc9bf?auto=format&fit=crop&w=1200&q=75" alt="A live king crab in a seafood tank" loading="lazy" class="w-full h-full object-cover object-center">
                </div>
                <div class="p-8 flex flex-col flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-2">Option 2</p>
                    <h3 class="text-2xl md:text-3xl font-bold mb-2">The Premium King Crab Experience</h3>
                    <p class="text-[#c5a059] italic chef-name text-lg mb-4">Choose. Discover. Enjoy.</p>
                    <p class="text-slate-200 font-semibold mb-3">Experience Korean king crab culture with a local chef.</p>
                    <div class="space-y-3 text-slate-400 font-light leading-relaxed mb-6">
                        <p>Start by selecting your own live king crab at the market. Watch the vendor weigh it and prepare it for steaming.</p>
                        <p>While your crab steams, explore the market with Chef Lee Tak.</p>
                        <p>Discover local seafood, traditional ingredients and the products that Korean families buy every day.</p>
                        <p>After the market tour, head to a dedicated crab restaurant to enjoy your crab.</p>
                        <p>This experience focuses on the seafood, the market and the pleasure of enjoying a premium Korean meal.</p>
                    </div>
                    <p class="text-sm font-bold mb-3">Your experience includes:</p>
                    <ul class="space-y-2 text-sm text-slate-300 mb-6">
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> A private guided market tour.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Help selecting your live king crab.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Transparent weighing and market pricing.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> A visit to the crab restaurant.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> A freshly steamed king crab meal.</li>
                    </ul>
                    <p class="text-sm text-slate-400 mb-8"><span class="font-bold text-white">Best for:</span> Seafood lovers, crab fans, couples and families travelling together looking for a premium culinary experience.</p>
                    <a href="#book" class="btn-gold mt-auto text-center py-4 rounded-full text-sm font-bold uppercase tracking-widest">Book the Premium Crab Experience</a>
                </div>
            </div>
        </div>

        <p class="text-center text-sm text-slate-400 mt-8 max-w-3xl mx-auto"><span class="font-bold text-white">Please note:</span> The two experiences use different dining venues. The Market Foodie Experience takes place at the market food court. The Premium King Crab Experience takes place at a dedicated crab restaurant.</p>
    </section>

    <!-- Meet your chef -->
    <section class="py-12 md:py-16 px-6 md:px-8 bg-[#03110d] border-y border-white/5">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 md:gap-20 items-center">
            <div class="relative max-w-md mx-auto md:max-w-none w-full">
                <img src="chef-portrait.jpg" class="rounded shadow-2xl sepia-effect w-full aspect-[4/5] object-cover" alt="Chef Lee Tak" loading="lazy">
                <div class="absolute -bottom-6 -right-6 glass p-6 rounded-lg hidden md:block text-center">
                    <p class="text-xs font-bold text-[#c5a059] uppercase tracking-widest mb-1">Your Chef</p>
                    <p class="text-2xl italic chef-name">Chef Lee Tak</p>
                </div>
            </div>
            <div class="space-y-5">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase">Meet Your Chef</p>
                <h2 class="text-4xl md:text-5xl leading-tight">Discover the Market with Chef Lee Tak</h2>
                <p class="text-slate-300 font-light text-lg leading-relaxed">Chef Lee Tak brings professional cooking experience and a personal connection to Korean food.</p>
                <p class="text-slate-400 font-light leading-relaxed">He spent two years cooking for the Korean military. He later operated three restaurants of his own.</p>
                <p class="text-slate-400 font-light leading-relaxed">His approach to food comes from his experience as a chef and from the traditional Korean dishes he grew up eating.</p>
                <p class="text-slate-400 font-light leading-relaxed">During the experience, Chef Lee will introduce you to the market, explain local ingredients and help you choose your seafood.</p>
                <p class="text-slate-400 font-light leading-relaxed">He will also share practical knowledge about Korean food culture.</p>
                <p class="text-xl md:text-2xl italic chef-name text-[#c5a059] border-l-2 border-[#c5a059] pl-5 pt-1">You will not just visit the market. You will learn how to understand it.</p>
            </div>
        </div>
    </section>

    <!-- Your morning at Gijang Market -->
    <section id="day" class="py-12 md:py-16 px-6 md:px-8 max-w-4xl mx-auto scroll-mt-24">
        <div class="text-center mb-10">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Your Morning at Gijang Market</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-4">From Hotel Pickup to Your Seafood Experience</h2>
            <p class="text-slate-400 font-light max-w-xl mx-auto">The experience takes approximately four and a half hours.</p>
        </div>

        <div class="space-y-6">
            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-[#c5a059] text-[#041611] flex items-center justify-center text-lg relative z-10">🚐</div>
                <div class="pt-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">09:50</p>
                    <h3 class="text-xl font-bold mb-1">Hotel Pickup</h3>
                    <p class="text-slate-400 font-light leading-relaxed">Meet Chef Lee at your hotel. Travel together to Gijang Seafood Market.</p>
                </div>
            </div>

            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">📍</div>
                <div class="pt-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">10:20</p>
                    <h3 class="text-xl font-bold mb-1">Arrive at Gijang Market</h3>
                    <p class="text-slate-400 font-light leading-relaxed">Explore the market with your chef. Learn about local seafood, market traditions and how to choose fresh ingredients.</p>
                </div>
            </div>

            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">🦀</div>
                <div class="pt-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">10:50</p>
                    <h3 class="text-xl font-bold mb-1">Explore and Select Your Seafood</h3>
                    <p class="text-slate-400 font-light leading-relaxed">Visit the seafood stalls. Discover the available ingredients and choose what you want to eat.</p>
                </div>
            </div>

            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">🍽️</div>
                <div class="glass rounded-2xl p-6 flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">11:30</p>
                    <h3 class="text-xl font-bold mb-2">Your Culinary Experience</h3>
                    <p class="text-slate-400 font-light leading-relaxed mb-4">Your experience now follows your selected option.</p>
                    <div class="space-y-3 text-sm">
                        <p class="text-slate-300"><span class="font-bold text-[#c5a059]">Option 1:</span> Head to the market food court. Prepare your seafood together and enjoy your meal.</p>
                        <p class="text-slate-300"><span class="font-bold text-[#c5a059]">Option 2:</span> Your king crab steams while you continue exploring the market. Then head to the dedicated crab restaurant and enjoy your meal.</p>
                    </div>
                </div>
            </div>

            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">🛍️</div>
                <div class="pt-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">13:20</p>
                    <h3 class="text-xl font-bold mb-1">Explore and Shop</h3>
                    <p class="text-slate-400 font-light leading-relaxed">Discover local products such as Korean seaweed, dried seafood and traditional side dishes.</p>
                </div>
            </div>

            <div class="relative flex gap-5 md:gap-8">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-[#c5a059] text-[#041611] flex items-center justify-center text-lg relative z-10">🏨</div>
                <div class="pt-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">14:20–14:30</p>
                    <h3 class="text-xl font-bold mb-1">Return to Your Hotel</h3>
                    <p class="text-slate-400 font-light leading-relaxed">Travel back to your hotel with your chef.</p>
                </div>
            </div>
        </div>

        <p class="text-center text-slate-500 text-sm italic mt-8">Times may change depending on market conditions and food preparation.</p>
    </section>

    <!-- What does it cost -->
    <section id="price" class="py-12 md:py-16 px-6 md:px-8 bg-[#03110d] border-y border-white/5 scroll-mt-24">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-10">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">What Does It Cost?</p>
                <h2 class="text-4xl md:text-5xl font-bold">One Private Experience. Two Ways to Enjoy It.</h2>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="glass rounded-2xl p-8 md:p-10 border border-[#c5a059]/30">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Tour Fee</p>
                    <p class="mb-8"><span class="text-5xl font-bold text-[#c5a059]">₩97,000</span> <span class="text-slate-400">per person.</span></p>
                    <p class="text-sm font-bold mb-3">Your tour fee includes:</p>
                    <ul class="space-y-3 text-sm text-slate-300">
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Chef Lee Tak as your private English-speaking guide.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Guided seafood market experience.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Help selecting your seafood.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Hotel pickup and return arrangements.</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Transportation arrangements.</li>
                    </ul>
                </div>

                <div class="glass rounded-2xl p-8 md:p-10">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Additional Costs</p>
                    <div class="space-y-4 text-slate-300 font-light leading-relaxed">
                        <p>You pay for your seafood and meal directly at the market and dining venue.</p>
                        <p>Seafood prices depend on your selection and the market price on the day.</p>
                        <p>For the Premium King Crab Experience, the cost of the crab depends on its size and weight.</p>
                        <p>Your chef will explain the prices before you make your purchase.</p>
                        <p class="font-semibold text-white">There are no hidden seafood mark-ups.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Good to know -->
    <section class="py-12 md:py-16 px-6 md:px-8 max-w-5xl mx-auto">
        <div class="text-center mb-10">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Good to Know</p>
            <h2 class="text-4xl font-bold">Before You Book</h2>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div class="glass rounded-2xl p-6">
                <h3 class="font-bold mb-2">👥 Group Size</h3>
                <p class="text-slate-400 font-light text-sm leading-relaxed">Each experience is private for 2–9 guests.</p>
            </div>
            <div class="glass rounded-2xl p-6">
                <h3 class="font-bold mb-2">🚐 Pickup Location</h3>
                <p class="text-slate-400 font-light text-sm leading-relaxed">Hotel pickup is available in Busan city area.</p>
            </div>
            <div class="glass rounded-2xl p-6">
                <h3 class="font-bold mb-2">📅 Market Schedule</h3>
                <p class="text-slate-400 font-light text-sm leading-relaxed">Please note the market is closed on Tuesdays and national holidays. Please confirm availability before booking.</p>
            </div>
            <div class="glass rounded-2xl p-6">
                <h3 class="font-bold mb-2">🌧️ Weather</h3>
                <p class="text-slate-400 font-light text-sm leading-relaxed">The experience operates in most weather conditions. Both dining venues offer indoor seating.</p>
            </div>
            <div class="glass rounded-2xl p-6">
                <h3 class="font-bold mb-2">⚠️ Food Allergies and Dietary Requirements</h3>
                <p class="text-slate-400 font-light text-sm leading-relaxed">Tell us about any allergies or dietary requirements before booking. We will check what the market and dining venues can accommodate. Please note that seafood environments may involve cross-contact risks.</p>
            </div>
            <div class="glass rounded-2xl p-6">
                <h3 class="font-bold mb-2">👟 What to Bring</h3>
                <p class="text-slate-400 font-light text-sm leading-relaxed">Bring comfortable walking shoes and an appetite for discovery!</p>
            </div>
        </div>
    </section>

    <!-- Booking -->
    <section id="book" class="pb-12 md:pb-16 px-6 md:px-8 max-w-5xl mx-auto scroll-mt-24">
        <div class="glass rounded-2xl p-8 md:p-12 border border-[#c5a059]/30 grid md:grid-cols-2 gap-10 items-center">
            <div>
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Book Your Busan Foodie Experience</p>
                <h2 class="text-3xl md:text-4xl font-bold mb-4 leading-tight">Which Experience Would You Like to Try?</h2>
                <p class="text-slate-400 font-light leading-relaxed mb-2">Choose your preferred experience and send us your booking details.</p>
                <p class="text-slate-400 font-light leading-relaxed mb-6">We will confirm availability and explain the expected additional food and transportation costs.</p>
                <p class="text-sm font-bold mb-3">Please include:</p>
                <ol class="space-y-3 text-sm text-slate-300">
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">1.</span> Your preferred date.</li>
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">2.</span> Number of guests.</li>
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">3.</span> Your hotel name and address.</li>
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">4.</span> Your preferred experience: Market Foodie or Premium King Crab.</li>
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">5.</span> Food allergies and dietary requirements.</li>
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">6.</span> Your WhatsApp number and name.</li>
                </ol>
            </div>
            <div class="space-y-3">
                <a href="https://wa.me/message/SSK5Y64OZVAVA1" target="_blank" rel="noopener" class="btn-gold flex items-center justify-center gap-3 py-4 rounded-full text-base font-bold">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Book on WhatsApp
                </a>
                <a href="https://open.kakao.com/o/sCRXeymi" target="_blank" rel="noopener" class="glass flex items-center justify-center gap-3 py-4 rounded-full text-base font-bold hover:bg-white/5 hover:border-[#c5a059]/50 transition">
                    <svg class="h-5 w-5 text-[#c5a059]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3C6.477 3 2 6.477 2 10.5c0 2.621 1.607 4.926 4.01 6.265l-.96 3.584 4.186-2.783C10.07 17.848 11.02 18 12 18c5.523 0 10-3.477 10-7.5S17.523 3 12 3z"/></svg>
                    Book on KakaoTalk
                </a>
                <p class="text-center text-sm text-slate-400 pt-2">You can also email us at <a href="mailto:logic@livinglocallogic.com?subject=The%20Busan%20Foodie%20Experience" class="hover:text-[#c5a059] transition underline">logic@livinglocallogic.com</a>.</p>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="pb-12 md:pb-16 px-6 md:px-8 max-w-3xl mx-auto scroll-mt-24">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-bold">Frequently Asked Questions</h2>
        </div>

        <div class="space-y-3">
            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    What is the difference between the two experiences?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <div class="text-slate-400 font-light leading-relaxed mt-4 space-y-3">
                    <p>The Market Foodie Experience focuses on participation. You select your seafood and prepare your meal together at the market food court.</p>
                    <p>The Premium King Crab Experience focuses on king crab. You select your crab, explore the market while it steams and enjoy it at a dedicated crab restaurant.</p>
                </div>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    Do both experiences include a market tour?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">Yes. Both options include a private guided tour of Gijang Seafood Market with Chef Lee Tak.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    Is food included in the tour price?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">No. You pay for your seafood and meal separately. You pay the market vendors and dining venue directly.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    Can I choose my own seafood?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">Yes. Your chef will help you understand the available seafood and select your ingredients.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    How much will the seafood cost?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">Prices depend on your selection and the market price on the day. Your chef will explain the prices before you buy.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    Is the experience private?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">Yes. Each booking is private for 2–9 guests.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    How long does the experience take?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">Approximately four and a half hours, including hotel pickup and return.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    Where does the experience start?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">We arrange pickup from your hotel in the Busan city area.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    How far in advance should I book?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">Please book at least three days in advance.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    Can you accommodate food allergies?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">Please tell us about your allergies before booking. We will check with the market and dining venues. We cannot guarantee an allergen-free environment.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    What happens if it rains?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">The experience normally operates in rain or cold weather. Both dining venues offer indoor seating.</p>
            </details>

            <!-- Copy one <details> block above to add a new question. -->
        </div>
    </section>

    <!-- Final call to action -->
    <section class="pb-16 px-6 md:px-8 max-w-5xl mx-auto">
        <div class="glass rounded-2xl p-10 md:p-12 text-center border border-[#c5a059]/20">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Ready to Discover Busan Through Food?</h2>
            <p class="text-slate-400 font-light leading-relaxed mb-3 max-w-2xl mx-auto">Meet a local chef. Explore a working seafood market. Discover Korean food culture through the ingredients, people and traditions behind every meal.</p>
            <p class="text-slate-300 mb-8">Choose your experience and join us at Gijang Market.</p>
            <a href="#book" class="btn-gold inline-block px-10 py-4 rounded-full text-base font-bold">Book Your Experience</a>
        </div>
    </section>

    <!-- Mobile sticky booking bar -->
    <div id="mobile-book-bar" class="md:hidden fixed bottom-0 inset-x-0 z-40 px-4 pb-4 pt-3 bg-gradient-to-t from-[#041611] via-[#041611]/95 to-transparent">
        <a href="#book" class="btn-gold flex items-center justify-center py-4 rounded-full text-sm font-bold uppercase tracking-widest shadow-2xl">Book Your Experience</a>
    </div>

    <script>
        // Show the mobile booking bar once the hero is out of view; hide it at the booking section and footer.
        document.addEventListener('DOMContentLoaded', function () {
            var bar = document.getElementById('mobile-book-bar');
            var hero = document.querySelector('section');
            var hideZones = [document.getElementById('book'), document.querySelector('footer')];
            var heroVisible = true, zoneVisible = {};
            function update() {
                var anyZone = Object.keys(zoneVisible).some(function (k) { return zoneVisible[k]; });
                bar.classList.toggle('show', !heroVisible && !anyZone);
            }
            if (!('IntersectionObserver' in window)) return;
            new IntersectionObserver(function (e) { heroVisible = e[0].isIntersecting; update(); }).observe(hero);
            hideZones.forEach(function (el, i) {
                if (!el) return;
                new IntersectionObserver(function (e) { zoneVisible[i] = e[0].isIntersecting; update(); }).observe(el);
            });
        });
    </script>

<?php include('footer.php'); ?>
