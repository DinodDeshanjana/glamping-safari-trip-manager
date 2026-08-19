<?php
/**
 * Shared payment-slip modal.
 * Any <a> with [data-slip-modal] and [data-slip-type="image|pdf"] will open here.
 */
?>
<div id="slipModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Payment slip preview">
    <div id="slipModalBackdrop" class="absolute inset-0 bg-black/60"></div>
    <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="flex items-center justify-between px-5 py-3 border-b border-stone-200">
            <h3 class="font-bold text-safari-800">Payment Slip</h3>
            <button id="slipModalClose" type="button" class="w-8 h-8 grid place-items-center rounded-full text-stone-500 hover:bg-stone-100 hover:text-stone-800 text-xl leading-none" aria-label="Close">×</button>
        </div>
        <div class="flex-1 overflow-auto p-4 bg-stone-100">
            <img id="slipModalImage" src="" alt="Payment slip" class="hidden mx-auto max-h-[75vh] w-auto rounded-lg shadow">
            <iframe id="slipModalFrame" src="" title="Payment slip document" class="hidden w-full h-[75vh] rounded-lg bg-white"></iframe>
        </div>
    </div>
</div>
<script>
(function () {
    'use strict';
    function ready(fn) {
        if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
    }
    ready(function () {
        var modal = document.getElementById('slipModal');
        if (!modal) { return; }
        var img = document.getElementById('slipModalImage');
        var frame = document.getElementById('slipModalFrame');
        var closeBtn = document.getElementById('slipModalClose');
        var backdrop = document.getElementById('slipModalBackdrop');
        var lastFocused = null;

        function openSlip(url, type) {
            img.classList.add('hidden');
            frame.classList.add('hidden');
            if (type === 'image') {
                img.src = url;
                img.classList.remove('hidden');
            } else {
                frame.src = url;
                frame.classList.remove('hidden');
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeSlip() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            img.src = '';
            frame.src = '';
            document.body.style.overflow = '';
            if (lastFocused) { lastFocused.focus(); }
        }

        document.addEventListener('click', function (e) {
            var target = e.target;
            if (!(target instanceof Element)) { return; }
            var link = target.closest('[data-slip-modal]');
            if (!link) { return; }
            e.preventDefault();
            lastFocused = link;
            openSlip(link.getAttribute('href'), link.getAttribute('data-slip-type') || 'image');
        });

        closeBtn.addEventListener('click', closeSlip);
        backdrop.addEventListener('click', closeSlip);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { closeSlip(); }
        });
    });
})();
</script>