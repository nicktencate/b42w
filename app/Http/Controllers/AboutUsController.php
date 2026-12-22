<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\TeamMember;
use App\Service\ProjectsService;
use Illuminate\View\View;

class AboutUsController extends Controller
{
    public function __construct()
    {
    }

    public function index(): View
    {
        $teamMembers = array();

        $teamMembers[] = new TeamMember([
            'name' => 'Nick ten Cate',
            'tagline' => 'Gisteren is ook een haalbare deadline.',
            'avatar' => 'about_us_byte3.png',
            'linkedIn' => 'nicktencate',
        ]);

        $teamMembers[] = new TeamMember([
            'name' => 'Mark Janssen',
            'tagline' => 'Automatiseren tot de mensheid niet meer nodig is.',
            'avatar' => 'about_us_byte2.png',
            'linkedIn' => 'markmjanssen',
        ]);

        $teamMembers[] = new TeamMember([
            'name' => 'Herman van Rink',
            'tagline' => 'Ja dat kan wel.',
            'avatar' => 'about_us_byte1.png',
            'linkedIn' => 'herman-van-rink-79b46a87',
        ]);

        $teamMembers[] = new TeamMember([
            'name' => 'Dennis van Zuijlekom',
            'tagline' => 'Mostly harmless.',
            'avatar' => 'about_us_byte4.png',
            'linkedIn' => 'dvanzuijlekom',
        ]);

        shuffle($teamMembers);

        return view('about_us', ["teamMembers" => $teamMembers]);
    }
}
