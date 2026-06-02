<?php

namespace App\Events;

use App\Models\Attempt;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TestTimeExpired
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $attempt;

    public function __construct(Attempt $attempt)
    {
        $this->attempt = $attempt;
    }
}