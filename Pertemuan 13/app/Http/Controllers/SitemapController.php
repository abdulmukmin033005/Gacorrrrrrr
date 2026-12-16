<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $programs = Program::query()->orderBy('id')->get();

        return response()->view('sitemap', [
            'programs' => $programs,
        ], 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
