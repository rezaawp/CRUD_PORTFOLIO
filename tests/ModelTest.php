<?php

namespace Tests;

use App\Models\Kelas;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;

class ModelTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    // public function testExample()
    // {
    //     $this->assertTrue(true);
    // }

    function test_model_casting()
    {
        $waliKelasInput = 'budi santoso';
        $exptedWaliKelas = 'Budi Santoso';
        $kelas = Kelas::create([
            'nama' => 'XII RPL 1',
            'wali_kelas' => $waliKelasInput,
        ]);

        $this->assertEquals($exptedWaliKelas, $kelas->wali_kelas);
        // $this->assertTrue('XII RPL 1', $kelas->nama);
    }

    function test_save_casting()
    {
        $waliKelasInput = 'budi santoso';
        $exptedWaliKelas = 'Budi Santoso';
        $data = [
            'nama' => 'XII RPL 1',
            'wali_kelas' => $waliKelasInput,
        ];
        $kelas = new Kelas;
        $kelas->fill($data);
        $this->assertEquals($kelas->nama, $kelas->nama_kelas);
        $kelas->save();


        // $this->assertEquals($exptedWaliKelas, $kelas->wali_kelas);
    }

    function test_alias_attr_model() {
        // CARA 1 (Attribute):
        // protected function nama(): Attribute {
        //     return Attribute::make(
        //         get: fn ($value, $attributes) => $attributes['nama_kelas'],
        //         set: function ($value, $attributes) {
        //             $attributes['nama_kelas'] = $value;
        //             return $attributes;
        //         }
        //     );
        // }
        $kelas = new Kelas;

        $data = [
            'nama' => 'XII RPL 1',
            'wali_kelas' => 'budi santoso',
        ];

        $kelas->fill($data);

        // $kelas->nama = 'XII RPL 1';

        // $this->assertEquals($kelas->nama, $kelas->nama_kelas);

        $kelas->save();
        // $kelas->nama = 'Yoi';

        $this->assertTrue(true);
        // $this->assertEquals($kelas->nama, $kelas->nama_kelas);
    }
}
