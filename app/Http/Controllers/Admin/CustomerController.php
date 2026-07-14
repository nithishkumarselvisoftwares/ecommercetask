<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCustomerRequest;
use App\Http\Requests\Admin\UpdateCustomerRequest;
use App\Models\User;
use App\Notifications\CustomerInvitationNotification;
use App\Services\CustomerInvitationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $q = User::where('role', User::ROLE_CUSTOMER);
        if ($request->filled('search')) {
            $s = $request->string('search')->trim();
            $q->where(fn ($x) => $x->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")->orWhere('phone_number', 'like', "%$s%"));
        }
        if ($request->filled('status')) {
            $q->where('account_status', $request->string('status'));
        }

        return view('admin.customers.index', ['customers' => $q->latest()->paginate(15)->withQueryString()]);
    }

    public function create(): View
    {
        return view('admin.customers.form', ['customer' => new User]);
    }

    public function store(StoreCustomerRequest $request, CustomerInvitationService $service): RedirectResponse
    {
        $customer = DB::transaction(function () use ($request): User {
            $data = [
                ...$request->validated(),
                'password' => bin2hex(random_bytes(32)),
                'role' => User::ROLE_CUSTOMER,
                'account_status' => User::STATUS_INACTIVE,
                'email_verified_at' => null,
                'last_login_at' => null,
            ];
            $deletedCustomer = User::withTrashed()
                ->where('email', $request->string('email')->toString())
                ->lockForUpdate()
                ->first();

            if (! $deletedCustomer) {
                return User::create($data);
            }

            if (! $deletedCustomer->trashed() || $deletedCustomer->isSuperAdmin()) {
                throw ValidationException::withMessages([
                    'email' => 'This email belongs to an account that cannot be restored as a customer.',
                ]);
            }

            $deletedCustomer->restore();
            $deletedCustomer->update($data);

            return $deletedCustomer;
        });
        $customer->notify(new CustomerInvitationNotification($service->issue($customer)));

        return redirect()->route('admin.customers.index')->with('success', 'Customer account saved and activation email sent.');
    }

    public function show(User $customer): View
    {
        $this->customerOnly($customer);
        $customer->load(['addresses', 'orders.orderStatus']);

        return view('admin.customers.show', ['customer' => $customer]);
    }

    public function edit(User $customer): View
    {
        $this->customerOnly($customer);

        return view('admin.customers.form', ['customer' => $customer]);
    }

    public function update(UpdateCustomerRequest $request, User $customer): RedirectResponse
    {
        $this->customerOnly($customer);
        $customer->update($request->validated());

        return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(User $customer): RedirectResponse
    {
        $this->customerOnly($customer);
        if ($customer->orders()->exists()) {
            $customer->update(['account_status' => User::STATUS_INACTIVE]);

            return redirect()->route('admin.customers.index')->withErrors(['customer' => 'Customer has order history and was deactivated instead.']);
        }
        $customer->delete();

        return redirect()->route('admin.customers.index')->with('success', 'Customer deleted successfully.');
    }

    private function customerOnly(User $customer): void
    {
        abort_unless($customer->role === User::ROLE_CUSTOMER, 404);
    }
}
