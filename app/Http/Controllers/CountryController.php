<?php


namespace App\Http\Controllers;


use App\Models\Country;


class CountryController extends Controller
{
    public function index(Country $country)
    {
        $movies = $country->movies()->latest('id')->paginate(24);
        return view('countries.show', compact('country', 'movies'));
    }
}
