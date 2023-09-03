<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://growcommerce.io/
 * @since      1.0.0
 *
 * @package    Pixel_Manager_For_Woocommerce
 * @package    Pixel_Manager_For_Woocommerce/admin/partials
 * Pixel Tag Manager
 */

if(!defined('ABSPATH')){
	exit; // Exit if accessed directly
}
if(!class_exists('PMW_PixelsUpgradePro')){
	class PMW_PixelsUpgradePro extends PMW_AdminHelper{
    protected $price_plan_link;
    public function __construct( ) {
      $this->price_plan_link = $this->get_price_plan_link();
      $this->req_int();
      $this->load_html();
    }
    public function req_int(){
    }
    protected function load_html(){
      $this->page_html();
      //$this->page_js();
    }
    /**
     * Page HTML
     **/
    protected function page_html(){
      //wp_redirect($this->price_plan_link);
      ?>
      <script type="text/javascript">          
       var a = document.createElement("a");
        a.href = "<?php echo $this->price_plan_link; ?>";
        document.body.appendChild(a);
        a.click();
        a.remove();        
      </script>
      <?php
      exit;
    }
    /**
     * Page JS
     **/
    protected function page_js(){
    }
	}
}