@props(['link' => [
        'beranda' => '#beranda',
        'buku_populer' => '#buku_populer',
        'kategori_populer' => '#kategori_populer',
        'tentang_kami' => '#tentang'
    ],
'linkactive' => 'beranda', 
'sectionscriptjs' => true])

<header class="navbar-element" data-section-scroll="{{ $sectionscriptjs ? 'true' : 'false' }}">
    <div class="content-nav">
        <div class="image">
            <a href="/" class="text-2xl flex items-center font-bold text-blue-500 z-[100] transition-all duration-300">
                <img src="{{ asset('images/man-sitting.svg') }}" class="icon size-8" style='filter: brightness(0) saturate(100%) invert(24%) sepia(98%) saturate(600%) hue-rotate(190deg);'/> LapakBaca
            </a>
            </div>
            
        <ul>
            @foreach ($link as $name => $url)
                @php
                    $label = ucfirst(str_replace('_', ' ', $name));
                @endphp

                @if($name == $linkactive)
                    <li class="link-nav active"><a href="{{ $url }}">{{ $label }}</a></li>
                @else
                    <li class="link-nav"><a href="{{ $url }}">{{ $label }}</a></li>
                @endif
            @endforeach
        </ul>
        
        <div class="flex items-center gap-x-2 flex-row-reverse">
            <a href="{{ route('scan_qr') }}" class="koleksi_btn"><i class='bx bx-qr-scan text-lg'></i></a>
            @if(!auth()->check())
                <a href="{{ route('login') }}" class="koleksi_btn"><i class='bx bxs-door-open text-lg'></i> Masuk</a>
            @else
                {{-- <a href="{{ route('dashboard') }}" class="koleksi_btn"><i class='bx bxs-dashboard text-lg'></i> Dashboard</a> --}}
                <a href="{{ route('dashboard') }}" class="hidden xl:flex items-center justify-center text-sm gap-x-2 flex-row-reverse bg-background-secondary px-3 py-1 rounded-full"><img src="{{ auth()->user()->profil ? asset('storage/image/profil/' . auth()->user()->profil) : 'https://ui-avatars.com/api/?name='. preg_replace('/\s+/', '', auth()->user()->nama) . '&background=random&length=2'}}" class="size-8 rounded-full object-cover" alt=""> {{ mb_strimwidth(auth()->user()->nama, 0, 7) }}</a>
            
            @endif
        </div>

        <div class="hamburger-navbar">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</header>
<div class="nav-link-mobile">
    @foreach ($link as $name => $url)
        @php
            $label = ucfirst(str_replace('_', ' ', $name));
        @endphp

        @if($name == $linkactive)
            <li class="link-nav active"><a href="{{ $url }}">{{ $label }}</a></li>
        @else
            <li class="link-nav"><a href="{{ $url }}">{{ $label }}</a></li>
        @endif
    @endforeach
    
    <div class="flex items-center gap-x-2 flex-row-reverse justify-center py-5">
        <li class="flex justify-center"><a href="{{ route('scan_qr') }}" class="koleksi_btn"><i class="bx bx-qr-scan text-lg"></i></a></li>
        @if(!auth()->check())
            <li class="flex justify-center"><a href="{{ route('login') }}" class="koleksi_btn"><i class="bx bxs-door-open text-lg"></i> Login</a></li>
        @else
            {{-- <li class="flex justify-center"><a href="{{ route('dashboard') }}" class="koleksi_btn"><i class="bx bxs-dashboard text-lg"></i> Dashboard</a></li> --}}
            <li class="flex justify-center"><a href="{{ route('dashboard') }}" class="flex items-center justify-center text-sm gap-x-2 flex-row-reverse bg-background-secondary px-3 py-1 rounded-full"><img src="{{ auth()->user()->profil ? asset('storage/image/profil/' . auth()->user()->profil) : 'https://ui-avatars.com/api/?name='. preg_replace('/\s+/', '', auth()->user()->nama) . '&background=random&length=2'}}" class="size-8 rounded-full object-cover" alt=""> {{ mb_strimwidth(auth()->user()->nama, 0, 7) }}</a></li>
    
        @endif
    </div>
</div>