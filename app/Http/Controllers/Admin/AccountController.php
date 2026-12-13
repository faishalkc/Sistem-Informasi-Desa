<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAccountRequest;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(): View
    {
        $accounts = Admin::query()->orderBy('name')->paginate(5);

        return view('admin.akun.index', compact('accounts'));
    }

    public function create(): View
    {
        return view('admin.akun.create');
    }

    public function store(StoreAccountRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Admin::query()->create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => $validated['password'],
        ]);

        return redirect()->route('admin.akun.index')->with('success', 'User baru telah ditambahkan');
    }

    public function destroy(Admin $admin): RedirectResponse
    {
        if ((int) $admin->id === (int) Auth::id()) {
            abort(403, 'Tidak dapat menghapus akun yang sedang login.');
        }

        $admin->delete();

        return redirect()->route('admin.akun.index')->with('success', 'Akun berhasil dihapus');
    }
}
