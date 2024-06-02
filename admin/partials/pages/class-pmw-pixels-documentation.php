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
if(!class_exists('PMW_PixelsDocumentation')){
  class PMW_PixelsDocumentation extends PMW_AdminHelper{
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
      $this->load_html();
    }
    protected function load_html(){
      $this->page_html();
    }
    /**
     * Page HTML
     **/
    protected function page_html(){
      //echo $this->get_store_id();
      ?>
       <div class="grow-doc-iframe"> 
        <iframe src="https://growcommerce.io/doc/pixel-manager/" style="height: 850px;" width="100%" frameborder="0"></iframe>
      </div>
      <?php
    }
  }
}