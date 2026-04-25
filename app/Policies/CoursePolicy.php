<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('courses.view');
    }

    public function view(User $user, Course $course): bool
    {
        if (! $user->can('courses.view')) {
            return false;
        }

        if ($user->hasRole('teacher')) {
            return $course->teacher_id === $user->id;
        }

        return $course->is_active;
    }

    public function create(User $user): bool
    {
        return $user->can('courses.create');
    }

    public function update(User $user, Course $course): bool
    {
        return $user->can('courses.update') && $course->teacher_id === $user->id;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->can('courses.delete') && $course->teacher_id === $user->id;
    }
}
