<div class="wrap">
    <table class="form-table">
        <tbody id="custom-eye-assessment-data">
            <tr>
                <td class="first-column"><label for="order"><?php _e( "Order", "custom-eye-assessment" ); ?></label></td>
                <td>
                    <?php $order = get_post_meta($post->ID, "order", true); ?>
                    <input type="text" name="order" id="order" class="wd100" required="required" placeholder="Enter Order" value="<?php echo (isset($order) && !empty($order)) ? $order : '';; ?>" />
                </td>
            </tr>
            <tr>
                <td><label for="layout"><?php _e( "Layout", "custom-eye-assessment" ); ?></label></td>
                <td>
                    <select name="layout" id="layout" class="wd100" required>
                        <option value="">Select one option</option>
                        <?php $layout = get_post_meta($post->ID, "layout", true); ?>
                        <option value="1" <?php echo (isset($layout) && !empty($layout) && $layout == '1') ? 'selected' : ''; ?>>Layout 1</option>
                        <option value="2" <?php echo (isset($layout) && !empty($layout) && $layout == '2') ? 'selected' : ''; ?>>Layout 2</option>
                        <option value="3" <?php echo (isset($layout) && !empty($layout) && $layout == '3') ? 'selected' : ''; ?>>Layout 3</option>
                    </select>
                </td>
            </tr>
        </tbody>
    </table>
</div>