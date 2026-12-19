<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://growcommerce.io/
 * @since      1.0.0
 *
 * @package    
 * @package    PMW_Helper
 * 
 */
if(!defined('ABSPATH')){
  exit; // Exit if accessed directly
}
if(!class_exists('PMW_AdminHelper')):
  require_once( PIXEL_MANAGER_FOR_WOOCOMMERCE_DIR . 'admin/helper/class-pmw-setting-helper.php');
  class PMW_AdminHelper extends PMW_SettingHelper{
    protected $store_id;
    protected $screen_id;
    public function __construct() {
      //$this->includes();
      add_action('init',array($this, 'init'));
      add_action('pmw_before_pixel_settings', array($this, 'pmw_before_pixel_settings'));
      $this->screen_id = isset($_GET['page'])?sanitize_text_field(wp_unslash($_GET['page'])):""; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only admin page routing.
    }
    public function init(){
      add_filter('sanitize_option_pmw_pixels_option', array($this, 'sanitize_option_pmw_general'), 10, 2);
      add_filter('sanitize_option_pmw_api_store', array($this, 'sanitize_option_pmw_general'), 10, 2);
      add_filter('sanitize_option_pmw_migration', array($this, 'sanitize_option_pmw_general'), 10, 2);
      add_filter('sanitize_option_pmw_conversion_api_logs', array($this, 'sanitize_option_pmw_general'), 10, 2);
    }
    /**
     * sanitize options fields
     **/
    public function sanitize_option_pmw_general($value, $option){
      global $wpdb;
      $value = $wpdb->strip_invalid_text_for_column( $wpdb->options, 'option_value', $value );
      if ( is_wp_error( $value ) ) {
        $error = $value->get_error_message();
      }
      if ( ! empty( $error ) ) {
        $value = get_option( $option );
        if ( function_exists( 'add_settings_error' ) ) {
          add_settings_error( $option, "invalid_{$option}", $error );
        }
      }
      return $value;
    }
    public function pmw_before_pixel_settings($is_pro_version){
      if(!$is_pro_version){
        //$pixels_option = $this->get_pmw_pixels_option();
      }      
    }
    /**
     * Pixels options
     **/
    public function save_pmw_pixels_option($pixels_option){
      return update_option("pmw_pixels_option", serialize( $pixels_option ));
    }
    public function get_pmw_pixels_option(){
      return unserialize( get_option("pmw_pixels_option"));
    }
    /**
     * Conversion API logs
     **/
    public function get_mw_conversion_api_logs(){
      return maybe_unserialize( get_option("pmw_conversion_api_logs", []));
    }
    /**
     * Admin Notices
     **/
    public function save_pmw_admin_notices($pmw_admin_notices){
      return update_option("pmw_admin_notices", serialize( $pmw_admin_notices ));
    }
    public function get_pmw_admin_notices(){
      return unserialize( get_option("pmw_admin_notices"));
    }
    
    /**
     * API options save
     **/
    public function save_pmw_api_store($data){
      //if(pmw_is_pro_version && isset($data["plan_id"]) && $data["plan_id"] == 1){
        //$this->update_plan_paid_to_free();
      //}
      update_option("pmw_api_store", serialize( $data ));
    }

    public function get_pmw_api_store(){
      return unserialize( get_option("pmw_api_store"));
    }
    public function get_pmw_roles_list() {
      global $wp_roles;
  
      // Get all WordPress roles
      if (!isset($wp_roles)) {
          $wp_roles = new WP_Roles();
      }
  
      $roles = $wp_roles->get_names();
      return $roles;
    }
    /**
     * validate pixels function
     **/
    protected function is_facebook_pixel_id( $string ){
      if( empty($string) ){
        return true;
      }
      $re = '/^\d{14,16}(?:,\d{14,16})*$/m';
      return $this->validate_with_regex( $re, $string );
    }

    protected function is_pinterest_pixel_id( $string ){
      if( empty($string) ){
        return true;
      }
      $re = '/^\d{13}$/m';
      return $this->validate_with_regex( $re, $string );
    }

    protected function is_snapchat_pixel_id( $string ){
      if( empty($string) ){
        return true;
      }
      $re = '/^[a-z0-9\-]*$/m';
      return $this->validate_with_regex( $re, $string );
    }

    protected function is_bing_pixel_id( $string ){
      if( empty($string) ){
        return true;
      }
      $re = '/^\d{7,9}$/m';
      return $this->validate_with_regex( $re, $string );
    }

    protected function is_twitter_pixel_id( $string ){
      if( empty($string) ){
        return true;
      }
      $re = '/^[a-z0-9]{5,7}$/m';
      return $this->validate_with_regex( $re, $string );
    }

    public function is_tiktok_pixel_id( $string ) {
      if (empty($string)) {
        return true;
      }
      $re = '/^[A-Z0-9]{20,20}$/m';
      return $this->validate_with_regex($re, $string);
    }

    /*Google ids*/
    public function is_gads_conversion_id( $string ) {
      if (empty($string)) {
        return true;
      }
      $re = '/^\d{8,11}$/m';
      return self::validate_with_regex($re, $string);
    }

    public function is_gads_conversion_label( $string ) {
      if (empty($string)) {
        return true;
      }
      $re = '/^[-a-zA-Z_0-9]{17,20}$/m';
      return self::validate_with_regex($re, $string);
    }

    public function is_google_analytics_4_measurement_id( $string ) {
      if (empty($string)) {
        return true;
      }
      $re = '/^G-[A-Z0-9]{10,12}$/m';
      return self::validate_with_regex($re, $string);
    }

    public function is_google_tag_id( $string ) {
      if (empty($string)) {
        return true;
      }
      $re = '/^(G|AW|GT)-[A-Z0-9]{6,20}$/m';
      return self::validate_with_regex($re, $string);
    }

    public function is_google_analytics_4_api_secret( $string ) {
      if (empty($string)) {
        return true;
      }
      $re = '/^[a-zA-Z\d_-]{18,26}$/m';
      return self::validate_with_regex($re, $string);
    }

    public function is_facebook_capi_token( $string ) {
      if (empty($string)) {
        return true;
      }
      $re = '/^[a-zA-Z\d_-]{150,250}$/m';
      return self::validate_with_regex($re, $string);
    }

    protected function validate_with_regex( string $re, $string ){
      preg_match_all( $re, $string, $matches, PREG_SET_ORDER, 0 );      
      if( isset( $matches[0] ) ){
        return true;
      }else{
        return false;
      }    
    }

    /* API store ID */
    public function get_store_id(){
      if($this->store_id != ""){
        return $this->store_id;
      }else{
        $api_store = (object)$this->get_pmw_api_store();
        return $this->store_id = isset($api_store->store_id)?$api_store->store_id:"";
      }
    }
    /* Store License Key */
    public function get_license_key($api_store = array()){
      if(isset($api_store->license_key) && $api_store->license_key){
        return $api_store->license_key;
      }else{
        $api_store = (object)$this->get_pmw_api_store();
        return isset($api_store->license_key)?$api_store->license_key:"";
      }     
    }

    public function get_price_plan_link(){
      return "https://growcommerce.io/pricings?product=pixel-tag-manager-for-woocommerce";
    }
    public function get_support_page_link(){
      return "https://growcommerce.io/support?utm_source=Plugin+WordPress+Screen&utm_medium=Support+Page&m_campaign=Upsell+at+PixelTagManager+Plugin";
    }
    public function get_documentation_page_link(){
      return "https://growcommerce.io/documentation/pixel-tag-manager-for-woocommerce/introduction/";
    }
    public function get_pmw_website_link(){
      return "https://growcommerce.io/";
    }
    public function pmw_is_pro_version($api_store = array()){
      $plan_id = 1;
      if(isset($api_store->plan_id) && $api_store->plan_id){
        $plan_id = $api_store->plan_id;
      }else{
        $api_store = (object)$this->get_pmw_api_store();
        $plan_id = isset($api_store->plan_id)?$api_store->plan_id:1;
      }
      if($plan_id == 1){
        if( ! defined( 'pmw_is_pro_version' ) ){
          define('pmw_is_pro_version', false);
        }
        return false;        
      }else{
        if( ! defined( 'pmw_is_pro_version' ) ){
          define('pmw_is_pro_version', true);
        }
        return true;
      }
    }
    public function is_disable_pro_featured(){
      if(!pmw_is_pro_version){
        return 'disabled data-action="pmw_upgrade_pro"';
      }
    }
    public function display_proplan_with_link($btn_text = "PRO" ,$utm = "Pro+Button+Link"){
      if(!pmw_is_pro_version){
        if($btn_text ==""){$btn_text = "PRO";}
        if($utm ==""){$utm = "Pro+Button+Link";}
        echo "<a target='_blank' class='pmw_pro_paln_link' href='".esc_url_raw($this->get_price_plan_link()."&utm_source=Plugin+WordPress+Screen&utm_medium=".$utm."&m_campaign=Upsell+at+PixelTagManager+Plugin")."'>(".esc_html($btn_text).")</a>";
      }
    }
    public function get_plan_name($api_store = array()){
      if(isset($api_store->plan_name) && $api_store->plan_name){
        return isset($api_store->plan_name)?$api_store->plan_name:"FREE";
      }else{
        $api_store = (object)$this->get_pmw_api_store();
        return isset($api_store->plan_name)?$api_store->plan_name:"FREE";
      }
    }
    public function update_plan_paid_to_free(){
      $active_pixels = 0;
      $pixels_option = $this->get_pmw_pixels_option();
      $plan_id = isset($api_store->plan_id)?$api_store->plan_id:1;
      $api_store = (object)$this->get_pmw_api_store();
      $max_pixels_free = (isset($api_store->pixels_allow->max_free_pixels) && $api_store->pixels_allow->max_free_pixels >= 2 )?$api_store->pixels_allow->max_free_pixels:2;
      if( !empty($pixels_option) && $plan_id == 1 ){
        foreach($pixels_option as $key => $val){
          if(isset($api_store->pixels_allow->pixels->$key) && isset($val["is_enable"]) && $val["is_enable"] != null){
            if(isset($val["is_enable"]) && !$api_store->pixels_allow->pixels->$key->is_free){
              $pixels_option[$key]["is_enable"] = false;
            }else{
              $active_pixels++;
              if($active_pixels > $max_pixels_free){
                $pixels_option[$key]["is_enable"] = false;
              }
            }
          }
        }
        $this->save_pmw_pixels_option($pixels_option);
      }
    }
    public function validate_pixels_plan($pixels_option){
      $active_pixels = 0;
      if(!empty($pixels_option)){
        unset($pixels_option["user"]);
        unset($pixels_option["privecy_policy"]);
        /*$api_store = (object)$this->get_pmw_api_store();
        $max_pixels_free = (isset($api_store->pixels_allow->max_free_pixels) && $api_store->pixels_allow->max_free_pixels >= 3 )?$api_store->pixels_allow->max_free_pixels:3;
        $plan_id = isset($api_store->plan_id)?$api_store->plan_id:1;
        if($plan_id == 1){
          foreach($pixels_option as $key => $val){
            if( isset($val["is_enable"]) && $val["is_enable"] != null){
              if(isset($api_store->pixels_allow->pixels->$key) && isset($val["is_enable"]) && !$api_store->pixels_allow->pixels->$key->is_free){
                return array("error" => true, "message" => __("Free plan  ".str_replace("_"," ", $key)." not allow.", "pixel-manager-for-woocommerce"));
                break;
              }else{
                $active_pixels++;
                if($active_pixels > $max_pixels_free){
                  return array("error" => true, "message" => __("Free plan max ".$max_pixels_free." pixels allow.", "pixel-manager-for-woocommerce"));
                  break;
                }  
              }          
            }
          }
        }*/
      }
    }

    public function pmw_is_enable_ga3_or_ga4($pixels_option = array()){
      if(!empty($pixels_option)){
        if( isset($pixels_option['google_analytics_4_pixel']['is_enable']) && $pixels_option['google_analytics_4_pixel']['is_enable'] ){
          return true;
        }else{
          return false;
        }
      }
    }

    public function pmw_display_admin_notices(){
      // The dismiss handler rendered below prints a pmw_ajax_nonce. Only emit it
      // to users who are allowed to use the plugin's AJAX actions, so the token
      // is never exposed to lower-privilege roles (e.g. Contributors).
      if ( ! current_user_can('manage_options') ) {
        return;
      }
      $max_limite = 1; //max limite to display
      $notices = $this->get_pmw_admin_notices();
      $last_hide_notice_date = isset($notices["last_hide_notice_date"])?$notices["last_hide_notice_date"]:"";
      if(!empty($notices)){
        $i = 1;
         foreach($notices as $key => $notice){
            // Upsell offers are cached at creation; skip them once the site is on PRO.
            if(defined('pmw_is_pro_version') && pmw_is_pro_version && strpos($key, 'offer_') === 0){
              continue;
            }
            if(isset($notice["is_active"]) && isset($notice["html"]) && $notice["is_active"] && $notice["html"] && $i <= $max_limite && ($last_hide_notice_date == "" || $last_hide_notice_date < gmdate("Ymd")) ){
              echo wp_kses_post($notice["html"]);
              $i++;
            }
         }
        ?>
        <script type="text/javascript">
          (function( $ ) {
            jQuery( function() {
              jQuery(".pmw-admin-notice").on( 'click', '.notice-dismiss', function( event ) {
                event.preventDefault();
                var notice_id = jQuery(this).parent().attr("id");
                jQuery.ajax({
                  type: "POST",
                  dataType: "json",
                  url: pmw_ajax_url,
                  data:{
                    action: "pmw_notice_dismiss",
                    notice_id:notice_id, 
                    pmw_ajax_nonce : "<?php echo esc_js( wp_create_nonce('pmw_ajax_nonce') ); ?>"
                  }
                },function( response ){                            
                });
              });
            });
          })( jQuery );
        </script>
        <?php
      }
    }
    public function pmw_notice_dismiss(){
      $ajax_nonce = isset($_POST["pmw_ajax_nonce"])?sanitize_text_field(wp_unslash($_POST["pmw_ajax_nonce"])):""; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- this is the nonce; verified on the next line.
      if($this->admin_safe_ajax_call($ajax_nonce, 'pmw_ajax_nonce')){
        $notice_id = isset($_POST["notice_id"])?sanitize_text_field(wp_unslash($_POST["notice_id"])):""; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce + capability verified by admin_safe_ajax_call() above.
        $notices = $this->get_pmw_admin_notices();
        if(isset($notices[$notice_id])){
          $notices[$notice_id]["is_active"] = false;
          $notices["last_hide_notice_date"] = gmdate("Ymd");
          $this->save_pmw_admin_notices($notices);
        }
        wp_send_json( array("error" => false, 'message'=> "success") );
        exit;
      }else{
        wp_send_json( array("error"=>true, 'message'=> __("Your admin nonce is not valid.", "pixel-manager-for-woocommerce")) );
        exit;
      }
    }

    public function pmw_add_admin_notices(){
      $notice_css = '
        /* Custom CSS for WordPress Admin Notice */
        .pmw-admin-notice{
          border-left: 4px solid #0073aa; 
          display: flex;
          align-items: center;
          padding: 10px;
        }
        .pmw-admin-notice img {
            max-width: 120px; /* Adjust the image width as needed */
            margin-right: 20px; /* Add spacing between image and text */
        }
        .pmw-admin-notice h3 {
            font-size: 20px;
            margin: 0;
            font-weight: bold;
        }
        .pmw-admin-notice span.text {
            line-height: 1.4;
            display: block;
            font-size: 16px;
            margin-top: 8px;
        }
        .pmw-admin-notice span.small-text {
            line-height: 1.3;
            display: inline-flex;
            font-size: 13px;
            margin: 0;
        } .pmw-admin-notice a.offer-btn{
          display: block;
          text-align: center;
          background: #2271b1;
          color: #fff;
          max-width: 133px;
          border-radius: 10px;
          padding: 7px 5px;
          margin-top: 5px;
          text-decoration: none;
        }
        .pmw-release-features{
          margin: 8px 0 12px 18px;
          font-size: 13px;
          line-height: 1.6;
          padding-left: 12px;
        }
        .pmw-release-features li{
          margin-bottom: 4px;
          list-style: disc;
        }
        .pmw-release-note{
          margin: 0 0 12px;
          font-size: 13px;
          font-weight: 600;
          color: #c2410c;
        }
        /* $5 PRO offer notice */
        .pmw-admin-notice.offer_pro_5,
        .pmw-admin-notice.offer_pro_yearly{
          border-left-color: #764ba2;
          background: linear-gradient(90deg, #f5f3ff 0%, #ffffff 65%);
          padding: 14px 38px 14px 14px;
        }
        .pmw-admin-notice.offer_pro_5 > p:empty,
        .pmw-admin-notice.offer_pro_yearly > p:empty{
          display: none;
        }
        .pmw-offer-notice{
          display: flex;
          align-items: center;
          gap: 18px;
        }
        .pmw-offer-notice__price{
          flex-shrink: 0;
          background: linear-gradient(135deg, #fde68a 0%, #fbbf24 45%, #f59e0b 100%);
          color: #1f2937;
          font-size: 40px;
          font-weight: 900;
          line-height: 1;
          letter-spacing: -0.03em;
          padding: 12px 14px;
          border-radius: 14px;
          box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
        }
        .pmw-offer-notice__price sup{
          font-size: 18px;
          vertical-align: top;
          position: relative;
          top: 4px;
        }
        .pmw-offer-notice__price span{
          font-size: 13px;
          font-weight: 700;
          letter-spacing: 0;
          margin-left: 2px;
        }
        .pmw-offer-notice__badge{
          display: inline-block;
          background: linear-gradient(90deg, #667eea, #764ba2);
          color: #fff;
          font-size: 11px;
          font-weight: 700;
          letter-spacing: 0.06em;
          text-transform: uppercase;
          padding: 3px 10px;
          border-radius: 999px;
          margin-bottom: 6px;
        }
        .pmw-offer-notice__badge--save{
          background: linear-gradient(90deg, #16a34a, #22c55e);
        }
        .pmw-offer-notice h3{
          line-height: 1.3;
        }
        .pmw-offer-notice h3 del{
          color: #9ca3af;
          font-weight: 500;
          font-size: 0.8em;
          margin-right: 2px;
        }
        .pmw-offer-notice__actions{
          display: flex;
          align-items: center;
          flex-wrap: wrap;
          gap: 14px;
          margin-top: 12px;
        }
        .pmw-admin-notice .pmw-offer-notice a.offer-btn{
          display: inline-block;
          max-width: none;
          margin: 0;
          padding: 8px 18px;
          border-radius: 999px;
          background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
          font-weight: 600;
          box-shadow: 0 4px 12px rgba(118, 75, 162, 0.3);
        }
        .pmw-admin-notice .pmw-offer-notice a.offer-btn:hover{
          color: #fff;
          filter: brightness(1.08);
        }
        .pmw-offer-notice__link{
          font-weight: 600;
        }
        @media (max-width: 600px){
          .pmw-offer-notice{
            flex-direction: column;
            align-items: flex-start;
          }
          .pmw-admin-notice .pmw-offer-notice h3{
            font-size: 17px;
          }
        }';
      wp_add_inline_style('wp-admin', $notice_css);
      $notices = $this->get_pmw_admin_notices();
      if(empty($notices)){
        $notices = array();
      }
      $pixels_option = $this->get_pmw_pixels_option();
      
      //****Offer: PRO from $5 ****
      // Retire the old FREE VS PRO offer; its HTML is cached in the option on existing sites.
      unset($notices["offer_freevspro"]);
      $notice_id = "offer_pro_5";
      if( !isset($notices[$notice_id]) && !pmw_is_pro_version ){
        $html = '<div class="pmw-offer-notice">'
          .'<div class="pmw-offer-notice__price"><sup>$</sup>5<span>/mo</span></div>'
          .'<div class="pmw-offer-notice__body">'
            .'<span class="pmw-offer-notice__badge">Limited Time Offer</span>'
            .'<h3>Unlock PRO eCommerce Tracking — Now Just $5/month</h3>'
            .'<span class="text">Go beyond basic tracking: full eCommerce events, Facebook, TikTok &amp; Pinterest Conversion APIs, GA4, Google Ads Enhanced Conversions and priority support.</span>'
            .'<div class="pmw-offer-notice__actions">'
              .'<a class="offer-btn" target="_blank" href="'.esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=business_monthly&utm_source=Plugin+WordPress+Notice&utm_medium=Notice+Get+5+Plan&m_campaign=Upsell+at+PixelTagManager+Plugin").'">Get PRO for $5 →</a>'
              .'<a class="pmw-offer-notice__link" href="'.esc_url_raw(admin_url("admin.php?page=pixel-manager-freevspro")).'">Compare Free vs Pro</a>'
            .'</div>'
          .'</div>'
        .'</div>';
        // Prepend so the offer takes the single notice slot ahead of older notices.
        $notices = array(
          $notice_id => array(
            "is_active" => true,
            "created_at" => "2026-12-18",
            "html" => $this->pmw_add_admin_notice_html("notice-info", $html, $notice_id)
          )
        ) + $notices;
      }

      //****Offer: Yearly PRO plan (shown once the monthly offer is dismissed) ****
      $notice_id = "offer_pro_yearly";
      if( !isset($notices[$notice_id]) && !pmw_is_pro_version ){
        $html = '<div class="pmw-offer-notice">'
          .'<div class="pmw-offer-notice__price"><sup>$</sup>39<span>/yr</span></div>'
          .'<div class="pmw-offer-notice__body">'
            .'<span class="pmw-offer-notice__badge pmw-offer-notice__badge--save">Best Value · Save 35%</span>'
            .'<h3>Save 35% with Yearly PRO — Just <del>$49</del> $39/year</h3>'
            .'<span class="text">Get a full year of complete eCommerce tracking: Facebook, TikTok &amp; Pinterest Conversion APIs, GA4, Google Ads Enhanced Conversions and priority support. That’s just $3.25/month, billed annually.</span>'
            .'<div class="pmw-offer-notice__actions">'
              .'<a class="offer-btn" target="_blank" href="'.esc_url_raw("https://growcommerce.io/checkout/?product=pixel-tag-manager-for-woocommerce&plan=business_yearly&utm_source=Plugin+WordPress+Notice&utm_medium=Notice+Get+Yearly+Plan&m_campaign=Upsell+at+PixelTagManager+Plugin").'">Get Yearly for $39 →</a>'
              .'<a class="pmw-offer-notice__link" href="'.esc_url_raw(admin_url("admin.php?page=pixel-manager-freevspro")).'">Compare Free vs Pro</a>'
            .'</div>'
          .'</div>'
        .'</div>';
        $yearly_notice = array(
          $notice_id => array(
            "is_active" => true,
            "created_at" => "2026-12-20",
            "html" => $this->pmw_add_admin_notice_html("notice-info", $html, $notice_id)
          )
        );
        // Queue it right behind the monthly offer so it is the next notice shown once that one is dismissed.
        $monthly_pos = array_search("offer_pro_5", array_keys($notices), true);
        if($monthly_pos === false){
          $notices = $yearly_notice + $notices;
        }else{
          $notices = array_slice($notices, 0, $monthly_pos + 1, true) + $yearly_notice + array_slice($notices, $monthly_pos + 1, null, true);
        }
      }

      //****Review ****
      $notice_id = "wp_ptm_review";
      if( !isset($notices[$notice_id]) ){        
        $html = '<div><br><h3>Is the Pixel Tag Manager working as you desire?</h3><span class="text">We’d really appreciate your feedback on Pixel Tag Manager. Your insights can help us make it even better!</span><a class="offer-btn" target="_blank" href="'.esc_url_raw("https://wordpress.org/support/plugin/pixel-manager-for-woocommerce/reviews/").'">Share Your Experience</a></div>';
        $notices[$notice_id] = array(
          "is_active" => true,
          "created_at" => "2023-09-03",
          "html" => $this->pmw_add_admin_notice_html("notice-info", $html, $notice_id)
        );
      }
      /* GA4*/
      $notice_id = "welcome_ga";
      if( !isset($notices[$notice_id]) && !$this->pmw_is_enable_ga3_or_ga4($pixels_option) ){
        $html = 'Start eCommerce tracking with Google Analytics 4 (GA4), Google Ads Conversion, Enhanced Conversions, Dynamic Remarketing and more!! <a href="admin.php?page=pixel-manager"><b><u>Enable</u></b></a>';
        $notices[$notice_id] = array(
          "is_active" => true,
          "created_at" => "2023-02-11",
          "html" => $this->pmw_add_admin_notice_html("notice-info", $html, $notice_id)
        );
      }
           
      $this->save_pmw_admin_notices($notices);
    }

    public function pmw_add_admin_notice_html($type_class ,$html, $html_id){
      return '<div id="'.$html_id.'" class="notice pmw-admin-notice is-dismissible '.$type_class.' '.$html_id.'"><p>'.$html.'</p></div>';
    }

    public function get_plan_features_html(){
      ob_start();
      ?>
      <li><?php esc_attr_e('GrowInsights360 GA4 Dashboard.','pixel-manager-for-woocommerce'); ?></li>
      <li><?php esc_attr_e('Google Analytics 4 Tracking','pixel-manager-for-woocommerce'); ?></li>
      <li><?php esc_attr_e('Google Ads Enhanced Conversion Tracking','pixel-manager-for-woocommerce'); ?></li>
      <li><?php esc_attr_e('Facebook Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
      <li><?php esc_attr_e('Pinterest Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
      <li><?php esc_attr_e('TikTok Ads Pixel tracking','pixel-manager-for-woocommerce'); ?></li>
      <li><?php esc_attr_e('Microsoft Ads Pixel (Bing Ads Pixel)','pixel-manager-for-woocommerce'); ?></li>
      <li><?php esc_attr_e('Snapchat Pixel Tracking','pixel-manager-for-woocommerce'); ?></li>
      <li><?php esc_attr_e('Twitter Ads Pixel tracking','pixel-manager-for-woocommerce'); ?></li>
      <li><?php esc_attr_e('Conversion API for Facebook, TikTok, Pinterest','pixel-manager-for-woocommerce'); ?></li>
      <li><?php esc_attr_e('Advanced Matching data is now sent to Facebook, TikTok, Twitter, Bing, and Pinterest','pixel-manager-for-woocommerce'); ?></li>
      <li><?php esc_attr_e('Premium Support','pixel-manager-for-woocommerce'); ?></li>
      <?php
      return ob_get_clean();
    }
    public function get_plan_features_limited_detailshtml(){
      ob_start();?>
      <td><span class="free plan-yes"></span>(<?php esc_attr_e('Limited','pixel-manager-for-woocommerce'); ?>)</td>
      <td><span class="paid1-plan-yes"></span></td>
      <td><span class="paid2-plan-yes"></span></td>
      <td><span class="paid3-plan-yes"></span></td>
      <?php
      return ob_get_clean();
    }
    public function get_plan_features_limited_allhtml(){
      ob_start();?>
      <td><span class="free plan-yes"></span>(<?php esc_attr_e('Limited','pixel-manager-for-woocommerce'); ?>)</td>
      <td><span class="free plan-yes"></span>(<?php esc_attr_e('Limited','pixel-manager-for-woocommerce'); ?>)</td>
      <td><span class="free plan-yes"></span>(<?php esc_attr_e('Limited','pixel-manager-for-woocommerce'); ?>)</td>
      <td><span class="free plan-yes"></span>(<?php esc_attr_e('Limited','pixel-manager-for-woocommerce'); ?>)</td>
      <?php
      return ob_get_clean();
    }
    /**
     * Allowed HTML for the plugin's own prebuilt admin markup (sidebar, plan feature rows):
     * the standard post tags plus the inline SVG icons used by the offer banner.
     */
    public function get_pmw_allowed_html(){
      $allowed = wp_kses_allowed_html('post');
      $svg_common = array(
        'class' => true,
        'aria-hidden' => true,
        'fill' => true,
        'stroke' => true,
        'stroke-width' => true,
        'stroke-linecap' => true,
        'stroke-linejoin' => true
      );
      $allowed['svg'] = $svg_common + array('viewbox' => true, 'width' => true, 'height' => true, 'xmlns' => true, 'role' => true, 'focusable' => true);
      $allowed['polyline'] = $svg_common + array('points' => true);
      $allowed['circle'] = $svg_common + array('cx' => true, 'cy' => true, 'r' => true);
      $allowed['path'] = $svg_common + array('d' => true);
      return $allowed;
    }
    public function get_sidebar_html($is_pro_version, $plan_name){
      ob_start();
      ?>
      <div class="pmw_right_sidebar <?php echo (!$is_pro_version)?"pmw_right_sidebar-bg":""; ?>" id="pmw_right_sidebar">
        <div>
          <div class="pmw-sec-1 pmw-pro-plan-sell-box mb-3">
            <ul>
              <li><?php esc_attr_e("Your plan ",'pixel-manager-for-woocommerce'); ?><a class="pmw-pro-bg" href="<?php echo esc_url_raw("admin.php?page=pixel-manager-account"); ?>"><?php echo esc_attr($plan_name); ?></a></li>
            </ul>
          </div>
          <div class="pmw-sec-2">
            <ul>
              <li><a target="_blank" href="<?php echo esc_url_raw("https://growcommerce.io/documentation/pixel-tag-manager-for-woocommerce/introduction/"); ?>" class="pmw_link-list-link"><?php echo esc_attr__('Installation Manual', 'pixel-manager-for-woocommerce'); ?></a></li>
              <li><?php echo esc_attr__('( Need help? Email support@growcommerce.io )', 'pixel-manager-for-woocommerce'); ?></li>
            </ul>
          </div>
          <aside class="sidebar">
            <div class="sidebar-banner">
              <!-- Ambient floating shapes -->
              <div class="banner-shape banner-shape-1"></div>
              <div class="banner-shape banner-shape-2"></div>
              <div class="banner-shape banner-shape-3"></div>
              <div class="banner-inner">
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
                <!-- CTA button: Free Vs Pro pricing section (page is registered for free users only) -->
                <?php if(!$is_pro_version){ ?>
                <a href="<?php echo esc_url(admin_url('admin.php?page=pixel-manager-freevspro#pmw-pricing-plans')); ?>" class="banner-cta">
                <?php }else{ ?>
                <a target="_blank" href="<?php echo esc_url('https://growcommerce.io/product/pixel-tag-manager-for-woocommerce/?utm_source=Plugin+sidebar+Banner+Screen&utm_medium=Explore+Plans&m_campaign=Upsell+at+PixelTagManager+Plugin'); ?>" class="banner-cta">
                <?php } ?>
                <?php echo esc_attr__('Explore Plans – Starting at $5 →', 'pixel-manager-for-woocommerce'); ?>
                </a>
                <!-- Secondary link -->
                <a target="_blank" href="<?php echo esc_url('https://growcommerce.io/product/pixel-tag-manager-for-woocommerce/?utm_source=Plugin+sidebar+Banner+Screen&utm_medium=Pricing+page&m_campaign=Upsell+at+PixelTagManager+Plugin'); ?>" class="banner-secondary">
                <?php echo esc_attr__('View all plans &amp; features', 'pixel-manager-for-woocommerce'); ?>
                </a>
              </div>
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
          </aside>
        </div>
      </div>
      <?php
      return ob_get_clean();
    }

    public function pmw_pixels_license_key_check($license_key){
      $PMW_API = new PMW_AdminAPIHelper();
      $license_key = sanitize_text_field($license_key);
      $status = "0";
      if($license_key != ""){
        $fields = array(
          "license_key" => $license_key
        );
        $store_id = $this->get_store_id();
        if($store_id != ""){          
          $data = array(
            "store_id" => sanitize_text_field($store_id),
            "website" => esc_url_raw(get_site_url()),
            "license_key" => $fields["license_key"],
            "status" => $status
          );
          $args = array(
            'timeout' => 10000,
            'headers' => array(
              'Authorization' => "Bearer PMDZCXJL==",
              'Content-Type' => 'application/json'
            ),
          'body' => wp_json_encode($data)
          );
          $PMW_API->pmw_api_call("license/update", $args);
          $PMW_API->update_store_api_data();          
        }
      }
    }    
  }
endif;
new PMW_AdminHelper();