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
if(!class_exists('PMW_PixelsAccount')){
	class PMW_PixelsAccount extends PMW_AdminHelper{
    protected $is_pro_version;
    protected $license_key;
    protected $disp_license_key;
    protected $store_data;
    protected $api_store;
    protected $plan_name;
    public function __construct( ) {
      $this->api_store = (object)$this->get_pmw_api_store();
      $this->is_pro_version = $this->pmw_is_pro_version($this->api_store);
      $this->license_key = $this->get_license_key($this->api_store);
      $this->plan_name = $this->get_plan_name($this->api_store);
      if($this->license_key != ""){
        $str_length = strlen($this->license_key)-12;
        $str_length = ($str_length > 13)?$str_length:"5";
        $this->disp_license_key = substr($this->license_key ,0, 6) . str_repeat("X", $str_length) . substr($this->license_key , -6);
      }            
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
      $fields = [  
       "license_key"=>[
          [
            "type" => "text",
            "label" => __("License Key", "pixel-manager-for-woocommerce"),
            "name" => "license_key",
            "id" => "name",
            "placeholder" => __("Enter your license key", "pixel-manager-for-woocommerce"),
            "class" => "license_key",
            "tooltip" =>[
              "title" => __("Enter your license key.", "pixel-manager-for-woocommerce")
            ]
          ]
        ],
        "hidden" => [
          [
            "type" => "hidden",
            "name" => "status",
            "value" => ($this->is_pro_version)?"0":"1",
          ]
        ],
        "hidden_2" => [
          [
            "type" => "hidden",
            "name" => "action",
            "value" => "pmw_pixels_license_key_save"
          ]
        ],       
        "button" => [
          [
            "type" => "button",
            "name" => "license_key_save",
            "id" => "license_key_save",
            "label" => ($this->is_pro_version)?"Deactivate":"Activate",
            "class" => "license_key_save"
          ]
        ]
      ];
      if($this->is_pro_version){
        ?>
        <div class="pmw_form-wrapper pmw_form-row rm-b">
          <div class="pmw_form-group">
            <label class="pmw_row-title"><?php esc_attr_e('License Key:','pixel-manager-for-woocommerce'); ?> 
            <?php echo esc_attr($this->disp_license_key); ?>
            </label>
          </div>
        </div>
        <?php
        $fields["license_key"][0] = array("type" => "hidden", "name" => "license_key", "value" => $this->license_key);
      }else{
        ?>
        <div class="pmw_form-wrapper pmw_form-row rm-b">
          <div class="pmw_form-group">
          <?php esc_attr_e("You're using the FREE plan, no license is needed if use only two pixels. Enjoy! :)","pixel-manager-for-woocommerce");
          echo "<br>";
          esc_attr_e("To unlock use all pixels to complete eCommerce tracking using Google Tag Manager","pixel-manager-for-woocommerce"); ?>
          </div>
        </div>
      <?php
      }
      $form = array("name" => "pmw-pixels-licensekey", "id" => "pmw-pixels-licensekey", "method" => "post", "class" => "pmw-pixels-licensekey-from");
      $this->add_form_fields($fields, $form);
      ?>

      <hr>
      <div class="pmw_form-wrapper pmw_form-row">
        <div class="pmw_form-group">
          <h3><?php esc_attr_e('Your plan details','pixel-manager-for-woocommerce'); ?></h3>
          <ul class="pmw_order-info">
            <li><label><?php esc_attr_e('Plan','pixel-manager-for-woocommerce'); ?></label><span><?php echo esc_attr($this->plan_name); ?></span></li>
            <?php if($this->is_pro_version){?>
              <li><label><?php esc_attr_e('License Key','pixel-manager-for-woocommerce'); ?></label><span><?php echo esc_attr($this->disp_license_key); ?></span></li>
            <?php }else{?>
              <li><label><?php esc_attr_e('Upgrade to Pro','pixel-manager-for-woocommerce'); ?></label><span><a href="<?php echo esc_url_raw($this->get_price_plan_link());?>" target="_blank">Click here</a></span></li>
            <?php } ?>
            
            </li>
          </ul>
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
        jQuery("#pmw-pixels-licensekey .pmw_form-control").on("focus", function () {
          if( jQuery(this).attr("id") == "google_ads_conversion_id" || jQuery(this).attr("id") == "google_ads_conversion_label"){
            jQuery(this).parent().parent().addClass("active");
          }else{
            jQuery(this).parent().parent().parent().addClass("active");
          }
        });
        jQuery("#pmw-pixels-licensekey .pmw_form-control").on("focusout", function (event) {
          if(jQuery(this).val() == ""){
            jQuery(this).parent().parent().parent().removeClass("active");
          }
        });
        jQuery("#pmw-pixels-licensekey .pmw_form-control").on("input", function (event) {
          if(jQuery(this).val() == ""){
            jQuery(this).parent().parent().parent().removeClass("active");
          }
        });
        jQuery('#pmw-pixels-licensekey .pmw_form-control').each(function(){
          if(jQuery(this).val() != ""){
            jQuery(this).parent().parent().parent().addClass("active");
          }
        });
      </script>
      <?php
    }
	}
}