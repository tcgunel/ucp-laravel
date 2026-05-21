<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Order;

use Tcgunel\Ucp\Contracts\OrderProvider;
use Tcgunel\Ucp\DTO\Order;

/**
 * An order provider that holds nothing.
 *
 * Bound by default so the package installs cleanly: while it is in place the
 * Order capability is not advertised in the discovery manifest. Replace it via
 * the `ucp.order_provider` config key.
 */
final class NullOrderProvider implements OrderProvider
{
    public function find(string $id): ?Order
    {
        return null;
    }
}
