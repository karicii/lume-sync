<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\CSRF;
use App\Core\Session;
use App\Models\Link;
use App\Models\Profile;

class DashboardController extends Controller
{
    private Link    $links;
    private Profile $profiles;

    public function __construct()
    {
        parent::__construct();
        $this->links    = new Link();
        $this->profiles = new Profile();
    }

    // ── GET /dashboard ─────────────────────────────────────────────────────
    public function index(): void
    {
        $this->requireAuth();

        $userId  = Session::userId();
        $user    = Session::user();
        $profile = $this->profiles->findByUserId($userId);
        $links   = $this->links->findByUserId($userId);

        $this->render('dashboard/index', [
            'title'       => 'Dashboard — Sync',
            'user'        => $user,
            'profile'     => $profile,
            'links'       => $links,
            'totalClicks' => $this->links->totalClicksByUser($userId),
            'success'     => Session::getFlash('success'),
            'error'       => Session::getFlash('error'),
        ]);
    }

    // ── GET /dashboard/links ───────────────────────────────────────────────
    public function links(): void
    {
        $this->requireAuth();

        $this->render('dashboard/links', [
            'title'   => 'Manage Links — Sync',
            'user'    => Session::user(),
            'links'   => $this->links->findByUserId(Session::userId()),
            'success' => Session::getFlash('success'),
            'error'   => Session::getFlash('error'),
        ]);
    }

    // ── POST /dashboard/links/add ──────────────────────────────────────────
    public function addLink(): void
    {
        $this->requireAuth();
        CSRF::enforceOrFail();

        $title = trim($_POST['title'] ?? '');
        $url   = trim($_POST['url']   ?? '');
        $icon  = trim($_POST['icon']  ?? 'link');

        if ($title === '' || $url === '') {
            $this->redirectWithError('/dashboard/links', 'Title and URL are required.');
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            $this->redirectWithError('/dashboard/links', 'Please enter a valid URL.');
        }

        $this->links->create(Session::userId(), $title, $url, $icon);
        $this->redirectWithSuccess('/dashboard/links', 'Link added successfully.');
    }

    // ── POST /dashboard/links/toggle (AJAX) ────────────────────────────────
    public function toggleLink(): void
    {
        $this->requireAuth();
        CSRF::enforceOrFail();

        $linkId = (int)($_POST['link_id'] ?? 0);
        $this->links->toggleActive($linkId, Session::userId());

        $this->json(['status' => 'ok', 'csrf' => CSRF::token()]);
    }

    // ── POST /dashboard/links/delete ───────────────────────────────────────
    public function deleteLink(): void
    {
        $this->requireAuth();
        CSRF::enforceOrFail();

        $this->links->delete((int)($_POST['link_id'] ?? 0), Session::userId());
        $this->redirectWithSuccess('/dashboard/links', 'Link removed.');
    }

    // ── POST /dashboard/links/reorder (AJAX) ──────────────────────────────
    public function reorderLinks(): void
    {
        $this->requireAuth();
        CSRF::enforceOrFail();

        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true);
        $ids  = $data['ids'] ?? [];

        if (!is_array($ids)) {
            $this->json(['error' => 'Invalid payload'], 400);
        }

        $this->links->reorder(Session::userId(), array_map('intval', $ids));
        $this->json(['status' => 'ok', 'csrf' => CSRF::token()]);
    }

    // ── GET /dashboard/profile ─────────────────────────────────────────────
    public function showProfile(): void
    {
        $this->requireAuth();

        $userId = Session::userId();

        $this->render('profile/edit', [
            'title'   => 'Edit Profile — Sync',
            'user'    => Session::user(),
            'profile' => $this->profiles->findByUserId($userId),
            'success' => Session::getFlash('success'),
            'error'   => Session::getFlash('error'),
            'themes'  => ['dark', 'light', 'purple', 'cyan', 'rose'],
        ]);
    }

    // ── POST /dashboard/profile ────────────────────────────────────────────
    public function updateProfile(): void
    {
        $this->requireAuth();
        CSRF::enforceOrFail();

        $userId      = Session::userId();
        $displayName = trim($_POST['display_name'] ?? '');
        $bio         = trim($_POST['bio'] ?? '');
        $theme       = trim($_POST['theme'] ?? 'dark');
        $validThemes = ['dark', 'light', 'purple', 'cyan', 'rose'];

        $data = [
            'display_name' => mb_substr($displayName, 0, 100),
            'bio'          => mb_substr($bio, 0, 500),
            'theme'        => in_array($theme, $validThemes, true) ? $theme : 'dark',
        ];

        // Handle avatar upload
        if (!empty($_FILES['avatar']['tmp_name'])) {
            $avatarUrl = $this->handleAvatarUpload($_FILES['avatar'], $userId);
            if ($avatarUrl === false) {
                $this->redirectWithError('/dashboard/profile', 'Invalid image. Must be JPG/PNG/GIF/WebP under 2MB.');
            }
            $data['avatar_url'] = $avatarUrl;
        }

        $this->profiles->update($userId, $data);
        $this->redirectWithSuccess('/dashboard/profile', 'Profile updated.');
    }

    // ── Avatar handling ────────────────────────────────────────────────────
    private function handleAvatarUpload(array $file, int $userId): string|false
    {
        $allowedMime = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize     = $this->appConfig['max_upload'];
        $uploadDir   = $this->appConfig['upload_dir'] . '/avatars/';

        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > $maxSize) {
            return false;
        }

        // Verify MIME via file content, not extension
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);

        if (!in_array($mime, $allowedMime, true)) {
            return false;
        }

        $ext      = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            default      => 'bin',
        };
        $filename = "avatar_{$userId}_" . bin2hex(random_bytes(8)) . ".{$ext}";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return false;
        }

        return '/assets/uploads/avatars/' . $filename;
    }
}
