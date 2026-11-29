<?php

namespace Splicewire\Beam\Notifications\Data;

use Schemastud\DataSchemas\Attributes\Description;
use Schemastud\DataSchemas\Attributes\Title;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/** What mark-all-read answers: how many of the reader's unread notifications it marked read (attention-surfaces 10). */
#[TypeScript, Title('Marked read')]
class MarkedReadData extends Data
{
    public function __construct(
        #[Description('How many of your unread notifications were marked read; 0 when none were unread.')]
        public int $marked,
    ) {}
}
