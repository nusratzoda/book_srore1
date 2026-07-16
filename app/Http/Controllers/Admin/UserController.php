<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('is_admin', false)->latest();

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Пур кардани ҳисоби корбар — БАЪД АЗ он ки корбар дар
     * Telegram-и саппорт пардохт кардани худро тасдиқ кунад.
     */
    public function topUp(Request $request, User $user)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
        ], [
            'required' => 'Маблағро ворид кунед.',
            'min' => 'Маблағ бояд аз сифр зиёд бошад.',
        ]);

        $user->increment('balance', $validated['amount']);

        return back()->with(
            'status',
            "Ба ҳисоби {$user->name} маблағи {$validated['amount']} сомонӣ илова карда шуд. Тавозуни нав: {$user->balance} сомонӣ."
        );
    }
}
