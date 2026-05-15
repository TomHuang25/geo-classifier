<?php
/**
 * GEO 来源定位分类 - 核心处理器
 * 负责数据导入、流量来源分类、地理定位、数据分析
 */

class GeoProcessor
{
    private array $records = [];
    private array $summary = [];
    private ?PDO $db = null;

    // 搜索引擎域名映射
    private static array $searchEngines = [
        'google' => ['google.com', 'google.co.jp', 'google.co.uk', 'google.de', 'google.fr', 'google.com.au', 'google.ca', 'google.com.br', 'google.co.in', 'google.com.sg', 'google.co.kr'],
        'baidu' => ['baidu.com'],
        'bing' => ['bing.com'],
        'yahoo' => ['yahoo.com', 'search.yahoo.com'],
        'yandex' => ['yandex.ru', 'yandex.com'],
        'duckduckgo' => ['duckduckgo.com'],
        'sogou' => ['sogou.com'],
        '360搜索' => ['so.com'],
        'naver' => ['naver.com'],
    ];

    // 社交媒体域名映射
    private static array $socialPlatforms = [
        'Facebook' => ['facebook.com', 'fb.com', 'm.facebook.com'],
        'LinkedIn' => ['linkedin.com', 'lnkd.in'],
        'Twitter/X' => ['twitter.com', 'x.com', 't.co'],
        'Instagram' => ['instagram.com'],
        'YouTube' => ['youtube.com', 'youtu.be'],
        'TikTok' => ['tiktok.com'],
        '微信' => ['weixin.qq.com', 'mp.weixin.qq.com'],
        '微博' => ['weibo.com', 'sina.weibo.com'],
        'Pinterest' => ['pinterest.com'],
        'Reddit' => ['reddit.com'],
        'Quora' => ['quora.com'],
        'VK' => ['vk.com'],
    ];

    // 付费广告来源识别
    private static array $paidSources = [
        'Google Ads' => ['google', 'google_ads', 'adwords'],
        'Bing Ads' => ['bing', 'bing_ads'],
        'Facebook Ads' => ['facebook', 'fb', 'facebook_ads'],
        'LinkedIn Ads' => ['linkedin', 'linkedin_ads'],
        'Twitter Ads' => ['twitter', 'twitter_ads'],
        '百度推广' => ['baidu', 'baidu_ppc'],
        '360推广' => ['360'],
        '头条广告' => ['toutiao', 'bytedance'],
    ];

    // 邮件来源关键词
    private static array $emailKeywords = ['newsletter', 'edm', 'email', 'mail', 'mailer', 'drip', 'campaign_monitor', 'mailchimp', 'sendgrid', 'hubspot'];

    // B2B 平台域名
    private static array $b2bPlatforms = [
        'Alibaba' => ['alibaba.com', 'aliexpress.com'],
        'Made-in-China' => ['made-in-china.com'],
        'GlobalSources' => ['globalsources.com'],
        'DHgate' => ['dhgate.com'],
        'TradeKey' => ['tradekey.com'],
        'ThomasNet' => ['thomasnet.com'],
        'Kompass' => ['kompass.com'],
        'EC21' => ['ec21.com'],
    ];

    // 国家代码到中文名映射
    private static array $countryNames = [
        'CN' => '中国', 'US' => '美国', 'JP' => '日本', 'KR' => '韩国',
        'GB' => '英国', 'DE' => '德国', 'FR' => '法国', 'RU' => '俄罗斯',
        'BR' => '巴西', 'IN' => '印度', 'AU' => '澳大利亚', 'CA' => '加拿大',
        'SG' => '新加坡', 'TH' => '泰国', 'VN' => '越南', 'MY' => '马来西亚',
        'ID' => '印度尼西亚', 'PH' => '菲律宾', 'TW' => '中国台湾', 'HK' => '中国香港',
        'IT' => '意大利', 'ES' => '西班牙', 'NL' => '荷兰', 'SE' => '瑞典',
        'MX' => '墨西哥', 'AR' => '阿根廷', 'CO' => '哥伦比亚', 'CL' => '智利',
        'ZA' => '南非', 'NG' => '尼日利亚', 'EG' => '埃及', 'TR' => '土耳其',
        'SA' => '沙特阿拉伯', 'AE' => '阿联酋', 'IL' => '以色列', 'PL' => '波兰',
    ];

