<?php
if (!defined('ABSPATH')) exit;
$shopid = sanitize_text_field(get_option('accessibility_shopid'));
$token = get_option('accessibility_tokken');
$accessibility_url = get_option('accessibility_url');
$data = array('shopid' => $shopid, 'language' => true);
$content = $this->api->call('/NewGetShopData', $data, 'get');
$has_content = !empty($content);
// 🔹 Ensure array exists even if API fails
$content = is_array($content) ? $content : [];
$content['data'] = $content['data'] ?? [];

// 🔹 Fill with safe default keys to prevent warnings
$content['data'] = array_merge([
    'id' => null,
    'plan' => '',
    'plan_display_name' => '',
    'access_by_admin' => 0,
    'language_data' => [],
    // Safe defaults: don't show popups unless API explicitly asks for them.
    'is_installation_popup_shown' => 1,
    'is_plan_select_popup_shown' => 1
], $content['data']);
$primary_id = $content['data']['id'];
if ($primary_id) {
    update_option('accessibility_primaryid', $primary_id);
} else {
    $primary_id = get_option('accessibility_primaryid');
}

$current_plan = $content['data']['plan'];
if (empty($current_plan)) {
    $current_plan = (string) get_option('accessibility_plan', '');
    $content['data']['plan'] = $current_plan;
}
if ($current_plan) {
    update_option('accessibility_plan', $current_plan);
}
$access_by_admin = (string) $content['data']['access_by_admin'];
$member_plan = (string) $content['data']['plan_display_name'];


if ($has_content) {
    $access_by_admin = $content['data']['access_by_admin'];
    $current_plan = $content['data']['plan'];
    $member_plan = $content['data']['plan_display_name'];
    $is_installation_popup_shown = $content['data']['is_installation_popup_shown'];
    $is_plan_select_popup_shown = $content['data']['is_plan_select_popup_shown'];
    if ($is_installation_popup_shown == 0 && $is_plan_select_popup_shown == 0) {

        require_once plugin_dir_path(__FILE__) . 'popups/installation-popup.php';
    }

    if ($is_plan_select_popup_shown == 0 && !empty($current_plan) && $is_installation_popup_shown == 1 && $current_plan !== "free" && (strpos(strtolower($member_plan), 'develop') !== false)) {
        require_once plugin_dir_path(__FILE__) . 'popups/thankyou-popup.php';
    }
}


$js_url = CDN_URL . "wp_js/{$shopid}.js";
if ($current_plan) {
    update_option('accessibility_url', $js_url);
} else {
    update_option('accessibility_url', '');
}

if ($access_by_admin == '1') {
    echo "<p class='free-trial-note'>" . esc_html__('You have admin access', 'accessibility-assistant') . "</p>";
}
if (!empty($current_plan) && strpos(strtolower($member_plan), 'develop') !== false) {
    echo "<p class='free-trial-note'>" . esc_html__('You have member access', 'accessibility-assistant') . "</p>";
}
if (empty($current_plan)) {
    echo "<p class='no-plan-notice'>";
    _e('Unlock full functionality by upgrading to a paid plan', 'accessibility-assistant');
    echo "</p>";
}
?>

