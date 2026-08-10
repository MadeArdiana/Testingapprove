<?php

namespace Tests\Feature;

use App\Models\App;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'barcode.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=')
        );
    }

    public function test_root_redirects_to_login_when_guest(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_user_dashboard(): void
    {
        $this->get('/user/dashboard')->assertRedirect(route('login'));
    }

    public function test_user_can_store_pengajuan_with_multiple_atasan(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $atasanA = User::factory()->create(['role' => 'atasan']);
        $atasanB = User::factory()->create(['role' => 'atasan']);

        $app = App::create(['name' => 'Testing App']);
        $sub = $app->subApps()->create(['name' => 'Sub A']);

        $this->actingAs($user)
            ->post(route('user.pengajuan.store'), [
                'atasan_ids' => [$atasanA->id, $atasanB->id],
                'sub_app_ids' => [$sub->id],
            ])
            ->assertRedirect(route('user.dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuans', [
            'user_id' => $user->id,
            'status' => Pengajuan::STATUS_PENDING,
        ]);

        $pengajuan = Pengajuan::where('user_id', $user->id)->first();
        $this->assertCount(2, $pengajuan->atasan);
        $this->assertFalse($pengajuan->semuaAtasanSetuju());
    }

    public function test_pengajuan_stays_pending_until_all_atasan_approve(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $atasanA = User::factory()->create(['role' => 'atasan']);
        $atasanB = User::factory()->create(['role' => 'atasan']);
        $direktur = User::factory()->create(['role' => 'direktur']);

        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'status' => Pengajuan::STATUS_PENDING,
        ]);
        $pengajuan->atasan()->attach([$atasanA->id, $atasanB->id]);

        $pengajuan->atasan()->updateExistingPivot($atasanA->id, ['approved_at' => now()]);
        $this->assertSame(Pengajuan::STATUS_PENDING, $pengajuan->status);
        $this->assertFalse($pengajuan->semuaAtasanSetuju());

        $pengajuan->atasan()->updateExistingPivot($atasanB->id, ['approved_at' => now()]);
        $pengajuan->load('atasan');
        $this->assertTrue($pengajuan->semuaAtasanSetuju());

        $pengajuan->update(['status' => Pengajuan::STATUS_AWAITING]);
        $this->assertSame(Pengajuan::STATUS_AWAITING, $pengajuan->status);
        $this->assertSame('Disetujui Semua Atasan, Menunggu Direktur', $pengajuan->statusLabel());

        $pengajuan->update([
            'status' => Pengajuan::STATUS_APPROVED,
            'approved_direksi_at' => now(),
        ]);
        $this->assertSame('Disetujui', $pengajuan->statusLabel());
    }

    public function test_atasan_can_reject_pengajuan_ending_the_flow(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $atasanA = User::factory()->create(['role' => 'atasan']);
        $atasanB = User::factory()->create(['role' => 'atasan']);

        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'status' => Pengajuan::STATUS_PENDING,
        ]);
        $pengajuan->atasan()->attach([$atasanA->id, $atasanB->id]);

        // Reject tanpa catatan (catatan opsional)
        $response = $this->actingAs($atasanA)
            ->post(route('atasan.pengajuan.approve', $pengajuan), [
                'action' => 'reject',
            ]);
        $response->assertSessionHasNoErrors();

        $pengajuan->refresh()->load('atasan');
        $this->assertSame(Pengajuan::STATUS_REJECTED, $pengajuan->status);
        $this->assertNull($pengajuan->catatan);

        $pivotA = $pengajuan->atasan->firstWhere('id', $atasanA->id)->pivot;
        $this->assertNotNull($pivotA->rejected_at);
        $this->assertNull($pivotA->approved_at);
    }

    public function test_rejected_pengajuan_not_in_other_atasan_queue(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $atasanA = User::factory()->create(['role' => 'atasan']);
        $atasanB = User::factory()->create(['role' => 'atasan']);

        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'status' => Pengajuan::STATUS_PENDING,
        ]);
        $pengajuan->atasan()->attach([$atasanA->id, $atasanB->id]);

        $this->actingAs($atasanA)
            ->post(route('atasan.pengajuan.approve', $pengajuan), [
                'action' => 'reject',
                'catatan' => 'Tidak sesuai',
            ])
            ->assertRedirect();

        // Atasan B tidak lagi melihat pengajuan di queue (status sudah rejected)
        $this->actingAs($atasanB)
            ->get(route('atasan.dashboard'))
            ->assertDontSee('Pengajuan #'.$pengajuan->id)
            ->assertSee('Belum ada pengajuan untuk Anda');
    }

    public function test_atasan_approve_requires_barcode(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $atasan = User::factory()->create(['role' => 'atasan']);

        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'status' => Pengajuan::STATUS_PENDING,
        ]);
        $pengajuan->atasan()->attach($atasan->id);

        $this->actingAs($atasan)
            ->post(route('atasan.pengajuan.approve', $pengajuan), [
                'action' => 'approve',
            ])
            ->assertSessionHasErrors('barcode');

        $pengajuan->refresh();
        $this->assertSame(Pengajuan::STATUS_PENDING, $pengajuan->status);
        $this->assertNull($pengajuan->atasan()->first()->pivot->approved_at);
    }

    public function test_atasan_approve_with_barcode_moves_flow_forward(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'user']);
        $atasanA = User::factory()->create(['role' => 'atasan']);
        $atasanB = User::factory()->create(['role' => 'atasan']);

        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'status' => Pengajuan::STATUS_PENDING,
        ]);
        $pengajuan->atasan()->attach([$atasanA->id, $atasanB->id]);

        $this->actingAs($atasanA)
            ->post(route('atasan.pengajuan.approve', $pengajuan), [
                'action' => 'approve',
                'barcode' => self::fakePng(),
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $pengajuan->refresh()->load('atasan');

        $pivotA = $pengajuan->atasan->firstWhere('id', $atasanA->id)->pivot;
        $this->assertNotNull($pivotA->approved_at);
        $this->assertNotNull($pivotA->barcode);
        Storage::disk('public')->assertExists($pivotA->barcode);

        $this->assertSame(Pengajuan::STATUS_PENDING, $pengajuan->status);
        $this->assertNull($pengajuan->atasan->firstWhere('id', $atasanB->id)->pivot->approved_at);
    }

    public function test_all_atasan_approve_sets_awaiting_direksi(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'user']);
        $atasanA = User::factory()->create(['role' => 'atasan']);
        $atasanB = User::factory()->create(['role' => 'atasan']);

        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'status' => Pengajuan::STATUS_PENDING,
        ]);
        $pengajuan->atasan()->attach([$atasanA->id, $atasanB->id]);

        $this->actingAs($atasanA)
            ->post(route('atasan.pengajuan.approve', $pengajuan), [
                'action' => 'approve',
                'barcode' => self::fakePng(),
            ]);

        $this->actingAs($atasanB)
            ->post(route('atasan.pengajuan.approve', $pengajuan), [
                'action' => 'approve',
                'barcode' => self::fakePng(),
            ]);

        $pengajuan->refresh();
        $this->assertSame(Pengajuan::STATUS_AWAITING, $pengajuan->status);
    }
}
