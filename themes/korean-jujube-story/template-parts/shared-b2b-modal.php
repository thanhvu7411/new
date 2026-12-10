<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
    <div id="b2b-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-xs" onclick="closeB2BModal()"></div>
        <div class="relative bg-cream-light rounded-3xl max-w-lg w-full shadow-2xl border-2 border-champagne p-6 sm:p-8 z-10 max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-champagne/30">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-burgundy"><?php echo esc_html__( 'Liên hệ hợp tác', 'korean-jujube-story' ); ?></span>
                    <h3 id="b2b-modal-title" class="font-serif font-bold text-2xl text-burgundy mt-1"><?php echo esc_html__( 'Đăng ký làm đại lý, sỉ', 'korean-jujube-story' ); ?></h3>
                </div>
                <button type="button" onclick="closeB2BModal()" class="p-2 rounded-full bg-cream hover:bg-burgundy hover:text-white text-stone-600 transition-colors" aria-label="Đóng">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="pt-5 kjs-lamda-form">
                <?php echo kjs_render_b2b_form(); ?>
            </div>
        </div>
    </div>
    <!-- 4. Video Modal -->
