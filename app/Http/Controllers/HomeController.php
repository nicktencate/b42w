<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Service\ProjectsService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct()
    {
    }

    public function index(): View
    {
        return view('home');
    }
}
