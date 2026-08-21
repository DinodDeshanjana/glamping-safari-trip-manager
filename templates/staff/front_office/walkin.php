<?php
/**
 * Modern Front Office Walk-in Direct Reservation View
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[26px]">person_add</span>
                </div>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-[#0F172A] font-display">Walk-in Direct Booking</h1>
                    <p class="text-xs text-slate-500 font-medium">Instant guest registration, tent assignment &amp; safari package check-in</p>
                </div>
            </div>

            <a href="<?= url('/staff/front_office') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-xs transition-all shadow-xs">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Back to Dashboard</span>
            </a>
        </div>

        <form method="post" action="<?= url('/staff/front_office/walkin') ?>" class="space-y-6">
            <?= csrf_field() ?>

            <!-- 1. Guest Details -->
            <div data-reveal data-reveal-delay="50" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 sm:p-8 space-y-4 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                    <h2 class="font-black text-sm text-[#0F172A] uppercase tracking-wider">1. Guest Contact Information</h2>
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Full Name *</label>
                        <input type="text" id="customer_name" name="customer_name" required placeholder="e.g. John Doe"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    </div>
                    <div>
                        <label for="customer_email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email Address *</label>
                        <input type="email" id="customer_email" name="customer_email" required placeholder="e.g. guest@example.com"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    </div>
                    <div>
                        <label for="customer_phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Phone Number</label>
                        <input type="text" id="customer_phone" name="customer_phone" placeholder="e.g. +94 77 123 4567"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    </div>
                    <div>
                        <label for="customer_nationality" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nationality</label>
                        <input type="text" id="customer_nationality" name="customer_nationality" placeholder="e.g. Sri Lankan / British"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    </div>
                </div>
            </div>

            <!-- 2. Stay & Tent Selection -->
            <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 sm:p-8 space-y-4 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                    <h2 class="font-black text-sm text-[#0F172A] uppercase tracking-wider">2. Dates &amp; Tent Suite Selection</h2>
                </div>

                <div class="grid md:grid-cols-3 gap-4 items-end">
                    <div>
                        <label for="check_in" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Check-in *</label>
                        <input type="date" id="check_in" name="check_in" required min="<?= e(date('Y-m-d')) ?>" value="<?= e($checkIn) ?>"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    </div>
                    <div>
                        <label for="check_out" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Check-out *</label>
                        <input type="date" id="check_out" name="check_out" required min="<?= e(date('Y-m-d')) ?>" value="<?= e($checkOut) ?>"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    </div>
                    <div>
                        <label for="number_of_guests" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Party Size *</label>
                        <input type="number" id="number_of_guests" name="number_of_guests" min="1" max="10" value="<?= $guests ?>"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-2 focus:ring-orange-100 rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none transition-all">
                    </div>
                    <div class="md:col-span-3">
                        <button type="button" id="showTentsBtn" class="bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs px-6 py-3 rounded-2xl shadow-xs transition-all flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">search</span>
                            <span>Check Available Tents</span>
                        </button>
                    </div>
                </div>

                <?php if ($checkIn !== '' && $checkOut !== '' && $checkIn < $checkOut): ?>
                    <div class="border-t border-slate-100 mt-5 pt-5 space-y-4">
                        <input type="hidden" id="hiddenCheckIn" name="check_in" value="<?= e($checkIn) ?>">
                        <input type="hidden" id="hiddenCheckOut" name="check_out" value="<?= e($checkOut) ?>">
                        <input type="hidden" id="hiddenGuests" name="number_of_guests" value="<?= $guests ?>">

                        <?php if ($types === []): ?>
                            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-2xl text-xs font-semibold">
                                No tents are available for <?= e(format_date($checkIn)) ?> to <?= e(format_date($checkOut)) ?>.
                                <a href="<?= url('/staff/front_office/walkin') ?>" class="underline font-bold ml-1">Try different dates</a>.
                            </div>
                        <?php else: ?>
                            <p class="text-xs text-slate-500 font-medium">
                                Selected stay from <span class="font-bold text-[#0F172A]"><?= e(format_date($checkIn)) ?></span> to <span class="font-bold text-[#0F172A]"><?= e(format_date($checkOut)) ?></span> (<?= nights_between($checkIn, $checkOut) ?> night<?= nights_between($checkIn, $checkOut) > 1 ? 's' : '' ?>) for <?= $guests ?> guest<?= $guests > 1 ? 's' : '' ?>.
                            </p>

                            <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
                                <?php foreach ($types as $type): ?>
                                    <label class="tent-type-card relative border-2 rounded-3xl p-5 cursor-pointer transition-all block
                                          <?= $selectedType === (int) $type['id'] ? 'border-[#F68A1E] bg-[#FFFBF5] ring-2 ring-[#FED7AA]' : 'border-[#E2E8F0] bg-white hover:border-[#FED7AA]' ?>">
                                        <input type="radio" name="tent_type" value="<?= (int) $type['id'] ?>"
                                               class="hidden tent-type-radio" <?= $selectedType === (int) $type['id'] ? 'checked' : '' ?>
                                               data-id="<?= (int) $type['id'] ?>">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <h3 class="font-black text-sm text-[#0F172A]"><?= e($type['name']) ?></h3>
                                                <p class="text-[11px] text-slate-400 mt-0.5 font-medium">👥 <?= (int) $type['capacity'] ?> Guests &middot; <?= (int) $type['available_tents'] ?> Suite<?= (int) $type['available_tents'] > 1 ? 's' : '' ?> Free</p>
                                            </div>
                                            <span class="material-symbols-outlined tent-check text-[20px] <?= $selectedType === (int) $type['id'] ? 'text-[#F68A1E]' : 'text-slate-300' ?>">check_circle</span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-2 line-clamp-2"><?= e($type['description'] ?? '') ?></p>
                                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                            <span class="font-black text-sm text-[#C2410C]"><?= lkr((float) $type['min_nightly_rate']) ?><span class="text-[10px] text-slate-400 font-normal">/night</span></span>
                                            <span class="text-[11px] font-bold text-[#F68A1E]">Select &rarr;</span>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>

                            <?php if ($tentsOfType !== []): ?>
                                <div class="mt-5 space-y-2">
                                    <h3 class="font-black text-xs text-[#0F172A] uppercase tracking-wider">Select Physical Tent Suite</h3>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                        <?php foreach ($tentsOfType as $tent): ?>
                                            <label class="border-2 rounded-2xl p-3.5 cursor-pointer block transition-all
                                                  <?= (int) $tentsOfType[0]['id'] === (int) $tent['id'] ? 'border-[#F68A1E] bg-[#FFFBF5]' : 'border-[#E2E8F0] hover:border-[#FED7AA]' ?>">
                                                <input type="radio" name="tent_id" value="<?= (int) $tent['id'] ?>"
                                                       required <?= (int) $tentsOfType[0]['id'] === (int) $tent['id'] ? 'checked' : '' ?> class="mr-1.5">
                                                <span class="font-black text-sm text-[#0F172A]">Tent <?= e($tent['tent_number']) ?></span>
                                                <span class="block text-[10px] text-emerald-600 font-bold mt-0.5">Ready to Occupy</span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- 3. Safari Packages -->
            <div data-reveal data-reveal-delay="150" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 sm:p-8 space-y-4 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                    <h2 class="font-black text-sm text-[#0F172A] uppercase tracking-wider">3. Safari Tour Packages (Optional)</h2>
                </div>

                <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
                    <?php
                    $pkgMeta = [
                        ['icon' => '🌅', 'grad' => 'from-amber-400 to-orange-600'],
                        ['icon' => '🌇', 'grad' => 'from-orange-400 to-rose-600'],
                        ['icon' => '🌄', 'grad' => 'from-sky-400 to-indigo-600'],
                        ['icon' => '🐆', 'grad' => 'from-amber-500 to-stone-800'],
                        ['icon' => '🦜', 'grad' => 'from-emerald-400 to-teal-600'],
                        ['icon' => '🐘', 'grad' => 'from-stone-500 to-stone-800'],
                    ];
                    foreach ($packages as $i => $p):
                        $meta = $pkgMeta[$i % count($pkgMeta)];
                    ?>
                        <label class="safari-pkg-card group relative border-2 rounded-3xl overflow-hidden cursor-pointer transition-all block
                              border-[#E2E8F0] bg-white hover:border-[#FED7AA] hover:shadow-lg">
                            <input type="radio" name="safari_package_id" value="<?= (int) $p['id'] ?>"
                                   class="hidden pkg-radio"
                                   data-name="<?= e($p['name']) ?>"
                                   data-price="<?= (float) $p['base_price_per_person'] ?>"
                                   data-duration="<?= e($p['duration'] ?? '') ?>"
                                   data-desc="<?= e($p['description'] ?? '') ?>"
                                   data-slot-id="<?= (int) ($p['time_slot_id'] ?? 0) ?>"
                                   data-slot-label="<?= e(($p['slot_name'] ?? '') . ((!empty($p['start_time']) && !empty($p['end_time'])) ? ' (' . substr((string) $p['start_time'], 0, 5) . ' - ' . substr((string) $p['end_time'], 0, 5) . ')' : '')) ?>">

                            <div class="absolute top-3 right-3 z-10 bg-white/95 backdrop-blur rounded-full p-1 shadow-xs">
                                <span class="material-symbols-outlined pkg-check text-[18px] text-slate-300">check_circle</span>
                            </div>

                            <div class="h-20 bg-linear-to-br <?= $meta['grad'] ?> relative">
                                <span class="absolute left-4 -bottom-4 w-10 h-10 rounded-xl bg-white shadow-md flex items-center justify-center text-xl"><?= $meta['icon'] ?></span>
                            </div>

                            <div class="p-4 pt-6 space-y-1">
                                <h3 class="font-black text-xs text-[#0F172A]"><?= e($p['name']) ?></h3>
                                <?php if (!empty($p['duration'])): ?>
                                    <span class="inline-flex items-center gap-1 bg-[#FFF7ED] text-[#C2410C] text-[10px] font-bold px-2 py-0.5 rounded-full">
                                        ⏱ <?= e($p['duration']) ?>
                                    </span>
                                <?php endif; ?>
                                <p class="text-[11px] text-slate-500 line-clamp-2"><?= e($p['description'] ?? '') ?></p>
                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                                    <span class="font-black text-xs text-[#C2410C]"><?= lkr((float) $p['base_price_per_person']) ?></span>
                                    <span class="text-[10px] font-bold text-[#F68A1E]">Add Safari &rarr;</span>
                                </div>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div id="pkgDetails" class="hidden bg-[#FFFBF5] border border-[#FED7AA] rounded-2xl p-5 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 id="pkgName" class="font-black text-sm text-[#0F172A]"></h3>
                            <p id="pkgDesc" class="text-xs text-slate-500"></p>
                        </div>
                        <span id="pkgDuration" class="bg-white text-[#C2410C] text-xs font-bold px-2.5 py-1 rounded-full whitespace-nowrap shadow-xs border border-[#FED7AA]/50"></span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label for="safari_date" class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Safari Drive Date</label>
                            <input type="date" id="safari_date" name="safari_date"
                                   class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] rounded-xl px-3 py-2 text-xs font-semibold text-[#0F172A] bg-white outline-none">
                        </div>
                        <div id="slotField">
                            <label for="time_slot_id" class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Time Slot</label>
                            <select id="time_slot_id" name="time_slot_id" class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] rounded-xl px-3 py-2 text-xs font-semibold text-[#0F172A] bg-white outline-none">
                                <?php foreach ($slots as $slot): ?>
                                    <option value="<?= (int) $slot['id'] ?>"><?= e($slot['label']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div id="slotFixed" class="hidden">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Time Slot</label>
                            <p class="border border-[#E2E8F0] bg-slate-50 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700" id="slotFixedText"></p>
                        </div>
                        <div>
                            <label for="safari_guests" class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Guests for Safari</label>
                            <input type="number" id="safari_guests" name="safari_guests" min="1" value="1"
                                   class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] rounded-xl px-3 py-2 text-xs font-semibold text-[#0F172A] bg-white outline-none">
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 font-medium">
                        Safari Total: <span id="pkgTotal" class="font-black text-[#C2410C]">-</span>
                    </p>
                </div>
            </div>

            <!-- 4. Meal Plan -->
            <div data-reveal data-reveal-delay="200" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 sm:p-8 space-y-4 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                    <h2 class="font-black text-sm text-[#0F172A] uppercase tracking-wider">4. Dining &amp; Meal Plans (Optional)</h2>
                </div>

                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label for="meal_plan_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Select Meal Plan</label>
                        <select id="meal_plan_id" name="meal_plan_id" class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none">
                            <option value="">-- No Meal Plan (Room Only) --</option>
                            <?php foreach (\App\Models\MealPlan::allWithMealTime('name ASC') as $mp): ?>
                                <?php if ((float) $mp['base_price_per_person'] <= 0) continue; ?>
                                <option value="<?= (int) $mp['id'] ?>"
                                        data-type="<?= e($mp['plan_type']) ?>"
                                        data-meal="<?= e($mp['meal_name'] ?? '') ?>"
                                        data-time="<?= e((!empty($mp['meal_name']) && !empty($mp['start_time']) && !empty($mp['end_time'])) ? ' (' . $mp['meal_name'] . ' ' . substr((string) $mp['start_time'], 0, 5) . ' - ' . substr((string) $mp['end_time'], 0, 5) . ')' : '') ?>">
                                    <?= e($mp['name']) ?> (<?= lkr((float) $mp['base_price_per_person']) ?>/person<?= $mp['plan_type'] === 'recurring' ? '/night' : '' ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <div id="mealDateField">
                            <label for="meal_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Meal Date</label>
                            <input type="date" id="meal_date" name="meal_date"
                                   <?php if ($checkIn !== '' && $checkOut !== ''): ?>min="<?= e($checkIn) ?>" max="<?= e(date('Y-m-d', strtotime($checkOut . ' -1 day'))) ?>"<?php else: ?>min="<?= e(date('Y-m-d')) ?>"<?php endif; ?>
                                   class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none">
                        </div>
                        <div id="mealRecurringNote" class="hidden">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Coverage</label>
                            <p class="border border-[#E2E8F0] bg-slate-50 rounded-2xl px-4 py-2.5 text-xs font-semibold text-slate-700">
                                Applied every night of stay<span id="mealTimeText"></span>
                            </p>
                        </div>
                    </div>
                    <div>
                        <label for="meal_guests" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Guests for Dining</label>
                        <input type="number" id="meal_guests" name="meal_guests" min="1" max="<?= $guests ?>" value="<?= $guests ?>"
                               class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none">
                    </div>
                </div>
            </div>

            <!-- 5. Payment & Direct Check-in -->
            <div data-reveal data-reveal-delay="250" class="bg-white rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] p-6 sm:p-8 space-y-4 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#F68A1E]"></span>
                    <h2 class="font-black text-sm text-[#0F172A] uppercase tracking-wider">5. Payment Collection &amp; Confirmation</h2>
                </div>

                <div class="grid md:grid-cols-2 gap-4 items-center">
                    <div>
                        <label for="payment_method" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Deposit Payment Method *</label>
                        <select id="payment_method" name="payment_method" class="w-full border border-[#E2E8F0] focus:border-[#F68A1E] rounded-2xl px-4 py-2.5 text-xs font-semibold text-[#0F172A] bg-[#F8FAFC] outline-none">
                            <option value="cash">💵 Cash Settlement at Desk</option>
                            <option value="card">💳 Credit/Debit Card POS</option>
                        </select>
                    </div>
                    <div class="p-4 rounded-2xl bg-[#FFFBF5] border border-[#FED7AA]/60 text-xs text-[#C2410C]">
                        <p class="font-bold">Standard Deposit Policy</p>
                        <p class="text-[11px] text-slate-600 mt-0.5">A minimum <?= (float) settings('deposit_percentage', 30) ?>% deposit is required at check-in. The remaining balance will settle at check-out.</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-sm px-8 py-4 rounded-2xl shadow-lg shadow-orange-500/25 hover:shadow-xl hover:scale-105 active:scale-95 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                    <span>Confirm &amp; Create Walk-in Booking</span>
                </button>
            </div>
        </form>

    </div>
</div>

<script>
(function () {
    const cards = document.querySelectorAll('.safari-pkg-card');
    const details = document.getElementById('pkgDetails');
    const pkgName = document.getElementById('pkgName');
    const pkgDesc = document.getElementById('pkgDesc');
    const pkgDuration = document.getElementById('pkgDuration');
    const pkgTotal = document.getElementById('pkgTotal');
    const safariDate = document.getElementById('safari_date');
    const safariGuests = document.getElementById('safari_guests');
    const stayGuests = document.getElementById('number_of_guests');
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const slotField = document.getElementById('slotField');
    const slotFixed = document.getElementById('slotFixed');
    const slotFixedText = document.getElementById('slotFixedText');
    const slotSelect = document.getElementById('time_slot_id');
    const mealSelect = document.getElementById('meal_plan_id');
    const mealDate = document.getElementById('meal_date');
    const mealDateField = document.getElementById('mealDateField');
    const mealRecurringNote = document.getElementById('mealRecurringNote');
    const mealTimeText = document.getElementById('mealTimeText');
    const mealGuests = document.getElementById('meal_guests');
    const currency = '<?= e(settings('currency', 'LKR')) ?>';
    const walkinBase = '<?= url('/staff/front_office/walkin') ?>';
    const hiddenCheckIn = document.getElementById('hiddenCheckIn');
    const hiddenCheckOut = document.getElementById('hiddenCheckOut');
    const hiddenGuests = document.getElementById('hiddenGuests');

    function syncHidden() {
        if (hiddenCheckIn) {
            hiddenCheckIn.value = checkIn.value;
            hiddenCheckOut.value = checkOut.value;
            hiddenGuests.value = stayGuests.value;
        }
    }

    function showTents() {
        if (!checkIn.value || !checkOut.value) {
            alert('Please choose check-in and check-out dates first.');
            return;
        }
        if (checkOut.value <= checkIn.value) {
            alert('Check-out must be after check-in.');
            return;
        }
        const g = parseInt(stayGuests.value, 10) || 1;
        window.location.href = walkinBase + '?check_in=' + encodeURIComponent(checkIn.value) +
            '&check_out=' + encodeURIComponent(checkOut.value) + '&guests=' + g;
    }

    function toYmd(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return y + '-' + m + '-' + day;
    }

    function fmt(n) {
        const v = Math.round(Number(n));
        return currency + ' ' + v.toLocaleString('en-US');
    }

    function refresh() {
        const checked = document.querySelector('.pkg-radio:checked');
        if (!checked) {
            details.classList.add('hidden');
            return;
        }
        details.classList.remove('hidden');
        pkgName.textContent = checked.dataset.name;
        pkgDesc.textContent = checked.dataset.desc;
        pkgDuration.textContent = '⏱ ' + checked.dataset.duration;
        pkgTotal.textContent = fmt(checked.dataset.price * (parseInt(safariGuests.value, 10) || 1)) + ' (' + fmt(checked.dataset.price) + ' × ' + (parseInt(safariGuests.value, 10) || 1) + ')';

        const fixedSlotId = parseInt(checked.dataset.slotId, 10) || 0;
        if (fixedSlotId > 0) {
            slotSelect.value = String(fixedSlotId);
            slotFixedText.textContent = checked.dataset.slotLabel || 'Fixed slot';
            slotSelect.required = false;
            slotField.classList.add('hidden');
            slotFixed.classList.remove('hidden');
        } else {
            slotSelect.required = false;
            slotField.classList.remove('hidden');
            slotFixed.classList.add('hidden');
        }

        if (checkIn.value && checkOut.value) {
            safariDate.min = checkIn.value;
            const last = new Date(checkOut.value);
            last.setDate(last.getDate() - 1);
            safariDate.max = toYmd(last);
            mealDate.min = checkIn.value;
            mealDate.max = toYmd(last);
        }
        const maxGuests = parseInt(stayGuests.value, 10) || 1;
        safariGuests.max = maxGuests;
        if (parseInt(safariGuests.value, 10) > maxGuests) {
            safariGuests.value = maxGuests;
        }
        mealGuests.max = maxGuests;
        if (parseInt(mealGuests.value, 10) > maxGuests) {
            mealGuests.value = maxGuests;
        }
    }

    cards.forEach(function (card) {
        const radio = card.querySelector('.pkg-radio');
        radio.addEventListener('change', function () {
            cards.forEach(function (c) {
                c.classList.remove('border-[#F68A1E]', 'bg-[#FFFBF5]', 'ring-2', 'ring-[#FED7AA]');
                c.querySelector('.pkg-check').classList.remove('text-[#F68A1E]');
                c.querySelector('.pkg-check').classList.add('text-slate-300');
            });
            card.classList.add('border-[#F68A1E]', 'bg-[#FFFBF5]', 'ring-2', 'ring-[#FED7AA]');
            card.querySelector('.pkg-check').classList.remove('text-slate-300');
            card.querySelector('.pkg-check').classList.add('text-[#F68A1E]');
            refresh();
        });
    });

    document.querySelectorAll('.tent-type-radio').forEach(function (radio) {
        radio.addEventListener('change', function () {
            const ci = checkIn.value;
            const co = checkOut.value;
            const g = parseInt(stayGuests.value, 10) || 1;
            window.location.href = walkinBase + '?check_in=' + encodeURIComponent(ci) +
                '&check_out=' + encodeURIComponent(co) + '&guests=' + g + '&tent_type=' + radio.dataset.id;
        });
    });

    function refreshMeal() {
        const opt = mealSelect.options[mealSelect.selectedIndex];
        if (!opt || opt.value === '') {
            mealDateField.classList.remove('hidden');
            mealRecurringNote.classList.add('hidden');
            mealDate.required = false;
            return;
        }
        const isOneTime = opt.dataset.type === 'one_time';
        mealDate.required = isOneTime;
        mealDateField.classList.toggle('hidden', !isOneTime);
        mealRecurringNote.classList.toggle('hidden', isOneTime);
        mealTimeText.textContent = opt.dataset.time || '';
        if (!isOneTime) {
            mealDate.value = '';
        }
    }

    mealSelect.addEventListener('change', refreshMeal);
    refreshMeal();

    [safariGuests, stayGuests, checkIn, checkOut, mealGuests].forEach(function (el) {
        el.addEventListener('input', function () {
            refresh();
            syncHidden();
        });
    });
    document.getElementById('showTentsBtn').addEventListener('click', showTents);
    refresh();
})();
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>