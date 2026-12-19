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
    public function __construct( ) {           
      //$this->req_int();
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
      ?>
      <div class="pmw_form-wrapper pmw_form-wrapper_freevsprow pmw_form-row">
        <div class="pmw_form-group pmw_freevsprow">
          <div class="pmw-pricing-plan mb-5">
            
            <div class="sidebar-banner banner-horizontal">
              <!-- Ambient floating shapes -->
              <div class="banner-shape banner-shape-1"></div>
              <div class="banner-shape banner-shape-2"></div>
              <div class="banner-shape banner-shape-3"></div>
              <div class="banner-inner">
                <div class="col-left">
                  <!-- Live badge -->
                  <div class="banner-badge">
                    <span class="badge-dot"></span>
                    <?php echo esc_attr__('Limited Time Offer', 'pixel-manager-for-woocommerce'); ?>
                  </div>
                  <!-- Price highlight -->
                  <div class="banner-price">
                    <div class="price-tile"><sup>$</sup>5</div>
                    <div class="price-meta">
                      <span class="price-label"><?php echo esc_attr__('Starting at just', 'pixel-manager-for-woocommerce'); ?></span>
                      <span class="price-plans"><?php echo esc_attr__('Business & other eligible plans', 'pixel-manager-for-woocommerce'); ?></span>
                    </div>
                  </div>
                  <!-- Headline -->
                  <h2 class="banner-headline">
                    <?php echo esc_attr__('Power Up Your', 'pixel-manager-for-woocommerce'); ?><br>
                    <span class="gradient-text"><?php echo esc_attr__('eCommerce Tracking', 'pixel-manager-for-woocommerce'); ?></span>
                  </h2>
                  <!-- Subtext -->
                  <p class="banner-subtext">
                    <?php echo esc_attr__('Get complete access to powerful eCommerce tracking, conversion tracking, and marketing integrations at an affordable price.', 'pixel-manager-for-woocommerce'); ?>
                  </p>
                  <!-- Stats strip -->
                  <div class="banner-stats">
                    <div class="stat-item">
                      <div class="stat-value"><?php echo esc_attr__('4K+', 'pixel-manager-for-woocommerce'); ?></div>
                      <div class="stat-label"><?php echo esc_attr__('Users', 'pixel-manager-for-woocommerce'); ?></div>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                      <div class="stat-value">5★</div>
                      <div class="stat-label"><?php echo esc_attr__('Rating', 'pixel-manager-for-woocommerce'); ?></div>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                      <div class="stat-value">15d</div>
                      <div class="stat-label"><?php echo esc_attr__('Money-back', 'pixel-manager-for-woocommerce'); ?></div>
                    </div>
                  </div>
                </div>
                <div class="col-right">
                  <!-- Features -->
                  <ul class="banner-features">
                    <li>
                      <span class="feature-check">
                        <svg viewBox="0 0 12 12">
                          <polyline points="2,6 5,9 10,3"/>
                        </svg>
                      </span>
                      <?php echo esc_attr__('eCommerce Event Automation', 'pixel-manager-for-woocommerce'); ?>
                    </li>
                    <li>
                      <span class="feature-check">
                        <svg viewBox="0 0 12 12">
                          <polyline points="2,6 5,9 10,3"/>
                        </svg>
                      </span>
                      <?php echo esc_attr__('Complete GA4 Setup & Form Tracking', 'pixel-manager-for-woocommerce'); ?>
                    </li>
                    <li>
                      <span class="feature-check">
                        <svg viewBox="0 0 12 12">
                          <polyline points="2,6 5,9 10,3"/>
                        </svg>
                      </span>
                      <?php echo esc_attr__('Google Ads Conversion + Enhanced & Remarketing', 'pixel-manager-for-woocommerce'); ?>
                    </li>
                    <li>
                      <span class="feature-check">
                        <svg viewBox="0 0 12 12">
                          <polyline points="2,6 5,9 10,3"/>
                        </svg>
                      </span>
                      <?php echo esc_attr__('Facebook, TikTok & Pinterest Pixel with Conversion API Integration', 'pixel-manager-for-woocommerce'); ?>
                    </li>
                    <li>
                      <span class="feature-check">
                        <svg viewBox="0 0 12 12">
                          <polyline points="2,6 5,9 10,3"/>
                        </svg>
                      </span>
                      <?php echo esc_attr__('Snapchat, X & Microsoft Bing Ads Pixel', 'pixel-manager-for-woocommerce'); ?>
                    </li>
                    
                    <li>
                      <span class="feature-check">
                        <svg viewBox="0 0 12 12">
                          <polyline points="2,6 5,9 10,3"/>
                        </svg>
                      </span>
                      <?php echo esc_attr__('24/6 priority support', 'pixel-manager-for-woocommerce'); ?>
                    </li>
                  </ul>
                  <!-- Countdown timer -->
                  <div class="banner-divider">
                    <div class="divider-line"></div>
                    <div class="banner-timer">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12,6 12,12 16,14"/>
                      </svg>
                      <?php echo esc_attr__('Offer Ending', 'pixel-manager-for-woocommerce'); ?> <span class="timer-display" id="countdown">Soon</span>
                    </div>
                    <div class="divider-line"></div>
                  </div>
                  <!-- CTA button -->
                  <a href="#pmw-pricing-plans" class="banner-cta pmw-scroll-to-plans">
                  <?php echo esc_attr__('Explore Plans – Starting at $5 →', 'pixel-manager-for-woocommerce'); ?>
                  </a>
                  <!-- Secondary link -->
                  <a target="_blank" href="<?php echo esc_url('https://growcommerce.io/product/pixel-tag-manager-for-woocommerce/'); ?>" class="banner-secondary">
                  <?php echo esc_attr__('View all plans &amp; features', 'pixel-manager-for-woocommerce'); ?>
                  </a>
                </div>

              </div>
            </div>

            <br>
            <div class="switch-wrapper" id="pmw-pricing-plans">
              <input id="monthly" value="monthly" type="radio" name="plans_type" checked="">
              <input id="yearly" value="yearly" type="radio" name="plans_type">
              <label for="monthly"><?php esc_attr_e('Monthly','pixel-manager-for-woocommerce'); ?></label>
              <label for="yearly"><?php esc_attr_e('Yearly','pixel-manager-for-woocommerce'); ?></label>
                            
              <span class="highlighter"></span>
            </div>
            <div class="pmw_row text-center mb-5 yearly">
              <!-- Pricing Table-->
              <div class="pmw_col-4">
                <div class="bg-white p-2 rounded-lg shadow">
                  <?php /*<div class="pmw-one-month-free">
                    <span style="background-color:#2271b1; color:#fff; margin-top:5px; padding:3px 12px;"><?php esc_attr_e('ONE MONTH FREE','pixel-manager-for-woocommerce'); ?></span><br>
                    <span class="text-small font-weight-bold"><?php esc_attr_e('No payment required','pixel-manager-for-woocommerce'); ?></span>
                  </div> */ ?>
                  <h2 class="h6 text-uppercase font-weight-bold mb-4"><?php esc_attr_e('BUSINESS','pixel-manager-for-woocommerce'); ?></h2>
                  <span class="pmw-christmas-offer__badge"><?php esc_attr_e('Save 35%','pixel-manager-for-woocommerce'); ?></span>
                  <div class="price_allow_site"><?php esc_attr_e('1 active website','pixel-manager-for-woocommerce'); ?></div>
                  <h2 class="h2 font-weight-bold"><del><?php esc_attr_e('$49','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$39','pixel-manager-for-woocommerce'); ?><span class="text-small font-weight-normal"> /<?php esc_attr_e('year','pixel-manager-for-woocommerce'); ?></span></h2>
                  <span><?php esc_attr_e('$3.25/month, billed annually','pixel-manager-for-woocommerce'); ?></span><br>
                  <span class="h5 per-site"><?php esc_attr_e('$3.25/month per website','pixel-manager-for-woocommerce'); ?></span>
                  <div class="custom-separator my-3 mx-auto bg-primary"></div>
                  <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=business_yearly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+BUSINESS+Yearly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="pmw_btn pmw_btn-fill shadow rounded-pill pay-subscription"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                  <ul>     
                    <li><?php esc_attr_e('Use on 1 Site','pixel-manager-for-woocommerce'); ?></li>
                    <?php echo wp_kses( $this->get_plan_features_html(), $this->get_pmw_allowed_html() ); ?>
                    </ul>
                    <a class="show-all-features" href="#"><?php esc_attr_e('See all features…','pixel-manager-for-woocommerce'); ?></a>
                  </div>
              </div>
              <!-- END -->
              <div class="pmw_col-4">
                <div class="bg-white p-2 rounded-lg shadow">
                  <h2 class="h6 text-uppercase font-weight-bold mb-4"><?php esc_attr_e('ENTERPRISE','pixel-manager-for-woocommerce'); ?></h2>
                  <span class="pmw-christmas-offer__badge"><?php esc_attr_e('Save 45%','pixel-manager-for-woocommerce'); ?></span>
                  <div class="price_allow_site"><?php esc_attr_e('5 active  websites','pixel-manager-for-woocommerce'); ?></div>
                  <h2 class="h2 font-weight-bold"><del><?php esc_attr_e('$149','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$99','pixel-manager-for-woocommerce'); ?><span class="text-small font-weight-normal"> /<?php esc_attr_e('year','pixel-manager-for-woocommerce'); ?></span></h2>
                  <span><?php esc_attr_e('$8.25/month, billed annually','pixel-manager-for-woocommerce'); ?></span><br>
                  <span class="h5 per-site"><?php esc_attr_e('$1.65/month per website','pixel-manager-for-woocommerce'); ?></span>
                  <div class="custom-separator my-3 mx-auto bg-primary"></div>
                  <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=enterprise_yearly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+ENTERPRISE+Yearly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="pmw_btn pmw_btn-fill shadow rounded-pill pay-subscription"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                  <ul>
                    <li><?php esc_attr_e('Use on 5 Sites','pixel-manager-for-woocommerce'); ?></li>
                    <?php echo wp_kses( $this->get_plan_features_html(), $this->get_pmw_allowed_html() ); ?>
                    </ul>
                  <a class="show-all-features" href="#"><?php esc_attr_e('See all features…','pixel-manager-for-woocommerce'); ?></a>
                </div>
              </div>
              <!-- END -->
              <div class="pmw_col-4">
                <div class="bg-white p-2 rounded-lg shadow">
                  <h2 class="h6 text-uppercase font-weight-bold mb-4"><?php esc_attr_e('ENTERPRISE PLUS','pixel-manager-for-woocommerce'); ?></h2>
                  <span class="pmw-christmas-offer__badge"><?php esc_attr_e('Save 50%','pixel-manager-for-woocommerce'); ?></span>
                  <div class="price_allow_site"><?php esc_attr_e('20 active  websites','pixel-manager-for-woocommerce'); ?></div>
                  <h2 class="h2 font-weight-bold"><del><?php esc_attr_e('$239','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$149','pixel-manager-for-woocommerce'); ?><span class="text-small font-weight-normal"> /<?php esc_attr_e('year','pixel-manager-for-woocommerce'); ?></span></h2>
                  <span><?php esc_attr_e('$12.42/month, billed annually','pixel-manager-for-woocommerce'); ?></span><br>
                  <span class="h5 per-site"><?php esc_attr_e('$0.62/month per website','pixel-manager-for-woocommerce'); ?></span>
                  <div class="custom-separator my-3 mx-auto bg-primary"></div>
                  <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=enterprise_plus_yearly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+ENTERPRISEPLUS+Yearly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="pmw_btn pmw_btn-fill shadow rounded-pill pay-subscription"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                  <ul>
                    <li><?php esc_attr_e('Use on 20 Sites','pixel-manager-for-woocommerce'); ?></li>
                    <?php echo wp_kses( $this->get_plan_features_html(), $this->get_pmw_allowed_html() ); ?>
                    </ul>
                  <a class="show-all-features" href="#"><?php esc_attr_e('See all features…','pixel-manager-for-woocommerce'); ?></a>
                </div>
              </div>
              <!-- END -->
            </div>
            <div class="pmw_row text-center monthly">
              <div class="pmw_col-4">
                <div class="bg-white p-2 rounded-lg shadow">
                  <h2 class="h6 text-uppercase font-weight-bold mb-4"><?php esc_attr_e('BUSINESS','pixel-manager-for-woocommerce'); ?></h2>
                  <span class="pmw-christmas-offer__badge"><?php esc_attr_e('Limited Time Offer','pixel-manager-for-woocommerce'); ?></span>
                  <div class="price_allow_site"><?php esc_attr_e('1 active website','pixel-manager-for-woocommerce'); ?></div>
                  <h2 class="h2 font-weight-bold"><del><?php esc_attr_e('$9','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$5','pixel-manager-for-woocommerce'); ?><span class="text-small font-weight-normal"> /<?php esc_attr_e('month','pixel-manager-for-woocommerce'); ?></span></h2>
                  <span class="h5 per-site"><?php esc_attr_e('$5/month per website','pixel-manager-for-woocommerce'); ?></span>
                  <div class="custom-separator my-3 mx-auto bg-primary"></div>
                  <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=business_monthly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+BUSINESS+Monthly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="pmw_btn pmw_btn-fill shadow rounded-pill pay-subscription"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                  <ul>
                    <li><?php esc_attr_e('Use on 1 Site','pixel-manager-for-woocommerce'); ?></li>
                    <?php echo wp_kses( $this->get_plan_features_html(), $this->get_pmw_allowed_html() ); ?>
                    </ul>
                  <a class="show-all-features" href="#"><?php esc_attr_e('See all features…','pixel-manager-for-woocommerce'); ?></a>
                </div>
              </div>
              <!-- END -->
              <div class="pmw_col-4">
                <div class="bg-white p-2 rounded-lg shadow">
                  <h2 class="h6 text-uppercase font-weight-bold mb-4"><?php esc_attr_e('ENTERPRISE','pixel-manager-for-woocommerce'); ?></h2>
                  <span class="pmw-christmas-offer__badge"><?php esc_attr_e('Limited Time Offer','pixel-manager-for-woocommerce'); ?></span>
                  <div class="price_allow_site"><?php esc_attr_e('5 active  websites','pixel-manager-for-woocommerce'); ?></div>
                  <h2 class="h2 font-weight-bold"><del><?php esc_attr_e('$25','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$15','pixel-manager-for-woocommerce'); ?><span class="text-small font-weight-normal"> /<?php esc_attr_e('month','pixel-manager-for-woocommerce'); ?></span></h2>
                  <span class="h5 per-site"><?php esc_attr_e('$3/month per website','pixel-manager-for-woocommerce'); ?></span>
                  <div class="custom-separator my-3 mx-auto bg-primary"></div>
                  <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=enterprise_monthly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+ENTERPRISE+Monthly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="pmw_btn pmw_btn-fill shadow rounded-pill pay-subscription"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                  <ul>
                    <li><?php esc_attr_e('Use on 5 Sites','pixel-manager-for-woocommerce'); ?></li>
                    <?php echo wp_kses( $this->get_plan_features_html(), $this->get_pmw_allowed_html() ); ?>
                  </ul>
                  <a class="show-all-features" href="#"><?php esc_attr_e('See all features…','pixel-manager-for-woocommerce'); ?></a>
                </div>
              </div>
                <!-- END -->
              <div class="pmw_col-4">
                <div class="bg-white p-2 rounded-lg shadow">
                  <h2 class="h6 text-uppercase font-weight-bold mb-4"><?php esc_attr_e('ENTERPRISE PLUS','pixel-manager-for-woocommerce'); ?></h2>
                  <span class="pmw-christmas-offer__badge"><?php esc_attr_e('Limited Time Offer','pixel-manager-for-woocommerce'); ?></span>
                  <div class="price_allow_site"><?php esc_attr_e('20 active  websites','pixel-manager-for-woocommerce'); ?></div>
                  <h2 class="h2 font-weight-bold"><del><?php esc_attr_e('$40','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$25','pixel-manager-for-woocommerce'); ?><span class="text-small font-weight-normal"> /<?php esc_attr_e('month','pixel-manager-for-woocommerce'); ?></span></h2>
                  <span class="h5 per-site"><?php esc_attr_e('$1.25/month per website','pixel-manager-for-woocommerce'); ?></span>
                  <div class="custom-separator my-3 mx-auto bg-primary"></div>
                  <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=enterprise_plus_monthly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+ENTERPRISEPLUS+Monthly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="pmw_btn pmw_btn-fill shadow rounded-pill pay-subscription"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                  <ul>
                    <li><?php esc_attr_e('Use on 20 Sites','pixel-manager-for-woocommerce'); ?></li>
                    <?php echo wp_kses( $this->get_plan_features_html(), $this->get_pmw_allowed_html() ); ?>
                  </ul>
                  <a class="show-all-features" href="#"><?php esc_attr_e('See all features…','pixel-manager-for-woocommerce'); ?></a>
                </div>
              </div>
              <!-- END -->
            </div>
          </div>
          <div class=""><?php esc_attr_e('Reach out to us for any questions about pricings and support ','pixel-manager-for-woocommerce'); ?><a target="_blank" href="<?php echo esc_url_raw($this->get_support_page_link()); ?>">Click here.</a></div>
          <header class="mb-6 text-white">
            <div class="row">
              <div class="col-lg-10 p-2 mx-auto pmw_site-color-bg">
                <h4><?php esc_attr_e('15 Days 100% No-Risk Money Back Guarantee!','pixel-manager-for-woocommerce'); ?></h4>
                <p><?php esc_attr_e('You are fully protected by our 100% No-Risk-Double-Guarantee. If you don’t like over the next 15 days, then we will happily refund 100% of your money. No questions asked.','pixel-manager-for-woocommerce'); ?></p>
              </div>
            </div>
          </header>
          <div id="show-all-features" class="mb-5 pmw_price-table-wrapper">
            <table>
              <thead>
                <tr>
                  <th>
                    <div>
                      <?php esc_attr_e('Select your plan','pixel-manager-for-woocommerce'); ?>
                      <div class="svg-wrapper">
                        <svg viewBox="0 0 24 24">
                          <path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm1 17v-4h-8v-2h8v-4l6 5-6 5z"></path>
                        </svg>
                      </div>
                    </div>
                  </th>
                  <th>
                    <div class="heading"><?php esc_attr_e('FREE','pixel-manager-for-woocommerce'); ?></div>
                    <div class="info">
                      <div class="price monthly">
                        <div class="amount"><span></span></div>
                      </div>
                      <div class="price yearly">
                        <div class="amount"><span></span></div>
                        <div class="billing-msg"></div>
                      </div>
                      <div class="price_allow_site"><?php esc_attr_e('1 active website','pixel-manager-for-woocommerce'); ?></div>
                      <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/product/pixel-tag-manager-for-woocommerce/?product=pixel-tag-manager-for-woocommerce&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+FREE&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="btn btn-pay-list"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                    </div>
                  </th>
                  <th>
                    <div class="heading"><?php esc_attr_e('BUSINESS','pixel-manager-for-woocommerce'); ?></div>
                    <div class="info">
                      <div class="price monthly">
                        <div class="amount"><del><?php esc_attr_e('$9','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$5','pixel-manager-for-woocommerce'); ?><span><?php esc_attr_e('month','pixel-manager-for-woocommerce'); ?></span></div>
                      </div>
                      <div class="price yearly">
                        <div class="amount"><del><?php esc_attr_e('$49','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$39','pixel-manager-for-woocommerce'); ?><span><?php esc_attr_e('year','pixel-manager-for-woocommerce'); ?></span></div>
                        <div class="billing-msg"><?php esc_attr_e('billed annually','pixel-manager-for-woocommerce'); ?></div>
                      </div>
                      <div class="price_allow_site"><?php esc_attr_e('1 active website','pixel-manager-for-woocommerce'); ?></div>
                      <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=business_monthly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+BUSINESS+Monthly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="monthly btn btn-pay-list"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                      <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=business_yearly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+BUSINESS+Yearly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="yearly btn btn-pay-list"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                    </div>
                  </th>
                  <th>
                    <div class="heading"><?php esc_attr_e('ENTERPRISE','pixel-manager-for-woocommerce'); ?></div>
                    <div class="info">
                      <div class="popular"><?php esc_attr_e('Popular','pixel-manager-for-woocommerce'); ?></div>
                      <div class="price monthly">
                        <div class="amount"><del><?php esc_attr_e('$25','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$15','pixel-manager-for-woocommerce'); ?><span><?php esc_attr_e('month','pixel-manager-for-woocommerce'); ?></span></div>
                      </div>
                      <div class="price yearly">
                        <div class="amount"><del><?php esc_attr_e('$149','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$99','pixel-manager-for-woocommerce'); ?><span><?php esc_attr_e('year','pixel-manager-for-woocommerce'); ?></span></div>
                        <div class="billing-msg"><?php esc_attr_e('billed annually','pixel-manager-for-woocommerce'); ?></div>
                      </div>
                      <div class="price_allow_site"><?php esc_attr_e('5 active  websites','pixel-manager-for-woocommerce'); ?></div>
                      <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=enterprise_monthly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+ENTERPRISE+Monthly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="monthly btn btn-pay-list"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                      <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=enterprise_yearly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+ENTERPRISE+Yearly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="yearly btn btn-pay-list"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                    </div>
                  </th>
                  <th>
                    <div class="heading"><?php esc_attr_e('ENTERPRISE PLUS','pixel-manager-for-woocommerce'); ?></div>
                    <div class="info">
                      <div class="price monthly">
                        <div class="amount"><del><?php esc_attr_e('$40','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$25','pixel-manager-for-woocommerce'); ?><span><?php esc_attr_e('month','pixel-manager-for-woocommerce'); ?></span></div>
                      </div>
                      <div class="price yearly">
                        <div class="amount"><del><?php esc_attr_e('$239','pixel-manager-for-woocommerce'); ?></del> <?php esc_attr_e('$149','pixel-manager-for-woocommerce'); ?><span><?php esc_attr_e('year','pixel-manager-for-woocommerce'); ?></span></div>
                        <div class="billing-msg"><?php esc_attr_e('billed annually','pixel-manager-for-woocommerce'); ?></div>
                      </div>
                      <div class="price_allow_site"><?php esc_attr_e('20 active  websites','pixel-manager-for-woocommerce'); ?></div>
                      <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=enterprise_plus_monthly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+ENTERPRISEPLUS+Monthly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="monthly btn btn-pay-list"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                      <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=enterprise_plus_yearly&utm_source=Plugin+WordPress+Screen&utm_medium=FreeVsPro+ENTERPRISEPLUSPLUS+Yearly&m_campaign=Upsell+at+PixelTagManager+Plugin"); ?>" class="yearly btn btn-pay-list"><?php esc_attr_e('Get Started','pixel-manager-for-woocommerce'); ?></a>
                    </div>
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><?php esc_attr_e('Use on website','pixel-manager-for-woocommerce'); ?></td>
                  <td>1</td>
                  <td>1</td>
                  <td>5</td>
                  <td>20</td>
                </tr>
                
                <tr>
                  <td class="ptm-full-width" colspan=5><strong><?php esc_attr_e('Pixels Tracking','pixel-manager-for-woocommerce'); ?></strong></td>
                </tr>
                <tr>
                  <td><?php esc_attr_e('GTM base tracking','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Complet eCommerce tracking','pixel-manager-for-woocommerce'); ?></td>
                  <td><span class="free plan-no"></span></td>
                  <td><span class="paid1-plan-yes"></span></td>
                  <td><span class="paid2-plan-yes"></span></td>
                  <td><span class="paid3-plan-yes"></span></td>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Google Consent Mode v2 with Axeptio Integration','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Google Analytics 4 Tracking','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Form Submission Tracking','pixel-manager-for-woocommerce'); ?></td>
                  <td><span class="free plan-yes"></span></td>
                  <td><span class="paid1-plan-yes"></span></td>
                  <td><span class="paid2-plan-yes"></span></td>
                  <td><span class="paid3-plan-yes"></span></td>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Google Ads Conversion Tracking','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Google Ads Enhanced Conversion Tracking','pixel-manager-for-woocommerce'); ?></td>
                  <td><span class="free plan-yes"></span></td>
                  <td><span class="paid1-plan-yes"></span></td>
                  <td><span class="paid2-plan-yes"></span></td>
                  <td><span class="paid3-plan-yes"></span></td>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Google Ads Dynamic Remarketing Tracking','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Facebook Pixel Tracking','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Facebook Conversion API','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>                
                <tr>
                  <td><?php esc_attr_e('Multiple Facebook Pixel ID(s) Tracking','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('TikTok Ads Pixel Tracking','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('TikTok Conversion API','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Pinterest Pixel Tracking','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Pinterest Conversion API','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Microsoft Ads Pixel Tracking','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Remarketing and Dynamic remarketing tracking for Microsoft Ads','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Snapchat Pixel Tracking','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Twitter Ads Pixel tracking','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Send Advanced Matching data is now sent to Facebook, TikTok, Twitter, Bing, and Pinterest','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_detailshtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td class="ptm-full-width" colspan=5><strong><?php esc_attr_e('GrowInsights360 GA4 Dashboard','pixel-manager-for-woocommerce'); ?></strong></td>                 
                </tr>
                <tr>
                  <td><?php esc_attr_e('Google Analytics Dashboard Overview','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_allhtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('General Reports - provides a high-level summary','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_allhtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Product Performance Reports - with Multi-Dimensional Analysis','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_allhtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Purchase Journey Reports','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_allhtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Ecommerce & User Metrics','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_allhtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Download CSV & PDF','pixel-manager-for-woocommerce'); ?></td>
                  <?php echo wp_kses( $this->get_plan_features_limited_allhtml(), $this->get_pmw_allowed_html() ); ?>
                </tr>
                <tr>
                  <td class="ptm-full-width" colspan=5><strong><?php esc_attr_e('Support','pixel-manager-for-woocommerce'); ?></strong></td>
                </tr>
                <tr>
                  <td><?php esc_attr_e('Priority Support (24*6)','pixel-manager-for-woocommerce'); ?></td>
                  <td><span class="free plan-no"></span></td>
                  <td><span class="paid1-plan-yes"></span></td>
                  <td><span class="paid2-plan-yes"></span></td>
                  <td><span class="paid3-plan-yes"></span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <?php
    }
    /**
     * Page JS
     **/
    protected function page_js(){
      ?>
      <script type="text/javascript">
        (function($) {
            jQuery(document).ready(function () {
              jQuery(".show-all-features").on('click', function(e){
                e.preventDefault();
                //$(".tvc-price-table-features").slideDown(); 
                 jQuery('html, body').animate({
                    scrollTop: jQuery("#show-all-features").offset().top-130
                }, 500);
              });
              jQuery(".pmw-scroll-to-plans").on('click', function(e){
                e.preventDefault();
                jQuery('html, body').animate({
                    scrollTop: jQuery("#pmw-pricing-plans").offset().top-130
                }, 500);
              });
            });
          })( jQuery );
        var plans_type = jQuery("input[name='plans_type']:checked").val();
        price_show_hide(plans_type);
        jQuery("input[name='plans_type']").on('change', function(){
          plans_type = jQuery("input[name='plans_type']:checked").val();
          price_show_hide(plans_type);
        });
        function price_show_hide(plans_type){
          if(plans_type == "monthly"){
            jQuery(".yearly").addClass("pmw-hide");
            jQuery(".monthly").removeClass("pmw-hide");
          }else{
            jQuery(".yearly").removeClass("pmw-hide");
            jQuery(".monthly").addClass("pmw-hide");
          }
        }
      </script>
      <?php
    }
  }
}