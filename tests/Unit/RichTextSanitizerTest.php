<?php

namespace Tests\Unit;

use App\Support\RichTextSanitizer;
use PHPUnit\Framework\TestCase;

class RichTextSanitizerTest extends TestCase
{
    public function test_it_preserves_safe_image_layout_attributes_and_styles(): void
    {
        $sanitizer = new RichTextSanitizer();

        $html = '<p><img src="/storage/example.jpg" alt="Example" data-align="right" data-float="left" data-width="50%" style="width:50%;max-width:100%;height:auto;float:left;margin:0 1rem 1rem 0;position:fixed"></p>';

        $sanitized = $sanitizer->sanitize($html);

        $this->assertStringContainsString('data-align="right"', $sanitized);
        $this->assertStringContainsString('data-float="left"', $sanitized);
        $this->assertStringContainsString('data-width="50%"', $sanitized);
        $this->assertStringContainsString('style="width:50%;max-width:100%;height:auto;float:left;margin:0 1rem 1rem 0"', $sanitized);
        $this->assertStringNotContainsString('position:fixed', $sanitized);
    }
}
