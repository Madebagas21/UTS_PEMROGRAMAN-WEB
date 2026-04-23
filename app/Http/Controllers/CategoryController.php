<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): string 
    {
 
    return 'total buku...';

    }

    public function create() : string {

    return 'buat kategori buku' ;}


        public function Show(string $id) : string {

    return 'student ID : ' . $id;
    }

    
    
    //
}
