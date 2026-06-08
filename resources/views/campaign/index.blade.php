@extends('layouts.app')

@section('content')
<section class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-emerald-700">Campaign</p>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Daftar Campaign</h1>
        </div>
        <a href="{{ route('campaign.create') }}" class="inline-flex items-center justify-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
            Tambah Campaign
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
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Judul</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Target</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Terkumpul</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Deadline</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-slate-500">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($campaigns as $campaign)
                        <tr class="hover:bg-emerald-50/40">
                            <td class="px-4 py-4 text-sm font-medium text-slate-900">{{ $campaign->title }}</td>
                            <td class="px-4 py-4 text-sm text-slate-600">Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-sm text-slate-600">Rp {{ number_format($campaign->confirmed_donations_sum_amount ?? 0, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-sm text-slate-600">{{ $campaign->deadline ? \Illuminate\Support\Carbon::parse($campaign->deadline)->format('d M Y') : '-' }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-700">{{ ucfirst($campaign->status) }}</span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('campaign.show', $campaign) }}" class="rounded-md border border-emerald-200 px-3 py-1.5 text-xs font-medium text-emerald-700 transition hover:bg-emerald-50">Detail</a>
                                    <a href="{{ route('campaign.edit', $campaign) }}" class="rounded-md border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50">Edit</a>
                                    <form action="{{ route('campaign.destroy', $campaign) }}" method="POST" onsubmit="return confirm('Hapus campaign ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-600 transition hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada campaign.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $campaigns->links() }}
</section>
@endsection
