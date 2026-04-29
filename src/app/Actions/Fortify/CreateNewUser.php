<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\Category;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    public function create(array $input): User
    {
        $request = RegisterRequest::create('/register', 'POST', $input);
        $request->setContainer(app());
        $request->setRedirector(app('redirect'));

        $request->validateResolved();
        $validated = $request->validated();
        $hashedPassword = Hash::make($validated['password']);

        return DB::transaction(function () use ($validated, $hashedPassword) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $hashedPassword,
            ]);

            Category::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $hashedPassword,
            ]);

            return $user;
        });
    }
}