<!-- Reusable Luxury Tent Details Modal -->
<div id="tentModal" class="fixed inset-0 z-[99999] hidden items-center justify-center p-3 sm:p-5 md:p-6" style="display: none;" aria-hidden="true">
    <!-- Dark Backdrop -->
    <div id="tentModalBackdrop" class="fixed inset-0 bg-[#0F172A]/75 backdrop-blur-[6px] opacity-0 transition-opacity duration-300"></div>
    
    <!-- Modal Card - Centered in Viewport, Max 88vh -->
    <div id="tentModalPanel" class="relative z-10 w-full max-w-5xl bg-white rounded-[24px] sm:rounded-[32px] shadow-[0_25px_80px_rgba(0,0,0,0.40)] overflow-hidden opacity-0 scale-[0.96] translate-y-2 transition-all duration-300 max-h-[88vh] flex flex-col">
        <button id="tentModalClose" type="button" aria-label="Close" class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-white/95 backdrop-blur border border-stone-200 shadow-sm flex items-center justify-center hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>
        <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_0.8fr] flex-1 min-h-0 overflow-hidden">
            <!-- Left: Gallery -->
            <div class="relative bg-stone-900 flex flex-col min-h-[260px] sm:min-h-[320px] lg:min-h-0 overflow-hidden">
                <div class="relative flex-1 overflow-hidden bg-stone-900 flex items-center justify-center min-h-[220px]">
                    <img id="tentModalImage" src="" alt="" class="w-full h-full object-cover transition-opacity duration-300">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent pointer-events-none"></div>
                    <!-- Nav arrows -->
                    <button id="tentModalPrev" type="button" aria-label="Previous image" class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/90 backdrop-blur border border-white/60 shadow-lg flex items-center justify-center hover:bg-white hover:scale-105 transition-all">
                        <span class="material-symbols-outlined text-stone-900 text-[20px]">chevron_left</span>
                    </button>
                    <button id="tentModalNext" type="button" aria-label="Next image" class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/90 backdrop-blur border border-white/60 shadow-lg flex items-center justify-center hover:bg-white hover:scale-105 transition-all">
                        <span class="material-symbols-outlined text-stone-900 text-[20px]">chevron_right</span>
                    </button>
                    <!-- Counter -->
                    <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full border border-white/15 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[14px]">image</span>
                        <span id="tentModalCounter">1 / 1</span>
                    </div>
                </div>
                <!-- Thumbnails -->
                <div class="bg-[#0F172A] p-2.5 sm:p-3 border-t border-white/10 shrink-0">
                    <div id="tentModalThumbs" class="flex gap-2 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth"></div>
                    <div id="tentModalDots" class="flex justify-center gap-1.5 mt-2"></div>
                </div>
            </div>
            
            <!-- Right: Details (Scrollable) -->
            <div class="p-5 sm:p-7 flex flex-col overflow-y-auto max-h-[88vh] bg-[#FFFBF5]">
                <div class="flex items-start justify-between gap-3 pr-8">
                    <div>
                        <span class="inline-flex items-center gap-1.5 bg-[#FFF7ED] border border-[#FED7AA] text-[#C2410C] text-[10px] sm:text-[11px] font-extrabold tracking-widest uppercase px-3 py-0.5 rounded-full">Sanctuary Suite</span>
                        <h3 id="tentModalTitle" class="font-display text-xl sm:text-2xl font-extrabold text-stone-900 leading-tight mt-2 sm:mt-3"></h3>
                        <p id="tentModalCapacity" class="text-xs font-bold text-stone-500 mt-1 flex items-center gap-1.5"></p>
                    </div>
                </div>
                <div class="mt-3 sm:mt-4 bg-white rounded-2xl border border-stone-200 p-3.5 sm:p-4 flex items-center justify-between gap-3 sm:gap-4">
                    <div class="min-w-0 flex-1">
                        <span class="block text-[10px] uppercase font-bold tracking-widest text-stone-400">Per Night From</span>
                        <div class="flex items-baseline gap-1.5 flex-wrap">
                            <span id="tentModalPrice" class="font-display text-xl sm:text-2xl font-black text-stone-900"></span>
                            <span class="text-xs text-stone-400">incl. taxes</span>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <span id="tentModalStatusBadge" class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] sm:text-[11px] font-bold px-3 py-1 rounded-full whitespace-nowrap shrink-0 shadow-2xs">
                            <span id="tentModalStatusDot" class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse shrink-0"></span>
                            <span id="tentModalStatusText" class="whitespace-nowrap">Available</span>
                        </span>
                        <p class="text-[10px] text-stone-400 mt-0.5 whitespace-nowrap">Free cancellation</p>
                    </div>
                </div>
                <p id="tentModalDesc" class="text-xs sm:text-sm text-stone-600 leading-relaxed mt-3 sm:mt-4"></p>
                <div class="mt-3 sm:mt-4">
                    <h4 class="text-[11px] font-extrabold tracking-widest uppercase text-stone-900 mb-2">Amenities &amp; Features</h4>
                    <div id="tentModalAmenities" class="flex flex-wrap gap-1.5"></div>
                    <ul class="mt-3 space-y-1.5 text-xs text-stone-600">
                        <li class="flex gap-2"><span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span> Hardwood deck &amp; private veranda with savanna view</li>
                        <li class="flex gap-2"><span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span> King / twin luxury bedding, daily housekeeping</li>
                        <li class="flex gap-2"><span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span> Starlit wilderness dining &amp; guided safari access</li>
                    </ul>
                </div>
                <div class="flex gap-2.5 mt-4 sm:mt-6 pt-4 border-t border-stone-200 mt-auto">
                    <a id="tentModalBook" href="<?= url('/search') ?>" class="flex-1 inline-flex items-center justify-center gap-2 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-full shadow-md shadow-orange-500/20 hover:shadow-lg transition-all">
                        <span id="tentModalBookText">Book This Suite</span> <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                    <button id="tentModalClose2" type="button" class="px-5 py-3 rounded-full bg-white border border-stone-200 text-stone-700 font-bold text-xs sm:text-sm hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Tent Details Modal - shared robust controller
