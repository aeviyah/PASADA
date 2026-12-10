<?php if (isset($component)) { $__componentOriginal9532449f7a76425c5528ab90cc273c55 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9532449f7a76425c5528ab90cc273c55 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.layout','data' => ['title' => 'Home']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Home']); ?>
    <section class="pz-hero">
        <div>
            <span class="pz-eyebrow rv"><i></i> Riles &middot; Skit &middot; Biyahe</span>
            <h1 class="pz-h1 rv"><span>Book.</span><span>Ride.</span><span class="r">Track.</span></h1>
            <p class="pz-lead rv">Mag-book ng upuan sa skit, kunin ang QR ticket mo, at sundan ang biyahe checkpoint by checkpoint. Isang sistema para sa pasahero, driver at admin.</p>
            <div class="pz-cta rv">
                <a class="pz-btn lg" href="<?php echo e(url('/passenger/register')); ?>">Book a trip</a>
                <a class="pz-btn ghost lg" href="<?php echo e(route('public.trips')); ?>">See departures</a>
                <a class="pz-btn ghost lg" href="<?php echo e(route('public.track')); ?>">Track a booking</a>
            </div>
            <div class="pz-stats">
                <div class="pz-stat pz-glass pz-spot rv"><b data-count="<?php echo e($inService); ?>">0</b><span>Skits available</span></div>
                <div class="pz-stat pz-glass pz-spot rv"><b data-count="<?php echo e($ridersToday); ?>">0</b><span>Riders today</span></div>
                <div class="pz-stat pz-glass pz-spot rv"><b <?php if($fareFrom): ?> data-count="<?php echo e(number_format($fareFrom, 2, '.', '')); ?>" data-prefix="&#8369;" <?php endif; ?>><?php echo e($fareFrom ? '' : '-'); ?></b><span>Fare from</span></div>
                <div class="pz-stat pz-glass pz-spot rv"><b><?php echo e($trips->first()?->departs_at->format('g:i A') ?? '-'); ?></b><span>Next departure</span></div>
            </div>
        </div>

        <aside class="pz-portal pz-glass pz-spot pz-tilt rv" aria-labelledby="pz-portal-h">
            <h2 id="pz-portal-h">Sign in to PASADA</h2>
            <p class="sub">Piliin ang portal mo. Bawat role ay may sariling login.</p>
            <div data-tabs>
                <div class="pz-tabs" role="tablist" aria-label="Portal">
                    <button type="button" role="tab" aria-selected="true"><img class="role-avatar" src="<?php echo e(asset('img/roles/passenger.svg')); ?>" alt="" loading="lazy"> Passenger</button>
                    <button type="button" role="tab" aria-selected="false"><img class="role-avatar" src="<?php echo e(asset('img/roles/driver.svg')); ?>" alt="" loading="lazy"> Driver</button>
                    <button type="button" role="tab" aria-selected="false"><img class="role-avatar" src="<?php echo e(asset('img/roles/admin.svg')); ?>" alt="" loading="lazy"> Admin</button>
                </div>
                <div class="pz-pane is-on" role="tabpanel">
                    <ul><li>Book trips, pick origin and destination</li><li>One QR ticket per rider</li><li>Live checkpoint tracking and receipts</li></ul>
                    <a class="pz-btn lg" href="<?php echo e(url('/passenger/login')); ?>">Passenger login</a>
                    <p class="pz-foot">Wala pang account? <a href="<?php echo e(url('/passenger/register')); ?>">Mag-register</a></p>
                </div>
                <div class="pz-pane" role="tabpanel">
                    <ul><li>Manifest, QR scan, boarding and alighting</li><li>Checkpoints, trip status and incidents</li><li>Attendance, earnings and skit customizer</li></ul>
                    <a class="pz-btn lg" href="<?php echo e(url('/driver/login')); ?>">Driver login</a>
                    <p class="pz-foot">Driver accounts are created by the admin.</p>
                </div>
                <div class="pz-pane" role="tabpanel">
                    <ul><li>Trips, fleet, fares and bookings</li><li>Payments, payouts, reports and exports</li><li>Audit trail, announcements and AI insights</li></ul>
                    <a class="pz-btn lg" href="<?php echo e(url('/admin/login')); ?>">Admin login</a>
                    <p class="pz-foot">Two-factor authentication is required.</p>
                </div>
            </div>
        </aside>
    </section>

    <div class="pz-ticker" aria-hidden="true"><div><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($i = 0; $i < 8; $i++): ?><span>Book</span><span>Ride</span><span>Track</span><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div></div>

    <section class="pz-sec">
        <div class="pz-head rv"><span class="pz-tag">Serbisyo</span><h2>Lahat ng kailangan sa biyahe</h2><p>Mula booking hanggang resibo. Walang papel na kailangan hanapin.</p></div>
        <div class="pz-grid4">
            <a class="pz-card pz-glass pz-spot rv" href="<?php echo e(route('public.trips')); ?>"><span class="pz-tile"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9a2 2 0 0 0 0 6v3h18v-3a2 2 0 0 1 0-6V6H3z"/><path d="M14 6v12" stroke-dasharray="2 3"/></svg></span><h3>Book a seat</h3><p>Pumili ng biyahe, origin at destination. Awtomatiko ang fare at hindi lalampas sa capacity.</p><span class="go">View trips &rarr;</span></a>
            <a class="pz-card pz-glass pz-spot rv" href="<?php echo e(route('public.verify')); ?>"><span class="pz-tile"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3M21 14v7h-4M14 21h.01"/></svg></span><h3>QR ticket</h3><p>Isang ticket bawat pasahero. Single-use at binabawi kapag na-cancel ang booking.</p><span class="go">Verify a ticket &rarr;</span></a>
            <a class="pz-card pz-glass pz-spot rv" href="<?php echo e(route('public.track')); ?>"><span class="pz-tile"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.2 7-11a7 7 0 0 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span><h3>Live tracking</h3><p>Sundan ang skit sa bawat checkpoint na inulat ng driver, may oras ng huling update.</p><span class="go">Track now &rarr;</span></a>
            <a class="pz-card pz-glass pz-spot rv" href="<?php echo e(route('public.help')); ?>"><span class="pz-tile"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg></span><h3>Resibo at tulong</h3><p>Receipt pagkatapos ng bayad at AI assistant na sumasagot sa English at Filipino.</p><span class="go">Open help &rarr;</span></a>
        </div>
    </section>

    <section class="pz-sec">
        <div class="pz-head rv"><span class="pz-tag">Departure board</span><h2>Susunod na alis</h2><p>Real-time na listahan mula sa schedule ng admin.</p></div>
        <?php echo $__env->make('public.trip-table', ['trips' => $trips], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <p style="margin:1rem 0 0"><a class="pz-btn ghost" href="<?php echo e(route('public.trips')); ?>">All trips</a></p>
        <div class="pz-two" style="margin-top:1.4rem">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $routes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $route): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="pz-route pz-glass pz-spot rv" data-pz-route data-base="<?php echo e($route->fareRule?->base_fare ?? 0); ?>" data-per="<?php echo e($route->fareRule?->per_station ?? 0); ?>">
                    <h3><?php echo e($route->name); ?></h3><p><?php echo e($route->stations->count()); ?> stations &middot; tap a stop</p>
                    <div class="pz-line"><i></i><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $route->stations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button type="button" class="pz-st" data-name="<?php echo e($st->name); ?>" data-seq="<?php echo e($loop->iteration); ?>" data-min="<?php echo e($st->pivot->minutes_from_start); ?>" data-landmark="<?php echo e($st->landmark); ?>" aria-label="<?php echo e($st->name); ?>, stop <?php echo e($loop->iteration); ?>"><b></b><span><?php echo e($st->name); ?></span></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                    <div class="pz-stinfo" data-info hidden aria-live="polite"></div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($routes->isEmpty()): ?><p class="pz-glass pz-empty">No active routes yet.</p><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    <section class="pz-sec">
        <div class="pz-head rv"><span class="pz-tag"><?php echo e(__('pasada.station')); ?></span><h2><?php echo e(__('pasada.hall.title')); ?></h2><p><?php echo e(__('pasada.hall.lead')); ?></p></div>
        <?php if (isset($component)) { $__componentOriginalebb9cab2ac6685bfa936183db19909f8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalebb9cab2ac6685bfa936183db19909f8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pasada.live-display','data' => ['slides' => $slides]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pasada.live-display'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['slides' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($slides)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalebb9cab2ac6685bfa936183db19909f8)): ?>
