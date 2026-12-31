<?php

namespace Tests\Unit;

use App\Services\Highlight;
use Illuminate\Support\HtmlString;
use Tests\TestCase;

class HighlightTest extends TestCase
{
    public function test_only_the_first_mention_is_bold_and_typed_html_stays_text(): void
    {
        $this->assertSame(
            '&lt;b&gt;At&lt;/b&gt; <strong class="font-bold">Virtual University of Pakistan</strong>. Virtual University teaches online.',
            (string) Highlight::first('<b>At</b> Virtual University of Pakistan. Virtual University teaches online.')
        );
        $this->assertSame('<p><strong class="font-bold">Virtual University</strong></p>', (string) Highlight::first(new HtmlString('<p>Virtual University</p>')));
    }

    public function test_paragraphs_of_one_text_share_a_single_bold_mention(): void
    {
        $this->assertSame(
            ['Dear students', 'Join <strong class="font-bold">Virtual University</strong>', 'Virtual University &amp; CCI'],
            array_map(strval(...), Highlight::paragraphs(['Dear students', 'Join Virtual University', 'Virtual University & CCI']))
        );
    }

    public function test_it_makes_the_institute_bold_once_and_keeps_the_text_safe(): void
    {
        $this->assertSame(
            '<strong class="font-bold">Computer Connection Institute</strong> &lt;b&gt; Computer Connection Institute',
            Highlight::institute('Computer Connection Institute <b> Computer Connection Institute')->toHtml(),
        );
    }
}
