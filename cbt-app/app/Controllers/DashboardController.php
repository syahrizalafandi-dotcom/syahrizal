<?php
namespace App\Controllers;

use Core\Controller;

class DashboardController extends Controller
{
    public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            return;
        }

        $this->view('dashboard/index', [
            'fullName' => $_SESSION['full_name'] ?? 'User',
            'roleCode' => $_SESSION['role_code'] ?? '-',
        ]);
    }
}
