<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Mail\NewsletterBroadcastMail;
use App\Models\NewsletterSubscriber;
use App\Models\Post;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendNewsletterCommand extends Command
{
    protected $signature = 'newsletter:send {post? : Post slug or ID (defaults to latest published dispatch)}';

    protected $description = 'Broadcast a published dispatch to all confirmed newsletter subscribers';

    public function handle(): int
    {
        $identifier = $this->argument('post');

        $post = $identifier
            ? Post::published()->where('slug', $identifier)->orWhere('id', $identifier)->first()
            : Post::published()->latest('published_at')->first();

        if (! $post) {
            $this->error('No published dispatch found.');

            return self::FAILURE;
        }

        $count = 0;

        NewsletterSubscriber::confirmed()
            ->orderBy('id')
            ->chunkById(100, function ($subscribers) use ($post, &$count): void {
                foreach ($subscribers as $subscriber) {
                    Mail::to($subscriber->email)->send(new NewsletterBroadcastMail($post, $subscriber));
                    $count++;
                }
            });

        $this->info("Sent \"{$post->title}\" to {$count} confirmed subscriber(s).");

        return self::SUCCESS;
    }
}
