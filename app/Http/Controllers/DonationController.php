<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::with('campaign')->latest()->paginate(10);

        return view('donation.index', compact('donations'));
    }

    public function create()
    {
        $campaigns = Campaign::where('status', 'active')->orderBy('title')->get();

        return view('donation.create', compact('campaigns'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'donor_name' => ['required', 'string', 'max:255'],
            'donor_email' => ['required', 'email', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'message' => ['nullable', 'string'],
            'status' => ['nullable', 'in:pending,confirmed,rejected'],
        ]);

        $validated['status'] = $validated['status'] ?? 'pending';

        Donation::create($validated);

        return redirect()->route('donation.index')->with('success', 'Donasi berhasil dicatat.');
    }

    public function show(Donation $donation)
    {
        $donation->load('campaign');

        return view('donation.show', compact('donation'));
    }

    public function edit(Donation $donation)
    {
        $campaigns = Campaign::orderBy('title')->get();

        return view('donation.edit', compact('donation', 'campaigns'));
    }

    public function update(Request $request, Donation $donation)
    {
        $validated = $request->validate([
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'donor_name' => ['required', 'string', 'max:255'],
            'donor_email' => ['required', 'email', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'message' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,confirmed,rejected'],
        ]);

        $donation->update($validated);

        return redirect()->route('donation.index')->with('success', 'Donasi berhasil diperbarui.');
    }

    public function destroy(Donation $donation)
    {
        $donation->delete();

        return redirect()->route('donation.index')->with('success', 'Donasi berhasil dihapus.');
    }
}
