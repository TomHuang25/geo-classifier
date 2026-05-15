<?php
/**
 * GEO 来源定位分类 - 示例数据生成器
 * 生成模拟访客日志数据用于测试
 */

// 预定义的访客数据（按国家分组，包含真实IP范围）
$visitorPools = [
    // 中国大陆
    ['ip' => '114.114.114.88', 'country' => '中国', 'region' => '华东', 'city' => '上海', 'weight' => 30],
    ['ip' => '223.5.5.100', 'country' => '中国', 'region' => '华东', 'city' => '杭州', 'weight' => 15],
    ['ip' => '119.29.29.55', 'country' => '中国', 'region' => '华南', 'city' => '深圳', 'weight' => 12],
    ['ip' => '180.76.76.30', 'country' => '中国', 'region' => '华北', 'city' => '北京', 'weight' => 10],
    ['ip' => '61.135.169.125', 'country' => '中国', 'region' => '华北', 'city' => '北京', 'weight' => 8],
    ['ip' => '101.226.89.75', 'country' => '中国', 'region' => '华东', 'city' => '上海', 'weight' => 5],
    // 美国
    ['ip' => '8.8.8.8', 'country' => '美国', 'region' => '加利福尼亚', 'city' => '山景城', 'weight' => 8],
    ['ip' => '104.16.132.229', 'country' => '美国', 'region' => '加利福尼亚', 'city' => '旧金山', 'weight' => 5],
    ['ip' => '151.101.1.140', 'country' => '美国', 'region' => '纽约', 'city' => '纽约', 'weight' => 4],
    ['ip' => '13.107.42.14', 'country' => '美国', 'region' => '华盛顿', 'city' => '雷德蒙德', 'weight' => 3],
    // 日本
    ['ip' => '210.148.110.1', 'country' => '日本', 'region' => '东京', 'city' => '东京', 'weight' => 6],
    ['ip' => '202.214.194.138', 'country' => '日本', 'region' => '大阪', 'city' => '大阪', 'weight' => 3],
    // 韩国
    ['ip' => '175.125.200.250', 'country' => '韩国', 'region' => '首尔', 'city' => '首尔', 'weight' => 5],
    ['ip' => '121.254.168.20', 'country' => '韩国', 'region' => '首尔', 'city' => '首尔', 'weight' => 3],
    // 英国
    ['ip' => '51.140.80.1', 'country' => '英国', 'region' => '英格兰', 'city' => '伦敦', 'weight' => 4],
    ['ip' => '185.199.108.153', 'country' => '英国', 'region' => '英格兰', 'city' => '伦敦', 'weight' => 2],
    // 德国
    ['ip' => '85.214.132.117', 'country' => '德国', 'region' => '柏林', 'city' => '柏林', 'weight' => 3],
    ['ip' => '46.101.120.100', 'country' => '德国', 'region' => '黑森', 'city' => '法兰克福', 'weight' => 2],
    // 俄罗斯
    ['ip' => '93.158.134.11', 'country' => '俄罗斯', 'region' => '莫斯科', 'city' => '莫斯科', 'weight' => 4],
    ['ip' => '178.248.233.20', 'country' => '俄罗斯', 'region' => '圣彼得堡', 'city' => '圣彼得堡', 'weight' => 2],
    // 巴西
    ['ip' => '200.225.192.1', 'country' => '巴西', 'region' => '圣保罗', 'city' => '圣保罗', 'weight' => 3],
    ['ip' => '177.71.244.100', 'country' => '巴西', 'region' => '里约热内卢', 'city' => '里约热内卢', 'weight' => 2],
    // 印度
    ['ip' => '103.21.124.1', 'country' => '印度', 'region' => '马哈拉施特拉', 'city' => '孟买', 'weight' => 5],
    ['ip' => '49.207.46.50', 'country' => '印度', 'region' => '卡纳塔克', 'city' => '班加罗尔', 'weight' => 3],
    // 澳大利亚
    ['ip' => '101.167.168.1', 'country' => '澳大利亚', 'region' => '新南威尔士', 'city' => '悉尼', 'weight' => 3],
    // 法国
    ['ip' => '51.15.172.1', 'country' => '法国', 'region' => '法兰西岛', 'city' => '巴黎', 'weight' => 2],
    // 加拿大
    ['ip' => '99.224.0.1', 'country' => '加拿大', 'region' => '安大略', 'city' => '多伦多', 'weight' => 2],
    // 新加坡
    ['ip' => '13.228.0.1', 'country' => '新加坡', 'region' => '新加坡', 'city' => '新加坡', 'weight' => 3],
    // 泰国
    ['ip' => '49.228.100.1', 'country' => '泰国', 'region' => '曼谷', 'city' => '曼谷', 'weight' => 2],
];

