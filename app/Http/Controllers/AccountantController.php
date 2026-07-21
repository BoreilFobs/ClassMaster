<?php

namespace App\Http\Controllers;

use App\Models\Accountant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountantController extends Controller
{
    public function index(Request $request): View
    {
        $accountants = Accountant::query()
            ->with('user')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('employee_number', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('accountants.index', compact('accountants'));
    }

    public function create(): View
    {
        return view('accountants.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAccountant($request);

        $createAccount = $request->boolean('create_account');

        if ($createAccount) {
            $request->validate([
                'email' => ['required', 'email', 'unique:users,email'],
                'account_password' => ['required', 'string', 'min:6'],
            ]);

            $user = User::create([
                'name' => $data['first_name'].' '.$data['last_name'],
                'email' => $request->string('email'),
                'password' => Hash::make($request->string('account_password')),
                'role' => 'accountant',
                'phone' => $data['phone'] ?? null,
                'status' => 'active',
            ]);

            $data['user_id'] = $user->id;
        }

        Accountant::create($data);

        return redirect()->route('accountants.index')->with('success', 'Accountant added successfully.');
    }

    public function show(Accountant $accountant): View
    {
        $accountant->load('user');

        return view('accountants.show', compact('accountant'));
    }

    public function edit(Accountant $accountant): View
    {
        return view('accountants.edit', compact('accountant'));
    }

    public function update(Request $request, Accountant $accountant): RedirectResponse
    {
        $data = $this->validateAccountant($request, $accountant);

        $accountant->update($data);

        return redirect()->route('accountants.index')->with('success', 'Accountant updated successfully.');
    }

    public function destroy(Accountant $accountant): RedirectResponse
    {
        $accountant->delete();

        return redirect()->route('accountants.index')->with('success', 'Accountant deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateAccountant(Request $request, ?Accountant $accountant = null): array
    {
        return $request->validate([
            'employee_number' => ['required', 'string', 'max:50', Rule::unique('accountants', 'employee_number')->ignore($accountant)],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'date_joined' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
}
