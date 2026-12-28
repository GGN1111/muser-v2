<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    use RefreshDatabase;

    private array $album = ['title' => 'Nectar', 'artist' => 'Joji', 'release_year' => 2020, 'cover_image_url' => 'https://example.com/linked.jpg'];

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
    }

    /**
     * A real 1x1 PNG, so the tests do not need PHP's gd extension.
     */
    private function png(string $name = 'cover.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    }

    /**
     * Fake uploads report their type from the file name. This one is on disk,
     * so its type is detected from its contents, as in a real upload.
     */
    private function realFile(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'muser');
        file_put_contents($path, $content);
        $this->beforeApplicationDestroyed(fn () => @unlink($path));

        return new UploadedFile($path, $name, null, null, true);
    }

    public function test_an_uploaded_cover_is_shown_instead_of_the_linked_one(): void
    {
        $this->get('/admin/albums/create')->assertSee('multipart/form-data', false);
        $this->post('/admin/albums', $this->album + ['image' => $this->png()])->assertSessionHasNoErrors();
        $album = Album::sole();

        Storage::disk('public')->assertExists($album->image_path);
        $this->get('/albums')->assertSee("storage/{$album->image_path}", false)->assertDontSee('linked.jpg');
        $this->get("/admin/albums/{$album->id}/edit")->assertSee('Remove this picture');
    }

    public function test_replacing_removing_and_deleting_clean_up_old_files(): void
    {
        $this->post('/admin/albums', $this->album + ['image' => $this->png()]);
        $album = Album::sole();
        $first = $album->image_path;

        $this->put("/admin/albums/{$album->id}", $this->album);
        $this->assertSame($first, $album->fresh()->image_path);

        $this->put("/admin/albums/{$album->id}", $this->album + ['image' => $this->png()]);
        $second = $album->fresh()->image_path;
        Storage::disk('public')->assertMissing($first)->assertExists($second);

        $this->put("/admin/albums/{$album->id}", $this->album + ['remove_image' => 1]);
        Storage::disk('public')->assertMissing($second);
        $this->get("/albums/{$album->id}")->assertSee('linked.jpg');

        $this->put("/admin/albums/{$album->id}", $this->album + ['image' => $this->png()]);
        $this->delete("/admin/albums/{$album->id}");
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_artists_can_have_a_picture(): void
    {
        $this->post('/admin/artists', ['name' => 'Joji', 'image' => $this->png()])->assertSessionHasNoErrors();
        $artist = Artist::sole();

        $this->get('/artists')->assertSee($artist->image_path, false);
        $this->get("/artists/{$artist->id}")->assertSee($artist->image_path, false);
        $this->delete("/admin/artists/{$artist->id}");
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_files_that_are_not_pictures_are_rejected(): void
    {
        $bad = [
            $this->realFile('shell.php', '<?php echo 1;'),
            $this->realFile('fake.png', '<?php echo 1;'),
            $this->realFile('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
            $this->png('big.png')->size(3000),
        ];
        foreach ($bad as $file) {
            $this->post('/admin/albums', $this->album + ['image' => $file])->assertSessionHasErrors('image');
            $this->post('/admin/artists', ['name' => 'X', 'image' => $file])->assertSessionHasErrors('image');
        }

        $this->assertDatabaseCount('albums', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}
