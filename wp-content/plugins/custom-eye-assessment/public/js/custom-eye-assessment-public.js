(function( $ ) {

	var sketchpad;
	var sketchpads = [];
	var strokeValue = [];
	var currentPageID;
	
	$(document).ready(function() {
		// Initialize Page ID
		currentPageID = parseInt($(document).find(".custom-eye-assessment").data("page-id"));
		// Initialize Sketch Pad
		if ($(document).find(".assessments .single-assessment").length > 0) {
			if ($(document).find(".assessments .single-assessment").length == 1) {
				$(document).find(".next-btn").prop("disabled", true);
			} else {
				$(document).find(".save-btn").prop("disabled", true);
			}
			if ($(document).find(".assessments .single-assessment:eq(0)").data("layout") == "1") {
				var canvas = $(document).find(".assessments .single-assessment:eq(0) canvas")[0];
				sketchpad = new Atrament(canvas, {
					weight: 10,
					width: $(document).find(".assessments .single-assessment:eq(0) .col-12 .image").width() - 10,
					height: $(document).find(".assessments .single-assessment:eq(0) .col-12 .image").width() - 10,
					color: 'gray',
				});
				sketchpads.push(sketchpad);
				sketchpad.adaptiveStroke = false;
				sketchpad.recordStrokes = true;
				sketchpad.addEventListener('strokerecorded', ({ stroke }) => {
					strokeValue.push(stroke);
				});
				var localStrokeValue = window.localStorage.getItem(currentPageID + "-" + $(document).find(".assessments .single-assessment:eq(0)").attr("id"));
				if (localStrokeValue) {
					localStrokeValue = JSON.parse(localStrokeValue);
					if (localStrokeValue.length > 0) {
						localStrokeValue.forEach(element => {
							sketchpad.mode = element.mode;
							sketchpad.weight = element.weight;
							sketchpad.smoothing = element.smoothing;
							sketchpad.color = element.color;
							sketchpad.adaptiveStroke = element.adaptiveStroke;
							// don't want to modify original data
							const points = element.points.slice();
							const firstPoint = points.shift().point;
							// beginStroke moves the "pen" to the given position and starts the path
							sketchpad.beginStroke(firstPoint.x, firstPoint.y);
							let prevPoint = firstPoint;
							while (points.length > 0) {
								const point = points.shift().point;
								const { x, y } = sketchpad.draw(point.x, point.y, prevPoint.x, prevPoint.y);
								prevPoint = { x, y };
							}
							// endStroke closes the path
							sketchpad.endStroke(prevPoint.x, prevPoint.y);
						});
						$.LoadingOverlay("show");
						setTimeout(function() {
							$.LoadingOverlay("hide");
							// $(document).find(".next-btn").trigger("click");
						}, 500);
					}
				}
			}
		}
		// Resize Button Function
		$(document).on("click", ".size-btn", function() {
			var size = $(this).data("size");
			sketchpad.weight = size;
		});
		// Clear Button Function
		$(document).on("click", ".clear-btn", function() {
			var count = -1;
			$(document).find(".assessments .single-assessment").each(function() {
				var currentAssessment = $(this);
				if ($(this).is(':visible') && $(this).find("canvas").length > 0) {
					sketchpads[$(document).find(".assessments .single-assessment").index(currentAssessment)].clear();
				}
			});
		});
		// Next Button Function
		$(document).on("click", ".next-btn", function() {
			var nextContainer;
			var found = false;
			$(document).find(".assessments .single-assessment").each(function() {
				if ($(this).is(':visible') && !found) {
					var currentAssessment = $(this);
					html2canvas(currentAssessment[0]).then(function(canvas) {
						currentAssessment.attr("data-screenshot", canvas.toDataURL());
					});
					$(this).hide();
					nextContainer = $(this).next();
					if (nextContainer.hasClass("single-assessment")) {
						$(this).next().show();
						found = true;
					}
					if ( ! nextContainer.next().hasClass("single-assessment") ) {
						$(document).find(".next-btn").prop("disabled", true);
						$(document).find(".save-btn").prop("disabled", false);
					} else {
						$(document).find(".back-btn").prop("disabled", false);
					}
				}
			});
			if (nextContainer.prev().find("canvas").length > 0) {
				window.localStorage.setItem(currentPageID + "-" + nextContainer.prev().attr("id"), JSON.stringify(strokeValue));
			} else {
				if (nextContainer.prev().data("layout") == 2) {
					window.localStorage.setItem(currentPageID + "-" + "left-eye-" + nextContainer.prev().data("assessment-id"), $(document).find("#left-eye-" + nextContainer.prev().data("assessment-id")).val());
					window.localStorage.setItem(currentPageID + "-" + "right-eye-" + nextContainer.prev().data("assessment-id"), $(document).find("#right-eye-" + nextContainer.prev().data("assessment-id")).val());
				}
			}
			if (nextContainer.find("canvas").length > 0) {
				strokeValue = [];
				var canvas = nextContainer.find("canvas")[0];
				sketchpad = new Atrament(canvas, {
					weight: 10,
					width: nextContainer.find(".col-12 .image").width(),
					height: nextContainer.find(".col-12 .image").width(),
					color: 'gray',
				});
				sketchpads.push(sketchpad);
				sketchpad.adaptiveStroke = false;
				sketchpad.recordStrokes = true;
				sketchpad.addEventListener('strokerecorded', ({ stroke }) => {
					strokeValue.push(stroke);
				});
				var localStrokeValue = window.localStorage.getItem(currentPageID + "-" + nextContainer.attr("id"));
				if (localStrokeValue) {
					localStrokeValue = JSON.parse(localStrokeValue);
					if (localStrokeValue.length > 0) {
						localStrokeValue.forEach(element => {
							sketchpad.mode = element.mode;
							sketchpad.weight = element.weight;
							sketchpad.smoothing = element.smoothing;
							sketchpad.color = element.color;
							sketchpad.adaptiveStroke = element.adaptiveStroke;
							// don't want to modify original data
							const points = element.points.slice();
							const firstPoint = points.shift().point;
							// beginStroke moves the "pen" to the given position and starts the path
							sketchpad.beginStroke(firstPoint.x, firstPoint.y);
							let prevPoint = firstPoint;
							while (points.length > 0) {
								const point = points.shift().point;
								const { x, y } = sketchpad.draw(point.x, point.y, prevPoint.x, prevPoint.y);
								prevPoint = { x, y };
							}
							// endStroke closes the path
							sketchpad.endStroke(prevPoint.x, prevPoint.y);
						});
						// $(document).find(".next-btn").click();
					}
				}
				$(document).find(".clear-btn").prop("disabled", false);
			} else {
				if (nextContainer.data("layout") == 2) {
					var leftEye = window.localStorage.getItem(currentPageID + "-" + "left-eye-" + nextContainer.data("assessment-id"));
					var rightEye = window.localStorage.getItem(currentPageID + "-" + "right-eye-" + nextContainer.data("assessment-id"));
					if (leftEye && rightEye) {
						$(document).find("#left-eye-" + nextContainer.data("assessment-id")).val(leftEye);
						$(document).find("#right-eye-" + nextContainer.data("assessment-id")).val(rightEye);
						$(document).find(".next-btn").click();
					}
				}
				$(document).find(".clear-btn").prop("disabled", true);
			}
			if (nextContainer.data("layout") == 1) {
				$(document).find(".clear-btn").prop("disabled", false);
			} else {
				$(document).find(".clear-btn").prop("disabled", true);
			}
		});
		// Back Button Function
		$(document).on("click", ".back-btn", function() {
			var prevContainer;
			var found = false;
			$(document).find(".assessments .single-assessment").each(function() {
				if ($(this).is(':visible') && !found) {
					$(this).hide();
					prevContainer = $(this).prev();
					if (prevContainer.hasClass("single-assessment")) {
						$(this).prev().show();
						found = true;
					}
					$(document).find(".next-btn").prop("disabled", false);
					$(document).find(".save-btn").prop("disabled", true);
					if ( ! prevContainer.prev().hasClass("single-assessment") ) {
						$(document).find(".back-btn").prop("disabled", true);
					} else {
						$(document).find(".back-btn").prop("disabled", false);
					}
					if (prevContainer.data("layout") == 1) {
						$(document).find(".clear-btn").prop("disabled", false);
					} else {
						$(document).find(".clear-btn").prop("disabled", true);
					}
				}
			});
		});
		// Opacity Change
		$(document).on("change", ".opacity", function() {
			var opacity = parseInt($(this).val()) / 100;
			var found = false;
			$(document).find(".assessments .single-assessment").each(function() {
				if ($(this).is(':visible') && !found) {
					$(this).find("canvas").css("opacity", opacity);
					found = true;
				}
			});
		});
		// Save Button Function
		$(document).on("click", ".save-btn", function() {
			$.LoadingOverlay("show");
			var found = false;
			$(document).find(".assessments .single-assessment").each(function() {
				if ($(this).is(':visible') && !found) {
					var currentAssessment = $(this);
					if (currentAssessment.find("canvas").length > 0) {
						window.localStorage.setItem(currentPageID + "-" + currentAssessment.attr("id"), JSON.stringify(strokeValue));
					} else {
						if (currentAssessment.data("layout") == 2) {
							window.localStorage.setItem(currentPageID + "-" + "left-eye-" + currentAssessment.data("assessment-id"), $(document).find("#left-eye-" + currentAssessment.data("assessment-id")).val());
							window.localStorage.setItem(currentPageID + "-" + "right-eye-" + currentAssessment.data("assessment-id"), $(document).find("#right-eye-" + currentAssessment.data("assessment-id")).val());
						}
					}
					html2canvas(currentAssessment[0]).then(function(canvas) {
						currentAssessment.attr("data-screenshot", canvas.toDataURL());
						var resultArray = [];
						$(document).find(".assessments .single-assessment").each(function() {
							var title = $(this).data("assessment-title");
							var screenshot = $(this).data("screenshot");
							var obj = {};
							obj.title = title;
							obj.screenshot = screenshot;
							resultArray.push(obj);
						});
						var data = {
							'action': 'cea_send_assessment_data',
							'result': resultArray
						};
						// since 2.8 ajaxurl is always defined in the admin header and points to admin-ajax.php
						jQuery.post(my_ajax_object.ajax_url, data, function(response) {
							// window.localStorage.clear();
							$.LoadingOverlay("hide");
							Swal.fire(
								'Success',
								'Your assessment has been completed and emailed to your email address.',
								'success'
							).then(function() {
								// window.location.href = my_ajax_object.site_url;
							});
						});
					});
				}
			});
		});
	});

})( jQuery );
