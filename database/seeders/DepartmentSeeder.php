<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * @throws \JsonException
     */
    public function run(): void
    {
        // INSERT DATA
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'agency',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Ajans',
                    'en' => 'Agency',
                    'ru' => 'Агентство',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'agency',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'taxi_provider',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Taksi Sağlayıcı',
                    'en' => 'Taxi Provider',
                    'ru' => 'Поставщик такси',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'taxi_provider',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'users',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Kullanıcılar',
                    'en' => 'Users',
                    'ru' => 'Пользователи',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'users',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'price-list',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Fiyat Listesi',
                    'en' => 'Price List',
                    'ru' => 'Прайс-лист',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'price-list',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'wallet',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Cüzdan',
                    'en' => 'Wallet',
                    'ru' => 'Кошелек',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'wallet',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'settings',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Ayarlar',
                    'en' => 'Settings',
                    'ru' => 'Настройки',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'settings',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'reports',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Raporlar',
                    'en' => 'Reports',
                    'ru' => 'Отчеты',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'reports',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'reservations',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Rezervasyonlar',
                    'en' => 'Reservations',
                    'ru' => 'Бронирование',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'reservations',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'drivers',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Sürücüler',
                    'en' => 'Drivers',
                    'ru' => 'Водители',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'drivers',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'vehicle-types',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Araç Tipleri',
                    'en' => 'Vehicle Types',
                    'ru' => 'Типы транспортных средств',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'vehicle-types',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'vehicles',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Araçlar',
                    'en' => 'Vehicles',
                    'ru' => 'Транспортные средства',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'vehicles',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'Payments',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Ödemeler',
                    'en' => 'Payments',
                    'ru' => 'Платежи',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'payments',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'city-wall',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Şehir Duvarı',
                    'en' => 'City Wall',
                    'ru' => 'Городская стена',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'city-wall',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'analytics',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Analitik',
                    'en' => 'Analytics',
                    'ru' => 'Аналитика',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'analytics',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'products',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Ürünler',
                    'en' => 'Products',
                    'ru' => 'Продукты',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'products',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'customers',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Müşteriler',
                    'en' => 'Customers',
                    'ru' => 'Клиенты',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'customers',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'countries',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Ülkeler',
                    'en' => 'Countries',
                    'ru' => 'Страны',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'countries',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'states',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Eyaletler',
                    'en' => 'States',
                    'ru' => 'Штаты',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'states',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        DB::table('departments')->updateOrInsert(
            [
                'slug' => 'cities',
            ],
            [
                'name' => json_encode([
                    'tr' => 'Şehirler',
                    'en' => 'Cities',
                    'ru' => 'Города',
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'slug' => 'cities',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
