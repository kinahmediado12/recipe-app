<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Show the About Us page.
     */
    public function about()
    {
        $members = [
            [
                'name'   => 'DAPHNY ANDRIA G. LAROA',
                'role'   => 'Developer',
                'bio'    => 'Responsible for building the Laravel backend, implementing CRUD logic, and setting up the database architecture.',
                'icon'   => '👩‍💻',
                'color'  => 'primary',
            ],
            [
                'name'   => 'ANNA MAE GUNDAO',
                'role'   => 'UI/UX Designer',
                'bio'    => 'Crafted the UI/UX design using Bootstrap and Blade templates, ensuring a clean and responsive user experience.',
                'icon'   => '🎨',
                'color'  => 'success',
            ],
            [
                'name'   => 'KINAH A. MEDIADO',
                'role'   => 'Database Administrator',
                'bio'    => 'Designed and managed the MySQL database schema, wrote migrations, and ensured data integrity throughout the application.',
                'icon'   => '🗄️',
                'color'  => 'warning',
            ],
        ];

        return view('pages.about', compact('members'));
    }
}
