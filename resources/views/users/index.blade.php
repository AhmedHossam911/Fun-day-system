<x-app-layout>


    <div class="py-6 md:py-12 px-4 md:px-0">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-slate-800 dark:text-slate-100">System Users</h3>
                <x-primary-button-link :href="route('users.create')">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New User
                </x-primary-button-link>
            </div>

            @if (session('success'))
                <div
                    class="mb-6 bg-emerald-100 border border-emerald-400 text-emerald-700 dark:bg-emerald-900/30 dark:border-emerald-600 dark:text-emerald-300 px-4 py-3 rounded-lg relative">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div
                    class="mb-6 bg-red-100 border border-red-400 text-red-700 dark:bg-red-900/30 dark:border-red-600 dark:text-red-300 px-4 py-3 rounded-lg relative">
                    {{ session('error') }}
                </div>
            @endif

            <div
                class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-xl border border-slate-200 dark:border-slate-700">
                <div class="p-6">
                    <div class="hidden md:block">
                        <x-table>
                            <x-slot name="head">
                                <x-th>Name</x-th>
                                <x-th>Email</x-th>
                                <x-th>Role</x-th>
                                <x-th class="text-right">Actions</x-th>
                            </x-slot>
                            <x-slot name="body">
                                @forelse ($users as $user)
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                        <x-td class="font-medium text-slate-900 dark:text-slate-100">
                                            {{ $user->name }}
                                        </x-td>
                                        <x-td>
                                            {{ $user->email }}
                                        </x-td>
                                        <x-td>
                                            <span
                                                class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300' : 'bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300' }}">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </x-td>
                                        <x-td class="text-right">
                                            <div class="flex items-center justify-end gap-3">
                                                <a href="{{ route('users.edit', $user) }}"
                                                    class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 font-medium text-sm">
                                                    Edit
                                                </a>
                                                @if ($user->id !== auth()->id())
                                                    <form action="{{ route('users.destroy', $user) }}" method="POST"
                                                        onsubmit="return confirm('Are you sure you want to delete this user?');"
                                                        class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300 font-medium text-sm transition-colors">
                                                            Delete
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </x-td>
                                    </tr>
                                @empty
                                    <tr>
                                        <x-td colspan="4" class="text-center py-8 text-slate-500">No users
                                            found.</x-td>
                                    </tr>
                                @endforelse
                            </x-slot>
                        </x-table>
                    </div>

                    <!-- Mobile Card View -->
                    <div class="md:hidden grid grid-cols-1 gap-4">
                        @forelse ($users as $user)
                            <div
                                class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 shadow-sm flex flex-col gap-3">
                                <div class="flex justify-between items-start">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-400 font-bold uppercase">
                                            {{ substr($user->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-900 dark:text-slate-100">{{ $user->name }}
                                            </h4>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $user->email }}
                                            </p>
                                        </div>
                                    </div>
                                    <span
                                        class="px-2.5 py-1 text-xs font-semibold rounded-lg {{ $user->role === 'admin' ? 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300' : 'bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                                <div
                                    class="pt-3 border-t border-slate-100 dark:border-slate-700/50 flex justify-end gap-3">
                                    <a href="{{ route('users.edit', $user) }}"
                                        class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                        Edit
                                    </a>
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');"
                                            class="inline-flex items-center">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-sm font-medium text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-slate-500">No users found.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
