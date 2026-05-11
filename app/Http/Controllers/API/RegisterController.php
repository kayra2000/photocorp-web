<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RegisterUser;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(RegisterUser::where('status', 1)->get(), 200);
    }

    public function home()
    {
        return view('api.register.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'studio_name' => 'required|string',
                'contact_person' => 'required|string',
                'email' => 'required|string|email|unique:register_user,email',
                'mobile' => 'required|string|max:15',
                'address' => 'required|string|max:255',
                'remarks' => 'nullable|string|max:255',
            ]);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            if (isset($errors['email'])) {
                return response()->json([
                    'message' => 'Email already exists. Please use a different email.',
                    'errors' => $errors
                ], 422);
            }

            return response()->json([
                'message' => 'Validation error.',
                'errors' => $errors
            ], 422);
        }

        $generatedPassword = Str::random(6);

        RegisterUser::create([
            'studio_name' => $request->studio_name,
            'contact_person' => $request->contact_person,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'address' => $request->address,
            'remarks' => $request->remarks,
            'password' => Hash::make($generatedPassword),
            'plan_password' => $generatedPassword,
        ]);

        return response()->json(['message' => 'User Registered successfully.'], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $registerUser = RegisterUser::where('id', $id)
            ->where('status', 1)
            ->first();

        if (!$registerUser) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json($registerUser, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
