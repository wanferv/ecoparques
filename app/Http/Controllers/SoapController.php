<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SoapController extends Controller
{
    public function handle(Request $request, string $service = 'AppService')
    {
        $wsdl = storage_path("wsdl/{$service}.wsdl");
        $server = new \SoapServer($wsdl);

        // Debes crear App\Soap\AppService (o {Service} dinámico) con métodos SOAP
        $class = "App\\Soap\\{$service}";
        $server->setObject(app($class));

        ob_start();
        try {
            $server->handle();
            $xml = ob_get_clean();
            return new Response($xml, 200, ['Content-Type' => 'text/xml; charset=utf-8']);
        } catch (\Throwable $e) {
            ob_end_clean();
            $fault = new \SoapFault('Server', $e->getMessage());
            $xml = $this->faultXml($fault);
            return response($xml, 500)->header('Content-Type', 'text/xml; charset=utf-8');
        }
    }

    protected function faultXml(\SoapFault $f): string
    {
        return sprintf(
            '<?xml version="1.0" encoding="UTF-8"?>' .
            '<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/">' .
            '<SOAP-ENV:Body><SOAP-ENV:Fault><faultcode>%s</faultcode><faultstring>%s</faultstring>' .
            '</SOAP-ENV:Fault></SOAP-ENV:Body></SOAP-ENV:Envelope>',
            htmlspecialchars($f->faultcode), htmlspecialchars($f->faultstring)
        );
    }
}
