<?php

namespace MrJohnMain\Nina\Tests\Support;

use Stripe\HttpClient\ClientInterface;

/**
 * Stands in for Stripe's servers, below its SDK, so that tests cover the requests really sent.
 */
class FakeStripe implements ClientInterface
{
    /** Every request, as method, path, params and headers. */
    public array $requests = [];

    public array $sessions = [];

    /** Paths to refuse, with the HTTP status to refuse them with. */
    public array $refuse = [];

    /** Called with each request's path, for doing something while it is under way. */
    public ?\Closure $during = null;

    public function request($method, $absUrl, $headers, $params, $hasFile, $apiMode = 'v1', $maxNetworkRetries = null)
    {
        $path = preg_replace('#^/v1/#', '', parse_url($absUrl, PHP_URL_PATH));
        $this->requests[] = compact('method', 'path', 'params', 'headers');

        if ($this->during) {
            [$during, $this->during] = [$this->during, null];
            $during($path);
        }

        foreach ($this->refuse as $refused => $status) {
            if (str_starts_with($path, $refused)) {
                return $this->respond(['error' => ['type' => 'api_error', 'message' => 'Refused by the test']], $status);
            }
        }

        return match (true) {
            $path === 'checkout/sessions' => $this->createSession($params),
            (bool) preg_match('#^checkout/sessions/(\w+)/expire$#', $path, $match) => $this->expire($match[1]),
            (bool) preg_match('#^checkout/sessions/(\w+)$#', $path, $match) => $this->respond($this->sessions[$match[1]]),
            $path === 'coupons' => $this->respond(['id' => 'coupon_test', 'object' => 'coupon']),
            $path === 'refunds' => $this->respond(['id' => 're_test', 'object' => 'refund']),
        };
    }

    public function sent(string $path): array
    {
        return array_values(array_filter($this->requests, fn ($request) => $request['path'] === $path));
    }

    /** What the customer does on Stripe's page. */
    public function pay(string $session): array
    {
        return $this->sessions[$session] = array_merge($this->sessions[$session], ['status' => 'complete', 'payment_status' => 'paid', 'payment_intent' => 'pi_'.$session]);
    }

    public function payLater(string $session): array
    {
        return $this->sessions[$session] = array_merge($this->sessions[$session], ['status' => 'complete']);
    }

    private function createSession(array $params): array
    {
        $id = 'cs'.(count($this->sessions) + 1);

        return $this->respond($this->sessions[$id] = [
            'id' => $id,
            'object' => 'checkout.session',
            'url' => 'https://checkout.stripe.com/pay/'.$id,
            'status' => 'open',
            'payment_status' => 'unpaid',
            'payment_intent' => null,
        ]);
    }

    private function expire(string $id): array
    {
        if ($this->sessions[$id]['status'] !== 'open') {
            return $this->respond(['error' => ['type' => 'invalid_request_error', 'message' => 'Not open']], 400);
        }

        $this->sessions[$id]['status'] = 'expired';

        return $this->respond($this->sessions[$id]);
    }

    private function respond(array $body, int $status = 200): array
    {
        return [json_encode($body), $status, []];
    }
}