<?php $attributes = $__attributesOriginalebb9cab2ac6685bfa936183db19909f8; ?>
<?php unset($__attributesOriginalebb9cab2ac6685bfa936183db19909f8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalebb9cab2ac6685bfa936183db19909f8)): ?>
<?php $component = $__componentOriginalebb9cab2ac6685bfa936183db19909f8; ?>
<?php unset($__componentOriginalebb9cab2ac6685bfa936183db19909f8); ?>
<?php endif; ?>
        <p><a class="pz-btn ghost" href="<?php echo e(route('public.station')); ?>"><?php echo e(__('pasada.station')); ?> &rarr;</a></p>
    </section>

    <section class="pz-sec">
        <div class="pz-head rv"><span class="pz-tag">Paano gumagana</span><h2>Apat na hakbang</h2></div>
        <ol class="pz-steps" style="padding:0;margin:0">
            <li class="pz-glass pz-spot rv"><b>Mag-register</b><span>Gumawa ng passenger account at i-verify ang email.</span></li>
            <li class="pz-glass pz-spot rv"><b>Mag-book</b><span>Pumili ng biyahe at bilang ng sasakay. Lalabas ang fare.</span></li>
            <li class="pz-glass pz-spot rv"><b>Sumakay</b><span>I-scan ng driver ang QR mo sa boarding.</span></li>
            <li class="pz-glass pz-spot rv"><b>Subaybayan</b><span>Tingnan ang checkpoint, journey history at resibo.</span></li>
        </ol>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($announcement): ?>
    <section class="pz-sec"><div class="pz-notice pz-glass rv"><div><span class="pz-tag">Advisory</span><h3 style="margin-top:10px"><?php echo e($announcement->title); ?></h3><p><?php echo e($announcement->body); ?></p></div></div></section>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <section class="pz-sec">
        <div class="pz-cta-band rv">
            <div><h2>Handa ka na bang sumakay?</h2><p>Gumawa ng account sa ilang segundo.</p></div>
            <div class="pz-cta"><a class="pz-btn ghost lg" style="background:#fff;color:#294B75!important" href="<?php echo e(url('/passenger/register')); ?>">Create account</a><a class="pz-btn ghost lg" href="<?php echo e(route('public.fleet')); ?>">Meet the fleet</a></div>
        </div>
    </section>
    <script src="<?php echo e(asset('js/pasada-live-display.js')); ?>" defer></script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9532449f7a76425c5528ab90cc273c55)): ?>
<?php $attributes = $__attributesOriginal9532449f7a76425c5528ab90cc273c55; ?>
<?php unset($__attributesOriginal9532449f7a76425c5528ab90cc273c55); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9532449f7a76425c5528ab90cc273c55)): ?>
<?php $component = $__componentOriginal9532449f7a76425c5528ab90cc273c55; ?>
<?php unset($__componentOriginal9532449f7a76425c5528ab90cc273c55); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\pasada_db\resources\views/public/home.blade.php ENDPATH**/ ?>