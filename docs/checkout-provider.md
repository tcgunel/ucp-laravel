# Cart & checkout providers

Phase 2 adds the **Cart**, **Checkout**, **Discount** and **Fulfillment**
capabilities. You implement two contracts — `CartProvider` and
`CheckoutProvider` — and the package handles routing, validation, the response
envelope and the UCP schema.

Both contracts are **host-owned**: your application decides where carts and
checkout sessions live and how they map onto its own order domain. The package
imposes no database table.

## The contracts

### `CartProvider`

```php
namespace Tcgunel\Ucp\Contracts;

interface CartProvider
{
    public function create(CartDraft $draft): Cart;
    public function find(string $id): ?Cart;
    public function update(string $id, CartDraft $draft): ?Cart;
    public function cancel(string $id): ?Cart;
}
```

### `CheckoutProvider`

```php
namespace Tcgunel\Ucp\Contracts;

interface CheckoutProvider
{
    public function create(CheckoutDraft $draft): CheckoutSession;
    public function find(string $id): ?CheckoutSession;
    public function update(string $id, CheckoutDraft $draft): ?CheckoutSession;
    public function complete(string $id, PaymentSelection $payment): ?CheckoutSession;
    public function cancel(string $id): ?CheckoutSession;
}
```

`find`, `update`, `complete` and `cancel` return `null` when no session
matches the id — the controller then answers `404`.

## Registering

```php
// config/ucp.php
'cart_provider'     => \App\Ucp\EloquentCartProvider::class,
'checkout_provider' => \App\Ucp\EloquentCheckoutProvider::class,
```

A capability is advertised in the discovery manifest **only when its provider
is configured**, so the manifest never claims a capability you cannot serve.

## Endpoints

| Method & path | Provider call |
|---------------|---------------|
| `POST /carts` | `CartProvider::create` |
| `GET /carts/{id}` | `CartProvider::find` |
| `PUT /carts/{id}` | `CartProvider::update` |
| `POST /carts/{id}/cancel` | `CartProvider::cancel` |
| `POST /checkout-sessions` | `CheckoutProvider::create` |
| `GET /checkout-sessions/{id}` | `CheckoutProvider::find` |
| `PUT /checkout-sessions/{id}` | `CheckoutProvider::update` |
| `POST /checkout-sessions/{id}/complete` | `CheckoutProvider::complete` |
| `POST /checkout-sessions/{id}/cancel` | `CheckoutProvider::cancel` |

UCP updates are a **full replacement** of the session — the draft you receive
is the desired end state, not a patch.

## The checkout lifecycle

`CheckoutSession::$status` is a `CheckoutStatus` enum:

| Status | Meaning |
|--------|---------|
| `incomplete` | Missing information required to complete |
| `ready_for_complete` | All requirements met |
| `complete_in_progress` | Completion under way |
| `completed` | Done — `order` is populated |
| `canceled` | Terminated |
| `requires_escalation` | Needs an out-of-band step |

## Errors are messages, not status codes

UCP returns **business outcomes on a `200`** with a `messages[]` array — an
unknown item, an out-of-stock variant, an invalid discount code. Reserve HTTP
error statuses for protocol problems (malformed requests fail validation with
`422`). Attach business feedback with `SessionMessage`:

```php
return new CheckoutSession(
    id: $session->id,
    status: CheckoutStatus::Incomplete,
    currency: 'TRY',
    lineItems: $lineItems,
    totals: $totals,
    messages: [
        SessionMessage::warning('“RING54” is out of stock.', 'out_of_stock'),
    ],
);
```

## Discounts

The Discount extension adds a `discounts` block. Codes arrive on the draft
(`CheckoutDraft::$discountCodes`); you return the ones you honoured:

```php
new Discounts(
    codes: $draft->discountCodes,
    applied: [
        new AppliedDiscount(title: 'Bayram İndirimi', amount: 25_00, code: 'BAYRAM'),
    ],
);
```

Discount `amount` is a positive integer; record its effect on the cart with a
negative `Total` of type `discount`.

## Fulfillment

