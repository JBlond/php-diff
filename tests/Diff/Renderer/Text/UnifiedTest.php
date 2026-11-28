<?php

declare(strict_types=1);

namespace Tests\Diff\Renderer\Text;

use jblond\Diff;
use jblond\Diff\Renderer\Text\Unified;
use jblond\Diff\Renderer\Text\UnifiedCli;
use PHPUnit\Framework\TestCase;

class UnifiedTest extends TestCase
{
    public function testUnifiedRendererShowsChanges()
    {
        $diff = new Diff("foo", "bar");
        $output = $diff->render(new Unified());
        $this->assertStringContainsString("-foo", $output);
        $this->assertStringContainsString("+bar", $output);
    }

    /**
     * @dataProvider newlineCases
     */
    public function testEndOfFileMarkers($old, $new, $expected): void
    {
        $diff = new Diff($old, $new);
        $this->assertSame($expected, $diff->render(new Unified()));
        $this->assertSame($expected, $diff->render(new UnifiedCli()));
    }

    public static function newlineCases(): array
    {
        return [
            'old missing newline' => [
                'first', "first\n",
                "@@ -1,1 +1,1 @@\n-first\n\\ No newline at end of file\n+first\n",
            ],
            'new missing newline' => [
                "first\n", 'first',
                "@@ -1,1 +1,1 @@\n-first\n+first\n\\ No newline at end of file\n",
            ],
            'both missing newline' => [
                'first', 'second',
                "@@ -1,1 +1,1 @@\n-first\n\\ No newline at end of file\n"
                . "+second\n\\ No newline at end of file\n",
            ],
            'missing newline in context' => [
                "old\nlast", "new\nlast",
                "@@ -1,2 +1,2 @@\n-old\n+new\n last\n\\ No newline at end of file\n",
            ],
            'empty old' => [
                '', 'new',
                "@@ -0,0 +1,1 @@\n+new\n\\ No newline at end of file\n",
            ],
            'empty new' => [
                'old', '',
                "@@ -1,1 +0,0 @@\n-old\n\\ No newline at end of file\n",
            ],
            'both terminated' => [
                "old\n", "new\n",
                "@@ -1,1 +1,1 @@\n-old\n+new\n",
            ],
            'blank final line' => [
                "old\n\n", "new\n\n",
                "@@ -1,2 +1,2 @@\n-old\n+new\n \n",
            ],
            'carriage return endings' => [
                "old\r", "new\r\n",
                "@@ -1,1 +1,1 @@\n-old\n+new\n",
            ],
            'array inputs have no eof metadata' => [
                ['old'], ['new'],
                "@@ -1,1 +1,1 @@\n-old\n+new\n",
            ],
        ];
    }

    public function testEndOfFileOutsideContextIsNotMarked(): void
    {
        $diff = new Diff("old\none\ntwo\nlast", "new\none\ntwo\nlast", ['context' => 1]);
        $this->assertSame("@@ -1,2 +1,2 @@\n-old\n+new\n one\n", $diff->render(new Unified()));
    }

    public function testIdenticalUnterminatedStrings(): void
    {
        $diff = new Diff('same', 'same');
        $this->assertFalse($diff->render(new Unified()));
    }

    public function testColoredOutputKeepsMarkersOutsideColorSequences(): void
    {
        $diff = new Diff('old', 'new');
        $result = $diff->render(new UnifiedCli(['cliColor' => true]));
        $this->assertStringContainsString("\033[", $result);
        $this->assertSame(
            "@@ -1,1 +1,1 @@\n-old\n\\ No newline at end of file\n+new\n\\ No newline at end of file\n",
            preg_replace('/\033\[[0-9;]*m/', '', $result)
        );
    }

    public function testEmptyInputsWithUntrimmedContext(): void
    {
        $diff = new Diff('', '', ['trimEqual' => false]);
        $this->assertFalse($diff->render(new Unified()));
        $this->assertSame('', $diff->render(new UnifiedCli()));
    }
}
