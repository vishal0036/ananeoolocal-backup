<?php

/**
 * Provide a public-facing view for the plugin
 *
 * This file is used to markup the public-facing aspects of the plugin.
 *
 * @link       https://wppb.me/
 * @since      1.0.0
 *
 * @package    Custom_Eye_Assessment
 * @subpackage Custom_Eye_Assessment/public/partials
 */
?>

<!-- This file should primarily consist of HTML with a little bit of PHP. -->

<?php
    $assessments = get_posts([
        'post_type' => 'cea-post',
        'post_status' => 'publish',
        'numberposts' => -1,
        'order'    => 'ASC',
        'meta_key' => 'order',
        'orderby'   => 'meta_value_num'
    ]);
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
<style>
	.single-assessment .image {
		background-repeat: no-repeat;
		background-size: contain;
	}
	.single-assessment .col-md-6 {
		margin: auto;
	}
    .btn-dark, .btn-dark:hover, .btn-dark:active, .btn-dark:visited {
        background-color: #0082AA !important;
    }
    .btn-dark:disabled {
        background-color: grey !important;
    }
	@media only screen and (max-width: 600px) {
		#mpcs-main {
			width: 100% !important;
		}
	}
</style>
<div class="custom-eye-assessment" data-page-id="<?php echo get_the_ID(); ?>">
    <div class="assessments">
        <?php $count = 1; foreach ($assessments as $assessment) { ?>
            <?php $order = get_post_meta( $assessment->ID, 'order', true ); ?>
            <?php $layout = get_post_meta( $assessment->ID, 'layout', true ); ?>
            <?php if ($layout && $layout == '1') { ?>
                <div class="row single-assessment m-0" id="assessment-<?php echo $assessment->ID; ?>" data-assessment-title="<?php echo $assessment->post_title; ?>" data-order="<?php echo $order; ?>" data-layout="<?php echo $layout; ?>" style="<?php echo ($count && $count == 1) ? '' : 'display: none'; ?>">
                    <div class="col-12">
                        <?php echo $assessment->post_content; ?>
                    </div>
                    <div class="col-12 col-md-6 p-0">
                        <?php $image = wp_get_attachment_image_src( get_post_thumbnail_id( $assessment->ID ), 'post-thumbnail' )[0]; ?>
                        <div class="image" style="background: url(<?php echo $image; ?>); background-repeat: no-repeat; background-size: contain; background-position: center;">
                            <canvas id="sketchpad-<?php echo $count; ?>" style="cursor: cell;"></canvas>
                        </div>
                    </div>
                    <div class="col-12 text-center">
                        <h6 style="display: inline-block; margin-right: 10px;"><i class="fa fa-circle size-btn" data-size="10"></i></h6>
                        <h5 style="display: inline-block; margin-right: 10px;"><i class="fa fa-circle size-btn" data-size="20"></i></h5>
                        <h3 style="display: inline-block; margin-right: 30px;"><i class="fa fa-circle size-btn" data-size="30"></i></h3>
                        <label for="opacity" class="form-label" style="display: inline-block; margin-right: 10px;">Opacity</label>
                        <input type="range" class="form-range opacity" id="opacity" orient="vertical" style="display: inline-block; width: 30%;">
                    </div>
                </div>
            <?php $count++; } else if ($layout && $layout == '2') { ?>
                <div class="row single-assessment" id="assessment-<?php echo $assessment->ID; ?>" data-assessment-id="<?php echo $assessment->ID; ?>" data-assessment-title="<?php echo $assessment->post_title; ?>" data-order="<?php echo $order; ?>" data-layout="<?php echo $layout; ?>" style="<?php echo ($count && $count == 1) ? '' : 'display: none'; ?>">
                    <div class="col-xs-12 col-md-5">
                        <?php $image = wp_get_attachment_image_src( get_post_thumbnail_id( $assessment->ID ), 'post-thumbnail' )[0]; ?>
                        <img src="<?php echo $image; ?>" class="img-responsive" alt="">
                    </div> 
                    <div class="col-xs-12 col-md-7">
                        <?php echo $assessment->post_content; ?>
                        <div class="input-container mt-3">
                            <div class="row">
                                <div class="col text-center">
                                    <label for="left-eye-<?php echo $assessment->ID; ?>" class="form-label">Left Eye</label>
                                    <input type="text" class="form-control" id="left-eye-<?php echo $assessment->ID; ?>">
                                </div>
                                <div class="col text-center">
                                    <label for="right-eye-<?php echo $assessment->ID; ?>" class="form-label">Right Eye</label>
                                    <input type="text" class="form-control" id="right-eye-<?php echo $assessment->ID; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php $count++; } else if ($layout && $layout == '3') { ?>
                <div class="row single-assessment" id="assessment-<?php echo $assessment->ID; ?>" data-assessment-title="<?php echo $assessment->post_title; ?>" data-order="<?php echo $order; ?>" data-layout="<?php echo $layout; ?>" style="<?php echo ($count && $count == 1) ? '' : 'display: none'; ?>">
                    <div class="col-xs-12 col-md-12">
                        <?php echo $assessment->post_content; ?>
                    </div>
                </div>
            <?php $count++; } ?>
        <?php } ?>
    </div>
    <div class="actions mt-3">
        <div class="row">
            <div class="col p-1">
                <button type="button" class="btn btn-dark w-100 back-btn" disabled style="padding-top: 0px;">Back</button>
            </div>
            <div class="col p-1">
                <button type="button" class="btn btn-dark w-100 clear-btn" style="padding-top: 0px;">Clear</button>
            </div>
            <div class="col p-1">
                <button type="button" class="btn btn-dark w-100 save-btn" style="padding-top: 0px;">Save</button>
            </div>
            <div class="col p-1">
                <button type="button" class="btn btn-dark w-100 next-btn" style="padding-top: 0px;">Next</button>
            </div>
        </div>
    </div>
</div>