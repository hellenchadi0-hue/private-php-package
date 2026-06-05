<?php

namespace Foondamate\PrivatePHPPackageProofOfConcept;

class ConvertMD2HTML
{
    public function convertToMarkdown(string $markdown): string
    {
        $markdown = str_replace("\r\n", "\n", $markdown);
        $html = $this->convertHeadings($markdown);
        $html = $this->convertTables($html);
        return $html;
    }

    private function convertHeadings(string $markdown): string
    {
        return preg_replace_callback(
            '/^(#{1,6}) (.+)$/m',
            function (array $matches): string {
                $level = strlen($matches[1]);
                $text = trim($matches[2]);
                return "<h{$level}>{$text}</h{$level}>";
            },
            $markdown
        );
    }

    private function convertTables(string $markdown): string
    {
        $tablePattern = '/(\|.+\|\n\|[-| :]+\|\n(?:\|.+\|\n?)+)/';

        return preg_replace_callback(
            $tablePattern,
            function (array $matches): string {
                $lines = array_filter(explode("\n", trim($matches[1])));
                $lines = array_values($lines);

                $headers = $this->parseTableRow($lines[0]);
                $rows = array_slice($lines, 2);

                $html = "<table>\n  <thead>\n    <tr>\n";
                foreach ($headers as $header) {
                    $html .= "      <th>{$header}</th>\n";
                }
                $html .= "    </tr>\n  </thead>\n  <tbody>\n";

                foreach ($rows as $row) {
                    $cells = $this->parseTableRow($row);
                    $html .= "    <tr>\n";
                    foreach ($cells as $cell) {
                        $html .= "      <td>{$cell}</td>\n";
                    }
                    $html .= "    </tr>\n";
                }

                $html .= "  </tbody>\n</table>";
                return $html;
            },
            $markdown
        );
    }

    private function parseTableRow(string $row): array
    {
        $cells = explode('|', trim($row, '| '));
        return array_map('trim', $cells);
    }
}
