<?php

namespace Tests\Feature;

use App\Models\Criterion;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('admin.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_cannot_open_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_dashboard_and_document_list(): void
    {
        $admin = $this->makeAdmin();
        $criterion = $this->makeCriterion();
        Document::create([
            'criterion_id' => $criterion->id,
            'title' => 'Dokumen Evaluasi',
            'type' => 'Laporan',
            'year' => 2026,
            'file_path' => 'documents/evaluasi.pdf',
            'file_size' => 100,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.index'))
            ->assertOk()
            ->assertSee('Panel Admin')
            ->assertSee('Dokumen Evaluasi');
    }

    public function test_admin_can_upload_a_document(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $criterion = $this->makeCriterion();

        $this->actingAs($admin)
            ->post(route('admin.documents.store'), [
                'criterion_id' => $criterion->id,
                'title' => 'Pedoman Kurikulum',
                'description' => 'Dokumen pendukung kurikulum.',
                'type' => 'Pedoman',
                'year' => 2026,
                'file' => UploadedFile::fake()->create('pedoman.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.documents.index'));

        $document = Document::where('title', 'Pedoman Kurikulum')->firstOrFail();
        $this->assertSame($admin->id, $document->uploaded_by);
        Storage::disk('public')->assertExists($document->file_path);
    }

    public function test_admin_can_delete_a_document_and_its_file(): void
    {
        Storage::fake('public');
        $admin = $this->makeAdmin();
        $criterion = $this->makeCriterion();
        $path = 'documents/remove-me.pdf';
        Storage::disk('public')->put($path, 'test file');
        $document = Document::create([
            'criterion_id' => $criterion->id,
            'title' => 'Dokumen Dihapus',
            'type' => 'Laporan',
            'year' => 2026,
            'file_path' => $path,
            'file_size' => 9,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.documents.destroy', $document))
            ->assertRedirect();

        $this->assertDatabaseMissing('documents', ['id' => $document->id]);
        Storage::disk('public')->assertMissing($path);
    }

    private function makeAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    private function makeCriterion(): Criterion
    {
        return Criterion::create([
            'number' => 1,
            'name' => 'Visi, Misi, Tujuan, dan Strategi',
            'description' => null,
        ]);
    }
}
