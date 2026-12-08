<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SensoryTrial;
use App\Models\TeamMember;
use App\Models\User;
use App\Models\FormulationMonograph;
use App\Models\WebsiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        $users = User::latest()->get();
        $teamMembers = TeamMember::latest()->get();
        $sensoryTrials = SensoryTrial::latest()->get();
        $monographs = FormulationMonograph::latest()->get();
        $websiteContent = WebsiteContent::getMasterSettings(); // <-- Fetch CMS Content

        return view('pages.admin', compact(
            'products',
            'users',
            'teamMembers',
            'sensoryTrials',
            'monographs',
            'websiteContent'
        ));
    }

    public function toggleUserRole($id)
    {
        $user = User::findOrFail($id);

        if (Auth::id() === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot change your own admin role.'
            ], 403);
        }

        $user->role = ($user->role === 'admin') ? 'user' : 'admin';
        $user->save();

        return response()->json([
            'success'  => true,
            'message'  => "User role updated to " . ucfirst($user->role),
            'new_role' => $user->role
        ]);
    }
}
