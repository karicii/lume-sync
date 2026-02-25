<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('landing/index', [
            'title'       => 'Sync — Your Link in Bio, Reimagined',
            'isLoggedIn'  => Session::isLoggedIn(),
        ]);
    }

    public function notFound(): void
    {
        $this->render('errors/404', [
            'title' => '404 — Page Not Found',
        ]);
    }
}
