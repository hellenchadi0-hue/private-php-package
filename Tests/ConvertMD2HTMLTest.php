<?php

namespace Foondamate\PrivatePHPPackageProofOfConcept\Tests;

use Foondamate\PrivatePHPPackageProofOfConcept\ConvertMD2HTML;
use PHPUnit\Framework\TestCase;

class ConvertMD2HTMLTest extends TestCase
{
    private ConvertMD2HTML $converter;

    protected function setUp(): void
    {
        $this->converter = new ConvertMD2HTML();
    }

    // Part 1: Heading conversion

    public function test_converts_h1_heading(): void
    {
        $this->assertSame('<h1>Hi</h1>', $this->converter->convertToMarkdown('# Hi'));
    }

    public function test_converts_h2_heading(): void
    {
        $this->assertSame('<h2>Hi</h2>', $this->converter->convertToMarkdown('## Hi'));
    }

    public function test_converts_h3_heading(): void
    {
        $this->assertSame('<h3>Hi</h3>', $this->converter->convertToMarkdown('### Hi'));
    }

    public function test_converts_h4_heading(): void
    {
        $this->assertSame('<h4>Hi</h4>', $this->converter->convertToMarkdown('#### Hi'));
    }

    public function test_converts_h5_heading(): void
    {
        $this->assertSame('<h5>Hi</h5>', $this->converter->convertToMarkdown('##### Hi'));
    }

    public function test_converts_h6_heading(): void
    {
        $this->assertSame('<h6>Hi</h6>', $this->converter->convertToMarkdown('###### Hi'));
    }

    public function test_converts_multiple_headings_in_string(): void
    {
        $markdown = "# Hi\n## Hi";
        $expected = "<h1>Hi</h1>\n<h2>Hi</h2>";
        $this->assertSame($expected, $this->converter->convertToMarkdown($markdown));
    }

    public function test_converts_all_heading_levels(): void
    {
        $markdown = "# H1\n## H2\n### H3\n#### H4\n##### H5\n###### H6";
        $expected = "<h1>H1</h1>\n<h2>H2</h2>\n<h3>H3</h3>\n<h4>H4</h4>\n<h5>H5</h5>\n<h6>H6</h6>";
        $this->assertSame($expected, $this->converter->convertToMarkdown($markdown));
    }

    // Part 2: Table conversion

    public function test_converts_table_with_two_columns(): void
    {
        $markdown = "| Name | Age |\n| --- | --- |\n| John | 25 |\n| Jane | 30 |";
        $expected = "<table>\n  <thead>\n    <tr>\n      <th>Name</th>\n      <th>Age</th>\n    </tr>\n  </thead>\n  <tbody>\n    <tr>\n      <td>John</td>\n      <td>25</td>\n    </tr>\n    <tr>\n      <td>Jane</td>\n      <td>30</td>\n    </tr>\n  </tbody>\n</table>";
        $this->assertSame($expected, $this->converter->convertToMarkdown($markdown));
    }

    public function test_converts_table_with_three_columns(): void
    {
        $markdown = "| Name | Age | City |\n| --- | --- | --- |\n| John | 25 | Lagos |\n| Jane | 30 | Cape Town |";
        $expected = "<table>\n  <thead>\n    <tr>\n      <th>Name</th>\n      <th>Age</th>\n      <th>City</th>\n    </tr>\n  </thead>\n  <tbody>\n    <tr>\n      <td>John</td>\n      <td>25</td>\n      <td>Lagos</td>\n    </tr>\n    <tr>\n      <td>Jane</td>\n      <td>30</td>\n      <td>Cape Town</td>\n    </tr>\n  </tbody>\n</table>";
        $this->assertSame($expected, $this->converter->convertToMarkdown($markdown));
    }
}
