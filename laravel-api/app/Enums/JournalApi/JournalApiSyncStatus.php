<?php

namespace App\Enums\JournalApi;

enum JournalApiSyncStatus: string
{
    case IDLE = "idle";
    case DONE = "done";
}

