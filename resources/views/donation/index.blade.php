@extends('layouts.app')

@section('content')
<section class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-emerald-700">Donasi</p>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Daftar Donasi</h1>
        </div>
        <a href="{{ route('donation.create') }}" class="inline-flex items-center justify-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
            Tambah Donasi
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-md border border-emerald-200 bg-emerald-100 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-lg border border-emerald-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-emerald-100">
                <thead class="bg-emerald-50/80">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Campaign</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Donatur</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Jumlah</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($donations as $donation)
                        <tr class="hover:bg-emerald-50/40">
                            <td class="px-4 py-4 text-sm font-medium text-slate-900">{{ $donation->campaign->title ?? '-' }}</td>
                            <td class="px-4 py-4 text-sm text-slate-600">{{ $donation->donor_name }}</td>
                            <td class="px-4 py-4 text-sm text-slate-600">{{ $donation->donor_email }}</td>
                            <td class="px-4 py-4 text-sm text-slate-600">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-700">{{ ucfirst($donation->status) }}</span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('donation.show', $donation) }}" class="rounded-md border border-emerald-200 px-3 py-1.5 text-xs font-medium text-emerald-700 transition hover:bg-emerald-50">Detail</a>
                                    <a href="{{ route('donation.edit', $donation) }}" class="rounded-md border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50">Edit</a>
                                    <form action="{{ route('donation.destroy', $donation) }}" method="POST" onsubmit="return confirm('Hapus donasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-600 transition hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada donasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $donations->links() }}
</section>
@endsection
