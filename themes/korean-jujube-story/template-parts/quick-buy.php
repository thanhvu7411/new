<?php
/**
 * Quick-buy overlay. position:fixed so it stays in the viewport while the
 * mobile shell grows with page content.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div id="kjs-quick-buy" class="kjs-quick-buy" hidden>
	<div class="kjs-quick-buy__backdrop" data-kjs-quick-buy-close></div>
	<div class="kjs-quick-buy__dialog" role="dialog" aria-modal="true" aria-labelledby="kjs-quick-buy-title">
		<div class="kjs-quick-buy__handle" aria-hidden="true"></div>
		<div class="kjs-quick-buy__head">
			<div>
				<span class="kjs-quick-buy__eyebrow"><?php echo esc_html__( 'Đặt hàng', 'korean-jujube-story' ); ?></span>
				<h2 id="kjs-quick-buy-title"><?php echo esc_html__( 'Mua nhanh', 'korean-jujube-story' ); ?></h2>
			</div>
			<button type="button" class="kjs-quick-buy__close" data-kjs-quick-buy-close aria-label="<?php echo esc_attr__( 'Đóng', 'korean-jujube-story' ); ?>">
				<i data-lucide="x" class="w-5 h-5"></i>
			</button>
		</div>

		<div class="kjs-quick-buy__body">
			<p class="kjs-quick-buy__status" data-kjs-quick-buy-status hidden></p>

			<div class="kjs-quick-buy__product" data-kjs-quick-buy-product hidden>
				<img data-kjs-quick-buy-image src="" alt="">
				<div>
					<h3 data-kjs-quick-buy-name></h3>
					<div class="kjs-quick-buy__price" data-kjs-quick-buy-price></div>
					<div class="kjs-quick-buy__qty">
						<span><?php echo esc_html__( 'Số lượng', 'korean-jujube-story' ); ?></span>
						<div class="kjs-quick-buy__stepper">
							<button type="button" data-kjs-quick-buy-qty="-1" aria-label="<?php echo esc_attr__( 'Giảm', 'korean-jujube-story' ); ?>">−</button>
							<input type="number" min="1" step="1" value="1" data-kjs-quick-buy-qty-input inputmode="numeric">
							<button type="button" data-kjs-quick-buy-qty="1" aria-label="<?php echo esc_attr__( 'Tăng', 'korean-jujube-story' ); ?>">+</button>
						</div>
					</div>
					<p class="kjs-quick-buy__line" data-kjs-quick-buy-line></p>
				</div>
			</div>

			<p class="kjs-quick-buy__thanks" data-kjs-quick-buy-thanks hidden><?php echo esc_html__( 'Cảm ơn bạn đã đặt hàng!', 'korean-jujube-story' ); ?></p>

			<form class="kjs-quick-buy__form" data-kjs-quick-buy-form novalidate hidden>
				<h3><?php echo esc_html__( 'Thông tin mua hàng', 'korean-jujube-story' ); ?></h3>
				<div class="kjs-quick-buy__grid">
					<label>
						<span><?php echo esc_html__( 'Họ', 'korean-jujube-story' ); ?> <abbr title="<?php echo esc_attr__( 'bắt buộc', 'korean-jujube-story' ); ?>">*</abbr></span>
						<input type="text" name="last_name" autocomplete="family-name" required>
						<em data-error-for="last_name"></em>
					</label>
					<label>
						<span><?php echo esc_html__( 'Tên', 'korean-jujube-story' ); ?> <abbr title="<?php echo esc_attr__( 'bắt buộc', 'korean-jujube-story' ); ?>">*</abbr></span>
						<input type="text" name="first_name" autocomplete="given-name" required>
						<em data-error-for="first_name"></em>
					</label>
					<label>
						<span><?php echo esc_html__( 'Số điện thoại', 'korean-jujube-story' ); ?></span>
						<input type="tel" name="phone" autocomplete="tel">
						<em data-error-for="phone"></em>
					</label>
					<label>
						<span><?php echo esc_html__( 'Địa chỉ email', 'korean-jujube-story' ); ?> <abbr title="<?php echo esc_attr__( 'bắt buộc', 'korean-jujube-story' ); ?>">*</abbr></span>
						<input type="email" name="email" autocomplete="email" required>
						<em data-error-for="email"></em>
					</label>
					<label class="kjs-quick-buy__full">
						<span><?php echo esc_html__( 'Địa chỉ', 'korean-jujube-story' ); ?> <abbr title="<?php echo esc_attr__( 'bắt buộc', 'korean-jujube-story' ); ?>">*</abbr></span>
						<input type="text" name="address_1" autocomplete="address-line1" required>
						<em data-error-for="address_1"></em>
					</label>
					<label class="kjs-quick-buy__full">
						<span><?php echo esc_html__( 'Căn hộ, phòng, v.v.', 'korean-jujube-story' ); ?></span>
						<input type="text" name="address_2" autocomplete="address-line2">
					</label>
					<label>
						<span><?php echo esc_html__( 'Tỉnh/Thành phố', 'korean-jujube-story' ); ?> <abbr title="<?php echo esc_attr__( 'bắt buộc', 'korean-jujube-story' ); ?>">*</abbr></span>
						<select name="province" required>
							<option value=""><?php echo esc_html__( 'Chọn Tỉnh/Thành phố', 'korean-jujube-story' ); ?></option>
						</select>
						<em data-error-for="province"></em>
					</label>
					<label>
						<span><?php echo esc_html__( 'Xã/Phường', 'korean-jujube-story' ); ?> <abbr title="<?php echo esc_attr__( 'bắt buộc', 'korean-jujube-story' ); ?>">*</abbr></span>
						<select name="ward_code" required disabled>
							<option value=""><?php echo esc_html__( 'Chọn Xã/Phường', 'korean-jujube-story' ); ?></option>
						</select>
						<em data-error-for="ward_code"></em>
					</label>
				</div>

				<div class="kjs-quick-buy__pay" data-kjs-quick-buy-shipping-wrap hidden>
					<h3><?php echo esc_html__( 'Vận chuyển', 'korean-jujube-story' ); ?></h3>
					<div data-kjs-quick-buy-shipping></div>
				</div>

				<div class="kjs-quick-buy__pay">
					<h3><?php echo esc_html__( 'Thanh toán', 'korean-jujube-story' ); ?></h3>
					<div data-kjs-quick-buy-gateways></div>
					<em data-error-for="payment_method"></em>
				</div>

				<label class="kjs-quick-buy__terms" data-kjs-quick-buy-terms hidden>
					<input type="checkbox" name="terms" value="1">
					<span data-kjs-quick-buy-terms-text></span>
					<em data-error-for="terms"></em>
				</label>

				<p class="kjs-quick-buy__form-error" data-kjs-quick-buy-form-error hidden></p>
				<button type="submit" class="kjs-quick-buy__submit"><?php echo esc_html__( 'Đặt hàng', 'korean-jujube-story' ); ?></button>
			</form>
		</div>
	</div>
</div>
