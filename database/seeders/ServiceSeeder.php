<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
    {
        public function run()
        {
            // Hair Services
            Service::create(['name'=>'Potong Rambut Pria', 'category'=>'Hair', 'description'=>'Potong rambut dengan gaya modern', 'price'=>35000, 'duration_minutes'=>30]);
            Service::create(['name'=>'Potong Rambut Wanita', 'category'=>'Hair', 'description'=>'Potongan rambut custom untuk wanita', 'price'=>50000, 'duration_minutes'=>45]);
            Service::create(['name'=>'Hair Coloring', 'category'=>'Hair', 'description'=>'Pewarnaan rambut profesional', 'price'=>200000, 'duration_minutes'=>120]);
            Service::create(['name'=>'Hair Bleaching', 'category'=>'Hair', 'description'=>'Pemucatan rambut', 'price'=>250000, 'duration_minutes'=>150]);
            Service::create(['name'=>'Hair Treatment', 'category'=>'Hair', 'description'=>'Perawatan rambut intensif', 'price'=>120000, 'duration_minutes'=>60]);
            Service::create(['name'=>'Smoothing Rambut', 'category'=>'Hair', 'description'=>'Pelurusan rambut', 'price'=>350000, 'duration_minutes'=>180]);
            
            // Face Services
            Service::create(['name'=>'Facial Bersih', 'category'=>'Face', 'description'=>'Pembersihan wajah mendalam', 'price'=>75000, 'duration_minutes'=>45]);
            Service::create(['name'=>'Facial Premium', 'category'=>'Face', 'description'=>'Facial dengan produk premium', 'price'=>150000, 'duration_minutes'=>90]);
            Service::create(['name'=>'Acne Treatment', 'category'=>'Face', 'description'=>'Perawatan jerawat', 'price'=>100000, 'duration_minutes'=>60]);
            Service::create(['name'=>'Anti Aging Facial', 'category'=>'Face', 'description'=>'Facial anti penuaan', 'price'=>180000, 'duration_minutes'=>90]);
            
            // Nails Services
            Service::create(['name'=>'Manicure', 'category'=>'Nails', 'description'=>'Perawatan kuku tangan', 'price'=>60000, 'duration_minutes'=>45]);
            Service::create(['name'=>'Pedicure', 'category'=>'Nails', 'description'=>'Perawatan kuku kaki', 'price'=>70000, 'duration_minutes'=>50]);
            Service::create(['name'=>'Gel Nails', 'category'=>'Nails', 'description'=>'Cat kuku gel tahan lama', 'price'=>120000, 'duration_minutes'=>60]);
            Service::create(['name'=>'Nail Art', 'category'=>'Nails', 'description'=>'Desain kuku custom', 'price'=>150000, 'duration_minutes'=>90]);
            
            // Eyebrow & Lashes
            Service::create(['name'=>'Eyebrow Threading', 'category'=>'Eyebrow/Lashes', 'description'=>'Pembentukan alis modern', 'price'=>40000, 'duration_minutes'=>20]);
            Service::create(['name'=>'Eyebrow Tattooing', 'category'=>'Eyebrow/Lashes', 'description'=>'Tato alis semi permanen', 'price'=>300000, 'duration_minutes'=>120]);
            Service::create(['name'=>'Eyelash Extension', 'category'=>'Eyebrow/Lashes', 'description'=>'Perpanjangan bulu mata', 'price'=>200000, 'duration_minutes'=>90]);
            
            // Massage & Spa
            Service::create(['name'=>'Head Massage', 'category'=>'Massage/Spa', 'description'=>'Pijat kepala relaksasi', 'price'=>80000, 'duration_minutes'=>45]);
            Service::create(['name'=>'Full Body Massage', 'category'=>'Massage/Spa', 'description'=>'Pijat seluruh tubuh', 'price'=>200000, 'duration_minutes'=>90]);
            Service::create(['name'=>'Aromatherapy', 'category'=>'Massage/Spa', 'description'=>'Terapi aromaterapi', 'price'=>150000, 'duration_minutes'=>60]);
        }
    }