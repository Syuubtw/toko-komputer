<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $data = [

            // ---------------- PROCESSOR (8) ----------------
            ['category'=>'Processor','name'=>'Intel Core i3 12100F','price'=>1650000,'stock'=>20,'image'=>'products/i3.jpg',
            'description'=>"Prosesor Intel generasi ke-12 dengan 4 core dan 8 thread.
Cocok untuk gaming ringan dan pekerjaan multitasking.
Base clock 3.3GHz, turbo boost hingga 4.3GHz.
TDP rendah, sangat hemat daya."],

            ['category'=>'Processor','name'=>'Intel Core i5 12400F','price'=>2350000,'stock'=>18,'image'=>'products/i5.jpg',
            'description'=>"Pilihan terbaik kelas menengah.
6 core, 12 thread. Performa stabil gaming & editing.
Wajib pakai VGA karena tanpa iGPU."],

            ['category'=>'Processor','name'=>'Intel Core i7 12700KF','price'=>4900000,'stock'=>10,'image'=>'products/i7.jpg',
            'description'=>"12 core hybrid (8P+4E) ideal untuk streaming dan rendering.
Turbo hingga 5.0GHz. Sangat kuat untuk produksi konten."],

            ['category'=>'Processor','name'=>'AMD Ryzen 5 5600','price'=>2000000,'stock'=>24,'image'=>'products/r5.jpg',
            'description'=>"Ryzen value terbaik.
6 core 12 thread Zen 3, cocok gaming 1080p high."],

            ['category'=>'Processor','name'=>'AMD Ryzen 7 5800X','price'=>3500000,'stock'=>14,'image'=>'products/r7.jpg',
            'description'=>"8 core 16 thread, juara editing dan gaming super smooth 1440p."],

            ['category'=>'Processor','name'=>'AMD Ryzen 9 5900X','price'=>5100000,'stock'=>9,'image'=>'products/r9.jpg',
            'description'=>"12 core 24 thread, pilihan profesional video editor, animator, developer."],

            ['category'=>'Processor','name'=>'Intel Core i9 13900KF','price'=>8900000,'stock'=>6,'image'=>'products/i9.jpg',
            'description'=>"Flagship 24 core untuk AI, rendering, dan workstation heavy load."],

            ['category'=>'Processor','name'=>'AMD Ryzen 7 7700X','price'=>5200000,'stock'=>11,'image'=>'products/r7-7700.jpg',
            'description'=>"Zen 4 DDR5 ready, future-proof untuk platform AM5."],

            // ---------------- POWER SUPPLY (8) ---------------
            ['category'=>'Power Supply','name'=>'Corsair VS450','price'=>550000,'stock'=>30,'image'=>'products/psu1.jpg',
            'description'=>"PSU entry-level 450W, cocok PC kasual. Certified 80+ White."],

            ['category'=>'Power Supply','name'=>'Cooler Master MWE 550 Bronze','price'=>780000,'stock'=>20,'image'=>'products/psu2.jpg',
            'description'=>"80+ Bronze, cocok gaming mid-range."],

            ['category'=>'Power Supply','name'=>'FSP HV Pro 650W','price'=>920000,'stock'=>18,'image'=>'products/psu3.jpg',
            'description'=>"650W untuk PC modern. Proteksi lengkap OVP / OCP / SCP."],

            ['category'=>'Power Supply','name'=>'Seasonic S12III 500W','price'=>900000,'stock'=>17,'image'=>'products/psu4.jpg',
            'description'=>"Sangat awet, stabil, recommended untuk gaming ringan."],

            ['category'=>'Power Supply','name'=>'Corsair RM750','price'=>1450000,'stock'=>9,'image'=>'products/psu5.jpg',
            'description'=>"Modular 750W Gold, cocok RTX series."],

            ['category'=>'Power Supply','name'=>'Asus TUF Gaming 750W','price'=>1700000,'stock'=>7,'image'=>'products/psu6.jpg',
            'description'=>"Durability ala militer, tahan beban tinggi."],

            ['category'=>'Power Supply','name'=>'MSI MPG A850G','price'=>1850000,'stock'=>5,'image'=>'products/psu7.jpg',
            'description'=>"850W GOLD Fully modular, future-proof."],

            ['category'=>'Power Supply','name'=>'EVGA SuperNOVA 1000W','price'=>2500000,'stock'=>4,'image'=>'products/psu8.jpg',
            'description'=>"PSU premium 1000W untuk editing dan AI workload."] ,


            // ---------------- VGA (8) ----------------
            ['category'=>'VGA','name'=>'GTX 1650 4GB','price'=>2100000,'stock'=>15,'image'=>'products/vga1.jpg',
            'description'=>"VGA irit daya tanpa power tambahan. Cocok gaming esports 1080p."],

            ['category'=>'VGA','name'=>'GTX 1660 Super 6GB','price'=>3200000,'stock'=>13,'image'=>'products/vga2.jpg',
            'description'=>"Performa kuat untuk game AAA low-medium."],

            ['category'=>'VGA','name'=>'RTX 3050 8GB','price'=>3800000,'stock'=>12,'image'=>'products/vga3.jpg',
            'description'=>"Entry RTX dengan ray tracing ringan."],

            ['category'=>'VGA','name'=>'RTX 3060 12GB','price'=>4700000,'stock'=>10,'image'=>'products/vga4.jpg',
            'description'=>"Favorite 1080p ultra dan creator content."],

            ['category'=>'VGA','name'=>'RTX 4060 8GB','price'=>5200000,'stock'=>9,'image'=>'products/vga5.jpg',
            'description'=>"Generasi terbaru dengan efisiensi tinggi."],

            ['category'=>'VGA','name'=>'RTX 4070 12GB','price'=>8500000,'stock'=>6,'image'=>'products/vga6.jpg',
            'description'=>"1440p monster, sangat kencang dan hemat daya."],

            ['category'=>'VGA','name'=>'RTX 4080 Super 16GB','price'=>15500000,'stock'=>3,'image'=>'products/vga7.jpg',
            'description'=>"Workstation kelas berat dan gaming 4K."],

            ['category'=>'VGA','name'=>'RTX 4090 24GB','price'=>27500000,'stock'=>2,'image'=>'products/vga8.jpg',
            'description'=>"GPU terkuat di dunia, editing 8K dan AI model training."],


            // ---------------- CASE (8) ----------------
            ['category'=>'Case','name'=>'Cube Mini ITX','price'=>350000,'stock'=>20,'image'=>'products/case1.jpg',
            'description'=>"Case mini untuk PC compact dan hemat ruang."],

            ['category'=>'Case','name'=>'Gaming RGB ATX','price'=>550000,'stock'=>18,'image'=>'products/case2.jpg',
            'description'=>"ATX full RGB dengan airflow optimal."],

            ['category'=>'Case','name'=>'Mid Tower Mesh','price'=>750000,'stock'=>15,'image'=>'products/case3.jpg',
            'description'=>"Airflow besar untuk gaming suhu rendah."],

            ['category'=>'Case','name'=>'Silent Workstation','price'=>920000,'stock'=>10,'image'=>'products/case4.jpg',
            'description'=>"Case kedap suara, ideal editing / kantor."],

            ['category'=>'Case','name'=>'Tempered Glass Pro','price'=>1100000,'stock'=>8,'image'=>'products/case5.jpg',
            'description'=>"Desain premium dengan panel kaca tebal."],

            ['category'=>'Case','name'=>'ARGB Full Tower','price'=>1350000,'stock'=>7,'image'=>'products/case6.jpg',
            'description'=>"Full tower untuk setup GPU besar."],

            ['category'=>'Case','name'=>'NZXT H510 Inspired','price'=>1400000,'stock'=>6,'image'=>'products/case7.jpg',
            'description'=>"Clean aesthetics minimalis modern."],

            ['category'=>'Case','name'=>'Lian Li Style Mesh','price'=>1650000,'stock'=>5,'image'=>'products/case8.jpg',
            'description'=>"Classy + airflow terbaik di kelasnya."],


            // ---------------- MOTHERBOARD (8) ----------------
            ['category'=>'Motherboard','name'=>'H610M Intel','price'=>1250000,'stock'=>20,'image'=>'products/mb1.jpg',
            'description'=>"Motherboard ekonomis pendukung Intel gen 12."],

            ['category'=>'Motherboard','name'=>'B660M DDR4','price'=>1750000,'stock'=>15,'image'=>'products/mb2.jpg',
            'description'=>"Pilihan keseimbangan harga & fitur Intel."],

            ['category'=>'Motherboard','name'=>'B760M DDR5','price'=>2300000,'stock'=>12,'image'=>'products/mb3.jpg',
            'description'=>"Siap DDR5 untuk masa depan Intel."],

            ['category'=>'Motherboard','name'=>'Z690 ATX','price'=>3800000,'stock'=>8,'image'=>'products/mb4.jpg',
            'description'=>"High-end OC support, fitur premium."],

            ['category'=>'Motherboard','name'=>'A520M AM4','price'=>1200000,'stock'=>18,'image'=>'products/mb5.jpg',
            'description'=>"Murah & ideal Ryzen gen 3."],

            ['category'=>'Motherboard','name'=>'B550M','price'=>1750000,'stock'=>14,'image'=>'products/mb6.jpg',
            'description'=>"Mainstream terbaik untuk Ryzen Zen 3."],

            ['category'=>'Motherboard','name'=>'X570 Gaming','price'=>3100000,'stock'=>7,'image'=>'products/mb7.jpg',
            'description'=>"Mobo premium untuk Ryzen enthusiast."],

            ['category'=>'Motherboard','name'=>'X670E AM5','price'=>5200000,'stock'=>5,'image'=>'products/mb8.jpg',
            'description'=>"Ultimate chipset AM5 untuk Ryzen 7000."],


            // ---------------- MONITOR (8) ----------------
            ['category'=>'Monitor','name'=>'24\" IPS 1080p 75Hz','price'=>1200000,'stock'=>20,'image'=>'products/mon1.jpg',
            'description'=>"Monitor IPS dengan warna akurat dan sudut lebar."],

            ['category'=>'Monitor','name'=>'27\" IPS 1080p 75Hz','price'=>1700000,'stock'=>18,'image'=>'products/mon2.jpg',
            'description'=>"Layar besar nyaman untuk multitasking."],

            ['category'=>'Monitor','name'=>'24\" 144Hz Gaming','price'=>1900000,'stock'=>15,'image'=>'products/mon3.jpg',
            'description'=>"Refresh tinggi untuk competitive esports."],

            ['category'=>'Monitor','name'=>'27\" 144Hz Gaming','price'=>2400000,'stock'=>14,'image'=>'products/mon4.jpg',
            'description'=>"Perpaduan manis gaming dan produktivitas."],

            ['category'=>'Monitor','name'=>'1440p 165Hz','price'=>3150000,'stock'=>10,'image'=>'products/mon5.jpg',
            'description'=>"1440p high refresh untuk gamer serius."],

            ['category'=>'Monitor','name'=>'4K UHD 60Hz','price'=>3900000,'stock'=>9,'image'=>'products/mon6.jpg',
            'description'=>"Cocok editing foto/video & produktivitas."],

            ['category'=>'Monitor','name'=>'Ultrawide 34\"','price'=>5400000,'stock'=>6,'image'=>'products/mon7.jpg',
            'description'=>"Super luas untuk work + gaming immersion."],

            ['category'=>'Monitor','name'=>'OLED 27\"','price'=>9800000,'stock'=>3,'image'=>'products/mon8.jpg',
            'description'=>"OLED premium, warna sempurna + response time 0.1ms."],
        ];

        foreach ($data as $p) {
            $cat = Category::where('name',$p['category'])->first();
            if ($cat) {
                Product::create([
                    'category_id'=>$cat->id,
                    'name'=>$p['name'],
                    'price'=>$p['price'],
                    'stock'=>$p['stock'],
                    'image'=>$p['image'],
                    'description'=>$p['description'],
                ]);
            }
        }
    }
}
