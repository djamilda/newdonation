@extends('layouts.app')

@section('content')
<section class="max-w-3xl space-y-6">
    <div>
        <p class="text-sm font-medium text-emerald-700">Campaign</p>
        <h1 class="mt-1 text-2xl font-semibold text-slate-900">Edit Campaign</h1>
    </div>

    @include('campaign.form', [
        'action' => route('campaign.update', $campaign),
        'method' => 'PUT',
        'campaign' => $campaign,
    ])
</section>
@endsection
