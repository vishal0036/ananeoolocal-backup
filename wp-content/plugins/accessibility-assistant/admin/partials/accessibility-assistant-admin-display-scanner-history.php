<?php
if (!defined('ABSPATH')) {
    exit;
}

$shopid = sanitize_text_field(get_option('accessibility_shopid'));
$pagination_showing_label = esc_html__('Showing', 'accessibility-assistant');
$pagination_of_label = esc_html__('of', 'accessibility-assistant');
$pagination_records_label = esc_html__('records', 'accessibility-assistant');
$pagination_prev_label = esc_html__('Prev', 'accessibility-assistant');
$pagination_next_label = esc_html__('Next', 'accessibility-assistant');

$history_rows = [];

// Use the confirmed endpoint provided by you.
$endpoints = [
    '/accessibility-scanner-history-v2',
];

foreach ($endpoints as $endpoint) {
    try {
        $content = $this->api->call($endpoint, ['shopid' => $shopid], 'get');
    } catch (Throwable $e) {
        $content = [];
    }

    if (!is_array($content)) {
        continue;
    }

    // Common shapes we might receive from the API.
    if (!empty($content['data']) && is_array($content['data'])) {
        $maybe = $content['data'];
        if (!empty($maybe['history']) && is_array($maybe['history'])) {
            $history_rows = $maybe['history'];
        } elseif (!empty($maybe['items']) && is_array($maybe['items'])) {
            $history_rows = $maybe['items'];
        } else {
            $history_rows = $maybe;
        }
    } elseif (!empty($content['history']) && is_array($content['history'])) {
        $history_rows = $content['history'];
    } elseif (!empty($content['data']['history']) && is_array($content['data']['history'])) {
        $history_rows = $content['data']['history'];
    }

    if (!empty($history_rows)) {
        break;
    }
}

// Normalize if the API returns an associative object.
$history_rows = is_array($history_rows) ? array_values($history_rows) : [];
?>

