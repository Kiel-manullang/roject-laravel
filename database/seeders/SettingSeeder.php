<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General Settings
            ['key' => 'restaurant_name', 'value' => 'Restoran Horas', 'type' => 'text', 'group' => 'general'],
            ['key' => 'restaurant_phone', 'value' => '+62 812-3456-7890', 'type' => 'text', 'group' => 'general'],
            ['key' => 'restaurant_email', 'value' => 'info@horas.com', 'type' => 'text', 'group' => 'general'],
            ['key' => 'restaurant_address', 'value' => 'Jl. Restoran Horas No. 123, Jakarta Selatan', 'type' => 'text', 'group' => 'general'],
            ['key' => 'restaurant_description', 'value' => 'Restoran Horas menyajikan berbagai menu makanan dan minuman terbaik dengan cita rasa autentik Indonesia.', 'type' => 'text', 'group' => 'general'],
            
            // Operational Hours
            ['key' => 'open_hour', 'value' => '08:00', 'type' => 'text', 'group' => 'operational'],
            ['key' => 'close_hour', 'value' => '22:00', 'type' => 'text', 'group' => 'operational'],
            ['key' => 'is_open', 'value' => '1', 'type' => 'boolean', 'group' => 'operational'],
            
            // Payment Settings
            ['key' => 'tax_percentage', 'value' => '11', 'type' => 'number', 'group' => 'payment'],
            ['key' => 'delivery_fee', 'value' => '15000', 'type' => 'number', 'group' => 'payment'],
            ['key' => 'min_order_delivery', 'value' => '50000', 'type' => 'number', 'group' => 'payment'],
            
            // Social Media
            ['key' => 'facebook', 'value' => 'https://facebook.com/restoranHoras', 'type' => 'text', 'group' => 'social'],
            ['key' => 'instagram', 'value' => 'https://instagram.com/restoranHoras', 'type' => 'text', 'group' => 'social'],
            ['key' => 'whatsapp', 'value' => '6281234567890', 'type' => 'text', 'group' => 'social'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}