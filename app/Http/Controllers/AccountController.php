<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    /**
     * Private page with the logged-in user's data.
     */
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Account', [
            'account' => [
                'name' => $user->name,
                'email' => $user->email,
                'member_since' => $user->created_at?->format('M j, Y'),
            ],
        ]);
    }
}
