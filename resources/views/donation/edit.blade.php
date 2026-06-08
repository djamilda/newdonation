@extends('layouts.app')

@section('content')
<section class="max-w-3xl space-y-6">
    <div>
        <p class="text-sm font-medium text-emerald-700">Donasi</p>
        <h1 class="mt-1 text-2xl font-semibold text-slate-900">Edit Donasi</h1>
    </div>

    @if($errors->any())
        <div class="rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('donation.update', $donation) }}" method="POST" class="rounded-lg border border-emerald-100 bg-white p-5 shadow-sm">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Campaign</label>
                <select name="campaign_id" class="w-full rounded-md border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100" required>
                    @foreach($campaigns as $campaign)
                        <option value="{{ $campaign->id }}" {{ (string) old('campaign_id', $donation->campaign_id) === (string) $campaign->id ? 'selected' : '' }}>
                            {{ $campaign->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Nama Donatur</label>
                    <input type="text" name="donor_name" class="w-full rounded-md border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100" value="{{ old('donor_name', $donation->donor_name) }}" required>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Email Donatur</label>
                    <input type="email" name="donor_email" class="w-full rounded-md border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100" value="{{ old('donor_email', $donation->donor_email) }}" required>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Jumlah Donasi (Rp)</label>
                    <input type="number" name="amount" class="w-full rounded-md border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100" value="{{ old('amount', $donation->amount) }}" min="1000" required>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
                    <select name="status" class="w-full rounded-md border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100" required>
                        @foreach(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'rejected' => 'Rejected'] as $value => $label)
                            <option value="{{ $value }}" {{ old('status', $donation->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-medium text-slate-700">Pesan</label>
                <textarea name="message" class="w-full rounded-md border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100" rows="3">{{ old('message', $donation->message) }}</textarea>
            </div>
        </div>

        <div class="mt-6 flex items-center gap-2">
            <button type="submit" class="rounded-md bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">Update</button>
            <a href="{{ route('donation.index') }}" class="rounded-md border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">Batal</a>
        </div>
    </form>
</section>
@endsection
