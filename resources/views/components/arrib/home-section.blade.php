{{-- Home-page showcase of ARRIB (عَرِّب), Yarub's sister platform for beginners and non-native learners. --}}
<section id="arrib" class="arrib-sister" dir="rtl" aria-labelledby="arrib-sister-heading">
    <div class="arrib-sister-card">
        <div class="arrib-sister-copy">
            <p class="arrib-sister-eyebrow">منصتنا الشقيقة</p>
            <h2 id="arrib-sister-heading">
                <img class="arrib-sister-logo" src="{{ asset('assets/arrib/arrib-logo-white.svg') }}" width="1720"
                    height="1540" alt="عَرِّب">
                <span class="arrib-sister-title">لمن يبدأ رحلته مع العربية.</span>
            </h2>
            <p class="arrib-sister-lead">منصة مجانية للمبتدئين وغير الناطقين بالعربية، من فريق يعرب.</p>
            <a class="arrib-sister-cta" href="{{ config('services.arrib.url') }}" target="_blank" rel="noopener">
                زُر منصة عَرِّب
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M17 17 7 7M16 7H7v9" />
                </svg>
                <span class="sr-only">(يفتح في علامة تبويب جديدة)</span>
            </a>
        </div>

        <figure class="arrib-sister-device">
            <div class="arrib-sister-browser" aria-hidden="true">
                <span></span><span></span><span></span>
                <b dir="ltr">arrib.net</b>
            </div>
            <img src="{{ asset('assets/arrib/arrib-home.webp') }}" width="1480" height="873" loading="lazy"
                alt="الصفحة الرئيسية لمنصة عَرِّب: «تبدأ العربية بحرفٍ واحد. ونحن نرشدك من هناك.»">
        </figure>
    </div>
</section>
