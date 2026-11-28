<?php

namespace jblond\Diff\Renderer\Text;

use jblond\cli\CliColors;

/**
 * Unified diff generator with optional console colors.
 *
 * PHP version 7.3 or greater
 * *
 * @package         jblond\Diff\Renderer\Text
 * @author          Mario Brandt <leet31337@web.de>
 * @copyright (c)   2020 Mario Brandt
 * @license         New BSD License http://www.opensource.org/licenses/bsd-license.php
 * @version         2.4.0
 * @link            https://github.com/JBlond/php-diff
 */
class UnifiedCli extends Unified
{
    /** @var CliColors */
    private $colors;

    /**
     * @param array $options
     */
    public function __construct(array $options = [])
    {
        parent::__construct($options);
        $this->colors = new CliColors();
    }

    /**
     * @return string
     */
    public function render(): string
    {
        return parent::render() ?: '';
    }

    /**
     * @param string $header
     * @return string
     */
    protected function formatHeader(string $header): string
    {
        return $this->colorizeString($header, 'purple');
    }

    /**
     * @param string $block
     * @param string $prefix
     * @return string
     */
    protected function formatBlock(string $block, string $prefix): string
    {
        $colors = [' ' => 'grey', '-' => 'light_red', '+' => 'light_green'];
        return $this->colorizeString($block, $colors[$prefix]);
    }

    /**
     * @param string $string
     * @param string $color
     * @return string
     */
    private function colorizeString(string $string, string $color): string
    {
        if ($this->options['cliColor']) {
            return $this->colors->getColoredString($string, $color);
        }

        return $string;
    }
}
