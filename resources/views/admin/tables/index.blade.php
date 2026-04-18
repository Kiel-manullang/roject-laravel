@extends('layouts.admin')
@section('title', 'Kelola Meja')
@section('page-title', 'Kelola Meja')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-black text-gray-900">Kelola Meja Restoran</h2>
        <p class="text-gray-500 text-sm">{{ $tables->count() }} meja terdaftar</p>
    </div>
    <button onclick="openModal('addTableModal')"
            class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700
                   text-white px-6 py-3 rounded-xl font-bold hover:from-blue-700
                   hover:to-blue-800 transition-all shadow-lg shadow-blue-200">
        <i class="fas fa-plus"></i> Tambah Meja
    </button>
</div>

<!-- Status Summary -->
<div class="grid grid-cols-3 gap-4 mb-6">
    @php
    $available = $tables->where('status', 'available')->count();
    $occupied  = $tables->where('status', 'occupied')->count();
    $reserved  = $tables->where('status', 'reserved')->count();
    @endphp
    @foreach([
        ['label' => 'Tersedia', 'count' => $available, 'color' => 'green', 'icon' => 'fa-check-circle', 'emoji' => '✅'],
        ['label' => 'Terisi',   'count' => $occupied,  'color' => 'red',   'icon' => 'fa-users',       'emoji' => '👥'],
        ['label' => 'Dipesan',  'count' => $reserved,  'color' => 'yellow','icon' => 'fa-clock',       'emoji' => '⏳'],
    ] as $stat)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-{{ $stat['color'] }}-100 rounded-xl flex items-center justify-center text-xl">
                {{ $stat['emoji'] }}
            </div>
            <div>
                <p class="text-2xl font-black text-gray-900">{{ $stat['count'] }}</p>
                <p class="text-gray-500 text-sm">{{ $stat['label'] }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Tables Grid -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
    @foreach($tables as $table)
    <div class="bg-white rounded-2xl shadow-sm border-2 overflow-hidden hover:shadow-lg transition-all group
                {{ $table->status === 'available' ? 'border-green-200 hover:border-green-400' :
                   ($table->status === 'occupied' ? 'border-red-200 hover:border-red-400' : 'border-yellow-200 hover:border-yellow-400') }}">

        <!-- Table Visual -->
        <div class="p-5 text-center {{ $table->status === 'available' ? 'bg-green-50' :
                    ($table->status === 'occupied' ? 'bg-red-50' : 'bg-yellow-50') }}">
            <div class="text-5xl mb-2">
                {{ $table->status === 'available' ? '🟢' : ($table->status === 'occupied' ? '🔴' : '🟡') }}
            </div>
            <p class="text-3xl font-black text-gray-900">{{ $table->table_number }}</p>
            <p class="text-xs text-gray-500 mt-1">
                <i class="fas fa-users text-xs"></i> {{ $table->capacity }} orang
            </p>
        </div>

        <!-- Table Info -->
        <div class="p-4">
            <div class="text-center mb-3">
                <span class="text-xs px-2.5 py-1 rounded-lg font-bold
                             {{ $table->status === 'available'
                                 ? 'bg-green-100 text-green-700'
                                 : ($table->status === 'occupied'
                                     ? 'bg-red-100 text-red-700'
                                     : 'bg-yellow-100 text-yellow-700') }}">
                    {{ $table->status === 'available' ? '✅ Tersedia' :
                       ($table->status === 'occupied' ? '🔴 Terisi' : '⏳ Dipesan') }}
                </span>
            </div>

            @if($table->notes)
            <p class="text-xs text-gray-400 text-center mb-3 line-clamp-1">{{ $table->notes }}</p>
            @endif

            <!-- Orders count -->
            <p class="text-xs text-center text-gray-400 mb-3">
                <i class="fas fa-receipt text-blue-400"></i>
                {{ $table->orders_count }} total pesanan
            </p>

            <!-- Actions -->
            <div class="flex gap-2">
                <button onclick="openEditTableModal({{ $table->id }}, '{{ $table->table_number }}',
                                {{ $table->capacity }}, '{{ $table->status }}', '{{ addslashes($table->notes ?? '') }}')"
                        class="flex-1 flex items-center justify-center gap-1 bg-blue-50 text-blue-700
                               py-2 rounded-lg text-xs font-semibold hover:bg-blue-600 hover:text-white transition-all">
                    <i class="fas fa-pen"></i> Edit
                </button>
                <button onclick="deleteTable({{ $table->id }}, '{{ $table->table_number }}')"
                        class="flex-1 flex items-center justify-center gap-1 bg-red-50 text-red-600
                               py-2 rounded-lg text-xs font-semibold hover:bg-red-600 hover:text-white transition-all">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- ADD TABLE MODAL -->
