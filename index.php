<?php
/**
 * GEO 来源定位分类 - 主入口
 * 支持 CSV 上传、数据处理、报告生成
 */

require_once __DIR__ . '/GeoProcessor.php';
require_once __DIR__ . '/GeoReportGenerator.php';

// 错误处理
error_reporting(E_ALL);
ini_set('display_errors', 0);

$processor = new GeoProcessor();
$message = '';
$messageType = '';
$step = 'upload'; // upload | processing | done

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'upload_csv') {
        // CSV 文件上传
        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            $message = '请上传有效的 CSV 文件。';
            $messageType = 'error';
        } else {
            $file = $_FILES['csv_file'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if ($ext !== 'csv') {
                $message = '仅支持 CSV 格式文件。';
                $messageType = 'error';
            } elseif ($file['size'] > 50 * 1024 * 1024) {
                $message = '文件大小不能超过 50MB。';
                $messageType = 'error';
            } else {
                $uploadDir = __DIR__ . '/data';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                $savePath = $uploadDir . '/uploaded_' . time() . '.csv';
                move_uploaded_file($file['tmp_name'], $savePath);

                try {
                    $count = $processor->importCSV($savePath);

                    // 生成报告
                    $summary = $processor->getSummary();
                    $records = $processor->getRecords();
                    $reportGen = new GeoReportGenerator($records, $summary);

                    $reportFile = __DIR__ . '/reports/geo_report_' . date('Ymd_His') . '.html';
                    $reportGen->saveToFile($reportFile);

                    $message = "数据处理完成！已处理 {$count} 条记录，覆盖 " . count($summary['countries']) . " 个国家。";
                    $messageType = 'success';
                    $step = 'done';
                    $reportPath = basename($reportFile);

                } catch (Exception $e) {
                    $message = '数据处理出错: ' . $e->getMessage();
                    $messageType = 'error';
                }
            }
        }
    }

    if ($action === 'use_sample') {
        // 使用示例数据
        $count = (int)($_POST['sample_count'] ?? 500);
        $count = max(100, min(5000, $count));

        $sampleFile = __DIR__ . '/data/sample_visitors.csv';

        // 如果示例文件不存在或数量不同，重新生成
        if (!file_exists($sampleFile) || (isset($_POST['regenerate']) && $_POST['regenerate'] === '1')) {
            ob_start();
            include __DIR__ . '/generate-sample.php';
            ob_end_clean();
        }

        if (file_exists($sampleFile)) {
            try {
                $count = $processor->importCSV($sampleFile);
                $summary = $processor->getSummary();
                $records = $processor->getRecords();

                $reportGen = new GeoReportGenerator($records, $summary);
                $reportFile = __DIR__ . '/reports/geo_report_' . date('Ymd_His') . '.html';
                $reportGen->saveToFile($reportFile);

                $message = "示例数据处理完成！已处理 {$count} 条记录。";
                $messageType = 'success';
                $step = 'done';
                $reportPath = basename($reportFile);

            } catch (Exception $e) {
                $message = '数据处理出错: ' . $e->getMessage();
                $messageType = 'error';
            }
        } else {
            $message = '示例数据生成失败。';
            $messageType = 'error';
        }
    }

    if ($action === 'export_csv' && !empty($_POST['report_data'])) {
        // 导出处理后的数据为 CSV
        $data = json_decode($_POST['report_data'], true);
        if ($data) {
            $exportFile = __DIR__ . '/data/geo_export_' . date('Ymd_His') . '.csv';
            $fp = fopen($exportFile, 'w');
            fwrite($fp, "\xEF\xBB\xBF");
            fputcsv($fp, ['IP地址', '访问时间', '落地页', '流量来源', '来源详情', '国家', '地区', '城市', '设备类型']);
            foreach ($data as $row) {
                fputcsv($fp, $row);
            }
            fclose($fp);

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="geo_data_' . date('Ymd') . '.csv"');
            readfile($exportFile);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GEO 来源定位分类系统</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background: #f0f2f5; color: #333; min-height: 100vh; display: flex; flex-direction: column; }

        .app-header { background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%); color: white; padding: 40px 20px; text-align: center; }
        .app-header h1 { font-size: 32px; font-weight: 700; margin-bottom: 8px; }
        .app-header p { font-size: 16px; opacity: 0.9; max-width: 600px; margin: 0 auto; }
        .app-header .features { display: flex; gap: 24px; justify-content: center; margin-top: 20px; flex-wrap: wrap; }
        .app-header .feature { display: flex; align-items: center; gap: 6px; font-size: 14px; opacity: 0.85; }

        .container { max-width: 900px; margin: 0 auto; padding: 40px 20px; flex: 1; }

        .card { background: white; border-radius: 12px; padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 24px; }
        .card h2 { font-size: 20px; margin-bottom: 20px; color: #1a73e8; }

        /* 上传区域 */
        .upload-zone { border: 2px dashed #d0d5dd; border-radius: 8px; padding: 48px 24px; text-align: center; cursor: pointer; transition: all 0.2s; position: relative; }
        .upload-zone:hover { border-color: #1a73e8; background: #f8f9ff; }
        .upload-zone.dragover { border-color: #1a73e8; background: #e8f0fe; }
        .upload-zone .icon { font-size: 48px; margin-bottom: 16px; }
        .upload-zone .text { font-size: 16px; color: #555; margin-bottom: 8px; }
        .upload-zone .hint { font-size: 13px; color: #999; }
        .upload-zone input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }

        .selected-file { margin-top: 16px; padding: 12px 16px; background: #e8f5e9; border-radius: 6px; display: none; font-size: 14px; color: #2e7d32; }

        /* 表单 */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 6px; color: #555; }
        .form-group input, .form-group select { width: 100%; padding: 10px 14px; border: 1px solid #d0d5dd; border-radius: 6px; font-size: 14px; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #1a73e8; box-shadow: 0 0 0 3px rgba(26,115,232,0.1); }

        /* 按钮 */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 12px 24px; border: none; border-radius: 8px; font-size: 15px; font-weight: 500; cursor: pointer; transition: all 0.2s; }
        .btn-primary { background: #1a73e8; color: white; }
        .btn-primary:hover { background: #1557b0; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(26,115,232,0.3); }
        .btn-secondary { background: #f5f5f5; color: #333; border: 1px solid #ddd; }
        .btn-secondary:hover { background: #e8e8e8; }
        .btn-sample { background: #34a853; color: white; }
        .btn-sample:hover { background: #2d8f47; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(52,168,83,0.3); }

        .btn-group { display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap; }

        /* 消息 */
        .message { padding: 16px 20px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; }
        .message.success { background: #e8f5e9; color: #2e7d32; border-left: 4px solid #34a853; }
        .message.error { background: #ffebee; color: #c62828; border-left: 4px solid #ea4335; }
        .message.info { background: #e3f2fd; color: #1565c0; border-left: 4px solid #1a73e8; }

        /* 分隔线 */
        .divider { display: flex; align-items: center; gap: 16px; margin: 32px 0; color: #999; font-size: 14px; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e0e0e0; }

        /* 功能说明 */
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 24px; }
        .feature-card { background: #f8f9fa; border-radius: 8px; padding: 20px; text-align: center; }
        .feature-card .icon { font-size: 32px; margin-bottom: 8px; }
        .feature-card h4 { font-size: 15px; margin-bottom: 4px; color: #333; }
        .feature-card p { font-size: 13px; color: #666; }

        /* CSV 格式说明 */
        .format-table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 13px; }
        .format-table th, .format-table td { padding: 8px 12px; border: 1px solid #e0e0e0; text-align: left; }
        .format-table th { background: #f8f9fa; font-weight: 600; }
        .format-table code { background: #f0f0f0; padding: 1px 4px; border-radius: 3px; font-size: 12px; }

        /* 加载动画 */
        .loading { display: none; text-align: center; padding: 40px; }
        .loading.show { display: block; }
        .spinner { width: 40px; height: 40px; border: 4px solid #e0e0e0; border-top-color: #1a73e8; border-radius: 50%; animation: spin 0.8s linear infinite; margin: 0 auto 16px; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Footer */
        .app-footer { text-align: center; padding: 20px; font-size: 13px; color: #999; }
    </style>
</head>
<body>
    <div class="app-header">
        <h1>🌐 GEO 来源定位分类系统</h1>
        <p>智能分析访客流量来源，自动识别国家/地区，生成可视化报告</p>
        <div class="features">
            <div class="feature">✓ 流量来源自动分类</div>
            <div class="feature">✓ IP 地理位置定位</div>
            <div class="feature">✓ 多维度交叉分析</div>
            <div class="feature">✓ 交互式可视化报告</div>
        </div>
    </div>

    <div class="container">
        <?php if ($message): ?>
        <div class="message <?= $messageType ?>">
            <?= htmlspecialchars($message) ?>
            <?php if ($step === 'done' && isset($reportPath)): ?>
            <br><a href="reports/<?= htmlspecialchars($reportPath) ?>" target="_blank" style="color:inherit;font-weight:600;">📊 点击查看完整报告 →</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($step === 'upload'): ?>
        <!-- 上传 CSV 文件 -->
        <div class="card">
            <h2>📁 上传访客数据</h2>
            <form method="POST" enctype="multipart/form-data" id="uploadForm">
                <input type="hidden" name="action" value="upload_csv">

                <div class="upload-zone" id="uploadZone">
                    <div class="icon">📂</div>
                    <div class="text">点击或拖拽上传 CSV 文件</div>
                    <div class="hint">支持 UTF-8 编码，最大 50MB</div>
                    <input type="file" name="csv_file" accept=".csv" id="fileInput">
                    <div class="selected-file" id="selectedFile"></div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">🚀 开始分析</button>
                </div>
            </form>
        </div>

        <!-- 分隔线 -->
        <div class="divider">或者使用示例数据</div>

        <!-- 使用示例数据 -->
        <div class="card">
            <h2>🧪 使用示例数据</h2>
            <p style="font-size:14px;color:#666;margin-bottom:20px;">
                生成模拟访客数据来体验系统功能，包含多个国家、多种流量来源的分布数据。
            </p>
            <form method="POST">
                <input type="hidden" name="action" value="use_sample">
                <input type="hidden" name="regenerate" value="1">

                <div class="form-group">
                    <label>生成记录数</label>
                    <select name="sample_count">
                        <option value="100">100 条（快速预览）</option>
                        <option value="500" selected>500 条（推荐）</option>
                        <option value="1000">1,000 条</option>
                        <option value="2000">2,000 条</option>
                        <option value="5000">5,000 条</option>
                    </select>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-sample">📊 生成并分析</button>
                </div>
            </form>
        </div>

        <!-- CSV 格式说明 -->
        <div class="card">
            <h2>📋 CSV 格式说明</h2>
            <p style="font-size:14px;color:#666;margin-bottom:16px;">
                系统支持自动识别以下列名（不区分大小写，支持中英文表头）：
            </p>
            <table class="format-table">
                <thead>
                    <tr>
                        <th>列名</th>
                        <th>别名</th>
                        <th>说明</th>
                        <th>必需</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>IP地址</code></td>
                        <td>ip, ip_address, client_ip</td>
                        <td>访客 IP 地址</td>
                        <td>✅ 是</td>
                    </tr>
                    <tr>
                        <td><code>访问时间</code></td>
                        <td>timestamp, datetime, date</td>
                        <td>访问时间（Y-m-d H:i:s 格式）</td>
                        <td>✅ 是</td>
                    </tr>
                    <tr>
                        <td><code>落地页</code></td>
                        <td>landing_page, url, page</td>
                        <td>访客首次访问的页面路径</td>
                        <td>建议</td>
                    </tr>
                    <tr>
                        <td><code>来源URL</code></td>
                        <td>referrer, referer, ref</td>
                        <td>HTTP Referrer 来源页面</td>
                        <td>建议</td>
                    </tr>
                    <tr>
                        <td><code>UTM_Source</code></td>
                        <td>utm_source</td>
                        <td>UTM 来源标识</td>
                        <td>可选</td>
                    </tr>
                    <tr>
                        <td><code>UTM_Medium</code></td>
                        <td>utm_medium</td>
                        <td>UTM 媒介类型</td>
                        <td>可选</td>
                    </tr>
                    <tr>
                        <td><code>UTM_Campaign</code></td>
                        <td>utm_campaign</td>
                        <td>UTM 活动名称</td>
                        <td>可选</td>
                    </tr>
                    <tr>
                        <td><code>User_Agent</code></td>
                        <td>user_agent, ua</td>
                        <td>浏览器 User-Agent 字符串</td>
                        <td>可选</td>
                    </tr>
                    <tr>
                        <td><code>国家</code></td>
                        <td>country, country_name</td>
                        <td>国家名称（如已知可直接填写）</td>
                        <td>可选</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- 功能说明 -->
        <div class="card">
            <h2>✨ 功能特性</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="icon">🔍</div>
                    <h4>流量来源分类</h4>
                    <p>自动识别自然搜索、付费广告、社交媒体、邮件营销、B2B平台、推荐流量等</p>
                </div>
                <div class="feature-card">
                    <div class="icon">🌍</div>
                    <h4>地理定位</h4>
                    <p>基于 IP 地址自动识别国家、地区、城市，支持 SQLite 缓存加速</p>
                </div>
                <div class="feature-card">
                    <div class="icon">📊</div>
                    <h4>可视化报告</h4>
                    <p>7 种图表类型，支持交互筛选、排序、分页、导出</p>
                </div>
                <div class="feature-card">
                    <div class="icon">📱</div>
                    <h4>设备识别</h4>
                    <p>自动识别桌面、手机、平板等设备类型</p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="app-footer">
        GEO 来源定位分类系统 v1.0 | 支持 PHP <?= PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION ?>
    </div>

    <script>
        // 文件上传交互
        const fileInput = document.getElementById('fileInput');
        const uploadZone = document.getElementById('uploadZone');
        const selectedFile = document.getElementById('selectedFile');

        if (fileInput) {
            fileInput.addEventListener('change', function() {
                if (this.files[0]) {
                    selectedFile.textContent = '✓ 已选择: ' + this.files[0].name + ' (' + (this.files[0].size / 1024).toFixed(1) + ' KB)';
                    selectedFile.style.display = 'block';
                }
            });

            // 拖拽上传
            uploadZone.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });
            uploadZone.addEventListener('dragleave', function() {
                this.classList.remove('dragover');
            });
            uploadZone.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                if (e.dataTransfer.files[0]) {
                    fileInput.files = e.dataTransfer.files;
                    fileInput.dispatchEvent(new Event('change'));
                }
            });
        }
    </script>
</body>
</html>
