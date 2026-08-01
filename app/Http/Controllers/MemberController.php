<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Models\Member;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class MemberController extends Controller
{
    /**
     * Display all registered members.
     */
    public function index(): View
    {
        return view('members.index', [
            'members' => Member::withActiveLoanCount()
                ->orderBy('name')
                ->paginate(20),
        ]);
    }

    /**
     * Show the form for registering a member.
     */
    public function create(): View
    {
        return view('members.create');
    }

    /**
     * Store a newly registered member.
     */
    public function store(StoreMemberRequest $request): RedirectResponse
    {
        $member = Member::create($request->validated());

        return redirect()
            ->route('members.show', $member)
            ->with('status', "{$member->name} was registered.");
    }

    /**
     * Display a member with their current and past loans.
     */
    public function show(Member $member): View
    {
        return view('members.show', [
            'member' => $member,
            'currentLoans' => $member->loans()
                ->active()
                ->with('book.author')
                ->orderBy('due_at')
                ->get(),
            'pastLoans' => $member->loans()
                ->returned()
                ->with('book.author')
                ->orderByDesc('returned_at')
                ->get(),
        ]);
    }

    /**
     * Show the form for editing a member.
     */
    public function edit(Member $member): View
    {
        return view('members.edit', ['member' => $member]);
    }

    /**
     * Update the given member.
     */
    public function update(UpdateMemberRequest $request, Member $member): RedirectResponse
    {
        $member->update($request->validated());

        return redirect()
            ->route('members.show', $member)
            ->with('status', "{$member->name} was updated.");
    }

    /**
     * Remove a member from the register.
     */
    public function destroy(Member $member): RedirectResponse
    {
        if ($member->activeLoansCount() > 0) {
            return back()->with('error', 'This member still has books on loan and cannot be removed.');
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('status', "{$member->name} was removed.");
    }
}
