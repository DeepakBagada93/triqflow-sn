<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Sponsor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SponsorController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:120'],
            'contact_name' => ['required', 'string', 'max:120'],
            'contact_email' => ['required', 'email', 'max:255'],
            'product_url' => ['nullable', 'url', 'max:255'],
            'tier' => ['required', 'in:issue_slot,teardown,annual_partner'],
            'pitch' => ['required', 'string', 'max:2000'],
        ]);

        Sponsor::create([
            ...$validated,
            'status' => 'requested',
        ]);

        return back()->with('sponsor_status', 'Your sponsorship brief is with the desk. We reply within two business days.');
    }
}
