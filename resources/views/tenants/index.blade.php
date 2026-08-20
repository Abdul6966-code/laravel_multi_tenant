<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tenants') }}
            <x-btn-link class="ml-4 float-right" href=" {{ route('tenants.create') }} ">Create Tenant</x-btn-link>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Table Section Header -->
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-700">Product List</h3>
                        <span class="text-sm text-gray-500">Tenant Specific Data</span>
                    </div>

                    <!-- Responsive Table Wrapper -->
                    <div class="overflow-x-auto relative shadow-sm sm:rounded-lg border border-gray-100">
                        <table class="w-full text-sm text-left text-gray-500">
                            <!-- Table Head -->
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th scope="col" class="py-3 px-6 font-semibold">Name</th>
                                    <th scope="col" class="py-3 px-6 font-semibold">Email</th>
                                    <th scope="col" class="py-3 px-6 font-semibold">Domain</th>
                                    <th scope="col" class="py-3 px-6 font-semibold">Created At</th>
                                    <th scope="col" class="py-3 px-6 font-semibold text-right">Action</th>
                                </tr>
                            </thead>

                            <!-- Table Body -->
                            <tbody class="divide-y divide-gray-100">
                                {{-- Loop starts here (Static example for now) --}}
                                @foreach ($tenants as $tenant)

                                <tr class="bg-white hover:bg-gray-50 transition-colors duration-200">
                                    <td class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap">
                                        {{ $tenant->name }}
                                    </td>
                                    <td class="py-4 px-6 text-gray-600">
                                        {{ $tenant->email }}
                                    </td>
                                    <td class="py-4 px-6">
                                        @foreach ($tenant->domains as $domain)
                                        <span class="px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-700 rounded-full">
                                            {{ $domain->domain }} {{ !$loop->last ? ',' : '' }}
                                        </span>
                                        @endforeach
                                    </td>
                                    <td class="py-4 px-6 font-semibold text-gray-900">
                                        {{ $tenant->created_at }}
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <a href="#" class="font-medium text-indigo-600 hover:text-indigo-900 hover:underline">Edit</a>
                                    </td>
                                </tr>
                                @endforeach
                                {{-- Loop ends here --}}
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>