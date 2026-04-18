@extends('layouts.admin')
@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan Sistem')

@section('content')

<form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- General Settings -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-5 text-white">
                <h3 class="font-black text-lg flex items-center gap-2">
                    <i class="fas fa-store"></i> Info Restoran
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-store text-blue-600 mr-1"></i> Nama Restoran
                    </label>
                    <input type="text" name="restaurant_name"
                           value="{{ $settings['restaurant_name']->value ?? 'Restoran Horas' }}"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                  focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-phone text-blue-600 mr-1"></i> Nomor Telepon
                    </label>
                    <input type="text" name="restaurant_phone"
                           value="{{ $settings['restaurant_phone']->value ?? '' }}"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                  focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-envelope text-blue-600 mr-1"></i> Email Restoran
                    </label>
                    <input type="email" name="restaurant_email"
                           value="{{ $settings['restaurant_email']->value ?? '' }}"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                  focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-location-dot text-blue-600 mr-1"></i> Alamat
                    </label>
                    <textarea name="restaurant_address" rows="3"
                              class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                     focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                     bg-gray-50 focus:bg-white resize-none">{{ $settings['restaurant_address']->value ?? '' }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-align-left text-blue-600 mr-1"></i> Deskripsi
                    </label>
                    <textarea name="restaurant_description" rows="3"
                              class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                     focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all
                                     bg-gray-50 focus:bg-white resize-none">{{ $settings['restaurant_description']->value ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- Payment & Tax Settings -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-green-600 to-green-700 p-5 text-white">
                <h3 class="font-black text-lg flex items-center gap-2">
                    <i class="fas fa-money-bill"></i> Pengaturan Pembayaran & Pajak
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <!-- Tax Percentage -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-percent text-green-600 mr-1"></i> Persentase Pajak (PPN) %
                    </label>
                    <div class="relative">
                        <input type="number" name="tax_percentage"
                               value="{{ $settings['tax_percentage']->value ?? 11 }}"
                               min="0" max="100"
                               class="w-full px-4 py-3 pr-12 border-2 border-gray-200 rounded-xl
                                      focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                                      transition-all bg-gray-50 focus:bg-white">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">%</span>
                    </div>
                    <div class="mt-2 bg-orange-50 border border-orange-200 rounded-xl p-3">
                        <p class="text-xs text-orange-700 font-medium">
                            <i class="fas fa-info-circle mr-1"></i>
                            Pajak {{ $settings['tax_percentage']->value ?? 11 }}% akan otomatis ditambahkan ke setiap pesanan
                        </p>
                    </div>
                </div>

                <!-- Delivery Fee -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-motorcycle text-green-600 mr-1"></i> Ongkos Kirim (Rp)
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold text-sm">Rp</span>
                        <input type="number" name="delivery_fee"
                               value="{{ $settings['delivery_fee']->value ?? 15000 }}"
                               min="0"
                               class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl
                                      focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                                      transition-all bg-gray-50 focus:bg-white">
                    </div>
                </div>

                <!-- Min Order Delivery -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-shopping-bag text-green-600 mr-1"></i> Min. Order Delivery (Rp)
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold text-sm">Rp</span>
                        <input type="number" name="min_order_delivery"
                               value="{{ $settings['min_order_delivery']->value ?? 50000 }}"
                               min="0"
                               class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl
                                      focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                                      transition-all bg-gray-50 focus:bg-white">
                    </div>
                </div>

                <!-- Operational Hours -->
                <div class="pt-4 border-t border-gray-100">
                    <label class="block text-sm font-bold text-gray-700 mb-3">
                        <i class="fas fa-clock text-green-600 mr-1"></i> Jam Operasional
                    </label>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs text-gray-500 mb-1 block">Buka</label>
                            <input type="time" name="open_hour"
                                   value="{{ $settings['open_hour']->value ?? '08:00' }}"
                                   class="w-full px-3 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                          focus:border-blue-500 bg-gray-50 focus:bg-white transition-all text-sm">
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 mb-1 block">Tutup</label>
                            <input type="time" name="close_hour"
                                   value="{{ $settings['close_hour']->value ?? '22:00' }}"
                                   class="w-full px-3 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                          focus:border-blue-500 bg-gray-50 focus:bg-white transition-all text-sm">
                        </div>
                    </div>
                </div>

                <!-- Is Open Toggle -->
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl border-2 border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-door-open text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">Status Restoran</p>
                            <p class="text-gray-400 text-xs">Buka/tutup untuk sementara</p>
                        </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_open" class="sr-only peer"
                               {{ ($settings['is_open']->value ?? '1') === '1' ? 'checked' : '' }}>
                        <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none rounded-full peer
                                    peer-checked:bg-green-500 after:content-[''] after:absolute after:top-0.5
                                    after:left-0.5 after:bg-white after:rounded-full after:h-6 after:w-6
                                    after:transition-all peer-checked:after:translate-x-7"></div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Social Media -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 p-5 text-white">
                <h3 class="font-black text-lg flex items-center gap-2">
                    <i class="fas fa-share-nodes"></i> Media Sosial
                </h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fab fa-facebook text-blue-600 mr-1"></i> Facebook
                    </label>
                    <input type="url" name="facebook"
                           value="{{ $settings['facebook']->value ?? '' }}"
                           placeholder="https://facebook.com/..."
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                  focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fab fa-instagram text-pink-600 mr-1"></i> Instagram
                    </label>
                    <input type="url" name="instagram"
                           value="{{ $settings['instagram']->value ?? '' }}"
                           placeholder="https://instagram.com/..."
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                  focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fab fa-whatsapp text-green-600 mr-1"></i> WhatsApp (tanpa +)
                    </label>
                    <input type="text" name="whatsapp"
                           value="{{ $settings['whatsapp']->value ?? '' }}"
                           placeholder="6281234567890"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none
                                  focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all bg-gray-50 focus:bg-white">
                </div>
            </div>
        </div>

        <!-- System Info -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-gray-700 to-gray-900 p-5 text-white">
                <h3 class="font-black text-lg flex items-center gap-2">
                    <i class="fas fa-server"></i> Info Sistem
                </h3>
            </div>
            <div class="p-6 space-y-3">
                @foreach([
                    ['label' => 'Laravel Version', 'value' => app()->version(), 'icon' => 'fa-code'],
                    ['label' => 'PHP Version', 'value' => phpversion(), 'icon' => 'fa-code'],
                    ['label' => 'Database', 'value' => 'SQLite', 'icon' => 'fa-database'],
                    ['label' => 'Environment', 'value' => app()->environment(), 'icon' => 'fa-globe'],
                    ['label' => 'App URL', 'value' => config('app.url'), 'icon' => 'fa-link'],
                    ['label' => 'Timezone', 'value' => config('app.timezone'), 'icon' => 'fa-clock'],
                ] as $info)
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                    <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas {{ $info['icon'] }} text-blue-600 text-sm"></i>
                    </div>
                    <div class="flex-1 flex items-center justify-between">
                        <span class="text-sm text-gray-600 font-medium">{{ $info['label'] }}</span>
                        <span class="text-sm font-bold text-gray-900">{{ $info['value'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    @if(session('success'))
    <div class="mt-6 bg-green-50 border border-green-200 rounded-2xl p-4 flex items-center gap-3">
        <i class="fas fa-circle-check text-green-500 text-lg"></i>
        <p class="text-green-700 font-medium">{{ session('success') }}</p>
    </div>
    @endif

    <div class="mt-6 flex justify-end">
        <button type="submit"
                class="flex items-center gap-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white
                       px-10 py-4 rounded-2xl font-bold text-lg hover:from-blue-700 hover:to-blue-800
                       transition-all shadow-xl shadow-blue-200 hover:-translate-y-0.5">
            <i class="fas fa-save"></i>
            Simpan Semua Pengaturan
        </button>
    </div>
</form>
@endsection