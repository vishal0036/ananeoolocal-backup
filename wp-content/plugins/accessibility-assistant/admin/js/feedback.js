jQuery(document).ready(function($) {

    const reasons = [
        "No longer needed or not using the plugin",
        "Found it difficult to set up or use",
        "Unsatisfied with the support experience",
        "Missing key features or functionality",
        "Too expensive or unexpected charges",
        "Concerns about data security or privacy",
        "Plugin did not work properly or was incompatible with my website"
    ];

    // Append modal to body
    const modalHTML = `<div id="ada-modal-overlay" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); display:none; z-index:9999;">
            <div id="ada-modal" style="background:#fff; width:500px; margin:100px auto; padding:20px; border-radius:8px; position:relative;">
                <h2>We're sorry to see you go</h2>
                  <div class="unsubscribe-note-sec" style="color:#ffffff;background-color:#2271b1;font-weight:bold;padding: 16px;border-radius:3px;margin-bottom: 20px; ">
               <p class="cancel-sub-note" style="margin:0px;">
    Note: If you don't want to use the plugin in the future, please unsubscribe your plan and click the Cancel Plan button to unsubscribe.
    </p>
    
    </div>
                <form id="ada-feedback-form">
                    ${reasons.map(reason => `
                        <p><label><input type="radio" name="ada_reason" value="${reason}" required> ${reason}</label></p>
                    `).join('')}
                    <p>
                        <button type="submit" class="button button-primary ada-deactivate-submit">Submit & Deactivate</button>
                        <button type="button" id="ada-cancel" class="button">Cancel</button>
                    </p>
                </form>
            </div>
        </div>`;
    jQuery('body').append(modalHTML);

    let deactivateLink = null;

    // Intercept deactivation
    jQuery(document).on('click', 'tr[data-slug="accessibility-assistant"] .deactivate a', function(e) {
        console.log('ada deactivate clciked');
        const href = jQuery(this).attr('href');
       
            e.preventDefault();
            deactivateLink = href;
            jQuery('#ada-modal-overlay').fadeIn();
       
    });

    // Submit feedback
    jQuery('#ada-feedback-form').on('submit', function(e) {
        e.preventDefault();
        const reason = jQuery('input[name="ada_reason"]:checked').val();
        jQuery.post(ada_ajax.ajax_url, {
            action: 'ada_submit_reason',
            reason,
            _ajax_nonce: ada_ajax.nonce
        }, function(response) {
            if (response.success) {
                jQuery('#ada-modal-overlay').fadeOut(); 
                window.location.href = deactivateLink;
            }
        });
    });

    // Cancel button handler
    jQuery(document).on('click', '#ada-cancel', function() {
        jQuery('#ada-modal-overlay').fadeOut();
    });
});
