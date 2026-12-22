<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_can_register_a_tenant_account_without_a_room(): void
    {
        $this->get(route('register'))->assertOk();

        $response = $this->post(route('register'), [
            'nama' => 'Dina Putri',
            'email' => 'dina@example.test',
            'no_hp' => '08123456789',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('permohonan.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'dina@example.test', 'role' => 'penghuni']);
        $this->assertDatabaseHas('penghuni', ['nama' => 'Dina Putri', 'kamar_id' => null, 'no_ktp' => null]);
    }

    public function test_owner_can_approve_a_room_request_and_create_a_rent_invoice(): void
    {
        $tenant = User::create([
            'name' => 'Dina Putri', 'email' => 'dina@example.test', 'password' => 'rahasia123', 'role' => 'penghuni',
        ]);
        $penghuni = Penghuni::create([
            'user_id' => $tenant->id, 'nama' => 'Dina Putri', 'no_hp' => '08123456789',
        ]);
        $kamar = Kamar::create([
            'nomor' => 'B1', 'tipe' => 'Standar', 'harga' => 650000, 'status' => 'kosong',
        ]);

        $this->actingAs($tenant)->get(route('permohonan.index'))->assertOk();
        $this->actingAs($tenant)->post(route('permohonan.store'), ['kamar_id' => $kamar->id])
            ->assertRedirect(route('permohonan.index'));
        $permohonanId = $penghuni->permohonanKamar()->value('id');

        $admin = User::create([
            'name' => 'Pemilik', 'email' => 'admin@example.test', 'password' => 'rahasia123', 'role' => 'admin',
        ]);
        $this->actingAs($admin)->get(route('admin.permohonan.index'))->assertOk();
        $this->actingAs($admin)->patch(route('admin.permohonan.update', $permohonanId), [
            'status' => 'diterima', 'tanggapan' => 'Silakan mulai menempati kamar.',
        ])->assertRedirect();

        $this->assertDatabaseHas('kamar', ['id' => $kamar->id, 'status' => 'terisi']);
        $this->assertDatabaseHas('penghuni', ['id' => $penghuni->id, 'kamar_id' => $kamar->id]);

        $this->actingAs($admin)->post(route('admin.pembayaran.store'), [
            'penghuni_id' => $penghuni->id,
            'bulan' => 12,
            'tahun' => 2026,
            'jatuh_tempo' => '2026-12-30',
        ])->assertRedirect();

        $this->assertDatabaseHas('pembayaran', [
            'penghuni_id' => $penghuni->id,
            'bulan' => 12,
            'tahun' => 2026,
            'jumlah' => 650000,
            'status' => 'belum_dibayar',
        ]);

        $this->actingAs($admin)->get(route('admin.pembayaran.index'))->assertOk();
        $this->actingAs($tenant)->get(route('pembayaran.index'))->assertOk();

        $pembayaranId = $penghuni->pembayaran()->value('id');
        $this->actingAs($admin)->patch(route('admin.pembayaran.lunas', $pembayaranId))->assertRedirect();
        $this->assertDatabaseHas('pembayaran', ['id' => $pembayaranId, 'status' => 'lunas']);
    }
}
