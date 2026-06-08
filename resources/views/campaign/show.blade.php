@extends('layouts.app')

@section('content')
<section class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-emerald-700">Campaign</p>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Detail Campaign</h1>
        </div>
        <a href="{{ route('donation.create', ['campaign_id' => $campaign->id]) }}" class="inline-flex items-center justify-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
            Donasi
        </a>
    </div>

    <div class="rounded-lg border border-emerald-100 bg-white p-5 shadow-sm">
        <dl class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Judul</dt>
                <dd class="mt-1 text-base font-semibold text-slate-900">{{ $campaign->title }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Deskripsi</dt>
                <dd class="mt-1 text-sm leading-6 text-slate-700">{{ $campaign->description ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Target</dt>
                <dd class="mt-1 text-sm text-slate-900">Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Terkumpul</dt>
                <dd class="mt-1 text-sm text-slate-900">Rp {{ number_format($campaign->donations->sum('amount'), 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Deadline</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $campaign->deadline ? \Illuminate\Support\Carbon::parse($campaign->deadline)->format('d M Y') : '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Status</dt>
                <dd class="mt-1"><span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-700">{{ ucfirst($campaign->status) }}</span></dd>
            </div>
        </dl>
    </div>

    <a href="{{ route('campaign.index') }}" class="inline-flex rounded-md border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-white">Kembali</a>
</section>
@endsection