    // 地区分类映射
    private static array $regionMap = [
        'CN' => '亚洲', 'JP' => '亚洲', 'KR' => '亚洲', 'IN' => '亚洲',
        'SG' => '亚洲', 'TH' => '亚洲', 'VN' => '亚洲', 'MY' => '亚洲',
        'ID' => '亚洲', 'PH' => '亚洲', 'TW' => '亚洲', 'HK' => '亚洲',
        'US' => '北美洲', 'CA' => '北美洲', 'MX' => '北美洲',
        'GB' => '欧洲', 'DE' => '欧洲', 'FR' => '欧洲', 'RU' => '欧洲',
        'IT' => '欧洲', 'ES' => '欧洲', 'NL' => '欧洲', 'SE' => '欧洲', 'PL' => '欧洲',
        'BR' => '南美洲', 'AR' => '南美洲', 'CO' => '南美洲', 'CL' => '南美洲',
        'AU' => '大洋洲',
        'ZA' => '非洲', 'NG' => '非洲', 'EG' => '非洲',
        'TR' => '中东', 'SA' => '中东', 'AE' => '中东', 'IL' => '中东',
    ];

    /**
     * 初始化 SQLite 数据库
     */
    private function initDB(): void
    {
        $dbPath = __DIR__ . '/data/geo_cache.db';
        $this->db = new PDO("sqlite:{$dbPath}");
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $this->db->exec("
            CREATE TABLE IF NOT EXISTS ip_cache (
                ip TEXT PRIMARY KEY,
                country TEXT,
                region TEXT,
                city,
                country_code TEXT,
                last_updated INTEGER
            )
        ");
    }

    /**
     * 从 CSV 文件导入数据
     */
    public function importCSV(string $filename): int
    {
        if (!file_exists($filename)) {
            throw new RuntimeException("文件不存在: {$filename}");
        }

        $fp = fopen($filename, 'r');
        if (!$fp) {
            throw new RuntimeException("无法打开文件: {$filename}");
        }

        // 读取并跳过 BOM
        $bom = fread($fp, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($fp);
        }

        // 读取表头
        $headers = fgetcsv($fp);
        if (!$headers) {
            throw new RuntimeException("CSV 文件为空或格式错误");
        }

        // 标准化列名映射
        $columnMap = $this->detectColumns($headers);
        $this->records = [];

        $rowCount = 0;
        while (($row = fgetcsv($fp)) !== false) {
            if (count($row) < count($headers)) {
                $row = array_pad($row, count($headers), '');
            }

            $record = [];
            foreach ($columnMap as $field => $index) {
                $record[$field] = isset($row[$index]) ? trim($row[$index]) : '';
            }

            // 跳过空行
            if (empty($record['ip']) && empty($record['timestamp'])) {
                continue;
            }

            // 自动检测流量来源（如果未预分类）
            if (empty($record['source_type'])) {
                $record = $this->classifySource($record);
            }

            // 自动检测地理信息（如果未预分类）
            if (empty($record['country'])) {
                $record = $this->detectGeo($record);
            }

            // 检测设备类型
            if (empty($record['device_type'])) {
                $record['device_type'] = $this->detectDevice($record['user_agent'] ?? '');
            }

            $this->records[] = $record;
            $rowCount++;
        }

        fclose($fp);

        // 计算摘要统计
        $this->computeSummary();

        return $rowCount;
    }

    /**
     * 自动检测 CSV 列映射
     */
    private function detectColumns(array $headers): array
    {
        $map = [];
        $fieldPatterns = [
            'ip' => ['ip', 'ip地址', 'ip_address', 'ipaddress', 'client_ip', 'remote_ip'],
            'timestamp' => ['timestamp', '时间', '访问时间', 'date', 'datetime', 'time', 'created_at', 'visit_time', '访问日期'],
            'landing_page' => ['landing_page', '落地页', 'page', 'url', 'landing', 'landingpage', '页面'],
            'referrer' => ['referrer', '来源url', '来源', 'ref', 'referer', 'source_url', '来源页面'],
            'utm_source' => ['utm_source', 'utmsource', 'source'],
            'utm_medium' => ['utm_medium', 'utmmedium', 'medium'],
            'utm_campaign' => ['utm_campaign', 'utmcampaign', 'campaign'],
            'user_agent' => ['user_agent', 'useragent', 'ua', '浏览器'],
            'country' => ['country', '国家', 'country_name', 'geo_country', '国家名称'],
            'region' => ['region', '地区', 'state', 'province', 'geo_region', '省份'],
            'city' => ['city', '城市', 'geo_city', '城市名称'],
            'device_type' => ['device_type', 'device', '设备', '设备类型'],
            'source_type' => ['source_type', '流量来源', 'source', 'channel', '来源类型'],
        ];

        foreach ($headers as $index => $header) {
            $normalized = mb_strtolower(trim($header));
            foreach ($fieldPatterns as $field => $patterns) {
                if (in_array($normalized, $patterns)) {
                    $map[$field] = $index;
                    break;
                }
            }
        }

        // 默认映射（按位置）
        $defaults = ['ip', 'timestamp', 'landing_page', 'referrer', 'utm_source', 'utm_medium', 'utm_campaign', 'user_agent', 'country', 'region', 'city', 'device_type'];
        foreach ($defaults as $i => $field) {
            if (!isset($map[$field]) && isset($headers[$i])) {
                $map[$field] = $i;
            }
        }

        return $map;
    }

    /**
     * 分类流量来源
     */
    private function classifySource(array $record): array
    {
        $referrer = strtolower($record['referrer'] ?? '');
        $utmSource = strtolower($record['utm_source'] ?? '');
        $utmMedium = strtolower($record['utm_medium'] ?? '');

        // 1. 检查 UTM 参数中的付费广告标识
        if ($utmMedium === 'cpc' || $utmMedium === 'ppc' || $utmMedium === 'paid') {
            foreach (self::$paidSources as $name => $keywords) {
                foreach ($keywords as $keyword) {
                    if (str_contains($utmSource, $keyword)) {
                        $record['source_type'] = '付费广告';
                        $record['source_detail'] = $name;
                        $record['channel_group'] = $this->getChannelGroup('paid');
                        return $record;
                    }
                }
            }
            $record['source_type'] = '付费广告';
            $record['source_detail'] = $utmSource ?: '未知广告';
            $record['channel_group'] = $this->getChannelGroup('paid');
            return $record;
        }

        // 2. 检查邮件营销
        if ($utmMedium === 'email' || $this->containsAny($utmSource, self::$emailKeywords)) {
            $record['source_type'] = '邮件营销';
            $record['source_detail'] = $utmSource ?: 'EDM';
            $record['channel_group'] = $this->getChannelGroup('email');
            return $record;
        }

        // 3. 检查社交媒体
        if ($utmMedium === 'social' || $this->containsAny($utmSource, array_keys(self::$socialPlatforms))) {
            foreach (self::$socialPlatforms as $platform => $domains) {
                if ($this->containsAny($utmSource, [$platform])) {
                    $record['source_type'] = '社交媒体';
                    $record['source_detail'] = $platform;
                    $record['channel_group'] = $this->getChannelGroup('social');
                    return $record;
                }
            }
            $record['source_type'] = '社交媒体';
            $record['source_detail'] = $utmSource ?: '未知社交';
            $record['channel_group'] = $this->getChannelGroup('social');
            return $record;
        }

        // 4. 检查 Referrer 中的社交媒体
        if (!empty($referrer)) {
            foreach (self::$socialPlatforms as $platform => $domains) {
                foreach ($domains as $domain) {
                    if (str_contains($referrer, $domain)) {
                        $record['source_type'] = '社交媒体';
                        $record['source_detail'] = $platform;
                        $record['channel_group'] = $this->getChannelGroup('social');
                        return $record;
                    }
                }
            }
        }

        // 5. 检查 Referrer 中的搜索引擎
        if (!empty($referrer)) {
            foreach (self::$searchEngines as $engine => $domains) {
                foreach ($domains as $domain) {
                    if (str_contains($referrer, $domain)) {
                        $record['source_type'] = '自然搜索';
                        $record['source_detail'] = $engine;
                        $record['channel_group'] = $this->getChannelGroup('organic');
                        // 提取搜索关键词
                        $record['search_keyword'] = $this->extractSearchKeyword($referrer);
                        return $record;
                    }
                }
            }
        }

        // 6. 检查 Referrer 中的 B2B 平台
        if (!empty($referrer)) {
            foreach (self::$b2bPlatforms as $platform => $domains) {
                foreach ($domains as $domain) {
                    if (str_contains($referrer, $domain)) {
                        $record['source_type'] = 'B2B平台';
                        $record['source_detail'] = $platform;
                        $record['channel_group'] = $this->getChannelGroup('b2b');
                        return $record;
                    }
                }
            }
        }

        // 7. 检查是否为推荐流量（有 referrer 但不属于以上类别）
        if (!empty($referrer)) {
            $domain = $this->extractDomain($referrer);
            $record['source_type'] = '推荐流量';
            $record['source_detail'] = $domain;
            $record['channel_group'] = $this->getChannelGroup('referral');
            return $record;
        }

        // 8. 默认为直接访问
        $record['source_type'] = '直接访问';
        $record['source_detail'] = '直接输入';
        $record['channel_group'] = $this->getChannelGroup('direct');
        return $record;
    }

    /**
     * 地理位置检测
     */
    private function detectGeo(array $record): array
    {
        $ip = $record['ip'] ?? '';
        if (empty($ip)) {
            return $record + ['country' => '未知', 'region' => '未知', 'city' => '未知', 'country_code' => '', 'continent' => '未知'];
        }

        // 首先检查 SQLite 缓存
        if ($this->db === null) {
            $this->initDB();
        }

        $stmt = $this->db->prepare("SELECT * FROM ip_cache WHERE ip = ?");
        $stmt->execute([$ip]);
        $cached = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($cached && (time() - $cached['last_updated']) < 86400 * 30) {
            $record['country'] = $cached['country'];
            $record['region'] = $cached['region'];
            $record['city'] = $cached['city'];
            $record['country_code'] = $cached['country_code'];
            $record['continent'] = self::$regionMap[$cached['country_code']] ?? '未知';
            return $record;
        }

        // 调用 ip-api.com 进行地理定位（免费API，限 45次/分钟）
        $geoData = $this->queryIpApi($ip);

        if ($geoData && isset($geoData['country'])) {
            $record['country'] = $geoData['country'];
            $record['region'] = $geoData['regionName'] ?? '';
            $record['city'] = $geoData['city'] ?? '';
            $record['country_code'] = $geoData['countryCode'] ?? '';
            $record['continent'] = self::$regionMap[$geoData['countryCode']] ?? '未知';

            // 写入缓存
            $stmt = $this->db->prepare("
                INSERT OR REPLACE INTO ip_cache (ip, country, region, city, country_code, last_updated)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$ip, $record['country'], $record['region'], $record['city'], $record['country_code'], time()]);
        } else {
            $record['country'] = '未知';
            $record['region'] = '未知';
            $record['city'] = '未知';
            $record['country_code'] = '';
            $record['continent'] = '未知';
        }

        return $record;
    }

