<?php

namespace App\Jobs;

use App\Events\MessageStatusUpdated;
use App\Models\Message;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FakeInstagramMessageStatusJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 5;

    public function __construct(
        public int $messageId
    ) {}

    public function handle(): void
    {
        $message = Message::find($this->messageId);

        if (!$message) {
            return;
        }

        /*
         * فقط پیام‌های outgoing را پردازش می‌کنیم.
         */
        if ($message->direction !== 'outgoing') {
            return;
        }

        /*
         * مرحله اول:
         * sent → delivered
         */
        if ($message->status === 'sent') {
            $message->update([
                'status' => 'delivered',
                'delivered_at' => now(),
            ]);

            broadcast(
                new MessageStatusUpdated(
                    $message->refresh()
                )
            );

            /*
             * مرحله دوم:
             * delivered → read
             */
            self::dispatch(
                $message->id
            )->delay(
                now()->addSeconds(3)
            );

            return;
        }

        /*
         * مرحله سوم:
         * delivered → read
         */
        if ($message->status === 'delivered') {
            $message->update([
                'status' => 'read',
                'read_at' => now(),
            ]);

            broadcast(
                new MessageStatusUpdated(
                    $message->refresh()
                )
            );
        }
    }
}
