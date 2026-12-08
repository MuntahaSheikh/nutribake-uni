<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function index()
    {
        $teamMembers = TeamMember::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        return response()->json($teamMembers);
    }

    public function show($id)
    {
        $member = TeamMember::findOrFail($id);
        return response()->json($member);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'role'        => 'required|string|max:255',
            'roll_no'     => 'nullable|string|max:50',
            'badge'       => 'nullable|string|max:100',
            'department'  => 'required|string|max:255',
            'group_type'  => 'required|string|in:software,nutrition',
            'focus'       => 'nullable|string',
            'tags'        => 'nullable|string',
            'institution' => 'nullable|string|max:255',
        ]);

        $maxOrder = TeamMember::where('group_type', $validated['group_type'])->max('sort_order') ?? 0;

        $member = TeamMember::create([
            'name'        => ucwords(strtolower($validated['name'])),
            'role'        => $validated['role'],
            'roll_no'     => $validated['roll_no'] ?? null,
            'badge'       => $validated['badge'] ?? null,
            'department'  => $validated['department'],
            'group_type'  => $validated['group_type'],
            'focus'       => $validated['focus'] ?? 'Research & Formulation development',
            'tags'        => $validated['tags'] ?? null,
            'institution' => $validated['institution'] ?: 'University of Sindh, Jamshoro',
            'status'      => 'Verified',
            'sort_order'  => $maxOrder + 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Team member added successfully!',
            'member'  => $member
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'role'        => 'required|string|max:255',
            'roll_no'     => 'nullable|string|max:50',
            'badge'       => 'nullable|string|max:100',
            'department'  => 'required|string|max:255',
            'group_type'  => 'required|string|in:software,nutrition',
            'focus'       => 'nullable|string',
            'tags'        => 'nullable|string',
            'institution' => 'nullable|string|max:255',
        ]);

        $member = TeamMember::findOrFail($id);
        $member->update([
            'name'        => ucwords(strtolower($validated['name'])),
            'role'        => $validated['role'],
            'roll_no'     => $validated['roll_no'] ?? null,
            'badge'       => $validated['badge'] ?? null,
            'department'  => $validated['department'],
            'group_type'  => $validated['group_type'],
            'focus'       => $validated['focus'] ?? 'Research & Formulation development',
            'tags'        => $validated['tags'] ?? null,
            'institution' => $validated['institution'] ?: 'University of Sindh, Jamshoro',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Team member updated successfully!',
            'member'  => $member
        ]);
    }

    /**
     * Save cards new order (1st, 2nd, 3rd)
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:team_members,id',
        ]);

        foreach ($request->order as $index => $id) {
            TeamMember::where('id', $id)->update(['sort_order' => $index + 1]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Team cards order saved successfully!'
        ]);
    }

    public function destroy(string $id)
    {
        $member = TeamMember::findOrFail($id);
        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Team member removed successfully!'
        ]);
    }
}
