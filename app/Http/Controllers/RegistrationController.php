<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    
    public function processForm(Request $request)
    {
        
        $validatedData = $request->validate([
        'nama_lengkap' => 'required|string|max:255',
        'no_ktp' => 'required|string|max:255|unique:registrations,no_ktp',
        'alamat_rumah' => 'nullable|string',
        'email' => 'required|string|email|max:255|unique:registrations,email',
        'nomer_hp' => 'nullable|string|max:20',
        ]);
      
        Registration::create($validatedData);

       
        return redirect()->back()->with('success', 'Pendaftaran berhasil!');
    }
}