<?php

namespace App\Providers;

use App\Models\Contact;
use Illuminate\Support\ServiceProvider;
use View;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.admin', function($view){
        $view->with('unreadContactsCount', Contact::where('read_unread', false)->count());
        });
    }   
}
