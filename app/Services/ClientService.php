<?php

namespace App\Services;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/** A client is a user (login) with a student record (training). Keeps both in step. */
class ClientService
{
    /** @param array{name: string, phone: string, password: string} $data */
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::forceCreate($data + ['role' => 'student', 'is_active' => true]);
            Student::create(['user_id' => $user->id] + $this->studentData($data));

            return $user;
        });
    }

    /** @param array{name: string, phone: string, is_active: bool, password?: string} $data */
    public function update(User $user, array $data): void
    {
        DB::transaction(function () use ($user, $data) {
            $user->forceFill($data)->save();
            $user->student->update($this->studentData($data));
        });
    }

    private function studentData(array $data): array
    {
        [$first, $last] = explode(' ', $data['name'], 2) + [1 => ''];

        return ['first_name' => $first, 'last_name' => $last, 'phone' => $data['phone']];
    }
}
