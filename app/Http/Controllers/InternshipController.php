<?php

namespace App\Http\Controllers;

use App\Support\InternshipContent;
use Inertia\Inertia;
use Inertia\Response;

class InternshipController extends Controller
{
    public function index(InternshipContent $content): Response
    {
        return Inertia::render('Internship/Index', [
            'content' => $content->portal(),
        ]);
    }

    public function show(string $slug, InternshipContent $content): Response
    {
        $division = $content->division($slug);

        if (! $division) {
            return Inertia::render('Internship/Show', [
                'content' => $content->portal(),
                'division' => null,
            ]);
        }

        return Inertia::render('Internship/Show', [
            'content' => $content->portal(),
            'division' => $division,
        ]);
    }
}