<div class="loader" style="display:none;"></div>
<div class="cc-aa-user-admin cc-aa-user-admin-scanner-history-page">
    <div class="cc-aa-user-admin-header d-flex flex-wrap flex-content-space-between ">
        <div class="cc-aa-user-admin-header-left d-flex flex-column flex-content-end">
            <h2 class="cc-aa-user-admin-page-title"><?php esc_html_e('Accessibility Scanner History', 'accessibility-assistant'); ?></h2>
        </div>

        <div class="cc-aa-user-admin-header-right">
            <a href="https://accessibilityassistant.com/wordpress-usage-guide/" class="cc-aa-user-admin-squer-button" target="_blank" rel="noopener noreferrer">
                <?php esc_html_e('Usage Guide', 'accessibility-assistant'); ?>
            </a>
        </div>
    </div>

    <div class="cc-aa-user-admin-content">
        <div class="cc-aa-user-admin-card-background cc-aa-user-admin-scanner-history-page">
            <div class="cc-aa-user-admin-scanner-history-header d-flex flex-wrap flex-content-space-between flex-item-center gap-10">
                <a href="<?php echo esc_url(admin_url('admin.php?page=accessibility-scanner')); ?>" class="cc-aa-user-admin-button cc-aa-user-admin-back-button">
                    <img src="<?php echo esc_url($this->get_admin_image_url('button-arrow.webp')); ?>" alt="<?php esc_attr_e('Back', 'accessibility-assistant'); ?>" width="16" height="16" class="cc-aa-user-admin-button-arrow">
                    <?php esc_html_e('Back', 'accessibility-assistant'); ?>
                </a>

                <a href="<?php echo esc_url(admin_url('admin.php?page=accessibility-scanner')); ?>" class="cc-aa-user-admin-button cc-aa-user-admin-primary-color-button">
                    <img src="<?php echo esc_url($this->get_admin_image_url('scan-icon.webp')); ?>" alt="<?php esc_attr_e('Scan', 'accessibility-assistant'); ?>" width="16" height="16">
                    <?php esc_html_e('Scan', 'accessibility-assistant'); ?>
                </a>
            </div>

            <div class="cc-aa-user-admin-scanner-history-list cc-aa-user-admin-table-pagination-show">
                <div class="cc-aa-user-admin-card-background cc-aa-user-admin-table-scroll">
                    <table cellspacing="0" cellpadding="0" style="width:100%;">
                        <thead>
                            <tr>
                                <th><?php esc_html_e('Report Date', 'accessibility-assistant'); ?></th>
                                <th><?php esc_html_e('Page URL', 'accessibility-assistant'); ?></th>
                                <th><?php esc_html_e('Accessibility Score', 'accessibility-assistant'); ?></th>
                                <th><?php esc_html_e('Lawful Risk', 'accessibility-assistant'); ?></th>
                                <th><?php esc_html_e('Status', 'accessibility-assistant'); ?></th>
                                <th><?php esc_html_e('Action', 'accessibility-assistant'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($history_rows)) : ?>
                                <tr>
                                    <td colspan="6" style="text-align:center;">
                                        <?php esc_html_e('No scan history found (or API response is empty).', 'accessibility-assistant'); ?>
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($history_rows as $row) : ?>
                                    <?php
                                    $id = $row['id'] ?? $row['scan_id'] ?? $row['result_id'] ?? '';
                                    $report_date = $row['report_date'] ?? $row['created_at'] ?? $row['date'] ?? '';
                                    $page_url = $row['page_url'] ?? $row['url'] ?? '';
                                    $score = $row['accessibility_score'] ?? $row['compliance_score'] ?? $row['score'] ?? '';
                                    $lawful_risk = $row['lawful_risk'] ?? $row['risk_level'] ?? $row['risk'] ?? '';
                                    $status = $row['status'] ?? $row['scan_status'] ?? '';

                                    // Prefer a direct URL if API provides it; otherwise construct one using id.
                                    $result_url = $row['result_url'] ?? $row['report_url'] ?? '';
                                    if (empty($result_url) && !empty($id)) {
                                        $result_url = 'https://adawordpress.accessibilityassistant.com/shop/accessibility_scanner/results?' . rawurlencode((string) $id);
                                    }

                                    $risk_label = is_string($lawful_risk) ? $lawful_risk : (string) $lawful_risk;
                                    $status_label = is_string($status) ? $status : (string) $status;

                                    $risk_badge_class = 'cc-aa-user-admin-warning-badge';
                                    if (stripos($risk_label, 'high') !== false) {
                                        $risk_badge_class = 'cc-aa-user-admin-danger-badge';
                                    } elseif (stripos($risk_label, 'low') !== false || stripos($risk_label, 'ok') !== false) {
                                        $risk_badge_class = 'cc-aa-user-admin-success-badge';
                                    }

                                    $status_badge_class = 'cc-aa-user-admin-warning-badge';
                                    if (stripos($status_label, 'complete') !== false || stripos($status_label, 'success') !== false) {
                                        $status_badge_class = 'cc-aa-user-admin-success-badge';
                                    }

                                    ?>
                                    <tr>
                                        <td>
                                            <?php if (!empty($report_date)) : ?>
                                                <?php
                                                $report_date_str = (string) $report_date;
                                                // If date contains time, split to match the mockup style.
                                                $parts = preg_split('/\s+/', trim($report_date_str));
                                                $date_part = $parts[0] ?? $report_date_str;
                                                $time_part = $parts[1] ?? '';
                                                ?>
                                                <?php echo esc_html($date_part); ?>
                                                <?php if (!empty($time_part)) : ?>
                                                    <br>
                                                    <small><?php echo esc_html($time_part); ?></small>
                                                <?php endif; ?>
                                            <?php else : ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($page_url)) : ?>
                                                <a href="<?php echo esc_url($page_url); ?>" class="cc-aa-user-admin-table-url-link" target="_blank" rel="noopener noreferrer">
                                                    <?php echo esc_html($page_url); ?>
                                                </a>
                                            <?php else : ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo esc_html((string) $score); ?></td>
                                        <td>
                                            <?php if (!empty($risk_label)) : ?>
                                                <span class="cc-aa-user-admin-status-badge cc-aa-user-admin-danger-badge <?php echo esc_attr($risk_badge_class); ?>">
                                                    <?php echo esc_html($risk_label); ?>
                                                </span>
                                            <?php else : ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($status_label)) : ?>
                                                <span class="cc-aa-user-admin-status-badge <?php echo esc_attr($status_badge_class); ?>">
                                                    <?php echo esc_html($status_label); ?>
                                                </span>
                                            <?php else : ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($result_url)) : ?>
                                                <a href="<?php echo esc_url($result_url); ?>" class="cc-aa-user-admin-button cc-aa-user-admin-back-button cc-aa-user-admin-primary-color-button">
                                                    <?php esc_html_e('View Result', 'accessibility-assistant'); ?>
                                                </a>
                                            <?php else : ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="cc-aa-user-admin-table-footer d-flex flex-wrap flex-content-space-between gap-10 flex-item-center">
                    <p class="cc-aa-user-admin-table-list-count"></p>
                    <div class="cc-aa-user-admin-pagination"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // table pagination
    function initAllTablesPagination(rowsPerPage = 10) {
        const wrappers = document.querySelectorAll(".cc-aa-user-admin-table-pagination-show");
        wrappers.forEach((wrapper) => {
            const table = wrapper.querySelector("table");
            const tbody = table.querySelector("tbody");
            const rows = Array.from(tbody.querySelectorAll("tr"));

            const paginationBox = wrapper.querySelector(".cc-aa-user-admin-pagination");
            const countBox = wrapper.querySelector(".cc-aa-user-admin-table-list-count");

            let currentPage = 1;
            const totalRows = rows.length;
            const totalPages = Math.ceil(totalRows / rowsPerPage);

            function renderRows() {
                tbody.innerHTML = "";
                const start = (currentPage - 1) * rowsPerPage;
                const end = Math.min(start + rowsPerPage, totalRows);
                rows.slice(start, end).forEach((r) => tbody.appendChild(r));
                updateCount(start + 1, end);
            }

            function updateCount(start, end) {
                countBox.innerHTML = `<?php echo esc_js($pagination_showing_label); ?> <span>${start}</span> - <span>${end}</span> <?php echo esc_js($pagination_of_label); ?> <span>${totalRows}</span> <?php echo esc_js($pagination_records_label); ?>`;
            }

            function renderPagination() {
                paginationBox.innerHTML = "";

                const prevBtn = document.createElement("button");
                prevBtn.textContent = "<?php echo esc_js($pagination_prev_label); ?>";
                prevBtn.disabled = currentPage === 1;
                prevBtn.onclick = () => {
                    currentPage--;
                    renderRows();
                    renderPagination();
                };
                paginationBox.appendChild(prevBtn);

                for (let i = 1; i <= totalPages; i++) {
                    const btn = document.createElement("button");
                    btn.textContent = i;
                    btn.className = i === currentPage ? "active-page" : "";

                    btn.onclick = () => {
                        currentPage = i;
                        renderRows();
                        renderPagination();
                    };

                    paginationBox.appendChild(btn);
                }

                const nextBtn = document.createElement("button");
                nextBtn.textContent = "<?php echo esc_js($pagination_next_label); ?>";
                nextBtn.disabled = currentPage === totalPages;
                nextBtn.onclick = () => {
                    currentPage++;
                    renderRows();
                    renderPagination();
                };
                paginationBox.appendChild(nextBtn);
            }

            renderRows();
            renderPagination();
        });
    }

    initAllTablesPagination(10);
</script>

