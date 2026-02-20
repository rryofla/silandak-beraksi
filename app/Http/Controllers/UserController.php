<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(20);
        return view('user.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::find($id);
        return view('user.show', compact('user'));
    }

    public function create()
    {
        $kecamatans = \App\Models\Kecamatan::all();
        $desas = \App\Models\Desa::all();

        return view('user.create',compact('kecamatans','desas'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'username' => 'required|unique:user',
        'password' => 'required|min:8',
        'kecamatan_id' => 'required',
        'desa_id' => 'required',
        'level' => 'required'
    ], [
        'nama.required' => 'Nama wajib diisi',
        'username.required' => 'Username wajib diisi',
        'username.unique' => 'Username sudah digunakan',
        'password.required' => 'Password wajib diisi',
        'password.min' => 'Password minimal 8 karakter',
        'kecamatan_id.required' => 'Kecamatan wajib diisi',
        'desa_id.required' => 'Desa wajib diisi',
        'level.required' => 'Level wajib diisi'
    ]);

    User::create([
        'nama' => $request->nama,
        'username' => $request->username,
        'password' => Hash::make($request->password),
        'kecamatan_id' => $request->kecamatan_id,
        'desa_id' => $request->desa_id,
        'level' => $request->level,
    ]);

    return redirect()->route('user.index')
        ->with('success', 'User created successfully.');
}

    public function edit($id)
{
    $user = User::findOrFail($id);
     $kecamatans = \App\Models\Kecamatan::all();
        $desas = \App\Models\Desa::all();
    return view('user.edit', compact('user', 'kecamatans', 'desas'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required',
        'username' => 'required|unique:user,username,' . $id,
        'level' => 'required',
        'kecamatan_id' => 'required',
        'desa_id' => 'required',
    ], [
        'nama.required' => 'Nama wajib diisi',
        'username.required' => 'Username wajib diisi',
        'username.unique' => 'Username sudah digunakan',
        'level.required' => 'Level wajib diisi',
        'kecamatan_id.required' => 'Kecamatan wajib diisi',
        'desa_id.required' => 'Desa wajib diisi',
    ]);

    $user = User::findOrFail($id);
    $user->nama = $request->nama;
    $user->username = $request->username;
    $user->level = $request->level;
    $user->kecamatan_id = $request->kecamatan_id;
    $user->desa_id = $request->desa_id;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->route('user.index')
        ->with('success', 'User updated successfully.');
}

    

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'User deleted successfully.');
    }

    public function doLogin(Request $request)
    {
        
         $request->validate([ '_answer' => 'required | simple_captcha' ], [ '_answer.required' => 'Captcha wajib diisi', '_answer.simple_captcha' => 'Captcha salah' ]);


        $credintial =  $request->validate([
            'username' => 'required',
            'password' => 'required'
        ], [
            'username.required' => 'Username wajib diisi',
            'password.required' => 'Password wajib diisi'
        ]);

       // dd($credintial);

        //attempt login
        if (Auth::attempt($credintial)) {
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('login')
                ->with('error', 'Username atau password salah');
        }
    }

    public function doLogout()
    {
        Auth::logout();
        return redirect()->route('login');
    }


    
}