// 流量来源模板
$sourceTemplates = [
    // 自然搜索 - Google
    ['referrer' => 'https://www.google.com/search?q=led+light+supplier', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 15],
    ['referrer' => 'https://www.google.com/search?q=industrial+equipment+manufacturer', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 10],
    ['referrer' => 'https://www.google.com/search?q=wholesale+electronics+china', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 8],
    ['referrer' => 'https://www.google.co.jp/search?q=中国+製造業', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 5],
    // 自然搜索 - 百度
    ['referrer' => 'https://www.baidu.com/s?wd=LED灯具厂家', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 12],
    ['referrer' => 'https://www.baidu.com/s?wd=工业设备供应商', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 8],
    // 付费广告
    ['referrer' => 'https://www.google.com/', 'utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'brand_2025', 'weight' => 10],
    ['referrer' => 'https://www.google.com/', 'utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'product_launch', 'weight' => 6],
    ['referrer' => 'https://www.bing.com/', 'utm_source' => 'bing', 'utm_medium' => 'cpc', 'utm_campaign' => 'us_market', 'weight' => 4],
    // 社交媒体
    ['referrer' => 'https://www.facebook.com/', 'utm_source' => 'facebook', 'utm_medium' => 'social', 'utm_campaign' => 'spring_promo', 'weight' => 6],
    ['referrer' => 'https://www.linkedin.com/feed/', 'utm_source' => 'linkedin', 'utm_medium' => 'social', 'utm_campaign' => 'b2b_outreach', 'weight' => 5],
    ['referrer' => 'https://twitter.com/home', 'utm_source' => 'twitter', 'utm_medium' => 'social', 'utm_campaign' => 'brand_awareness', 'weight' => 3],
    ['referrer' => 'https://www.instagram.com/', 'utm_source' => 'instagram', 'utm_medium' => 'social', 'utm_campaign' => 'product_showcase', 'weight' => 4],
    ['referrer' => 'https://www.youtube.com/', 'utm_source' => 'youtube', 'utm_medium' => 'social', 'utm_campaign' => 'video_tour', 'weight' => 3],
    // 邮件营销
    ['referrer' => '', 'utm_source' => 'newsletter', 'utm_medium' => 'email', 'utm_campaign' => 'monthly_digest', 'weight' => 5],
    ['referrer' => '', 'utm_source' => 'edm', 'utm_medium' => 'email', 'utm_campaign' => 'new_product', 'weight' => 4],
    // B2B平台
    ['referrer' => 'https://www.alibaba.com/product-detail/led-light.html', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 8],
    ['referrer' => 'https://www.made-in-china.com/product/industrial-equipment.html', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 5],
    ['referrer' => 'https://www.globalsources.com/product/led.html', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 4],
    // 直接访问
    ['referrer' => '', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 20],
    // 推荐流量
    ['referrer' => 'https://www.industry-blog.com/review/top-led-suppliers', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 3],
    ['referrer' => 'https://www.trade-forum.com/discussion/equipment', 'utm_source' => '', 'utm_medium' => '', 'utm_campaign' => '', 'weight' => 2],
];

// 落地页模板
$landingPages = [
    ['url' => '/', 'weight' => 15],
    ['url' => '/products/led-lighting', 'weight' => 12],
    ['url' => '/products/industrial-equipment', 'weight' => 10],
    ['url' => '/products/electronic-components', 'weight' => 8],
    ['url' => '/about-us', 'weight' => 6],
    ['url' => '/contact', 'weight' => 10],
    ['url' => '/solutions/automotive', 'weight' => 5],
    ['url' => '/solutions/medical', 'weight' => 4],
    ['url' => '/blog/led-technology-trends', 'weight' => 3],
    ['url' => '/blog/quality-certification', 'weight' => 2],
    ['url' => '/case-studies', 'weight' => 4],
    ['url' => '/pricing', 'weight' => 6],
];

// 设备类型
$devices = [
    ['type' => 'desktop', 'ua' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36', 'weight' => 45],
    ['type' => 'mobile', 'ua' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1', 'weight' => 35],
    ['type' => 'mobile', 'ua' => 'Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Mobile Safari/537.36', 'weight' => 15],
    ['type' => 'tablet', 'ua' => 'Mozilla/5.0 (iPad; CPU OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1', 'weight' => 5],
];

// 根据权重随机选择
function weightedRandom(array $items): array {
    $totalWeight = array_sum(array_column($items, 'weight'));
    $random = mt_rand(1, $totalWeight);
    $cumulative = 0;
    foreach ($items as $item) {
        $cumulative += $item['weight'];
        if ($random <= $cumulative) {
            return $item;
        }
    }
    return end($items);
}

// 生成指定数量的访客记录
function generateVisitors(int $count, string $startDate, string $endDate): array {
    global $visitorPools, $sourceTemplates, $landingPages, $devices;

    $start = strtotime($startDate);
    $end = strtotime($endDate);
    $dateRange = $end - $start;

    $records = [];
    for ($i = 0; $i < $count; $i++) {
        $visitor = weightedRandom($visitorPools);
        $source = weightedRandom($sourceTemplates);
        $page = weightedRandom($landingPages);
        $device = weightedRandom($devices);

        // 生成随机时间戳（工作时间权重更高）
        $timestamp = $start + mt_rand(0, $dateRange);
        $hour = (int)date('G', $timestamp);
        // 调整为工作时间更集中（UTC+8 为工作时间）
        if ($hour >= 1 && $hour <= 8) { // UTC 1-8 = 北京时间 9-16
            $timestamp = $start + mt_rand(0, $dateRange);
        }

        $records[] = [
            'ip' => $visitor['ip'],
            'timestamp' => date('Y-m-d H:i:s', $timestamp),
            'landing_page' => $page['url'],
            'referrer' => $source['referrer'],
            'utm_source' => $source['utm_source'],
            'utm_medium' => $source['utm_medium'],
            'utm_campaign' => $source['utm_campaign'],
            'user_agent' => $device['ua'],
            'country' => $visitor['country'],
            'region' => $visitor['region'],
            'city' => $visitor['city'],
            'device_type' => $device['type'],
        ];
    }

    // 按时间排序
    usort($records, fn($a, $b) => strcmp($a['timestamp'], $b['timestamp']));
    return $records;
}

// 输出 CSV
function exportToCsv(array $records, string $filename): string {
    $fp = fopen($filename, 'w');
    // 写入 BOM（支持 Excel 打开中文）
    fwrite($fp, "\xEF\xBB\xBF");

    // 写入表头
    fputcsv($fp, ['IP地址', '访问时间', '落地页', '来源URL', 'UTM_Source', 'UTM_Medium', 'UTM_Campaign', 'User_Agent', '国家', '地区', '城市', '设备类型']);

    // 写入数据
    foreach ($records as $record) {
        fputcsv($fp, $record);
    }

    fclose($fp);
    return $filename;
}

// 主执行逻辑
$count = isset($argv[1]) ? (int)$argv[1] : 500;
$startDate = $argv[2] ?? date('Y-m-d', strtotime('-30 days'));
$endDate = $argv[3] ?? date('Y-m-d');

echo "正在生成 {$count} 条示例访客数据...\n";
echo "时间范围: {$startDate} ~ {$endDate}\n";

$records = generateVisitors($count, $startDate, $endDate);

$outputDir = __DIR__ . '/data';
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

$filename = $outputDir . '/sample_visitors.csv';
exportToCsv($records, $filename);

echo "✓ 已生成: {$filename}\n";
echo "  记录数: " . count($records) . "\n";
echo "  文件大小: " . round(filesize($filename) / 1024, 1) . " KB\n";

// 输出统计摘要
$countries = array_count_values(array_column($records, 'country'));
arsort($countries);
echo "\n国家分布:\n";
foreach (array_slice($countries, 0, 5) as $country => $count) {
    echo "  {$country}: {$count} 条\n";
}

$devices = array_count_values(array_column($records, 'device_type'));
echo "\n设备分布:\n";
foreach ($devices as $device => $count) {
    echo "  {$device}: {$count} 条\n";
}
