<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker; 
use Illuminate\Support\Facades\DB;

class RumahNopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        $faker = Faker::create('id_ID');
        $kodeWilayah = array('3271011001',
                            '3271011002',
                            '3271011003',
                            '3271011004',
                            '3271011005',
                            '3271011006',
                            '3271011007',
                            '3271011008',
                            '3271011009',
                            '3271011010',
                            '3271011011',
                            '3271011012',
                            '3271011013',
                            '3271011014',
                            '3271011015',
                            '3271011016',
                            '3271021001',
                            '3271021002',
                            '3271021003',
                            '3271021004',
                            '3271021005',
                            '3271021006',
                            '3271031001',
                            '3271031002',
                            '3271031003',
                            '3271031004',
                            '3271031005',
                            '3271031006',
                            '3271031007',
                            '3271031008',
                            '3271031009',
                            '3271031010',
                            '3271031011',
                            '3271041001',
                            '3271041002',
                            '3271041003',
                            '3271041004',
                            '3271041005',
                            '3271041006',
                            '3271041007',
                            '3271041008',
                            '3271041009',
                            '3271041010',
                            '3271041011',
                            '3271041012',
                            '3271041013',
                            '3271041014',
                            '3271041015',
                            '3271041016',
                            '3271051001',
                            '3271051002',
                            '3271051003',
                            '3271051004',
                            '3271051005',
                            '3271051006',
                            '3271051007',
                            '3271051008',
                            '3271061001',
                            '3271061002',
                            '3271061003',
                            '3271061004',
                            '3271061005',
                            '3271061006',
                            '3271061007',
                            '3271061008',
                            '3271061009',
                            '3271061010',
                            '3271061011'
                        );

            $kodeKecamatan = array('327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327101',
                            '327102',
                            '327102',
                            '327102',
                            '327102',
                            '327102',
                            '327102',
                            '327103',
                            '327103',
                            '327103',
                            '327103',
                            '327103',
                            '327103',
                            '327103',
                            '327103',
                            '327103',
                            '327103',
                            '327103',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327104',
                            '327105',
                            '327105',
                            '327105',
                            '327105',
                            '327105',
                            '327105',
                            '327105',
                            '327105',
                            '327106',
                            '327106',
                            '327106',
                            '327106',
                            '327106',
                            '327106',
                            '327106',
                            '327106',
                            '327106',
                            '327106',
                            '327106'
                    );
            for($i=0;$i<500;$i++){
            $kode_rumah = "NOP".date("ymd").sprintf("%06d", $i);
            $tgl = rand(1,28);
            $tgl_lahir = str_pad($tgl, 2, '0', STR_PAD_LEFT);
            $bulan_lahir = str_pad(rand(1,12), 2, '0', STR_PAD_LEFT);
            $thn_lahir = rand(1956, 2004); 
            $tahun_lahir = substr($thn_lahir, 0, 2);
            $no_urut = str_pad(rand(1,10), 4, '0', STR_PAD_LEFT);
            $nik = $faker->randomElement($kodeKecamatan)."".$tgl_lahir."".$bulan_lahir."".$tahun_lahir.$no_urut; 

            DB::table('rumah_nop')->insert([
                'kode_rumah' => $kode_rumah,
                'nop' => rand(10,99).'.'.rand(10,99).'.'.rand(112,999).'.'.rand(234,999).rand(234,999).'-'.rand(1245,3712).'.'.rand(0,9),
                'kode_wilayah' => $faker->randomElement($kodeWilayah),
                'alamat' => $faker->address,
                'rt' => rand(5,20),
                'rw' => rand(5,20),
                'objek_pajak' => $faker->randomElement(['bumi','bangunan', 'bumi & bangunan']),
                'luas_tanah' => rand(100, 250),
                'luas_bangunan' => rand(30, 95),
                'kelas' => $faker->randomElement(['OB1','OB2','OB3']),
                'njop_per_m2' => 64000,
                'total_njop' => 1450000,
                'nik_pemilik' => $nik,
                'nama_pemilik' => $faker->name,
                'npwp' => rand(10,99).'.'.rand(112,999).'.'.rand(234,999).'3'.'-'.rand(145,312).'.000',
                'is_taken' => 0,
                'add_date' => date("Y-m-d H:i:s")    
            ]);
            
        }     
        /*
        for($i=0;$i<500;$i++){
            $tgl = rand(1,28);
            $tgl_lahir = str_pad($tgl, 2, '0', STR_PAD_LEFT);
            $bulan_lahir = str_pad(rand(1,12), 2, '0', STR_PAD_LEFT);
            $thn_lahir = rand(1956, 2004); 
            $tahun_lahir = substr($thn_lahir, 0, 2);
            $no_urut = str_pad(rand(1,10), 4, '0', STR_PAD_LEFT);
            $nik = $faker->randomElement($kodeWilayah)."".$tgl_lahir."".$bulan_lahir."".$tahun_lahir.$no_urut; 
            $kode_wilayah = $faker->randomElement($kodeWilayah); 

            DB::table('rumah_1000')->insert([
                'id_objek' => $kode_wilayah.".".rand(10000,99999),
                'kode_wilayah' => $kode_wilayah,
                'alamat' => $faker->address,
                'rt' => rand(5,20),
                'rw' => rand(5,20),
                'nik_pemilik' => $nik,
                'nama_pemilik' => $faker->name,
                'npwp' => rand(10,99).'.'.rand(112,999).'.'.rand(234,999).'3'.'-'.rand(145,312).'.000',
                'status_data' => 0,
                'add_date' => date("Y-m-d H:i:s")    
            ]);            
        }    
        */
    }
}
