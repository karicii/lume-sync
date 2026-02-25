<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Link;
use App\Models\Profile;
use App\Models\User;

class PublicController extends Controller
{
    private User    $users;
    private Profile $profiles;
    private Link    $links;

    public function __construct()
    {
        parent::__construct();
        $this->users    = new User();
        $this->profiles = new Profile();
        $this->links    = new Link();
    }

    // ── GET /@:username ────────────────────────────────────────────────────
    public function show(string $username): void
    {
        $user = $this->users->findByUsername($username);

        if (!$user) {
            $this->abort(404);
        }

        $profile = $this->profiles->findByUserId($user['id']);
        $links   = $this->links->findByUserId($user['id'], activeOnly: true);

        $this->render('public/page', [
            'title'   => ($profile['display_name'] ?: '@' . $user['username']) . ' — Sync',
            'user'    => $user,
            'profile' => $profile,
            'links'   => $links,
        ]);
    }

    // ── GET /go/:id — click tracking + redirect ───────────────────────────
    public function go(string $id): void
    {
        $linkId = (int)$id;
        $link   = $this->links->findById($linkId);

        if (!$link || !$link['is_active']) {
            $this->redirect('/');
        }

        $this->links->recordClick($linkId);
        $this->redirect($link['url']);
    }
}
