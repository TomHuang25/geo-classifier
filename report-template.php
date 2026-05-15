<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <script src="https://www.gstatic.com/charts/loader.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f0f2f5; color: #333; line-height: 1.6; }

        .header { background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%); color: white; padding: 24px 32px; }
        .header h1 { font-size: 24px; font-weight: 600; }
        .header .meta { font-size: 13px; opacity: 0.85; margin-top: 4px; }
        .header .back-link { color: white; text-decoration: none; font-size: 14px; opacity: 0.9; }
        .header .back-link:hover { opacity: 1; text-decoration: underline; }

        .container { max-width: 1400px; margin: 0 auto; padding: 20px; }

        /* 筛选栏 */
        .filters { background: white; border-radius: 8px; padding: 16px 20px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .filters label { font-size: 13px; color: #666; font-weight: 500; }
        .filters select, .filters input { padding: 6px 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 13px; background: white; }
        .filters button { padding: 6px 16px; background: #1a73e8; color: white; border: none; border-radius: 4px; font-size: 13px; cursor: pointer; }
        .filters button:hover { background: #1557b0; }
        .filters button.secondary { background: #f5f5f5; color: #333; border: 1px solid #ddd; }
        .filters button.secondary:hover { background: #e8e8e8; }

        /* 统计卡片 */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .stat-card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .stat-card .label { font-size: 13px; color: #666; margin-bottom: 4px; }
        .stat-card .value { font-size: 28px; font-weight: 700; color: #1a73e8; }
        .stat-card .sub { font-size: 12px; color: #999; margin-top: 2px; }

        /* 图表网格 */
        .charts-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px; }
        .chart-card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .chart-card h3 { font-size: 15px; color: #333; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid #f0f0f0; }
        .chart-card.full-width { grid-column: 1 / -1; }

        /* 数据表格 */
        .table-card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .table-card h3 { font-size: 15px; color: #333; margin-bottom: 16px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { background: #f8f9fa; padding: 10px 12px; text-align: left; font-weight: 600; color: #555; border-bottom: 2px solid #e0e0e0; white-space: nowrap; cursor: pointer; }
        th:hover { background: #eef1f5; }
        td { padding: 8px 12px; border-bottom: 1px solid #f0f0f0; }
        tr:hover { background: #f8f9fa; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 500; }
        .badge-green { background: #e8f5e9; color: #2e7d32; }
        .badge-blue { background: #e3f2fd; color: #1565c0; }
        .badge-purple { background: #f3e5f5; color: #7b1fa2; }
        .badge-orange { background: #fff3e0; color: #e65100; }
        .badge-red { background: #ffebee; color: #c62828; }
        .badge-gray { background: #f5f5f5; color: #616161; }
        .badge-teal { background: #e0f2f1; color: #00695c; }

        /* 分页 */
        .pagination { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; padding-top: 12px; border-top: 1px solid #f0f0f0; }
        .pagination .info { font-size: 13px; color: #666; }
        .pagination .pages { display: flex; gap: 4px; }
        .pagination button { padding: 4px 10px; border: 1px solid #ddd; background: white; border-radius: 4px; cursor: pointer; font-size: 13px; }
        .pagination button:hover { background: #f5f5f5; }
        .pagination button.active { background: #1a73e8; color: white; border-color: #1a73e8; }
        .pagination button:disabled { opacity: 0.5; cursor: not-allowed; }

        /* 排名条 */
        .rank-bar { display: flex; align-items: center; gap: 8px; }
        .rank-bar .bar { flex: 1; height: 6px; background: #e0e0e0; border-radius: 3px; overflow: hidden; }
        .rank-bar .bar-fill { height: 100%; background: #1a73e8; border-radius: 3px; transition: width 0.3s; }
        .rank-bar .count { font-size: 13px; color: #333; min-width: 50px; text-align: right; }

        /* 导出按钮 */
        .export-bar { display: flex; justify-content: flex-end; gap: 8px; margin-bottom: 16px; }
        .export-bar button { padding: 8px 16px; border: 1px solid #ddd; background: white; border-radius: 6px; cursor: pointer; font-size: 13px; display: flex; align-items: center; gap: 4px; }
        .export-bar button:hover { background: #f5f5f5; }

        /* 打印样式 */
        @media print {
            .filters, .export-bar, .pagination button { display: none !important; }
            .header { background: #1a73e8 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            body { background: white; }
            .chart-card, .stat-card, .table-card { box-shadow: none; border: 1px solid #eee; }
        }

        @media (max-width: 768px) {
            .charts-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .filters { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <h1><?= htmlspecialchars($title) ?></h1>
                <div class="meta">生成时间: <?= $generatedAt ?> | 记录数: <?= GeoReportGenerator::formatNumber($summary['total_visits']) ?></div>
            </div>
            <a href="index.php" class="back-link">← 返回上传页</a>
        </div>
    </div>

    <div class="container">
        <!-- 筛选栏 -->
        <div class="filters" id="filters">
            <label>国家:</label>
            <select id="filterCountry" onchange="applyFilters()">
                <option value="">全部国家</option>
                <?php
                $countries = $summary['countries'];
                arsort($countries);
                foreach ($countries as $country => $count):
                ?>
                <option value="<?= htmlspecialchars($country) ?>"><?= htmlspecialchars($country) ?> (<?= $count ?>)</option>
                <?php endforeach; ?>
            </select>

            <label>来源类型:</label>
            <select id="filterSource" onchange="applyFilters()">
                <option value="">全部来源</option>
                <?php foreach (array_keys($summary['source_types']) as $source): ?>
                <option value="<?= htmlspecialchars($source) ?>"><?= htmlspecialchars($source) ?></option>
                <?php endforeach; ?>
            </select>

            <label>日期:</label>
            <input type="date" id="filterDateFrom" onchange="applyFilters()">
            <span>~</span>
            <input type="date" id="filterDateTo" onchange="applyFilters()">

            <button onclick="applyFilters()">筛选</button>
            <button class="secondary" onclick="resetFilters()">重置</button>
        </div>

        <!-- 导出按钮 -->
        <div class="export-bar">
            <button onclick="exportTableCSV()">📊 导出当前数据 CSV</button>
            <button onclick="window.print()">🖨️ 打印报告</button>
        </div>

        <!-- 统计卡片 -->
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card">
                <div class="label">总访问量</div>
                <div class="value" id="statTotal"><?= GeoReportGenerator::formatNumber($summary['total_visits']) ?></div>
                <div class="sub">PV</div>
            </div>
            <div class="stat-card">
                <div class="label">独立访客</div>
                <div class="value" id="statUV"><?= GeoReportGenerator::formatNumber($summary['unique_ips']) ?></div>
                <div class="sub">UV</div>
            </div>
            <div class="stat-card">
                <div class="label">覆盖国家</div>
                <div class="value" id="statCountries"><?= count($summary['countries']) ?></div>
                <div class="sub">个</div>
            </div>
            <div class="stat-card">
                <div class="label">流量来源类型</div>
                <div class="value" id="statSources"><?= count($summary['source_types']) ?></div>
                <div class="sub">种</div>
            </div>
            <div class="stat-card">
                <div class="label">落地页数量</div>
                <div class="value" id="statPages"><?= count($summary['landing_pages']) ?></div>
                <div class="sub">个</div>
            </div>
        </div>

        <!-- 图表区域 -->
        <div class="charts-grid">
            <!-- 流量来源分布 -->
            <div class="chart-card">
                <h3>📊 流量来源分布</h3>
                <div id="chartSource" style="height:300px;"></div>
            </div>

            <!-- 国家分布 Top 10 -->
            <div class="chart-card">
                <h3>🌍 访客国家分布 Top 10</h3>
                <div id="chartCountry" style="height:300px;"></div>
            </div>

            <!-- 每日趋势 -->
            <div class="chart-card full-width">
                <h3>📈 每日访问趋势</h3>
                <div id="chartDailyTrend" style="height:300px;"></div>
            </div>

            <!-- 小时分布 -->
            <div class="chart-card">
                <h3>⏰ 24小时访问分布</h3>
                <div id="chartHourly" style="height:300px;"></div>
            </div>

            <!-- 设备分布 -->
            <div class="chart-card">
                <h3>📱 设备类型分布</h3>
                <div id="chartDevice" style="height:300px;"></div>
            </div>

            <!-- 大洲分布 -->
            <div class="chart-card">
                <h3>🌐 大洲分布</h3>
                <div id="chartContinent" style="height:300px;"></div>
            </div>

            <!-- 落地页排名 -->
            <div class="chart-card">
                <h3>📄 热门落地页 Top 10</h3>
                <div id="chartLanding" style="height:300px;"></div>
            </div>
        </div>

        <!-- 来源渠道详细排名 -->
        <div class="table-card">
            <h3>🔍 来源渠道详细排名</h3>
            <table id="sourceRankTable">
                <thead>
                    <tr>
                        <th style="width:40px;">排名</th>
                        <th>来源类型</th>
                        <th>来源详情</th>
                        <th>访问量</th>
                        <th>占比</th>
                        <th style="width:200px;">占比条形图</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sourceRanking = [];
                    foreach ($records as $record) {
                        $key = ($record['source_type'] ?? '未知') . '|' . ($record['source_detail'] ?? '未知');
                        if (!isset($sourceRanking[$key])) {
                            $sourceRanking[$key] = ['type' => $record['source_type'] ?? '未知', 'detail' => $record['source_detail'] ?? '未知', 'count' => 0];
                        }
                        $sourceRanking[$key]['count']++;
                    }
                    usort($sourceRanking, fn($a, $b) => $b['count'] <=> $a['count']);
                    $maxSourceCount = $sourceRanking[0]['count'] ?? 1;

                    $badgeMap = ['自然搜索' => 'green', '付费广告' => 'blue', '社交媒体' => 'purple', '邮件营销' => 'orange', '直接访问' => 'gray', '推荐流量' => 'teal', 'B2B平台' => 'red'];

                    foreach (array_slice($sourceRanking, 0, 20) as $i => $src):
                        $badge = $badgeMap[$src['type']] ?? 'gray';
                        $pct = round($src['count'] / $summary['total_visits'] * 100, 1);
                        $barWidth = round($src['count'] / $maxSourceCount * 100);
                    ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><span class="badge badge-<?= $badge ?>"><?= htmlspecialchars($src['type']) ?></span></td>
                        <td><?= htmlspecialchars($src['detail']) ?></td>
                        <td><?= number_format($src['count']) ?></td>
                        <td><?= $pct ?>%</td>
                        <td>
                            <div class="rank-bar">
                                <div class="bar"><div class="bar-fill" style="width:<?= $barWidth ?>%"></div></div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- 国家来源交叉分析 -->
        <div class="table-card">
            <h3>📊 国家 x 来源交叉分析（Top 10 国家）</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>国家</th>
                            <?php
                            $allSources = array_keys($summary['source_types']);
                            foreach ($allSources as $src): ?>
                            <th><?= htmlspecialchars($src) ?></th>
                            <?php endforeach; ?>
                            <th style="font-weight:700;">合计</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $topCountries = array_keys(GeoReportGenerator::topN($summary['countries'], 10));
                        foreach ($topCountries as $country):
                            $total = 0;
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($country) ?></strong></td>
                            <?php foreach ($allSources as $src):
                                $val = $summary['source_by_country'][$country][$src] ?? 0;
                                $total += $val;
                            ?>
                            <td><?= $val > 0 ? number_format($val) : '-' ?></td>
                            <?php endforeach; ?>
                            <td><strong><?= number_format($total) ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 详细数据表格 -->
        <div class="table-card">
            <h3>📋 详细访客数据 (<span id="recordCount"><?= count($records) ?></span> 条)</h3>
            <div class="table-wrap">
                <table id="dataTable">
                    <thead>
                        <tr>
                            <th onclick="sortTable(0)">IP地址</th>
                            <th onclick="sortTable(1)">访问时间</th>
                            <th onclick="sortTable(2)">落地页</th>
                            <th onclick="sortTable(3)">流量来源</th>
                            <th onclick="sortTable(4)">来源详情</th>
                            <th onclick="sortTable(5)">国家</th>
                            <th onclick="sortTable(6)">地区</th>
                            <th onclick="sortTable(7)">城市</th>
                            <th onclick="sortTable(8)">设备</th>
                        </tr>
                    </thead>
                    <tbody id="dataBody">
                    </tbody>
                </table>
            </div>
            <div class="pagination">
                <div class="info">显示 <span id="pagInfo">1-20 / 0</span></div>
                <div class="pages" id="pagButtons"></div>
            </div>
        </div>
    </div>

    <script>
        // 原始数据
        const allRecords = <?= json_encode($records, JSON_UNESCAPED_UNICODE) ?>;
        let filteredRecords = [...allRecords];
        let currentPage = 1;
        const perPage = 20;
        let sortCol = -1;
        let sortAsc = true;

        // Google Charts
        google.charts.load('current', { packages: ['corechart', 'bar'] });
        google.charts.setOnLoadCallback(drawAllCharts);

        function drawAllCharts() {
            drawSourceChart();
            drawCountryChart();
            drawDailyTrendChart();
            drawHourlyChart();
            drawDeviceChart();
            drawContinentChart();
            drawLandingChart();
            renderTable();
        }

        // 流量来源饼图
        function drawSourceChart() {
            const data = new google.visualization.DataTable();
            data.addColumn('string', '来源');
            data.addColumn('number', '访问量');
            <?php foreach ($summary['source_types'] as $type => $count): ?>
            data.addRow(['<?= addslashes($type) ?>', <?= $count ?>]);
            <?php endforeach; ?>

            const chart = new google.visualization.PieChart(document.getElementById('chartSource'));
            chart.draw(data, {
                pieHole: 0.4,
                colors: ['#1a73e8', '#34a853', '#ea4335', '#fbbc04', '#9334e6', '#ff6d01', '#46bdc6'],
                legend: { position: 'right', textStyle: { fontSize: 12 } },
                chartArea: { left: 20, top: 10, width: '85%', height: '85%' }
            });
        }

        // 国家分布柱状图
        function drawCountryChart() {
            const data = new google.visualization.DataTable();
            data.addColumn('string', '国家');
            data.addColumn('number', '访问量');
            <?php
            $topCountries = GeoReportGenerator::topN($summary['countries'], 10);
            foreach ($topCountries as $country => $count):
            ?>
            data.addRow(['<?= addslashes($country) ?>', <?= $count ?>]);
            <?php endforeach; ?>

            const chart = new google.visualization.BarChart(document.getElementById('chartCountry'));
            chart.draw(data, {
                colors: ['#1a73e8'],
                legend: 'none',
                chartArea: { left: 80, top: 10, width: '75%', height: '80%' },
                hAxis: { textStyle: { fontSize: 11 } },
                vAxis: { textStyle: { fontSize: 12 } }
            });
        }

        // 每日趋势折线图
        function drawDailyTrendChart() {
            const data = new google.visualization.DataTable();
            data.addColumn('string', '日期');
            data.addColumn('number', '访问量');
            data.addColumn('number', '独立访客');
            <?php foreach ($summary['daily_trend'] as $date => $stat): ?>
            data.addRow(['<?= $date ?>', <?= $stat['visits'] ?>, <?= $stat['unique_ips'] ?>]);
            <?php endforeach; ?>

            const chart = new google.visualization.LineChart(document.getElementById('chartDailyTrend'));
            chart.draw(data, {
                colors: ['#1a73e8', '#34a853'],
                legend: { position: 'top', textStyle: { fontSize: 12 } },
                chartArea: { left: 60, top: 30, width: '85%', height: '70%' },
                hAxis: { textStyle: { fontSize: 10 }, slantedText: true, slantedTextAngle: 45 },
                vAxis: { textStyle: { fontSize: 11 }, minValue: 0 },
                pointSize: 4,
                curveType: 'function'
            });
        }

        // 24小时分布
        function drawHourlyChart() {
            const data = new google.visualization.DataTable();
            data.addColumn('string', '小时');
            data.addColumn('number', '访问量');
            <?php foreach ($summary['hourly_trend'] as $hour => $count): ?>
            data.addRow(['<?= sprintf('%02d:00', $hour) ?>', <?= $count ?>]);
            <?php endforeach; ?>

            const chart = new google.visualization.ColumnChart(document.getElementById('chartHourly'));
            chart.draw(data, {
                colors: ['#1a73e8'],
                legend: 'none',
                chartArea: { left: 50, top: 10, width: '88%', height: '80%' },
                hAxis: { textStyle: { fontSize: 9 }, slantedText: true, slantedTextAngle: 45 },
                vAxis: { textStyle: { fontSize: 11 }, minValue: 0 }
            });
        }

        // 设备分布饼图
        function drawDeviceChart() {
            const data = new google.visualization.DataTable();
            data.addColumn('string', '设备');
            data.addColumn('number', '访问量');
            <?php foreach ($summary['devices'] as $device => $count): ?>
            data.addRow(['<?= addslashes($device) ?>', <?= $count ?>]);
            <?php endforeach; ?>

            const chart = new google.visualization.PieChart(document.getElementById('chartDevice'));
            chart.draw(data, {
                colors: ['#1a73e8', '#ea4335', '#34a853', '#fbbc04'],
                legend: { position: 'right', textStyle: { fontSize: 12 } },
                chartArea: { left: 20, top: 10, width: '85%', height: '85%' }
            });
        }

        // 大洲分布
        function drawContinentChart() {
            const data = new google.visualization.DataTable();
            data.addColumn('string', '大洲');
            data.addColumn('number', '访问量');
            <?php foreach ($summary['continents'] as $continent => $count): ?>
            data.addRow(['<?= addslashes($continent) ?>', <?= $count ?>]);
            <?php endforeach; ?>

            const chart = new google.visualization.PieChart(document.getElementById('chartContinent'));
            chart.draw(data, {
                pieHole: 0.4,
                colors: ['#1a73e8', '#34a853', '#ea4335', '#fbbc04', '#9334e6', '#ff6d01', '#46bdc6'],
                legend: { position: 'right', textStyle: { fontSize: 12 } },
                chartArea: { left: 20, top: 10, width: '85%', height: '85%' }
            });
        }

        // 落地页排名
        function drawLandingChart() {
            const data = new google.visualization.DataTable();
            data.addColumn('string', '落地页');
            data.addColumn('number', '访问量');
            <?php
            $topPages = GeoReportGenerator::topN(array_map(fn($p) => $p['visits'], $summary['landing_pages']), 10);
            foreach ($topPages as $page => $count):
            ?>
            data.addRow(['<?= addslashes($page) ?>', <?= $count ?>]);
            <?php endforeach; ?>

            const chart = new google.visualization.BarChart(document.getElementById('chartLanding'));
            chart.draw(data, {
                colors: ['#34a853'],
                legend: 'none',
                chartArea: { left: 150, top: 10, width: '70%', height: '80%' },
                hAxis: { textStyle: { fontSize: 11 } },
                vAxis: { textStyle: { fontSize: 11 } }
            });
        }

        // 筛选功能
        function applyFilters() {
            const country = document.getElementById('filterCountry').value;
            const source = document.getElementById('filterSource').value;
            const dateFrom = document.getElementById('filterDateFrom').value;
            const dateTo = document.getElementById('filterDateTo').value;

            filteredRecords = allRecords.filter(r => {
                if (country && r.country !== country) return false;
                if (source && r.source_type !== source) return false;
                if (dateFrom && r.timestamp < dateFrom) return false;
                if (dateTo && r.timestamp > dateTo + ' 23:59:59') return false;
                return true;
            });

            currentPage = 1;
            document.getElementById('recordCount').textContent = filteredRecords.length;
            renderTable();
        }

        function resetFilters() {
            document.getElementById('filterCountry').value = '';
            document.getElementById('filterSource').value = '';
            document.getElementById('filterDateFrom').value = '';
            document.getElementById('filterDateTo').value = '';
            filteredRecords = [...allRecords];
            currentPage = 1;
            document.getElementById('recordCount').textContent = filteredRecords.length;
            renderTable();
        }

        // 表格渲染与分页
        function renderTable() {
            const tbody = document.getElementById('dataBody');
            const start = (currentPage - 1) * perPage;
            const end = Math.min(start + perPage, filteredRecords.length);
            const pageRecords = filteredRecords.slice(start, end);

            const sourceBadgeMap = {
                '自然搜索': 'green', '付费广告': 'blue', '社交媒体': 'purple',
                '邮件营销': 'orange', '直接访问': 'gray', '推荐流量': 'teal', 'B2B平台': 'red'
            };

            tbody.innerHTML = pageRecords.map(r => {
                const badge = sourceBadgeMap[r.source_type] || 'gray';
                return `<tr>
                    <td><code>${escHtml(r.ip)}</code></td>
                    <td>${escHtml(r.timestamp)}</td>
                    <td>${escHtml(r.landing_page)}</td>
                    <td><span class="badge badge-${badge}">${escHtml(r.source_type)}</span></td>
                    <td>${escHtml(r.source_detail || '')}</td>
                    <td>${escHtml(r.country)}</td>
                    <td>${escHtml(r.region || '')}</td>
                    <td>${escHtml(r.city || '')}</td>
                    <td>${escHtml(r.device_type || '')}</td>
                </tr>`;
            }).join('');

            // 更新分页信息
            document.getElementById('pagInfo').textContent =
                `${filteredRecords.length > 0 ? start + 1 : 0}-${end} / ${filteredRecords.length}`;

            // 渲染分页按钮
            const totalPages = Math.max(1, Math.ceil(filteredRecords.length / perPage));
            const pagDiv = document.getElementById('pagButtons');
            let btns = '';
            btns += `<button onclick="goPage(${currentPage - 1})" ${currentPage <= 1 ? 'disabled' : ''}>‹</button>`;

            const maxShow = 7;
            let startPage = Math.max(1, currentPage - Math.floor(maxShow / 2));
            let endPage = Math.min(totalPages, startPage + maxShow - 1);
            if (endPage - startPage < maxShow - 1) startPage = Math.max(1, endPage - maxShow + 1);

            if (startPage > 1) btns += `<button onclick="goPage(1)">1</button><button disabled>...</button>`;
            for (let i = startPage; i <= endPage; i++) {
                btns += `<button onclick="goPage(${i})" class="${i === currentPage ? 'active' : ''}">${i}</button>`;
            }
            if (endPage < totalPages) btns += `<button disabled>...</button><button onclick="goPage(${totalPages})">${totalPages}</button>`;
            btns += `<button onclick="goPage(${currentPage + 1})" ${currentPage >= totalPages ? 'disabled' : ''}>›</button>`;
            pagDiv.innerHTML = btns;
        }

        function goPage(page) {
            const totalPages = Math.ceil(filteredRecords.length / perPage);
            if (page < 1 || page > totalPages) return;
            currentPage = page;
            renderTable();
        }

        // 表格排序
        function sortTable(colIndex) {
            const fields = ['ip', 'timestamp', 'landing_page', 'source_type', 'source_detail', 'country', 'region', 'city', 'device_type'];
            const field = fields[colIndex];
            if (sortCol === colIndex) { sortAsc = !sortAsc; }
            else { sortCol = colIndex; sortAsc = true; }

            filteredRecords.sort((a, b) => {
                const va = (a[field] || '').toLowerCase();
                const vb = (b[field] || '').toLowerCase();
                return sortAsc ? va.localeCompare(vb) : vb.localeCompare(va);
            });
            currentPage = 1;
            renderTable();
        }

        // 导出 CSV
        function exportTableCSV() {
            let csv = '﻿IP地址,访问时间,落地页,来源URL,流量来源,来源详情,渠道分组,国家,地区,城市,大洲,设备类型\n';
            filteredRecords.forEach(r => {
                csv += [r.ip, r.timestamp, r.landing_page, r.referrer, r.source_type, r.source_detail, r.channel_group, r.country, r.region, r.city, r.continent, r.device_type]
                    .map(v => `"${(v || '').replace(/"/g, '""')}"`).join(',') + '\n';
            });
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'geo_report_' + new Date().toISOString().slice(0, 10) + '.csv';
            link.click();
        }

        function escHtml(str) {
            if (!str) return '';
            return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }
    </script>
</body>
</html>
