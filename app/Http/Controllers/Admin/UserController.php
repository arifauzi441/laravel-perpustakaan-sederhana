<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{

    public function index(Request $request)
    {
        $query = User::where('role', 'member');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $members = $query->get();

        return view('admin.members.index', compact('members'));
    }

    public function suspend($id)
    {
        User::findOrFail($id)->update([
            'status' => 'suspended'
        ]);
            
        return back();
    }

    public function activate($id)
    {
        User::findOrFail($id)->update([
            'status' => 'active'
        ]);

        return back();
    }
}
