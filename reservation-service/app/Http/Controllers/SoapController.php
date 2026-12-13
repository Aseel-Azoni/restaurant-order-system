<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\ReservationService;
use App\Support\SoapEnvelope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use RuntimeException;

/**
 * SOAP 1.1 web service of the Reservation Service (the other endpoints are REST/JSON).
 *   GET  /api/soap/reservations?wsdl   the service contract (WSDL, public)
 *   POST /api/soap/reservations        operations CheckAvailability and GetReservationStatus
 *                                      (same Bearer token as the REST API)
 */
class SoapController extends Controller
{
    public function __construct(private ReservationService $service)
    {
    }

    public function wsdl()
    {
        $url = url('/api/soap/reservations');
        $ns  = SoapEnvelope::NS;

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<definitions name="ReservationService" targetNamespace="{$ns}"
    xmlns="http://schemas.xmlsoap.org/wsdl/"
    xmlns:soap="http://schemas.xmlsoap.org/wsdl/soap/"
    xmlns:xsd="http://www.w3.org/2001/XMLSchema"
    xmlns:tns="{$ns}">
  <types>
    <xsd:schema targetNamespace="{$ns}" elementFormDefault="qualified">
      <xsd:element name="CheckAvailability">
        <xsd:complexType><xsd:sequence>
          <xsd:element name="date" type="xsd:string"/>
          <xsd:element name="startTime" type="xsd:string"/>
          <xsd:element name="endTime" type="xsd:string"/>
          <xsd:element name="guests" type="xsd:int"/>
        </xsd:sequence></xsd:complexType>
      </xsd:element>
      <xsd:element name="CheckAvailabilityResponse">
        <xsd:complexType><xsd:sequence>
          <xsd:element name="available" type="xsd:boolean"/>
          <xsd:element name="tablesChecked" type="xsd:boolean"/>
          <xsd:element name="room" minOccurs="0" maxOccurs="unbounded">
            <xsd:complexType><xsd:sequence>
              <xsd:element name="id" type="xsd:int"/>
              <xsd:element name="name" type="xsd:string"/>
              <xsd:element name="capacity" type="xsd:int"/>
            </xsd:sequence></xsd:complexType>
          </xsd:element>
          <xsd:element name="table" minOccurs="0" maxOccurs="unbounded">
            <xsd:complexType><xsd:sequence>
              <xsd:element name="id" type="xsd:int"/>
              <xsd:element name="number" type="xsd:int"/>
              <xsd:element name="seats" type="xsd:int"/>
            </xsd:sequence></xsd:complexType>
          </xsd:element>
        </xsd:sequence></xsd:complexType>
      </xsd:element>
      <xsd:element name="GetReservationStatus">
        <xsd:complexType><xsd:sequence>
          <xsd:element name="reservationId" type="xsd:int"/>
        </xsd:sequence></xsd:complexType>
      </xsd:element>
      <xsd:element name="GetReservationStatusResponse">
        <xsd:complexType><xsd:sequence>
          <xsd:element name="reservationId" type="xsd:int"/>
          <xsd:element name="status" type="xsd:string"/>
          <xsd:element name="reservationDate" type="xsd:string"/>
          <xsd:element name="startTime" type="xsd:string"/>
          <xsd:element name="endTime" type="xsd:string"/>
          <xsd:element name="guests" type="xsd:int"/>
        </xsd:sequence></xsd:complexType>
      </xsd:element>
    </xsd:schema>
  </types>
  <message name="CheckAvailabilityIn"><part name="parameters" element="tns:CheckAvailability"/></message>
  <message name="CheckAvailabilityOut"><part name="parameters" element="tns:CheckAvailabilityResponse"/></message>
  <message name="GetReservationStatusIn"><part name="parameters" element="tns:GetReservationStatus"/></message>
  <message name="GetReservationStatusOut"><part name="parameters" element="tns:GetReservationStatusResponse"/></message>
  <portType name="ReservationPortType">
    <operation name="CheckAvailability"><input message="tns:CheckAvailabilityIn"/><output message="tns:CheckAvailabilityOut"/></operation>
    <operation name="GetReservationStatus"><input message="tns:GetReservationStatusIn"/><output message="tns:GetReservationStatusOut"/></operation>
  </portType>
  <binding name="ReservationBinding" type="tns:ReservationPortType">
    <soap:binding style="document" transport="http://schemas.xmlsoap.org/soap/http"/>
    <operation name="CheckAvailability">
      <soap:operation soapAction="CheckAvailability"/>
      <input><soap:body use="literal"/></input><output><soap:body use="literal"/></output>
    </operation>
    <operation name="GetReservationStatus">
      <soap:operation soapAction="GetReservationStatus"/>
      <input><soap:body use="literal"/></input><output><soap:body use="literal"/></output>
    </operation>
  </binding>
  <service name="ReservationService">
    <port name="ReservationPort" binding="tns:ReservationBinding"><soap:address location="{$url}"/></port>
  </service>
</definitions>
XML;

        return $this->xml($xml);
    }

