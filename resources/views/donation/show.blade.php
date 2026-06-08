@extends('layouts.app')

@section('content')
<section class="space-y-6">
    <div>
        <p class="text-sm font-medium text-emerald-700">Donasi</p>
        <h1 class="mt-1 text-2xl font-semibold text-slate-900">Detail Donasi</h1>
    </div>

    <div class="rounded-lg border border-emerald-100 bg-white p-5 shadow-sm">
        <dl class="grid gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-slate-500">Campaign</dt>
                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $donation->campaign->title ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Status</dt>
                <dd class="mt-1"><span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-700">{{ ucfirst($donation->status) }}</span></dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Nama Donatur</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $donation->donor_name }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Email</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $donation->donor_email }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Jumlah</dt>
                <dd class="mt-1 text-sm text-slate-900">Rp {{ number_format($donation->amount, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-slate-500">Tanggal</dt>
                <dd class="mt-1 text-sm text-slate-900">{{ $donation->created_at->format('d M Y, H:i') }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Pesan</dt>
                <dd class="mt-1 text-sm leading-6 text-slate-700">{{ $donation->message ?? '-' }}</dd>
            </div>
        </dl>
    </div>

    <a href="{{ route('donation.index') }}" class="inline-flex rounded-md border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-white">Kembali</a>
</section>
@endsection
