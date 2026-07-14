@extends('layouts.admin')
@section('content')
<main class="p-4 sm:p-6 lg:p-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-3xl font-bold">Customers</h1>
        <a href="{{ route('admin.customers.create') }}" class="inline-flex w-fit rounded-xl bg-sky-600 px-5 py-3 font-semibold text-white">Add customer</a>
    </div>
    <form class="mt-6 flex flex-col gap-3 sm:flex-row"><input name="search" value="{{ request('search') }}" placeholder="Name, email or phone" class="min-w-0 flex-1 rounded-xl border px-4 py-3"><select name="status" class="rounded-xl border px-4 py-3"><option value="">All statuses</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="inactive" @selected(request('status') === 'inactive')>Inactive</option></select><button class="rounded-xl border px-5 py-3 font-semibold">Filter</button></form>
    <div class="mt-6 overflow-x-auto rounded-2xl border bg-white">
        <table class="w-full text-left">
            <thead class="bg-slate-100"><tr><th class="px-5 py-4">Name</th><th class="px-5 py-4">Email</th><th class="px-5 py-4">Phone</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Actions</th></tr></thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr class="border-t">
                        <td class="whitespace-nowrap px-5 py-4 font-semibold"><a href="{{ route('admin.customers.show',$customer) }}">{{ $customer->name ?: 'Profile pending' }}</a></td>
                        <td class="px-5 py-4">{{ $customer->email }}</td>
                        <td class="whitespace-nowrap px-5 py-4">{{ $customer->phone_number ?: 'Not provided' }}</td>
                        <td class="px-5 py-4 capitalize">{{ $customer->account_status }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                <x-icon-action type="view" color="amber" :href="route('admin.customers.show',$customer)" label="View customer" />
                                <x-icon-action type="edit" color="amber" :href="route('admin.customers.edit',$customer)" label="Edit customer" />
                                <x-icon-action type="delete" color="rose" :method="route('admin.customers.destroy',$customer)" label="Delete customer" confirm="Delete this customer? Customers with order history will be deactivated instead." />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $customers->links() }}</div>
</main>
@endsection
