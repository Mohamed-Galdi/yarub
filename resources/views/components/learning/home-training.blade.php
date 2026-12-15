{{-- Home-page showcase of the two free training areas: verbal aptitude (Qudrat) and Arabic skills. --}}
<section class="home-training" dir="rtl" aria-labelledby="home-training-heading">
    <div class="home-training-inner">
        <header class="home-training-head">
            <p class="home-training-eyebrow">مجاني مع حساب الطالب</p>
            <h2 id="home-training-heading">تدرّب بذكاء، وافهم كل إجابة.</h2>
            <p>مساران للتدريب، دون شراء دورة أو اشتراك.</p>
        </header>

        <div class="home-training-grid">
            {{-- Verbal aptitude --}}
            <article class="home-training-card is-qudrat">
                <div class="home-training-label">
                    <x-qudrat.category-icon type="verbal_analogies" />
                    القدرات اللفظية
                </div>
                <h3>افهم العلاقة، ثم اختر بثقة.</h3>

                <div class="home-training-demo" aria-hidden="true">
                    <span class="home-training-demo-tag">تناظر لفظي</span>
                    <p class="home-training-demo-q">القلم : الكتابة</p>
                    <ul class="home-training-options">
                        <li class="is-correct">المفتاح : الفتح
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10" /></svg>
                        </li>
                        <li>الكتاب : المكتبة</li>
                        <li>الليل : النهار</li>
                    </ul>
                </div>

                <dl class="home-training-stats">
                    <div><dt>سؤال</dt><dd>1,200</dd></div>
                    <div><dt>أقسام</dt><dd>6</dd></div>
                    <div><dt>بعد كل إجابة</dt><dd>تفسير</dd></div>
                </dl>

                <a class="home-training-link" href="{{ route('qudrat') }}">
                    استكشف القدرات اللفظية
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5m6-6-6 6 6 6" /></svg>
                </a>
            </article>

            {{-- Arabic skills --}}
            <article class="home-training-card is-skills">
                <div class="home-training-label">
                    <x-qudrat.category-icon type="reading_comprehension" />
                    مهارات اللغة العربية
                </div>
                <h3>من فهم الجملة إلى دقّة التعبير.</h3>

                <div class="home-training-demo" aria-hidden="true">
                    <span class="home-training-demo-tag">مطابقة</span>
                    <p class="home-training-demo-q">قرأ الطالبُ كتابًا.</p>
                    <ul class="home-training-match">
                        <li><span>الطالبُ</span><i></i><b>فاعل</b></li>
                        <li><span>كتابًا</span><i></i><b>مفعول به</b></li>
                    </ul>
                    <ul class="home-training-banks">
                        <li>نَسَق</li>
                        <li>رَسْم</li>
                        <li>بَيان</li>
                        <li>مِداد</li>
                        <li>بُرهان</li>
                    </ul>
                </div>

                <dl class="home-training-stats">
                    <div><dt>سؤال</dt><dd>1,500</dd></div>
                    <div><dt>بنوك</dt><dd>5</dd></div>
                    <div><dt>أو نموذج كامل</dt><dd>تدريب سريع</dd></div>
                </dl>

                <a class="home-training-link" href="{{ route('arabic-skills') }}">
                    استكشف مهارات اللغة العربية
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5m6-6-6 6 6 6" /></svg>
                </a>
            </article>
        </div>
    </div>
</section>