    /**
     * 查询 ip-api.com 地理位置
     */
    private function queryIpApi(string $ip): ?array
    {
        // 跳过私有/保留IP
        if ($this->isPrivateIp($ip)) {
            return null;
        }

        $url = "http://ip-api.com/json/{$ip}?fields=status,country,countryCode,regionName,city,continent";

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 3,
            CURLOPT_CONNECTTIMEOUT => 2,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            if ($data && ($data['status'] ?? '') === 'success') {
                return $data;
            }
        }

        return null;
    }

    /**
     * 判断是否为私有 IP
     */
    private function isPrivateIp(string $ip): bool
    {
        return !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    }

    /**
     * 检测设备类型
     */
    private function detectDevice(string $userAgent): string
    {
        $ua = strtolower($userAgent);

        if (empty($ua)) {
            return 'unknown';
        }

        // 平板检测
        if (preg_match('/(ipad|tablet|kindle|silk|playbook)/i', $ua)) {
            return 'tablet';
        }

        // 移动设备检测
        if (preg_match('/(mobile|iphone|ipod|android.*mobile|windows phone|blackberry|opera mini|opera mobi)/i', $ua)) {
            return 'mobile';
        }

        return 'desktop';
    }

    /**
     * 提取搜索关键词
     */
    private function extractSearchKeyword(string $referrer): string
    {
        $params = ['q', 'wd', 'query', 'search', 'keyword', 'kw'];
        $parsed = parse_url($referrer, PHP_URL_QUERY);
        if (!$parsed) return '';

        parse_str($parsed, $queryParams);
        foreach ($params as $param) {
            if (!empty($queryParams[$param])) {
                return urldecode($queryParams[$param]);
            }
        }
        return '';
    }

    /**
     * 从 URL 提取域名
     */
    private function extractDomain(string $url): string
    {
        $host = parse_url($url, PHP_URL_HOST);
        return $host ?: $url;
    }

    /**
     * 获取渠道分组名称
     */
    private function getChannelGroup(string $type): string
    {
        return match ($type) {
            'organic' => '自然搜索',
            'paid' => '付费广告',
            'social' => '社交媒体',
            'email' => '邮件营销',
            'referral' => '推荐流量',
            'direct' => '直接访问',
            'b2b' => 'B2B平台',
            default => '其他',
        };
    }

    /**
     * 检查字符串是否包含任一关键词
     */
    private function containsAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, strtolower($needle))) {
                return true;
            }
        }
        return false;
    }

    /**
     * 计算汇总统计
     */
    private function computeSummary(): void
    {
        $this->summary = [
            'total_visits' => count($this->records),
            'unique_ips' => count(array_unique(array_column($this->records, 'ip'))),
            'countries' => array_count_values(array_column($this->records, 'country')),
            'continents' => array_count_values(array_column($this->records, 'continent')),
            'source_types' => array_count_values(array_column($this->records, 'source_type')),
            'source_details' => array_count_values(array_column($this->records, 'source_detail')),
            'devices' => array_count_values(array_column($this->records, 'device_type')),
            'landing_pages' => $this->computeLandingPageStats(),
            'daily_trend' => $this->computeDailyTrend(),
            'hourly_trend' => $this->computeHourlyTrend(),
            'source_by_country' => $this->computeSourceByCountry(),
        ];
    }

    /**
     * 计算落地页统计
     */
    private function computeLandingPageStats(): array
    {
        $stats = [];
        foreach ($this->records as $record) {
            $page = $record['landing_page'] ?? '/';
            if (!isset($stats[$page])) {
                $stats[$page] = ['visits' => 0, 'unique_ips' => []];
            }
            $stats[$page]['visits']++;
            $stats[$page]['unique_ips'][$record['ip']] = true;
        }

        // 转换唯一IP计数
        foreach ($stats as &$stat) {
            $stat['unique_ips'] = count($stat['unique_ips']);
        }
        unset($stat);

        // 按访问量排序
        uasort($stats, fn($a, $b) => $b['visits'] <=> $a['visits']);
        return $stats;
    }

    /**
     * 计算每日趋势
     */
    private function computeDailyTrend(): array
    {
        $trend = [];
        foreach ($this->records as $record) {
            $date = substr($record['timestamp'] ?? '', 0, 10);
            if (!isset($trend[$date])) {
                $trend[$date] = ['visits' => 0, 'unique_ips' => []];
            }
            $trend[$date]['visits']++;
            $trend[$date]['unique_ips'][$record['ip']] = true;
        }

        foreach ($trend as &$stat) {
            $stat['unique_ips'] = count($stat['unique_ips']);
        }
        unset($stat);

        ksort($trend);
        return $trend;
    }

    /**
     * 计算小时趋势
     */
    private function computeHourlyTrend(): array
    {
        $trend = array_fill(0, 24, 0);
        foreach ($this->records as $record) {
            if (!empty($record['timestamp'])) {
                $hour = (int)date('G', strtotime($record['timestamp']));
                $trend[$hour]++;
            }
        }
        return $trend;
    }

    /**
     * 计算按国家分的来源分布
     */
    private function computeSourceByCountry(): array
    {
        $result = [];
        foreach ($this->records as $record) {
            $country = $record['country'] ?? '未知';
            $source = $record['source_type'] ?? '未知';
            if (!isset($result[$country])) {
                $result[$country] = [];
            }
            if (!isset($result[$country][$source])) {
                $result[$country][$source] = 0;
            }
            $result[$country][$source]++;
        }
        return $result;
    }

    /**
     * 获取处理后的记录
     */
    public function getRecords(): array
    {
        return $this->records;
    }

    /**
     * 获取摘要统计
     */
    public function getSummary(): array
    {
        return $this->summary;
    }

    /**
     * 按条件过滤记录
     */
    public function filter(string $country = '', string $sourceType = '', string $dateFrom = '', string $dateTo = ''): array
    {
        return array_filter($this->records, function ($record) use ($country, $sourceType, $dateFrom, $dateTo) {
            if ($country && ($record['country'] ?? '') !== $country) return false;
            if ($sourceType && ($record['source_type'] ?? '') !== $sourceType) return false;
            if ($dateFrom && ($record['timestamp'] ?? '') < $dateFrom) return false;
            if ($dateTo && ($record['timestamp'] ?? '') > $dateTo . ' 23:59:59') return false;
            return true;
        });
    }

    /**
     * 导出结果为 CSV
     */
    public function exportCSV(string $filename, array $records = []): string
    {
        $records = $records ?: $this->records;
        $fp = fopen($filename, 'w');
        fwrite($fp, "\xEF\xBB\xBF");

        fputcsv($fp, ['IP地址', '访问时间', '落地页', '来源URL', '流量来源', '来源详情', '渠道分组', '国家', '地区', '城市', '大洲', '设备类型', '搜索关键词']);

        foreach ($records as $record) {
            fputcsv($fp, [
                $record['ip'] ?? '',
                $record['timestamp'] ?? '',
                $record['landing_page'] ?? '',
                $record['referrer'] ?? '',
                $record['source_type'] ?? '',
                $record['source_detail'] ?? '',
                $record['channel_group'] ?? '',
                $record['country'] ?? '',
                $record['region'] ?? '',
                $record['city'] ?? '',
                $record['continent'] ?? '',
                $record['device_type'] ?? '',
                $record['search_keyword'] ?? '',
            ]);
        }

        fclose($fp);
        return $filename;
    }
}
