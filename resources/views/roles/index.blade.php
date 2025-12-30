<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Role Setup
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="space-y-4">
                    <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">Role Management</h2>

                    @if (session('success'))
                        <div class="p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="p-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
                    @endif

                    <!-- Create Role Form -->
                    <div class="bg-gray-50 dark:bg-gray-700 rounded shadow p-4">
                        <h4 class="text-lg font-medium mb-4">Create New Role</h4>
                        <form action="{{ route('roles.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="name" class="block text-gray-700 dark:text-gray-200 mb-1">Role
                                    Name</label>
                                <input type="text" id="name" name="name" required
                                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:text-gray-100">
                            </div>

                            <div>
                                <label class="block text-gray-700 dark:text-gray-200 mb-1">Permissions</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                                    @foreach ($permissions as $permission)
                                        <label class="flex items-center space-x-2">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:checked:bg-blue-500">
                                            <span
                                                class="text-gray-700 dark:text-gray-200">{{ $permission->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Create
                                Role
                            </button>
                        </form>
                    </div>

                    <!-- Roles List -->
                    <div class="bg-gray-50 dark:bg-gray-700 rounded shadow p-4 mt-2">
                        <h4 class="text-lg font-medium mb-4">Existing Roles</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left text-sm divide-y divide-gray-200 dark:divide-gray-600">
                                <thead class="bg-gray-100 dark:bg-gray-600">
                                    <tr>
                                        <th class="px-4 py-2 font-medium text-gray-700 dark:text-gray-200">ID</th>
                                        <th class="px-4 py-2 font-medium text-gray-700 dark:text-gray-200">Name</th>
                                        <th class="px-4 py-2 font-medium text-gray-700 dark:text-gray-200">Permissions
                                        </th>
                                        <th class="px-4 py-2 font-medium text-gray-700 dark:text-gray-200">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                                    @foreach ($roles as $role)
                                        <tr>
                                            <td class="px-4 py-2">{{ $role->id }}</td>
                                            <td class="px-4 py-2">{{ $role->name }}</td>
                                            <td class="px-4 py-2 space-x-1">
                                                @foreach ($role->permissions as $permission)
                                                    <span
                                                        class="inline-block bg-blue-600 text-white text-xs px-2 py-1 rounded">{{ $permission->name }}</span>
                                                @endforeach
                                            </td>
                                            <td class="px-4 py-2 space-x-2">
                                                <a href="{{ route('roles.edit', $role->id) }}"
                                                    class="px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition text-sm">Edit</a>
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST"
                                                    class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Are you sure?')"
                                                        class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition text-sm">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
