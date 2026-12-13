<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\AvailabilityController;
use App\Services\ReservationService;
use App\Support\SoapEnvelope;
use DOMDocument;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

/**
 * Teaching page for the "SOAP and RESTful web services" criterion.
 * It sends ONE operation (check availability) through the REST endpoint and through the
 * SOAP endpoint, then shows the request and the response of each style side by side.
 *
 * Both handlers are called in-process: the built-in PHP server handles one request at a
 * time, so the page cannot call its own URL over HTTP. The handlers are the same classes
 * the real routes use, so the answers are the real answers.
 */
class WebServiceDemoController extends Controller
{
    public function index(Request $request, ReservationService $service)
    {
        $input = [
            'date'   => (string) $request->query('date', today()->addDay()->toDateString()),
            'start'  => (string) $request->query('start', '20:00'),
            'end'    => (string) $request->query('end', '22:00'),
            'guests' => (string) $request->query('guests', '4'),
        ];

        $result = null;

        // Raw values are sent on purpose: an invalid input shows how each style reports errors.
        if ($request->has('date')) {
            $token = $request->attributes->get('auth_token');

            $result = [
                'rest' => $this->callRest($request, $input, $token, $service),
                'soap' => $this->callSoap($request, $input, $token),
            ];
        }

        return view('web-services.index', compact('input', 'result'));
    }

    private function callRest(Request $web, array $input, ?string $token, ReservationService $service): array
    {
        $query = [
            'date'   => $input['date'],
            'start'  => $input['start'],
            'end'    => $input['end'],
            'guests' => $input['guests'],
        ];

        $request = Request::create('/api/availability', 'GET', $query);
        $request->headers->set('Accept', 'application/json');
        $request->attributes->set('auth_token', $token);

        try {
            $response = app(AvailabilityController::class)($request, $service)->toResponse($request);
            $status   = $response->getStatusCode();
            $body     = (string) $response->getContent();
        } catch (ValidationException $e) {
            // What Laravel sends back for an invalid API request.
            $status = 422;
            $body   = json_encode(['message' => $e->getMessage(), 'errors' => $e->errors()]);
        }

        return [
            'request' => 'GET /api/availability?' . http_build_query($query) . " HTTP/1.1\n"
                . 'Host: ' . $web->getHttpHost() . "\n"
                . "Accept: application/json\n"
                . 'Authorization: Bearer ********',
            'status'  => $status,
            'text'    => HttpResponse::$statusTexts[$status] ?? '',
            'headers' => 'Content-Type: application/json',
            'body'    => $this->prettyJson($body),
        ];
    }

    private function callSoap(Request $web, array $input, ?string $token): array
    {
        $xml = $this->soapRequestXml($input);

        $request = Request::create('/api/soap/reservations', 'POST', [], [], [], [
            'CONTENT_TYPE'    => 'text/xml; charset=utf-8',
            'HTTP_SOAPACTION' => '"CheckAvailability"',
        ], $xml);
        $request->attributes->set('auth_token', $token);

        $response = app(SoapController::class)->handle($request);
        $status   = $response->getStatusCode();

        return [
            'request' => "POST /api/soap/reservations HTTP/1.1\n"
                . 'Host: ' . $web->getHttpHost() . "\n"
                . "Content-Type: text/xml; charset=utf-8\n"
                . "SOAPAction: \"CheckAvailability\"\n"
                . "Authorization: Bearer ********\n\n"
                . $this->prettyXml($xml),
            'status'  => $status,
            'text'    => HttpResponse::$statusTexts[$status] ?? '',
            'headers' => 'Content-Type: text/xml; charset=utf-8',
            'body'    => $this->prettyXml((string) $response->getContent()),
        ];
    }

    private function soapRequestXml(array $input): string
    {
        $ns = SoapEnvelope::NS;

        // Escape the values: they come from a form.
        [$date, $start, $end, $guests] = array_map(
            fn (string $value) => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8'),
            [$input['date'], $input['start'], $input['end'], $input['guests']]
        );

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/" xmlns:tns="{$ns}">
  <soap:Body>
    <tns:CheckAvailability>
      <tns:date>{$date}</tns:date>
      <tns:startTime>{$start}</tns:startTime>
      <tns:endTime>{$end}</tns:endTime>
      <tns:guests>{$guests}</tns:guests>
    </tns:CheckAvailability>
  </soap:Body>
</soap:Envelope>
XML;
    }

    private function prettyJson(string $json): string
    {
        $data = json_decode($json, true);

        return $data === null
            ? $json
            : json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function prettyXml(string $xml): string
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput       = true;

        $previous = libxml_use_internal_errors(true);
        $loaded   = $dom->loadXML($xml, LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $loaded ? trim((string) $dom->saveXML()) : $xml;
    }
}