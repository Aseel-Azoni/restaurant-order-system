<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Calls the SAME data in the Order Service twice: once as REST (JSON)
 * and once as SOAP (XML), and returns the raw request/response of both
 * so the page can show them side by side.
 */
class WebServiceDemoService
{
    private const NS = 'http://restaurant.local/order';

    public function rest(int $orderId): array
    {
        $url = $this->base() . "/api/orders/{$orderId}";

        return $this->call('GET', $url, 'application/json', null);
    }

    public function soap(string $operation, int $orderId): array
    {
        $url = $this->base() . '/api/soap/orders';

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tns="' . self::NS . '">' . "\n"
            . '  <soap:Body>' . "\n"
            . "    <tns:{$operation}>\n"
            . "      <tns:orderId>{$orderId}</tns:orderId>\n"
            . "    </tns:{$operation}>\n"
            . '  </soap:Body>' . "\n"
            . '</soap:Envelope>';

        return $this->call('POST', $url, 'text/xml', $xml, $operation);
    }

    protected function call(string $method, string $url, string $type, ?string $body, ?string $action = null): array
    {
        $headers = ['Authorization' => 'Bearer ********'];
        $headers[$method === 'POST' ? 'Content-Type' : 'Accept'] = $type . ($method === 'POST' ? '; charset=utf-8' : '');
        if ($action) {
            $headers['SOAPAction'] = $action;
        }

        $result = [
            'method'  => $method,
            'url'     => $url,
            'headers' => $headers,
            'body'    => $body,
            'status'  => null,
            'ms'      => null,
            'response' => null,
            'error'   => null,
        ];

        $start = microtime(true);

        try {
            $req = Http::withToken($this->token())->timeout(5)->withHeaders(array_diff_key($headers, ['Authorization' => 1]));
            $res = $method === 'POST'
                ? $req->withBody($body, $type . '; charset=utf-8')->post($url)
                : $req->get($url);

            $result['status']   = $res->status();
            $raw                = $res->body();
            $json               = json_decode($raw, true);
            $result['response'] = $json !== null ? json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $raw;
        } catch (ConnectionException $e) {
            $result['error'] = 'Order Service is unavailable.';
        }

        $result['ms'] = (int) round((microtime(true) - $start) * 1000);

        return $result;
    }

    protected function base(): string
    {
        return rtrim((string) config('services.order.url'), '/');
    }

    protected function token(): string
    {
        if (! session()->has('api_token')) {
            session(['api_token' => auth()->user()->createToken('web-session')->plainTextToken]);
        }

        return session('api_token');
    }
}
