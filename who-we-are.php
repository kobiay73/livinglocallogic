<?php
$pageTitle = 'Who We Are | Living Local Logic';
$pageDescription = 'Meet Living Local Logic: DURI, our curious salamander guide, and head chef Lee Tak, President of the Korean Professional Culinary Education Association (KPCEA).';
include('header.php');
?>

    <!-- Hero -->
    <section class="relative flex items-center justify-center text-center px-8 py-32 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-[#041611] via-[#062218] to-[#041611] z-0"></div>
        <div class="relative z-10 max-w-3xl">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Our Story</p>
            <h1 class="text-5xl md:text-7xl font-bold mb-6">Who We Are</h1>
            <p class="text-slate-400 font-light text-lg leading-relaxed">A salamander, a chef, and a belief that the best way to know a place is through its food.</p>
        </div>
    </section>

    <!-- DURI Story -->
    <section class="py-16 px-8 max-w-6xl mx-auto">
        <div class="grid md:grid-cols-2 gap-20 items-center mb-24">

            <!-- Logo / Mascot -->
            <div class="flex items-center justify-center">
                <div class="relative">
                    <div class="absolute inset-0 bg-[#c5a059]/10 rounded-full blur-3xl"></div>
                    <img src="logo-clear-2026.png" alt="DURI - Living Local Logic Mascot" class="relative w-72 h-72 object-contain drop-shadow-2xl">
                </div>
            </div>

            <!-- Story text -->
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 bg-[#c5a059]/15 border border-[#c5a059]/30 rounded-full px-4 py-2 mb-2">
                    <span class="text-[#c5a059] text-xs font-bold tracking-widest uppercase">The Story of DURI</span>
                </div>
                <h2 class="text-4xl font-bold leading-tight">The shy guardian of the water.</h2>
                <p class="text-slate-400 font-light leading-relaxed text-lg">Long ago, in the quiet mountain streams of southern Korea, a tiny and mysterious salamander was discovered and given a name only in the early 2000s. For centuries, it lived unnoticed under cool rocks and fallen leaves, like a shy guardian of the water.</p>
                <p class="text-slate-400 font-light leading-relaxed">This little creature became a symbol of hidden stories, gentle survival, and the beauty of things you only find when you slow down and look closely. Duri carries this history with a big smile and a very curious heart.</p>
            </div>
        </div>

        <!-- Second part -->
        <div class="grid md:grid-cols-2 gap-20 items-center">
            <div class="space-y-6 order-2 md:order-1">
                <h2 class="text-4xl font-bold leading-tight">Today, Duri is no longer hiding.</h2>
                <p class="text-slate-400 font-light leading-relaxed text-lg">He is ready to explore. With wide eyes and an adventurous spirit, he travels through Korea to discover colorful streets, traditional culture, and delicious food.</p>
                <p class="text-slate-400 font-light leading-relaxed">From warm bowls of soup to sizzling street snacks, Duri believes every dish tells a story and every place has a secret worth tasting.</p>
            </div>

            <!-- Values -->
            <div class="order-1 md:order-2 space-y-4">
                <div class="glass rounded-xl p-6 flex items-start gap-4">
                    <span class="text-2xl">🌿</span>
                    <div>
                        <p class="font-bold mb-1">Slow Down & Look Closely</p>
                        <p class="text-slate-400 text-sm font-light">The best discoveries happen when you stop rushing and start noticing.</p>
                    </div>
                </div>
                <div class="glass rounded-xl p-6 flex items-start gap-4">
                    <span class="text-2xl">🍜</span>
                    <div>
                        <p class="font-bold mb-1">Every Dish Tells a Story</p>
                        <p class="text-slate-400 text-sm font-light">Food is never just food - it carries history, memory, and meaning.</p>
                    </div>
                </div>
                <div class="glass rounded-xl p-6 flex items-start gap-4">
                    <span class="text-2xl">🗺️</span>
                    <div>
                        <p class="font-bold mb-1">Every Place Has a Secret</p>
                        <p class="text-slate-400 text-sm font-light">Go beyond the tourist trail. The real Korea is waiting just around the corner.</p>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- Head Chef (moved from the homepage) -->
    <section id="chef" class="py-24 px-6 md:px-8 mb-16 scroll-mt-24 bg-[#03110d] border-y border-white/5">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-20 items-center">
            <div class="relative">
                <img src="chef-portrait.jpg" class="rounded shadow-2xl sepia-effect w-full aspect-[4/5] object-cover" alt="Chef Lee Tak">
                <div class="absolute -bottom-6 -right-6 glass p-6 rounded-lg hidden md:block text-center">
                    <p class="text-xs font-bold text-[#c5a059] uppercase tracking-widest mb-1">Head Chef</p>
                    <p class="text-2xl italic chef-name">Chef Lee Tak</p>
                </div>
            </div>
            <div class="space-y-8">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase">Meet Our Head Chef</p>
                <h2 class="text-4xl md:text-5xl leading-tight">From the military kitchen to the Korean table.</h2>
                <p class="text-slate-400 font-light text-xl leading-relaxed">Two years cooking for the Korean military. Then three restaurants of his own, built from the ground up. But the food that stayed with him was never from a restaurant - it was his mother's kitchen. Seasonal vegetables, kimchi, the kind of food that gets made when there's something worth celebrating.</p>
                <div class="space-y-6 text-sm text-slate-300">
                    <p><span class="text-[#c5a059] font-bold uppercase tracking-tighter mr-2">01.</span> <span class="font-bold">The Military Foundation:</span> Discipline, consistency, feeding people at scale.</p>
                    <p><span class="text-[#c5a059] font-bold uppercase tracking-tighter mr-2">02.</span> <span class="font-bold">The Restaurant Years:</span> Three self-run concepts, built from the ground up.</p>
                    <p><span class="text-[#c5a059] font-bold uppercase tracking-tighter mr-2">03.</span> <span class="font-bold">The Real Education:</span> Watching his mother cook - seasonally, traditionally, the way it's always been done.</p>
                </div>
                <!-- KPCEA: the logo shows automatically once kpcea-logo.png is uploaded to the repo root -->
                <div class="glass rounded-xl p-6 border border-[#c5a059]/30">
<?php if (file_exists(__DIR__ . '/kpcea-logo.png')): ?>
                    <div class="bg-white rounded-lg px-6 py-5 mb-5 flex justify-center">
                        <img src="kpcea-logo.png" alt="Korean Professional Culinary Education Association (KPCEA) logo" class="h-32 md:h-40 w-auto object-contain">
                    </div>
<?php endif; ?>
                    <p class="text-slate-300 leading-relaxed">Chef Lee Tak is President of the <span class="text-white font-semibold">Korean Professional Culinary Education Association (KPCEA)</span>.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-16 px-8 max-w-6xl mx-auto">
        <!-- Call to adventure -->
        <div class="glass rounded-2xl p-12 md:p-16 text-center border border-[#c5a059]/20">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Come Adventure With DURI</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">The best journeys begin<br>with curiosity.</h2>
            <p class="text-slate-400 font-light text-lg leading-relaxed max-w-2xl mx-auto mb-10">Follow Duri through Busan's culture and cuisine - one playful discovery at a time. Learn, taste, and explore with a guide who knows that the best journeys begin with curiosity and end with happy bellies.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="experiences.php" class="btn-gold px-10 py-4 rounded-full text-base font-bold text-center">Explore Our Experiences →</a>
                <a href="partners.php" class="glass px-10 py-4 rounded-full text-base font-bold text-center hover:bg-white/5 transition">Meet Our Partners</a>
            </div>
        </div>

        <!-- Company Details -->
        <div class="mt-16 grid md:grid-cols-2 gap-8">
            <div class="glass rounded-xl p-8">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Company Details</p>
                <div class="space-y-3 text-sm text-slate-400 font-light">
                    <div class="flex gap-3">
                        <span class="text-white font-semibold w-24 flex-shrink-0">Company</span>
                        <span>Living Local Logic</span>
                    </div>
                    <div class="flex gap-3">
                        <span class="text-white font-semibold w-24 flex-shrink-0">Location</span>
                        <span>Dong-gu, Busan, Republic of Korea</span>
                    </div>
                    <div class="flex gap-3">
                        <span class="text-white font-semibold w-24 flex-shrink-0">Address</span>
                        <span>19 Jwacheon-ro, Dong-gu, Busan</span>
                    </div>
                    <div class="flex gap-3">
                        <span class="text-white font-semibold w-24 flex-shrink-0">Email</span>
                        <a href="mailto:logic@livinglocallogic.com" class="hover:text-[#c5a059] transition">logic@livinglocallogic.com</a>
                    </div>
                    <div class="flex gap-3">
                        <span class="text-white font-semibold w-24 flex-shrink-0">Phone</span>
                        <a href="tel:+821028096254" class="hover:text-[#c5a059] transition">+82 010-2809-6254</a>
                    </div>
                </div>
            </div>
            <div class="glass rounded-xl p-8">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Find Us Online</p>
                <div class="space-y-3 text-sm">
                    <a href="https://www.instagram.com/livinglocallogic/" target="_blank" class="flex items-center gap-3 text-slate-400 hover:text-[#c5a059] transition">
                        <span>📸</span> @livinglocallogic on Instagram
                    </a>
                    <a href="https://www.youtube.com/@livinglocallogic" target="_blank" class="flex items-center gap-3 text-slate-400 hover:text-[#c5a059] transition">
                        <span>▶️</span> youtube.com/@livinglocallogic
                    </a>
                    <a href="https://www.facebook.com/profile.php?id=61589446165527" target="_blank" class="flex items-center gap-3 text-slate-400 hover:text-[#c5a059] transition">
                        <span>👍</span> Living Local Logic on Facebook
                    </a>
                    <a href="https://linktr.ee/Livinglocallogic" target="_blank" class="flex items-center gap-3 text-slate-400 hover:text-[#c5a059] transition">
                        <span>🌿</span> linktr.ee/Livinglocallogic
                    </a>
                    <a href="https://wa.me/message/SSK5Y64OZVAVA1" target="_blank" class="flex items-center gap-3 text-slate-400 hover:text-[#c5a059] transition">
                        <span>💬</span> WhatsApp
                    </a>
                    <a href="https://open.kakao.com/o/sCRXeymi" target="_blank" class="flex items-center gap-3 text-slate-400 hover:text-[#c5a059] transition">
                        <span>💛</span> KakaoTalk
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php include('footer.php'); ?>
