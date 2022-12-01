<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       
 * @since      1.0.0
 *
 * @package    Pixel_Manager_For_Woocommerce
 * @package    Pixel_Manager_For_Woocommerce/admin/partials
 * Pixel Tag Manager For Woocommerce
 */

if(!defined('ABSPATH')){
	exit; // Exit if accessed directly
}
if(!class_exists('PMW_PixelsFreeVsPro')){
	class PMW_PixelsFreeVsPro extends PMW_AdminHelper{
    protected $api_store;
    protected $is_pro_version;
    public function __construct( ) {
      $this->api_store = (object)$this->get_pmw_api_store();
      $this->is_pro_version = $this->pmw_is_pro_version($this->api_store);           
      $this->req_int();
      $this->load_html();
    }
    public function req_int(){
    }
    protected function load_html(){
      $this->page_html();
      $this->page_js();
    }

    /**
     * Page HTML
     **/
    protected function page_html(){
      //echo $this->get_store_id();
      ?>
      <div class="pmw_form-wrapper pmw_form-wrapper_freevsprow pmw_form-row">
        <div class="pmw_form-group pmw_freevsprow">
          <div class="pricing-plan mb-3">
            <h2><?php esc_attr_e('Yearly Plans','pixel-manager-for-woocommerce'); ?></h2>
            <div class="pmw_row text-center mb-5 align-items-end">
              <!-- Pricing Table-->
              <div class="pmw_col-4">
                <div class="bg-white p-5 rounded-lg shadow">
                  <h2 class="h6 text-uppercase font-weight-bold mb-4"><?php esc_attr_e('FREE','pixel-manager-for-woocommerce'); ?></h2>
                  <div class="price_allow_site"><?php esc_attr_e('1 active website','pixel-manager-for-woocommerce'); ?></div>
                  <h2 class="h1 font-weight-bold"><?php esc_attr_e('FREE','pixel-manager-for-woocommerce'); ?><span class="text-small font-weight-normal ml-2"> </span></h2>
                  <div class="custom-separator my-3 mx-auto bg-primary"></div>
                  <ul>
                    <li><?php esc_attr_e('Use on 1 Site','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Only 2 pixels from the below list','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Microsoft Ads Pixel (Bing Ads Pixel)','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Remarketing and Dynamic remarketing tracking for Microsoft Ads','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Facebook Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Pinterest Pixel Tracking','pixel-manager-for-woocommerce'); ?>
                    <li><?php esc_attr_e('Snapchat Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Twitter Ads Pixel tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('TikTok Ads Pixel tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Basic Support','pixel-manager-for-woocommerce'); ?></li>
                  </ul>
                </div>
              </div>
              <!-- END -->
              <div class="pmw_col-4">
                <div class="bg-white p-5 rounded-lg shadow">
                  <h2 class="h6 text-uppercase font-weight-bold mb-4"><?php esc_attr_e('BUSINESS','pixel-manager-for-woocommerce'); ?></h2>
                  <div class="price_allow_site"><?php esc_attr_e('1 active website','pixel-manager-for-woocommerce'); ?></div>
                  <h2 class="h1 font-weight-bold">$49<span class="text-small font-weight-normal ml-2"> / year</span></h2>
                  <div class="custom-separator my-3 mx-auto bg-primary"></div>
                  <p><span style="padding:4px 5px;display: block;font-size: 24px;"><?php esc_attr_e('$59 OFF','pixel-manager-for-woocommerce'); ?></span><span style="background-color:#FF1616; color:#fff; padding:4px 5px;"><?php esc_attr_e('ONE MONTH FREE','pixel-manager-for-woocommerce'); ?></span></p>
                  <ul>
                    <li><strong><?php esc_attr_e('Everything in FREE, and','pixel-manager-for-woocommerce'); ?></strong></li>
                    <li><?php esc_attr_e('Use on 1 Site','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('The all-important eCommerce event tracking supports all pixels','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Microsoft Ads Pixel (Bing Ads Pixel)','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Remarketing and Dynamic remarketing tracking for Microsoft Ads','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Facebook Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Pinterest Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Snapchat Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Twitter Ads Pixel tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('TikTok Ads Pixel tracking - Supported to track the ROAS Ad spend','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Premium Support','pixel-manager-for-woocommerce'); ?></li>
                  </ul>
                  <a target="_blank" href="<?php echo esc_url_raw($this->get_pmw_website_link().'checkout/?product=pixel-tag-manager-for-woocommerce&plan=172&utm_source=Plugin+WordPress+Screen&utm_medium=BUSINESS+Yearly&m_campaign=Upsell+at+PixelTagManager+Plugin'); ?>" class="pmw_btn pmw_btn-fill pay-subscription"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                </div>
              </div>
              <!-- END -->
              <div class="pmw_col-4">
                <div class="bg-white p-5 rounded-lg shadow">
                  <h2 class="h6 text-uppercase font-weight-bold mb-4"><?php esc_attr_e('ENTERPRISE','pixel-manager-for-woocommerce'); ?></h2>
                  <div class="price_allow_site"><?php esc_attr_e('5 active  websites','pixel-manager-for-woocommerce'); ?></div>
                  <h2 class="h1 font-weight-bold">$149<span class="text-small font-weight-normal ml-2"> / year</span></h2>
                  <div class="custom-separator my-3 mx-auto bg-primary"></div>
                  <p><span style="padding:4px 5px;display: block;font-size: 24px;"><?php esc_attr_e('$151 OFF','pixel-manager-for-woocommerce'); ?></span></p>
                  <ul>
                    <li><strong><?php esc_attr_e('Everything in FREE, and ','pixel-manager-for-woocommerce'); ?></strong></li>
                    <li><?php esc_attr_e('Use on 5 Sites','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('The all-important eCommerce event tracking supports all pixels','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Microsoft Ads Pixel (Bing Ads Pixel)','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Remarketing and Dynamic remarketing tracking for Microsoft Ads','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Facebook Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Pinterest Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Snapchat Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Twitter Ads Pixel tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('TikTok Ads Pixel tracking - Supported to track the ROAS Ad spend','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Premium Support','pixel-manager-for-woocommerce'); ?></li>
                  </ul>
                  <a target="_blank" href="<?php echo esc_url_raw($this->get_pmw_website_link().'checkout/?product=pixel-tag-manager-for-woocommerce&plan=174&utm_source=Plugin+WordPress+Screen&utm_medium=ENTERPRISE+Yearly&m_campaign=Upsell+at+PixelTagManager+Plugin'); ?>" class="pmw_btn pmw_btn-fill pay-subscription"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                </div>
              </div>
              <!-- END -->
            </div>
            <h2><?php esc_attr_e('Monthly Plans','pixel-manager-for-woocommerce'); ?></h2>
            <div class="pmw_row text-center align-items-end">
              <div class="pmw_col-4">
                <div class="bg-white p-5 rounded-lg shadow">
                  <h2 class="h6 text-uppercase font-weight-bold mb-4"><?php esc_attr_e('BUSINESS','pixel-manager-for-woocommerce'); ?></h2>
                  <div class="price_allow_site"><?php esc_attr_e('1 active website','pixel-manager-for-woocommerce'); ?></div>
                  <h2 class="h1 font-weight-bold">$9<span class="text-small font-weight-normal ml-2"> / month</span></h2>
                  <div class="custom-separator my-3 mx-auto bg-primary"></div>
                  <p><span style="background-color:#FF1616; color:#fff; padding:4px 5px;"><?php esc_attr_e('ONE MONTH FREE','pixel-manager-for-woocommerce'); ?></span></p>
                  <ul>
                    <li><strong><?php esc_attr_e('Everything in FREE, and ','pixel-manager-for-woocommerce'); ?></strong></li>
                    <li><?php esc_attr_e('Use on 1 Site','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('The all-important eCommerce event tracking supports all pixels','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Microsoft Ads Pixel (Bing Ads Pixel)','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Remarketing and Dynamic remarketing tracking for Microsoft Ads','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Facebook Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Pinterest Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Snapchat Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Twitter Ads Pixel tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('TikTok Ads Pixel tracking - Supported to track the ROAS Ad spend','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Premium Support','pixel-manager-for-woocommerce'); ?></li>
                  </ul>
                  <a target="_blank" href="<?php echo esc_url_raw($this->get_pmw_website_link().'checkout/?product=pixel-tag-manager-for-woocommerce&plan=95&utm_source=Plugin+WordPress+Screen&utm_medium=BUSINESS+Monthly&m_campaign=Upsell+at+PixelTagManager+Plugin'); ?>" class="pmw_btn pmw_btn-fill pay-subscription"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                </div>
              </div>
              <!-- END -->
              <div class="pmw_col-4">
                <div class="bg-white p-5 rounded-lg shadow">
                  <h2 class="h6 text-uppercase font-weight-bold mb-4"><?php esc_attr_e('ENTERPRISE','pixel-manager-for-woocommerce'); ?></h2>
                  <div class="price_allow_site"><?php esc_attr_e('5 active  websites','pixel-manager-for-woocommerce'); ?></div>
                  <h2 class="h1 font-weight-bold">$25<span class="text-small font-weight-normal ml-2"> / month</span></h2>
                  <div class="custom-separator my-3 mx-auto bg-primary"></div>
                  <p><span style="padding:4px 5px;display: block;font-size: 24px;"><?php esc_attr_e('$20 OFF','pixel-manager-for-woocommerce'); ?></span></p>
                  <ul>
                    <li><strong><?php esc_attr_e('Everything in FREE, and ','pixel-manager-for-woocommerce'); ?></strong></li>
                    <li><?php esc_attr_e('Use on 5 Sites','pixel-manager-for-woocommerce'); ?>
                    <li><?php esc_attr_e('The all-important eCommerce event tracking supports all pixels','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Microsoft Ads Pixel (Bing Ads Pixel)','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Remarketing and Dynamic remarketing tracking for Microsoft Ads','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Facebook Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Pinterest Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Snapchat Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Twitter Ads Pixel tracking','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('TikTok Ads Pixel tracking - Supported to track the ROAS Ad spend','pixel-manager-for-woocommerce'); ?></li>
                    <li><?php esc_attr_e('Premium Support','pixel-manager-for-woocommerce'); ?></li>
                  </ul>
                  <a target="_blank" href="<?php echo esc_url_raw($this->get_pmw_website_link().'checkout/?product=pixel-tag-manager-for-woocommerce&plan=96&utm_source=Plugin+WordPress+Screen&utm_medium=ENTERPRISE+Monthly&m_campaign=Upsell+at+PixelTagManager+Plugin');?>" class="pmw_btn pmw_btn-fill pay-subscription"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                </div>
              </div>
              <!-- END -->
            </div>
          </div>
          <div class=""><?php esc_attr_e('Reach out to us for any questions about pricings and support send an email to "support@growcommerce.io"','pixel-manager-for-woocommerce'); ?></div>
        </div>
      </div>
      <?php
    }
    /**
     * Page JS
     **/
    protected function page_js(){
    }
	}
}