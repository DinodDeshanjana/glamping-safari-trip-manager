<?php
/**
 * Modern Front Office Booking Search & Directory View
 * Brand: Yala Glamping
 * Primary Brand Color: #F68A1E (Sunset Orange / Safari Amber)
 * Complementary Palette: Deep Charcoal Slate (#0F172A), Clean Slate Canvas (#F8FAFC)
 */
include __DIR__ . '/../../layouts/header.php';
?>

<div class="min-h-screen bg-[#F8FAFC] pb-16 pt-8 text-[#0F172A]">
    <div class="max-w-[1650px] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Strip -->
        <div data-reveal class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3.5">
                <div class="w-13 h-13 rounded-2xl bg-[#FFF7ED] text-[#F68A1E] border border-[#FED7AA]/60 flex items-center justify-center shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[28px]">search_check</span>
                </div>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-2xl sm:text-3xl font-black text-[#0F172A] font-display tracking-tight leading-tight">Search Bookings &amp; Directory</h1>
                        <span class="px-2.5 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Live Lookup
                        </span>
                    </div>
                    <p class="text-sm sm:text-base text-slate-500 font-medium mt-0.5">Find reservations by reference, guest name, email, phone, or tent suite number</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="<?= url('/staff/front_office/arrivals') ?>" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-sm transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[18px]">flight_land</span>
                    <span>Arrivals</span>
                </a>
                <a href="<?= url('/staff/front_office/in-house') ?>" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#F8FAFC] hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] border border-[#E2E8F0] hover:border-[#FED7AA] font-bold text-sm transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[18px]">bed</span>
                    <span>In-House</span>
                </a>
                <a href="<?= url('/staff/front_office/walkin') ?>" class="inline-flex items-center gap-1.5 bg-[#F68A1E] hover:bg-[#E57B10] text-white font-bold text-sm px-5 py-2.5 rounded-full shadow-md shadow-orange-500/20 hover:scale-105 active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[18px]">person_add</span>
                    <span>+ Walk-in Booking</span>
                </a>
            </div>
        </div>

        <!-- Search & Filter Card -->
        <div data-reveal data-reveal-delay="50" class="bg-white rounded-3xl p-6 sm:p-7 shadow-[0_8px_30px_rgba(15,23,42,0.03)] border border-[#E2E8F0] space-y-4">
            <form method="get" action="<?= url('/staff/front_office/search') ?>" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-[22px]">search</span>
                    <input type="text" id="q" name="q" value="<?= e($query) ?>" autofocus
                           placeholder="Search booking reference (e.g. BKG-...), guest name, email, phone, or tent suite..."
                           class="w-full pl-12 pr-4 py-3.5 rounded-2xl bg-[#F8FAFC] hover:bg-[#FFF7ED]/30 focus:bg-white border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-3 focus:ring-orange-100 text-sm font-semibold text-[#0F172A] placeholder:text-slate-400 outline-none transition-all shadow-xs">
                    <?php if ($query !== ''): ?>
                        <a href="<?= url('/staff/front_office/search') ?>" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-1">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="flex items-center gap-2">
                    <select name="status" onchange="this.form.submit()"
                            class="px-4 py-3.5 rounded-2xl bg-[#F8FAFC] border border-[#E2E8F0] focus:border-[#F68A1E] focus:ring-3 focus:ring-orange-100 text-sm font-bold text-[#0F172A] outline-none transition-all shadow-xs cursor-pointer">
                        <option value="" <?= ($statusFilter ?? '') === '' ? 'selected' : '' ?>>All Statuses</option>
                        <option value="confirmed" <?= ($statusFilter ?? '') === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                        <option value="payment_verified" <?= ($statusFilter ?? '') === 'payment_verified' ? 'selected' : '' ?>>Payment Verified</option>
                        <option value="checked_in" <?= ($statusFilter ?? '') === 'checked_in' ? 'selected' : '' ?>>Checked In (In-House)</option>
                        <option value="checked_out" <?= ($statusFilter ?? '') === 'checked_out' ? 'selected' : '' ?>>Checked Out</option>
                        <option value="pending" <?= ($statusFilter ?? '') === 'pending' ? 'selected' : '' ?>>Pending</option>
                    </select>

                    <button type="submit" class="inline-flex items-center justify-center gap-2 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-sm px-6 py-3.5 rounded-2xl shadow-md transition-all hover:scale-105 active:scale-95 cursor-pointer shrink-0">
                        <span class="material-symbols-outlined text-[18px]">search</span>
                        <span>Search</span>
                    </button>
                </div>
            </form>

            <!-- Quick Filter Chips -->
            <div class="flex flex-wrap items-center gap-2 pt-1 border-t border-slate-100">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mr-1">Quick Filters:</span>
                <a href="<?= url('/staff/front_office/search') ?>" class="px-3 py-1 rounded-full text-xs font-bold transition-all <?= ($statusFilter ?? '') === '' && $query === '' ? 'bg-[#0F172A] text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-600' ?>">All Recent</a>
                <a href="<?= url('/staff/front_office/search?status=checked_in') ?>" class="px-3 py-1 rounded-full text-xs font-bold transition-all <?= ($statusFilter ?? '') === 'checked_in' ? 'bg-sky-600 text-white' : 'bg-sky-50 text-sky-700 hover:bg-sky-100' ?>">Currently In-House</a>
                <a href="<?= url('/staff/front_office/search?status=confirmed') ?>" class="px-3 py-1 rounded-full text-xs font-bold transition-all <?= ($statusFilter ?? '') === 'confirmed' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' ?>">Ready for Check-In</a>
                <a href="<?= url('/staff/front_office/search?status=checked_out') ?>" class="px-3 py-1 rounded-full text-xs font-bold transition-all <?= ($statusFilter ?? '') === 'checked_out' ? 'bg-slate-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">Checked Out</a>
            </div>
        </div>

        <!-- Search Results List / Recent Bookings Stream -->
        <div data-reveal data-reveal-delay="100" class="bg-white rounded-3xl shadow-[0_12px_40px_rgba(15,23,42,0.03)] border border-[#E2E8F0] overflow-hidden">
            
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-linear-to-r from-orange-50/30 to-white">
                <div class="flex items-center gap-2.5">
                    <span class="w-3 h-3 rounded-full bg-[#F68A1E]"></span>
                    <h2 class="text-base sm:text-lg font-black text-[#0F172A]">
                        <?= $query !== '' ? 'Search Results for "' . e($query) . '"' : 'Recent Reservations Stream' ?>
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                        <?= count($results) ?> Found
                    </span>
                </div>
                <?php if ($query !== ''): ?>
                    <a href="<?= url('/staff/front_office/search') ?>" class="text-xs font-bold text-[#C2410C] hover:underline flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                        <span>Clear Search Query</span>
                    </a>
                <?php endif; ?>
            </div>

            <?php if ($results === []): ?>
                <div class="p-16 text-center space-y-3">
                    <div class="w-16 h-16 rounded-full bg-orange-50 text-[#F68A1E] flex items-center justify-center mx-auto mb-2">
                        <span class="material-symbols-outlined text-[32px]">manage_search</span>
                    </div>
                    <h3 class="text-lg font-black text-[#0F172A]">No Matching Bookings Found</h3>
                    <p class="text-sm text-slate-500 max-w-md mx-auto">We couldn't find any reservations matching your search criteria. Try searching by booking reference, guest surname, email, or telephone number.</p>
                    <div class="pt-2">
                        <a href="<?= url('/staff/front_office/search') ?>" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-[#0F172A] text-white text-xs font-bold hover:bg-[#1E293B] transition-all">
                            <span>View All Recent Bookings</span>
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-[#F8FAFC] text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-5 py-3.5">Booking Ref</th>
                                <th class="px-4 py-3.5">Guest &amp; Contacts</th>
                                <th class="px-4 py-3.5">Tent Suite</th>
                                <th class="px-4 py-3.5">Stay Itinerary</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-4 py-3.5 text-right">Balance Due</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            <?php foreach ($results as $b): 
                                $status = (string) $b['status'];
                                $isPaid = (float) $b['balance_amount'] <= 0;
                            ?>
                                <tr class="hover:bg-[#FFFBF5]/60 transition-colors">
                                    
                                    <!-- Booking Ref -->
                                    <td class="px-5 py-4">
                                        <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>" class="font-mono font-black text-sm text-[#C2410C] hover:underline block">
                                            <?= e($b['booking_reference']) ?>
                                        </a>
                                        <span class="text-[11px] text-slate-400">ID #<?= (int) $b['id'] ?></span>
                                    </td>

                                    <!-- Guest Details -->
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full bg-orange-100 text-[#C2410C] font-bold text-xs flex items-center justify-center shrink-0">
                                                <?= strtoupper(substr($b['full_name'] ?? 'G', 0, 1)) ?>
                                            </div>
                                            <div>
                                                <span class="font-extrabold text-[#0F172A] block"><?= e($b['full_name']) ?></span>
                                                <span class="text-xs text-slate-500 block"><?= e($b['email']) ?></span>
                                                <?php if (!empty($b['phone'])): ?>
                                                    <span class="text-[11px] text-slate-400"><?= e($b['phone']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Tent -->
                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center gap-1 font-bold text-xs px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 border border-slate-200">
                                            <span class="material-symbols-outlined text-[14px]">cottage</span>
                                            <span>Tent <?= e($b['tent_number'] ?? 'Unassigned') ?></span>
                                        </span>
                                        <span class="text-[11px] text-slate-500 block mt-1"><?= e($b['tent_type_name']) ?></span>
                                    </td>

                                    <!-- Stay Dates -->
                                    <td class="px-4 py-4">
                                        <div class="font-medium text-xs text-[#0F172A]">
                                            <?= e(format_date($b['check_in'])) ?> &rarr; <?= e(format_date($b['check_out'])) ?>
                                        </div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">
                                            <?= nights_between($b['check_in'], $b['check_out']) ?> Nights &middot; <?= (int) ($b['number_of_guests'] ?? 2) ?> Guests
                                        </div>
                                    </td>

                                    <!-- Status Badge -->
                                    <td class="px-4 py-4">
                                        <?php if (in_array($status, ['confirmed', 'payment_verified'], true)): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                <span>Confirmed</span>
                                            </span>
                                        <?php elseif ($status === 'checked_in'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                                                <span>In-House</span>
                                            </span>
                                        <?php elseif ($status === 'checked_out'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                                <span>Checked Out</span>
                                            </span>
                                        <?php elseif ($status === 'pending'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                <span>Pending</span>
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                                <span><?= e(ucwords(str_replace('_', ' ', $status))) ?></span>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Balance Amount -->
                                    <td class="px-4 py-4 text-right font-black">
                                        <?php if ($isPaid): ?>
                                            <span class="text-emerald-700 font-bold text-xs bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">Paid In Full</span>
                                        <?php else: ?>
                                            <span class="text-rose-600 font-black text-sm"><?= lkr((float) $b['balance_amount']) ?></span>
                                            <span class="text-[10px] text-slate-400 block font-normal">Pending</span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Action Buttons -->
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="<?= url('/staff/front_office/booking/' . (int) $b['id']) ?>"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-[#FFF7ED] text-slate-700 hover:text-[#C2410C] font-bold text-xs transition-colors">
                                                <span>View</span>
                                            </a>

                                            <?php if (in_array($status, ['confirmed', 'payment_verified'], true)): ?>
                                                <a href="<?= url('/staff/front_office/check_in/' . (int) $b['id']) ?>"
                                                   class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all">
                                                    <span class="material-symbols-outlined text-[15px]">how_to_reg</span>
                                                    <span>Check In</span>
                                                </a>
                                            <?php elseif ($status === 'checked_in'): ?>
                                                <a href="<?= url('/staff/front_office/check_out/' . (int) $b['id']) ?>"
                                                   class="inline-flex items-center gap-1 bg-[#F68A1E] hover:bg-[#E57B10] text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all">
                                                    <span class="material-symbols-outlined text-[15px]">logout</span>
                                                    <span>Check Out</span>
                                                </a>
                                            <?php elseif ($status === 'checked_out'): ?>
                                                <a href="<?= url('/staff/front_office/invoice/' . (int) $b['id']) ?>"
                                                   class="inline-flex items-center gap-1 bg-[#0F172A] hover:bg-[#1E293B] text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-xs transition-all">
                                                    <span class="material-symbols-outlined text-[15px]">receipt_long</span>
                                                    <span>Invoice</span>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
