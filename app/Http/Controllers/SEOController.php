<?php

namespace App\Http\Controllers;

use Statamic\Facades\GlobalSet;

/**
 * Class SEOController
 * @package App\Http\Controllers
 */
class SEOController extends Controller
{
    /**
     * @return mixed
     */
    public function robots()
    {
        $robots = GlobalSet::find('seo')->fileData()['data']['robots_txt'];

        return response($robots, 200)
            ->header('Content-Type', 'text/plain');
    }
}
