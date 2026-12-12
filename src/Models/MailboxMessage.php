<?php

declare(strict_types=1);

namespace InnoGE\LaravelMsGraphMailbox\Models;

use Illuminate\Database\Eloquent\Model;
use InnoGE\LaravelMsGraphMailbox\Contracts\MailboxMessage as MailboxMessageContract;
use InnoGE\LaravelMsGraphMailbox\Models\Concerns\InteractsWithMailboxMessage;

/** @internal */
final class MailboxMessage extends Model implements MailboxMessageContract
{
    use InteractsWithMailboxMessage;
}
