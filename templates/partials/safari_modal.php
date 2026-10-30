<!-- Reusable Luxury Safari Package Details Modal -->
<div id="safariModal" class="fixed inset-0 z-[99999] hidden items-center justify-center p-3 sm:p-5 md:p-6" style="display: none;" aria-hidden="true">
    <!-- Dark Backdrop -->
    <div id="safariModalBackdrop" class="fixed inset-0 bg-[#0F172A]/75 backdrop-blur-[6px] opacity-0 transition-opacity duration-300"></div>
    
    <!-- Modal Card - Centered in Viewport, Max 88vh -->
    <div id="safariModalPanel" class="relative z-10 w-full max-w-5xl bg-white rounded-[24px] sm:rounded-[32px] shadow-[0_25px_80px_rgba(0,0,0,0.40)] overflow-hidden opacity-0 scale-[0.96] translate-y-2 transition-all duration-300 max-h-[88vh] flex flex-col">
        
        <!-- Close Button -->
        <button id="safariModalClose" type="button" aria-label="Close" class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-white/95 backdrop-blur border border-stone-200 shadow-sm flex items-center justify-center hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors cursor-pointer">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>

        <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_0.8fr] flex-1 min-h-0 overflow-hidden">
            
            <!-- Left: Gallery -->
            <div class="relative bg-stone-900 flex flex-col min-h-[260px] sm:min-h-[320px] lg:min-h-0 overflow-hidden">
                <div class="relative flex-1 overflow-hidden bg-stone-900 flex items-center justify-center min-h-[220px]">
                    <img id="safariModalImage" src="" alt="" class="w-full h-full object-cover transition-opacity duration-300">
                    <div id="safariModalPlaceholder" class="w-full h-full hidden bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-6xl">
                        🐆
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent pointer-events-none"></div>
                    
                    <!-- Nav arrows -->
                    <button id="safariModalPrev" type="button" aria-label="Previous image" class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/90 backdrop-blur border border-white/60 shadow-lg flex items-center justify-center hover:bg-white hover:scale-105 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-stone-900 text-[20px]">chevron_left</span>
                    </button>
                    <button id="safariModalNext" type="button" aria-label="Next image" class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/90 backdrop-blur border border-white/60 shadow-lg flex items-center justify-center hover:bg-white hover:scale-105 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-stone-900 text-[20px]">chevron_right</span>
                    </button>
                    
                    <!-- Counter -->
                    <div id="safariModalCounterContainer" class="absolute top-4 left-4 bg-black/60 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full border border-white/15 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[14px]">image</span>
                        <span id="safariModalCounter">1 / 1</span>
                    </div>
                </div>

                <!-- Thumbnails -->
                <div id="safariModalThumbsContainer" class="bg-[#0F172A] p-2.5 sm:p-3 border-t border-white/10 shrink-0">
                    <div id="safariModalThumbs" class="flex gap-2 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth"></div>
                </div>
            </div>
            
            <!-- Right: Details (Scrollable) -->
            <div class="p-5 sm:p-7 flex flex-col overflow-y-auto max-h-[88vh] bg-[#FFFBF5]">
                
                <div class="flex items-start justify-between gap-3 pr-8">
                    <div>
                        <span class="inline-flex items-center gap-1.5 bg-[#FFF7ED] border border-[#FED7AA] text-[#C2410C] text-[10px] sm:text-[11px] font-extrabold tracking-widest uppercase px-3 py-0.5 rounded-full">
                            Sanctuary Expedition
                        </span>
                        <h3 id="safariModalTitle" class="font-display text-xl sm:text-2xl font-extrabold text-stone-900 leading-tight mt-2 sm:mt-3"></h3>
                        <p id="safariModalCapacity" class="text-xs font-bold text-stone-500 mt-1 flex items-center gap-1.5"></p>
                    </div>
                </div>

                <!-- Price Box -->
                <div class="mt-3 sm:mt-4 bg-white rounded-2xl border border-stone-200 p-3.5 sm:p-4 flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] uppercase font-bold tracking-widest text-stone-400">Rate Per Guest</span>
                        <span id="safariModalPrice" class="font-display text-xl sm:text-2xl font-black text-stone-900"></span>
                        <span class="text-xs text-stone-400">incl. taxes</span>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center gap-1 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] sm:text-[11px] font-bold px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                            <span>Guided 4x4 Tour</span>
                        </span>
                        <p class="text-[10px] text-stone-400 mt-0.5">Permits &amp; Tracker included</p>
                    </div>
                </div>

                <!-- Booking Configuration (shown only inside the booking flow) -->
                <div id="safariModalBooking" class="hidden mt-3 sm:mt-4 bg-white rounded-2xl border border-stone-200 p-3.5 sm:p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">tune</span>
                        <h4 class="text-[11px] font-extrabold tracking-widest uppercase text-stone-900">Configure Your Expedition</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label for="safariModalDate" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Expedition Date <span class="text-[#F68A1E]">*</span></label>
                            <input type="date" id="safariModalDate" name="safari_date" required
                                   class="w-full bg-[#F8FAFC] border border-stone-200 rounded-xl px-3 py-2 text-xs font-semibold outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-2 focus:ring-orange-500/10">
                        </div>
                        <div>
                            <label for="safariModalGuests" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Guests Included <span class="text-[#F68A1E]">*</span></label>
                            <input type="number" id="safariModalGuests" name="safari_guests" min="1" required
                                   class="w-full bg-[#F8FAFC] border border-stone-200 rounded-xl px-3 py-2 text-xs font-semibold outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-2 focus:ring-orange-500/10">
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-3 bg-[#FFFBF5] border border-stone-200 rounded-xl px-3.5 py-2.5">
                        <div>
                            <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400">Safari Subtotal</span>
                            <span id="safariModalTotal" class="font-display text-lg font-black text-stone-900">—</span>
                        </div>
                        <span id="safariModalPerGuest" class="text-[11px] font-bold text-stone-500 text-right"></span>
                    </div>
                </div>

                <!-- Description -->
                <p id="safariModalDesc" class="text-xs sm:text-sm text-stone-600 leading-relaxed mt-3 sm:mt-4"></p>

                <!-- Amenities & Highlights -->
                <div id="safariModalInfo" class="mt-3 sm:mt-4">
                    <h4 class="text-[11px] font-extrabold tracking-widest uppercase text-stone-900 mb-2">Amenities &amp; Features</h4>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-xs font-semibold px-2.5 py-1 rounded-xl">
                            <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">directions_car</span> 4x4 Safari Jeep
                        </span>
                        <span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-xs font-semibold px-2.5 py-1 rounded-xl">
                            <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">visibility</span> Naturalist Tracker
                        </span>
                        <span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-xs font-semibold px-2.5 py-1 rounded-xl">
                            <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">confirmation_number</span> Park Permits
                        </span>
                        <span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-xs font-semibold px-2.5 py-1 rounded-xl">
                            <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">local_drink</span> Refreshments
                        </span>
                    </div>

                    <ul class="mt-3 space-y-1.5 text-xs text-stone-600">
                        <li class="flex gap-2">
                            <span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span>
                            <span>Raised stadium seating for unobstructed leopard &amp; wildlife viewing</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span>
                            <span>Expert naturalist guide with spotting scopes &amp; high-powered binoculars</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span>
                            <span>Complimentary chilled king coconut water &amp; official Yala park tickets</span>
                        </li>
                    </ul>
                </div>

                <!-- Actions Bottom Row -->
                <div class="flex gap-2.5 mt-4 sm:mt-6 pt-4 border-t border-stone-200 mt-auto">
                    <button id="safariModalSelectBtn" type="button" class="flex-1 inline-flex items-center justify-center gap-2 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-full shadow-md shadow-orange-500/20 hover:shadow-lg transition-all cursor-pointer">
                        <span>Select This Package</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </button>
                    <button id="safariModalClose2" type="button" class="px-5 py-3 rounded-full bg-white border border-stone-200 text-stone-700 font-bold text-xs sm:text-sm hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors cursor-pointer">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
// Safari Package Details Modal Controller
(function(){
    var modal = document.getElementById('safariModal');
    var backdrop = document.getElementById('safariModalBackdrop');
    var panel = document.getElementById('safariModalPanel');
    var imgEl = document.getElementById('safariModalImage');
    var placeholderEl = document.getElementById('safariModalPlaceholder');
    var counterEl = document.getElementById('safariModalCounter');
    var counterContainer = document.getElementById('safariModalCounterContainer');
    var thumbsEl = document.getElementById('safariModalThumbs');
    var thumbsContainer = document.getElementById('safariModalThumbsContainer');
    var titleEl = document.getElementById('safariModalTitle');
    var capEl = document.getElementById('safariModalCapacity');
    var priceEl = document.getElementById('safariModalPrice');
    var descEl = document.getElementById('safariModalDesc');
    var selectBtn = document.getElementById('safariModalSelectBtn');
    var prevBtn = document.getElementById('safariModalPrev');
    var nextBtn = document.getElementById('safariModalNext');
    var closeBtn = document.getElementById('safariModalClose');
    var closeBtn2 = document.getElementById('safariModalClose2');
    var bookingPanel = document.getElementById('safariModalBooking');
    var bookingDate = document.getElementById('safariModalDate');
    var bookingGuests = document.getElementById('safariModalGuests');
    var bookingTotal = document.getElementById('safariModalTotal');
    var bookingPerGuest = document.getElementById('safariModalPerGuest');
    var infoEl = document.getElementById('safariModalInfo');

    if (!modal || !panel) { return; }

    // Ensure modal is directly attached to document body so viewport fixed centering is never distorted by ancestor wrappers
    if (modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    var currentImages = [];
    var currentIdx = 0;
    var activePkgId = null;
    var activeBookingFormId = null;
    var pricePerGuest = 0;

    function money(n) {
        return 'LKR ' + Math.round(Number(n) || 0).toLocaleString('en-US') + '.00';
    }

    function refreshBookingTotal() {
        if (!bookingGuests) { return; }

        var max = parseInt(bookingGuests.max, 10) || 1;
        var count = parseInt(bookingGuests.value, 10) || 1;

        if (count > max) { count = max; bookingGuests.value = max; }
        if (count < 1) { count = 1; bookingGuests.value = 1; }

        if (bookingTotal) {
            bookingTotal.textContent = money(pricePerGuest * count);
        }
        if (bookingPerGuest) {
            bookingPerGuest.textContent = money(pricePerGuest) + ' × ' + count + ' guest' + (count > 1 ? 's' : '');
        }
    }

    function renderImage(idx) {
        if (!currentImages.length) {
            if (imgEl) { imgEl.classList.add('hidden'); }
            if (placeholderEl) { placeholderEl.classList.remove('hidden'); }
            if (counterContainer) { counterContainer.classList.add('hidden'); }
            if (prevBtn) { prevBtn.classList.add('hidden'); }
            if (nextBtn) { nextBtn.classList.add('hidden'); }
            if (thumbsContainer) { thumbsContainer.classList.add('hidden'); }
            return;
        }

        if (imgEl) { imgEl.classList.remove('hidden'); }
        if (placeholderEl) { placeholderEl.classList.add('hidden'); }
        if (counterContainer) { counterContainer.classList.remove('hidden'); }
        
        currentIdx = (idx + currentImages.length) % currentImages.length;
        if (imgEl) {
            imgEl.style.opacity = '0';
            setTimeout(function(){
                imgEl.src = currentImages[currentIdx];
                imgEl.style.opacity = '1';
            }, 80);
        }

        if (counterEl) {
            counterEl.textContent = (currentIdx + 1) + ' / ' + currentImages.length;
        }

        if (currentImages.length > 1) {
            if (prevBtn) { prevBtn.classList.remove('hidden'); }
            if (nextBtn) { nextBtn.classList.remove('hidden'); }
            if (thumbsContainer) { thumbsContainer.classList.remove('hidden'); }
        } else {
            if (prevBtn) { prevBtn.classList.add('hidden'); }
            if (nextBtn) { nextBtn.classList.add('hidden'); }
            if (thumbsContainer) { thumbsContainer.classList.add('hidden'); }
        }

        if (thumbsEl) {
            var thumbs = thumbsEl.querySelectorAll('button');
            thumbs.forEach(function(tb, i){
                if (i === currentIdx) {
                    tb.className = 'relative flex-shrink-0 w-16 h-12 rounded-xl overflow-hidden border-2 snap-start transition-all border-[#F68A1E] ring-2 ring-[#F68A1E]/30';
                } else {
                    tb.className = 'relative flex-shrink-0 w-16 h-12 rounded-xl overflow-hidden border-2 snap-start transition-all border-white/20 hover:border-white/50 opacity-60 hover:opacity-100';
                }
            });
        }
    }

    function buildThumbs() {
        if (!thumbsEl) { return; }
        thumbsEl.innerHTML = '';
        if (currentImages.length <= 1) {
            if (thumbsContainer) { thumbsContainer.classList.add('hidden'); }
            return;
        }
        if (thumbsContainer) { thumbsContainer.classList.remove('hidden'); }

        currentImages.forEach(function(src, i){
            var tb = document.createElement('button');
            tb.type = 'button';
            tb.className = 'relative flex-shrink-0 w-16 h-12 rounded-xl overflow-hidden border-2 snap-start transition-all ' + (i === currentIdx ? 'border-[#F68A1E] ring-2 ring-[#F68A1E]/30' : 'border-white/20 hover:border-white/50 opacity-60 hover:opacity-100');
            var imgThumb = document.createElement('img');
            imgThumb.src = src;
            imgThumb.alt = '';
            imgThumb.className = 'w-full h-full object-cover';
            tb.appendChild(imgThumb);
            tb.addEventListener('click', function(e){
                e.stopPropagation();
                renderImage(i);
            });
            thumbsEl.appendChild(tb);
        });
    }

    window.openSafariDetailsModal = function(data) {
        if (!modal || !panel) { return; }

        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        activePkgId = data.id;
        activeBookingFormId = data.booking && data.booking.formId ? data.booking.formId : null;
        pricePerGuest = parseFloat(data.priceRaw != null ? data.priceRaw : data.price) || 0;

        var isSelectMode = !!(activeBookingFormId && data.mode !== 'details');

        if (titleEl) { titleEl.textContent = data.name || 'Safari Expedition'; }
        if (capEl) {
            var parts = [];
            if (data.duration) { parts.push('⏱ ' + data.duration); }
            if (data.slotLabel) { parts.push(data.slotLabel); }
            capEl.innerHTML = '<span class="material-symbols-outlined text-[15px] text-stone-400">explore</span> ' + (parts.join(' &middot; ') || '4x4 Guided Tour');
        }
        if (priceEl) { priceEl.textContent = data.formattedPrice || '—'; }
        if (descEl) { descEl.textContent = data.description || 'Experience expert-guided wildlife viewing in Yala National Park.'; }

        if (isSelectMode && bookingPanel) {
            // Selection mode: show only the configuration panel to avoid clutter
            bookingPanel.classList.remove('hidden');
            if (descEl) { descEl.classList.add('hidden'); }
            if (infoEl) { infoEl.classList.add('hidden'); }
            if (closeBtn2) { closeBtn2.classList.remove('flex-1'); }

            if (bookingDate) {
                bookingDate.setAttribute('form', activeBookingFormId);
                bookingDate.min = data.booking.dateMin || '';
                bookingDate.max = data.booking.dateMax || '';
                bookingDate.value = data.booking.defaultDate || data.booking.dateMin || '';
                bookingDate.required = true;
            }

            if (bookingGuests) {
                bookingGuests.setAttribute('form', activeBookingFormId);
                bookingGuests.min = '1';
                bookingGuests.max = String(data.booking.guestsMax || 1);
                bookingGuests.value = String(data.booking.defaultGuests || data.booking.guestsMax || 1);
                bookingGuests.required = true;
            }

            refreshBookingTotal();

            if (selectBtn) {
                selectBtn.classList.remove('hidden');
                selectBtn.innerHTML = '<span>Add To Booking</span> <span class="material-symbols-outlined text-[16px]">add_circle</span>';
            }
        } else {
            // Information mode: full details, no booking configuration
            if (bookingPanel) { bookingPanel.classList.add('hidden'); }
            if (descEl) { descEl.classList.remove('hidden'); }
            if (infoEl) { infoEl.classList.remove('hidden'); }

            if (selectBtn) {
                if (activeBookingFormId) {
                    // Read-only details view: hide the primary CTA so the popup stays purely informational
                    selectBtn.classList.add('hidden');
                    if (closeBtn2) { closeBtn2.classList.add('flex-1'); }
                } else {
                    // Non-booking context (e.g. Home): only show details, no booking button
                    selectBtn.classList.add('hidden');
                    if (closeBtn2) { closeBtn2.classList.add('flex-1'); }
                }
            }
        }

        currentImages = Array.isArray(data.images) && data.images.length ? data.images : [];
        currentIdx = 0;
        buildThumbs();
        renderImage(0);

        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(function(){
            if (backdrop) { backdrop.classList.remove('opacity-0'); }
            if (panel) {
                panel.classList.remove('opacity-0', 'scale-[0.96]', 'translate-y-2');
                panel.classList.add('opacity-100', 'scale-100', 'translate-y-0');
            }
        });
        modal.setAttribute('aria-hidden', 'false');
    };

    window.closeSafariDetailsModal = function() {
        if (!modal) { return; }

        if (backdrop) { backdrop.classList.add('opacity-0'); }
        if (panel) {
            panel.classList.add('opacity-0', 'scale-[0.96]', 'translate-y-2');
            panel.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
        }

        setTimeout(function(){
            modal.classList.add('hidden');
            modal.style.display = 'none';
            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
            modal.setAttribute('aria-hidden', 'true');
        }, 280);
    };

    if (prevBtn) {
        prevBtn.addEventListener('click', function(e){
            e.stopPropagation();
            renderImage(currentIdx - 1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function(e){
            e.stopPropagation();
            renderImage(currentIdx + 1);
        });
    }

    if (closeBtn) { closeBtn.addEventListener('click', window.closeSafariDetailsModal); }
    if (closeBtn2) { closeBtn2.addEventListener('click', window.closeSafariDetailsModal); }
    if (backdrop) { backdrop.addEventListener('click', window.closeSafariDetailsModal); }

    if (bookingGuests) {
        bookingGuests.addEventListener('input', refreshBookingTotal);
        bookingGuests.addEventListener('change', refreshBookingTotal);
    }

    if (selectBtn) {
        selectBtn.addEventListener('click', function(){
            // Booking flow: submit the underlying booking form from inside the modal
            if (activeBookingFormId) {
                var bookingForm = document.getElementById(activeBookingFormId);
                if (bookingForm) {
                    var pkgRadio = bookingForm.querySelector('.pkg-radio[value="' + activePkgId + '"]');
                    if (pkgRadio) { pkgRadio.checked = true; }

                    if (typeof bookingForm.requestSubmit === 'function') {
                        bookingForm.requestSubmit();
                    } else {
                        bookingForm.submit();
                    }
                    return;
                }
            }

            if (activePkgId) {
                var radio = document.querySelector('.pkg-radio[value="' + activePkgId + '"]');
                if (radio) {
                    var card = radio.closest('.safari-pkg-card');
                    if (card) { card.click(); }
                    window.closeSafariDetailsModal();
                    return;
                }
            }
            window.closeSafariDetailsModal();
            window.location.href = '<?= url('/search') ?>';
        });
    }

    document.addEventListener('keydown', function(e){
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            window.closeSafariDetailsModal();
        }
    });
})();
</script>
