<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">

    <!-- Flash Messages (success / error / warning / info) -->
    <?php include __DIR__ . '/_flash.php'; ?>

    <!-- Stepper Navigation -->
    <?php
    $activeStep = 4;
    include __DIR__ . '/_booking_stepper.php';
    ?>

    <!-- Header & Trip Context -->
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 p-4 sm:p-6 mb-6 sm:mb-8 shadow-[0_4px_25px_rgba(15,23,42,0.02)]">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 flex-wrap mb-1.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200/80 text-[#C2410C] text-[11px] font-extrabold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F68A1E] animate-pulse"></span> Step 3 of 4 &bull; Guest Details
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-sky-50 border border-sky-200 text-sky-800 text-[11px] font-bold">
                        <span class="material-symbols-outlined text-[14px]">badge</span> Official Registration
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] font-display tracking-tight leading-tight">
                    Guest Identification &amp; Information
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                    Please provide registration details for all <strong><?= (int) $booking['number_of_guests'] ?></strong> guest(s) staying in the tent suite.
                </p>
            </div>

            <div class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200 text-slate-800 text-xs font-semibold shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[#F68A1E] text-[18px]">group</span>
                <span><strong><?= (int) $booking['number_of_guests'] ?> Guest<?= (int) $booking['number_of_guests'] > 1 ? 's' : '' ?></strong> Registered</span>
            </div>
        </div>
    </div>

    <form method="post" action="<?= url('/booking/step4') ?>" class="space-y-6">
        <?= csrf_field() ?>

        <?php for ($i = 0; $i < (int) $booking['number_of_guests']; $i++):
            $g = $existingGuests[$i] ?? null;
            $isPrimary = ($i === 0);
            if ($isPrimary && (empty($g['full_name']))) {
                $authUser = auth_user();
                $cust = \App\Models\Customer::findByUserId((int) auth_id()) ?? [];
                $g = [
                    'full_name' => $authUser['full_name'] ?? '',
                    'document_type' => 'Passport',
                    'document_number' => $cust['passport_number'] ?? '',
                    'nationality' => $cust['nationality'] ?? '',
                    'date_of_birth' => '',
                    'dietary_notes' => '',
                ];
            }
            ?>
            <div class="bg-white rounded-[28px] shadow-sm border border-stone-200/80 p-6 sm:p-8 relative overflow-hidden">
                <!-- Top Accent -->
                <div class="flex items-center justify-between gap-3 mb-6 pb-4 border-b border-stone-100">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-2xl <?= $isPrimary ? 'bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]' : 'bg-stone-100 text-stone-700 border border-stone-200' ?> flex items-center justify-center font-bold text-sm">
                            #<?= $i + 1 ?>
                        </span>
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-[#0F172A] font-display">
                                <?= $isPrimary ? 'Primary Guest / Lead Booker' : 'Guest ' . ($i + 1) . ' Details' ?>
                            </h2>
                            <p class="text-xs text-stone-500 font-medium">
                                <?= $isPrimary ? 'Main contact person for this reservation' : 'Accompanying party member' ?>
                            </p>
                        </div>
                    </div>

                    <?php if ($isPrimary): ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold whitespace-nowrap">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Lead Guest
                        </span>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <div class="sm:col-span-2">
                        <label for="guest_name_<?= $i ?>" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Full Legal Name *
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">person</span>
                            <input type="text" id="guest_name_<?= $i ?>" name="guest_name_<?= $i ?>" required
                                   value="<?= e($g['full_name'] ?? '') ?>"
                                   placeholder="As written on passport or national ID"
                                   class="w-full bg-[#F8FAFC] border border-slate-200 rounded-2xl pl-10 pr-3.5 py-3 text-sm font-semibold text-slate-900 outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10">
                        </div>
                    </div>

                    <div>
                        <label for="guest_document_type_<?= $i ?>" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Identification Document
                        </label>
                        <select id="guest_document_type_<?= $i ?>" name="guest_document_type_<?= $i ?>"
                                class="w-full bg-[#F8FAFC] border border-slate-200 rounded-2xl px-3.5 py-3 text-sm font-semibold text-slate-900 outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10">
                            <?php foreach (['Passport', 'NIC', 'Driving License', 'Other'] as $doc): ?>
                                <option value="<?= e($doc) ?>" <?= ($g['document_type'] ?? 'Passport') === $doc ? 'selected' : '' ?>><?= e($doc) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="guest_document_number_<?= $i ?>" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Document Number
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">badge</span>
                            <input type="text" id="guest_document_number_<?= $i ?>" name="guest_document_number_<?= $i ?>"
                                   value="<?= e($g['document_number'] ?? '') ?>"
                                   placeholder="e.g. N1234567"
                                   class="w-full bg-[#F8FAFC] border border-slate-200 rounded-2xl pl-10 pr-3.5 py-3 text-sm font-semibold text-slate-900 outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10">
                        </div>
                    </div>

                    <div>
                        <label for="guest_nationality_<?= $i ?>" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Nationality / Country
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">public</span>
                            <input type="text" id="guest_nationality_<?= $i ?>" name="guest_nationality_<?= $i ?>"
                                   value="<?= e($g['nationality'] ?? '') ?>"
                                   placeholder="e.g. Sri Lankan, British, German"
                                   class="w-full bg-[#F8FAFC] border border-slate-200 rounded-2xl pl-10 pr-3.5 py-3 text-sm font-semibold text-slate-900 outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10">
                        </div>
                    </div>

                    <div>
                        <label for="guest_dob_<?= $i ?>" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Date of Birth
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">cake</span>
                            <input type="date" id="guest_dob_<?= $i ?>" name="guest_dob_<?= $i ?>"
                                   value="<?= e($g['date_of_birth'] ?? '') ?>"
                                   class="w-full bg-[#F8FAFC] border border-slate-200 rounded-2xl pl-10 pr-3.5 py-2.5 text-sm font-semibold text-slate-900 outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10">
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="guest_dietary_<?= $i ?>" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Dietary Notes &amp; Special Requests
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">nutrition</span>
                            <input type="text" id="guest_dietary_<?= $i ?>" name="guest_dietary_<?= $i ?>"
                                   placeholder="e.g. Vegetarian, Nut Allergy, Gluten-Free, Anniversary Celebration"
                                   value="<?= e($g['dietary_notes'] ?? '') ?>"
                                   class="w-full bg-[#F8FAFC] border border-slate-200 rounded-2xl pl-10 pr-3.5 py-3 text-sm font-semibold text-slate-900 outline-none focus:border-[#F68A1E] focus:bg-white focus:ring-4 focus:ring-orange-500/10">
                        </div>
                    </div>
                </div>
            </div>
        <?php endfor; ?>

        <!-- Navigation Action Bar -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-200/80">
            <a href="<?= url('/booking/step3') ?>" class="inline-flex items-center gap-2 text-slate-600 hover:text-slate-900 font-bold text-sm px-6 py-3 rounded-full hover:bg-slate-100 transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Back to Dining Plans</span>
            </a>

            <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-[#F68A1E] to-[#EA580C] hover:from-[#EA580C] hover:to-[#C2410C] text-white font-extrabold text-sm sm:text-base px-8 py-3.5 rounded-full shadow-lg shadow-orange-500/25 hover:scale-[1.02] active:scale-95 transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap">
                <span>Continue to Review &amp; Breakdown</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </div>
    </form>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
