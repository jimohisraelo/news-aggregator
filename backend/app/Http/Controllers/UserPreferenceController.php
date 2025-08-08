<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserPreferenceController extends Controller
{
    public function show()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return response()->json([
            'preferred_categories' => $user->preferred_categories,
            'preferred_sources' => $user->preferred_sources,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'preferred_categories' => 'array|nullable',
            'preferred_sources' => 'array|nullable',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->preferred_categories = $request->preferred_categories;
        $user->preferred_sources = $request->preferred_sources;

        $user->save();

        return response()->json(['message' => 'Preferences updated successfully.']);
    }
}