<div id="addTableModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeModal('addTableModal')"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md z-10 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white">
            <h3 class="text-xl font-black flex items-center gap-2">
                <i class="fas fa-chair"></i> Tambah Meja Baru
            </h3>
        </div>
        <form action="{{ route('admin.tables.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-hashtag text-blue-600 mr-1"></i> Nomor Meja *
                </label>
                <input type="text" name="table_number" required
                       placeholder="Contoh: T16"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                              focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                              bg-gray-50 focus:bg-white uppercase">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-users text-blue-600 mr-1"></i> Kapasitas *
                </label>
                <select name="capacity"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                               focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white">
                    @foreach([2,3,4,5,6,8,10] as $cap)
                    <option value="{{ $cap }}">{{ $cap }} Orang</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-note-sticky text-blue-600 mr-1"></i> Keterangan
                </label>
                <input type="text" name="notes"
                       placeholder="Contoh: Dekat jendela, Area VIP..."
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                              focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white">
            </div>
            <div class="flex gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeModal('addTableModal')"
                        class="flex-1 py-3 border-2 border-gray-200 text-gray-600 rounded-xl
                               font-semibold hover:bg-gray-50 transition-all">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-3 bg-blue-600 text-white rounded-xl font-bold
                               hover:bg-blue-700 transition-all shadow-lg">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT TABLE MODAL -->
<div id="editTableModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeModal('editTableModal')"></div>
    <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md z-10 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white">
            <h3 class="text-xl font-black flex items-center gap-2">
                <i class="fas fa-pen"></i> Edit Meja <span id="editTableNum"></span>
            </h3>
        </div>
        <form id="editTableForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-users text-blue-600 mr-1"></i> Kapasitas *
                </label>
                <select name="capacity" id="editTableCapacity"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                               focus:border-blue-500 bg-gray-50 focus:bg-white transition-all">
                    @foreach([2,3,4,5,6,8,10] as $cap)
                    <option value="{{ $cap }}">{{ $cap }} Orang</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-info-circle text-blue-600 mr-1"></i> Status *
                </label>
                <select name="status" id="editTableStatus"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                               focus:border-blue-500 bg-gray-50 focus:bg-white transition-all">
                    <option value="available">✅ Tersedia</option>
                    <option value="occupied">🔴 Terisi</option>
                    <option value="reserved">⏳ Dipesan</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    <i class="fas fa-note-sticky text-blue-600 mr-1"></i> Keterangan
                </label>
                <input type="text" name="notes" id="editTableNotes"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                              focus:border-blue-500 bg-gray-50 focus:bg-white transition-all">
            </div>
            <div class="flex gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeModal('editTableModal')"
                        class="flex-1 py-3 border-2 border-gray-200 text-gray-600 rounded-xl
                               font-semibold hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-3 bg-blue-600 text-white rounded-xl font-bold
                               hover:bg-blue-700 transition-all">
                    <i class="fas fa-save mr-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    document.body.style.overflow = '';
}
function openEditTableModal(id, number, capacity, status, notes) {
    document.getElementById('editTableForm').action = `/admin/tables/${id}`;
    document.getElementById('editTableNum').textContent = number;
    document.getElementById('editTableCapacity').value = capacity;
    document.getElementById('editTableStatus').value = status;
    document.getElementById('editTableNotes').value = notes;
    openModal('editTableModal');
}
async function deleteTable(id, number) {
    if (!confirm(`Hapus Meja ${number}?`)) return;
    try {
        const response = await fetch(`/admin/tables/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        });
        const data = await response.json();
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 800);
        } else {
            showToast(data.message, 'error');
        }
    } catch(e) {
        showToast('Terjadi kesalahan!', 'error');
    }
}
</script>
@endpush
@endsection