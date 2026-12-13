<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\SoapEnvelope;
use Illuminate\Http\Request;

// SOAP 1.1 web service of the Order Service (the other endpoints of this service are REST/JSON).
//   GET  /api/soap/orders?wsdl   the service contract (WSDL, public)
//   POST /api/soap/orders        operations GetOrderStatus and GetOrderItems (same Bearer token as the REST API)
class SoapController extends Controller
{
    public function wsdl(Request $request)
    {
        $url = url('/api/soap/orders');
        $ns  = SoapEnvelope::NS;

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<definitions name="OrderService" targetNamespace="{$ns}"
    xmlns="http://schemas.xmlsoap.org/wsdl/"
    xmlns:soap="http://schemas.xmlsoap.org/wsdl/soap/"
    xmlns:xsd="http://www.w3.org/2001/XMLSchema"
    xmlns:tns="{$ns}">
  <types>
    <xsd:schema targetNamespace="{$ns}" elementFormDefault="qualified">
      <xsd:element name="GetOrderStatus">
        <xsd:complexType><xsd:sequence><xsd:element name="orderId" type="xsd:int"/></xsd:sequence></xsd:complexType>
      </xsd:element>
      <xsd:element name="GetOrderStatusResponse">
        <xsd:complexType><xsd:sequence>
          <xsd:element name="orderId" type="xsd:int"/>
          <xsd:element name="status" type="xsd:string"/>
          <xsd:element name="tableNumber" type="xsd:int"/>
          <xsd:element name="total" type="xsd:decimal"/>
        </xsd:sequence></xsd:complexType>
      </xsd:element>
      <xsd:element name="GetOrderItems">
        <xsd:complexType><xsd:sequence><xsd:element name="orderId" type="xsd:int"/></xsd:sequence></xsd:complexType>
      </xsd:element>
      <xsd:element name="GetOrderItemsResponse">
        <xsd:complexType><xsd:sequence>
          <xsd:element name="item" minOccurs="0" maxOccurs="unbounded">
            <xsd:complexType><xsd:sequence>
              <xsd:element name="name" type="xsd:string"/>
              <xsd:element name="quantity" type="xsd:int"/>
              <xsd:element name="price" type="xsd:decimal"/>
            </xsd:sequence></xsd:complexType>
          </xsd:element>
        </xsd:sequence></xsd:complexType>
      </xsd:element>
    </xsd:schema>
  </types>
  <message name="GetOrderStatusIn"><part name="parameters" element="tns:GetOrderStatus"/></message>
  <message name="GetOrderStatusOut"><part name="parameters" element="tns:GetOrderStatusResponse"/></message>
  <message name="GetOrderItemsIn"><part name="parameters" element="tns:GetOrderItems"/></message>
  <message name="GetOrderItemsOut"><part name="parameters" element="tns:GetOrderItemsResponse"/></message>
  <portType name="OrderPortType">
    <operation name="GetOrderStatus"><input message="tns:GetOrderStatusIn"/><output message="tns:GetOrderStatusOut"/></operation>
    <operation name="GetOrderItems"><input message="tns:GetOrderItemsIn"/><output message="tns:GetOrderItemsOut"/></operation>
  </portType>
  <binding name="OrderBinding" type="tns:OrderPortType">
    <soap:binding style="document" transport="http://schemas.xmlsoap.org/soap/http"/>
    <operation name="GetOrderStatus">
      <soap:operation soapAction="GetOrderStatus"/>
      <input><soap:body use="literal"/></input><output><soap:body use="literal"/></output>
    </operation>
    <operation name="GetOrderItems">
      <soap:operation soapAction="GetOrderItems"/>
      <input><soap:body use="literal"/></input><output><soap:body use="literal"/></output>
    </operation>
  </binding>
  <service name="OrderService">
    <port name="OrderPort" binding="tns:OrderBinding"><soap:address location="{$url}"/></port>
  </service>
</definitions>
XML;

        return response($xml, 200, ['Content-Type' => 'text/xml; charset=utf-8']);
    }

    public function handle(Request $request)
    {
        try {
            [$operation, $params] = SoapEnvelope::parse($request->getContent());

            if (! in_array($operation, ['GetOrderStatus', 'GetOrderItems'], true)) {
                return $this->xml(SoapEnvelope::fault('Client', "Unknown operation $operation"), 500);
            }

            $orderId = $params['orderId'] ?? '';

            if (! ctype_digit($orderId)) {
                return $this->xml(SoapEnvelope::fault('Client', 'orderId must be a number'), 500);
            }

            $order = Order::with(['items', 'table'])->find((int) $orderId);

            if (! $order) {
                return $this->xml(SoapEnvelope::fault('Client', "Order $orderId not found"), 500);
            }

            if ($operation === 'GetOrderStatus') {
                return $this->xml(SoapEnvelope::response($operation, [
                    'orderId'     => $order->id,
                    'status'      => $order->status,
                    'tableNumber' => $order->table ? $order->table->number : 0,
                    'total'       => number_format($order->total, 2, '.', ''),
                ]));
            }

            return $this->xml(SoapEnvelope::response($operation, [
                'item' => $order->items->map(fn ($i) => [
                    'name'     => $i->name,
                    'quantity' => $i->quantity,
                    'price'    => number_format($i->price, 2, '.', ''),
                ])->all(),
            ]));
        } catch (\InvalidArgumentException $e) {
            return $this->xml(SoapEnvelope::fault('Client', $e->getMessage()), 500);
        }
    }

    private function xml(string $body, int $status = 200)
    {
        return response($body, $status, ['Content-Type' => 'text/xml; charset=utf-8']);
    }
}
