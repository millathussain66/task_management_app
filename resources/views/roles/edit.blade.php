<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Edit Role: {{ $role->name }}
            </h2>
            <a href="{{ route('roles.index') }}" class="text-sm bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-md">
                Back to Roles
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if($errors->any())
                <div class="bg-red-500 text-white p-4 rounded-lg shadow-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <span>Please fix the following errors:</span>
                    </div>
                    <ul class="mt-2 ml-7 list-disc">
                        @foreach($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Edit Form -->
                        <div class="lg:col-span-2">
                            <form action="{{ route('roles.update', $role->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="space-y-6">
                                    <!-- Role Name -->
                                    <div>
                                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            Role Name *
                                        </label>
                                        <input type="text" 
                                               id="name" 
                                               name="name" 
                                               value="{{ old('name', $role->name) }}"
                                               required
                                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                               placeholder="Enter role name">
                                    </div>

                                    <!-- Permissions Section -->
                                    <div>
                                        <div class="flex justify-between items-center mb-4">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                Permissions
                                            </label>
                                            <div class="flex space-x-2">
                                                <button type="button" 
                                                        onclick="checkAllPermissions()"
                                                        class="px-3 py-1 text-xs bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 rounded-md transition duration-200">
                                                    Select All
                                                </button>
                                                <button type="button" 
                                                        onclick="uncheckAllPermissions()"
                                                        class="px-3 py-1 text-xs bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 rounded-md transition duration-200">
                                                    Clear All
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Permission Groups -->
                                        <div class="space-y-4">
                                            @php
                                                $groupedPermissions = [];
                                                foreach($permissions as $permission) {
                                                    $parts = explode(' ', $permission->name);
                                                    $group = count($parts) > 1 ? ucfirst($parts[0]) : 'General';
                                                    if (!isset($groupedPermissions[$group])) {
                                                        $groupedPermissions[$group] = [
                                                            'permissions' => [],
                            'count' => 0
                        ];
                                                    }
                                                    $groupedPermissions[$group]['permissions'][] = $permission;
                                                    $groupedPermissions[$group]['count']++;
                                                }
                                            @endphp

                                            @foreach($groupedPermissions as $groupName => $groupData)
                                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                                                    <div class="bg-gray-50 dark:bg-gray-700 px-4 py-2 flex justify-between items-center">
                                                        <h4 class="font-medium text-gray-800 dark:text-gray-200">
                                                            {{ $groupName }} Permissions
                                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                                ({{ $groupData['count'] }})
                                                            </span>
                                                        </h4>
                                                        <button type="button" 
                                                                onclick="toggleGroup('{{ $groupName }}')"
                                                                class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                                                            <svg class="w-5 h-5 group-icon-{{ $groupName }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                    <div id="group-{{ $groupName }}" class="p-4 space-y-2 group-content">
                                                        @foreach($groupData['permissions'] as $permission)
                                                            <div class="flex items-center">
                                                                <input type="checkbox" 
                                                                       id="perm_edit_{{ $permission->id }}" 
                                                                       name="permissions[]" 
                                                                       value="{{ $permission->id }}"
                                                                       {{ in_array($permission->id, $role->permissions->pluck('id')->toArray()) ? 'checked' : '' }}
                                                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600 permission-checkbox">
                                                                <label for="perm_edit_{{ $permission->id }}" 
                                                                       class="ml-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer flex-1">
                                                                    <span class="font-medium">{{ $permission->name }}</span>
                                                                    <span class="ml-2 px-2 py-1 text-xs rounded-full 
                                                                        {{ str_contains($permission->name, 'create') ? 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100' : 
                                                                           (str_contains($permission->name, 'edit') ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100' : 
                                                                           (str_contains($permission->name, 'delete') ? 'bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100' : 
                                                                           'bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100')) }}">
                                                                        {{ str_contains($permission->name, 'create') ? 'Create' : 
                                                                           (str_contains($permission->name, 'edit') ? 'Edit' : 
                                                                           (str_contains($permission->name, 'delete') ? 'Delete' : 'View')) }}
                                                                    </span>
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Form Actions -->
                                    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                                        <a href="{{ route('roles.index') }}" 
                                           class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            Cancel
                                        </a>
                                        <button type="submit" 
                                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                                            Update Role
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Role Information Sidebar -->
                        <div class="lg:col-span-1">
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                                    Role Information
                                </h3>
                                
                                <div class="space-y-4">
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Role ID</p>
                                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ $role->id }}</p>
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Guard Name</p>
                                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ $role->guard_name }}</p>
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Created</p>
                                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                                            {{ $role->created_at->format('M d, Y') }}
                                        </p>
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Last Updated</p>
                                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                                            {{ $role->updated_at->format('M d, Y') }}
                                        </p>
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Assigned Permissions</p>
                                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                                            {{ $role->permissions->count() }} permissions
                                        </p>
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Users with this role</p>
                                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">
                                            {{ $role->users->count() }} users
                                        </p>
                                    </div>
                                </div>

                                <!-- Danger Zone -->
                                <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-600">
                                    <h4 class="text-md font-semibold text-red-600 dark:text-red-400 mb-3">
                                        Danger Zone
                                    </h4>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                                        Once you delete a role, there is no going back. Please be certain.
                                    </p>
                                    
                                    @if($role->users->count() > 0)
                                        <div class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-800 rounded-md p-3">
                                            <div class="flex">
                                                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                </svg>
                                                <div class="ml-3">
                                                    <p class="text-sm text-yellow-700 dark:text-yellow-400">
                                                        This role is assigned to {{ $role->users->count() }} user(s). 
                                                        You cannot delete it until you remove the role from all users.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    onclick="return confirm('Are you sure you want to delete this role? This action cannot be undone.')"
                                                    class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-200 flex items-center justify-center">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Delete Role
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Check all permissions
        function checkAllPermissions() {
            document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
                checkbox.checked = true;
            });
        }

        // Uncheck all permissions
        function uncheckAllPermissions() {
            document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
                checkbox.checked = false;
            });
        }

        // Toggle permission group visibility
        function toggleGroup(groupName) {
            const groupContent = document.getElementById(`group-${groupName}`);
            const groupIcon = document.querySelector(`.group-icon-${groupName}`);
            
            if (groupContent.classList.contains('hidden')) {
                groupContent.classList.remove('hidden');
                groupIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>';
            } else {
                groupContent.classList.add('hidden');
                groupIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>';
            }
        }

        // Quick select by type
        function selectByType(type) {
            document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
                const label = checkbox.parentElement.querySelector('label').textContent.toLowerCase();
                if (label.includes(type)) {
                    checkbox.checked = true;
                }
            });
        }

        // Reset form to original state
        function resetForm() {
            if (confirm('Are you sure you want to reset all changes?')) {
                document.querySelector('form').reset();
                // Re-check originally selected permissions
                const originalPermissions = @json($role->permissions->pluck('id')->toArray());
                document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
                    checkbox.checked = originalPermissions.includes(parseInt(checkbox.value));
                });
            }
        }
    </script>
</x-app-layout>