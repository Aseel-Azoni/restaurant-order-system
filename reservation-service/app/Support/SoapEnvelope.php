<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use InvalidArgumentException;

/**
 * Small helper for the SOAP 1.1 endpoint of the Reservation Service:
 * reads the request envelope and builds the response (or a Fault) as XML text.
 */
class SoapEnvelope
{
    public const ENV_NS = 'http://schemas.xmlsoap.org/soap/envelope/';
    public const NS     = 'http://restaurant.local/reservation';

    /**
     * Returns [operationName, [paramName => value]] from a SOAP request.
     * Throws InvalidArgumentException when the XML is not a valid SOAP request.
     */
    public static function parse(string $xml): array
    {
        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument();

        // LIBXML_NONET: never load anything from the network (protects against XXE).
        $loaded = $xml !== '' && $dom->loadXML($xml, LIBXML_NONET);

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded) {
            throw new InvalidArgumentException('The request is not valid XML');
        }

        $body = $dom->getElementsByTagNameNS(self::ENV_NS, 'Body')->item(0);

        if (! $body) {
            throw new InvalidArgumentException('The SOAP Body element is missing');
        }

        // The first element inside Body is the operation.
        $operation = null;

        foreach ($body->childNodes as $node) {
            if ($node instanceof DOMElement) {
                $operation = $node;
                break;
            }
        }

        if (! $operation) {
            throw new InvalidArgumentException('The SOAP Body is empty');
        }

        // Its children are the parameters.
        $params = [];

        foreach ($operation->childNodes as $node) {
            if ($node instanceof DOMElement) {
                $params[$node->localName] = trim($node->textContent);
            }
        }

        return [$operation->localName, $params];
    }

    /**
     * $fields: name => value, or name => list of [name => value] rows (repeated child elements).
     */
    public static function response(string $operation, array $fields): string
    {
        return self::wrap(
            '<tns:' . $operation . 'Response>' . self::fields($fields) . '</tns:' . $operation . 'Response>'
        );
    }

    /**
     * $code is "Client" (the caller sent something wrong) or "Server" (our fault).
     */
    public static function fault(string $code, string $message): string
    {
        return self::wrap(
            '<soap:Fault><faultcode>soap:' . $code . '</faultcode>'
            . '<faultstring>' . self::escape($message) . '</faultstring></soap:Fault>'
        );
    }

    private static function fields(array $fields): string
    {
        $out = '';

        foreach ($fields as $name => $value) {
            if (is_array($value)) {
                foreach ($value as $row) {
                    $out .= '<tns:' . $name . '>' . self::fields($row) . '</tns:' . $name . '>';
                }
            } else {
                $out .= '<tns:' . $name . '>' . self::escape((string) $value) . '</tns:' . $name . '>';
            }
        }

        return $out;
    }

    private static function wrap(string $inner): string
    {
        return '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<soap:Envelope xmlns:soap="' . self::ENV_NS . '" xmlns:tns="' . self::NS . '">'
            . '<soap:Body>' . $inner . '</soap:Body></soap:Envelope>';
    }

    private static function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}