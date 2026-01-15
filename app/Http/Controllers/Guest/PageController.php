<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use Termwind\Components\Dd;

class PageController extends Controller
{
    public function prova()
    {
        return "sto provando il controller";
    }

    public function index()
    {
        $movies = Movie::all();

        //dd($movies);

        return view("index", compact("movies"));
    }
}
