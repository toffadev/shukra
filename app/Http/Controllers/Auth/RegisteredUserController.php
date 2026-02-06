<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Partnership;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $partnerships = Partnership::latest()->get();
        return view('auth.register', compact('partnerships'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string'], // Le numéro de téléphone est facultatif
        ]);

        // Vérifier si un numéro de téléphone a été fourni
        $phone = null;
        if ($request->filled('phone') && $request->filled('indicatifTel')) {
            // Combiner l'indicatif et le numéro
            $phone = '+' . $request->indicatifTel . $request->phone;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $phone, // Enregistrer le numéro complet si fourni
        ]);

        event(new Registered($user));

        Auth::login($user);

        if (session()->has('checkout_data')) {
            return redirect()->route('checkout');
        }

        return redirect(route('account', absolute: false));
    }
}
