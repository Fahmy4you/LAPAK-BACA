@extends('dashboard.layouts.main')

@section('title') 
  Dashboard Admin | Edit Data Pengguna
@endsection

@section('container')
    <div class="title-container">
        <div>
            <h1 class="title">Edit Data Pengguna</h1>
            <ul class="breadcrumbs">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="divider">/</li>
                <li><a href="{{ route('user.index') }}">Pengguna</a></li>
                <li class="divider">/</li>
                <li><a href="#" class="active">Edit</a></li>
            </ul>
        </div>

    </div>

    {{-- Error Alert --}}
    @if(session()->has('error'))
        <div class="flex mt-3 items-center gap-3 rounded-lg border border-red-500 bg-red-500/10 px-4 py-3 text-sm text-red-700 dark:text-text-white">
            <i class='bx bx-x-circle text-lg'></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ route('user.update', $user->id_user) }}" class="min-w-[300px] w-full rounded-xl mt-5 bg-background p-4 shadow-sm space-y-4">
        @method('PUT')
        @csrf
        <!-- Input Text -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Nama Pengguna</label>
            <input type="text" value="{{ old('nama', $user->nama) }}" name="nama" placeholder="Masukkan Nama Pengguna..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue placeholder:text-gray-text focus:outline-none focus:ring-1 focus:ring-blue"/>
        </div>
        @error('nama')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Input Text -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Username</label>
            <input type="text" value="{{ old('username', $user->username) }}" name="username" placeholder="Masukkan Username..." class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue placeholder:text-gray-text focus:outline-none focus:ring-1 focus:ring-blue"/>
        </div>
        @error('username')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Select -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-text">Pilih Hak Akses</label>
            <select name="role_id" class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue placeholder:text-gray-text focus:outline-none focus:ring-1 focus:ring-blue">
                @foreach ($roles as $role)
                    @if(old('role_id', $user->role_id) == $role->id_role)
                        <option class="bg-background" selected value="{{ $role->id_role }}">{{ $role->role }}</option>
                    @else 
                        <option class="bg-background" value="{{ $role->id_role }}">{{ $role->role }}</option>
                    @endif
                @endforeach
            </select>
        </div>
        @error('role_id')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <!-- Select -->
        <div class="space-y-1">
            <label class="text-sm font-medium text-gray-700">Aktifasi</label>
            <select name="is_aktif" class="w-full rounded-lg border border-gray-secondary px-3 py-2 text-sm focus:border-blue placeholder:text-gray-text focus:outline-none focus:ring-1 focus:ring-blue">
                <option class="bg-background" value="1" @selected(old('is_aktif') == '1')>
                    Aktif
                </option>
                <option class="bg-background" value="0" @selected(old('is_aktif') == '0')>
                    Non Aktif
                </option>

            </select>
        </div>
        @error('is_aktif')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror

        <label class="text-sm font-medium text-gray-text mt-5">Pilih Foto Profil</label>
        <div id="avatarWrapper" data-isrequired="false" class="size-20 group rounded-full overflow-hidden relative cursor-pointer">

            <div class="absolute inset-0 bg-black/40 flex items-center justify-center
                        opacity-0 group-hover:opacity-100 transition z-100">
                <i id="avatarIcon" class="bx bxs-pencil text-white text-xl"></i>
            </div>

            <input type="file" id="avatarInput" name="profil" accept="image/*" class="hidden">

            <img id="avatarPreview"
                data-defaultsrc="https://ui-avatars.com/api/?name={{ preg_replace('/\s+/', '', $user->nama) }}&background=random&length=2"
                src="{{ $user->profil ? asset('storage/image/profil/' . $user->profil) : 'https://ui-avatars.com/api/?name='. preg_replace('/\s+/', '', $user->nama) . '&background=random&length=2'}}"
                class="size-full rounded-full object-cover">
        </div>
        @error('profil')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror
        @error('inputHapus')
            <p class="text-red-500 my-1">{{ $message }}</p>
        @enderror


        <!-- Button (Left) -->
        <div class="flex justify-end">
            <button type="submit" class="rounded-lg bg-blue-500 px-5 py-2 text-sm font-medium text-white hover:bg-blue-600 flex items-center gap-2">
                <i class='bx bxs-pencil' ></i> Edit
            </button>
        </div>

    </form>

    @vite('resources/js/image_previewer.js')

@endsection