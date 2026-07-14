<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAddressRequest;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        return view('profile.addresses.index', [
            'addresses' => $request->user()->addresses()->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        return view('profile.addresses.form', [
            'address' => new Address,
            'returnTo' => $this->returnTo($request),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAddressRequest $request): RedirectResponse
    {
        $request->user()->addresses()->create($request->validated());

        return redirect()
            ->route($this->returnRoute($request))
            ->with('success', 'Delivery address saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Address $address)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Address $address): View
    {
        $this->ensureOwner($request, $address);

        return view('profile.addresses.form', [
            'address' => $address,
            'returnTo' => $this->returnTo($request),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreAddressRequest $request, Address $address): RedirectResponse
    {
        $this->ensureOwner($request, $address);
        if ($address->orders()->exists()) {
            $request->user()->addresses()->create($request->validated());
            $address->delete();
        } else {
            $address->update($request->validated());
        }

        return redirect()
            ->route($this->returnRoute($request))
            ->with('success', 'Address updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Address $address): RedirectResponse
    {
        $this->ensureOwner($request, $address);

        if ($address->orders()->exists()) {
            return redirect()
                ->route('profile.addresses.index')
                ->withErrors(['address' => 'This address is linked to order history and cannot be deleted.']);
        }

        $address->delete();

        return redirect()
            ->route('profile.addresses.index')
            ->with('success', 'Address deleted successfully.');
    }

    private function ensureOwner(Request $request, Address $address): void
    {
        abort_unless($address->user_id === $request->user()->getKey(), 403);
    }

    private function returnTo(Request $request): ?string
    {
        return $request->input('return_to') === 'checkout' ? 'checkout' : null;
    }

    private function returnRoute(Request $request): string
    {
        return $this->returnTo($request) === 'checkout'
            ? 'checkout.index'
            : 'profile.addresses.index';
    }
}
