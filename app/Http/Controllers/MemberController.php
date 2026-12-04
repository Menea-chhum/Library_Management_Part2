<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    // Display all members
    
public function index(Request $request)
{
    $query = Member::query();

    // Search by member name or phone number
    if ($request->filled('q')) {
        $search = $request->q;

        $query->where(function ($q) use ($search) {
            $q->where('fullname', 'ILIKE', "%{$search}%")
              ->orWhere('phone_number', 'ILIKE', "%{$search}%");
        });
    }

    // Get members with pagination
    $members = $query->orderBy('member_id', 'desc')
        ->paginate(10)
        ->withQueryString();

    return view('members.index', compact('members'));
}

    // Show create member form
    public function create()
    {
        return view('members.create');
    }

    // Store a new member
    public function store(Request $request)
    {
        $validationData = $request->validate([
            'fullname'     => 'required|string|max:255',
            'phone_number' => 'required|string|max:20|unique:members,phone_number',
            'address'      => 'nullable|string|max:255',
        ]);

        Member::create($validationData);

        return redirect()
            ->route('members.index')
            ->with('status', 'Member created successfully.');
    }

    // Display a specific member
    public function show($id)
    {
        $member = Member::findOrFail($id);

        return view('members.show', compact('member'));
    }

    // Show edit member form
    public function edit($id)
    {
        $member = Member::findOrFail($id);

        return view('members.edit', compact('member'));
    }

    // Update member information
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $validationData = $request->validate([
            'fullname'     => 'required|string|max:255',
            'phone_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('members', 'phone_number')
                    ->ignore($member->member_id, 'member_id'),
            ],
            'address'      => 'nullable|string|max:255',
        ]);

        $member->update($validationData);

        return redirect()
            ->route('members.index')
            ->with('status', 'Member updated successfully.');
    }

    // Delete a member
    public function destroy($id)
    {
        $member = Member::findOrFail($id);

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('status', 'Member deleted successfully.');
    }
}
