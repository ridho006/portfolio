@extends('admin.layout')
@section('content')
<h2 class="admin-heading">{{ $item->exists ? 'Edit' : 'Tambah' }} {{ config("portfolio.types.{$type}.label") }}</h2>
<form class="admin-panel contact-actual-form" method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('items.update', [$type, $item]) : route('items.store', $type) }}">
    @csrf
    @if ($item->exists) @method('put') @endif
    @foreach (config("portfolio.types.{$type}.fields") as $name => $label)
        <div class="contact-form-field">
            <label for="item-{{ $name }}">{{ $label }}</label>
            @if ($name === 'description')
                <textarea id="item-{{ $name }}" name="{{ $name }}" rows="5">{{ old($name, $item->$name) }}</textarea>
            @elseif ($name === 'file')
                <input id="item-{{ $name }}" type="file" name="file" accept=".{{ str_replace(',', ',.', config("portfolio.types.{$type}.mimes")) }}">
                <small style="color:#94a3b8;">Maks. 2 MB. {{ $item->file ? 'Kosongkan jika tidak diganti.' : '' }}</small>
            @else
                <input id="item-{{ $name }}" name="{{ $name }}" value="{{ old($name, $item->$name) }}" @required($name === 'title')>
            @endif
        </div>
    @endforeach
    <div class="contact-form-field">
        <label for="item-sort">Urutan (kecil tampil dulu)</label>
        <input id="item-sort" type="number" min="0" name="sort" value="{{ old('sort', $item->sort ?? 0) }}">
    </div>
    <button type="submit" class="admin-btn">Simpan</button>
</form>
@endsection
