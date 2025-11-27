	<!-- Footer -->
	<footer class="bg11">
		<div class="container">
			<div class="row">
				<div class="col-sm-6 col-lg-3 p-b-50">
					<h4 class="cl0 p-b-30">
						E-Mading Digital
					</h4>

					<p class="f1-s-1 cl11 p-b-16">
						Platform digital untuk berbagi informasi, prestasi, dan karya siswa. Mari bersama membangun komunitas sekolah yang lebih informatif dan kreatif.
					</p>

					<p class="f1-s-1 cl11">
						Hubungi kami untuk informasi lebih lanjut tentang platform E-Mading Digital.
					</p>
				</div>

				<div class="col-sm-6 col-lg-3 p-b-50">
					<h4 class="cl0 p-b-30">
						Kategori
					</h4>

					<ul>
						<li class="p-b-6">
							<a href="category.php?kategori=prestasi" class="f1-s-1 cl11 hov-cl10 trans-03">
								Prestasi
							</a>
						</li>

						<li class="p-b-6">
							<a href="category.php?kategori=kegiatan" class="f1-s-1 cl11 hov-cl10 trans-03">
								Kegiatan
							</a>
						</li>

						<li class="p-b-6">
							<a href="category.php?kategori=opini" class="f1-s-1 cl11 hov-cl10 trans-03">
								Opini
							</a>
						</li>

						<li class="p-b-6">
							<a href="category.php?kategori=informasi" class="f1-s-1 cl11 hov-cl10 trans-03">
								Informasi
							</a>
						</li>


					</ul>
				</div>

				<div class="col-sm-6 col-lg-3 p-b-50">
					<h4 class="cl0 p-b-30">
						Menu Utama
					</h4>

					<ul>
						<li class="p-b-6">
							<a href="index.php" class="f1-s-1 cl11 hov-cl10 trans-03">
								Beranda
							</a>
						</li>

						<li class="p-b-6">
							<a href="about.php" class="f1-s-1 cl11 hov-cl10 trans-03">
								Tentang
							</a>
						</li>

						<li class="p-b-6">
							<a href="contact.php" class="f1-s-1 cl11 hov-cl10 trans-03">
								Kontak
							</a>
						</li>

						<li class="p-b-6">
							<a href="login.php" class="f1-s-1 cl11 hov-cl10 trans-03">
								Login
							</a>
						</li>
					</ul>
				</div>


		<div class="bg3">
			<div class="container">
				<div class="flex-sb-c p-t-22 p-b-22">
					<div class="p-t-5 p-b-5">
						<p class="f1-s-1 cl0 txt-center">
							Copyright &copy; <?php echo date('Y'); ?> E-Mading Digital. All rights reserved.
						</p>
					</div>

					<div class="p-t-5 p-b-5 size-w-0 flex-wr-e-c">
						<a href="#" class="f1-s-1 cl0 p-r-20 hov-cl10 trans-03">
							Privacy Policy
						</a>

						<a href="#" class="f1-s-1 cl0 p-r-20 hov-cl10 trans-03">
							Terms of Service
						</a>

						<a href="#" class="f1-s-1 cl0 hov-cl10 trans-03">
							Support
						</a>
					</div>
				</div>
			</div>
		</div>
	</footer>

	<!-- Back to top -->
	<div class="btn-back-to-top" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="zmdi zmdi-chevron-up"></i>
		</span>
	</div>

<!--===============================================================================================-->	
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/animsition/js/animsition.min.js"></script>
<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
<!--===============================================================================================-->
	<script src="js/main.js"></script>
	<script>
		// Script untuk navbar
		$(document).ready(function() {
			// Handle submenu toggle
			$('.has-submenu > a').click(function(e) {
				if ($(window).width() <= 991) {
					e.preventDefault();
					$(this).siblings('.sub-menu').slideToggle();
				}
			});

			// Active menu based on current page
			var currentPage = window.location.pathname.split('/').pop();
			$('.main-menu li a').each(function() {
				var linkPage = $(this).attr('href');
				if (linkPage === currentPage) {
					$(this).parent().addClass('main-menu-active');
				}
			});
		});
	</script>

</body>
</html>