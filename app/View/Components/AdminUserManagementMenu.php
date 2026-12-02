<?php

namespace App\View\Components;

use Illuminate\View\Component;

class AdminUserManagementMenu extends Component
{
    public function render()
    {
        $user = backpack_user();

        if (!$user || !$user->hasRole('Super Admin')) {
            return '';
        }

        return view('components.admin-user-management-menu');
    }
}
