<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Purchase;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function buy(Book $book)
    {
        $user = auth()->user();

        if ($user->hasPurchased($book)) {
            return back()->with('status', 'Шумо аллакай ин китобро харидаед.');
        }

        if ((float) $user->balance < (float) $book->price) {
            return back()->with(
                'error',
                'Маблағи ҳисоби шумо кофӣ нест. Барои пур кардани ҳисоб ба саппорти мо дар Telegram муроҷиат кунед: @your_support_bot'
            );
        }

        DB::transaction(function () use ($user, $book) {
            $user->decrement('balance', $book->price);

            Purchase::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'price_paid' => $book->price,
            ]);
        });

        return redirect()->route('books.show', $book)->with('status', 'Китоб бомуваффақият харида шуд! Метавонед онро боргирӣ кунед.');
    }
}
