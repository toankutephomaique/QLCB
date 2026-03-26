<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\ConfigOverview;

class OverviewController extends Controller
{
    private function extractSectionContent(string $section): string
    {
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML('<?xml encoding="UTF-8"><html><body>' . $section . '</body></html>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        $xpath = new \DOMXPath($dom);
        $sectionContent = $xpath->query('//div[@class="section-content"]');

        if ($sectionContent->length > 0) {
            $innerHTML = '';
            foreach ($sectionContent->item(0)->childNodes as $child) {
                $innerHTML .= $dom->saveHTML($child);
            }

            $result = trim($innerHTML);
            $result = html_entity_decode($result, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            return mb_convert_encoding($result, 'UTF-8', 'UTF-8');
        }

        return '';
    }

    // Introduction
    public function introduction(): View
    {
        $content = ConfigOverview::getValue('introduction');
        return view('overview.introduction', compact('content'));
    }

    // History
    public function history(): View
    {
        $content = ConfigOverview::getValue('history');
        return view('overview.history', compact('content'));
    }

    // Functions
    public function functions(): View
    {
        $content = ConfigOverview::getValue('functions');
        return view('overview.functions', compact('content'));
    }

    // Config Introduction
    public function configIntroduction(): View
    {
        $content = ConfigOverview::getValue('introduction');
        return view('overview.configintroduction', compact('content'));
    }

    // Config History
    public function configHistory(): View
    {
        $content = ConfigOverview::getValue('history');

        // Parse content thành timeline và party để hiển thị trong form
        $timelineData = [];
        $partyContent = '';

        if ($content) {
            $timelineStart = strpos($content, '<div class="timeline">');
            $partyCardStart = strpos($content, '<div class="content-card">');

            // Parse timeline data from HTML
            if ($timelineStart !== false) {
                $timelineEnd = $partyCardStart !== false ? $partyCardStart : strlen($content);
                $timelineHtml = substr($content, $timelineStart, $timelineEnd - $timelineStart);

                // Extract timeline items
                preg_match_all('/<div class="timeline-year">(.*?)<\/div>.*?<div class="timeline-content">(.*?)<\/div>/s', $timelineHtml, $matches);
                foreach ($matches[1] as $index => $year) {
                    // Loại bỏ hoàn toàn thẻ HTML cho repeater
                    $cleanContent = strip_tags($matches[2][$index]);
                    // Chuẩn hóa khoảng trắng và xuống dòng
                    $cleanContent = preg_replace('/\s+/', ' ', $cleanContent);
                    $cleanContent = trim($cleanContent);

                    $timelineData[] = [
                        'title' => strip_tags($year),
                        'content' => $cleanContent
                    ];
                }
            }

            // Extract party content
            if ($partyCardStart !== false) {
                $partyContent = substr($content, $partyCardStart);
            }
        }

        return view('overview.confighistory', compact('timelineData', 'partyContent'));
    }

    // Config Functions
    public function configFunctions(): View
    {
        $content = ConfigOverview::getValue('functions');

        // Parse content thành 3 phần riêng biệt
        $functions = '';
        $tasks = '';
        $development = '';

        if ($content) {
            // Split content by sections
            $sections = explode('<!-- ', $content);

            foreach ($sections as $section) {
                if (strpos($section, 'CHỨC NĂNG -->') !== false) {
                    // Extract functions content using DOM
                    $functions = $this->extractSectionContent($section);
                } elseif (strpos($section, 'NHIỆM VỤ -->') !== false) {
                    // Extract tasks content using DOM
                    $tasks = $this->extractSectionContent($section);
                } elseif (strpos($section, 'ĐỊNH HƯỚNG -->') !== false) {
                    // Extract development content using DOM
                    $development = $this->extractSectionContent($section);
                }
            }
        }

        return view('overview.configfunctions', compact('functions', 'tasks', 'development'));
    }

    // Update Introduction
    public function updateIntroduction(Request $request): RedirectResponse
    {
        $request->validate([
            'content' => 'required',
        ]);

        ConfigOverview::setValue('introduction', $request->input('content'));

        return redirect()->route('overview.introduction')->with('success', 'Nội dung đã được cập nhật thành công!');
    }

    // Update Functions
    public function updateFunctions(Request $request): RedirectResponse
    {
        $request->validate([
            'functions' => 'required',
            'tasks' => 'required',
            'development' => 'required',
        ]);

        // Build HTML structure từ 3 phần riêng biệt
        $functionsContent = '<!-- CHỨC NĂNG -->
<div class="content-card">
    <h2 class="section-title">
        <span class="section-icon"><i class="fa-solid fa-cogs" style="color: #6366f1;"></i></span>
        Chức năng
    </h2>
    <div class="section-content">
        ' . $request->input('functions') . '
    </div>
</div>

<!-- NHIỆM VỤ -->
<div class="content-card">
    <h2 class="section-title">
        <span class="section-icon"><i class="fa-solid fa-list-check" style="color: #3b82f6;"></i></span>
        Nhiệm vụ cụ thể
    </h2>
    <div class="section-content">
        ' . $request->input('tasks') . '
    </div>
</div>

<!-- ĐỊNH HƯỚNG -->
<div class="content-card">
    <h2 class="section-title">
        <span class="section-icon"><i class="fa-solid fa-rocket" style="color: #f59e0b;"></i></span>
        Định hướng phát triển
    </h2>
    <div class="section-content">
        ' . $request->input('development') . '
    </div>
</div>';

        ConfigOverview::setValue('functions', $functionsContent);

        return redirect()->route('overview.functions')->with('success', 'Nội dung đã được cập nhật thành công!');
    }

    // Update History
    public function updateHistory(Request $request): RedirectResponse
    {
        $request->validate([
            'timeline' => 'required|array|min:1',
            'timeline.*.title' => 'required|string|max:255',
            'timeline.*.content' => 'required|string',
            'party_content' => 'required|string',
        ]);

        // Build timeline HTML - tự động wrap nội dung vào thẻ <p>
        $timelineHtml = '<div class="timeline">' . PHP_EOL;
        foreach ($request->input('timeline') as $item) {
            $timelineHtml .= '<div class="timeline-item">' . PHP_EOL;
            $timelineHtml .= '<div class="timeline-year">' . htmlspecialchars($item['title']) . '</div>' . PHP_EOL;
            $timelineHtml .= '<div class="timeline-content">' . PHP_EOL;

            // Tự động format nội dung: tách theo dòng và wrap vào thẻ <p>
            $contentLines = preg_split('/\r\n|\r|\n/', $item['content']);
            foreach ($contentLines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    $timelineHtml .= '<p>' . nl2br(htmlspecialchars($line)) . '</p>' . PHP_EOL;
                }
            }

            $timelineHtml .= '</div>' . PHP_EOL;
            $timelineHtml .= '</div>' . PHP_EOL;
            $timelineHtml .= PHP_EOL;
        }
        $timelineHtml .= '</div>';

        // Combine with party content
        $fullContent = $timelineHtml . PHP_EOL . PHP_EOL . $request->input('party_content');

        ConfigOverview::setValue('history', $fullContent);

        return redirect()->route('overview.history')->with('success', 'Nội dung đã được cập nhật thành công!');
    }
}