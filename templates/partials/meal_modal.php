<!-- Reusable Bush Dining Meal Plan Details Modal -->
<div id="mealModal" class="fixed inset-0 z-[99999] hidden items-center justify-center p-3 sm:p-5 md:p-6" style="display: none;" aria-hidden="true">
    <!-- Dark Backdrop -->
    <div id="mealModalBackdrop" class="fixed inset-0 bg-[#0F172A]/75 backdrop-blur-[6px] opacity-0 transition-opacity duration-300"></div>

    <!-- Modal Card - Centered in Viewport, Max 88vh -->
    <div id="mealModalPanel" class="relative z-10 w-full max-w-5xl bg-white rounded-[24px] sm:rounded-[32px] shadow-[0_25px_80px_rgba(0,0,0,0.40)] overflow-hidden opacity-0 scale-[0.96] translate-y-2 transition-all duration-300 max-h-[88vh] flex flex-col">

        <!-- Close Button -->
        <button id="mealModalClose" type="button" aria-label="Close" class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-white/95 backdrop-blur border border-stone-200 shadow-sm flex items-center justify-center hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors cursor-pointer">
            <span class="material-symbols-outlined text-[20px]">close</span>
        </button>

        <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_0.8fr] flex-1 min-h-0 overflow-hidden">

            <!-- Left: Gallery -->
            <div class="relative bg-stone-900 flex flex-col min-h-[260px] sm:min-h-[320px] lg:min-h-0 overflow-hidden">
                <div class="relative flex-1 overflow-hidden bg-stone-900 flex items-center justify-center min-h-[220px]">
                    <img id="mealModalImage" src="" alt="" class="w-full h-full object-cover transition-opacity duration-300">
                    <div id="mealModalPlaceholder" class="w-full h-full hidden bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-6xl">
                        🍛
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent pointer-events-none"></div>

                    <!-- Nav arrows -->
                    <button id="mealModalPrev" type="button" aria-label="Previous image" class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/90 backdrop-blur border border-white/60 shadow-lg flex items-center justify-center hover:bg-white hover:scale-105 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-stone-900 text-[20px]">chevron_left</span>
                    </button>
                    <button id="mealModalNext" type="button" aria-label="Next image" class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/90 backdrop-blur border border-white/60 shadow-lg flex items-center justify-center hover:bg-white hover:scale-105 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-stone-900 text-[20px]">chevron_right</span>
                    </button>

                    <!-- Counter -->
                    <div id="mealModalCounterContainer" class="absolute top-4 left-4 bg-black/60 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full border border-white/15 flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[14px]">image</span>
                        <span id="mealModalCounter">1 / 1</span>
                    </div>
                </div>

                <!-- Thumbnails -->
                <div id="mealModalThumbsContainer" class="bg-[#0F172A] p-2.5 sm:p-3 border-t border-white/10 shrink-0">
                    <div id="mealModalThumbs" class="flex gap-2 overflow-x-auto no-scrollbar snap-x snap-mandatory scroll-smooth"></div>
                </div>
            </div>

            <!-- Right: Details (Scrollable) -->
            <div class="p-5 sm:p-7 flex flex-col overflow-y-auto max-h-[88vh] bg-[#FFFBF5]">

                <div class="flex items-start justify-between gap-3 pr-8">
                    <div>
                        <span class="inline-flex items-center gap-1.5 bg-[#FFF7ED] border border-[#FED7AA] text-[#C2410C] text-[10px] sm:text-[11px] font-extrabold tracking-widest uppercase px-3 py-0.5 rounded-full">
                            Bush Dining Experience
                        </span>
                        <h3 id="mealModalTitle" class="font-display text-xl sm:text-2xl font-extrabold text-stone-900 leading-tight mt-2 sm:mt-3"></h3>
                        <p id="mealModalMeta" class="text-xs font-bold text-stone-500 mt-1 flex items-center gap-1.5"></p>
                    </div>
                </div>

                <!-- Price Box -->
                <div class="mt-3 sm:mt-4 bg-white rounded-2xl border border-stone-200 p-3.5 sm:p-4 flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] uppercase font-bold tracking-widest text-stone-400">Rate Per Guest</span>
                        <span id="mealModalPrice" class="font-display text-xl sm:text-2xl font-black text-stone-900"></span>
                        <span class="text-xs text-stone-400">incl. taxes</span>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center gap-1 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] sm:text-[11px] font-bold px-2.5 py-1 rounded-full">
                            <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                            <span id="mealModalTypeBadge">Chef Prepared</span>
                        </span>
                        <p class="text-[10px] text-stone-400 mt-0.5">Fresh from our camp kitchen</p>
                    </div>
                </div>

                <!-- Meal Configuration (shown only inside the booking flow) -->
                <div id="mealModalConfig" class="hidden mt-3 sm:mt-4 bg-white rounded-2xl border border-stone-200 p-3.5 sm:p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-symbols-outlined text-[18px] text-[#F68A1E]">restaurant_menu</span>
                        <h4 class="text-[11px] font-extrabold tracking-widest uppercase text-stone-900">Configure Your Meal</h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div id="mealModalDateWrap">
                            <label for="mealModalDate" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Dining Date <span class="text-[#F68A1E]">*</span></label>
                            <input type="date" id="mealModalDate" name="meal_date" required
                                   class="w-full bg-[#F8FAFC] border border-stone-200 rounded-xl px-3 py-2 text-xs font-semibold outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-2 focus:ring-orange-500/10">
                        </div>
                        <div>
                            <label for="mealModalGuests" class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Guests Included <span class="text-[#F68A1E]">*</span></label>
                            <input type="number" id="mealModalGuests" name="meal_guests" min="1" required
                                   class="w-full bg-[#F8FAFC] border border-stone-200 rounded-xl px-3 py-2 text-xs font-semibold outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-2 focus:ring-orange-500/10">
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-3 bg-[#FFFBF5] border border-stone-200 rounded-xl px-3.5 py-2.5">
                        <div>
                            <span class="block text-[10px] uppercase font-bold tracking-wider text-stone-400">Meal Plan Total</span>
                            <span id="mealModalTotal" class="font-display text-lg font-black text-stone-900">—</span>
                        </div>
                        <span id="mealModalBreakdown" class="text-[11px] font-bold text-stone-500 text-right"></span>
                    </div>
                </div>

                <!-- Description -->
                <p id="mealModalDesc" class="text-xs sm:text-sm text-stone-600 leading-relaxed mt-3 sm:mt-4"></p>

                <!-- Dining Features & Highlights -->
                <div id="mealModalInfo" class="mt-3 sm:mt-4">
                    <h4 class="text-[11px] font-extrabold tracking-widest uppercase text-stone-900 mb-2">Dining Features</h4>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-xs font-semibold px-2.5 py-1 rounded-xl">
                            <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">soup_kitchen</span> Chef Prepared
                        </span>
                        <span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-xs font-semibold px-2.5 py-1 rounded-xl">
                            <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">eco</span> Local Produce
                        </span>
                        <span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-xs font-semibold px-2.5 py-1 rounded-xl">
                            <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">no_meals</span> Dietary Options
                        </span>
                        <span class="inline-flex items-center gap-1 bg-white border border-stone-200 text-stone-700 text-xs font-semibold px-2.5 py-1 rounded-xl">
                            <span class="material-symbols-outlined text-[15px] text-[#F68A1E]">local_cafe</span> Ceylon Tea
                        </span>
                    </div>

                    <ul class="mt-3 space-y-1.5 text-xs text-stone-600">
                        <li class="flex gap-2">
                            <span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span>
                            <span>Freshly prepared by our camp culinary team using locally sourced ingredients</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span>
                            <span>Vegetarian, vegan and dietary preferences accommodated on request</span>
                        </li>
                        <li class="flex gap-2">
                            <span class="material-symbols-outlined text-[#F68A1E] text-[16px] mt-0.5">check_circle</span>
                            <span>Served at your tent deck or the riverside dining pavilion</span>
                        </li>
                    </ul>
                </div>

                <!-- Actions Bottom Row -->
                <div class="flex gap-2.5 mt-4 sm:mt-6 pt-4 border-t border-stone-200 mt-auto">
                    <button id="mealModalSelectBtn" type="button" class="flex-1 inline-flex items-center justify-center gap-2 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-full shadow-md shadow-orange-500/20 hover:shadow-lg transition-all cursor-pointer">
                        <span>Add To Dining Plan</span>
                        <span class="material-symbols-outlined text-[16px]">add_circle</span>
                    </button>
                    <button id="mealModalClose2" type="button" class="px-5 py-3 rounded-full bg-white border border-stone-200 text-stone-700 font-bold text-xs sm:text-sm hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors cursor-pointer">
                        Close
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
// Bush Dining Meal Plan Details Modal Controller
(function(){
    var modal = document.getElementById('mealModal');
    var backdrop = document.getElementById('mealModalBackdrop');
    var panel = document.getElementById('mealModalPanel');
    var imgEl = document.getElementById('mealModalImage');
    var placeholderEl = document.getElementById('mealModalPlaceholder');
    var counterEl = document.getElementById('mealModalCounter');
    var counterContainer = document.getElementById('mealModalCounterContainer');
    var thumbsEl = document.getElementById('mealModalThumbs');
    var thumbsContainer = document.getElementById('mealModalThumbsContainer');
    var titleEl = document.getElementById('mealModalTitle');
    var metaEl = document.getElementById('mealModalMeta');
    var priceEl = document.getElementById('mealModalPrice');
    var typeBadgeEl = document.getElementById('mealModalTypeBadge');
    var descEl = document.getElementById('mealModalDesc');
    var infoEl = document.getElementById('mealModalInfo');
    var configPanel = document.getElementById('mealModalConfig');
    var dateWrap = document.getElementById('mealModalDateWrap');
    var dateInput = document.getElementById('mealModalDate');
    var guestsInput = document.getElementById('mealModalGuests');
    var totalEl = document.getElementById('mealModalTotal');
    var breakdownEl = document.getElementById('mealModalBreakdown');
    var selectBtn = document.getElementById('mealModalSelectBtn');
    var prevBtn = document.getElementById('mealModalPrev');
    var nextBtn = document.getElementById('mealModalNext');
    var closeBtn = document.getElementById('mealModalClose');
    var closeBtn2 = document.getElementById('mealModalClose2');

    if (!modal || !panel) { return; }

    // Ensure modal is directly attached to document body so viewport fixed centering is never distorted by ancestor wrappers
    if (modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    var currentImages = [];
    var currentIdx = 0;
    var activeMealId = null;
    var activeBookingFormId = null;
    var pricePerGuest = 0;
    var nights = 1;
    var isRecurring = false;
    var seasonalPricing = [];
    var currentMealDate = null;

    function money(n) {
        return 'LKR ' + Math.round(Number(n) || 0).toLocaleString('en-US') + '.00';
    }

    function parseDateOnly(str) {
        if (!str) { return null; }
        var parts = String(str).split('-');
        if (parts.length !== 3) { return null; }
        var y = parseInt(parts[0], 10);
        var m = parseInt(parts[1], 10);
        var d = parseInt(parts[2], 10);
        if (isNaN(y) || isNaN(m) || isNaN(d)) { return null; }
        return new Date(y, m - 1, d);
    }

    function dateInRange(dateObj, startStr, endStr) {
        if (!dateObj || !startStr || !endStr) { return false; }
        var s = parseDateOnly(startStr);
        var e = parseDateOnly(endStr);
        if (!s || !e) { return false; }
        // inclusive of start, inclusive of end as per typical BETWEEN
        return dateObj >= s && dateObj <= e;
    }

    function getSeasonalMultiplier(dateStr) {
        if (!dateStr || !Array.isArray(seasonalPricing) || seasonalPricing.length === 0) { return 1.0; }
        var d = parseDateOnly(dateStr);
        if (!d) { return 1.0; }
        for (var i = 0; i < seasonalPricing.length; i++) {
            var sp = seasonalPricing[i] || {};
            if (dateInRange(d, sp.start_date, sp.end_date)) {
                var m = parseFloat(sp.multiplier);
                if (!isNaN(m) && m > 0) { return m; }
            }
        }
        return 1.0;
    }

    function refreshTotal() {
        if (!guestsInput) { return; }

        var max = parseInt(guestsInput.max, 10) || 1;
        var count = parseInt(guestsInput.value, 10) || 1;

        if (count > max) { count = max; guestsInput.value = max; }
        if (count < 1) { count = 1; guestsInput.value = 1; }

        var units;
        var multiplier = 1.0;
        if (isRecurring) {
            units = count * nights;
            multiplier = 1.0;
        } else {
            units = count;
            multiplier = getSeasonalMultiplier(currentMealDate || (dateInput ? dateInput.value : null));
        }

        if (totalEl) {
            totalEl.textContent = money(pricePerGuest * units * multiplier);
        }
        if (breakdownEl) {
            if (isRecurring) {
                breakdownEl.textContent = money(pricePerGuest) + ' × ' + count + ' guest' + (count > 1 ? 's' : '') + ' × ' + nights + ' night' + (nights > 1 ? 's' : '');
            } else {
                var mlabel = multiplier !== 1.0 ? ' × ' + multiplier.toFixed(2) + ' seasonal' : '';
                breakdownEl.textContent = money(pricePerGuest) + ' × ' + count + ' guest' + (count > 1 ? 's' : '') + mlabel;
            }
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

    window.openMealDetailsModal = function(data) {
        if (!modal || !panel) { return; }

        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        activeMealId = data.id;
        activeBookingFormId = data.booking && data.booking.formId ? data.booking.formId : null;
        pricePerGuest = parseFloat(data.priceRaw != null ? data.priceRaw : data.price) || 0;
        nights = Math.max(1, parseInt(data.booking && data.booking.nights, 10) || 1);
        isRecurring = data.type === 'recurring';
        seasonalPricing = [];
        currentMealDate = null;
        if (activeBookingFormId) {
            var bf = document.getElementById(activeBookingFormId);
            if (bf && bf.dataset.seasonal) {
                try {
                    seasonalPricing = JSON.parse(bf.dataset.seasonal) || [];
                } catch (e) {
                    seasonalPricing = [];
                }
            }
        }

        var isSelectMode = !!(activeBookingFormId && data.mode !== 'details');

        if (titleEl) { titleEl.textContent = data.name || 'Bush Dining Plan'; }
        if (metaEl) {
            var metaParts = [];
            if (data.mealLabel) { metaParts.push(data.mealLabel); }
            metaParts.push(isRecurring ? 'Recurring Daily' : 'Single Event');
            metaEl.innerHTML = '<span class="material-symbols-outlined text-[15px] text-stone-400">restaurant</span> ' + (metaParts.join(' &middot; ') || 'Camp Dining');
        }
        if (priceEl) { priceEl.textContent = data.formattedPrice || '—'; }
        if (typeBadgeEl) { typeBadgeEl.textContent = isRecurring ? 'All Nights' : 'Single Event'; }
        if (descEl) { descEl.textContent = data.description || 'Freshly prepared wilderness dining served at our camp pavilion.'; }

        if (isSelectMode && configPanel) {
            // Selection mode: show only the meal configuration to keep the popup focused
            configPanel.classList.remove('hidden');
            if (descEl) { descEl.classList.add('hidden'); }
            if (infoEl) { infoEl.classList.add('hidden'); }
            if (closeBtn2) { closeBtn2.classList.remove('flex-1'); }

            if (dateWrap) {
                if (isRecurring) {
                    dateWrap.classList.add('hidden');
                    if (dateInput) {
                        dateInput.required = false;
                        dateInput.removeAttribute('form');
                    }
                    currentMealDate = null;
                } else {
                    dateWrap.classList.remove('hidden');
                    if (dateInput) {
                        dateInput.setAttribute('form', activeBookingFormId);
                        dateInput.min = data.booking.dateMin || '';
                        dateInput.max = data.booking.dateMax || '';
                        dateInput.value = data.booking.defaultDate || data.booking.dateMin || '';
                        dateInput.required = true;
                        currentMealDate = dateInput.value;
                    }
                }
            }

            if (guestsInput) {
                guestsInput.setAttribute('form', activeBookingFormId);
                guestsInput.min = '1';
                guestsInput.max = String(data.booking.guestsMax || 1);
                guestsInput.value = String(data.booking.defaultGuests || data.booking.guestsMax || 1);
                guestsInput.required = true;
            }

            refreshTotal();

            if (selectBtn) {
                selectBtn.classList.remove('hidden');
                selectBtn.innerHTML = '<span>Add To Dining Plan</span> <span class="material-symbols-outlined text-[16px]">add_circle</span>';
            }
        } else {
            // Information mode: full details, no configuration
            if (configPanel) { configPanel.classList.add('hidden'); }
            if (descEl) { descEl.classList.remove('hidden'); }
            if (infoEl) { infoEl.classList.remove('hidden'); }

            if (selectBtn) {
                if (activeBookingFormId) {
                    // Read-only details view: hide the primary CTA so the popup stays purely informational
                    selectBtn.classList.add('hidden');
                    if (closeBtn2) { closeBtn2.classList.add('flex-1'); }
                } else {
                    selectBtn.classList.remove('hidden');
                    if (closeBtn2) { closeBtn2.classList.remove('flex-1'); }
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

    window.closeMealDetailsModal = function() {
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

    if (closeBtn) { closeBtn.addEventListener('click', window.closeMealDetailsModal); }
    if (closeBtn2) { closeBtn2.addEventListener('click', window.closeMealDetailsModal); }
    if (backdrop) { backdrop.addEventListener('click', window.closeMealDetailsModal); }

    if (guestsInput) {
        guestsInput.addEventListener('input', refreshTotal);
        guestsInput.addEventListener('change', refreshTotal);
    }
    if (dateInput) {
        dateInput.addEventListener('change', function(){
            currentMealDate = dateInput.value;
            refreshTotal();
        });
    }

    if (selectBtn) {
        selectBtn.addEventListener('click', function(){
            if (activeBookingFormId) {
                var bookingForm = document.getElementById(activeBookingFormId);
                if (bookingForm) {
                    var mealRadio = bookingForm.querySelector('.meal-radio[value="' + activeMealId + '"]');
                    if (mealRadio) { mealRadio.checked = true; }

                    if (typeof bookingForm.requestSubmit === 'function') {
                        bookingForm.requestSubmit();
                    } else {
                        bookingForm.submit();
                    }
                    return;
                }
            }
            window.closeMealDetailsModal();
        });
    }

    document.addEventListener('keydown', function(e){
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            window.closeMealDetailsModal();
        }
    });
})();
</script>
