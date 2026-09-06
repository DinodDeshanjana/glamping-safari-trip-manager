<!-- About Us / Our Story Detailed Modal -->
<div id="aboutStoryModal" class="fixed inset-0 z-[100] hidden overflow-y-auto" aria-labelledby="aboutStoryModalTitle" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div id="aboutStoryModalBackdrop" class="fixed inset-0 bg-black/60 backdrop-blur-md transition-opacity opacity-0 duration-300"></div>

    <!-- Modal Dialog -->
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6 text-center">
        <div id="aboutStoryModalContainer" class="relative w-full max-w-3xl transform overflow-hidden rounded-[32px] bg-white text-left align-middle shadow-2xl transition-all duration-300 opacity-0 scale-95 border border-stone-200">
            
            <!-- Modal Header with Cover Banner -->
            <div class="relative h-48 sm:h-64 w-full overflow-hidden bg-stone-900">
                <img src="<?= url('/assets/images/Background14.jpg') ?>" alt="Yala Wilderness Glamping Sanctuary" class="w-full h-full object-cover opacity-85" />
                <div class="absolute inset-0 bg-gradient-to-t from-stone-900 via-stone-900/40 to-transparent"></div>
                
                <!-- Close Button -->
                <button type="button" id="closeAboutStoryModalBtn" class="absolute top-4 right-4 z-10 w-10 h-10 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center backdrop-blur-md border border-white/20 transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-xl">close</span>
                </button>

                <!-- Title Overlay -->
                <div class="absolute bottom-6 left-6 right-6 text-white">
                    <span class="inline-flex items-center gap-2 bg-[#F68A1E] text-white font-extrabold text-[11px] uppercase tracking-wider px-3 py-1 rounded-full mb-2">
                        Est. Yala 2018
                    </span>
                    <h3 id="aboutStoryModalTitle" class="font-display text-2xl sm:text-3xl font-extrabold leading-tight">
                        Our Story & Wilderness Heritage
                    </h3>
                </div>
            </div>

            <!-- Modal Content Body -->
            <div class="p-6 sm:p-8 space-y-6 max-h-[60vh] overflow-y-auto custom-scrollbar">
                
                <!-- Introduction -->
                <div>
                    <h4 class="font-display text-lg font-bold text-stone-900 mb-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#F68A1E]">park</span>
                        Born in the Untamed Wild
                    </h4>
                    <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                        Yala Glamping was born in 2018 out of a deep reverence for Sri Lanka's wildlife and a vision to reimagine safari accommodation. Situated on the buffer zone of Yala National Park, our sanctuary provides guests with front-row seats to nature while ensuring the ecosystem remains pristine and untouched.
                    </p>
                </div>

                <!-- Eco Architecture & Low Footprint -->
                <div class="p-5 rounded-2xl bg-stone-50 border border-stone-200/80">
                    <h4 class="font-display text-base font-bold text-stone-900 mb-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#F68A1E]">nature</span>
                        Elevated Eco-Architecture
                    </h4>
                    <p class="text-stone-600 text-sm leading-relaxed mb-3">
                        All our luxury canvas pavilions are constructed on elevated hardwood timber platforms without permanent concrete foundations. This design ensures that wild animals—from Sri Lankan elephants to deer—can freely roam through traditional wildlife migration corridors underneath our structures without disruption.
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2">
                        <div class="bg-white p-3 rounded-xl border border-stone-200/60 text-center">
                            <span class="block text-[#F68A1E] font-bold text-lg">100%</span>
                            <span class="text-[11px] text-stone-500 font-semibold">Solar Powered</span>
                        </div>
                        <div class="bg-white p-3 rounded-xl border border-stone-200/60 text-center">
                            <span class="block text-[#F68A1E] font-bold text-lg">0%</span>
                            <span class="text-[11px] text-stone-500 font-semibold">Single-Use Plastic</span>
                        </div>
                        <div class="bg-white p-3 rounded-xl border border-stone-200/60 text-center col-span-2 sm:col-span-1">
                            <span class="block text-[#F68A1E] font-bold text-lg">100%</span>
                            <span class="text-[11px] text-stone-500 font-semibold">Rainwater Recycled</span>
                        </div>
                    </div>
                </div>

                <!-- Conservation Pledge -->
                <div>
                    <h4 class="font-display text-lg font-bold text-stone-900 mb-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#F68A1E]">security</span>
                        The Yala Wildlife Pledge
                    </h4>
                    <p class="text-stone-600 text-sm sm:text-base leading-relaxed">
                        We actively partner with local wildlife authorities and naturalists to protect Yala's apex predators, particularly the elusive Sri Lankan Leopard (*Panthera pardus kotiya*). 5% of every booking directly funds anti-poaching patrols, camera-trap research, and habitat reforestation.
                    </p>
                </div>

                <!-- Our Guide & Naturalist Team -->
                <div class="border-t border-stone-200 pt-5">
                    <h4 class="font-display text-base font-bold text-stone-900 mb-3 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#F68A1E]">badge</span>
                        Expert Trackers & Naturalists
                    </h4>
                    <p class="text-stone-600 text-sm leading-relaxed">
                        Our safaris are led by native wildlife trackers who have spent decades deciphering the signals of Yala. Equipped with deep knowledge of animal behavior, tracking techniques, and photography angles, they guarantee an informative and respectful safari experience.
                    </p>
                </div>

            </div>

            <!-- Modal Footer -->
            <div class="p-6 bg-stone-50 border-t border-stone-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-xs text-stone-500 font-semibold">
                    <span class="material-symbols-outlined text-[#F68A1E] text-base">verified</span>
                    Certified Luxury Eco-Lodge • Sri Lanka Tourism Bureau
                </div>
                <button type="button" id="closeAboutStoryModalFooterBtn" class="w-full sm:w-auto px-6 py-2.5 rounded-full bg-stone-900 hover:bg-[#F68A1E] text-white font-bold text-xs transition-colors cursor-pointer">
                    Close Story
                </button>
            </div>

        </div>
    </div>
</div>
