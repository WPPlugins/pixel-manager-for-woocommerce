<?php
/**
 * @since      1.0.0
 * Description: Footer
 */
if ( ! class_exists( 'PMW_Footer' ) ) {
	class PMW_Footer {	
		public function __construct( ){
			add_action('pmw_footer',array($this, 'before_end_footer'));
		}	
		public function before_end_footer(){ 
			?>
								<div class="pmw_rate_us_footer">
				      		<a class="pmw-rate-us" href="<?php echo esc_url_raw("https://wordpress.org/support/plugin/pixel-manager-for-woocommerce/reviews/"); ?>" target="_blank"><?php echo esc_attr__('Could you please take a moment to share your experience with Pixel Tag Manager on WordPress.org? Your feedback will greatly contribute to our growth and development.', 'pixel-manager-for-woocommerce'); ?><img src="<?php echo esc_url_raw(PIXEL_MANAGER_FOR_WOOCOMMERCE_URL."/admin/images/rate-us.png"); ?>" alt="rate-us" /></a>
				      	</div>
							</div>							
						</div>
					</section>
				</main>
				<div id="pmw_form_message" class="toaster-bottom"></div>
				<div id="pmw_loader"></div>
			</div>
			<?php
		}
	}
}
new PMW_Footer();