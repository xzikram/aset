<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BorrowingFlowTest extends TestCase
{
    // Note: Not using RefreshDatabase to avoid wiping user's dev db
    // Instead we'll create cleanup logic

    public function test_full_borrowing_lifecycle()
    {
        Storage::fake('public');

        // 1. Setup Data
        $admin = User::first(); // Assume admin exists
        $user = User::factory()->create();
        $category = Category::first() ?? Category::create(['name' => 'Test Cat', 'code' => 'TC']);
        $location = Location::first() ?? Location::create(['name' => 'Test Loc']);

        $asset = Asset::create([
            'name' => 'Test Asset PDF',
            'asset_code' => 'TEST-001',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'status' => 'active',
            'acquisition_date' => now(),
            'price' => 1000,
        ]);

        echo "\n[1] Asset created: {$asset->name}\n";

        // 2. Request Borrowing
        $response = $this->actingAs($user)->post(route('borrowings.store'), [
            'asset_code' => $asset->asset_code,
            'borrower_id' => $user->id,
            'borrowing_unit' => 'IT Dept',
            'responsible_person' => $user->name,
            'expected_return_at' => now()->addDay()->format('Y-m-d'),
            'purpose' => 'Testing PDF Gen',
        ]);

        $borrowing = Borrowing::where('asset_id', $asset->id)->first();
        $this->assertNotNull($borrowing);
        $this->assertEquals('pending', $borrowing->status);
        echo "[2] Borrowing requested. Status: {$borrowing->status}\n";

        // 3. Approve Borrowing (Generate PDF)
        $response = $this->actingAs($admin)->post(route('borrowings.approve', $borrowing));

        $borrowing->refresh();
        $this->assertEquals('borrowed', $borrowing->status);
        $this->assertNotNull($borrowing->document_path);
        Storage::disk('public')->assertExists($borrowing->document_path);
        echo "[3] Borrowing approved. PDF: {$borrowing->document_path}\n";

        // 4. Return Asset (Generate Receipt)
        $response = $this->actingAs($admin)->post(route('borrowings.process-return', $borrowing), [
            'return_condition' => 'good',
            'return_notes' => 'Returned successfully',
        ]);

        $borrowing->refresh();
        $this->assertEquals('returned', $borrowing->status);
        $this->assertNotNull($borrowing->return_document_path);
        Storage::disk('public')->assertExists($borrowing->return_document_path);
        echo "[4] Asset returned. Receipt: {$borrowing->return_document_path}\n";

        // Cleanup
        $borrowing->delete();
        $asset->delete();
        $user->delete();
        echo "[5] Cleanup complete.\n";
    }
}
