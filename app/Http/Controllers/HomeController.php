<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\About;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\Contact;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $hero = Hero::where('is_active', true)->first();
        $about = About::first();
        $services = Service::where('is_active', true)->orderBy('order')->get();
        $portfolios = Portfolio::where('is_active', true)->orderBy('order')->get();
        $teams = Team::where('is_active', true)->orderBy('order')->get();
        $testimonials = Testimonial::where('is_active', true)->get();

        return view('home', compact(
            'hero', 'about', 'services',
            'portfolios', 'teams', 'testimonials'
        ));
    }
     // Tambah method ini
    public function contact(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        Contact::create($request->all());

        return redirect()->route('home', '#contact')->with('success', 'Pesan berhasil dikirim!');
    }
}

