<?php

namespace Tests\Feature;

use App\Models\Officer;
use App\Models\Serve;
use App\Models\Position;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfficerServeStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test position
        Position::factory()->create();
        
        // Create test user (admin)
        $this->user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($this->user);
    }

    /**
     * Test Case 1: Create new officer with serve status
     */
    public function test_create_officer_with_serve_status()
    {
        $position = Position::first();
        
        $response = $this->post(route('admin.officer.store'), [
            'name' => 'Nguyễn Văn A',
            'dob' => '1990-01-01',
            'phone' => '0123456789',
            'email' => 'user@example.com',
            'position' => $position->id,
            'department' => 1,
            'serve_status' => 'dang_cong_tac',
            'serve_decision' => 'QD-001',
            'serve_date' => now()->format('Y-m-d'),
        ]);

        $officer = Officer::where('email', 'user@example.com')->first();
        
        $this->assertNotNull($officer);
        $this->assertEquals('dang_cong_tac', $officer->trang_thai);
        
        // Check Serve record created
        $serve = Serve::where('officer_id', $officer->id)->first();
        $this->assertNotNull($serve);
        $this->assertEquals('dang_cong_tac', $serve->trang_thai);
        $this->assertEquals('QD-001', $serve->so_quyet_dinh);
    }

    /**
     * Test Case 2: Update status from 'dang_cong_tac' to 'chuyen_cong_tac' with future date
     */
    public function test_update_serve_status_to_new_status_with_future_date()
    {
        $officer = Officer::factory()->create(['trang_thai' => 'dang_cong_tac']);
        
        // Create initial serve record
        $oldServe = Serve::factory()->create([
            'officer_id' => $officer->id,
            'trang_thai' => 'dang_cong_tac',
            'time' => now()->subMonths(2)->format('Y-m-d'),
        ]);
        
        // Sync officer status from serve
        $officer->syncStatusFromLatestServe();

        // Update to new status with future date
        $newDate = now()->addDays(10)->format('Y-m-d');
        
        $response = $this->post(route('admin.officer.update', $officer->id), [
            'name' => $officer->ho_ten,
            'dob' => $officer->ngay_sinh,
            'phone' => $officer->dien_thoai,
            'email' => $officer->email,
            'position' => $officer->chuc_danh_id,
            'department' => 1,
            'serve_status' => 'chuyen_cong_tac',
            'serve_decision' => 'QD-NEW',
            'serve_date' => $newDate,
        ]);

        // Refresh from DB
        $officer->refresh();
        
        // Should create new serve record
        $serves = Serve::where('officer_id', $officer->id)->get();
        $this->assertCount(2, $serves);
        
        // Latest serve should have new status
        $latestServe = $officer->Serves()->latest('time')->first();
        $this->assertEquals('chuyen_cong_tac', $latestServe->trang_thai);
        
        // Officer status should be synced
        $this->assertEquals('chuyen_cong_tac', $officer->trang_thai);
    }

    /**
     * Test Case 3: Reject date older than latest serve
     */
    public function test_reject_serve_date_older_than_latest()
    {
        $officer = Officer::factory()->create();
        
        $latestServe = Serve::factory()->create([
            'officer_id' => $officer->id,
            'trang_thai' => 'dang_cong_tac',
            'time' => now()->format('Y-m-d'),
        ]);

        $oldDate = now()->subDays(10)->format('Y-m-d');
        
        // This should throw validation error
        try {
            Serve::validateDateForOfficer($officer->id, $oldDate);
            $this->fail('Should have thrown validation exception');
        } catch (\Exception $e) {
            $this->assertStringContainsString('phải từ', $e->getMessage());
        }
    }

    /**
     * Test Case 4: Update same status + same date = update old record
     */
    public function test_update_same_status_same_date_updates_old_record()
    {
        $officer = Officer::factory()->create();
        
        $today = now()->format('Y-m-d');
        $serve = Serve::factory()->create([
            'officer_id' => $officer->id,
            'trang_thai' => 'dang_cong_tac',
            'time' => $today,
            'so_quyet_dinh' => 'QD-OLD',
        ]);

        $this->post(route('admin.officer.update', $officer->id), [
            'name' => $officer->ho_ten,
            'dob' => $officer->ngay_sinh,
            'phone' => $officer->dien_thoai,
            'email' => $officer->email,
            'position' => $officer->chuc_danh_id,
            'department' => 1,
            'serve_status' => 'dang_cong_tac',
            'serve_decision' => 'QD-NEW',
            'serve_date' => $today,
        ]);

        // Should still have only 1 serve record for this status
        $serves = Serve::where('officer_id', $officer->id)
            ->where('trang_thai', 'dang_cong_tac')
            ->get();
        
        $this->assertCount(1, $serves);
        $this->assertEquals('QD-NEW', $serves->first()->so_quyet_dinh);
    }

    /**
     * Test Case 5: Update same status + future date = create new record
     */
    public function test_update_same_status_future_date_creates_new_record()
    {
        $officer = Officer::factory()->create();
        
        $oldDate = now()->subDays(5)->format('Y-m-d');
        $serve = Serve::factory()->create([
            'officer_id' => $officer->id,
            'trang_thai' => 'dang_cong_tac',
            'time' => $oldDate,
        ]);

        $futureDate = now()->addDays(10)->format('Y-m-d');
        
        $this->post(route('admin.officer.update', $officer->id), [
            'name' => $officer->ho_ten,
            'dob' => $officer->ngay_sinh,
            'phone' => $officer->dien_thoai,
            'email' => $officer->email,
            'position' => $officer->chuc_danh_id,
            'department' => 1,
            'serve_status' => 'dang_cong_tac',
            'serve_decision' => 'QD-NEW',
            'serve_date' => $futureDate,
        ]);

        // Should have 2 records with same status
        $serves = Serve::where('officer_id', $officer->id)
            ->where('trang_thai', 'dang_cong_tac')
            ->orderBy('time')
            ->get();
        
        $this->assertCount(2, $serves);
        $this->assertEquals($oldDate, $serves->first()->time);
        $this->assertEquals($futureDate, $serves->last()->time);
    }

    /**
     * Test Case 6: Real scenario - retire -> back to work
     */
    public function test_officer_retire_then_return_to_work()
    {
        $officer = Officer::factory()->create(['trang_thai' => 'dang_cong_tac']);
        
        // Initial status
        $initialServe = Serve::factory()->create([
            'officer_id' => $officer->id,
            'trang_thai' => 'dang_cong_tac',
            'time' => now()->subYears(1)->format('Y-m-d'),
        ]);
        
        // Retire
        $retireDate = now()->subMonths(1)->format('Y-m-d');
        Serve::factory()->create([
            'officer_id' => $officer->id,
            'trang_thai' => 'nghi_huu',
            'time' => $retireDate,
        ]);
        
        $officer->syncStatusFromLatestServe();
        $this->assertEquals('nghi_huu', $officer->trang_thai);
        
        // Return to work
        $returnDate = now()->format('Y-m-d');
        $this->post(route('admin.officer.update', $officer->id), [
            'name' => $officer->ho_ten,
            'dob' => $officer->ngay_sinh,
            'phone' => $officer->dien_thoai,
            'email' => $officer->email,
            'position' => $officer->chuc_danh_id,
            'department' => 1,
            'serve_status' => 'dang_cong_tac',
            'serve_decision' => 'QD-RETURN',
            'serve_date' => $returnDate,
        ]);
        
        $officer->refresh();
        
        // Should have 3 serve records
        $serves = Serve::where('officer_id', $officer->id)->get();
        $this->assertCount(3, $serves);
        
        // Status should be back to working
        $this->assertEquals('dang_cong_tac', $officer->trang_thai);
        
        // Verify history
        $latestServe = $officer->Serves()->latest('time')->first();
        $this->assertEquals('dang_cong_tac', $latestServe->trang_thai);
    }

    /**
     * Test status synchronization method
     */
    public function test_sync_status_from_latest_serve()
    {
        $officer = Officer::factory()->create(['trang_thai' => 'dang_cong_tac']);
        
        Serve::factory()->create([
            'officer_id' => $officer->id,
            'trang_thai' => 'nghi_huu',
            'time' => now()->format('Y-m-d'),
        ]);
        
        // Before sync
        $this->assertEquals('dang_cong_tac', $officer->trang_thai);
        
        // After sync
        $officer->syncStatusFromLatestServe();
        $this->assertEquals('nghi_huu', $officer->trang_thai);
        
        // Verify in database
        $dbOfficer = Officer::find($officer->id);
        $this->assertEquals('nghi_huu', $dbOfficer->trang_thai);
    }
}
