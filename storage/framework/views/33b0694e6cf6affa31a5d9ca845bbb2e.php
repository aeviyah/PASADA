<div id="psd-chat" data-url="<?php echo e(route('chatbot.message')); ?>" data-token="<?php echo e(csrf_token()); ?>" data-support-url="<?php echo e(route('chatbot.support-ticket')); ?>" data-faq-url="<?php echo e(asset('faq-'.(auth()->user()->isAdmin() ? 'admin' : auth()->user()->role->value).'.json')); ?>">
    <button type="button" class="psd-chat-toggle" aria-expanded="false" aria-controls="psd-chat-panel" aria-label="Open PASADA chatbot">
        <span class="psd-mascot" aria-hidden="true">
            <svg viewBox="0 0 112 100" role="img">
                <g class="psd-mascot-body">
                    <path d="M19 35Q19 18 35 18H77Q93 18 93 35V68H19Z" fill="#dfe3e8" stroke="#252a31" stroke-width="4"/>
                    <path d="M27 36H85V57H27Z" fill="#727983" stroke="#252a31" stroke-width="3"/>
                    <path d="M34 40h16v13H34zM62 40h16v13H62z" fill="#f7f8fa"/>
                    <path d="M43 62q13 11 26 0" fill="none" stroke="#252a31" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="44" cy="48" r="2.8" fill="#252a31"/><circle cx="68" cy="48" r="2.8" fill="#252a31"/>
                    <path d="M14 39L6 30M98 39l8-9" stroke="#252a31" stroke-width="5" stroke-linecap="round"/>
                    <circle cx="6" cy="28" r="5" fill="#dfe3e8" stroke="#252a31" stroke-width="2"/><circle cx="106" cy="28" r="5" fill="#dfe3e8" stroke="#252a31" stroke-width="2"/>
                    <path d="M40 18L35 7M72 18l5-11" stroke="#252a31" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="35" cy="6" r="4" fill="#f7f8fa" stroke="#252a31" stroke-width="2"/><circle cx="77" cy="6" r="4" fill="#f7f8fa" stroke="#252a31" stroke-width="2"/>
                </g>
                <g class="psd-mascot-wheel"><circle cx="34" cy="76" r="10" fill="#252a31"/><circle cx="78" cy="76" r="10" fill="#252a31"/><circle cx="34" cy="76" r="4" fill="#e6e8eb"/><circle cx="78" cy="76" r="4" fill="#e6e8eb"/></g>
                <path d="M50 88q6 5 12 0" fill="none" stroke="#727983" stroke-width="3" stroke-linecap="round"/>
            </svg>
            <span class="psd-mascot-spark">✦</span>
        </span>
        <span class="psd-chat-label">Ask PASADA</span>
    </button>
    <section id="psd-chat-panel" class="psd-chat-box psd-glass" hidden aria-label="PASADA assistant">
        <header>PASADA Assistant <small>Local Assistant</small></header>
        <div class="psd-chat-log" aria-live="polite"></div>
        <form>
            <input name="message" maxlength="500" autocomplete="off" placeholder="Magkano ang pamasahe?" aria-label="Message">
            <button class="psd-btn" type="submit">Send</button>
            <button class="psd-btn" type="button" data-support>Talk to admin</button>
        </form>
    </section>
</div>
<script src="<?php echo e(asset('js/pasada-chat.js')); ?>" defer></script>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/chatbot/widget.blade.php ENDPATH**/ ?>