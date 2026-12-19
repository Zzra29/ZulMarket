<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Display a listing of members with search and status filtering.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');

        $members = Member::query()
            ->withCount(['orders as completed_orders_count' => function ($query): void {
                $query->where('status', 'completed');
            }])
            ->withSum(['orders as total_spent' => function ($query): void {
                $query->where('status', 'completed');
            }], 'total_amount')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['active', 'inactive'], true), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total' => Member::count(),
            'active' => Member::where('status', 'active')->count(),
            'inactive' => Member::where('status', 'inactive')->count(),
        ];

        return view('members.index', compact('members', 'search', 'status', 'summary'));
    }

    /**
     * Show the form for creating a new member.
     */
    public function create(): View
    {
        return view('members.create');
    }

    /**
     * Store a newly created member in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255', 'unique:members,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $member = Member::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', "Member {$member->name} berhasil ditambahkan.");
    }

    /**
     * Display the specified member and their transaction history.
     */
    public function show(Member $member): View
    {
        $member->loadCount(['orders as completed_orders_count' => function ($query): void {
            $query->where('status', 'completed');
        }])->loadSum(['orders as total_spent' => function ($query): void {
            $query->where('status', 'completed');
        }], 'total_amount');

        $orders = $member->orders()
            ->with('user')
            ->latest()
            ->paginate(8);

        return view('members.show', compact('member', 'orders'));
    }

    /**
     * Show the form for editing the specified member.
     */
    public function edit(Member $member): View
    {
        return view('members.edit', compact('member'));
    }

    /**
     * Update the specified member in storage.
     */
    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('members', 'email')->ignore($member->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $member->update($validated);

        return redirect()
            ->route('members.index')
            ->with('success', "Member {$member->name} berhasil diperbarui.");
    }

    /**
     * Toggle active/inactive status for a member.
     */
    public function toggleStatus(Member $member): RedirectResponse
    {
        $newStatus = $member->status === 'active' ? 'inactive' : 'active';
        $member->update(['status' => $newStatus]);

        return back()->with('success', "Status member {$member->name} diubah menjadi {$newStatus}.");
    }

    /**
     * Remove the specified member from storage.
     */
    public function destroy(Member $member): RedirectResponse
    {
        $name = $member->name;
        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', "Member {$name} berhasil dihapus.");
    }
}
