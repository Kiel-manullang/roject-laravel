@extends('layouts.admin')
@section('title', 'Data Pengguna')
@section('page-title', 'Data Pengguna')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-black text-gray-900">Data Pengguna</h2>
        <p class="text-gray-500 text-sm">Total {{ $users->total() }} pengguna terdaftar</p>
    </div>
</div>

<!-- Search -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
    <form method="GET" class="flex gap-3">
        <div class="flex-1 relative">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama atau email pengguna..."
                   class="w-full pl-10 pr-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm
                          focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                          bg-gray-50 focus:bg-white transition-all">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
        </div>
        <button type="submit"
                class="px-5 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-semibold
                       hover:bg-blue-700 transition-all flex items-center gap-2">
            <i class="fas fa-search text-xs"></i> Cari
        </button>
        @if(request('search'))
        <a href="{{ route('admin.users') }}"
           class="px-5 py-2.5 border-2 border-gray-200 text-gray-600 rounded-xl text-sm
                  font-semibold hover:bg-gray-50 transition-all flex items-center gap-2">
            <i class="fas fa-rotate-left text-xs"></i> Reset
        </a>
        @endif
    </form>
</div>

<!-- Users Table -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Pengguna</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Kontak</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Total Order</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Bergabung</th>
                    <th class="text-left px-5 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl
                                        flex items-center justify-center text-white font-black text-lg flex-shrink-0 shadow-sm">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">{{ $user->name }}</p>
                                <p class="text-gray-400 text-xs">ID: {{ $user->id }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <p class="text-sm text-gray-700 font-medium">{{ $user->email }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            <i class="fas fa-phone mr-1"></i>{{ $user->phone ?? '-' }}
                        </p>
                    </td>
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-sm
                                     font-bold px-3 py-1.5 rounded-xl">
                            <i class="fas fa-receipt text-xs"></i>
                            {{ $user->orders_count }} pesanan
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex flex-col gap-1.5">
                            <span class="text-xs px-2.5 py-1 rounded-lg font-semibold w-fit
                                         {{ $user->is_verified
                                             ? 'bg-green-100 text-green-700'
                                             : 'bg-red-100 text-red-700' }}">
                                {{ $user->is_verified ? '✅ Terverifikasi' : '❌ Belum Verifikasi' }}
                            </span>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-sm text-gray-500">
                        {{ $user->created_at->format('d M Y') }}
                        <p class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.users.show', $user->id) }}"
                               class="w-9 h-9 bg-blue-50 text-blue-700 rounded-xl flex items-center
                                      justify-center hover:bg-blue-600 hover:text-white transition-all">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <button onclick="toggleUser({{ $user->id }}, '{{ $user->name }}')"
                                    class="w-9 h-9 rounded-xl flex items-center justify-center transition-all
                                           {{ $user->is_verified
                                               ? 'bg-red-50 text-red-600 hover:bg-red-600 hover:text-white'
                                               : 'bg-green-50 text-green-600 hover:bg-green-600 hover:text-white' }}">
                                <i class="fas {{ $user->is_verified ? 'fa-ban' : 'fa-check' }} text-sm"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-16">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-users text-2xl text-gray-300"></i>
                        </div>
                        <p class="text-gray-500">Belum ada pengguna</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
    <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-between">
        <p class="text-sm text-gray-500">
            Menampilkan {{ $users->firstItem() }}-{{ $users->lastItem() }} dari {{ $users->total() }} pengguna
        </p>
        <div class="flex gap-2">
            @if(!$users->onFirstPage())
            <a href="{{ $users->previousPageUrl() }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-600
                      hover:bg-blue-50 hover:text-blue-600 transition-all">
                <i class="fas fa-chevron-left text-sm"></i>
            </a>
            @endif
            @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
            @if($page == $users->currentPage())
            <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-blue-600 text-white font-bold text-sm">
                {{ $page }}
            </span>
            @else
            <a href="{{ $url }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-600
                      hover:bg-blue-50 hover:text-blue-600 transition-all text-sm">
                {{ $page }}
            </a>
            @endif
            @endforeach
            @if($users->hasMorePages())
            <a href="{{ $users->nextPageUrl() }}"
               class="w-9 h-9 flex items-center justify-center rounded-xl bg-gray-100 text-gray-600
                      hover:bg-blue-50 hover:text-blue-600 transition-all">
                <i class="fas fa-chevron-right text-sm"></i>
            </a>
            @endif
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
async function toggleUser(id, name) {
    if (!confirm(`Ubah status verifikasi "${name}"?`)) return;
    try {
        const response = await fetch(`/admin/users/${id}/toggle`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        });
        const data = await response.json();
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 800);
        }
    } catch(e) {
        showToast('Terjadi kesalahan!', 'error');
    }
}
</script>
@endpush
@endsection