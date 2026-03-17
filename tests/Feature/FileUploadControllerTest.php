<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile as HttpUploadedFile;
use Tests\TestCase;

class FileUploadControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function testUpload()
    {
        $picture = HttpUploadedFile::fake()->image('khannedy.png');

        $this->post('/file/upload', [
            'picture' => $picture
        ])->assertSeeText("OK khannedy.png");
    }
}
