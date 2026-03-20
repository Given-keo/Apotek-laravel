<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        
        confirmDelete("Hapus User", "Apakah Anda yakin ingin menghapus data user ini?");
        
        return view("superadmin.users.index", compact("users"));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = [
            "name" => "required",
            "email" => ["required", "email", "max:100", "min:5", Rule::unique('users')->ignore($id)],
            "role" => ["required", Rule::in(['superadmin', 'admin', 'kasir'])], 
        ];

        if (!$id || $request->filled('password')) {
            $rules["password"] = "required|min:8"; 
        }

        $messages = [
            "name.required" => "Nama harus diisi",
            "email.required" => "Email harus diisi",
            "email.email" => "Format email tidak valid",
            "email.unique" => "Email sudah digunakan oleh user lain",
            "role.required" => "Level/Role pengguna harus dipilih",
            "password.required" => "Password harus diisi",
            "password.min" => "Password minimal 8 karakter",
        ];

        $request->validate($rules, $messages);

        $data = [
            "name" => $request->name,
            "email" => $request->email,
            "role" => $request->role,
        ];


        if ($request->filled('password')) {
            $data["password"] = Hash::make($request->password);
        }

        if ($id) {
            $user = User::findOrFail($id);
            $user->update($data);
            $message = "Data user berhasil diperbarui";
        } else {
            User::create($data);
            $message = "Data user berhasil ditambahkan";
        }

        toast()->success($message);
        return redirect()->route("superadmin.users.index");
    }

    public function destroy(String $id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() == $id) {
            toast()->error("Gagal! Anda tidak dapat menghapus akun yang sedang Anda gunakan.");
            return redirect()->route("superadmin.users.index");
        }

        $user->delete();
        
        toast()->success("Data user berhasil dihapus");
        return redirect()->route("superadmin.users.index");
    }
}