<?php

namespace App\Observers;
use App\Models\{ Log, Client };

class ClientObserver
{
    public function created(Client $client)
    {
        Log::create(['description' => "User created"]);
    }
}
