<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EmployeePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Employee $employee)
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $user->employee->department_id === $employee->department_id;
        }

        return $user->employee->id === $employee->id;
    }

    public function create(User $user)
    {
        return $user->hasRole(['admin', 'manager']);
    }

    public function update(User $user, Employee $employee)
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $user->employee->department_id === $employee->department_id;
        }

        return $user->employee->id === $employee->id;
    }

    public function delete(User $user, Employee $employee)
    {
        return $user->hasRole('admin');
    }
} 