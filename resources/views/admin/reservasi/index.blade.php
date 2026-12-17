@extends('layouts.admin')

@section('title', 'Data Reservasi')
@section('heading', 'Data reservasi')
@section('subheading', 'Kelola reservasi pengunjung dan reservasi manual dari resepsionis.')

@section('actions')
    <a href="{{ route('admin.reservasi.create') }}" class="btn-primary btn-sm">+ Reservasi manual</a>
@endsection

@section('content')
    <form action="{{ route('admin.reservasi.index') }}" method="GET" class="mb-4 grid gap-2 rounded-2xl bg-white p-3 shadow-sm ring-1 ring-slate-100 sm:grid-cols-4">
        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari kode, tamu, atau kamar…" class="input sm:col-span-2">
        <select name="status" class="input">
            <option value="">Semua status</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <select name="pembayaran" class="input">
                <option value="">Semua pembayaran</option>
                <option value="belum_bayar" @selected($filters['pembayaran'] === 'belum_bayar')>Belum bayar</option>
                <option value="lunas" @selected($filters['pembayaran'] === 'lunas')>Lunas</option>
            </select>
            <button type="submit" class="btn-primary whitespace-nowrap">Filter</button>
        </div>
    </form>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Menginap</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Bayar</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td>
                            <a href="{{ route('admin.reservasi.show', $booking) }}" class="font-mono text-xs font-bold text-brand-700 hover:underline">{{ $booking->code }}</a>
                        </td>
                        <td>
                            <p class="text-sm font-semibold text-slate-800">{{ $booking->guestName() }}</p>
                            <p class="text-xs text-slate-500">{{ $booking->guestPhone() ?: 'No. HP belum diisi' }}</p>
                            <p class="text-xs text-slate-400">{{ $booking->guests }} tamu</p>
                        </td>
                        <td class="text-sm">{{ $booking->room->name }}</td>
                        <td class="whitespace-nowrap text-xs text-slate-500">
                            {{ $booking->check_in->format('d M') }} – {{ $booking->check_out->format('d M Y') }}
                            <span class="block text-slate-400">{{ $booking->nights }} malam</span>
                        </td>
                        <td class="whitespace-nowrap text-sm font-semibold"><x-money :amount="$booking->total_price" /></td>
                        <td><x-badge :color="$booking->statusColor()">{{ $booking->statusLabel() }}</x-badge></td>
                        <td><x-badge :color="$booking->payment_status === 'lunas' ? 'brand' : 'amber'">{{ $booking->paymentLabel() }}</x-badge></td>
                        <td>
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.reservasi.edit', $booking) }}" class="btn-secondary btn-sm">Ubah</a>
                                <form action="{{ route('admin.reservasi.destroy', $booking) }}" method="POST" onsubmit="return confirm('Hapus reservasi {{ $booking->code }}? Data keuangan terkait juga dihapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-8 text-center text-sm text-slate-500">Belum ada reservasi yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection
