<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class ProvidersController extends Controller
{
    public function show($id)
    {
        $provider = User::with(['categories','galleries','documents'])
                    ->findOrFail($id);

        return view('providers.show', compact('provider'));
    }
}
