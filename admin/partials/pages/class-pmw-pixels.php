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
if(!class_exists('PMW_Pixels')){
	class PMW_Pixels extends PMW_AdminHelper{
    protected $is_pro_version;
    protected $plan_name;
    public function __construct( ) {
      $this->api_store = (object)$this->get_pmw_api_store();
      $this->is_pro_version = $this->pmw_is_pro_version($this->api_store);
      $this->plan_name = $this->get_plan_name($this->api_store);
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
      /**
       * Tabs
       **/
      ?>
      <div class="pmw_side_menu">
        <ul class="pmw_side_menu_list">
          <li class="active" data-id="sec-pmw-pixels"><i class="pmw_icon pmw_icon-setting"></i></li>
          <li data-id="sec-pmw-pixels-integration"><img src="<?php echo esc_url_raw(PIXEL_MANAGER_FOR_WOOCOMMERCE_URL."/admin/images/integration.png"); ?>" alt="integration"></li>
        </ul>
      </div>
      <?php
      $current_user = wp_get_current_user();
      $pixels_option = $this->get_pmw_pixels_option();
      //echo "<pre>"; print_r($pixels_option); echo "</pre>";
      $email_id = isset($pixels_option['user']['email_id'])?$pixels_option['user']['email_id']:$current_user->user_email;
      //Pixels
      $facebook_pixel_id = isset($pixels_option['facebook_pixel']['pixel_id'])?$pixels_option['facebook_pixel']['pixel_id']:"";
      $facebook_pixel_is_enable = isset($pixels_option['facebook_pixel']['is_enable'])?$pixels_option['facebook_pixel']['is_enable']:"";

      $pinterest_pixel_id = isset($pixels_option['pinterest_pixel']['pixel_id'])?$pixels_option['pinterest_pixel']['pixel_id']:"";
      $pinterest_pixel_is_enable = isset($pixels_option['pinterest_pixel']['is_enable'])?$pixels_option['pinterest_pixel']['is_enable']:"";

      $snapchat_pixel_id = isset($pixels_option['snapchat_pixel']['pixel_id'])?$pixels_option['snapchat_pixel']['pixel_id']:"";
      $snapchat_pixel_is_enable = isset($pixels_option['snapchat_pixel']['is_enable'])?$pixels_option['snapchat_pixel']['is_enable']:"";

      $bing_pixel_id = isset($pixels_option['bing_pixel']['pixel_id'])?$pixels_option['bing_pixel']['pixel_id']:"";
      $bing_pixel_is_enable = isset($pixels_option['bing_pixel']['is_enable'])?$pixels_option['bing_pixel']['is_enable']:"";

      $twitter_pixel_id = isset($pixels_option['twitter_pixel']['pixel_id'])?$pixels_option['twitter_pixel']['pixel_id']:"";
      $twitter_pixel_is_enable = isset($pixels_option['twitter_pixel']['is_enable'])?$pixels_option['twitter_pixel']['is_enable']:"";

      $tiktok_pixel_id = isset($pixels_option['tiktok_pixel']['pixel_id'])?$pixels_option['tiktok_pixel']['pixel_id']:"";
      $tiktok_pixel_is_enable = isset($pixels_option['tiktok_pixel']['is_enable'])?$pixels_option['tiktok_pixel']['is_enable']:"";

      $privecy_policy = isset($pixels_option['privecy_policy']['privecy_policy'])?$pixels_option['privecy_policy']['privecy_policy']:"";
      $is_theme_plugin_list = isset($pixels_option['privecy_policy']['is_theme_plugin_list'])?$pixels_option['privecy_policy']['is_theme_plugin_list']:"0";
      $fields = [
        "user" => [    
          [
            "type" => "text",
            "label" => __("Email Id", "pixel-manager-for-woocommerce"),
            "name" => "email_id",
            "id" => "email_id",
            "value" => $email_id,
            "placeholder" => __("Enter Your Email", "pixel-manager-for-woocommerce"),
            "class" => "email_id",
            "tooltip" =>[
              "title" => __("Enter your email.", "pixel-manager-for-woocommerce")
            ]
          ]
        ],
        "facebook_pixel" => [    
          [
            "type" => "text_with_switch",
            "label" => __("Facebook pixel ID", "pixel-manager-for-woocommerce"),
            "note"  => __("Ex.The Facebook pixel ID: 2885195855125459", "pixel-manager-for-woocommerce"),
            "name" => "facebook_pixel_id",
            "id" => "facebook_pixel_id",
            "value" => $facebook_pixel_id,
            "placeholder" => __("Facebook Pixel ID", "pixel-manager-for-woocommerce"),
            "class" => "facebook_pixel_id"
          ],[
            "type" => "switch_with_text",
            "label" => __("Pixel status", "pixel-manager-for-woocommerce"),
            "name" => "facebook_pixel_is_enable",
            "id" => "facebook_pixel_is_enable",
            "value" => $facebook_pixel_is_enable,
            "class" => "facebook_pixel_is_enable",
            "tooltip" =>[
              "title" => __("How do I create a Facebook pixel id?", "pixel-manager-for-woocommerce"),
              "link_title" => __("Installation Manual", "pixel-manager-for-woocommerce"),
              "link" => "https://www.facebook.com/business/help/952192354843755?id=1205376682832142"
            ]
          ]
        ],
        "pinterest_pixel" => [
          [
            "type" => "text_with_switch",
            "label" => __("Pinterest Pixel ID", "pixel-manager-for-woocommerce"),
            "note"  => __("Ex.The Pinterest pixel ID: 2613257208392", "pixel-manager-for-woocommerce"),
            "name" => "pinterest_pixel_id",
            "id" => "pinterest_pixel_id",
            "value" => $pinterest_pixel_id,
            "placeholder" => __("Pinterest Pixel ID", "pixel-manager-for-woocommerce"),
            "class" => "pinterest_pixel_id"
          ],[
            "type" => "switch_with_text",
            "label" => __("Pixel status", "pixel-manager-for-woocommerce"),
            "name" => "pinterest_pixel_is_enable",
            "id" => "pinterest_pixel_enable",
            "value" => $pinterest_pixel_is_enable,
            "class" => "pinterest_pixel_is_enable",
            "tooltip" =>[
              "title" => __("How do I create a Pinterest pixel id?", "pixel-manager-for-woocommerce"),
              "link_title" => __("Installation Manual", "pixel-manager-for-woocommerce"),
              "link" => "https://developers.pinterest.com/docs/tag/conversion/#basecode"
            ]
          ]
        ],
        "snapchat_pixel" => [
          [
            "type" => "text_with_switch",
            "label" => __("Snapchat Pixel ID", "pixel-manager-for-woocommerce"),
            "note"  => __("Ex.The Snapchat pixel ID: 12e1ec0a-91aa-4267-b1a3-182c355710e7", "pixel-manager-for-woocommerce"),
            "name" => "snapchat_pixel_id",
            "id" => "snapchat_pixel_id",
            "value" => $snapchat_pixel_id,
            "placeholder" => __("Snapchat Pixel ID", "pixel-manager-for-woocommerce"),
            "class" => "snapchat_pixel_id"
          ],[
            "type" => "switch_with_text",
            "label" => __("Pixel status", "pixel-manager-for-woocommerce"),
            "name" => "snapchat_pixel_is_enable",
            "id" => "snapchat_pixel_is_enable",
            "value" => $snapchat_pixel_is_enable,
            "class" => "snapchat_pixel_is_enable",
            "tooltip" =>[
              "title" => __("How do I create a Snapchat pixel id?", "pixel-manager-for-woocommerce"),
              "link_title" => __("Installation Manual", "pixel-manager-for-woocommerce"),
              "link" => "https://businesshelp.snapchat.com/s/article/pixel-website-install?language=en_US"
            ]
          ]
        ],
        "bing_pixel" => [    
          [
            "type" => "text_with_switch",
            "label" => __("Bing Ads pixel ID", "pixel-manager-for-woocommerce"),
            "note"  => __("Ex. Microsoft Ads - The Bing Ads pixel ID (UET tag ID): 136018753", "pixel-manager-for-woocommerce"),
            "name" => "bing_pixel_id",
            "id" => "bing_pixel_id",
            "value" => $bing_pixel_id,
            "placeholder" => __("Bing Ads Pixel ID (UET tag ID)", "pixel-manager-for-woocommerce"),
            "class" => "bing_pixel_id"
          ],[
            "type" => "switch_with_text",
            "label" => __("Pixel status", "pixel-manager-for-woocommerce"),
            "name" => "bing_pixel_is_enable",
            "id" => "bing_pixel_is_enable",
            "value" => $bing_pixel_is_enable,
            "class" => "bing_pixel_is_enable",
            "tooltip" =>[
              "title" => __("How do I create a Bing Ads pixel id (UET tag id)?", "pixel-manager-for-woocommerce"),
              "link_title" => __("Installation Manual", "pixel-manager-for-woocommerce"),
              "link" => "https://help.ads.microsoft.com/#apex/ads/en/56682/-1"
            ]
          ]
        ],
        "twitter_pixel" => [    
          [
            "type" => "text_with_switch",
            "label" => __("Twitter pixel ID", "pixel-manager-for-woocommerce"),
            "note"  => __("Ex.The Twitter pixel ID: o9e1c", "pixel-manager-for-woocommerce"),
            "name" => "twitter_pixel_id",
            "id" => "twitter_pixel_id",
            "value" => $twitter_pixel_id,
            "placeholder" => __("Twitter Pixel ID", "pixel-manager-for-woocommerce"),
            "class" => "twitter_pixel_id"
          ],[
            "type" => "switch_with_text",
            "label" => __("Pixel status", "pixel-manager-for-woocommerce"),
            "name" => "twitter_pixel_is_enable",
            "id" => "twitter_pixel_is_enable",
            "value" => $twitter_pixel_is_enable,
            "class" => "twitter_pixel_is_enable",
            "tooltip" =>[
              "title" => __("How do I create a Twitter pixel id?", "pixel-manager-for-woocommerce"),
              "link_title" => __("Installation Manual", "pixel-manager-for-woocommerce"),
              "link" => "https://business.twitter.com/en/help/campaign-measurement-and-analytics/conversion-tracking-for-websites.html"
            ]
          ]
        ],
        "tiktok_pixel" => [    
          [
            "type" => "text_with_switch",
            "label" => __("Tiktok pixel ID", "pixel-manager-for-woocommerce"),
            "note"  => __("Ex.The Tiktok pixel ID (Event Setup Mode - Developer Mode): CBEE743C77U5BM7P378G", "pixel-manager-for-woocommerce"),
            "name" => "tiktok_pixel_id",
            "id" => "tiktok_pixel_id",
            "value" => $tiktok_pixel_id,
            "placeholder" => __("Tiktok Pixel ID", "pixel-manager-for-woocommerce"),
            "class" => "twitter_pixel_id"
          ],[
            "type" => "switch_with_text",
            "label" => __("Pixel status", "pixel-manager-for-woocommerce"),
            "name" => "tiktok_pixel_is_enable",
            "id" => "tiktok_pixel_is_enable",
            "value" => $tiktok_pixel_is_enable,
            "class" => "tiktok_pixel_is_enable",
            "tooltip" =>[
              "title" => __("How do I create a Tiktok pixel id?", "pixel-manager-for-woocommerce"),
              "link_title" => __("Installation Manual", "pixel-manager-for-woocommerce"),
              "link" => "https://ads.tiktok.com/help/article?aid=10021"
            ]
          ]
        ],
        "hidden" => [
          [
            "type" => "hidden",
            "name" => "privecy_policy",
            "id" => "privecy_policy",
            "value" => $privecy_policy
          ],[
            "type" => "hidden",
            "name" => "is_theme_plugin_list",
            "id" => "is_theme_plugin_list",
            "value" => $is_theme_plugin_list
          ],[
            "type" => "hidden",
            "id" => "pixels_save_action",
            "name" => "action",
            "value" => "pmw_check_privecy_policy"
          ]
        ],
        "button" => [
          [
            "type" => "button",
            "name" => "pixels_save",
            "id" => "pixels_save",
            "class" => "pixels_save"
          ]
        ]
      ];
      $form = array("name" => "pmw-pixels", "id" => "pmw-pixels", "method" => "post", "class" => "pmw-pixels-from");
      $this->add_form_fields($fields, $form);
      /**
       * Advance settings
       **/
      $exclude_tax_ordertotal = isset($pixels_option['integration']['exclude_tax_ordertotal'])?$pixels_option['integration']['exclude_tax_ordertotal']:"";
      $exclude_shipping_ordertotal = isset($pixels_option['integration']['exclude_shipping_ordertotal'])?$pixels_option['integration']['exclude_shipping_ordertotal']:"";
      $fields = [
        "exclude_tax_ordertotal" => [    
          [
            "type" => "switch",
            "label" => __("Exclude tax from order revenue", "pixel-manager-for-woocommerce"),
            "name" => "exclude_tax_ordertotal",
            "id" => "exclude_tax_ordertotal",
            "value" => $exclude_tax_ordertotal,
            "class" => "exclude_tax_ordertotal",
            "tooltip" =>[
              "title" => __("Enable this to exclude tax from the order total variable.", "pixel-manager-for-woocommerce")
            ]
          ]
        ],
        "exclude_shipping_ordertotal" => [    
          [
            "type" => "switch",
            "label" => __("Exclude shipping from order revenue", "pixel-manager-for-woocommerce"),
            "name" => "exclude_shipping_ordertotal",
            "id" => "exclude_shipping_ordertotal",
            "value" => $exclude_shipping_ordertotal,
            "class" => "exclude_shipping_ordertotal",
            "tooltip" =>[
              "title" => __("Enable this to exclude shipping from the order total variable.", "pixel-manager-for-woocommerce")
            ]
          ]
        ],
        "hidden" => [
          [
            "type" => "hidden",
            "name" => "action",
            "value" => "pmw_pixels_integration_save"
          ]
        ],
        "button" => [
          [
            "type" => "button",
            "name" => "pixels_save_integration",
            "id" => "pixels_save_integration",
            "class" => "pixels_save"
          ]
        ]
      ];
      $form = array("name" => "pmw-pixels-advance-setting", "id" => "pmw-pixels-integration", "method" => "post", "class" => "pmw-pixels-from");
      $this->add_form_fields($fields, $form); 
      ?>
      <div class="pmw_right_sidebar <?php echo (!$this->is_pro_version)?"pmw_right_sidebar-bg":""; ?>" id="pmw_right_sidebar">
        <div>
          <div class="pmw-sec-1 pmw-pro-plan-sell-box">
            <ul>
              <?php
              if($this->is_pro_version){
                ?>
                <li><?php esc_attr_e("You're current paln ",'pixel-manager-for-woocommerce'); ?><a class="pmw-pro-bg" href="<?php echo esc_url_raw("admin.php?page=pixel-manager-account"); ?>"><?php echo esc_attr($this->plan_name); ?></a></li>
                <?php
              }else{ ?>
                <li><?php esc_attr_e("You're using the FREE plan, no license is needed if use only two pixels. Enjoy! :)","pixel-manager-for-woocommerce"); ?></li>
                <li><strong><?php esc_attr_e('To unlock more eCommerce pixels tracking using Google Tag Manager','pixel-manager-for-woocommerce'); ?></strong>
                  <a class="pmw-plan_link-btn" href="<?php echo esc_url_raw($this->get_price_plan_link());?>" target="_blank"><?php esc_attr_e('Upgrade to Pro','pixel-manager-for-woocommerce'); ?></a>
                  <a class="pmw-trywithfree" href="<?php echo esc_url_raw($this->get_pmw_website_link().'checkout/?product=pixel-tag-manager-for-woocommerce&plan=172');?>" target="_blank"><?php esc_attr_e('Start with 1 Month FREE','pixel-manager-for-woocommerce'); ?></a>
                </li>
              <?php } ?>
            </ul>
          </div>
          <div class="pmw-sec-2">
            <ul>
              <li><a target="_blank" href="https://growcommerce.io/docs/pixel-manager-for-woocommerce.pdf" class="pmw_link-list-link"><?php echo esc_attr__('Installation Manual', 'pixel-manager-for-woocommerce'); ?></a></li>
              <li><?php echo esc_attr__('( Help?, mail to support@growcommerce.io )', 'pixel-manager-for-woocommerce'); ?></li>
            </ul>
          </div>
        </div>
      </div>
      <div id="pmw_privacy_popup" class="modal fade">
        <div class="modal-dialog modal-dialog-centered">
          <!-- Modal content -->
          <div class="modal-content">
            <div class="modal-header">
              <span id="close" class="close">&times;</span>
            </div>
            <div class="modal-body">
              <div class="modal-top-area">
                <div class="logo-section">
                  <div class="logo_section-img"><img src="<?php echo esc_url_raw(PIXEL_MANAGER_FOR_WOOCOMMERCE_URL."/admin/images/wp.png"); ?>" alt="img"></div>
                  <div class="logo_section-img"><img src="<?php echo esc_url_raw(PIXEL_MANAGER_FOR_WOOCOMMERCE_URL."/admin/images/pixel-icon.png"); ?>" alt="img"></div>
                </div>
              </div>
              <div class="modal-middle-area">
                <p><strong>Hey <?php echo esc_attr(get_bloginfo()); ?>,</strong></p>
               <p><?php echo esc_attr__('Never miss an important update - opt in to our security and feature updates notifications, and non-sensitive diagnostic tracking with', 'pixel-manager-for-woocommerce'); ?> <a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/"); ?>">GrowCommerce</a></p>
                <p><a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/privacy-policy/"); ?>"><?php echo esc_attr__('Privacy & Terms', 'pixel-manager-for-woocommerce'); ?></a></p>
                <div class="modal_button-area">
                  <button class="pmw_btn pmw_btn-fill" id="pmw_accept_privecy_policy"><?php echo esc_attr__('Allow & Continue', 'pixel-manager-for-woocommerce'); ?></button>
                  <?php /*<button class="pmw_btn pmw_btn-default">Skip</button>*/ ?>
                </div>
              </div>
              <div class="modal-bottom-area">
                <h2 class="toggle_title-text"><?php echo esc_attr__('What Permissions are being Granted?', 'pixel-manager-for-woocommerce'); ?></h2>
                <div class="pmw_slide-down-area">
                  <ul>
                    <li>
                      <div class="pmw_slide-area-image"><img src="<?php echo esc_url_raw(PIXEL_MANAGER_FOR_WOOCOMMERCE_URL."/admin/images/Icon-profile.png"); ?>" alt="img"></div>
                      <div class="pmw_slide-area-content">
                        <span class="pmw_slide-area-title"><?php echo esc_attr__('Your Profile Overview', 'pixel-manager-for-woocommerce'); ?></span>
                        <p><?php echo esc_attr__('Name and email address', 'pixel-manager-for-woocommerce'); ?></p>
                      </div>
                    </li>
                    <li>
                      <div class="pmw_slide-area-image"><img src="<?php echo esc_url_raw(PIXEL_MANAGER_FOR_WOOCOMMERCE_URL."/admin/images/Icon-site-overview.png"); ?>" alt="img"></div>
                      <div class="pmw_slide-area-content">
                        <span class="pmw_slide-area-title"><?php echo esc_attr__('Your Site Overview', 'pixel-manager-for-woocommerce'); ?></span>
                        <p><?php echo esc_attr__('Site URL, country, currency, WP version, PHP info', 'pixel-manager-for-woocommerce'); ?></p>
                      </div>
                    </li>
                    <li>
                      <div class="pmw_slide-area-image"><img src="<?php echo esc_url_raw(PIXEL_MANAGER_FOR_WOOCOMMERCE_URL."/admin/images/Icon-notice.png"); ?>" alt="img"></div>
                      <div class="pmw_slide-area-content">
                        <span class="pmw_slide-area-title"><?php echo esc_attr__('Admin Notice', 'pixel-manager-for-woocommerce'); ?></span>
                        <p><?php echo esc_attr__('Updates, announcements, marketing, no spam', 'pixel-manager-for-woocommerce'); ?></p>
                      </div>
                    </li>
                    <li>
                      <div class="pmw_slide-area-image"><img src="<?php echo esc_url_raw(PIXEL_MANAGER_FOR_WOOCOMMERCE_URL."/admin/images/Icon-status.png"); ?>" alt="img"></div>
                      <div class="pmw_slide-area-content">
                        <span class="pmw_slide-area-title"><?php echo esc_attr__('Current Plugin Status', 'pixel-manager-for-woocommerce'); ?></span>
                        <p><?php echo esc_attr__('Active, deactivated, or uninstalled, settings', 'pixel-manager-for-woocommerce'); ?></p>
                      </div>
                    </li>
                    <li>
                      <div class="pmw_slide-area-image"><img src="<?php echo esc_url_raw(PIXEL_MANAGER_FOR_WOOCOMMERCE_URL."/admin/images/icon-plugin.png"); ?>" alt="img"></div>
                      <div class="pmw_slide-area-content">
                        <span class="pmw_slide-area-title"><?php echo esc_attr__('Plugins & Themes', 'pixel-manager-for-woocommerce'); ?></span>
                        <p><?php echo esc_attr__('Title, slug, version, and is active', 'pixel-manager-for-woocommerce'); ?></p>
                      </div>
                      <div class="custom-control custom-switch">
                        <input type="checkbox" class="pmw_custom-control-input" id="ch_is_theme_plugin_list" checked>
                        <label class="pmw_custom-control-label" for="ch_is_theme_plugin_list"></label>
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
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
        (function($){ 
          jQuery(document).ready(function(){
            jQuery(".pmw_side_menu_list li").on("click", function () {
              var id = jQuery(this).attr("data-id");
              jQuery(".pmw_side_menu_list li").removeClass("active");
              jQuery(".pmw_form-wrapper").removeClass("active");              
              jQuery(this).addClass("active");
              document.getElementById(id).classList.add("active");
            });
            jQuery("#sec-pmw-pixels").toggleClass("active");
          });
        })( jQuery );
      </script>
      <?php
    }
	}
}
