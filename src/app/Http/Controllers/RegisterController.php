<?php 
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect('/register')
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect('/login')->with('success', 'Usuario registrado correctamente');
    }

    // Agrega estos métodos estáticos

    public static function getDocs()
    {
        // Retorna un array de tipos de documentos
        return [
            'DNI',
            'Pasaporte',
            'Cédula',
            'Otro',
        ];
    }

    public static function getRubros()
    {
        // Retorna un array de rubros
        return [
            'Tecnología',
            'Alimentos',
            'Construcción',
            'Educación',
            'Salud',
        ];
    }
}
