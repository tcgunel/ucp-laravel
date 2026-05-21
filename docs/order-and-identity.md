# Order, Identity Linking & AP2

Phase 3 adds the post-purchase and trust capabilities: **Order**, **Identity
Linking**, and the **AP2 Mandates** extension. Like the rest of the package
they are contract-driven — security-critical pieces (the OAuth server, the
ES256 crypto) stay in your application, behind small interfaces.

## Order capability

`dev.ucp.shopping.order` has two halves: a pull endpoint and outbound
webhooks.

### The pull endpoint

`GET /orders/{id}` is backed by the `OrderProvider` contract:

```php
namespace Tcgunel\Ucp\Contracts;

interface OrderProvider
{
    public function find(string $id): ?Order;
}
```

Register it, and the capability is advertised:

```php
// config/ucp.php
'order_provider' => \App\Ucp\EloquentOrderProvider::class,
```

An `Order` carries `id`, `checkoutId`, `permalinkUrl`, `currency`,
`lineItems` (each an `OrderLineItem` with an `OrderLineItemStatus` —
`processing`, `partial`, `fulfilled` or `removed`), `totals`, and an optional
`Fulfillment`.

### Pushing order webhooks

The primary Order channel is outbound: the merchant pushes lifecycle events to
the platform's webhook URL. Configure it and dispatch from your domain events:

```php
// config/ucp.php
'order' => ['webhook_url' => env('UCP_ORDER_WEBHOOK_URL')],
```

```php
use Tcgunel\Ucp\Order\OrderWebhookDispatcher;

class OrderShipped
{
    public function handle(OrderWebhookDispatcher $webhooks): void
    {
        $webhooks->dispatch($this->order->toUcpOrder(), 'order.shipped');
    }
}
```

`OrderWebhookDispatcher` builds the payload, sets the RFC 9530
`Content-Digest`, asks the configured `MessageSigner` for RFC 9421 signature
headers, and POSTs. With the null signer the webhook is sent unsigned — a
strict platform will reject it, so configure a signer before going live.

## Identity Linking

`dev.ucp.common.identity_linking` is an OAuth 2.0 authorization-code + PKCE
flow. **This package does not implement OAuth** — it serves only the two
discovery documents and points agents at *your* OAuth server.

### You bring the OAuth server

The `/oauth2/authorize`, `/token`, `/revoke` and `/jwks` endpoints are your
application's. [Laravel Passport](https://laravel.com/docs/passport) is the
usual choice; `league/oauth2-server` works too. Install and configure it as
you normally would, with UCP scopes such as `dev.ucp.shopping.order:read`.

### Point UCP at it

```php
// config/ucp.php
'identity' => [
    'issuer' => env('UCP_IDENTITY_ISSUER'),                       // https://store.example.com
    'authorization_endpoint' => env('UCP_IDENTITY_AUTHORIZATION_ENDPOINT'),
    'token_endpoint' => env('UCP_IDENTITY_TOKEN_ENDPOINT'),
    'revocation_endpoint' => env('UCP_IDENTITY_REVOCATION_ENDPOINT'),
    'jwks_uri' => env('UCP_IDENTITY_JWKS_URI'),
    'scopes_supported' => ['dev.ucp.shopping.order:read', 'dev.ucp.shopping.order:manage'],
],
```

The package then serves:

| Endpoint | Document |
|----------|----------|
| `GET /.well-known/oauth-authorization-server` | RFC 8414 authorization server metadata |
| `GET /.well-known/oauth-protected-resource` | RFC 9728 protected resource metadata |

The capability is advertised once `issuer` is set. For per-tenant OAuth,
implement the `IdentityLinkProvider` contract instead of using the
config-backed default.

## AP2 Mandates

`dev.ucp.shopping.ap2_mandate` extends checkout with cryptographic proof: the
merchant JWS-signs the checkout terms (`merchant_authorization`), and the
agent supplies a signed `checkout_mandate` on `complete` proving the user
authorized that exact checkout.

### The MessageSigner contract

ES256 signing and verification live behind one contract — implement it with
your crypto library and EC P-256 keys:

```php
namespace Tcgunel\Ucp\Contracts;

interface MessageSigner
{
    public function signRequest(string $method, string $url, string $body, array $headers): array;
    public function signDetached(string $payload): string;
    public function verifyDetached(string $payload, string $signature): bool;
}
```

```php
// config/ucp.php
'message_signer' => \App\Ucp\OpensslMessageSigner::class,
```

The `ap2_mandate` capability is advertised once a real signer is configured
(and a checkout provider exists). Publish the public keys in
`config('ucp.signing_keys')` so agents can verify your signatures.

### Wiring it into checkout

The `CheckoutSession` DTO carries an optional `Ap2` block, and a
`complete` request's `ap2.checkout_mandate` arrives on
`PaymentSelection::$checkoutMandate`. Your `CheckoutProvider` does the work:

```php
public function find(string $id): ?CheckoutSession
{
    $session = /* ... */;

    return new CheckoutSession(
        // ...
        ap2: new Ap2(
            merchantAuthorization: $this->signer->signDetached($session->canonicalTerms()),
        ),
    );
}

public function complete(string $id, PaymentSelection $payment): ?CheckoutSession
{
    if ($payment->checkoutMandate === null
        || ! $this->signer->verifyDetached($canonicalTerms, $payment->checkoutMandate)) {
        // reject — return the session with an error message
    }
    // capture and produce the order
}
```

Once AP2 is negotiated the session is "security locked": never fall back to an
unsigned checkout. See the [AP2 specification](https://ucp.dev/specification/ap2-mandates/).
