<?php
$pageTitle = 'Gijang Market King Crab Tour with Chef Lee Tak | Living Local Logic';
$pageDescription = 'A private morning seafood tour of Gijang Market, Busan, with Chef Lee Tak: pick a live king crab, walk the market while it steams, then eat it together. 2-6 guests, Haeundae hotel pickup, 97,000 KRW per person.';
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

    <!-- Hero photo: live king crab in a tank, Unsplash (free under the Unsplash License): https://unsplash.com/photos/NvrdZacw7e0 -->
    <section class="relative flex items-center justify-center text-center px-6 md:px-8 pt-12 pb-14 md:pt-16 md:pb-16 min-h-[70vh] md:min-h-[74vh] overflow-hidden">
        <img src="https://images.unsplash.com/photo-1746964245797-651bcfebc9bf?auto=format&fit=crop&w=1920&q=75"
             srcset="https://images.unsplash.com/photo-1746964245797-651bcfebc9bf?auto=format&fit=crop&w=828&q=70 828w,
                     https://images.unsplash.com/photo-1746964245797-651bcfebc9bf?auto=format&fit=crop&w=1280&q=75 1280w,
                     https://images.unsplash.com/photo-1746964245797-651bcfebc9bf?auto=format&fit=crop&w=1920&q=75 1920w,
                     https://images.unsplash.com/photo-1746964245797-651bcfebc9bf?auto=format&fit=crop&w=2560&q=75 2560w"
             sizes="100vw" alt="A live king crab in a seafood tank" fetchpriority="high"
             class="absolute inset-0 w-full h-full object-cover object-center z-0">
        <div class="absolute inset-0 z-0 bg-gradient-to-b from-[#041611]/80 via-[#041611]/60 to-[#041611]"></div>
        <div class="absolute inset-0 z-0 bg-[radial-gradient(ellipse_at_center,rgba(4,22,17,0.6)_0%,rgba(4,22,17,0)_70%)]"></div>
        <div class="relative z-10 max-w-3xl">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Gijang Market King Crab Tour · Busan</p>
            <h1 class="text-4xl md:text-7xl font-bold mb-6 leading-tight drop-shadow-lg">Pick it live.<br class="hidden md:block"> Eat it with a chef.</h1>
            <p class="text-slate-200 font-light text-lg leading-relaxed max-w-xl mx-auto mb-8 drop-shadow">A private morning with Chef Lee Tak at Busan's working seafood market. Choose your king crab at the tank, walk the stalls while it steams, then sit down and eat what you picked.</p>

            <div class="flex flex-wrap justify-center gap-3 mb-6">
                <span class="text-xs bg-black/40 backdrop-blur border border-white/15 rounded-full px-4 py-2 text-slate-100">🕙 09:50 – 14:30</span>
                <span class="text-xs bg-black/40 backdrop-blur border border-white/15 rounded-full px-4 py-2 text-slate-100">👥 2–6 guests, private</span>
                <span class="text-xs bg-black/40 backdrop-blur border border-white/15 rounded-full px-4 py-2 text-slate-100">🚐 Haeundae hotel pickup</span>
                <span class="text-xs bg-black/40 backdrop-blur border border-white/15 rounded-full px-4 py-2 text-slate-100">🗣️ In English</span>
            </div>

            <p class="text-slate-200 mb-8 drop-shadow"><span class="text-[#c5a059] font-bold text-2xl">₩97,000</span> <span class="text-sm">per person · food paid at market prices</span></p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#book" class="btn-gold px-10 py-4 rounded-full text-base font-bold text-center">Book Your Morning →</a>
                <a href="#day" class="bg-black/40 backdrop-blur border border-white/20 px-10 py-4 rounded-full text-base font-bold text-center hover:bg-black/60 transition">See the Day</a>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section id="how" class="py-12 md:py-16 px-6 md:px-8 max-w-6xl mx-auto scroll-mt-24">
        <div class="text-center mb-10">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">How It Works</p>
            <h2 class="text-4xl md:text-5xl font-bold">One crab. One market. One table.</h2>
        </div>

        <div class="grid md:grid-cols-5 gap-8 items-stretch">
            <div class="md:col-span-2 rounded-2xl overflow-hidden h-80 md:h-auto">
                <img src="chef-tak-market.jpg" alt="Chef Lee Tak buying from a vendor at a local market stall" loading="lazy" class="w-full h-full object-cover object-[50%_12%]">
            </div>
            <div class="md:col-span-3 grid sm:grid-cols-2 gap-4">
                <div class="glass rounded-2xl p-6">
                    <p class="text-3xl mb-3">🦀</p>
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">01</p>
                    <h3 class="text-xl font-bold mb-2">Pick your crab</h3>
                    <p class="text-slate-400 font-light text-sm leading-relaxed">Chosen live at the tank and weighed in front of you, basket weight deducted, with a photo of the scale. Then straight into the steamer.</p>
                </div>
                <div class="glass rounded-2xl p-6">
                    <p class="text-3xl mb-3">🏪</p>
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">02</p>
                    <h3 class="text-xl font-bold mb-2">Walk while it steams</h3>
                    <p class="text-slate-400 font-light text-sm leading-relaxed">Divers' stalls with sea squirt, sea cucumber and abalone, then seaweed, dried fish, jeotgal and street snacks. Taste as you go and pick extras for the table.</p>
                </div>
                <div class="glass rounded-2xl p-6">
                    <p class="text-3xl mb-3">🍽️</p>
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">03</p>
                    <h3 class="text-xl font-bold mb-2">Sit down and eat</h3>
                    <p class="text-slate-400 font-light text-sm leading-relaxed">Upstairs at the table, the chef cracks the first leg. Then crab-shell fried rice and soybean stew. About 90 minutes, no rush.</p>
                </div>
                <div class="glass rounded-2xl p-6">
                    <p class="text-3xl mb-3">🛍️</p>
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">04</p>
                    <h3 class="text-xl font-bold mb-2">Pack and shop</h3>
                    <p class="text-slate-400 font-light text-sm leading-relaxed">Leftover crab packed to take away, plus gim, miyeok and jeotgal for the trip home.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Meet your guide -->
    <section class="py-12 md:py-16 px-6 md:px-8 bg-[#03110d] border-y border-white/5">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 md:gap-20 items-center">
            <div class="relative max-w-md mx-auto md:max-w-none w-full">
                <img src="chef-portrait.jpg" class="rounded shadow-2xl sepia-effect w-full aspect-[4/5] object-cover" alt="Chef Lee Tak, your guide" loading="lazy">
                <div class="absolute -bottom-6 -right-6 glass p-6 rounded-lg hidden md:block text-center">
                    <p class="text-xs font-bold text-[#c5a059] uppercase tracking-widest mb-1">Your Guide</p>
                    <p class="text-2xl italic chef-name">Chef Lee Tak</p>
                </div>
            </div>
            <div class="space-y-6">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase">Meet Your Guide</p>
                <h2 class="text-4xl md:text-5xl leading-tight">Most guides know where to eat. A chef knows <span class="italic chef-name text-[#c5a059]">why.</span></h2>
                <p class="text-slate-400 font-light text-lg leading-relaxed">Chef Lee Tak spent two years cooking for the Korean military, then built three restaurants of his own. But the food that shaped him came from his mother's kitchen: seasonal, traditional, made the way it's always been made.</p>
                <p class="text-slate-400 font-light leading-relaxed">On the morning, he handles everything. He books the taxi and rides with you, walks you through today's market prices on the way, and calls ahead to time the steamer so your crab is ready when you sit down.</p>
                <div class="space-y-4 text-sm text-slate-300 pt-2">
                    <p><span class="text-[#c5a059] font-bold mr-2">01.</span> <span class="font-bold">How to choose:</span> what to look for at the tank.</p>
                    <p><span class="text-[#c5a059] font-bold mr-2">02.</span> <span class="font-bold">What to taste:</span> the stalls Busan locals actually use.</p>
                    <p><span class="text-[#c5a059] font-bold mr-2">03.</span> <span class="font-bold">How to eat it:</span> crab first, then fried rice in the shell.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- The day -->
    <section id="day" class="py-12 md:py-16 px-6 md:px-8 max-w-4xl mx-auto scroll-mt-24">
        <div class="text-center mb-10">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Your Morning, Step by Step</p>
            <h2 class="text-4xl md:text-5xl font-bold mb-4">From hotel lobby to crab table.</h2>
            <p class="text-slate-400 font-light max-w-xl mx-auto">About four and a half hours, door to door. Come hungry.</p>
        </div>

        <div class="space-y-6">
            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-[#c5a059] text-[#041611] flex items-center justify-center text-lg relative z-10">🚐</div>
                <div class="pt-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">09:50</p>
                    <h3 class="text-xl font-bold mb-1">Pickup at your Haeundae hotel</h3>
                    <p class="text-slate-400 font-light leading-relaxed">A 9-seat taxi with the chef on board. On the way: today's market prices, stall etiquette and what to expect.</p>
                </div>
            </div>

            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">📍</div>
                <div class="pt-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">10:40</p>
                    <h3 class="text-xl font-bold mb-1">Arrive at Gijang Market</h3>
                    <p class="text-slate-400 font-light leading-relaxed">A quick orientation: the market layout, today's price board, and where the toilets are.</p>
                </div>
            </div>

            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">🦀</div>
                <div class="glass rounded-2xl p-6 flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">10:50</p>
                    <h3 class="text-xl font-bold mb-1">Crab alley: choose your king crab</h3>
                    <p class="text-slate-400 font-light leading-relaxed">Picked live at the tank, weighed in front of you, and straight into the steamer.</p>
                </div>
            </div>

            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">🏪</div>
                <div class="pt-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">11:05</p>
                    <h3 class="text-xl font-bold mb-1">Market walk while it steams</h3>
                    <p class="text-slate-400 font-light leading-relaxed">Tastings and shopping for seafood and side dishes to bring to the table.</p>
                </div>
            </div>

            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">🍽️</div>
                <div class="glass rounded-2xl p-6 flex-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">11:45</p>
                    <h3 class="text-xl font-bold mb-1">Crab lunch upstairs</h3>
                    <p class="text-slate-400 font-light leading-relaxed">The chef cracks the first leg. Then crab-shell fried rice and soybean stew. About 90 minutes at the table.</p>
                </div>
            </div>

            <div class="relative flex gap-5 md:gap-8">
                <div class="stop-line"></div>
                <div class="flex-shrink-0 w-12 h-12 rounded-full glass border border-[#c5a059]/40 flex items-center justify-center text-lg relative z-10">🛍️</div>
                <div class="pt-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">13:20</p>
                    <h3 class="text-xl font-bold mb-1">Pack and shop</h3>
                    <p class="text-slate-400 font-light leading-relaxed">Leftovers packed, and a last stop for gim, miyeok and jeotgal to take home.</p>
                </div>
            </div>

            <div class="relative flex gap-5 md:gap-8">
                <div class="flex-shrink-0 w-12 h-12 rounded-full bg-[#c5a059] text-[#041611] flex items-center justify-center text-lg relative z-10">🏨</div>
                <div class="pt-1">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-1">About 14:20</p>
                    <h3 class="text-xl font-bold mb-1">Back at your hotel</h3>
                    <p class="text-slate-400 font-light leading-relaxed">Full, happy, with the afternoon free.</p>
                </div>
            </div>
        </div>

        <!-- Option B -->
        <div class="glass rounded-2xl p-8 md:p-10 mt-10 border border-[#c5a059]/20 md:flex gap-8 items-center">
            <p class="text-5xl mb-4 md:mb-0">🐟</p>
            <div>
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-2">Option B · Sashimi Morning</p>
                <h3 class="text-2xl font-bold mb-3">Prefer raw fish? Or can't eat shellfish?</h3>
                <p class="text-slate-400 font-light leading-relaxed mb-4">Same start, same market, no crab. Live fish is chosen at the underground fish centre and cut in front of you, then lunch upstairs: the sashimi, the stall seafood we bought, and a spicy hand-pulled noodle stew. It runs about 15–25 minutes ahead of the crab morning.</p>
                <p class="text-sm text-slate-300">Guests with a shellfish allergy go to this option automatically.</p>
            </div>
        </div>
    </section>

    <!-- Price -->
    <section id="price" class="py-12 md:py-16 px-6 md:px-8 bg-[#03110d] border-y border-white/5 scroll-mt-24">
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-10">
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">What It Costs</p>
                <h2 class="text-4xl md:text-5xl font-bold">One tour fee. Food at market prices.</h2>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="glass rounded-2xl p-8 md:p-10 border border-[#c5a059]/30">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Tour Fee</p>
                    <p class="mb-1"><span class="text-5xl font-bold text-[#c5a059]">₩97,000</span></p>
                    <p class="text-slate-400 text-sm mb-8">per person · 2–6 guests · private</p>
                    <ul class="space-y-3 text-sm text-slate-300">
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Chef Lee Tak as your private guide, in English</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Your crab ordered ahead and the steamer timed</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> 9-seat taxi booked, with the chef riding with you</li>
                        <li class="flex gap-3"><span class="text-[#c5a059]">✓</span> Pickup and return at your Haeundae hotel</li>
                    </ul>
                </div>

                <div class="glass rounded-2xl p-8 md:p-10">
                    <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Paid on the Day</p>
                    <ul class="space-y-5 text-sm text-slate-300">
                        <li>
                            <p class="font-bold text-white mb-1">🦀 All food, at market prices</p>
                            <p class="text-slate-400 font-light leading-relaxed">You pay the stalls and the restaurant directly. No mark-up. You see today's price board on arrival, and your crab is weighed in front of you.</p>
                        </li>
                        <li>
                            <p class="font-bold text-white mb-1">🚐 Taxi fare</p>
                            <p class="text-slate-400 font-light leading-relaxed">Shared by the group, paid on the day. The chef books the driver and confirms the day before.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Good to know -->
    <section class="py-12 md:py-16 px-6 md:px-8 max-w-5xl mx-auto">
        <div class="text-center mb-10">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Good to Know</p>
            <h2 class="text-4xl font-bold">Before you book</h2>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div class="glass rounded-2xl p-6">
                <h3 class="font-bold mb-2">📅 Book at least 3 days ahead</h3>
                <p class="text-slate-400 font-light text-sm leading-relaxed">Your crab is ordered in advance. For 24–31 December, book a week ahead.</p>
            </div>
            <div class="glass rounded-2xl p-6">
                <h3 class="font-bold mb-2">🚫 No Tuesday tours</h3>
                <p class="text-slate-400 font-light text-sm leading-relaxed">Gijang Market closes on the last Tuesday of the month, so we avoid Tuesdays.</p>
            </div>
            <div class="glass rounded-2xl p-6">
                <h3 class="font-bold mb-2">🌧️ Rain or cold?</h3>
                <p class="text-slate-400 font-light text-sm leading-relaxed">The tour runs. Lunch is indoors, on the second floor.</p>
            </div>
            <div class="glass rounded-2xl p-6">
                <h3 class="font-bold mb-2">🌶️ Allergies and spice</h3>
                <p class="text-slate-400 font-light text-sm leading-relaxed">Pork-free and seafood-led. Choose your spice level: 0, 1 or 2. A shellfish allergy means the sashimi option.</p>
            </div>
        </div>
    </section>

    <!-- Booking -->
    <section id="book" class="pb-12 md:pb-16 px-6 md:px-8 max-w-5xl mx-auto scroll-mt-24">
        <div class="glass rounded-2xl p-8 md:p-12 border border-[#c5a059]/30 grid md:grid-cols-2 gap-10 items-center">
            <div>
                <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Book Your Morning</p>
                <h2 class="text-3xl md:text-4xl font-bold mb-6 leading-tight">Message us with these six things.</h2>
                <ol class="space-y-3 text-sm text-slate-300">
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">1.</span> Your date (10:00 departure is standard)</li>
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">2.</span> Number of guests (2–6)</li>
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">3.</span> Your hotel name and address in Haeundae</li>
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">4.</span> Main course: A, king crab, or B, sashimi</li>
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">5.</span> Allergies and dietary needs</li>
                    <li class="flex gap-3"><span class="text-[#c5a059] font-bold">6.</span> Your WhatsApp number and the name to greet you by</li>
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
                <a href="mailto:logic@livinglocallogic.com?subject=Gijang%20Market%20King%20Crab%20Tour" class="block text-center text-sm text-slate-400 hover:text-[#c5a059] transition pt-2">or email logic@livinglocallogic.com</a>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="pb-12 md:pb-16 px-6 md:px-8 max-w-3xl mx-auto scroll-mt-24">
        <div class="text-center mb-8">
            <p class="text-[#c5a059] text-xs font-bold tracking-widest uppercase mb-4">Questions</p>
            <h2 class="text-4xl font-bold">FAQ</h2>
        </div>

        <div class="space-y-3">
            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    How much does it cost?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">The tour fee is ₩97,000 per person. Food is paid on the day, directly to the stalls and the restaurant at market prices, with no mark-up. The taxi fare is shared by the group.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    How long is the tour?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">About four and a half hours. The taxi picks you up at your Haeundae hotel at 09:50, and you're back around 14:20–14:30.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    Will other people join our group?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">No. Every tour is private, for 2 to 6 guests.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    I can't eat shellfish. Can I still come?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">Yes. Choose the sashimi morning: live fish chosen at the market and cut in front of you. Guests with a shellfish allergy go to this option automatically.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    How far ahead should I book?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">At least 3 days, because your crab is ordered in advance. For 24–31 December, a week ahead. We don't run tours on Tuesdays.</p>
            </details>

            <details class="faq-item glass rounded-xl px-6 py-5">
                <summary class="flex justify-between items-center gap-4 font-semibold">
                    What if it rains?
                    <span class="faq-icon text-[#c5a059] text-2xl leading-none">+</span>
                </summary>
                <p class="text-slate-400 font-light leading-relaxed mt-4">The tour runs in rain or cold. Lunch is indoors, on the second floor.</p>
            </details>

            <!-- Copy one <details> block above to add a new question. -->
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
        <a href="#book" class="btn-gold flex items-center justify-center py-4 rounded-full text-sm font-bold uppercase tracking-widest shadow-2xl">Book · ₩97,000 per person</a>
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
