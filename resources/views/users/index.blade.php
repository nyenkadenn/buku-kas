@extends('layouts.app')
@section('page_title', 'Admin')
@section('page_actions')
    <button class="btn primary" data-open="user-create"><svg class="icon"><use href="#i-Plus"/></svg>Tambah admin</button>
@endsection
@section('content')
<section class="panel records">
    <div class="panel-head">
        <h2>Daftar admin</h2>
        <span class="count">{{ $users->total() }} akun</span>
    </div>
    <div class="table-scroll">
        <table class="responsive tags">
            <thead><tr><th>Nama lengkap</th><th>Nama pengguna</th><th>Email</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td class="lead"><div class="row-title"><span class="avatar">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>{{ $u->name }}</div></td>
                    <td data-label="Nama pengguna">{{ $u->username }}</td>
                    <td data-label="Email">{{ $u->email }}</td>
                    <td class="manage">
                        @include('partials.controls', [
                            'label' => $u->name, 'modal' => 'user-edit', 'fields' => $u->only(['name','username','email']),
                            'update' => route('pengguna.update', $u->id), 'destroy' => $u->id === auth()->id() ? null : route('pengguna.destroy', $u->id),
                            'warning' => 'Hapus akun '.$u->name.'? Transaksi dan riwayat unggahan yang terkait dengan akun ini juga akan terhapus.',
                        ])
                    </td>
                </tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada admin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.pager', ['items' => $users])
</section>
@foreach(['create' => 'Tambah admin', 'edit' => 'Ubah admin'] as $mode => $title)
<dialog id="user-{{ $mode }}" aria-labelledby="user-title-{{ $mode }}">
    <div class="dialog-head">
        <h2 id="user-title-{{ $mode }}">{{ $title }}</h2>
        @include('partials.close')
    </div>
    <form action="{{ route('pengguna.store') }}" method="post" class="dialog-body form-stack">
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif
        <label class="field">Nama lengkap<input name="name" required maxlength="100"></label>
        <label class="field">Nama pengguna<input name="username" required maxlength="50" autocapitalize="none" autocomplete="off"></label>
        <label class="field">Alamat email<input type="email" name="email" required></label>
        @include('partials.password', [
            'name' => 'password', 'required' => $mode === 'create',
            'label' => $mode === 'create' ? 'Kata sandi' : 'Kata sandi baru (opsional)', 'placeholder' => 'Minimal 8 karakter'
        ])
        @include('partials.submit', ['submit' => 'Simpan admin'])
    </form>
</dialog>
@endforeach
@endsection
