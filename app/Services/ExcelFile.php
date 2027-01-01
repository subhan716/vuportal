<?php

namespace App\Services;

use DateTimeInterface;

/**
 * A real Excel file (.xlsx) with one sheet. Every cell starts on the left, and text stays text, so phone numbers keep
 * their first zero and nothing a visitor typed can run as a formula.
 */
class ExcelFile
{
    private const string XML = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';

    private const string SHEETS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    private const string LINKS = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    private const string PACKAGE = 'http://schemas.openxmlformats.org/package/2006';

    /** Positions in the list of cell styles in styles(). */
    private const int STYLE_HEADING = 1;

    private const int STYLE_TEXT = 2;

    private const int STYLE_NUMBER = 3;

    private const int STYLE_DATE = 4;

    /**
     * @param  array<string, int>  $columns  Heading and width in characters, at most 26 columns
     * @param  iterable<list<string|int|DateTimeInterface|null>>  $rows
     */
    public static function make(string $sheet, array $columns, iterable $rows): string
    {
        $lastColumn = chr(ord('A') + count($columns) - 1);
        $widths = '';
        foreach (array_values($columns) as $index => $width) {
            $widths .= sprintf('<col min="%1$d" max="%1$d" width="%2$d" customWidth="1"/>', $index + 1, $width);
        }

        $number = 1;
        $data = self::row($number, array_keys($columns), self::STYLE_HEADING);
        foreach ($rows as $row) {
            $data .= self::row(++$number, $row);
        }

        return self::package([
            '[Content_Types].xml' => '<Types xmlns="'.self::PACKAGE.'/content-types">'
                .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>',
            '_rels/.rels' => '<Relationships xmlns="'.self::PACKAGE.'/relationships"><Relationship Id="rId1" Type="'.self::LINKS.'/officeDocument" Target="xl/workbook.xml"/></Relationships>',
            'xl/workbook.xml' => '<workbook xmlns="'.self::SHEETS.'" xmlns:r="'.self::LINKS.'"><sheets><sheet name="'.self::escape($sheet).'" sheetId="1" r:id="rId1"/></sheets></workbook>',
            'xl/_rels/workbook.xml.rels' => '<Relationships xmlns="'.self::PACKAGE.'/relationships">'
                .'<Relationship Id="rId1" Type="'.self::LINKS.'/worksheet" Target="worksheets/sheet1.xml"/>'
                .'<Relationship Id="rId2" Type="'.self::LINKS.'/styles" Target="styles.xml"/></Relationships>',
            'xl/styles.xml' => self::styles(),
            // The heading row stays in view and has filters. Excel is told not to warn about numbers kept as text.
            'xl/worksheets/sheet1.xml' => '<worksheet xmlns="'.self::SHEETS.'">'
                .'<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
                ."<cols>{$widths}</cols><sheetData>{$data}</sheetData><autoFilter ref=\"A1:{$lastColumn}{$number}\"/>"
                ."<ignoredErrors><ignoredError sqref=\"A1:{$lastColumn}{$number}\" numberStoredAsText=\"1\"/></ignoredErrors></worksheet>",
        ]);
    }

    /**
     * @param  list<string|int|DateTimeInterface|null>  $values
     */
    private static function row(int $number, array $values, int $textStyle = self::STYLE_TEXT): string
    {
        $cells = '';
        foreach ($values as $index => $value) {
            $place = chr(ord('A') + $index).$number;
            $cells .= match (true) {
                $value === null, $value === '' => '',
                is_int($value) => "<c r=\"{$place}\" s=\"".self::STYLE_NUMBER."\"><v>{$value}</v></c>",
                $value instanceof DateTimeInterface => "<c r=\"{$place}\" s=\"".self::STYLE_DATE.'"><v>'.self::dayNumber($value).'</v></c>',
                default => "<c r=\"{$place}\" s=\"{$textStyle}\" t=\"inlineStr\"><is><t xml:space=\"preserve\">".self::escape($value).'</t></is></c>',
            };
        }

        return "<row r=\"{$number}\">{$cells}</row>";
    }

    /**
     * Excel counts days from 30 December 1899 and knows no timezones, so this uses the date's own clock.
     */
    private static function dayNumber(DateTimeInterface $date): string
    {
        return sprintf('%.6F', ($date->getTimestamp() + $date->getOffset()) / 86400 + 25569);
    }

    /**
     * Leaves out broken letters and the control characters that XML does not allow.
     */
    private static function escape(string $text): string
    {
        $text = str_replace("\r\n", "\n", mb_scrub($text, 'UTF-8'));

        return htmlspecialchars(preg_replace('/[^\t\n\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $text), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function styles(): string
    {
        $left = '<alignment horizontal="left" vertical="top" wrapText="1"/>';
        $cell = fn (int $format, int $font = 0, int $fill = 0): string => "<xf numFmtId=\"{$format}\" fontId=\"{$font}\" fillId=\"{$fill}\" borderId=\"0\" xfId=\"0\" applyNumberFormat=\"1\" applyFont=\"1\" applyFill=\"1\" applyAlignment=\"1\">{$left}</xf>";

        // Format 49 is text, 1 is a whole number, and 164 is our own date.
        return '<styleSheet xmlns="'.self::SHEETS.'">'
            .'<numFmts count="1"><numFmt numFmtId="164" formatCode="d\ mmm\ yyyy\,\ h:mm\ AM/PM"/></numFmts>'
            .'<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts>'
            .'<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF1E4E8C"/></patternFill></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="5"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'.$cell(49, 1, 2).$cell(49).$cell(1).$cell(164).'</cellXfs></styleSheet>';
    }

    /**
     * An Excel file is a zip of XML files. They are stored without compression, so the server needs no zip extension.
     *
     * @param  array<string, string>  $files
     */
    private static function package(array $files): string
    {
        $body = '';
        $directory = '';
        foreach ($files as $name => $xml) {
            $content = self::XML.$xml;
            $size = strlen($content);
            // Version, flags, method, time, date (1 January 1980), checksum, both sizes, name length, extra length
            $details = pack('v5V3v2', 20, 0, 0, 0, 33, crc32($content), $size, $size, strlen($name), 0);
            $directory .= pack('Vv', 0x02014B50, 20).$details.pack('v3V2', 0, 0, 0, 0, strlen($body)).$name;
            $body .= pack('V', 0x04034B50).$details.$name.$content;
        }

        return $body.$directory.pack('Vv4V2v', 0x06054B50, 0, 0, count($files), count($files), strlen($directory), strlen($body), 0);
    }
}
