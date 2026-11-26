<?php

namespace App\Controllers;

class Multimedia extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Tugas SISTEM MULTIMEDIA Pertemuan 1',
            'nama'  => 'Joshua Natanael Imanuel',
            'npm'   => '50423663',
            'kelas' => '4IA20'
        ];

        return view('v_multimedia', $data);
    }
}