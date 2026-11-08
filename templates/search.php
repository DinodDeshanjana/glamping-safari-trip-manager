<?php include __DIR__ . '/layouts/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">

    <!-- Premium Refine Search - Smooth Modern -->
    <div data-reveal class="bg-white rounded-[32px] shadow-[0_12px_40px_rgba(15,23,42,0.06)] border border-stone-200/70 p-6 sm:p-7 lg:p-8 mb-8 relative z-30 overflow-visible">
        <!-- Top accent line -->
        <div class="absolute top-0 left-0 right-0 h-[3px] bg-gradient-to-r from-transparent via-[#F68A1E]/30 to-transparent pointer-events-none rounded-t-[32px]"></div>
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 sm:mb-7">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-[#FFF7ED] border border-[#FED7AA]/70 flex items-center justify-center text-[#F68A1E] shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[22px]">search</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display tracking-tight leading-none">Available Tents &amp; Suites</h1>
                    <p class="text-xs sm:text-[13px] text-slate-500 font-medium mt-1">Refine dates and guests to check live availability</p>
                </div>
            </div>
            <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold whitespace-nowrap">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Live Inventory
            </span>
        </div>

        <form id="searchForm" method="post" action="<?= url('/search') ?>" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 items-end relative z-40">
            <?= csrf_field() ?>
            <div>
                <label for="check_in" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5 cursor-pointer">Check-in</label>
                <div class="relative group cursor-pointer" id="searchCheckInContainer">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px] group-focus-within:text-[#F68A1E] transition-colors pointer-events-none">calendar_today</span>
                    <input type="text" id="check_in" name="check_in" required readonly placeholder="Select date" value="<?= e($checkIn) ?>"
                           class="w-full bg-[#F8FAFC] border border-slate-200 group-hover:border-slate-300 group-hover:shadow-sm focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-3.5 py-3 text-sm font-semibold text-[#0F172A] outline-none transition-all shadow-sm cursor-pointer">
                </div>
            </div>
            <div>
                <label for="check_out" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5 cursor-pointer">Check-out</label>
                <div class="relative group cursor-pointer" id="searchCheckOutContainer">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px] group-focus-within:text-[#F68A1E] transition-colors pointer-events-none">calendar_month</span>
                    <input type="text" id="check_out" name="check_out" required readonly placeholder="Select date" value="<?= e($checkOut) ?>"
                           class="w-full bg-[#F8FAFC] border border-slate-200 group-hover:border-slate-300 group-hover:shadow-sm focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-3.5 py-3 text-sm font-semibold text-[#0F172A] outline-none transition-all shadow-sm cursor-pointer">
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Guests</label>
                <div class="relative z-50" id="guestDropdown">
                    <button type="button" id="guestBtn" aria-haspopup="listbox" aria-expanded="false" class="w-full bg-[#F8FAFC] border border-slate-200 hover:border-slate-300 hover:shadow-sm focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10 rounded-2xl pl-10 pr-10 py-3 text-sm font-semibold text-[#0F172A] outline-none transition-all flex items-center justify-between text-left shadow-sm">
                        <span class="flex items-center gap-2">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px] pointer-events-none">group</span>
                            <span id="guestLabel" class="ml-6 <?= (int) $guests > 0 ? '' : 'text-slate-400 font-medium' ?>"><?= (int) $guests > 0 ? (int) $guests . ' Adult' . ((int) $guests > 1 ? 's' : '') : 'Select guests' ?></span>
                        </span>
                        <span class="material-symbols-outlined text-slate-400 text-[18px] transition-transform duration-200" id="guestChevron">expand_more</span>
                    </button>
                    <div id="guestMenu" class="hidden absolute left-0 right-0 top-[calc(100%+8px)] bg-white border border-stone-200 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.25)] z-[100] overflow-hidden min-w-[210px] w-full" style="background-color:#ffffff !important;">
                        <div class="max-h-60 overflow-y-auto py-1.5 no-scrollbar" role="listbox" style="background-color:#ffffff !important;">
                            <?php for ($g = 1; $g <= 6; $g++): ?>
                                <button type="button" role="option" data-value="<?= $g ?>" data-label="<?= $g ?> Adult<?= $g > 1 ? 's' : '' ?>" class="guest-option w-full text-left px-4 py-2.5 text-sm font-semibold flex items-center justify-between hover:bg-[#FFF7ED] hover:text-[#C2410C] transition-colors <?= $g === (int)$guests ? 'bg-[#FFF7ED] text-[#C2410C]' : 'text-slate-700' ?>">
                                    <span class="flex items-center gap-2.5">
                                        <span class="material-symbols-outlined text-[17px] opacity-60">person</span>
                                        <span><?= $g ?> Adult<?= $g > 1 ? 's' : '' ?></span>
                                    </span>
                                    <?php if ($g === (int)$guests): ?><span class="material-symbols-outlined text-[#F68A1E] text-[16px]">check</span><?php endif; ?>
                                </button>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <!-- Hidden native select for form submission -->
                    <select id="guests" name="guests" class="hidden" aria-hidden="true" tabindex="-1">
                        <option value="" <?= (int) $guests > 0 ? '' : 'selected' ?> disabled>Select guests</option>
                        <?php for ($g = 1; $g <= 6; $g++): ?>
                            <option value="<?= $g ?>" <?= $g === (int)$guests ? 'selected' : '' ?>><?= $g ?> Adult<?= $g > 1 ? 's' : '' ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            <button id="searchBtn" type="submit" class="w-full sm:w-auto lg:self-end bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold h-[46px] px-7 rounded-2xl shadow-md shadow-orange-500/20 hover:shadow-lg hover:scale-[1.01] active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 text-sm whitespace-nowrap relative overflow-hidden">
                <span class="btn-text flex items-center gap-2"><span class="material-symbols-outlined text-[18px]">tune</span> Update Search</span>
                <span class="btn-loader hidden items-center gap-2">
                    <span class="w-4 h-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                    Searching...
                </span>
            </button>
            <p id="searchFormError" class="hidden col-span-full text-xs font-semibold text-rose-600" role="alert"></p>
        </form>

        <!-- Smooth Loading Overlay -->
        <div id="searchOverlay" class="hidden absolute inset-0 bg-white/75 backdrop-blur-[8px] z-10 flex flex-col items-center justify-center gap-3 rounded-[32px]">
            <div class="w-12 h-12 rounded-full border-[3px] border-slate-200 border-t-[#F68A1E] animate-spin shadow-sm"></div>
            <div class="text-center">
                <p class="text-sm font-black text-[#0F172A]">Checking live availability…</p>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Scanning <?= e($guests) ?>-guest inventory for <?= $valid ? e(format_date($checkIn)) : 'selected dates' ?></p>
            </div>
        </div>
    </div>

    <?php if (!$valid): ?>
        <div data-reveal class="bg-amber-50/80 backdrop-blur border border-amber-200 text-amber-900 px-5 py-4 rounded-2xl flex items-center gap-3">
            <span class="w-9 h-9 rounded-xl bg-amber-100 border border-amber-200 flex items-center justify-center text-amber-700 shrink-0"><span class="material-symbols-outlined text-[20px]">info</span></span>
            <div>
                <p class="font-bold text-sm">Choose dates and guests</p>
                <p class="text-xs text-amber-800/80">Please select check-in, check-out, and guest count to see live availability.</p>
            </div>
        </div>
    <?php elseif ($types === []): ?>
        <div data-reveal class="bg-white border border-stone-200/80 rounded-[32px] p-10 sm:p-12 text-center shadow-sm">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-stone-100 border border-stone-200 flex items-center justify-center text-2xl mb-4">⛺</div>
            <h2 class="text-xl font-black text-[#0F172A] mb-2">No tents available</h2>
            <p class="text-sm text-stone-500 max-w-md mx-auto">No suites match those dates for <?= $guests ?> guests. Try shifting by a day or reducing guests.</p>
            <a href="<?= url('/search') ?>" class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 rounded-full bg-[#F8FAFC] border border-slate-200 text-slate-700 font-bold text-sm hover:bg-[#FFF7ED] hover:border-[#FED7AA] hover:text-[#C2410C] transition-colors">Try new dates</a>
        </div>
    <?php else: ?>
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 bg-white border border-stone-200/60 rounded-2xl px-4 sm:px-5 py-3.5 shadow-sm">
            <p class="text-sm text-stone-600 leading-relaxed">
                Showing <span class="font-black text-[#0F172A]"><?= count($types) ?> tent type<?= count($types)>1?'s':'' ?></span> available from <strong class="text-[#0F172A]"><?= e(format_date($checkIn)) ?></strong> to <strong class="text-[#0F172A]"><?= e(format_date($checkOut)) ?></strong>
                <span class="inline-flex items-center gap-1.5 ml-1 px-2.5 py-0.5 rounded-full bg-[#FFF7ED] border border-[#FED7AA] text-[#C2410C] text-xs font-bold"><?= $nights ?> night<?= $nights > 1 ? 's' : '' ?> • <?= $guests ?> guest<?= $guests > 1 ? 's' : '' ?></span>
            </p>
            <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-full whitespace-nowrap"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> <?= count($types) ?> live</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 lg:gap-8">
            <?php
            $tentImages = [
                url('/assets/images/Tent/279124493.jpg'),
                url('/assets/images/Tent/320214946.jpg'),
                url('/assets/images/Tent/320214986.jpg'),
                url('/assets/images/Tent/358510152.jpg'),
                url('/assets/images/Tent/358510579.jpg'),
                url('/assets/images/Tent/358513087.jpg'),
                url('/assets/images/Tent/358513120.jpg'),
            ];
            $imgIdx = 0;
            ?>
            <?php foreach ($types as $idx => $type): ?>
                <?php
                $allImgs = tent_type_images((int) $type['id']);
                $img = $allImgs[0] ?? (tent_type_image((int) $type['id']) ?? $tentImages[$imgIdx % count($tentImages)]);
                $gallery = !empty($allImgs) ? $allImgs : [$img];
                $bookUrl = url('/booking/step1?check_in=' . urlencode($checkIn) . '&check_out=' . urlencode($checkOut) . '&guests=' . (int) $guests . '&tent_type=' . (int) $type['id']);
                $detailsPayload = [
                    'id' => (int) $type['id'],
                    'name' => $type['name'],
                    'capacity' => (int) $type['capacity'],
                    'price' => lkr($type['min_nightly_rate']),
                    'priceRaw' => (float) $type['min_nightly_rate'],
                    'description' => $type['description'] ?? 'Exclusive luxury glamping tent equipped with modern amenities and scenic wilderness views.',
                    'has_ac' => (int) ($type['has_ac'] ?? 0),
                    'has_private_bath' => (int) ($type['has_private_bath'] ?? 1),
                    'has_private_pool' => (int) ($type['has_private_pool'] ?? 0),
                    'available_tents' => (int) ($type['available_tents'] ?? 1),
                    'images' => $gallery,
                    'bookUrl' => $bookUrl,
                    'btnText' => 'Book This Suite',
                ];
                ?>
                <div data-reveal data-reveal-delay="<?= ($idx % 3) * 90 ?>" 
                     data-tent='<?= e(json_encode($detailsPayload, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP|JSON_UNESCAPED_SLASHES)) ?>'
                     class="group bg-white rounded-[28px] shadow-sm hover:shadow-xl transition-all duration-500 border border-stone-200/70 hover:border-[#FED7AA]/70 overflow-hidden flex flex-col justify-between hover:-translate-y-1 cursor-pointer tent-card">
                    <div class="media-wrap is-loading relative aspect-[16/10] overflow-hidden tent-card-media">
                        <img alt="<?= e($type['name']) ?>" class="media-img w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?= e($img) ?>" loading="lazy" decoding="async" />
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-900/85 via-stone-900/15 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 px-5 sm:px-6 py-5 text-white">
                            <h3 class="font-bold text-[17px] sm:text-lg leading-tight"><?= e($type['name']) ?></h3>
                            <p class="text-stone-200 text-xs mt-1 flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span><?= (int) $type['available_tents'] ?> tent<?= (int) $type['available_tents'] > 1 ? 's' : '' ?> available</p>
                        </div>
                        <span class="absolute top-4 right-4 bg-white/95 backdrop-blur text-stone-900 font-bold px-3 py-1 rounded-full text-xs shadow-md border border-white/60">Sleeps <?= (int) $type['capacity'] ?></span>
                        <?php if (count($gallery) > 1): ?>
                        <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-md text-white text-[11px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1 border border-white/15">
                            <span class="material-symbols-outlined text-[14px]">photo_library</span> <?= count($gallery) ?>
                        </div>
                        <?php endif; ?>
                        <div class="absolute bottom-3 left-3 bg-white/95 backdrop-blur text-stone-900 text-[11px] font-extrabold px-3 py-1.5 rounded-full opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all flex items-center gap-1 shadow-sm">
                            <span class="material-symbols-outlined text-[14px] text-[#F68A1E]">visibility</span> View Details
                        </div>
                    </div>
                    <?php $imgIdx++; ?>
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap gap-1.5 sm:gap-2 mb-3 sm:mb-4 text-[11px] sm:text-xs font-semibold">
                                <?php if ((int) $type['has_ac']): ?>
                                    <span class="inline-flex items-center gap-1 bg-[#F8FAFC] border border-slate-200 text-slate-700 px-2.5 py-1 rounded-full">❄️ AC</span>
                                <?php endif; ?>
                                <?php if ((int) $type['has_private_bath']): ?>
                                    <span class="inline-flex items-center gap-1 bg-[#F8FAFC] border border-slate-200 text-slate-700 px-2.5 py-1 rounded-full">🚿 Bath</span>
                                <?php endif; ?>
                                <?php if ((int) $type['has_private_pool']): ?>
                                    <span class="inline-flex items-center gap-1 bg-sky-50 border border-sky-200 text-sky-700 px-2.5 py-1 rounded-full">🏊 Pool</span>
                                <?php endif; ?>
                                <span class="inline-flex items-center gap-1 bg-emerald-50 border border-emerald-200 text-emerald-700 px-2.5 py-1 rounded-full">✓ Available</span>
                            </div>
                            <p class="text-sm text-stone-600 mb-5 sm:mb-6 line-clamp-3 leading-relaxed"><?= e($type['description'] ?? '') ?></p>
                        </div>
                        <div class="flex items-end justify-between pt-4 border-t border-stone-100 gap-2">
                            <div>
                                <p class="text-[10px] font-extrabold uppercase tracking-wider text-stone-400">from</p>
                                <p class="text-xl font-black text-[#0F172A] leading-tight"><?= lkr($type['min_nightly_rate']) ?></p>
                                <p class="text-xs text-stone-500 font-medium">per night</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" class="tent-details-btn inline-flex items-center gap-1 text-xs font-bold bg-white border border-stone-200 text-stone-900 px-3.5 py-2.5 rounded-full hover:bg-stone-900 hover:text-white hover:border-stone-900 transition-colors shadow-sm whitespace-nowrap">
                                    Details <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                                </button>
                                <a href="<?= $bookUrl ?>"
                                   onclick="event.stopPropagation()"
                                   class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold px-4 sm:px-5 py-2.5 rounded-full shadow-sm hover:shadow-md hover:scale-105 active:scale-95 transition-all duration-200 whitespace-nowrap text-xs sm:text-sm">
                                    Book <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
(function(){
    // Premium Guest Dropdown
    var gBtn = document.getElementById('guestBtn');
    var gMenu = document.getElementById('guestMenu');
    var gLabel = document.getElementById('guestLabel');
    var gChevron = document.getElementById('guestChevron');
    var gSelect = document.getElementById('guests');
    var checkInInput = document.getElementById('check_in');
    var checkOutInput = document.getElementById('check_out');
    var formError = document.getElementById('searchFormError');
    var sCheckIn;

    function searchValidationMessage(){
        if (!checkInInput.value) return 'Please select a check-in date.';
        if (!checkOutInput.value) return 'Please select a check-out date.';
        if (checkOutInput.value <= checkInInput.value) return 'Check-out must be after check-in.';
        if (!gSelect.value) return 'Please select the number of guests.';
        return '';
    }

    function refreshSearchError(){
        if (!formError) return;
        var message = searchValidationMessage();
        formError.textContent = message;
        formError.classList.toggle('hidden', !message);
    }

    checkInInput.addEventListener('change', refreshSearchError);
    checkOutInput.addEventListener('change', refreshSearchError);
    function toggleGuest(open){
        var isOpen = open !== undefined ? open : gMenu.classList.contains('hidden');
        if (isOpen) {
            gMenu.classList.remove('hidden');
            gBtn.setAttribute('aria-expanded','true');
            if (gChevron) gChevron.style.transform = 'rotate(180deg)';
            gBtn.classList.add('border-[#F68A1E]','ring-4','ring-orange-500/10','bg-white');
        } else {
            gMenu.classList.add('hidden');
            gBtn.setAttribute('aria-expanded','false');
            if (gChevron) gChevron.style.transform = 'rotate(0deg)';
            gBtn.classList.remove('border-[#F68A1E]','ring-4','ring-orange-500/10');
        }
    }
    if (gBtn && gMenu) {
        gBtn.addEventListener('click', function(e){ e.stopPropagation(); toggleGuest(); });
        document.querySelectorAll('.guest-option').forEach(function(opt){
            opt.addEventListener('click', function(e){
                e.stopPropagation();
                var val = opt.getAttribute('data-value');
                var label = opt.getAttribute('data-label');
                if (gSelect) { gSelect.value = val; gSelect.dispatchEvent(new Event('change')); }
                if (gLabel) gLabel.textContent = label;
                refreshSearchError();
                document.querySelectorAll('.guest-option').forEach(function(o){
                    o.classList.remove('bg-[#FFF7ED]','text-[#C2410C]');
                    o.classList.add('text-slate-700');
                    o.querySelectorAll('.material-symbols-outlined').forEach(function(s){
                        if (s.textContent.trim() === 'check') s.remove();
                    });
                });
                opt.classList.add('bg-[#FFF7ED]','text-[#C2410C]');
                opt.classList.remove('text-slate-700');
                var chk = document.createElement('span');
                chk.className = 'material-symbols-outlined text-[#F68A1E] text-[16px]';
                chk.textContent = 'check';
                opt.appendChild(chk);
                toggleGuest(false);
            });
        });
        document.addEventListener('click', function(e){
            if (!e.target.closest('#guestDropdown')) toggleGuest(false);
        });
        document.addEventListener('keydown', function(e){ if (e.key==='Escape') toggleGuest(false); });
    }

    var form = document.getElementById('searchForm');
    var btn = document.getElementById('searchBtn');
    var overlay = document.getElementById('searchOverlay');
    if (!form || !btn) return;
    var btnText = btn.querySelector('.btn-text');
    var btnLoader = btn.querySelector('.btn-loader');
    form.addEventListener('submit', function(e){
        var validationMessage = searchValidationMessage();
        if (validationMessage || !form.checkValidity()) {
            e.preventDefault();
            refreshSearchError();
            if (!checkInInput.value) {
                checkInInput.focus();
                if (sCheckIn) sCheckIn.open();
            } else if (!checkOutInput.value || checkOutInput.value <= checkInInput.value) {
                checkOutInput.focus();
                if (sCheckOut) sCheckOut.open();
            } else if (!gSelect.value) {
                toggleGuest(true);
                if (gBtn) gBtn.focus();
            }
            return;
        }
        btn.disabled = true;
        btn.classList.add('opacity-90', 'cursor-not-allowed');
        if (btnText) btnText.classList.add('hidden');
        if (btnLoader) { btnLoader.classList.remove('hidden'); btnLoader.classList.add('flex'); }
        if (overlay) {
            overlay.classList.remove('hidden');
            // trigger reflow for smooth fade
            void overlay.offsetWidth;
            overlay.style.opacity = '1';
        }
        // Fallback: if navigation stalls, re-enable after 8s
        setTimeout(function(){
            btn.disabled = false;
            btn.classList.remove('opacity-90','cursor-not-allowed');
            if (btnText) btnText.classList.remove('hidden');
            if (btnLoader) { btnLoader.classList.add('hidden'); btnLoader.classList.remove('flex'); }
            if (overlay) overlay.classList.add('hidden');
        }, 8000);
    });
    // Flatpickr Custom Luxury Datepicker Initialization
    if (typeof flatpickr !== 'undefined') {
        var sCheckOut = flatpickr("#check_out", {
            dateFormat: "Y-m-d",
            minDate: "<?= e($checkIn) ?>" ? new Date(new Date("<?= e($checkIn) ?>").getTime() + 86400000) : "today",
            defaultDate: "<?= e($checkOut) ?>",
            position: "auto below",
            monthSelectorType: "dropdown",
            disableMobile: true
        });

        sCheckIn = flatpickr("#check_in", {
            dateFormat: "Y-m-d",
            minDate: "today",
            defaultDate: "<?= e($checkIn) ?>",
            position: "auto below",
            monthSelectorType: "dropdown",
            disableMobile: true,
            onChange: function(selectedDates, dateStr) {
                if (selectedDates.length > 0) {
                    var nextDay = new Date(selectedDates[0]);
                    nextDay.setDate(nextDay.getDate() + 1);
                    if (sCheckOut) {
                        sCheckOut.set("minDate", nextDay);
                        if (sCheckOut.selectedDates.length === 0 || sCheckOut.selectedDates[0] <= selectedDates[0]) {
                            var twoDays = new Date(selectedDates[0]);
                            twoDays.setDate(twoDays.getDate() + 2);
                            sCheckOut.setDate(twoDays, true);
                        }
                    }
                }
            }
        });

        var sInWrap = document.getElementById('searchCheckInContainer');
        var sOutWrap = document.getElementById('searchCheckOutContainer');
        if (sInWrap && sCheckIn) sInWrap.addEventListener('click', function(){ sCheckIn.open(); });
        if (sOutWrap && sCheckOut) sOutWrap.addEventListener('click', function(){ sCheckOut.open(); });
    }
})();
</script>

<?php include __DIR__ . '/partials/tent_modal.php'; ?>
<?php include __DIR__ . '/layouts/footer.php'; ?>
