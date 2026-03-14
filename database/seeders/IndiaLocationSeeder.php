<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\State;
use App\Models\City;

class IndiaLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $states = [
            'Uttar Pradesh' => [
                'Lucknow','Kanpur','Varanasi','Agra','Prayagraj','Ghaziabad','Noida','Meerut','Bareilly','Aligarh','Farrukhabad'
            ],

            'Maharashtra' => [
                'Mumbai','Pune','Nagpur','Nashik','Aurangabad','Solapur','Thane'
            ],

            'Delhi' => [
                'New Delhi','Dwarka','Rohini','Saket','Karol Bagh'
            ],

            'Rajasthan' => [
                'Jaipur','Udaipur','Jodhpur','Kota','Bikaner','Ajmer'
            ],

            'Tamil Nadu' => [
                'Chennai','Coimbatore','Madurai','Salem','Tiruchirappalli'
            ],

            'Karnataka' => [
                'Bengaluru','Mysuru','Hubli','Mangalore','Belgaum'
            ],
        ];

         foreach ($states as $stateName => $cities) {

            $state = State::create([
                'name' => $stateName
            ]);

            foreach ($cities as $city) {
                City::create([
                    'state_id' => $state->id,
                    'name' => $city
                ]);
            }
    }
}
}