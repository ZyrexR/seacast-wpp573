<?php

namespace Tests\Feature;

use App\Models\TripPlan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

class PredeploySafetyTest extends TestCase
{
    public function test_pdf_access_is_limited_to_owner_and_admin(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        Schema::create('trip_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('reference_no');
            $table->string('target_commodity');
            $table->timestamps();
        });
        $trip = TripPlan::create(['user_id' => 10, 'reference_no' => 'TEST-ACCESS', 'target_commodity' => 'Cakalang']);
        $user = fn (int $id, string $role) => User::factory()->make(['id' => $id, 'role' => $role]);

        $this->actingAs($user(11, 'nelayan'))->get('/dashboard/trip-planner/TEST-ACCESS/pdf')->assertForbidden();
        $this->actingAs($user(11, 'syahbandar'))->get('/dashboard/trip-planner/'.$trip->id.'/pdf')->assertForbidden();

        $canvas = Mockery::mock();
        $canvas->shouldReceive('page_text')->twice();
        $metrics = Mockery::mock();
        $metrics->shouldReceive('getFont')->twice()->andReturn('font');
        $dompdf = Mockery::mock(\Dompdf\Dompdf::class);
        $dompdf->shouldReceive('getCanvas')->twice()->andReturn($canvas);
        $dompdf->shouldReceive('getFontMetrics')->twice()->andReturn($metrics);
        $pdf = Mockery::mock(\Barryvdh\DomPDF\PDF::class);
        $pdf->shouldReceive('setOption')->twice()->andReturnSelf();
        $pdf->shouldReceive('setPaper')->twice();
        $pdf->shouldReceive('render')->twice();
        $pdf->shouldReceive('getDomPDF')->times(4)->andReturn($dompdf);
        $pdf->shouldReceive('stream')->twice()->andReturn(response('%PDF-test', 200));
        Pdf::shouldReceive('loadView')->twice()->andReturn($pdf);

        $this->actingAs($user(10, 'nelayan'))->get('/dashboard/trip-planner/TEST-ACCESS/pdf')->assertOk();
        $this->actingAs($user(12, 'admin'))->get('/dashboard/trip-planner/'.$trip->id.'/pdf')->assertOk();
    }

    public function test_radar_handles_missing_or_fallback_bmkg_data(): void
    {
        $this->actingAs(User::factory()->make(['id' => 1, 'role' => 'nelayan']));
        foreach ([null, [], ['available' => false, 'max_wave_height' => 1.8, 'overall_safety' => ['status' => 'SAFE']]] as $bmkg) {
            $html = (string) $this->view('dashboard.dpi-radar', [
                'latestDate' => '2026-11-30', 'speciesList' => [], 'domZones' => [], 'sectors' => [], 'bmkgLive' => $bmkg,
            ]);
            $this->assertStringContainsString('Data BMKG Belum Tersedia', $html);
            $this->assertStringContainsString('Periksa kanal resmi BMKG sebelum melaut', $html);
            $this->assertStringNotContainsString('AMAN MELAUT', $html);
            $this->assertStringNotContainsString('1.8 m', $html);
        }
    }
}
