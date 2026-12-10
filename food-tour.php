<?php
$pageTitle = 'Food Tour with Chef Lee Tak | Living Local Logic';
$pageDescription = 'A full-day Korean food tour with Chef Lee Tak: local markets, a chef-picked restaurant, a hidden local spot and a bamboo forest. Up to 8 guests, hotel pickup and drop-off.';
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

    <!-- Hero -->
    <!-- Hero photo: Busan street food stalls, Unsplash (free under the Unsplash License): https://unsplash.com/photos/WU4QUzfD22k -->
    <section class="relative flex items-center justify-center text-center px-6 md:px-8 pt-12 pb-14 md:pt-16 md:pb-16 min-h-[68vh] md:min-h-[72vh] overflow-hidden">
        <img src="https://images.unsplash.com/photo-1748838316813-ca91d01294d8?auto=format&fit=crop&w=1920&q=75"
             srcset="https://images.unsplash.com/photo-1748838316813-ca91d01294d8?auto=format&fit=crop&w=828&q=70 828w,
                     https://images.unsplash.com/photo-1748838316813-ca91d01294d8?auto=format&fit=crop&w=1280&q=75 1280w,
                     https://images.unsplash.com/photo-1748838316813-ca91d01294d8?auto=format&fit=crop&w=1920&q=75 1920w,
                     https://images.unsplash.com/photo-1748838316813-ca91d01294d8?auto=format&fit=crop&w=2560&q=75 2560w"
             sizes="100vw" alt="Street food stalls in Busan, South Korea" fetchpriority="high"
             class="absolute inset-0 w-full h-full object-cover object-[35%_50%] z-0">
        <div class="absolute inset-0 z-0 bg-gradient-to-b from-[#041611]/80 via-[#041611]/55 to-[#041611]"></div>
        <div class="absolute inset-0 z-0 bg-[radial-gradient(ellipse_at_center,rgba(4,22,17,0.55)_0%,rgba(4,22,17,0)_70%)]"></div>
        <div class="relative z-10 max-w-3xl">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Full-Day Food Tour</p>
            <h1 class="text-4xl md:text-7xl font-bold mb-6 leading-tight drop-shadow-lg">Eat Korea the way<br class="hidden md:block"> a chef does.</h1>
            <p class="text-slate-200 font-light text-lg leading-relaxed max-w-xl mx-auto mb-10 drop-shadow">One day with Chef Lee Tak: local markets, a restaurant he chose himself, a spot that isn't on any map, and a bamboo forest to walk it all off.</p>

            <div class="flex flex-wrap justify-center gap-3 mb-10">
                <span class="text-xs bg-black/40 backdrop-blur border border-white/15 rounded-full px-4 py-2 text-slate-100">🕙 10:00 – 17:00</span>
                <span class="text-xs bg-black/40 backdrop-blur border border-white/15 rounded-full px-4 py-2 text-slate-100">👥 Up to 8 guests</span>
                <span class="text-xs bg-black/40 backdrop-blur border border-white/15 rounded-full px-4 py-2 text-slate-100">🚐 Hotel pickup &amp; drop-off</span>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#book" class="btn-gold px-10 py-4 rounded-full text-base font-bold text-center">Book Your Day →</a>
                <a href="#day" class="bg-black/40 backdrop-blur border border-white/20 px-10 py-4 rounded-full text-base font-bold text-center hover:bg-black/60 transition">See the Day</a>
            </div>
        </div>
    </section>

    <!-- Meet your guide -->
    <section class="py-12 md:py-16 px-6 md:px-8 bg-[#03110d] border-y border-white/5">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 md:gap-20 items-center">
            <div class="relative max-w-md mx-auto md:max-w-none w-full">
                <img src="chef-portrait.jpg" class="rounded shadow-2xl sepia-effect w-full aspect-[4/5] object-cover" alt="Chef Lee Tak, your food tour guide">
                <div class="absolute -bottom-6 -right-6 glass p-6 rounded-lg hidden md:block text-center">
                    <p class="text-xs font-bold text-[#c5a059] uppercase tracking-widest mb-1">Your Guide</p>
                    <p class="text-2xl italic chef-name">Chef Lee Tak</p>
                </div>
            </div>
            <div class="space-y-6">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase">Meet Your Guide</p>
                <h2 class="text-4xl md:text-5xl leading-tight">Most guides know where to eat. A chef knows <span class="italic chef-name text-[#c5a059]">why.</span></h2>
                <p class="text-slate-400 font-light text-lg leading-relaxed">Chef Lee Tak spent two years cooking for the Korean military, then built three restaurants of his own. But the food that shaped him came from his mother's kitchen: seasonal, traditional, made the way it's always been made.</p>
                <p class="text-slate-400 font-light leading-relaxed">On this tour he does what he does on his own days off. He walks the market and checks what's in season, sits down where the food is honest, and takes you to the places locals keep to themselves.</p>
                <div class="space-y-4 text-sm text-slate-300 pt-2">
                    <p><span class="text-[#c5a059] font-bold mr-2">01.</span> <span class="font-bold">What to order:</span> and what the menu doesn't tell you.</p>
                    <p><span class="text-[#c5a059] font-bold mr-2">02.</span> <span class="font-bold">What's in season:</span> read through a chef's eyes at the market.</p>
                    <p><span class="text-[#c5a059] font-bold mr-2">03.</span> <span class="font-bold">The story on the plate:</span> where each dish comes from and why it matters.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- The day -->
    <section id="day" class="py-12 md:py-16 px-6 md:px-8 max-w-4xl mx-auto scroll-mt-24">
        <div class="text-center mb-10">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Your Day, Stop by Stop</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-4">From hotel lobby to bamboo forest.</h2>
            <p class="text-slate-400 font-light max-w-xl mx-auto">Four stops, seven hours, and no tourist traps. Wear comfortable shoes and arrive hungry.</p>
        </div>

        <div class="space-y-6">

            <!-- Pickup -->
            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-[#c5a059] text-[#041611] flex items-center justify-center text-lg relative z-10">🚐</div>
                <div class="pt-2 pb-4">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">10:00</p>
                    <h3 class="text-xl font-bold mb-1">Pickup at your hotel</h3>
                    <p class="text-slate-400 font-light leading-relaxed">No maps, no subway transfers. We come to you.</p>
                </div>
            </div>

            <!-- Market -->
            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">🏪</div>
                <div class="glass rounded-2xl overflow-hidden flex-1 md:flex">
                    <div class="h-72 sm:h-96 md:h-auto md:w-2/5 md:min-h-[340px] flex-shrink-0">
                        <img src="chef-tak-market.jpg" alt="Chef Lee Tak buying from a vendor at a local market stall" loading="lazy" class="w-full h-full object-cover object-[50%_12%]">
                    </div>
                    <div class="p-6 md:p-8 flex flex-col justify-center">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-2">Stop 1 · Morning</p>
                    <h3 class="text-2xl font-bold mb-3">The local market</h3>
                    <p class="text-slate-400 font-light leading-relaxed mb-5">Walk the stalls with a chef beside you. Meet the vendors, see what's in season, learn how locals choose their ingredients, and taste as you go.</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">🥬 Seasonal produce</span>
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">🍢 Tastings</span>
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">🗣️ Meet the vendors</span>
                    </div>
                    </div>
                </div>
            </div>

            <!-- Restaurant -->
            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">🍲</div>
                <div class="glass rounded-2xl p-6 md:p-8 flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-2">Stop 2 · Midday</p>
                    <h3 class="text-2xl font-bold mb-3">The chef's restaurant pick</h3>
                    <p class="text-slate-400 font-light leading-relaxed mb-5">Not the one with the longest queue on social media. This is a restaurant Chef Lee Tak picked himself, and he'll tell you what to order and why it's made the way it is.</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">👨‍🍳 Chef-selected</span>
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">🥢 Local favourite</span>
                    </div>
                </div>
            </div>

            <!-- Hidden spot -->
            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">🗝️</div>
                <div class="glass rounded-2xl p-6 md:p-8 flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-2">Stop 3 · Afternoon</p>
                    <h3 class="text-2xl font-bold mb-3">The hidden spot</h3>
                    <p class="text-slate-400 font-light leading-relaxed mb-5">We're not putting this one on the internet. It's a local place you won't find in a guidebook. Duri found it first, and he's very good at keeping secrets.</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">🤫 Locals only</span>
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">🦎 Duri approved</span>
                    </div>
                </div>
            </div>

            <!-- Bamboo forest -->
            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">🎋</div>
                <div class="glass rounded-2xl p-6 md:p-8 flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-2">Stop 4 · Late Afternoon</p>
                    <h3 class="text-2xl font-bold mb-3">The bamboo forest</h3>
                    <p class="text-slate-400 font-light leading-relaxed mb-5">The one stop with nothing to eat, and the one you'll be grateful for. Tall bamboo, quiet paths and fresh air: a slow walk to end a full day.</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">🌿 Nature walk</span>
                        <span class="text-xs bg-white/5 border border-white/10 rounded-full px-3 py-1 text-slate-400">📸 Photo stop</span>
                    </div>
                </div>
            </div>

            <!-- Drop-off -->
            <div class="relative flex gap-5 md:gap-8">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-[#c5a059] text-[#041611] flex items-center justify-center text-lg relative z-10">🏨</div>
                <div class="pt-2">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">17:00</p>
                    <h3 class="text-xl font-bold mb-1">Back at your hotel</h3>
                    <p class="text-slate-400 font-light leading-relaxed">Full, happy, and in time for dinner. Not that you'll need it.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- Tour at a glance + booking -->
    <section id="book" class="py-12 md:py-16 px-6 md:px-8 bg-[#03110d] border-y border-white/5 scroll-mt-24">
        <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-8">

            <!-- At a glance -->
            <div class="glass rounded-2xl p-8 md:p-10">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-6">Tour at a Glance</p>
                <div class="space-y-5 text-sm">
                    <div class="flex justify-between gap-4 border-b border-white/5 pb-4">
                        <span class="text-slate-400">Duration</span>
                        <span class="font-semibold text-right">Full day, 10:00 – 17:00</span>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-white/5 pb-4">
                        <span class="text-slate-400">Group size</span>
                        <span class="font-semibold text-right">Up to 8 guests</span>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-white/5 pb-4">
                        <span class="text-slate-400">Transport</span>
                        <span class="font-semibold text-right">Hotel pickup &amp; drop-off</span>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-white/5 pb-4">
                        <span class="text-slate-400">Your guide</span>
                        <span class="font-semibold text-right">Chef Lee Tak</span>
                    </div>
                    <!-- TODO: replace with the real price once confirmed with the client -->
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-400">Price</span>
                        <span class="font-semibold text-right text-[#c5a059]">Message us for current price</span>
                    </div>
                </div>
            </div>

            <!-- Book -->
            <div class="glass rounded-2xl p-8 md:p-10 border border-[#c5a059]/20 flex flex-col">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Book Your Day</p>
                <h2 class="text-3xl font-bold mb-4 leading-tight">Pick a date. We'll handle the rest.</h2>
                <p class="text-slate-400 font-light leading-relaxed mb-8">Send us your preferred date, group size and hotel. We'll confirm availability and get back to you quickly.</p>
                <div class="mt-auto space-y-3">
                    <a href="https://wa.me/message/SSK5Y64OZVAVA1" target="_blank" rel="noopener" class="btn-gold flex items-center justify-center gap-3 py-4 rounded-full text-base font-bold">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Book on WhatsApp
                    </a>
                    <a href="https://open.kakao.com/o/sCRXeymi" target="_blank" rel="noopener" class="glass flex items-center justify-center gap-3 py-4 rounded-full text-base font-bold hover:bg-white/5 hover:border-[#c5a059]/50 transition">
                        <svg class="h-5 w-5 text-[#c5a059]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3C6.477 3 2 6.477 2 10.5c0 2.621 1.607 4.926 4.01 6.265l-.96 3.584 4.186-2.783C10.07 17.848 11.02 18 12 18c5.523 0 10-3.477 10-7.5S17.523 3 12 3z"/></svg>
                        Book on KakaoTalk
                    </a>
                    <a href="mailto:logic@livinglocallogic.com?subject=Food%20Tour%20with%20Chef%20Lee%20Tak" class="block text-center text-sm text-slate-400 hover:text-[#c5a059] transition pt-2">or email logic@livinglocallogic.com</a>
                </div>
            </div>

        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="py-12 md:py-16 px-6 md:px-8 max-w-3xl mx-auto scroll-mt-24">
        <div class="text-center mb-8">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Good to Know</p>
            <h2 class="text-4xl font-bold">Questions</h2>
        </div>

        <div class="space-y-3">
            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    What time does the tour start and finish?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">We pick you up at your hotel at 10:00 and drop you back around 17:00.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    How many people can join?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">Up to 8 guests per tour, so everyone gets time with the chef.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    Do you pick up from my hotel?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">Yes. Pickup and drop-off at your hotel are part of the tour.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    How do I book?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">Message us on <a href="https://wa.me/message/SSK5Y64OZVAVA1" target="_blank" rel="noopener" class="text-[#c5a059] hover:underline">WhatsApp</a> or <a href="https://open.kakao.com/o/sCRXeymi" target="_blank" rel="noopener" class="text-[#c5a059] hover:underline">KakaoTalk</a> with your date, group size and hotel, and we'll confirm availability.</p>
            </details>

            <!-- TODO: more FAQs (price, what's included, dietary needs, cancellation, language) once confirmed with the client.
                 Copy one <details> block above to add a new question. -->
        </div>

        <p class="text-center text-slate-500 text-sm mt-6">Have another question? <a href="https://wa.me/message/SSK5Y64OZVAVA1" target="_blank" rel="noopener" class="text-[#c5a059] hover:underline">Just ask us.</a></p>
    </section>

    <!-- Cross-link to the 3-day program -->
    <section class="pb-16 px-6 md:px-8 max-w-5xl mx-auto">
        <div class="glass rounded-2xl p-10 md:p-12 text-center border border-[#c5a059]/20">
            <p class="text-3xl mb-3">🦎</p>
            <h3 class="text-2xl md:text-3xl font-bold mb-3">Want to cook it, not just eat it?</h3>
            <p class="text-slate-400 font-light mb-8 max-w-xl mx-auto">Chef Lee Tak also runs a hands-on 3-day Korean culinary program for serious cooks.</p>
            <a href="index.php" class="glass inline-block px-10 py-4 rounded-full text-base font-bold hover:bg-white/5 hover:border-[#c5a059]/50 transition">Explore the Program →</a>
        </div>
    </section>

    <!-- Mobile sticky booking bar -->
    <div id="mobile-book-bar" class="md:hidden fixed bottom-0 inset-x-0 z-40 px-4 pb-4 pt-3 bg-gradient-to-t from-[#041611] via-[#041611]/95 to-transparent">
        <a href="#book" class="btn-gold flex items-center justify-center py-4 rounded-full text-sm font-bold uppercase tracking-widest shadow-2xl">Book Your Food Tour</a>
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