The Fulfillment extension adds a `fulfillment` block of methods and groups.
You publish the available `FulfillmentOption`s; the agent picks one by sending
`selected_option_id` on a checkout update, which arrives as
`CheckoutDraft::$fulfillmentSelections`.

## Payment & completion

`CheckoutProvider::complete()` receives a `PaymentSelection`. How you finalise
is your decision:

- **Hosted hand-off** — return a session with a `continueUrl` pointing at your
  existing hosted payment page. The agent sends the shopper there. This needs
  no AP2 support and works with any payment provider today.
- **Agent-submitted payment** — read `PaymentSelection::$instruments` and
  capture directly. Full agent-led payment (AP2 mandates) is Phase 3 — see
  [roadmap.md](roadmap.md).

On success, return the session with `status: completed` and the `order` set.

## Worked example (sketch)

```php
namespace App\Ucp;

use App\Models\Order as OrderModel;
use Tcgunel\Ucp\Contracts\CheckoutProvider;
use Tcgunel\Ucp\DTO\CheckoutDraft;
use Tcgunel\Ucp\DTO\CheckoutSession;
use Tcgunel\Ucp\DTO\PaymentSelection;
use Tcgunel\Ucp\Enums\CheckoutStatus;

final class EloquentCheckoutProvider implements CheckoutProvider
{
    public function create(CheckoutDraft $draft): CheckoutSession
    {
        $order = OrderModel::startFromUcpDraft($draft); // your domain logic

        return $this->toSession($order);
    }

    public function find(string $id): ?CheckoutSession
    {
        $order = OrderModel::query()->where('ucp_session_id', $id)->first();

        return $order instanceof OrderModel ? $this->toSession($order) : null;
    }

    public function update(string $id, CheckoutDraft $draft): ?CheckoutSession
    {
        $order = OrderModel::query()->where('ucp_session_id', $id)->first();
        $order?->replaceFromUcpDraft($draft);

        return $order instanceof OrderModel ? $this->toSession($order->fresh()) : null;
    }

    public function complete(string $id, PaymentSelection $payment): ?CheckoutSession
    {
        $order = OrderModel::query()->where('ucp_session_id', $id)->first();
        $order?->capturePayment($payment); // delegate to your PaymentGateway

        return $order instanceof OrderModel ? $this->toSession($order->fresh()) : null;
    }

    public function cancel(string $id): ?CheckoutSession
    {
        $order = OrderModel::query()->where('ucp_session_id', $id)->first();
        $order?->cancel();

        return $order instanceof OrderModel ? $this->toSession($order->fresh()) : null;
    }

    private function toSession(OrderModel $order): CheckoutSession
    {
        // Map your model onto the UCP DTOs. Keep money in minor units.
        return new CheckoutSession(
            id: $order->ucp_session_id,
            status: CheckoutStatus::from($order->ucp_status),
            currency: 'TRY',
            lineItems: $order->toUcpLineItems(),
            totals: $order->toUcpTotals(),
            continueUrl: route('checkout.pay', $order),
        );
    }
}
```

## DTO reference

All in `Tcgunel\Ucp\DTO`, immutable, built with named arguments.

| DTO | Purpose |
|-----|---------|
| `Cart` / `CheckoutSession` | The session objects |
| `CartDraft` / `CheckoutDraft` | Parsed create/update requests |
| `LineItem` / `LineItemInput` / `ItemRef` | Resolved and requested lines |
| `Total` | A cost-breakdown line (`subtotal`, `tax`, `discount`, `total`, …) |
| `Buyer` / `Address` | Buyer identity and postal address |
| `Discounts` / `AppliedDiscount` / `DiscountAllocation` | The discount block |
| `Fulfillment` / `FulfillmentMethod` / `FulfillmentGroup` / `FulfillmentOption` | The fulfilment block |
| `PaymentConfig` / `PaymentInstrument` / `PaymentSelection` | Payment |
| `SessionLink` / `SessionMessage` / `Order` | Links, messages, the completed order |

Money is an integer in the currency's minor units — see
[catalog-provider.md](catalog-provider.md#money-precision).
