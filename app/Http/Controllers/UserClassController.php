<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;

class UserClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::orderBy('nama_kelas')->get();

        return view('user.classes.index', compact('classes'));
    }
}
