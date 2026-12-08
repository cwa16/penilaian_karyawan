<?php
namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua role yang tersedia untuk opsi dropdown
        $roles = Role::orderBy('name')->get();

        // Query user beserta role-nya
        $query = User::with('roles')->orderBy('name');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%')
                ->orWhere('nik', 'like', '%' . $request->q . '%');
        }

        $users = $query->paginate(50)->withQueryString();

        return view('admin.roles.index', compact('users', 'roles'));
    }

    public function sync(Request $request)
    {
        // Ambil data mappings (bisa kosong jika tidak ada yang dicentang sama sekali)
        $mappings = $request->mappings ?? [];

        // Loop berdasarkan user yang tampil di halaman tersebut
        if ($request->has('displayed_users')) {
            foreach ($request->displayed_users as $nik) {
                $roleIds = $mappings[$nik] ?? []; // Jika tidak ada centang, set array kosong

                $user = User::where('nik', $nik)->first();
                if ($user) {
                    $user->roles()->sync($roleIds);
                }
            }
        }

        return back()->with('success', 'Hak akses (Role) pengguna berhasil diperbarui.');
    }
}
