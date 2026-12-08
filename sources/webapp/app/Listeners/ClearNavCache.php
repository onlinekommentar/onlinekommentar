<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Cache;
use Statamic\Events\CollectionTreeSaved;
use Statamic\Events\EntryDeleted;
use Statamic\Events\EntrySaved;
use Statamic\Facades\Site;

class ClearNavCache
{
    public function handle(EntrySaved|EntryDeleted|CollectionTreeSaved $event): void
    {
        $collection = $event instanceof CollectionTreeSaved
            ? $event->tree->collection()->handle()
            : $event->entry->collectionHandle();

        if ($collection !== 'commentaries') {
            return;
        }

        foreach (Site::all() as $site) {
            $key = 'nav-'.$site->handle();
            Cache::forget($key);
        }

        Cache::add('nav-version', 1);
        Cache::increment('nav-version');
    }
}
