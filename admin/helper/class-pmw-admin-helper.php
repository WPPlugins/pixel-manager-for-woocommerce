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
    public function __construct() {
      //$this->includes();
      add_action('init',array($this, 'init'));
    }
    public function init(){
      add_filter('sanitize_option_pmw_pixels_option', array($this, 'sanitize_option_pmw_general'), 10, 2);
      add_filter('sanitize_option_pmw_api_store', array($this, 'sanitize_option_pmw_general'), 10, 2);
      add_filter('sanitize_option_pmw_migration', array($this, 'sanitize_option_pmw_general'), 10, 2);      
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
     * API options save
     **/
    public function save_pmw_api_store($data){
      update_option("pmw_api_store", serialize( $data ));
    }

    public function get_pmw_api_store(){
      return unserialize( get_option("pmw_api_store"));
    }
    /**
     * validate pixels function
     **/
    protected function is_facebook_pixel_id( $string ){
      if( empty($string) ){
        return true;
      }
      $re = '/^\d{14,16}$/m';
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

    protected function validate_with_regex( string $re, $string ){
      preg_match_all( $re, $string, $matches, PREG_SET_ORDER, 0 );      
      if( isset( $matches[0] ) ){
        return true;
      }else{
        return false;
      }    
    }

    public function get_product_data(array $pixels_option= array(), $product_status = "1"){
      $product_data = array();
      if(empty($pixels_option)){
        $pixels_option = $this->get_pmw_pixels_option();
      }
      return array(
        "settings" => $pixels_option,
        "status" => $product_status,
        "version" => PIXEL_MANAGER_FOR_WOOCOMMERCE_VERSION,
        "domain" => esc_url_raw(get_site_url()),
        "update_date" => date("Y-m-d")
      );
    }
    /*public function get_pixels(){
      return array(
        "facebook_pixel" => array(
          "id" =>"facebook_pixel"
        ),"pinterest_pixel" => array(
          "id" =>"pinterest_pixel" 
        ),"snapchat_pixel" => array(
          "id" =>"snapchat_pixel" 
        ),"bing_pixel" => array(
          "id" =>"bing_pixel"
        ),"twitter_pixel" => array(
          "id" =>"bing_pixel"
        )
      );
    }*/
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
      return "https://growcommerce.io/pricings/?product=pixel-tag-manager-for-woocommerce";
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
        return false;
      }else{
        return true;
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
        $api_store = (object)$this->get_pmw_api_store();
        $max_pixels_free = (isset($api_store->pixels_allow->max_free_pixels) && $api_store->pixels_allow->max_free_pixels >= 3 )?$api_store->pixels_allow->max_free_pixels:3;
        $plan_id = isset($api_store->plan_id)?$api_store->plan_id:1;
        if($plan_id == 1){
          foreach($pixels_option as $key => $val){
            if(isset($api_store->pixels_allow->pixels->$key) && isset($val["is_enable"]) && $val["is_enable"] != null){
              if(isset($val["is_enable"]) && !$api_store->pixels_allow->pixels->$key->is_free){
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
        }
      }
    }
    
  }
endif;
new PMW_AdminHelper();