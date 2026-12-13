<?php

return [
    'nav'          => 'Web services',
    'title'        => 'REST and SOAP: one operation, two styles',
    'intro'        => 'The same question, "is a room or a table free?", is sent to the REST endpoint and to the SOAP endpoint of this service. Both run the same ReservationService code. Only the style of the message is different.',
    'form_title'   => 'Check availability',
    'send'         => 'Send to REST and SOAP',
    'hint_invalid' => 'Try guests = 0, a past date, or an end time before the start time. REST answers with HTTP 422 and a JSON list of errors. SOAP answers with a Fault.',

    'rest_title' => 'REST (JSON over HTTP)',
    'soap_title' => 'SOAP (XML envelope)',
    'request'    => 'Request',
    'response'   => 'Response',

    'rest_note' => 'The resource is /api/availability and the action is the HTTP method (GET). The answer is a status code and a JSON body. The server keeps nothing between two requests (stateless).',
    'soap_note' => 'One POST to one endpoint. The operation (CheckAvailability) is inside the XML Body, and a WSDL file describes the operations. An error comes back as a Fault.',
    'wsdl'      => 'Open the WSDL (the service contract)',

    'token_hidden' => 'The Bearer token is hidden in this page.',

    'parts_title' => 'The four parts of a SOAP message',
    'parts'       => [
        ['name' => 'Envelope', 'required' => 'Required', 'text' => 'Marks the XML as a SOAP message and wraps everything.'],
        ['name' => 'Header', 'required' => 'Optional', 'text' => 'Extra information such as a security token. Here the token travels in the HTTP Authorization header, so the SOAP Header is not used.'],
        ['name' => 'Body', 'required' => 'Required', 'text' => 'The operation and its parameters, or the response.'],
        ['name' => 'Fault', 'required' => 'Optional, inside Body', 'text' => 'The error. Code Client means the caller sent something wrong (like HTTP 4xx). Code Server means the service failed (like HTTP 5xx). SOAP 1.2 names them Sender and Receiver.'],
    ],

    'compare_title' => 'REST vs SOAP',
    'feature'       => 'Feature',
    'rows'          => [
        ['feature' => 'What it is', 'rest' => 'An architectural style (a set of principles)', 'soap' => 'A communication protocol'],
        ['feature' => 'Message format', 'rest' => 'JSON, XML or plain text', 'soap' => 'XML only'],
        ['feature' => 'Transport', 'rest' => 'HTTP (GET, POST, PUT, DELETE)', 'soap' => 'HTTP, SMTP, TCP'],
        ['feature' => 'Performance', 'rest' => 'Lightweight and faster', 'soap' => 'Slower: XML overhead'],
        ['feature' => 'Security', 'rest' => 'HTTPS plus OAuth, JWT or API keys', 'soap' => 'Built-in WS-Security'],
        ['feature' => 'Flexibility', 'rest' => 'Flexible, many formats', 'soap' => 'Rigid, strict XML rules'],
        ['feature' => 'State', 'rest' => 'Stateless', 'soap' => 'Stateless or stateful'],
        ['feature' => 'Ease of use', 'rest' => 'Simple to build and test', 'soap' => 'Complex: needs a WSDL and envelopes'],
        ['feature' => 'Best for', 'rest' => 'Web and mobile apps, public APIs', 'soap' => 'Enterprise, banking, transactions'],
        ['feature' => 'In this project', 'rest' => 'GET /api/availability, JSON answer', 'soap' => 'POST /api/soap/reservations, XML answer'],
    ],
];