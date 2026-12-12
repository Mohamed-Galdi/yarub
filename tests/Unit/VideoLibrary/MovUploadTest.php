<?php

namespace Tests\Unit\VideoLibrary;

use App\Services\VideoLibrary\MediaInspector;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Facade;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

class MovUploadTest extends TestCase
{
    private string $root;
    private Container $previousContainer;
    private $previousFacadeApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->previousContainer = Container::getInstance();
        $this->previousFacadeApplication = Facade::getFacadeApplication();
        $container = new Container;
        $container->instance('validator', new Factory(new Translator(new ArrayLoader, 'en'), $container));
        $container->instance('config', new Repository(['video_library' => [
            'ffmpeg' => 'ffmpeg', 'ffprobe' => 'ffprobe', 'max_video_kib' => 256000,
            'max_video_dimension' => 3840, 'probe_timeout_seconds' => 15, 'decode_timeout_seconds' => 45,
        ]]));
        Container::setInstance($container);
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication($container);
        $this->root = sys_get_temp_dir().'/yarub-mov-'.bin2hex(random_bytes(8));
        mkdir($this->root);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->root.'/*') as $path) {
            unlink($path);
        }
        rmdir($this->root);
        Container::setInstance($this->previousContainer);
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication($this->previousFacadeApplication);
        parent::tearDown();
    }

    private function fixture(string $format = 'mov', string $codec = 'libx264'): UploadedFile
    {
        $path = $this->root.'/source.'.$format;
        (new Process(['ffmpeg', '-nostdin', '-v', 'error', '-f', 'lavfi', '-i', 'testsrc2=size=180x320:rate=15',
            '-f', 'lavfi', '-i', 'sine=frequency=440:sample_rate=44100', '-t', '1',
            '-c:v', $codec, '-pix_fmt', 'yuv420p', '-c:a', 'aac', '-ac', '1',
            '-movflags', '-faststart', '-f', $format, '-y', $path]))->setTimeout(30)->mustRun();

        return new UploadedFile($path, 'upload.'.strtoupper($format), null, null, true);
    }

    public function test_mov_without_fast_start_becomes_a_valid_fast_start_mp4(): void
    {
        $source = $this->fixture();
        $inspector = new MediaInspector;
        $inspector->validateUpload($source);
        $this->assertSame('video/quicktime', $source->getMimeType());
        $target = $this->root.'/video.mp4';
        $inspector->prepareMov($source->getPathname(), $target);
        $metadata = $inspector->inspect($target);
        $this->assertSame('video/mp4', mime_content_type($target));
        $this->assertSame(180, $metadata['width']);
        $this->assertSame(320, $metadata['height']);
        $this->assertSame('h264', $metadata['codec_metadata']['video']['codec_name']);
        $this->assertSame('aac', $metadata['codec_metadata']['audio']['codec_name']);
        $this->assertSame(filesize($target), $metadata['byte_size']);
        $this->assertFileExists($source->getPathname());
    }

    public function test_mov_with_incompatible_tracks_is_rejected_before_writing_output(): void
    {
        $source = $this->fixture('mov', 'mpeg4');
        $target = $this->root.'/video.mp4';
        try {
            (new MediaInspector)->prepareMov($source->getPathname(), $target);
            $this->fail('Incompatible MOV accepted.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('video', $e->errors());
            $this->assertFileDoesNotExist($target);
        }
    }

    public function test_mp4_still_requires_fast_start(): void
    {
        $source = $this->fixture('mp4');
        $this->expectException(ValidationException::class);
        (new MediaInspector)->inspect($source->getPathname());
    }

    public function test_renaming_text_to_mov_does_not_bypass_mime_validation(): void
    {
        $path = $this->root.'/fake.mov';
        file_put_contents($path, 'This is not a video.');
        $this->expectException(ValidationException::class);
        (new MediaInspector)->validateUpload(new UploadedFile($path, 'fake.mov', 'video/quicktime', null, true));
    }

    public function test_truncated_mov_is_rejected(): void
    {
        $source = $this->fixture();
        file_put_contents($source->getPathname(), substr(file_get_contents($source->getPathname()), 0, -100));
        $this->expectException(ValidationException::class);
        (new MediaInspector)->prepareMov($source->getPathname(), $this->root.'/video.mp4');
    }
}
