<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function createAdmin(Request $request)
    {
        $admin = new Admin();
        $admin->name = "testadmin2";
        $admin->email = "testadmin2@example.com";
        $admin->password = Hash::make("1234562");
        $admin->save();

        return redirect('admin');
        
    }
}