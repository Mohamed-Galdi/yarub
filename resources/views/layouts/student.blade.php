<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head dir="rtl">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>منصة يعرب التعليمية</title>
    <link rel="icon" type="image/x-icon" href="/assets/favicon.ico">
    <!-- Scripts -->
    @vite(['resources/css/app.css', request()->routeIs('student.videos.*') ? 'resources/js/videos-student.js' : (request()->routeIs('student.arabic-skills.*') ? 'resources/js/arabic-skills-student.js' : (request()->routeIs('student.qudrat.*') ? 'resources/js/qudrat-student.js' : 'resources/js/app.js'))])
    @if(request()->routeIs('student.videos.*')) @vite('resources/css/videos-student.css') @endif
    @if(request()->routeIs('student.videos.*')) @vite('resources/js/videos-player.js') @endif
    @vite('resources/css/panels.css')
    {{-- csrf token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Preline -->
    <script src="https://cdn.jsdelivr.net/npm/preline@2.4.1/dist/preline.min.js"></script>

    {{-- plyr styles cdn --}}
    <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />

    <style>
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background-color: #ebebeb;
            -webkit-border-radius: 10px;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            -webkit-border-radius: 10px;
            border-radius: 10px;
            background: #bdc4d5;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background-color: #ebebeb;
            -webkit-border-radius: 10px;
            border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            -webkit-border-radius: 10px;
            border-radius: 10px;
            background: #25282e;
        }

        /* ///////////////// show content loader ///////////////// */
        .loader {
            width: 48px;
            height: 48px;
            border: 10px solid #FFF;
            border-radius: 50%;
            position: relative;
            transform: rotate(45deg);
            box-sizing: border-box;
        }

        .loader::before {
            content: "";
            position: absolute;
            box-sizing: border-box;
            inset: -10px;
            border-radius: 50%;
            border: 10px solid #6875f5;
            animation: prixClipFix 2s infinite linear;
        }

        @keyframes prixClipFix {
            0% {
                clip-path: polygon(50% 50%, 0 0, 0 0, 0 0, 0 0, 0 0)
            }

            25% {
                clip-path: polygon(50% 50%, 0 0, 100% 0, 100% 0, 100% 0, 100% 0)
            }

            50% {
                clip-path: polygon(50% 50%, 0 0, 100% 0, 100% 100%, 100% 100%, 100% 100%)
            }

            75% {
                clip-path: polygon(50% 50%, 0 0, 100% 0, 100% 100%, 0 100%, 0 100%)
            }

            100% {
                clip-path: polygon(50% 50%, 0 0, 100% 0, 100% 100%, 0 100%, 0 0)
            }
        }
    </style>


</head>

<body class="yarub-panel panel-student antialiased">

    @php
        $studentNav = [
            ['student.courses.index', 'courses', 'الدورات', 'course'],
            ['student.lessons.index', 'lessons', 'الشروحات', 'lesson'],
            ['student.tests.index', 'tests', 'الإختبارات', 'test'],
            ['student.certificates.index', 'certificates', 'الشهادات', 'certificate'],
            ['student.qudrat.index', 'qudrat', 'القدرات', 'square-check'],
            ['student.arabic-skills.index', 'arabic-skills', 'مهارات اللغة العربية', 'text'],
            ['student.videos.index', 'videos', 'الفيديوهات', null],
        ];
        $studentAvatar = Auth::user()->avatar ? asset(Auth::user()->avatar) : asset('assets/images/panel-avatar.svg');
    @endphp
    <header class="stb" data-student-navigation dir="rtl">
        <div class="stb-bar">
            <a class="stb-brand" href="{{ route('student.dashboard') }}">
                <img src="{{ asset('assets/logos/logo_dark.png') }}" alt="منصة يعرب" width="96" height="40">
            </a>

            <nav class="stb-nav" aria-label="التنقل في لوحة الطالب">
                @foreach ($studentNav as [$navRoute, $navItem, $navTitle, $navIcon])
                    <x-btn.student-nav-item :route="$navRoute" :item="$navItem" :title="$navTitle">
                        @if ($navIcon)
                            <x-dynamic-component :component="'icons.' . $navIcon" class="w-5 h-5" />
                        @else
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m10 8 6 4-6 4Z"/></svg>
                        @endif
                    </x-btn.student-nav-item>
                @endforeach
            </nav>

            <div class="stb-tools">
                <a class="stb-sister" href="{{ config('services.arrib.url') }}" target="_blank" rel="noopener"
                    title="منصة عَرِّب للمبتدئين">
                    <img src="{{ asset('assets/arrib/arrib-logo-white.svg') }}" alt="عَرِّب" width="43" height="38">
                    <span class="stb-sister-text">للمبتدئين</span>
                    <span class="sr-only">(منصة شقيقة، تفتح في علامة تبويب جديدة)</span>
                </a>
                <a class="stb-icon" href="{{ route('student.support.index') }}" title="الدعم" aria-label="الدعم"
                    @if(request()->routeIs('student.support.*', 'student.conversations.*')) aria-current="page" @endif>
                    <x-icons.email aria-hidden="true" />
                </a>
                <a class="stb-icon" href="{{ route('home') }}" title="الرئيسية" aria-label="الصفحة الرئيسية">
                    <x-icons.home aria-hidden="true" />
                </a>

                <div class="stb-account">
                    <button type="button" class="stb-account-button" aria-expanded="false" aria-controls="stb-account-menu"
                        data-stb-toggle="stb-account-menu">
                        <img src="{{ $studentAvatar }}" alt="" width="32" height="32"
                            onerror="this.onerror=null;this.src='{{ asset('assets/images/panel-avatar.svg') }}'">
                        <span class="stb-account-name" dir="auto">{{ Str::before(Auth::user()->name, ' ') ?: Auth::user()->name }}</span>
                        <svg class="stb-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                        <span class="sr-only">قائمة الحساب</span>
                    </button>
                    <div class="stb-menu" id="stb-account-menu" hidden>
                        <div class="stb-menu-head">
                            <img src="{{ $studentAvatar }}" alt="" width="40" height="40"
                                onerror="this.onerror=null;this.src='{{ asset('assets/images/panel-avatar.svg') }}'">
                            <div>
                                <strong dir="auto">{{ Auth::user()->name }}</strong>
                                <small dir="ltr">{{ Auth::user()->email }}</small>
                            </div>
                        </div>
                        <a href="{{ route('student.account.index') }}"
                            @if(request()->routeIs('student.account.index')) aria-current="page" @endif>
                            <x-icons.user aria-hidden="true" /> حسابي
                        </a>
                        <a href="{{ route('student.support.index') }}"><x-icons.email aria-hidden="true" /> الدعم</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"><x-icons.logout aria-hidden="true" /> تسجيل الخروج</button>
                        </form>
                    </div>
                </div>

                <button type="button" class="stb-icon stb-menu-toggle" aria-expanded="false" aria-controls="stb-mobile"
                    data-stb-toggle="stb-mobile" aria-label="القائمة">
                    <x-icons.bars aria-hidden="true" />
                </button>
            </div>
        </div>

        <div class="stb-mobile" id="stb-mobile" hidden>
            <nav class="stb-mobile-nav" aria-label="التنقل في لوحة الطالب">
                @foreach ($studentNav as [$navRoute, $navItem, $navTitle, $navIcon])
                    <x-btn.student-nav-item :route="$navRoute" :item="$navItem" :title="$navTitle">
                        @if ($navIcon)
                            <x-dynamic-component :component="'icons.' . $navIcon" class="w-5 h-5" />
                        @else
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m10 8 6 4-6 4Z"/></svg>
                        @endif
                    </x-btn.student-nav-item>
                @endforeach
            </nav>
            <div class="stb-mobile-extra">
                <a href="{{ route('home') }}"><x-icons.home aria-hidden="true" /> الصفحة الرئيسية</a>
                <a class="stb-mobile-sister" href="{{ config('services.arrib.url') }}" target="_blank" rel="noopener">
                    منصة عَرِّب للمبتدئين
                    <span class="sr-only">(تفتح في علامة تبويب جديدة)</span>
                </a>
            </div>
        </div>
    </header>
    <script>
        (() => {
            const buttons = document.querySelectorAll('[data-stb-toggle]');
            const close = (except) => buttons.forEach((b) => {
                if (b === except) return;
                b.setAttribute('aria-expanded', 'false');
                document.getElementById(b.dataset.stbToggle).hidden = true;
            });
            buttons.forEach((button) => button.addEventListener('click', (event) => {
                event.stopPropagation();
                const panel = document.getElementById(button.dataset.stbToggle);
                const open = panel.hidden;
                close(button);
                panel.hidden = !open;
                button.setAttribute('aria-expanded', String(open));
            }));
            document.addEventListener('click', (event) => {
                if (!event.target.closest('.stb-menu, .stb-mobile')) close();
            });
            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;
                const open = [...buttons].find((b) => b.getAttribute('aria-expanded') === 'true');
                close();
                open?.focus();
            });
        })();
    </script>

    <main id="panel-content" dir="rtl" @class([
        'panel-legacy' => !request()->routeIs('student.qudrat.*', 'student.arabic-skills.*', 'student.videos.*'),
    ])>
        @yield('content')
    </main>
    <footer dir="rtl" class="panel-student-footer">
        <div class="mx-auto max-w-screen-xl flex flex-col items-center justify-center h-full py-4 px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl mb-4">
                روابط سريعة
            </h2>
            <div dir="rtl">
                <ul class="flex flex-wrap gap-4">
                    <li>
                        <a href="{{ route('student.account.index') }}" class="hover:underline">
                            حسابي
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}" class="hover:underline">
                            الرئيسية
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('courses') }}" class="hover:underline">
                            الدورات
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('qudrat') }}" class="hover:underline">
                            القدرات
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('arabic-skills') }}" class="hover:underline">
                            مهارات اللغة العربية
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('student.support.index') }}" class="hover:underline">
                            الدعم
                        </a>
                    </li>
                    <li>
                        <a href="{{ config('services.arrib.url') }}" target="_blank" rel="noopener" class="hover:underline">
                            منصة عَرِّب للمبتدئين
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </footer>

    @include('sweetalert::alert')
    @stack('scripts')
    {{-- Cart Script --}}
    {{-- Ajax cdn --}}
    <script script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    {{-- Alpine JS --}}
    @unless(request()->routeIs('student.qudrat.*', 'student.arabic-skills.*', 'student.videos.*'))<script src="//unpkg.com/alpinejs" defer></script>@endunless
    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
