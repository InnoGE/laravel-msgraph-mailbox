<?php

declare(strict_types=1);

namespace InnoGE\LaravelMsGraphMailbox\Models\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Implements the MailboxMessage contract on an Eloquent model.
 *
 * @mixin Model
 */
trait InteractsWithMailboxMessage
{
    public function initializeInteractsWithMailboxMessage(): void
    {
        $this->setTable('mailbox_messages');
        $this->timestamps = false;
        $this->mergeFillable(['mailbox_folder_id', 'message_id', 'change_key', 'seen_at']);
        $this->mergeCasts(['seen_at' => 'immutable_datetime']);
    }
}
