<?php

namespace App\Http\Controllers;

use App\Support\LandingContent;
use Inertia\Inertia;
use Inertia\Response;

class LandingController extends Controller
{
    public function index(LandingContent $content): Response
    {
        return Inertia::render('Landing/Index', [
            'content' => $content->build(),
        ]);
    }
}
