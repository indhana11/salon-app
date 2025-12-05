<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
    {
        public function run()
        {
            // Hair Specialist
            Employee::create(['name'=>'Rudi','specialty'=>'Hair & Cutting','phone'=>'081234567890']);
            Employee::create(['name'=>'Dina','specialty'=>'Hair Coloring','phone'=>'081298765432']);
            Employee::create(['name'=>'Bambang','specialty'=>'Hair Treatment','phone'=>'081345678901']);
            Employee::create(['name'=>'Siti','specialty'=>'Hair Styling','phone'=>'081456789012']);
            
            // Facial Specialist
            Employee::create(['name'=>'Ratna','specialty'=>'Facial & Skincare','phone'=>'081567890123']);
            Employee::create(['name'=>'Dewi','specialty'=>'Anti Aging','phone'=>'081678901234']);
            Employee::create(['name'=>'Maya','specialty'=>'Acne Treatment','phone'=>'081789012345']);
            
            // Nails Specialist
            Employee::create(['name'=>'Lina','specialty'=>'Manicure & Pedicure','phone'=>'081890123456']);
            Employee::create(['name'=>'Citra','specialty'=>'Nail Art','phone'=>'081901234567']);
            Employee::create(['name'=>'Eka','specialty'=>'Gel Nails','phone'=>'082012345678']);
            
            // Beauty Specialist
            Employee::create(['name'=>'Bella','specialty'=>'Eyebrow & Lashes','phone'=>'082123456789']);
            Employee::create(['name'=>'Novi','specialty'=>'Makeup','phone'=>'082234567890']);
            
            // Massage Therapist
            Employee::create(['name'=>'Ahmad','specialty'=>'Massage Therapy','phone'=>'082345678901']);
            Employee::create(['name'=>'Hendra','specialty'=>'Spa & Relaxation','phone'=>'082456789012']);
        }
    }