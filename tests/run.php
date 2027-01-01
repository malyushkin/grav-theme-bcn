<?php
// Runs inside any Grav 2 container, for example:
// docker run --rm -v "$PWD":/theme -w /theme --entrypoint php <grav image> tests/run.php

require '/var/www/html/vendor/autoload.php';
require __DIR__ . '/../bcn.php';

$theme = (new ReflectionClass(Grav\Theme\Bcn::class))->newInstanceWithoutConstructor();
$failures = 0;

function same(string $expected, string $actual, string $what): void
{
    global $failures;
    if ($expected !== $actual) {
        $failures++;
        echo "FAIL $what\n  expected: $expected\n  actual:   $actual\n";
    }
}

$now = strtotime('2026-12-29 12:00');
$day = strtotime('2026-12-03 09:00');
$old = strtotime('2025-05-09 09:00');
same('December 3', $theme->date($day, 'en', $now), 'English date, this year');
same('May 9, 2025', $theme->date($old, 'en', $now), 'English date, another year');
same('3 декабря', $theme->date($day, 'ru', $now), 'Russian date, this year');
same('9 мая 2025', $theme->date($old, 'ru', $now), 'Russian date, another year');
same('December 3', $theme->date($day, 'de', $now), 'a language without its own form');

same('<p>Two <a href="/x">words</a></p>', $theme->noteText('<p>Two <a href="/x">words</a></p>'), 'text stays as it is');
same('<p>Text</p>', $theme->noteText("<p><img src=\"a.jpg\" alt=\"A > B\"></p>\n<p>Text</p>"), 'a photo in its own paragraph');
same('<p>Text</p>', $theme->noteText('<p><img src="a.jpg" /> Text</p>'), 'a photo before the text');
same('', $theme->noteText('<p><a href="a.jpg"><img src="a.jpg"></a></p>'), 'a linked photo alone');
same('<p>Text</p>', $theme->noteText("<p><img src=\"a.jpg\"><br />\nText</p>"), 'a line break after the photo');
same('', $theme->noteText('<p><img src="a.jpg"><br></p>'), 'a photo and a line break alone');
same('', $theme->noteText('<figure><img src="a.jpg"></figure>'), 'a figure alone');
same("<p>One</p>\n<p>Two</p>", $theme->noteText("<p>One</p>\n<p><img src=\"a.jpg\"><img src=\"b.jpg\"></p><p>Two</p>"), 'two photos between paragraphs');

same('<p>Text</p>', $theme->noteText("<p><img src=\"a.jpg\">\n<small>By <a href=\"/x\">A</a></small></p><p>Text</p>"), 'a photo with its caption');
same('<p>Text <small>aside</small></p>', $theme->noteText('<p>Text <small>aside</small></p>'), 'small print away from a photo stays');

same('By <a href="/x">A</a>', $theme->caption("<p><img src=\"a.jpg\">\n<small>By <a href=\"/x\">A</a></small></p>"), 'the caption of the first photo');
same('One', $theme->caption('<p><img src="a.jpg"><br><small>One</small></p>'), 'a caption after a line break');
same('', $theme->caption('<p><img src="a.jpg"></p><p><img src="b.jpg"><small>Two</small></p>'), 'only the second photo has a caption');
same('', $theme->caption('<p><small>Aside</small></p>'), 'no photo');

$lead = fn(string $html) => $theme->lead($html);
same('<p>First <a href="/x">one</a> – да</p>', $lead('<h2>Head</h2><p>First <a href="/x">one</a> – да</p><p>Second</p>'), 'the first paragraph, with its link');
same('<p>Text</p>', $lead('<p><img src="a.jpg"></p><p>Text</p>'), 'a photo before the first paragraph');
same('<p>Text</p>', $lead('<p><img src="a.jpg"><small>By A</small></p><p>Text</p>'), 'a captioned photo before the first paragraph');
same('<p>Text</p>', $lead('<div class="md-alert"><p>Note</p></div><blockquote><p>Quote</p></blockquote><p>Text</p>'), 'callouts and quotes are skipped');
same('<p>Text</p>', $lead('<p><img src="a.jpg"> Text</p>'), 'a photo inside the first paragraph');
same('<p>One. Two</p>', $lead('<p>One. Two.</p>'), 'the closing full stop goes');
same('<p>See <a href="/x">this</a></p>', $lead('<p>See <a href="/x">this.</a></p>'), 'a full stop inside a closing link');
same('<p>Wait...</p>', $lead('<p>Wait...</p>'), 'an ellipsis stays');
same('<p>Really?</p>', $lead('<p>Really?</p>'), 'a question mark stays');
same('', $lead('<ul><li>One</li></ul>'), 'no paragraph');
same('', $lead(''), 'an empty post');

// A blog with a note between two posts, newest first
$blog = new class {
    public array $posts = [];
    public function root() { return false; }
    public function children() { return new class($this->posts) extends ArrayObject {
        public function nonModular() { return $this; }
        public function routable() { return $this; }
        public function published() { return $this; }
        public function order($by, $dir) { return $this; }
    }; }
};
foreach (['newer' => 'item', 'note' => 'note', 'older' => 'item'] as $slug => $template) {
    $blog->posts[] = new class($blog, $slug, $template) {
        public function __construct(private $blog, private $slug, private $template) {}
        public function parent() { return $this->blog; }
        public function slug() { return $this->slug; }
        public function template() { return $this->template; }
    };
}
$near = fn(int $i) => implode(' ', array_map(fn($p) => $p ? $p->slug() : '-', $theme->neighbours($blog->posts[$i])));
same('older newer', $near(1), 'a note links to the posts around it');
same('note -', $near(0), 'a post links to the note before it');
same('- note', $near(2), 'a post links to the note after it');

echo $failures ? "$failures failed\n" : "OK\n";
exit($failures ? 1 : 0);