<?php //if (!empty($current_plan)) { 
?>
<div class="loader" style="display: none;">
</div>
<div class="cc-aa-user-admin cc-aa-user-admin-language-settings">

    <div class="cc-aa-user-admin-header d-flex flex-wrap flex-content-space-between">
        <div class="cc-aa-user-admin-header-left d-flex flex-column flex-content-end">
            <div>
                <p class="cc-aa-user-admin-page-title"><?php esc_html_e('Manage Languages', 'accessibility-assistant'); ?></p>
            </div>
        </div>
        <div class="cc-aa-user-admin-header-right">
            <a href="https://accessibilityassistant.com/wordpress-usage-guide/" class="cc-aa-user-admin-squer-button" target="_blank" rel="noopener noreferrer">
                <?php esc_html_e('Usage Guide', 'accessibility-assistant'); ?>
            </a>

        </div>
    </div>

    <div class="cc-aa-user-admin-content">
        <div class="cc-aa-user-admin-language-actions d-flex flex-content-end">
            <div id="saveRankWrapper">
                <button type="submit" class="cc-aa-user-admin-button cc-aa-user-admin-primary-color-button save-ranking-btn <?php echo ($current_plan == 'basic' || $current_plan == '' || $current_plan == 'free') ? 'no-access-allowed' : ''; ?>" id="saveRanking" data-shopid="<?php echo esc_attr($shopid); ?>" name="btnAdd" <?php echo ($current_plan == 'basic' || $current_plan == '' || $current_plan == 'free') ? 'disabled' : ''; ?>><?php esc_html_e('Save Rankings', 'accessibility-assistant'); ?></button>
            </div>
        </div>

        <div class="cc-aa-user-admin-language-table-wrap">
            <div class="cc-aa-user-admin-card-background cc-aa-user-admin-language-table cc-aa-user-admin-table-scroll <?php echo ($current_plan == 'basic' || $current_plan == '' || $current_plan == 'free') ? 'no-access-allowed' : ''; ?>">
                <table class="ada-cc-manage-languages-list-table cc-aa-user-admin-manage-languages-list-table" cellspacing="0" cellpadding="0">
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Name', 'accessibility-assistant'); ?></th>
                            <th><?php esc_html_e('Code', 'accessibility-assistant'); ?></th>
                            <th><?php esc_html_e('Default', 'accessibility-assistant'); ?></th>
                            <th><?php esc_html_e('Visible', 'accessibility-assistant'); ?></th>
                            <th><?php esc_html_e('Action', 'accessibility-assistant'); ?></th>
                            <th><?php esc_html_e('Rank', 'accessibility-assistant'); ?></th>
                        </tr>
                    </thead>
                    <tbody id="languageListbody">
                        <?php
                        $api_languages = (isset($content['data']['language_data']) && is_array($content['data']['language_data']))
                            ? $content['data']['language_data']
                            : [];

                        // Keep API languages when available; otherwise show a fallback list
                        // so users can still see languages on free/no-plan accounts.
                        if (!empty($api_languages)) {
                            usort($api_languages, function ($a, $b) {
                                return ((int) ($a['rank'] ?? 0)) - ((int) ($b['rank'] ?? 0));
                            });
                        } else {
                            $fallback_languages = require plugin_dir_path(__FILE__) . 'language-options.php';
                            $api_languages = [];
                            $rank_i = 1;
                            foreach ($fallback_languages as $code => $name) {
                                $api_languages[] = [
                                    'id' => 'fallback-' . $code,
                                    'language_name' => $name,
                                    'language_code' => $code,
                                    'is_default' => (int) ($code === 'en_US'),
                                    'is_visible' => (int) ($code === 'en_US'),
                                    'shop_id' => $shopid,
                                    'rank' => $rank_i++,
                                ];
                            }
                        }

                        if (!empty($api_languages)) {
                            $rank = 1;
                            foreach ($api_languages as $getdata) {
                        ?>
                                <tr data-id="<?php echo esc_attr($getdata['id'] ?? ''); ?>">
                                    <td>
                                        <div class="cc-aa-user-admin-language-name-wrap">
                                            <span class="cc-aa-user-admin-language-name"><?php echo esc_html($getdata['language_name']); ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo esc_html((string) ($getdata['language_code'] ?? '')); ?></td>

                                    <td>
                                        <?php if (!empty($getdata['is_default'])) { ?>
                                            <svg width="22" height="22" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" class="cc-aa-user-admin-correct-icon">
                                                <path d="M12.5 0C5.625 0 0 5.625 0 12.5C0 19.375 5.625 25 12.5 25C19.375 25 25 19.375 25 12.5C25 5.625 19.375 0 12.5 0ZM10 18.75L3.75 12.5L5.5125 10.7375L10 15.2125L19.4875 5.725L21.25 7.5L10 18.75Z" fill="#5CB85C"></path>
                                            </svg>                                        <?php } else { ?>
                                            <svg width="22" height="22" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" class="cc-aa-user-admin-cancel-icon">
                                                <path d="M12.5 0C5.53571 0 0 5.53571 0 12.5C0 19.4643 5.53571 25 12.5 25C19.4643 25 25 19.4643 25 12.5C25 5.53571 19.4643 0 12.5 0ZM17.3214 18.75L12.5 13.9286L7.67857 18.75L6.25 17.3214L11.0714 12.5L6.25 7.67857L7.67857 6.25L12.5 11.0714L17.3214 6.25L18.75 7.67857L13.9286 12.5L18.75 17.3214L17.3214 18.75Z" fill="#D9534F"></path>
                                            </svg>                                        <?php } ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($getdata['is_visible'])) { ?>
                                            <svg width="22" height="22" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" class="cc-aa-user-admin-correct-icon">
                                                <path d="M12.5 0C5.625 0 0 5.625 0 12.5C0 19.375 5.625 25 12.5 25C19.375 25 25 19.375 25 12.5C25 5.625 19.375 0 12.5 0ZM10 18.75L3.75 12.5L5.5125 10.7375L10 15.2125L19.4875 5.725L21.25 7.5L10 18.75Z" fill="#5CB85C"></path>
                                            </svg>
                                        <?php } else { ?>
                                            <svg width="22" height="22" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" class="cc-aa-user-admin-cancel-icon">
                                                <path d="M12.5 0C5.53571 0 0 5.53571 0 12.5C0 19.4643 5.53571 25 12.5 25C19.4643 25 25 19.4643 25 12.5C25 5.53571 19.4643 0 12.5 0ZM17.3214 18.75L12.5 13.9286L7.67857 18.75L6.25 17.3214L11.0714 12.5L6.25 7.67857L7.67857 6.25L12.5 11.0714L17.3214 6.25L18.75 7.67857L13.9286 12.5L18.75 17.3214L17.3214 18.75Z" fill="#D9534F"></path>
                                            </svg>
                                        <?php } ?>
                                    </td>

                                    <td>
                                        <a class="edit-btn cc-aa-user-admin-edit-link <?php echo ($current_plan == 'basic' || $current_plan == '' || $current_plan == 'free') ? 'no-access-allowed disabled' : ''; ?>" href="" data-language="<?php echo esc_attr((string) ($getdata['language_code'] ?? '')); ?>" data-languagecode="<?php echo esc_attr((string) ($getdata['id'] ?? '')); ?>" data-shop_id="<?php echo esc_attr((string) ($getdata['shop_id'] ?? '')); ?>" <?php echo ($current_plan == 'basic' || $current_plan == '' || $current_plan == 'free') ? 'style="pointer-events: none; opacity: 0.5;"' : ''; ?>>
                                            <?php
                                            /* translators: %s: language name (e.g. English, French) */
                                            $alt_text = sprintf(__('Edit %s language', 'accessibility-assistant'), $getdata['language_name']);
                                            ?>
                                            <svg width="22" height="22" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" class="cc-aa-user-admin-edit-icon">
                                                <path d="M12.5 0C5.5875 0 0 5.5875 0 12.5C0 19.4125 5.5875 25 12.5 25C19.4125 25 25 19.4125 25 12.5C25 5.5875 19.4125 0 12.5 0ZM16.375 6.3375C16.55 6.3375 16.725 6.4 16.875 6.5375L18.4625 8.125C18.75 8.4 18.75 8.8375 18.4625 9.1L17.2125 10.35L14.65 7.7875L15.9 6.5375C16.025 6.4 16.2 6.3375 16.375 6.3375ZM13.9125 8.5125L16.4875 11.0875L8.9125 18.6625H6.3375V16.0875L13.9125 8.5125Z" fill="#683996"></path>
                                            </svg>
                                        </a>
                                    </td>
                                    <?php 
                                    // Keeping existing logic for rank buttons if needed, but applying container restriction overrides it visually/interaction-wise
                                    $disable_button = in_array($current_plan, ['basic', 'pro', 'premium', '', 'free']); 
                                    ?>
                                    <td>
                                        <input type="hidden" name="ranks[<?php echo esc_attr($getdata['id']); ?>]" class="language-rank-input" value="<?php echo esc_attr($rank); ?>">
                                        <div class="rank-controls cc-aa-user-admin-rank-controls <?php if ($disable_button) echo 'no-access-allowed'; ?>">
                                            <div class="main-move-up">
                                                <button type="button" class="rank-btn cc-aa-user-admin-rank-btn move-up" title="Move Up" <?php if ($disable_button) echo 'disabled'; ?>
                                                    data-disabled-by-plan="<?php echo $disable_button ? 'true' : 'false'; ?>">
                                                    <svg class="move-up" width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#b700fa">
                                                        <path fill-rule="evenodd" class="move-up" clip-rule="evenodd" d="M12 3C12.2652 3 12.5196 3.10536 12.7071 3.29289L19.7071 10.2929C20.0976 10.6834 20.0976 11.3166 19.7071 11.7071C19.3166 12.0976 18.6834 12.0976 18.2929 11.7071L13 6.41421V20C13 20.5523 12.5523 21 12 21C11.4477 21 11 20.5523 11 20V6.41421L5.70711 11.7071C5.31658 12.0976 4.68342 12.0976 4.29289 11.7071C3.90237 11.3166 3.90237 10.6834 4.29289 10.2929L11.2929 3.29289C11.4804 3.10536 11.7348 3 12 3Z" fill="#d375ff"></path>
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="main-move-down">
                                                <button type="button" class="rank-btn cc-aa-user-admin-rank-btn move-down" title="Move Down" <?php if ($disable_button) echo 'disabled'; ?>
                                                    data-disabled-by-plan="<?php echo $disable_button ? 'true' : 'false'; ?>">
                                                    <svg class="rotate-down move-down" width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#b700fa">
                                                        <path fill-rule="evenodd" class="move-down" clip-rule="evenodd" d="M12 3C12.2652 3 12.5196 3.10536 12.7071 3.29289L19.7071 10.2929C20.0976 10.6834 20.0976 11.3166 19.7071 11.7071C19.3166 12.0976 18.6834 12.0976 18.2929 11.7071L13 6.41421V20C13 20.5523 12.5523 21 12 21C11.4477 21 11 20.5523 11 20V6.41421L5.70711 11.7071C5.31658 12.0976 4.68342 12.0976 4.29289 11.7071C3.90237 11.3166 3.90237 10.6834 4.29289 10.2929L11.2929 3.29289C11.4804 3.10536 11.7348 3 12 3Z" fill="#d375ff"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                        <?php
                                $rank++;
                            }
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="cc-aa-user-admin-footer font-medium large-text">
        <p class="cc-aa-user-admin-footer-text">
            <?php
            /* translators: %s: HTML link to the Contact Us page */
            printf(
                esc_html__('Have questions or need assistance? %s', 'accessibility-assistant'),
                '<a href="' . esc_url('https://accessibilityassistant.com/report-a-problem/') . '" target="_blank">' . esc_html__('Contact us', 'accessibility-assistant') . '</a>'
            );
            ?>
        </p>
    </div>
