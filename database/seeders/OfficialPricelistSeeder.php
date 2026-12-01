<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OfficialPricelistSeeder extends Seeder
{
    public function run(): void
    {
        // Cleanup discontinued/merged slugs so only canonical car records remain
        Car::whereIn('slug', ['stargazer-x', 'palisade-hev'])->delete();

        $pricelist = [
            [
                'name' => 'HYUNDAI NEIRA EV',
                'slug' => 'hyundai-neira-ev',
                'category' => 'EV',
                'price' => 393000000,
                'image' => 'cars/hyundai-neira-ev.png',
                'hero_image' => 'cars/hyundai-neira-ev.png',
                'description' => 'Hyundai NEIRA EV (Prebooking) adalah SUV listrik keluarga 3 baris (6-Seater & 7-Seater) pertama yang dirancang khusus untuk Indonesia dan diproduksi lokal (TKDN ~80%). Hadir dengan baterai 42 kWh (jarak tempuh hingga 356 km) pada tipe Essential dan 51,4 kWh (jarak tempuh hingga 434 km NEDC) pada tipe Style & Prime, dukungan DC Fast Charging hingga 100 kW, ground clearance 200 mm, layar instrumen 12,3 inci, Blind-Spot & Surround View Monitor (mulai Style), Bose Premium Audio & Outdoor V2L (Prime), Hyundai Bluelink, Battery Lifetime Warranty (1000 pembeli pertama), serta jaminan Resale Value Guarantee (RVG) 70%.',
                'features' => [
                    'Baterai 42 kWh (hingga 356 km) & 51,4 kWh (hingga 434 km NEDC)',
                    'DC Fast Charging hingga 100 kW (10-80%)',
                    'Konfigurasi 6-Seater (Captain Seat) & 7-Seater',
                    'Ground Clearance 200 mm & Layar Instrumen 12,3 Inci',
                    'Blind-Spot & Surround View Monitor (mulai Style)',
                    'Bose Premium Audio & Outdoor V2L (Prime) • Indoor V2L (Semua Varian)',
                    'Battery Lifetime Warranty (1000 pembeli pertama) & RVG 70%',
                    'Gratis Service Berkala 3+1 Th / 60.000 km',
                ],
                'variants' => [
                    ['name' => 'Essential 7P', 'price' => 393000000, 'transmission' => 'Single Speed FWD', 'engine' => 'Electric 42 kWh (356 km)', 'key_features' => ['Baterai 42 kWh, jarak tempuh hingga 356 km', 'DC Fast Charging hingga 100 kW (10-80%)', 'Konfigurasi 7-Seater', 'Ground Clearance 200 mm', 'Layar Instrumen 12,3 Inci', 'Indoor V2L & Hyundai Bluelink', 'Battery Lifetime Warranty (1000 pembeli pertama) & RVG 70%', 'Gratis Service Berkala 3+1 Th / 60.000 km']],
                    ['name' => 'Style 7P', 'price' => 413000000, 'transmission' => 'Single Speed FWD', 'engine' => 'Electric 51,4 kWh (434 km NEDC)', 'key_features' => ['Baterai 51,4 kWh, jarak tempuh hingga 434 km (NEDC)', 'DC Fast Charging hingga 100 kW (10-80%)', 'Konfigurasi 7-Seater', 'Sunroof & Ambient Light 64 Warna', 'Leatherette Seats & Seatback Table', 'Blind-Spot View Monitor & Surround View Monitor', 'Indoor V2L & Hyundai Bluelink', 'Battery Lifetime Warranty (1000 pembeli pertama) & RVG 70%', 'Gratis Service Berkala 3+1 Th / 60.000 km']],
                    ['name' => 'Style 6P', 'price' => 418000000, 'transmission' => 'Single Speed FWD', 'engine' => 'Electric 51,4 kWh (434 km NEDC)', 'key_features' => ['Baterai 51,4 kWh, jarak tempuh hingga 434 km (NEDC)', 'DC Fast Charging hingga 100 kW (10-80%)', 'Konfigurasi 6-Seater Captain Seat', 'Sunroof & Ambient Light 64 Warna', 'Leatherette Seats & Seatback Table', 'Blind-Spot View Monitor & Surround View Monitor', 'Indoor V2L & Hyundai Bluelink', 'Battery Lifetime Warranty (1000 pembeli pertama) & RVG 70%', 'Gratis Service Berkala 3+1 Th / 60.000 km']],
                    ['name' => 'Prime 7P', 'price' => 453000000, 'transmission' => 'Single Speed FWD', 'engine' => 'Electric 51,4 kWh (434 km NEDC)', 'key_features' => ['Baterai 51,4 kWh, jarak tempuh hingga 434 km (NEDC)', 'DC Fast Charging hingga 100 kW (10-80%)', 'Konfigurasi 7-Seater', 'Sunroof, Ambient 64 Warna, Leatherette Seats & Seatback Table', 'Bose Premium Audio & Blind-Spot / Surround View Monitor', 'Outdoor V2L & Indoor V2L', 'Power Tailgate, Ventilated Seats & Wireless Charger', 'Smart Cruise Stop & Go, FCA 1.5, BCA, LFA, DAW, SEW, HBA, LVDA', 'Rain Sensor & Electrochromic Mirror', 'Battery Lifetime Warranty (1000 pembeli pertama) & RVG 70%', 'Gratis Service Berkala 3+1 Th / 60.000 km']],
                    ['name' => 'Prime 6P', 'price' => 458000000, 'transmission' => 'Single Speed FWD', 'engine' => 'Electric 51,4 kWh (434 km NEDC)', 'key_features' => ['Baterai 51,4 kWh, jarak tempuh hingga 434 km (NEDC)', 'DC Fast Charging hingga 100 kW (10-80%)', 'Konfigurasi 6-Seater Captain Seat', 'Sunroof, Ambient 64 Warna, Leatherette Seats & Seatback Table', 'Bose Premium Audio & Blind-Spot / Surround View Monitor', 'Outdoor V2L & Indoor V2L', 'Power Tailgate, Ventilated Seats & Wireless Charger', 'Smart Cruise Stop & Go, FCA 1.5, BCA, LFA, DAW, SEW, HBA, LVDA', 'Rain Sensor & Electrochromic Mirror', 'Battery Lifetime Warranty (1000 pembeli pertama) & RVG 70%', 'Gratis Service Berkala 3+1 Th / 60.000 km']],
                ],
            ],
            [
                'name' => 'STARGAZER Cartenz',
                'slug' => 'stargazer-cartenz',
                'category' => 'MPV',
                'price' => 245800000,
                'variants' => [
                    ['name' => 'Trend+ MT', 'price' => 245800000, 'transmission' => 'Manual 6-Speed', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Trend+ IVT', 'price' => 260800000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Style IVT', 'price' => 275550000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Smart Non HSS IVT', 'price' => 289350000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Smart HSS IVT', 'price' => 299350000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Prime Non HSS IVT', 'price' => 312350000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Prime HSS IVT', 'price' => 322350000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                ],
            ],
            [
                'name' => 'STARGAZER Cartenz X',
                'slug' => 'stargazer-cartenz-x',
                'category' => 'Crossover',
                'price' => 354400000,
                'variants' => [
                    ['name' => 'Style', 'price' => 354400000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Prime Package', 'price' => 389400000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                ],
            ],
            [
                'name' => 'STARGAZER',
                'slug' => 'stargazer',
                'category' => 'MPV',
                'price' => 260450000,
                'variants' => [
                    ['name' => 'Active+ MT Steel Wheel', 'price' => 260450000, 'transmission' => 'Manual 6-Speed', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Active+ MT', 'price' => 262950000, 'transmission' => 'Manual 6-Speed', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Active+ IVT Steel Wheel', 'price' => 273800000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Active+ IVT', 'price' => 276300000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Essential MT', 'price' => 275050000, 'transmission' => 'Manual 6-Speed', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Essential IVT', 'price' => 286750000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                ],
            ],
            [
                'name' => 'IONIQ 9',
                'slug' => 'ioniq-9',
                'category' => 'EV',
                'price' => 1556000000,
                'variants' => [
                    ['name' => 'Calligraphy AWD 6P Swivel Seat', 'price' => 1556000000, 'transmission' => 'Dual Motor AWD', 'engine' => 'Electric 110.3 kWh Battery'],
                    ['name' => 'Calligraphy AWD 6P Power Seat', 'price' => 1566000000, 'transmission' => 'Dual Motor AWD', 'engine' => 'Electric 110.3 kWh Battery'],
                ],
            ],
            [
                'name' => 'The new CRETA',
                'slug' => 'the-new-creta',
                'category' => 'SUV',
                'price' => 312650000,
                'variants' => [
                    ['name' => 'Active MT', 'price' => 312650000, 'transmission' => 'Manual 6-Speed', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Trend MT', 'price' => 345450000, 'transmission' => 'Manual 6-Speed', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Trend IVT', 'price' => 366500000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Style IVT', 'price' => 412200000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Prime IVT', 'price' => 443350000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                    ['name' => 'Alpha', 'price' => 459850000, 'transmission' => 'IVT', 'engine' => 'Smartstream 1.5L MPI'],
                ],
            ],
            [
                'name' => 'CRETA N Line',
                'slug' => 'creta-n-line',
                'category' => 'SUV',
                'price' => 477850000,
                'variants' => [
                    ['name' => 'N Line', 'price' => 477850000, 'transmission' => 'Dual Clutch / IVT', 'engine' => '1.5 Turbo GDI'],
                    ['name' => 'N Line Turbo', 'price' => 525850000, 'transmission' => 'DCT 7-Speed', 'engine' => '1.5 Turbo GDI'],
                ],
            ],
            [
                'name' => 'PALISADE',
                'slug' => 'palisade',
                'category' => 'SUV',
                'price' => 952800000,
                'variants' => [
                    ['name' => 'Prime', 'price' => 952800000, 'transmission' => 'Automatic 8-Speed', 'engine' => '2.2L CRDi Diesel'],
                    ['name' => 'Signature', 'price' => 1098700000, 'transmission' => 'Automatic 8-Speed', 'engine' => '2.2L CRDi Diesel'],
                    ['name' => 'Signature XRT', 'price' => 1127600000, 'transmission' => 'Automatic 8-Speed', 'engine' => '2.2L CRDi Diesel'],
                    ['name' => 'Signature 4WD XRT', 'price' => 1268500000, 'transmission' => 'AWD 8-Speed', 'engine' => '2.2L CRDi Diesel'],
                ],
            ],
            [
                'name' => 'The all-new PALISADE Hybrid',
                'slug' => 'all-new-palisade-hybrid',
                'category' => 'HEV',
                'price' => 1141700000,
                'variants' => [
                    ['name' => 'Signature', 'price' => 1141700000, 'transmission' => 'Automatic Hybrid 6-Speed', 'engine' => 'Smartstream G2.5T Turbo Hybrid (262 PS)'],
                    ['name' => 'Calligraphy', 'price' => 1328700000, 'transmission' => 'Automatic Hybrid 6-Speed', 'engine' => 'Smartstream G2.5T Turbo Hybrid (262 PS)'],
                    ['name' => 'Calligraphy AWD', 'price' => 1415700000, 'transmission' => 'HTRAC AWD Hybrid 6-Speed', 'engine' => 'Smartstream G2.5T Turbo Hybrid AWD (262 PS)'],
                ],
            ],
            [
                'name' => 'The all-new SANTA FE',
                'slug' => 'santa-fe',
                'category' => 'HEV',
                'price' => 740500000,
                'variants' => [
                    ['name' => 'Prime G 2.5', 'price' => 740500000, 'transmission' => 'Automatic 8-Speed', 'engine' => 'Smartstream 2.5L GDi'],
                    ['name' => 'Calligraphy G 2.5', 'price' => 830000000, 'transmission' => 'Automatic 8-Speed', 'engine' => 'Smartstream 2.5L GDi'],
                    ['name' => 'HEV Prime', 'price' => 832100000, 'transmission' => 'Hybrid Automatic', 'engine' => '1.6T-GDi Hybrid'],
                    ['name' => 'HEV Calligraphy', 'price' => 919400000, 'transmission' => 'Hybrid Automatic', 'engine' => '1.6T-GDi Hybrid'],
                    ['name' => 'HEV Call XRT', 'price' => 937100000, 'transmission' => 'Hybrid AWD', 'engine' => '1.6T-GDi Hybrid'],
                ],
            ],
            [
                'name' => 'The new STARIA',
                'slug' => 'staria',
                'category' => 'Luxury MPV',
                'price' => 1332000000,
                'variants' => [
                    ['name' => 'VIP 1.6T HEV', 'price' => 1332000000, 'transmission' => 'Automatic Hybrid 6-Speed', 'engine' => '1.6T-GDi Hybrid'],
                    ['name' => 'VIP EV', 'price' => 1531000000, 'transmission' => 'Single Speed', 'engine' => 'Electric Vehicle'],
                ],
            ],
            [
                'name' => 'IONIQ 5',
                'slug' => 'ioniq-5',
                'category' => 'EV',
                'price' => 813500000,
                'variants' => [
                    ['name' => 'Prime Regular', 'price' => 813500000, 'transmission' => 'Single Speed', 'engine' => 'Electric 58 kWh (384 km)'],
                    ['name' => 'Prime Extended', 'price' => 856500000, 'transmission' => 'Single Speed', 'engine' => 'Electric 72.6 kWh (481 km)'],
                    ['name' => 'Signature Regular', 'price' => 878900000, 'transmission' => 'Single Speed', 'engine' => 'Electric 58 kWh (384 km)'],
                    ['name' => 'Signature Extended', 'price' => 930600000, 'transmission' => 'Single Speed', 'engine' => 'Electric 72.6 kWh (481 km)'],
                ],
            ],
            [
                'name' => 'The all-new KONA Electric',
                'slug' => 'kona-electric',
                'category' => 'EV',
                'price' => 570250000,
                'variants' => [
                    ['name' => 'Style', 'price' => 570250000, 'transmission' => 'Single Speed', 'engine' => 'Electric 48.4 kWh'],
                    ['name' => 'Prime Standard Range', 'price' => 588500000, 'transmission' => 'Single Speed', 'engine' => 'Electric 48.4 kWh'],
                    ['name' => 'Prime Long Range', 'price' => 639500000, 'transmission' => 'Single Speed', 'engine' => 'Electric 65.4 kWh'],
                    ['name' => 'Signature Standard Range', 'price' => 656650000, 'transmission' => 'Single Speed', 'engine' => 'Electric 48.4 kWh'],
                    ['name' => 'Signature Long Range', 'price' => 673550000, 'transmission' => 'Single Speed', 'engine' => 'Electric 65.4 kWh'],
                    ['name' => 'N Line', 'price' => 694550000, 'transmission' => 'Single Speed', 'engine' => 'Electric N Line Performance'],
                ],
            ],
        ];

        foreach ($pricelist as $item) {
            $existing = Car::where('slug', $item['slug'])->first();

            if ($existing) {
                $updateData = [
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'price' => $item['price'],
                    'variants' => $item['variants'],
                ];
                if (!empty($item['description'])) {
                    $updateData['description'] = $item['description'];
                }
                if (!empty($item['features'])) {
                    $updateData['features'] = $item['features'];
                }
                if (!empty($item['image'])) {
                    $updateData['image'] = $item['image'];
                }
                if (!empty($item['hero_image'])) {
                    $updateData['hero_image'] = $item['hero_image'];
                }
                $existing->update($updateData);
            } else {
                Car::create([
                    'name' => $item['name'],
                    'slug' => $item['slug'],
                    'category' => $item['category'],
                    'price' => $item['price'],
                    'description' => $item['description'] ?? "Unit resmi {$item['name']} OTR Surabaya dengan garansi resmi dan penawaran terbaik.",
                    'features' => $item['features'] ?? ['Hyundai SmartSense', 'Wireless Charger', 'Touchscreen Infotainment'],
                    'variants' => $item['variants'],
                    'image' => $item['image'] ?? null,
                    'hero_image' => $item['hero_image'] ?? null,
                    'is_available' => true,
                ]);
            }
        }
    }
}
