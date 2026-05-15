<?php
/**
 * GEO 来源定位分类 - 报告生成器
 * 生成交互式 HTML 仪表盘报告
 */

class GeoReportGenerator
{
    private array $records;
    private array $summary;
    private string $title;

    public function __construct(array $records, array $summary, string $title = 'GEO 来源定位分类报告')
    {
        $this->records = $records;
        $this->summary = $summary;
        $this->title = $title;
    }

    /**
     * 生成完整 HTML 报告
     */
    public function generateHTML(): string
    {
        ob_start();
        $records = $this->records;
        $summary = $this->summary;
        $title = $this->title;
        $generatedAt = date('Y-m-d H:i:s');
        include __DIR__ . '/report-template.php';
        return ob_get_clean();
    }

    /**
     * 保存报告到文件
     */
    public function saveToFile(string $filename): string
    {
        $html = $this->generateHTML();
        file_put_contents($filename, $html);
        return $filename;
    }

    /**
     * 计算百分比
     */
    public static function percentage(int $value, int $total): string
    {
        if ($total === 0) return '0%';
        return round($value / $total * 100, 1) . '%';
    }

    /**
     * 格式化数字
     */
    public static function formatNumber(int $number): string
    {
        return number_format($number, 0, '.', ',');
    }

    /**
     * 获取排名前 N 的数据
     */
    public static function topN(array $data, int $n = 10): array
    {
        arsort($data);
        return array_slice($data, 0, $n, true);
    }

    /**
     * 获取排序后的记录（用于表格展示）
     */
    public static function paginate(array $records, int $page = 1, int $perPage = 20): array
    {
        $total = count($records);
        $totalPages = max(1, ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        return [
            'data' => array_slice($records, $offset, $perPage),
            'page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
        ];
    }
}
