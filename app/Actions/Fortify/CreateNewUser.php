<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
            'role' => ['required', 'in:examinateur,collaborateur'],
            'poste' => [
                'required_if:role,collaborateur',
                'nullable',
                'string',
                'max:100',
            ],
        ])->validate();

        return DB::transaction(function () use ($input) {

            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
                'role' => $input['role'],
            ]);

            if ($input['role'] === 'examinateur') {
                $user->examinateur()->create();
            } else {
                $user->collaborateur()->create([
                    'poste' => $input['poste'],
                ]);
            }

            return $user;
        });
    }
}
