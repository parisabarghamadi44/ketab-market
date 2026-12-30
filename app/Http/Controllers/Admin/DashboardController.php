<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Book;
use App\Models\Order;
use App\Models\ContactMessage;

class DashboardController extends Controller
{
    public function index()
    {
        $usersCount = User::count();

        $booksCount = Book::count();

        $ordersCount = Order::count();

        $messagesCount = ContactMessage::count();

        return view('admin.dashboard', compact(
            'usersCount',
            'booksCount',
            'ordersCount',
            'messagesCount'
        ));
    }
}



