<?php
$olympus    = Olympus_Options::get_instance();
$form_type_login = $olympus->get_option( 'sign-form-popup/sign-form-picker', 'native', $olympus::SOURCE_CUSTOMIZER );
$popup_custom_shortcode = $olympus->get_option( 'sign-form-popup/custom/popup-content', '', $olympus::SOURCE_CUSTOMIZER );
?>
<div class="crumina-module crumina-window-popup js-login-form" id="registration-login-form-popup" tabindex="-1" role="dialog" aria-hidden="true" >
		<div class="modal-dialog window-popup registration-login-form-popup" role="document">
			<div class="modal-content">
				<div class="close icon-close js-close-popup">
					<i class="olymp-close-icon olympus-icon-Close-Icon"></i>
				</div>
				<div class="modal-body no-padding">
					<?php
					if ( function_exists( 'crumina_get_reg_form_html' ) ) {
						if($form_type_login != 'custom'){
							echo crumina_get_reg_form_html();
						} else {
							echo do_shortcode($popup_custom_shortcode);
						}
					} else {
						esc_html_e( 'Crumina Sign in Form extension required', 'olympus' );
					}
					?>
				</div>
			</div>
		</div>
	</div>