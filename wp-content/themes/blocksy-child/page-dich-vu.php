<?php
/**
 * Template for the Services page (/dich-vu/).
 *
 * Renders Gutenberg page content when edited in WP Admin -> Pages -> Dịch vụ,
 * or falls back to JVS default B2B service packages, deployment process, and CTA.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header();
?>
<div class="jvs-inner-page">
	<section <?php echo jvs_get_page_head_attrs('services'); ?>>
		<div class="jvs-container">
			<nav class="jvs-breadcrumb" aria-label="Đường dẫn trang">
				<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
				<span aria-hidden="true">/</span>
				<span class="jvs-breadcrumb-current" aria-current="page">Dịch vụ</span>
			</nav>
			<h1 class="jvs-h1"><?php echo esc_html(get_the_title() ?: 'Dịch vụ kỹ thuật & triển khai B2B'); ?></h1>
		</div>
	</section>

	<?php
	$has_custom_blocks = false;
	if (have_posts()) {
		the_post();
		$raw_content = trim((string) get_the_content());
		if ($raw_content !== '') {
			$has_custom_blocks = true;
			the_content();
		}
	}

	if (!$has_custom_blocks) :
		$jvs_contact_url = home_url('/lien-he/');
		$jvs_services = array(
			array(
				'num'      => '01',
				'category' => 'KHẢO SÁT & TƯ VẤN',
				'title'    => 'Khảo sát mặt bằng & thiết kế cấu hình thiết bị',
				'desc'     => 'Đội ngũ kỹ sư JVS khảo sát thực tế phòng học, hội trường và văn phòng để đề xuất phương án thiết bị phù hợp ngân sách, công năng và tiêu chuẩn kỹ thuật.',
			),
			array(
				'num'      => '02',
				'category' => 'THI CÔNG & TÍCH HỢP',
				'title'    => 'Lắp đặt trọn gói, hiệu chỉnh & bàn giao vận hành',
				'desc'     => 'Triển khai thi công đồng bộ hạ tầng trình chiếu, âm thanh, mạng và thiết bị văn phòng; kiểm thử toàn diện và đào tạo nhân sự vận hành trước khi nghiệm thu.',
			),
			array(
				'num'      => '03',
				'category' => 'BẢO HÀNH CHÍNH HÃNG',
				'title'    => 'Bảo hành ủy quyền & cung cấp linh kiện chuẩn hãng',
				'desc'     => 'Tiếp nhận và xử lý bảo hành trực tiếp theo tiêu chuẩn của Boxlight, Eiki, IQ, Plustek, Magitech, Ricoh với linh kiện thay thế chính hãng, minh bạch quy trình.',
			),
			array(
				'num'      => '04',
				'category' => 'BẢO TRÌ & HỖ TRỢ',
				'title'    => 'Bảo trì định kỳ & hỗ trợ kỹ thuật tận nơi',
				'desc'     => 'Cung cấp gói bảo trì định kỳ, vệ sinh quang học, cập nhật firmware và hỗ trợ kỹ thuật nhanh chóng cho trường học, cơ quan và doanh nghiệp.',
			),
		);
		?>
		<section class="jvs-section jvs-bg-white" aria-label="Danh mục dịch vụ JVS">
			<div class="jvs-container">
				<div class="jvs-sol-ed-grid">
					<?php foreach ($jvs_services as $srv) : ?>
						<article class="jvs-sol-ed-item">
							<div class="jvs-sol-ed-aside" aria-hidden="true">
								<span class="jvs-sol-ed-aside__label">Dịch vụ</span>
								<span class="jvs-sol-ed-aside__line"></span>
								<span class="jvs-sol-ed-aside__num"><?php echo esc_html($srv['num']); ?></span>
							</div>

							<div class="jvs-sol-ed-body">
								<span class="jvs-sol-ed-cat"><?php echo esc_html($srv['category']); ?></span>
								<h2 class="jvs-sol-ed-title"><?php echo esc_html($srv['title']); ?></h2>
								<p class="jvs-sol-ed-desc"><?php echo esc_html($srv['desc']); ?></p>
								<div class="jvs-sol-ed-footer">
									<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-link">Yêu cầu hỗ trợ &rarr;</a>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
		echo do_shortcode('[jvs_solutions_process]');
		echo do_shortcode('[jvs_inner_cta_band]');
	endif;
	?>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer();
