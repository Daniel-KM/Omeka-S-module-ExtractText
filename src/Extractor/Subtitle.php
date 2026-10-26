<?php
namespace ExtractText\Extractor;

/**
 * Extract the text of subtitles (WebVTT or SubRip), without the timings.
 *
 * @see https://www.w3.org/TR/webvtt1/
 */
class Subtitle implements ExtractorInterface
{
    public function getName()
    {
        return 'subtitle';
    }

    public function isAvailable()
    {
        return true;
    }

    public function extract($filePath, array $options = [])
    {
        $content = file_get_contents($filePath);
        if ($content === false) {
            return false;
        }

        // Remove the byte order mark and normalize the end of lines.
        $content = preg_replace('~^\xEF\xBB\xBF~', '', $content);
        $content = strtr($content, ["\r\n" => "\n", "\r" => "\n"]);

        $texts = [];
        foreach (preg_split('~\n\s*\n~', $content) as $block) {
            $lines = array_values(array_filter(array_map('trim', explode("\n", $block)), 'strlen'));
            if (!$lines) {
                continue;
            }
            // Skip the header and the blocks that are not cues.
            if (preg_match('~^(WEBVTT|NOTE|STYLE|REGION)\b~', $lines[0])) {
                continue;
            }
            // The text of a cue follows its timing line. The optional lines
            // before it are the identifier of the cue.
            $timing = null;
            foreach ($lines as $index => $line) {
                if (strpos($line, '-->') !== false) {
                    $timing = $index;
                    break;
                }
            }
            if ($timing === null) {
                continue;
            }
            $text = implode(' ', array_slice($lines, $timing + 1));
            // Remove the tags of voices, classes and inline timestamps.
            $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (strlen(trim($text))) {
                $texts[] = trim($text);
            }
        }

        return trim(preg_replace('~\s+~u', ' ', implode(' ', $texts)));
    }
}
