<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    //
    public function index(): string {

    return 'data buku';
    }

    public function create(): string {

    return 'buat buku';
    }

       public function show(string $id): string {

    return 'show buku';
    }




}
