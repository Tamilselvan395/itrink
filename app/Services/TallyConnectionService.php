<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use SimpleXMLElement;

class TallyConnectionService
{
    /**
     * Send an XML request to TallyPrime and return the parsed result.
     *
     * @return array{
     *     success: bool,
     *     status_code: int|null,
     *     message: string,
     *     xml: ?SimpleXMLElement,
     *     raw_xml: ?string
     * }
     */
    public function sendXml(string $xmlPayload): array
    {
        if (! (bool) config('tally.enabled', false)) {
            return [
                'success' => false,
                'status_code' => null,
                'message' => 'Tally integration is currently disabled in configuration.',
                'xml' => null,
                'raw_xml' => null,
            ];
        }

        $url = trim((string) config('tally.url', ''));
        $timeout = max(1, (int) config('tally.timeout', 30));

        if ($url === '') {
            Log::error('TallyConnectionService: Tally URL is not configured.');

            return [
                'success' => false,
                'status_code' => null,
                'message' => 'Tally server URL is not configured.',
                'xml' => null,
                'raw_xml' => null,
            ];
        }

        try {
            $response = Http::timeout($timeout)
                ->withHeaders([
                    'Content-Type' => 'text/xml; charset=utf-8',
                    'Accept' => 'text/xml, application/xml',
                ])
                ->withBody($xmlPayload, 'text/xml; charset=utf-8')
                ->post($url);

            if (! $response->successful()) {
                Log::warning('TallyConnectionService: HTTP error from TallyPrime.', [
                    'status' => $response->status(),
                ]);

                return [
                    'success' => false,
                    'status_code' => $response->status(),
                    'message' => 'Tally HTTP server returned status ' . $response->status() . '.',
                    'xml' => null,
                    'raw_xml' => $response->body(),
                ];
            }

            $rawBody = $response->body();
            $parsed = $this->parseXml($rawBody);

            if ($parsed === null) {
                Log::warning('TallyConnectionService: Received invalid or empty XML from TallyPrime.');

                return [
                    'success' => false,
                    'status_code' => $response->status(),
                    'message' => 'Received invalid or empty XML response from TallyPrime.',
                    'xml' => null,
                    'raw_xml' => $rawBody,
                ];
            }

            $tallyError = $this->extractTallyError($parsed);
            if ($tallyError !== null) {
                Log::warning('TallyConnectionService: TallyPrime returned an application error.', [
                    'error' => $tallyError,
                ]);

                return [
                    'success' => false,
                    'status_code' => $response->status(),
                    'message' => $tallyError,
                    'xml' => $parsed,
                    'raw_xml' => $rawBody,
                ];
            }

            return [
                'success' => true,
                'status_code' => $response->status(),
                'message' => 'Connected to TallyPrime successfully.',
                'xml' => $parsed,
                'raw_xml' => $rawBody,
            ];
        } catch (ConnectionException $e) {
            Log::error('TallyConnectionService: Connection timeout or refused.', [
                'exception' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status_code' => null,
                'message' => 'Could not connect to TallyPrime HTTP server. Ensure TallyPrime is running and its XML/HTTP port is enabled.',
                'xml' => null,
                'raw_xml' => null,
            ];
        } catch (\Throwable $e) {
            Log::error('TallyConnectionService: Unexpected error communicating with TallyPrime.', [
                'exception' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status_code' => null,
                'message' => 'Unexpected error while communicating with TallyPrime.',
                'xml' => null,
                'raw_xml' => null,
            ];
        }
    }

    /**
     * Test the TallyPrime connection by requesting the List of Ledgers.
     *
     * @return array<string, mixed>
     */
    public function testConnection(): array
    {
        $company = trim((string) config('tally.company', ''));
        $escapedCompany = htmlspecialchars($company, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $companyTag = $escapedCompany !== ''
            ? "<SVCURRENTCOMPANY>{$escapedCompany}</SVCURRENTCOMPANY>"
            : '';

        $xmlPayload = <<<XML
<ENVELOPE>
    <HEADER>
        <VERSION>1</VERSION>
        <TALLYREQUEST>Export</TALLYREQUEST>
        <TYPE>Collection</TYPE>
        <ID>Ledgers</ID>
    </HEADER>
    <BODY>
        <DESC>
            <STATICVARIABLES>
                <SVEXPORTFORMAT>\$\$SysName:XML</SVEXPORTFORMAT>
                {$companyTag}
            </STATICVARIABLES>
            <TDL>
                <TDLMESSAGE>
                    <COLLECTION NAME="Ledgers" ISMODIFY="No">
                        <TYPE>Ledger</TYPE>
                        <NATIVEMETHOD>Name</NATIVEMETHOD>
                    </COLLECTION>
                </TDLMESSAGE>
            </TDL>
        </DESC>
    </BODY>
</ENVELOPE>
XML;

        $result = $this->sendXml($xmlPayload);

        if (! $result['success'] || $result['xml'] === null) {
            return [
                'connected' => false,
                'company' => $company !== '' ? $company : null,
                'message' => $result['message'],
                'http_status' => $result['status_code'],
                'ledgers_count' => 0,
                'ledgers' => [],
            ];
        }

        $ledgers = $this->extractLedgers($result['xml']);
        $detectedCompany = $this->extractCompanyName($result['xml']) ?? ($company !== '' ? $company : null);

        if ($ledgers === [] && ! $this->hasValidEnvelopeBody($result['xml'])) {
            return [
                'connected' => false,
                'company' => $detectedCompany,
                'message' => 'TallyPrime responded, but no valid ledger data or company envelope was found.',
                'http_status' => $result['status_code'],
                'ledgers_count' => 0,
                'ledgers' => [],
            ];
        }

        return [
            'connected' => true,
            'company' => $detectedCompany,
            'message' => 'TallyPrime XML connection verified.',
            'http_status' => $result['status_code'],
            'ledgers_count' => count($ledgers),
            'ledgers' => $ledgers,
        ];
    }

    private function parseXml(string $rawBody): ?SimpleXMLElement
    {
        $trimmed = trim($rawBody);
        if ($trimmed === '') {
            return null;
        }

        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($trimmed);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $xml instanceof SimpleXMLElement ? $xml : null;
    }

    private function extractTallyError(SimpleXMLElement $xml): ?string
    {
        $lineErrors = $xml->xpath('//LINEERROR');
        if (is_array($lineErrors) && isset($lineErrors[0])) {
            $err = trim((string) $lineErrors[0]);
            if ($err !== '') {
                return $err;
            }
        }

        $errorsNode = $xml->xpath('//RESPONSE/ERRORS');
        if (is_array($errorsNode) && isset($errorsNode[0]) && (int) $errorsNode[0] > 0) {
            return 'TallyPrime reported ' . (int) $errorsNode[0] . ' error(s) processing the request.';
        }

        $statusNode = $xml->xpath('//HEADER/STATUS');
        if (is_array($statusNode) && isset($statusNode[0]) && trim((string) $statusNode[0]) === '0') {
            return 'TallyPrime rejected the request (STATUS=0).';
        }

        return null;
    }

    /**
     * Extract ledger names from TallyPrime's List of Ledgers XML response.
     *
     * @return array<int, string>
     */
    private function extractLedgers(SimpleXMLElement $xml): array
    {
        $ledgers = [];

        // Standard List of Ledgers report format: <DSPACCNAME><DSPDISPNAME>...</DSPDISPNAME></DSPACCNAME>
        $dispNames = $xml->xpath('//DSPACCNAME/DSPDISPNAME');
        if (is_array($dispNames)) {
            foreach ($dispNames as $node) {
                $name = trim((string) $node);
                if ($name !== '') {
                    $ledgers[] = $name;
                }
            }
        }

        // Collection format fallback: <LEDGER NAME="...">
        if ($ledgers === []) {
            $ledgerNodes = $xml->xpath('//LEDGER');
            if (is_array($ledgerNodes)) {
                foreach ($ledgerNodes as $node) {
                    $attrName = trim((string) ($node['NAME'] ?? ''));
                    if ($attrName !== '') {
                        $ledgers[] = $attrName;
                    }
                }
            }
        }

        return array_values(array_unique($ledgers));
    }

    private function extractCompanyName(SimpleXMLElement $xml): ?string
    {
        foreach (['//SVCURRENTCOMPANY', '//COMPANYNAME', '//REMOTECOMPANYNAME'] as $path) {
            $nodes = $xml->xpath($path);
            if (is_array($nodes) && isset($nodes[0])) {
                $value = trim((string) $nodes[0]);
                if ($value !== '') {
                    return $value;
                }
            }
        }

        return null;
    }

    private function hasValidEnvelopeBody(SimpleXMLElement $xml): bool
    {
        $body = $xml->xpath('/ENVELOPE/BODY');

        return is_array($body) && count($body) > 0;
    }
}
