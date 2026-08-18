<?php include __DIR__ . '/../layouts/header.php'; ?>

<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-safari-800">Step 4 - Guest Details</h1>
        <div class="flex items-center gap-1 text-xs mt-3 text-stone-500">
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">1 Tent &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">2 Safari &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">3 Meals &#10003;</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-safari-600 text-white px-3 py-1 rounded-full">4 Guests</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">5 Review</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">6 Pay</span>
            <span class="px-1">&#8594;</span>
            <span class="bg-stone-200 px-3 py-1 rounded-full">7 Done</span>
        </div>
        <p class="text-sm text-stone-500 mt-3">
            Please provide details for all <strong><?= (int) $booking['number_of_guests'] ?></strong> guest(s)
            on booking <?= e($booking['booking_reference']) ?>.
        </p>
    </div>

    <form method="post" action="<?= url('/booking/step4') ?>" class="space-y-6">
        <?= csrf_field() ?>

        <?php for ($i = 0; $i < (int) $booking['number_of_guests']; $i++):
            $g = $existingGuests[$i] ?? null;
            ?>
            <div class="bg-white rounded-xl shadow border border-stone-200 p-6">
                <h2 class="font-bold text-safari-800 mb-4">Guest <?= $i + 1 ?></h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label for="guest_name_<?= $i ?>" class="block text-sm font-medium mb-1">Full name *</label>
                        <input type="text" id="guest_name_<?= $i ?>" name="guest_name_<?= $i ?>" required
                               value="<?= e($g['full_name'] ?? '') ?>"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label for="guest_document_type_<?= $i ?>" class="block text-sm font-medium mb-1">Document type</label>
                        <select id="guest_document_type_<?= $i ?>" name="guest_document_type_<?= $i ?>" class="w-full border border-stone-300 rounded-lg px-3 py-2">
                            <?php foreach (['NIC', 'Passport', 'Driving License', 'Other'] as $doc): ?>
                                <option value="<?= e($doc) ?>" <?= ($g['document_type'] ?? 'Passport') === $doc ? 'selected' : '' ?>><?= e($doc) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="guest_document_number_<?= $i ?>" class="block text-sm font-medium mb-1">Document number</label>
                        <input type="text" id="guest_document_number_<?= $i ?>" name="guest_document_number_<?= $i ?>"
                               value="<?= e($g['document_number'] ?? '') ?>"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label for="guest_nationality_<?= $i ?>" class="block text-sm font-medium mb-1">Nationality</label>
                        <input type="text" id="guest_nationality_<?= $i ?>" name="guest_nationality_<?= $i ?>"
                               value="<?= e($g['nationality'] ?? '') ?>"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label for="guest_dob_<?= $i ?>" class="block text-sm font-medium mb-1">Date of birth</label>
                        <input type="date" id="guest_dob_<?= $i ?>" name="guest_dob_<?= $i ?>"
                               value="<?= e($g['date_of_birth'] ?? '') ?>"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label for="guest_dietary_<?= $i ?>" class="block text-sm font-medium mb-1">Dietary notes</label>
                        <input type="text" id="guest_dietary_<?= $i ?>" name="guest_dietary_<?= $i ?>"
                               placeholder="e.g. Vegetarian, Vegan, Allergies"
                               value="<?= e($g['dietary_notes'] ?? '') ?>"
                               class="w-full border border-stone-300 rounded-lg px-3 py-2">
                    </div>
                </div>
            </div>
        <?php endfor; ?>

        <div class="flex justify-between">
            <a href="<?= url('/booking/step3') ?>" class="text-safari-600 font-semibold hover:underline py-3">&larr; Back to Meals</a>
            <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-safari-900 font-bold px-8 py-3 rounded-lg">
                Continue to Review &rarr;
            </button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>