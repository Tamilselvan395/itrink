<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TallyConnectionTest extends TestCase
{
    public function test_tally_test_route_parses_valid_tally_ledger_response(): void
    {
        Config::set('tally.enabled', true);
        Config::set('tally.url', 'http://127.0.0.1:9000');
        Config::set('tally.company', 'Itrink');
        Config::set('tally.timeout', 10);

        $sampleXml = <<<'XML'
<ENVELOPE>
    <HEADER>
        <VERSION>1</VERSION>
        <STATUS>1</STATUS>
    </HEADER>
    <BODY>
        <DESC>
            <STATICVARIABLES>
                <SVCURRENTCOMPANY>Itrink</SVCURRENTCOMPANY>
            </STATICVARIABLES>
        </DESC>
        <DATA>
            <DSPACCNAME><DSPDISPNAME>TEST-CUSTOMER-001</DSPDISPNAME></DSPACCNAME>
            <DSPACCNAME><DSPDISPNAME>TEST-SALES</DSPDISPNAME></DSPACCNAME>
        </DATA>
    </BODY>
</ENVELOPE>
XML;

        Http::fake([
            'http://127.0.0.1:9000' => Http::response($sampleXml, 200, ['Content-Type' => 'text/xml; charset=utf-8']),
        ]);

        $response = $this->getJson('/tally-test');

        $response->assertOk()
            ->assertJson([
                'connected' => true,
                'company' => 'Itrink',
                'ledgers_count' => 2,
                'ledgers' => ['TEST-CUSTOMER-001', 'TEST-SALES'],
            ]);
    }

    public function test_tally_test_route_reports_tally_line_error_as_disconnected(): void
    {
        Config::set('tally.enabled', true);
        Config::set('tally.url', 'http://127.0.0.1:9000');
        Config::set('tally.company', 'Itrink');

        $errorXml = <<<'XML'
<ENVELOPE>
    <HEADER><STATUS>0</STATUS></HEADER>
    <BODY>
        <DATA>
            <LINEERROR>Company 'Itrink' not found!</LINEERROR>
        </DATA>
    </BODY>
</ENVELOPE>
XML;

        Http::fake([
            'http://127.0.0.1:9000' => Http::response($errorXml, 200),
        ]);

        $this->getJson('/tally-test')
            ->assertStatus(503)
            ->assertJson([
                'connected' => false,
                'message' => "Company 'Itrink' not found!",
            ]);
    }

    public function test_tally_test_route_handles_connection_timeout_without_exposing_url(): void
    {
        Config::set('tally.enabled', true);
        Config::set('tally.url', 'http://127.0.0.1:9000');
        Config::set('tally.company', 'Itrink');

        Http::fake(function (): void {
            throw new ConnectionException('cURL error 28: Operation timed out');
        });

        $response = $this->getJson('/tally-test');

        $response->assertStatus(503)
            ->assertJson([
                'connected' => false,
            ]);

        $this->assertStringNotContainsString('127.0.0.1:9000', $response->getContent());
    }
}
