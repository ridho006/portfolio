@extends('admin.layout')
@section('content')
<h2 class="admin-heading">Profil</h2>
<form class="admin-panel contact-actual-form" method="post" enctype="multipart/form-data" action="{{ route('profile') }}">
    @csrf @method('put')
    @php
        $fields = [
            'name' => ['label' => 'Nama Lengkap', 'placeholder' => 'Contoh: Ridho Aiman'],
            'brand_name' => ['label' => 'Nama Brand (Navbar & Footer)', 'placeholder' => 'Contoh: Ridho.dev'],
            'headline' => ['label' => 'Headline / Peran Utama', 'placeholder' => 'Contoh: Fullstack Web Developer'],
            'bio' => ['label' => 'Perkenalan Singkat (Hero)', 'placeholder' => 'Deskripsi singkat di bagian hero...'],
            'about' => ['label' => 'Tentang Saya (About Me)', 'placeholder' => 'Ceritakan tentang diri Anda (pisahkan paragraf dengan enter)...'],
            'location' => ['label' => 'Domisili / Kota / Sekolah', 'placeholder' => 'Contoh: Semarang, Indonesia'],
            'email' => ['label' => 'Email', 'placeholder' => 'email@example.com'],
            'phone' => ['label' => 'Telepon / WhatsApp', 'placeholder' => '+62...'],
            'github' => ['label' => 'URL GitHub', 'placeholder' => 'https://github.com/username'],
            'instagram' => ['label' => 'URL Instagram', 'placeholder' => 'https://www.instagram.com/username/'],
            'tiktok' => ['label' => 'URL TikTok', 'placeholder' => 'https://www.tiktok.com/@username'],
            'linkedin' => ['label' => 'URL LinkedIn', 'placeholder' => 'https://www.linkedin.com/in/username/'],
            'spotify_url' => ['label' => 'URL Playlist Spotify', 'placeholder' => 'https://open.spotify.com/playlist/...'],
        ];
    @endphp
    @foreach ($fields as $name => $meta)
        <div class="contact-form-field">
            <label for="prof-{{ $name }}">{{ $meta['label'] }}</label>
            @if (in_array($name, ['bio', 'about']))
                <textarea id="prof-{{ $name }}" name="{{ $name }}" rows="4" placeholder="{{ $meta['placeholder'] }}">{{ old($name, $profile->$name) }}</textarea>
            @else
                <input id="prof-{{ $name }}" name="{{ $name }}" value="{{ old($name, $profile->$name) }}" placeholder="{{ $meta['placeholder'] }}">
            @endif
        </div>
    @endforeach

    <div class="contact-form-field">
        <label for="prof-photo">Foto Profil (maks. 2 MB — tampil di Kartu Lanyard & About Me)</label>
        <input id="prof-photo" type="file" name="photo" accept="image/png,image/jpeg,image/webp">
        @if ($profile->photo)
            <img src="{{ \App\Support\PortfolioPresenter::uploadUrl($profile->photo) }}" alt="Foto profil" style="width:96px;height:96px;object-fit:cover;border-radius:12px;margin-top:8px;">
        @endif
    </div>

    <button type="submit" class="admin-btn">Simpan Profil</button>
</form>
@endsection
