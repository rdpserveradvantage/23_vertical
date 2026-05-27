</div>
<!--end page wrapper -->
<!--start overlay-->
<div class="overlay toggle-icon"></div>
<!--end overlay-->
<!--Start Back To Top Button--> <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
<!--End Back To Top Button-->
<!-- <footer class="page-footer">
			<p class="mb-0">Copyright © 2023. All right reserved.</p>
		</footer> -->
</div>
<!--end wrapper-->







<!-- User Preference  -->

<script>

	$(document).ready(function () {
		$('input[name="flexRadioDefault"]').change(function () {
			var selectedId = $(this).attr('id');
			$.ajax({
				url: '<?php echo $base_url; ?>update_user_preference.php',
				type: 'POST',
				data: {
					userId: '<?php echo $_SESSION['userid']; ?>',
					preference: selectedId,
					mode:'theme'
				},
				success: function (response) {
					console.log("Preference saved successfully:", response);
				},
				error: function (xhr, status, error) {
					console.error("Error saving preference:", error);
				}
			});
		});


		$(document).on('click', '.indigator.headerColor', function () {
			var selectedId = $(this).attr('id');

			$.ajax({
				url: '<?php echo $base_url; ?>update_user_preference.php',
				type: 'POST',
				data: {
					userId: '<?php echo $_SESSION['userid']; ?>',
					preference: selectedId,
					mode:'header'

				},
				success: function (response) {
					console.log("Preference saved successfully:", response);
				},
				error: function (xhr, status, error) {
					console.error("Error saving preference:", error);
				}
			});

		});

		$(document).on('click', '.indigator.sidebarcolor', function () {
			var selectedId = $(this).attr('id');

			$.ajax({
				url: '<?php echo $base_url; ?>update_user_preference.php',
				type: 'POST',
				data: {
					userId: '<?php echo $_SESSION['userid']; ?>',
					preference: selectedId,
					mode:'sidebar'

				},
				success: function (response) {
					console.log("Preference saved successfully:", response);
				},
				error: function (xhr, status, error) {
					console.error("Error saving preference:", error);
				}
			});

		});
		
	});

</script>
<!-- End User Preference -->
<!-- search modal -->
<div class="modal" id="SearchModal" tabindex="-1">
	<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-md-down">
		<div class="modal-content">
			<div class="modal-header gap-2">
				<div class="position-relative popup-search w-100">
					<input class="form-control form-control-lg ps-5 border border-3 border-primary" type="search"
						placeholder="Search">
					<span class="position-absolute top-50 search-show ms-3 translate-middle-y start-0 top-50 fs-4"><i
							class='bx bx-search'></i></span>
				</div>
				<button type="button" class="btn-close d-md-none" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="search-list">
					<p class="mb-1">Html Templates</p>
					<div class="list-group">
						<a href="javascript:;"
							class="list-group-item list-group-item-action active align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-angular fs-4'></i>Best Html Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-vuejs fs-4'></i>Html5 Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-magento fs-4'></i>Responsive Html5 Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-shopify fs-4'></i>eCommerce Html Templates</a>
					</div>
					<p class="mb-1 mt-3">Web Designe Company</p>
					<div class="list-group">
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-windows fs-4'></i>Best Html Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-dropbox fs-4'></i>Html5 Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-opera fs-4'></i>Responsive Html5 Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-wordpress fs-4'></i>eCommerce Html Templates</a>
					</div>
					<p class="mb-1 mt-3">Software Development</p>
					<div class="list-group">
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-mailchimp fs-4'></i>Best Html Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-zoom fs-4'></i>Html5 Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-sass fs-4'></i>Responsive Html5 Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-vk fs-4'></i>eCommerce Html Templates</a>
					</div>
					<p class="mb-1 mt-3">Online Shoping Portals</p>
					<div class="list-group">
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-slack fs-4'></i>Best Html Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-skype fs-4'></i>Html5 Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-twitter fs-4'></i>Responsive Html5 Templates</a>
						<a href="javascript:;"
							class="list-group-item list-group-item-action align-items-center d-flex gap-2 py-1"><i
								class='bx bxl-vimeo fs-4'></i>eCommerce Html Templates</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- end search modal -->




<script src="<?php echo BASE_URL; ?>/assets/js/bootstrap.bundle.min.js"></script>
<!--plugins-->
<!-- <script src="./assets/js/jquery.min.js"></script> -->
<script src="<?php echo BASE_URL; ?>/assets/plugins/simplebar/js/simplebar.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/plugins/metismenu/js/metisMenu.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/plugins/chartjs/js/chart.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/plugins/sparkline-charts/jquery.sparkline.min.js"></script>
<!--notification js -->
<script src="<?php echo BASE_URL; ?>/assets/plugins/notifications/js/lobibox.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/plugins/notifications/js/notifications.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/index3.js"></script>
<!--app JS-->
<script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>


<script>
	//    $(document).ready(function() {
	//     $('input[type="text"], input[type="date"], textarea, select').addClass('form-control form-control-sm mb-3');
	// });
</script>

</body>

</html>