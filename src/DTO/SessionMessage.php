<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * An error, warning or informational notice about a cart or checkout
 * session. UCP returns business-rule failures as messages on a 200 response
 * rather than as HTTP error statuses.
 */
final readonly class SessionMessage
{
    public const ERROR = 'error';

    public const WARNING = 'warning';

    public const INFO = 'info';

    public function __construct(
        public string $type,
        public string $text,
        public ?string $code = null,
    ) {}

    public static function error(string $text, ?string $code = null): self
    {
        return new self(self::ERROR, $text, $code);
    }

    public static function warning(string $text, ?string $code = null): self
    {
        return new self(self::WARNING, $text, $code);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'type' => $this->type,
            'text' => $this->text,
            'code' => $this->code,
        ]);
    }
}
