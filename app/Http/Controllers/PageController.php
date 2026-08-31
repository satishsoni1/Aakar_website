<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    /**
     * Client names shown in the rolling logo bar on the home page.
     * Drop real logo files in public/images/clients/ and switch the
     * partial to <img> when they are available.
     */
    public const CLIENTS = [
        'Shapoorji Pallonji', 'Godrej Properties', 'TATA Realty', 'Mahindra Lifespace',
        'Runwal Group', 'Kanakia Spaces', 'Ajmera Group', 'Ruparel Realty',
        'D.B. Realty', 'Brookfield', 'Phoenix Mills', 'The Leela',
        'Fairmont Hotels', 'Sunteck Realty', 'Hubtown', 'Kolte Patil',
        'Rustomjee', 'Neptune Group',
    ];

    public function home()
    {
        return view('pages.home', ['clients' => self::CLIENTS]);
    }
}
