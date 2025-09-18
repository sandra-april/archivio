<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        return "Daftar Barang (dummy)";
    }

    public function create()
    {
        return "Form Tambah Barang";
    }

    public function edit($id)
    {
        return "Form Edit Barang dengan ID: " . $id;
    }

    public function delete($id)
    {
        return "Hapus Barang dengan ID: " . $id;
    }
}