<?php

declare(strict_types=1);

namespace jblond\Diff\Renderer\Text;

use jblond\Diff\Renderer\MainRendererAbstract;

/**
 * Unified diff generator for PHP DiffLib.
 *
 * PHP version 7.3 or greater
 *
 * @package         jblond\Diff\Renderer\Text
 * @author          Chris Boulton <chris.boulton@interspire.com>
 * @author          Mario Brandt <leet31337@web.de>
 * @copyright   (c) 2020 Mario Brandt
 * @license         New BSD License http://www.opensource.org/licenses/bsd-license.php
 * @version         2.4.0
 * @link            https://github.com/JBlond/php-diff
 */

/**
 * Class Diff_Renderer_Text_Unified
 */
class Unified extends MainRendererAbstract
{
    /**
     * Render and return a unified diff.
     *
     * @return string|false The generated diff-view or false when there's no difference.
     */
    public function render()
    {
        $diff    = false;
        [$versions, $lineEndings, $opCodes] = $this->diff->getUnifiedData();
        foreach ($opCodes as $key => $group) {
            if ($key % 2) {
                // Skip lines which are Out Of Context.
                continue;
            }
            $lastItem = array_key_last($group);
            $iGroup1       = $group[0][1];
            $iGroup2       = $group[$lastItem][2];
            $jGroup1       = $group[0][3];
            $jGroup2       = $group[$lastItem][4];

            $oldCount = $iGroup2 - $iGroup1;
            $newCount = $jGroup2 - $jGroup1;
            $header = '@@ -' . ($oldCount ? $iGroup1 + 1 : $iGroup1) . ',' . $oldCount
                . ' +' . ($newCount ? $jGroup1 + 1 : $jGroup1) . ',' . $newCount . " @@\n";
            $diff .= $this->formatHeader($header);
            foreach ($group as [$tag, $iGroup1, $iGroup2, $jGroup1, $jGroup2]) {
                if ($tag == 'equal') {
                    $diff .= $this->formatLines($versions[0], $iGroup1, $iGroup2, ' ', $lineEndings[0]);
                    continue;
                }
                if ($tag == 'replace' || $tag == 'delete') {
                    $diff .= $this->formatLines($versions[0], $iGroup1, $iGroup2, '-', $lineEndings[0]);
                }
                if ($tag == 'replace' || $tag == 'insert') {
                    $diff .= $this->formatLines($versions[1], $jGroup1, $jGroup2, '+', $lineEndings[1]);
                }
            }
        }

        return $diff;
    }

    protected function formatHeader(string $header): string
    {
        return $header;
    }

    protected function formatBlock(string $block, string $prefix): string
    {
        return $block;
    }

    private function formatLines(array $lines, int $start, int $end, string $prefix, ?bool $ending): string
    {
        $block = '';
        for ($i = $start; $i < $end && $i < count($lines); $i++) {
            $block .= $prefix . $lines[$i] . "\n";
        }
        if ($block === '') {
            return '';
        }
        $output = $this->formatBlock($block, $prefix);
        if ($ending === false && $end === count($lines)) {
            $output .= "\\ No newline at end of file\n";
        }
        return $output;
    }
}