    public function handle(Request $request)
    {
        try {
            [$operation, $params] = SoapEnvelope::parse($request->getContent());
        } catch (InvalidArgumentException $e) {
            return $this->fault($e->getMessage());
        }

        return match ($operation) {
            'CheckAvailability'    => $this->checkAvailability($params, $request->attributes->get('auth_token')),
            'GetReservationStatus' => $this->getReservationStatus($params),
            default                => $this->fault("Unknown operation $operation"),
        };
    }

    private function checkAvailability(array $params, ?string $token = null)
    {
        $validator = Validator::make($params, [
            'date'      => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'startTime' => ['required', 'date_format:H:i'],
            'endTime'   => ['required', 'date_format:H:i', 'after:startTime'],
            'guests'    => ['required', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            return $this->fault($validator->errors()->first());
        }

        // The same service methods as the REST endpoint GET /api/availability.
        $rooms = $this->service->availableRooms(
            $params['date'],
            $params['startTime'],
            $params['endTime'],
            (int) $params['guests']
        );

        // Tables live in the Order Service. If it is down, answer with the rooms only.
        $tablesChecked = true;

        try {
            $tables = $this->service->availableTables(
                $params['date'],
                $params['startTime'],
                $params['endTime'],
                (int) $params['guests'],
                $token
            );
        } catch (RuntimeException) {
            $tables        = [];
            $tablesChecked = false;
        }

        return $this->xml(SoapEnvelope::response('CheckAvailability', [
            'available'     => ($rooms->isNotEmpty() || count($tables) > 0) ? 'true' : 'false',
            'tablesChecked' => $tablesChecked ? 'true' : 'false',
            'room'          => $rooms->map(fn ($room) => [
                'id'       => $room->id,
                'name'     => $room->name,
                'capacity' => $room->capacity,
            ])->all(),
            'table'         => array_map(fn ($table) => [
                'id'     => $table['id'],
                'number' => $table['number'],
                'seats'  => $table['seats'],
            ], $tables),
        ]));
    }

    private function getReservationStatus(array $params)
    {
        $id = $params['reservationId'] ?? '';

        if (! ctype_digit($id)) {
            return $this->fault('reservationId must be a number');
        }

        $reservation = Reservation::find((int) $id);

        if (! $reservation) {
            return $this->fault("Reservation $id not found");
        }

        return $this->xml(SoapEnvelope::response('GetReservationStatus', [
            'reservationId'   => $reservation->id,
            'status'          => $reservation->status,
            'reservationDate' => $reservation->reservation_date->format('Y-m-d'),
            'startTime'       => substr($reservation->start_time, 0, 5),
            'endTime'         => substr($reservation->end_time, 0, 5),
            'guests'          => $reservation->guests,
        ]));
    }

    // A SOAP 1.1 Fault is sent with HTTP status 500.
    private function fault(string $message, string $code = 'Client')
    {
        return $this->xml(SoapEnvelope::fault($code, $message), 500);
    }

    private function xml(string $body, int $status = 200)
    {
        return response($body, $status, ['Content-Type' => 'text/xml; charset=utf-8']);
    }
}