</div>
<?php //}
?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        /*** Move up-down row start ***/
        const languageTableBody = document.getElementById("languageListbody");
        const saveRankWrapper = document.getElementById("saveRankWrapper");

        // Hide the save button initially
        if (saveRankWrapper) {
            saveRankWrapper.style.display = "none";
        }
        if (!languageTableBody) {
            return;
        }

        // Add event listener to the table body for move buttons
        languageTableBody.addEventListener("click", function(e) {
            const target = e.target.closest("button.rank-btn");

            if (!target) return;

            const row = target.closest("tr");
            if (!row) return;

            let moved = false;

            if (target.classList.contains("move-up")) {
                const prev = row.previousElementSibling;
                if (prev) {
                    languageTableBody.insertBefore(row, prev);
                    moved = true;
                }
            }

            if (target.classList.contains("move-down")) {
                const next = row.nextElementSibling;
                if (next) {
                    languageTableBody.insertBefore(next, row);
                    moved = true;
                }
            }

            if (moved) {
                updateRanksAndButtons(); // only if changed
                if (saveRankWrapper) {
                    saveRankWrapper.style.display = "block"; // show the button
                }
            }
        });

        function updateRanksAndButtons() {
            const rows = languageTableBody.querySelectorAll("tr");

            rows.forEach((row, index) => {
                const id = row.getAttribute("data-id");
                const rankInput = row.querySelector(".language-rank-input");

                if (id && rankInput) {
                    rankInput.name = `ranks[${id}]`;
                    rankInput.value = index + 1;
                }

                // Enable both buttons
                const upBtn = row.querySelector("button.move-up");
                const downBtn = row.querySelector("button.move-down");

                if (upBtn && upBtn.dataset.disabledByPlan !== "true") upBtn.disabled = false;
                if (downBtn && downBtn.dataset.disabledByPlan !== "true") downBtn.disabled = false;


                // if (index === 0 && upBtn) upBtn.disabled = true;
                // if (index === rows.length - 1 && downBtn) downBtn.disabled = true;
            });
        }

        // 👇 Don’t call this on load to avoid showing button too early
        updateRanksAndButtons(); // only set button states, not visibility
    });


    jQuery(document).ready(function($) {
        // Set a timeout for 3 seconds
        var loaderTimeout = setTimeout(function() {
            $('.loader').fadeOut('slow');
        }, 5000);

        // Also hide when page fully loads
        $(window).on('load', function() {
            clearTimeout(loaderTimeout); // Cancel the timeout if page loads first
            $('.loader').fadeOut('slow');
        });

        // Hide loader when page is fully loaded
        $(window).on('load', function() {
            $('.loader').fadeOut('slow');
        });
        $('#saveRanking').on('click', function(e) {
            e.preventDefault();
            jQuery(".loader").css("display", "flex");
            const langId = $(this).data('shopid');
            const apiUrl = myScript.assistantUrl + `/v1/wp-updateRanks`;

            let payload = {
                shopid: langId
            };

            $('.language-rank-input').each(function() {
                payload[$(this).attr('name')] = $(this).val();
            });


            fetch(apiUrl, {
                    method: 'POST',
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(payload)
                })
                .then(res => {
                    if (!res.ok) throw new Error(`HTTP error! Status: ${res.status}`);
                    return res.json();
                })
                .then(data => {
                    //jQuery(".loader").css("display", "none");
                    window.location.reload();

                })
                .catch(err => console.error("❌ Error:", err));
        });
    });
</script>
