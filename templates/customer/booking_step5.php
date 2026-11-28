<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">

    <!-- Flash Messages (success / error / warning / info) -->
    <?php include __DIR__ . '/_flash.php'; ?>

    <!-- Stepper Navigation -->
    <?php
    $activeStep = 5;
    include __DIR__ . '/_booking_stepper.php';
    ?>

    <!-- Header & Trip Context -->
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 p-4 sm:p-6 mb-6 sm:mb-8 shadow-[0_4px_25px_rgba(15,23,42,0.02)]">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 flex-wrap mb-1.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200/80 text-[#C2410C] text-[11px] font-extrabold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span> Step 4 of 4 &bull; Review &amp; Confirm
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold">
                        <span class="material-symbols-outlined text-[14px]">receipt_long</span> Pre-Reservation Summary
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] font-display tracking-tight leading-tight">
                    Review Your Luxury Safari Reservation
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                    Please review your selected tent suite, safari expeditions, dining plans, and itemized billing breakdown.
                </p>
            </div>

            <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200 text-slate-800 text-xs font-semibold shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[#F68A1E] text-[18px]">receipt</span>
                <span>Ref: <strong class="font-mono text-slate-900"><?= e($booking['booking_reference']) ?></strong></span>
            </div>
        </div>
    </div>

    <!-- Luxury Itemized Invoice / Breakdown Card -->
    <div class="bg-white rounded-[32px] shadow-[0_12px_45px_rgba(15,23,42,0.06)] border border-stone-200/80 overflow-hidden mb-8">
        
        <!-- Header Banner -->
        <div class="bg-[#0F172A] text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center text-[#F68A1E] shrink-0">
                    <span class="material-symbols-outlined text-[26px]">cabin</span>
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#F6DE95] block mb-0.5">Reservation Summary</span>
                    <h2 class="text-xl sm:text-2xl font-black font-display text-white">
                        <?= e($breakdown['tent']['tent_type_name']) ?>
                    </h2>
                    <p class="text-xs sm:text-sm text-stone-300 mt-1 flex items-center gap-2 flex-wrap">
                        <span><?= e(format_date($booking['check_in'])) ?> &rarr; <?= e(format_date($booking['check_out'])) ?></span>
                        <span class="text-stone-500">&bull;</span>
                        <span><?= (int)$breakdown['nights'] ?> Night<?= (int)$breakdown['nights'] > 1 ? 's' : '' ?></span>
                        <span class="text-stone-500">&bull;</span>
                        <span><?= (int)$booking['number_of_guests'] ?> Guest<?= (int)$booking['number_of_guests'] > 1 ? 's' : '' ?></span>
                    </p>
                </div>
            </div>

            <div class="text-left sm:text-right pt-3 sm:pt-0 border-t sm:border-t-0 border-white/10">
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-stone-400 block">Total Due</span>
                <span class="text-2xl sm:text-3xl font-black font-display text-[#F68A1E]"><?= lkr($breakdown['total']) ?></span>
            </div>
        </div>

        <!-- Breakdown Details -->
        <div class="p-6 sm:p-8 space-y-6">
            
            <!-- Section 1: Itemized Charges Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-stone-200 text-stone-400 text-[11px] uppercase tracking-wider font-extrabold text-left">
                            <th class="pb-3 font-extrabold">Item &amp; Description</th>
                            <th class="pb-3 font-extrabold text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <!-- Accommodation -->
                        <tr>
                            <td class="py-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-xl bg-amber-50 text-[#F68A1E] flex items-center justify-center font-bold shrink-0">
                                        <span class="material-symbols-outlined text-[18px]">cabin</span>
                                    </span>
                                    <div>
                                        <p class="font-bold text-stone-900"><?= e($breakdown['tent']['tent_type_name']) ?> Accommodation</p>
                                        <p class="text-xs text-stone-500 font-medium"><?= (int)$breakdown['nights'] ?> Night<?= (int)$breakdown['nights'] > 1 ? 's' : '' ?> &bull; <?= (int)$booking['number_of_guests'] ?> Guest<?= (int)$booking['number_of_guests'] > 1 ? 's' : '' ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 text-right font-black text-stone-900 text-sm sm:text-base"><?= lkr($breakdown['accommodation']) ?></td>
                        </tr>

                        <!-- Safaris -->
                        <?php if (!empty($breakdown['safaris'])): ?>
                            <?php foreach ($breakdown['safaris'] as $s): ?>
                                <tr class="bg-[#F8FAFC]/60">
                                    <td class="py-3 pl-3 sm:pl-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-7 h-7 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center text-sm shrink-0">
                                                🐆
                                            </span>
                                            <div>
                                                <p class="font-bold text-stone-800 text-xs sm:text-sm"><?= e($s['package']) ?></p>
                                                <p class="text-[11px] text-stone-500 font-medium"><?= e(format_date($s['date'])) ?> &bull; <?= e($s['slot']) ?> &bull; <?= (int)$s['guests'] ?> Guests</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-right font-bold text-stone-800 text-xs sm:text-sm"><?= lkr($s['amount']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($breakdown['safari_total'] > 0): ?>
                                <tr class="bg-[#F8FAFC]">
                                    <td class="py-2.5 pl-3 sm:pl-4 text-xs font-extrabold text-stone-600 uppercase tracking-wider">Safaris Subtotal</td>
                                    <td class="py-2.5 text-right font-black text-stone-900 text-xs sm:text-sm"><?= lkr($breakdown['safari_total']) ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- Meals -->
                        <?php if (!empty($breakdown['meals'])): ?>
                            <?php foreach ($breakdown['meals'] as $m): ?>
                                <tr class="bg-amber-50/20">
                                    <td class="py-3 pl-3 sm:pl-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-7 h-7 rounded-lg bg-orange-50 text-orange-700 flex items-center justify-center text-sm shrink-0">
                                                🍛
                                            </span>
                                            <div>
                                                <p class="font-bold text-stone-800 text-xs sm:text-sm"><?= e($m['plan']) ?></p>
                                                <p class="text-[11px] text-stone-500 font-medium"><?= $m['date'] ? e(format_date($m['date'])) : 'Every night of stay' ?> &bull; <?= (int)$m['guests'] ?> Guests</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-right font-bold text-stone-800 text-xs sm:text-sm"><?= lkr($m['amount']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($breakdown['meal_total'] > 0): ?>
                                <tr class="bg-amber-50/30">
                                    <td class="py-2.5 pl-3 sm:pl-4 text-xs font-extrabold text-stone-600 uppercase tracking-wider">Dining Subtotal</td>
                                    <td class="py-2.5 text-right font-black text-stone-900 text-xs sm:text-sm"><?= lkr($breakdown['meal_total']) ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- Subtotal -->
                        <tr class="border-t-2 border-stone-200">
                            <td class="py-3.5 font-extrabold text-stone-700">Subtotal Before Discounts</td>
                            <td class="py-3.5 text-right font-extrabold text-stone-900"><?= lkr($breakdown['subtotal']) ?></td>
                        </tr>

                        <!-- Discount -->
                        <?php if ($breakdown['discount'] > 0): ?>
                            <tr class="bg-emerald-50/70 text-emerald-800">
                                <td class="py-3 font-bold flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]">sell</span>
                                    <span>Promo Discount applied (<strong><?= e($breakdown['promo']['code']) ?></strong> &bull; <?= (float)($breakdown['promo']['discount_percent'] ?? 10) ?>% Off)</span>
                                </td>
                                <td class="py-3 text-right font-black text-emerald-700 text-sm sm:text-base">-<?= lkr($breakdown['discount']) ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Section 2: Luxury Total & Deposit Cards (Clean, Rounded, No Bleeding Stripes) -->
            <div class="pt-4 border-t-2 border-dashed border-stone-200 space-y-3.5">
                
                <!-- Total Gross Cost Card -->
                <div class="bg-[#FFF7ED] border border-[#FED7AA] rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-4 shadow-sm">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#C2410C] block">Total Gross Booking Cost</span>
                        <span class="text-xs text-stone-600 font-medium">All applicable taxes &amp; resort charges included</span>
                    </div>
                    <span class="text-xl sm:text-2xl font-black font-display text-[#C2410C]"><?= lkr($breakdown['total']) ?></span>
                </div>

                <!-- Deposit & Balance Split Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    
                    <!-- 30% Deposit Payable Now -->
                    <div class="bg-emerald-50/80 border-2 border-emerald-300 rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-sm">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span class="text-xs sm:text-sm font-black text-emerald-950">Deposit Payable Now</span>
                            </div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider bg-emerald-200/80 text-emerald-900 px-2 py-0.5 rounded-full">
                                <?= (float) settings('deposit_percentage', 30) ?>% Required
                            </span>
                        </div>
                        <div class="flex items-end justify-between gap-2 pt-2 border-t border-emerald-200/80">
                            <p class="text-[11px] text-emerald-800 leading-tight">Transferred via bank slip to secure reservation.</p>
                            <span class="text-lg sm:text-xl font-black font-display text-emerald-700 whitespace-nowrap"><?= lkr($breakdown['deposit']) ?></span>
                        </div>
                    </div>

                    <!-- Remaining Balance at Camp -->
                    <div class="bg-[#F8FAFC] border border-slate-200 rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-sm">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-xs sm:text-sm font-bold text-slate-800">Remaining Balance</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider bg-slate-200 text-slate-700 px-2 py-0.5 rounded-full">
                                At Camp
                            </span>
                        </div>
                        <div class="flex items-end justify-between gap-2 pt-2 border-t border-slate-200">
                            <p class="text-[11px] text-slate-500 leading-tight">Payable upon check-in at Yala camp.</p>
                            <span class="text-lg sm:text-xl font-bold font-display text-slate-700 whitespace-nowrap"><?= lkr($breakdown['balance']) ?></span>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Integrated Promo Code Area -->
            <div class="pt-4 border-t border-stone-200/80">
                <form method="post" action="<?= url('/booking/step5') ?>" class="bg-[#F8FAFC] rounded-2xl p-4 sm:p-5 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="apply_promo">

                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#FFF7ED] text-[#F68A1E] flex items-center justify-center font-bold shrink-0 border border-[#FED7AA]">
                            <span class="material-symbols-outlined text-[18px]">redeem</span>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-[#0F172A]">Have a Promotional Code?</p>
                            <p class="text-[11px] text-stone-500">Apply coupon for extra seasonal discounts (e.g. Try <strong class="text-[#F68A1E]">WILD10</strong>).</p>
                        </div>
                    </div>

                    <div class="flex gap-2 w-full sm:w-auto">
                        <input type="text" name="promo_code" value="<?= e($booking['promo_code'] ?? '') ?>"
                               placeholder="e.g. WILD10"
                               class="bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-black uppercase text-slate-900 outline-none focus:border-[#F68A1E] focus:ring-4 focus:ring-orange-500/10 w-full sm:w-36">
                        <button type="submit" class="bg-[#0F172A] hover:bg-[#F68A1E] text-white font-bold text-xs px-5 py-2 rounded-xl transition-colors shadow-sm whitespace-nowrap">
                            Apply
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Navigation Action Bar -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2 mb-8 border-t border-slate-200/80">
        <a href="<?= url('/booking/step4') ?>" class="inline-flex items-center gap-2 text-slate-600 hover:text-slate-900 font-bold text-sm px-6 py-3 rounded-full hover:bg-slate-100 transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Back to Guest Details</span>
        </a>

        <form method="post" action="<?= url('/booking/step5') ?>" class="w-full sm:w-auto">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="confirm">
            <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white font-extrabold text-sm sm:text-base px-9 py-4 rounded-full shadow-lg shadow-orange-500/25 hover:scale-[1.02] active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap">
                <span>Confirm &amp; Proceed to Payment</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </form>
    </div>

    <!-- Trust & Security Badges -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-stone-200 text-xs text-stone-500 text-center">
        <div class="flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-emerald-600 text-[18px]">verified_user</span>
            <span>Guaranteed Camp Inventory</span>
        </div>
        <div class="flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-amber-600 text-[18px]">lock</span>
            <span>Direct Bank Transfer Verification</span>
        </div>
        <div class="flex items-center justify-center gap-2">
            <span class="material-symbols-outlined text-sky-600 text-[18px]">support_agent</span>
            <span>24/7 Dedicated Concierge</span>
        </div>
    </div>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