(function(){
    var modal = document.getElementById('tentModal');
    var backdrop = document.getElementById('tentModalBackdrop');
    var panel = document.getElementById('tentModalPanel');
    var imgEl = document.getElementById('tentModalImage');
    var counterEl = document.getElementById('tentModalCounter');
    var thumbsEl = document.getElementById('tentModalThumbs');
    var dotsEl = document.getElementById('tentModalDots');
    var titleEl = document.getElementById('tentModalTitle');
    var capEl = document.getElementById('tentModalCapacity');
    var priceEl = document.getElementById('tentModalPrice');
    var descEl = document.getElementById('tentModalDesc');
    var amenEl = document.getElementById('tentModalAmenities');
    var statusTextEl = document.getElementById('tentModalStatusText');
    var bookBtn = document.getElementById('tentModalBook');
    var bookBtnText = document.getElementById('tentModalBookText');
    var prevBtn = document.getElementById('tentModalPrev');
    var nextBtn = document.getElementById('tentModalNext');
    var closeBtn = document.getElementById('tentModalClose');
    var closeBtn2 = document.getElementById('tentModalClose2');

    if (!modal || !panel) { return; }

    var currentImages = [];
    var currentIndex = 0;
    var startX = 0;

    function renderThumbs(){
        if (!thumbsEl || !dotsEl) return;
        thumbsEl.innerHTML = '';
        dotsEl.innerHTML = '';
        currentImages.forEach(function(src, idx){
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'relative flex-shrink-0 w-16 h-12 rounded-xl overflow-hidden border-2 snap-start transition-all ' + (idx===currentIndex ? 'border-[#F68A1E] ring-2 ring-[#F68A1E]/30' : 'border-white/20 hover:border-white/50');
            var imgThumb = document.createElement('img');
            imgThumb.src = src;
            imgThumb.alt = '';
            imgThumb.className = 'w-full h-full object-cover';
            imgThumb.onerror = function(){ this.src = '<?= url('/assets/images/Tent/279124493.jpg') ?>'; };
            b.appendChild(imgThumb);
            b.addEventListener('click', function(e){ e.stopPropagation(); goTo(idx); });
            thumbsEl.appendChild(b);

            var dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'w-1.5 h-1.5 rounded-full transition-all ' + (idx===currentIndex ? 'bg-[#F68A1E] w-6' : 'bg-white/40 hover:bg-white/70');
            dot.addEventListener('click', function(e){ e.stopPropagation(); goTo(idx); });
            dotsEl.appendChild(dot);
        });
        var single = currentImages.length <= 1;
        if (prevBtn) prevBtn.style.display = single ? 'none' : '';
        if (nextBtn) nextBtn.style.display = single ? 'none' : '';
        if (thumbsEl.parentElement) thumbsEl.parentElement.style.display = single ? 'none' : '';
        if (dotsEl) dotsEl.style.display = single ? 'none' : 'flex';
    }

    function updateImage(){
        if (!currentImages.length || !imgEl) return;
        imgEl.onerror = function(){
            this.src = '<?= url('/assets/images/Tent/279124493.jpg') ?>';
        };
        imgEl.style.opacity = '0';
        setTimeout(function(){
            imgEl.src = currentImages[currentIndex];
            if (titleEl) imgEl.alt = titleEl.textContent;
            imgEl.style.opacity = '1';
        }, 80);
        if (counterEl) counterEl.textContent = (currentIndex+1) + ' / ' + currentImages.length;
        if (thumbsEl) Array.from(thumbsEl.children).forEach(function(el, i){
            el.className = 'relative flex-shrink-0 w-16 h-12 rounded-xl overflow-hidden border-2 snap-start transition-all ' + (i===currentIndex ? 'border-[#F68A1E] ring-2 ring-[#F68A1E]/30' : 'border-white/20 hover:border-white/50');
        });
        if (dotsEl) Array.from(dotsEl.children).forEach(function(el, i){
            el.className = 'w-1.5 h-1.5 rounded-full transition-all ' + (i===currentIndex ? 'bg-[#F68A1E] w-6' : 'bg-white/40 hover:bg-white/70');
        });
        var activeThumb = thumbsEl ? thumbsEl.children[currentIndex] : null;
        if (activeThumb) activeThumb.scrollIntoView({behavior:'smooth', block:'nearest', inline:'center'});
    }

    function goTo(idx){
        var n = currentImages.length;
        if (n === 0) return;
        currentIndex = (idx % n + n) % n;
        renderThumbs();
        updateImage();
    }

    // Ensure modal is directly attached to body to prevent containing block / transform clipping
    if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    function next(){ goTo(currentIndex+1); }
    function prev(){ goTo(currentIndex-1); }

    function openModal(data){
        if (!data || !modal || !panel) return;

        currentImages = (data.images && data.images.length) ? data.images : ['<?= url('/assets/images/Tent/279124493.jpg') ?>'];
        currentIndex = 0;
        if (titleEl) titleEl.textContent = data.name || '';
        if (capEl) capEl.innerHTML = '<span class="material-symbols-outlined text-[15px] text-stone-400">group</span> Sleeps ' + (data.capacity || 2) + ' Guests &middot; ' + (data.has_ac ? 'AC' : 'Natural Ventilation') + (data.has_private_pool ? ' &middot; Private Plunge Pool' : '');
        if (priceEl) priceEl.textContent = data.price || '';
        if (descEl) descEl.textContent = data.description || '';
        
        if (statusTextEl) {
            var statusBadge = document.getElementById('tentModalStatusBadge');
            var statusDot = document.getElementById('tentModalStatusDot');
            if (data.available_tents !== undefined && Number(data.available_tents) <= 0) {
                statusTextEl.textContent = 'Sold Out';
                if (statusBadge) {
                    statusBadge.className = 'inline-flex items-center gap-1.5 bg-rose-50 border border-rose-200 text-rose-700 text-[10px] sm:text-[11px] font-bold px-3 py-1 rounded-full whitespace-nowrap shrink-0 shadow-2xs';
                }
                if (statusDot) {
                    statusDot.className = 'w-1.5 h-1.5 bg-rose-500 rounded-full shrink-0';
                }
            } else if (data.available_tents !== undefined) {
                var count = Number(data.available_tents);
                statusTextEl.textContent = count > 0 ? (count + ' Available') : 'Available';
                if (statusBadge) {
                    statusBadge.className = 'inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] sm:text-[11px] font-bold px-3 py-1 rounded-full whitespace-nowrap shrink-0 shadow-2xs';
                }
                if (statusDot) {
                    statusDot.className = 'w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse shrink-0';
                }
            } else {
                statusTextEl.textContent = 'Available';
                if (statusBadge) {
                    statusBadge.className = 'inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] sm:text-[11px] font-bold px-3 py-1 rounded-full whitespace-nowrap shrink-0 shadow-2xs';
                }
                if (statusDot) {
                    statusDot.className = 'w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse shrink-0';
                }
            }
        }

        if (bookBtn) {
            if (data.bookUrl) {
                bookBtn.href = data.bookUrl;
            } else {
                bookBtn.href = "<?= url('/search') ?>?guests=" + encodeURIComponent(data.capacity || 2);
            }
            if (bookBtnText) {
                bookBtnText.textContent = data.btnText || 'Book This Suite';
            }
        }

        if (amenEl){
            var am = [];
            if (data.has_ac) am.push('<span class="inline-flex items-center gap-1.5 bg-sky-50 border border-sky-200 text-sky-700 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">ac_unit</span> Air Conditioning</span>');
            else am.push('<span class="inline-flex items-center gap-1.5 bg-stone-50 border border-stone-200 text-stone-600 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">air</span> Natural Ventilation</span>');
            if (data.has_private_bath) am.push('<span class="inline-flex items-center gap-1.5 bg-orange-50 border border-orange-200 text-orange-700 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">bathtub</span> Private En-suite Bath</span>');
            if (data.has_private_pool) am.push('<span class="inline-flex items-center gap-1.5 bg-cyan-50 border border-cyan-200 text-cyan-700 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">pool</span> Private Plunge Pool</span>');
            am.push('<span class="inline-flex items-center gap-1.5 bg-stone-900 text-white text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">king_bed</span> ' + (data.capacity||2) + ' Guests</span>');
            am.push('<span class="inline-flex items-center gap-1.5 bg-white border border-stone-200 text-stone-700 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">deck</span> Hardwood Deck</span>');
            am.push('<span class="inline-flex items-center gap-1.5 bg-white border border-stone-200 text-stone-700 text-xs font-bold px-3 py-1 rounded-full"><span class="material-symbols-outlined text-[15px]">balcony</span> Private Veranda</span>');
            amenEl.innerHTML = am.join('');
        }

        renderThumbs();
        updateImage();
        
        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
        
        requestAnimationFrame(function(){
            if (backdrop) backdrop.classList.remove('opacity-0');
            if (panel) panel.classList.remove('opacity-0','scale-[0.96]','translate-y-2');
        });
        modal.setAttribute('aria-hidden','false');
    }
    window.openTentModal = openModal;

    function closeModal(){
        if (backdrop) backdrop.classList.add('opacity-0');
        if (panel) panel.classList.add('opacity-0','scale-[0.96]','translate-y-2');
        setTimeout(function(){
            if (modal) {
                modal.classList.add('hidden');
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden','true');
            }
            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
        }, 250);
    }
    window.closeTentModal = closeModal;

    // Delegated click handler for .tent-card and .tent-details-btn
    document.addEventListener('click', function(e){
        var detailsBtn = e.target.closest('.tent-details-btn');
        var card = e.target.closest('.tent-card');
        
        if (detailsBtn) {
            var targetCard = detailsBtn.closest('.tent-card') || card;
            if (targetCard) {
                var rawBtn = targetCard.getAttribute('data-tent');
                if (rawBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    try { openModal(JSON.parse(rawBtn)); } catch(err){ console.error('tent JSON parse error', err); }
                    return;
                }
            }
        }

        if (card) {
            // If clicked on an explicit anchor (e.g. direct Book button) or input, don't hijack unless it's the card body
            if (e.target.closest('a') || e.target.closest('input')) return;
            var rawCard = card.getAttribute('data-tent');
            if (!rawCard) return;
            e.preventDefault();
            try {
                var data = JSON.parse(rawCard);
                openModal(data);
            } catch(err){ console.error('tent JSON parse error', err); }
        }
    });

    if (prevBtn) prevBtn.addEventListener('click', function(e){ e.stopPropagation(); prev(); });
    if (nextBtn) nextBtn.addEventListener('click', function(e){ e.stopPropagation(); next(); });
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (closeBtn2) closeBtn2.addEventListener('click', closeModal);
    if (backdrop) backdrop.addEventListener('click', closeModal);
    modal.addEventListener('click', function(e){ if (e.target === modal) closeModal(); });
    
    document.addEventListener('keydown', function(e){
        if (modal.classList.contains('hidden') || modal.style.display === 'none') return;
        if (e.key === 'Escape') closeModal();
        if (e.key === 'ArrowRight') next();
        if (e.key === 'ArrowLeft') prev();
    });

    if (imgEl){
        imgEl.addEventListener('click', function(e){ e.stopPropagation(); next(); });
        imgEl.addEventListener('touchstart', function(e){ startX = e.touches[0].clientX; }, {passive:true});
        imgEl.addEventListener('touchend', function(e){
            var dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) { if (dx < 0) next(); else prev(); }
        }, {passive:true});
    }
})();
</script>
