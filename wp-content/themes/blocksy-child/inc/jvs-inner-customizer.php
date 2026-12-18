<?php
/**
 * JVS Inner Page Header Customizer Settings.
 *
 * Adds "Header trang con (JVS)" under Appearance -> Customize so admins can
 * upload background images for Solutions (/giai-phap/) and Projects (/du-an/).
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Sanitize header text tone choice.
 */
function jvs_sanitize_page_head_tone($value)
{
	return in_array($value, array('light', 'dark'), true) ? $value : 'light';
}

/**
 * Register Customizer section & controls for inner page headers.
 */
add_action('customize_register', function ($wp_customize) {
	$wp_customize->add_section('jvs_page_head_customizer', array(
		'title'       => __('Header trang con (JVS)', 'blocksy-child'),
		'description' => __('Chọn ảnh nền cho phần tiêu đề & breadcrumb ở các trang Giải pháp, Dự án, Tin tức và Liên hệ. Để trống nếu muốn giữ nền xám mặc định.', 'blocksy-child'),
		'priority'    => 155,
	));

	$bg_controls = array(
		'solutions' => __('Ảnh nền trang Giải pháp', 'blocksy-child'),
		'projects'  => __('Ảnh nền trang Dự án (và Chi tiết dự án)', 'blocksy-child'),
		'services'  => __('Ảnh nền trang Dịch vụ', 'blocksy-child'),
		'news'      => __('Ảnh nền trang Tin tức', 'blocksy-child'),
		'contact'   => __('Ảnh nền trang Liên hệ', 'blocksy-child'),
	);

	foreach ($bg_controls as $key => $label) {
		$setting_id = "jvs_page_head_{$key}_bg";
		$wp_customize->add_setting($setting_id, array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		));
		$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, $setting_id, array(
			'label'   => $label,
			'section' => 'jvs_page_head_customizer',
		)));
	}

	$wp_customize->add_setting('jvs_page_head_default_bg', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	));
	$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'jvs_page_head_default_bg', array(
		'label'       => __('Ảnh nền mặc định (dự phòng)', 'blocksy-child'),
		'description' => __('Áp dụng nếu trang Giải pháp hoặc Dự án chưa chọn ảnh riêng.', 'blocksy-child'),
		'section'     => 'jvs_page_head_customizer',
	)));

	$wp_customize->add_setting('jvs_page_head_text_tone', array(
		'default'           => 'light',
		'sanitize_callback' => 'jvs_sanitize_page_head_tone',
	));
	$wp_customize->add_control('jvs_page_head_text_tone', array(
		'label'       => __('Tông chữ khi có ảnh nền', 'blocksy-child'),
		'description' => __('Chỉ áp dụng khi đã chọn ảnh nền.', 'blocksy-child'),
		'section'     => 'jvs_page_head_customizer',
		'type'        => 'select',
		'choices'     => array(
			'light' => __('Chữ trắng + lớp phủ tối mờ (hợp với ảnh tối/ảnh chụp)', 'blocksy-child'),
			'dark'  => __('Chữ tối + lớp phủ sáng mờ (hợp với ảnh nền sáng)', 'blocksy-child'),
		),
	));

	$wp_customize->add_setting('jvs_nav_show_services', array(
		'default'           => false,
		'sanitize_callback' => 'rest_sanitize_boolean',
	));
	$wp_customize->add_control('jvs_nav_show_services', array(
		'label'       => __('Hiển thị mục "Dịch vụ" trên menu chính', 'blocksy-child'),
		'description' => __('Bỏ chọn để ẩn liên kết Dịch vụ khỏi thanh điều hướng đầu trang.', 'blocksy-child'),
		'section'     => 'jvs_page_head_customizer',
		'type'        => 'checkbox',
	));
});

/**
 * Build HTML attributes for inner page header sections.
 *
 * @param string $context    'solutions' | 'projects' | 'services' | 'news' | 'contact' | 'default'
 * @param string $base_class Base CSS class (e.g. 'jvs-page-head', 'jvs-news-head', 'jvs-contact__intro').
 * @return string Escaped HTML attributes string.
 */
function jvs_get_page_head_attrs($context = 'default', $base_class = 'jvs-page-head')
{
	$bg_url = '';
	if (in_array($context, array('solutions', 'projects', 'services', 'news', 'contact'), true)) {
		$bg_url = trim((string) get_theme_mod("jvs_page_head_{$context}_bg", ''));
	}
	if ($bg_url === '') {
		$bg_url = trim((string) get_theme_mod('jvs_page_head_default_bg', ''));
	}

	$classes = array($base_class);
	$style   = '';

	if ($bg_url !== '') {
		$tone      = jvs_sanitize_page_head_tone(get_theme_mod('jvs_page_head_text_tone', 'light'));
		$classes[] = 'jvs-head-has-bg';
		$classes[] = 'is-tone-' . $tone;
		$style     = '--jvs-page-head-bg: url("' . esc_url($bg_url) . '");';
	}

	$attrs = 'class="' . esc_attr(implode(' ', $classes)) . '"';
	if ($style !== '') {
		$attrs .= ' style="' . esc_attr($style) . '"';
	}

	return $attrs;
}
