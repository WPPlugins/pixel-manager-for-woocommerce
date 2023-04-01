<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       
 * @since      1.0.0
 *
 * @package    
 * @package    PMW_Pixel
 * PixelManagerDataLayer, PixelManagerEvent, PixelManagerOptions
 */
if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly
}

if(!class_exists('PMW_PixelManager')):
  class PMW_PixelManager extends PMW_Pixel {
    protected $options;
    protected $PixelItemFunction;
    public $PixelManagerDataLayer = array();
    protected $version;
    protected $PMW_AdminHelper;
    protected $api_store;
    protected $is_pro_version;
    protected $is_ga4_data_layer_call;
    public function __construct( $options ){
      $this->version = PIXEL_MANAGER_FOR_WOOCOMMERCE_VERSION;
      $this->options = $options;
      $this->req_int();
      $this->PMW_AdminHelper = new PMW_AdminHelper();
      $this->api_store = (object)$this->PMW_AdminHelper->get_pmw_api_store();
      $this->is_pro_version = $this->PMW_AdminHelper->pmw_is_pro_version($this->api_store);
      $this->is_pro_version = true;
      $this->PixelItemFunction = new PMW_PixelItemFunction();
      $this->is_ga4_data_layer_call = $this->is_ga4_data_layer_call();
      add_action( 'wp_head', array( $this, 'init_in_wp_head') , 120);
      if ( did_action( 'wp_body_open' ) ) {       
        add_action( 'wp_body_open', array($this,'init_in_wp_body') );
      }
      add_action( 'woocommerce_after_shop_loop_item',[ $this, 'PMW_injectproduct_id_tag' ], 10 );
      add_filter( 'woocommerce_blocks_product_grid_item_html', [ $this, 'PMW_injectproduct_id_tag_for_blocks' ], 10,  3  );

     // add_filter( 'woocommerce_related_products_args', 'PMW_woocommerce_add_related_to_loop' );
     // add_filter( 'woocommerce_output_related_products_args', 'PMW_woocommerce_add_related_to_loop' );
      
     // add_filter( 'woocommerce_related_products_columns', 'PMW_woocommerce_add_related_to_loop' );
      //add_filter( 'woocommerce_cross_sells_columns', 'PMW_woocommerce_add_cross_sell_to_loop' );
     // add_filter( 'woocommerce_upsells_columns', 'PMW_woocommerce_add_upsells_to_loop' );

      add_action("wp_footer", array($this, "PMW_create_products_data_object"));
      add_action( 'wp_enqueue_scripts', array($this,'enqueue_scripts'));

      add_action('wp_ajax_pmw_call_facebook_converstion_api', array($this, 'pmw_call_facebook_converstion_api'));
      add_action('wp_ajax_nopriv_pmw_call_facebook_converstion_api', array($this, 'pmw_call_facebook_converstion_api'));
        
    }
    public function req_int(){
      if (!class_exists('PMW_PixelItemFunction')) {
        require_once('class-pixel-item-function.php');
      }
      if (!class_exists('PMW_AdminHelper')) {
        require_once(PIXEL_MANAGER_FOR_WOOCOMMERCE_DIR . 'admin/helper/class-pmw-admin-helper.php');
      }
    }
    public function enqueue_scripts() {
      wp_enqueue_script("pmw-pixel-manager.js", esc_url_raw(PIXEL_MANAGER_FOR_WOOCOMMERCE_URL . '/admin/pixels/js/pixel-manager.js'), array('jquery'), $this->version, false);
    }

    public function init_in_wp_head(){
      $this->inject_option_data_layer();     
      $this->inject_gtm_data_layer();      
      $this->PMW_woocommerce_inject_data_layer_product();
      $this->PMW_PixelManagerPageType();
    }

    public function init_in_wp_body(){
    ?><!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KQB9QJ7"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    <?php   
    }

    public function inject_gtm_data_layer(){
      ?><!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-KQB9QJ7');</script>
<!-- End Google Tag Manager --><?php if (!did_action( 'wp_body_open' ) ) {?><!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KQB9QJ7"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
      <?php 
      }
    }
    /*setting DataLayer */
    public function inject_option_data_layer(){
      unset($this->options["privecy_policy"]);
      unset($this->options["user"]);
      ?>
    <script type="text/javascript" data-pagespeed-no-defer data-cfasync="false">
      var pmw_f_ajax_url = '<?php echo esc_url_raw(admin_url( 'admin-ajax.php' )); ?>';
      window.PixelManagerOptions= window.PixelManagerOptions || [];
      window.PixelManagerOptions = <?php echo json_encode($this->options); ?>;
    </script>
      <?php
    }
    /*public function PMW_woocommerce_add_related_to_loop($arg){
      global $woocommerce_loop;
      $woocommerce_loop['listtype'] = __( 'Related Products', 'pixel-manager-for-woocommerce' );
      exit;
      return $arg;
    }
    function PMW_woocommerce_add_cross_sell_to_loop( $arg ) {
      global $woocommerce_loop;
      $woocommerce_loop['listtype'] = __( 'Cross-Sell Products', 'pixel-manager-for-woocommerce' );
      return $arg;
    }
    function PMW_woocommerce_add_upsells_to_loop( $arg ) {
      global $woocommerce_loop;
      $woocommerce_loop['listtype'] = __( 'Upsell Products', 'pixel-manager-for-woocommerce' );
      return $arg;
    }*/
    /**
     * list product List DataLayer
     **/
    public function PMW_injectproduct_id_tag(){
      if(!is_array($this->PixelManagerDataLayer) ){
          $this->PixelManagerDataLayer = array();
      }
      global $product;
      global $wp_query, $woocommerce_loop;
      if ( ! isset( $product ) ) {
        return;
      }
      if ( ! ( $product instanceof WC_Product ) ) {
        return false;
      }
      $listtype = '';
      if ( is_search() ) {
        $listtype = __( 'Search Results', 'pixel-manager-for-woocommerce' );
      }else if ( isset( $woocommerce_loop['listtype'] ) && ( '' !== $woocommerce_loop['listtype'] ) ) {
        $listtype = $woocommerce_loop['listtype'];
      }else {
        $listtype = __( 'General Product List', 'pixel-manager-for-woocommerce' );
      }

      $itemix = '';
      if ( isset( $woocommerce_loop['loop'] ) && ( '' !== $woocommerce_loop['loop'] ) ) {
        $itemix = $woocommerce_loop['loop'];
      }
      $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
      $posts_per_page = get_query_var( 'posts_per_page' );
      if ( $posts_per_page < 1 ) {
        $posts_per_page = 1;
      }
      $additional_product_attributes = array(
        'productlink'  => get_permalink(),
        'listname'     => $listtype,
        'listposition' => (int) $itemix + ( $posts_per_page * ( $paged - 1 ) ),
      );
      $data = $this->PixelItemFunction->get_product_details_for_datalayer($product, $additional_product_attributes);
      $this->PixelManagerDataLayer['product_list'][] = $data;
    }
    /**
     * list product List DataLayer for short code block
     **/
    public function PMW_injectproduct_id_tag_for_blocks($html, $data, $product){
      if(!is_array($this->PixelManagerDataLayer) ){
        $this->PixelManagerDataLayer = array();
      }
      global $product;
      global $wp_query, $woocommerce_loop;
      if ( ! isset( $product ) ) {
        return;
      }
      if ( ! ( $product instanceof WC_Product ) ) {
        return false;
      }
      $listtype = '';
      if ( is_search() ) {
        $listtype = __( 'Search Results', 'pixel-manager-for-woocommerce' );
      }else if ( isset( $woocommerce_loop['listtype'] ) && ( '' !== $woocommerce_loop['listtype'] ) ) {
        $listtype = $woocommerce_loop['listtype'];
      }else {
        $listtype = __( 'General Product List', 'pixel-manager-for-woocommerce' );
      }

      $itemix = '';
      if ( isset( $woocommerce_loop['loop'] ) && ( '' !== $woocommerce_loop['loop'] ) ) {
        $itemix = $woocommerce_loop['loop'];
      }
      $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
      $posts_per_page = get_query_var( 'posts_per_page' );
      if ( $posts_per_page < 1 ) {
        $posts_per_page = 1;
      }
      $additional_product_attributes = array(
        'productlink'  => get_permalink(),
        'listname'     => $listtype,
        'listposition' => (int) $itemix + ( $posts_per_page * ( $paged - 1 ) ),
      );
      $data = $this->PixelItemFunction->get_product_details_for_datalayer($product, $additional_product_attributes);
      $this->PixelManagerDataLayer['product_list'][] = $data;
    }
    /**
     * print PixelManagerDataLayer
     **/
    public function PMW_create_products_data_object(){
      $this->PixelManagerDataLayer['currency'] = get_woocommerce_currency();
      $this->PixelManagerDataLayer['event_id'] = (string)$this->get_fb_event_id();
      ?>
      <script type="text/javascript" data-pagespeed-no-defer data-cfasync="false">
        window.PixelManagerDataLayer = window.PixelManagerDataLayer || [];
        window.PixelManagerDataLayer.push({data:<?php echo json_encode($this->PixelManagerDataLayer); ?>});
        /**
         * start GTM for Google Analytics with GTM
         **/
        //var is_pro_version = <?php echo esc_js($this->is_pro_version); ?>;
        window.addEventListener('load', call_ga4_data_layer,true);
        function call_ga4_data_layer(){
          var is_ga4_data_layer_call = '<?php echo esc_js($this->is_ga4_data_layer_call); ?>'; 
          var PMW_JS = new PMW_PixelManagerJS();       
          if(is_ga4_data_layer_call && Object.keys(PixelManagerDataLayer[0]["data"]).length >0 ){
            PMW_JS.ManageEcommerceEvents(PixelManagerDataLayer[0]["data"]);
          }
          PMW_JS.ViewItemFB(PixelManagerDataLayer[0]["data"]["product_single"]);
        }
      </script>
      <?php      
    }
    public function PMW_woocommerce_inject_data_layer_product(){
      if ( is_product() ) {
        //global $product;
        $product = wc_get_product( get_the_id() );
        $this->PixelManagerDataLayer["PageType"] = "ProductDetailView";
        $this->PixelManagerDataLayer["PoductType"] = $product->get_type();      
        if ( is_object( $product ) ) {
          $this->get_product_data_layer_script( $product, false, true );
        } else {
          wc_get_logger()->debug( 'woocommerce_inject_product_data_on_product_page provided no product on a product page: .' . get_the_id(), [
              'source' => 'pixel_manager_for_woocommerce',
          ] );
        }        
        if ( $product->is_type( 'grouped' ) ) {
          foreach ( $product->get_children() as $product_id ) {
            $product = wc_get_product( $product_id );                
            if ( is_object( $product ) ) {
              $this->get_product_data_layer_script( $product, false, true );
            } else {
              $this->log_problematic_product_id( $product_id );
            }
          
          }
        }
        if ( $product->is_type( 'variable' ) ) {
          foreach ( $product->get_available_variations() as $key => $variation ) {
            $variable_product = wc_get_product( $variation['variation_id'] );
            if ( is_object( $variable_product ) ) {
              $this->get_product_data_layer_script( $variable_product, false, true );
            } else {
              $this->log_problematic_product_id( $variation['variation_id'] );
            }            
          }
        }
      }elseif ( is_search() ) {
        $search_data = array(
          "keyword"   => (isset($_GET["s"]))?sanitize_text_field($_GET["s"]):"",
          "post_type" => (isset($_GET["post_type"]))?sanitize_text_field($_GET["post_type"]):""
        );
        $this->PixelManagerDataLayer['search'] = $search_data;
      }elseif ( (is_cart() || is_checkout()) && !is_order_received_page()  ) {
        //global  $wp_query, $woocommerce ;
        $cart_obj = WC()->cart->get_cart();
        foreach ( $cart_obj as $cart_i_key => $values ) {
          $product_id = (isset($values['product_id']))?$values['product_id']:"";
          if((isset($values['variation_id'])) && $values['variation_id']){
            $product_id = $values['variation_id'];
          }
          $product = wc_get_product( $product_id );

          $data = $this->PixelItemFunction->get_product_details_for_datalayer($product);
          $data['quantity'] = (int)$values['quantity'];
          $this->PixelManagerDataLayer['checkout']['cart_product_list'][$product_id] = $data;
        }

        $cart_data = array(
          "sub_total"   => (float)WC()->cart->get_cart_contents_total(),
          "cart_total"  => (float)$this->get_order_total("cart", WC()->cart),
          "tax"         => (float)WC()->cart->get_taxes_total(),
          "shipping"    => (float)WC()->cart->get_shipping_total(),
          "discount"    => (float)WC()->cart->get_discount_total(),
          "currency"    => $this->PixelItemFunction->get_woo_currency()
        );
        if(!empty($this->PixelManagerDataLayer) && isset($this->PixelManagerDataLayer['checkout'])){
          $this->PixelManagerDataLayer['checkout'] = array_merge( $this->PixelManagerDataLayer['checkout'], $cart_data );
        }

        if(is_cart()){
          ?>
          <script type="text/javascript" data-pagespeed-no-defer data-cfasync="false">
            var is_ga4_data_layer_call = '<?php echo esc_js($this->is_ga4_data_layer_call); ?>';
            window.addEventListener('load', call_view_cart,true);
            function call_view_cart(){
              if(is_ga4_data_layer_call && Object.keys(PixelManagerDataLayer[0]["data"]["checkout"]).length >0 ){
                var PMW_JS = new PMW_PixelManagerJS("", false);
                PMW_JS.ViewCart();
              }
            }        
          </script>
          <?php
        }else if(is_checkout() && !is_order_received_page()){
          ?>
          <script type="text/javascript" data-pagespeed-no-defer data-cfasync="false">
            var is_ga4_data_layer_call = '<?php echo esc_js($this->is_ga4_data_layer_call); ?>';
            window.addEventListener('load', call_view_checkout,true);
            function call_view_checkout(){
              var PMW_JS = new PMW_PixelManagerJS("", false);
              if(is_ga4_data_layer_call && Object.keys(PixelManagerDataLayer[0]["data"]["checkout"]).length >0 ){
                PMW_JS.BeginCheckout();
              }
              PMW_JS.BeginCheckoutFB();
            }        
          </script>
          <?php
        }
      }elseif ( is_order_received_page() ) {
        if( $this->PixelItemFunction->get_order_from_order_received_page() ) {
          $order = $this->PixelItemFunction->get_order_from_order_received_page();        
          $order_items = $order->get_items();
          if( is_user_logged_in() ) {
            $user = get_current_user_id();
          }else{
            $user = $order->get_billing_email();
          }
          if(!empty($order_items)){
            foreach((array)$order_items as $order_item){
              $product_id = $this->PixelItemFunction->get_variation_id_or_product_id($order_item->get_data(), true);
              $product = wc_get_product( $product_id );
              $data = $this->PixelItemFunction->get_product_details_for_datalayer($product);
              
              $data['quantity'] = (int)$order_item['quantity'];
              $this->PixelManagerDataLayer['checkout']['cart_product_list'][$product_id] = $data;
            }
          }
          $coupon = $order->get_coupon_codes();
          $coupon = (is_array($coupon) && !empty($coupon))?$coupon[0]:"";
          $order_data = array(
            "id"              => $order->get_order_number(),
            //"total"         => $order->get_total(),
            "total"           => (float)$this->get_order_total("order_received", $order),
            "discount"        => $order->get_total_discount(),
            "tax"             => (string) $order->get_total_tax(),
            "shipping"        => (string) $order->get_total_shipping(),
            "coupon"          => $coupon,
            "currency"        => $order->get_currency(),
            "payment_method"  => $order->get_payment_method()
          );
          $this->PixelManagerDataLayer['checkout'] = array_merge( $this->PixelManagerDataLayer['checkout'], $order_data );
          if($this->is_ga4_data_layer_call && $this->is_google_ads_enhanced_conversion_enable()){
            $this->PixelManagerDataLayer['checkout']['enhance_conversion_user_data'] = $this->get_user_data();
          }
          ?>
          <script type="text/javascript" data-pagespeed-no-defer data-cfasync="false">
            var is_ga4_data_layer_call = '<?php echo esc_js($this->is_ga4_data_layer_call); ?>';
            window.addEventListener('load', call_purchase,true);
            function call_purchase(){
              var PMW_JS = new PMW_PixelManagerJS("", false);
              if(is_ga4_data_layer_call && Object.keys(PixelManagerDataLayer[0]["data"]["checkout"]).length >0 ){
                PMW_JS.Purchase();
              }
              PMW_JS.PurchaseFB();
            }        
          </script>
          <?php
        }
      }
    }

    public function get_product_data_layer_script($product, $set_position = true, $meta_tag = false){
      if (!is_object($product)) {
        wc_get_logger()->debug('get_product_data_layer_script received an invalid product', ['source' => 'PixelManagerWoocommerce']);
        return '';
      }
      $data = $this->PixelItemFunction->get_product_details_for_datalayer($product);
      $this->PixelManagerDataLayer['product_single'][$product->get_id()] = $data;
    }

    public function PMW_PixelManagerPageType(){
      $PageType = "";
      if ( is_product_category() ) {
        $PageType = __('CategoryPage', 'pixel-manager-for-woocommerce');
      } elseif ( is_product_tag() ) {
        $PageType = __('ProductTagPage', 'pixel-manager-for-woocommerce');
      } elseif ( is_search() ) {
        $PageType = __('SearchPage', 'pixel-manager-for-woocommerce');
      } elseif ( is_shop() ) {
        $PageType = __('ShopPage', 'pixel-manager-for-woocommerce');
      } elseif ( is_product() ) {
        $PageType = __('ProductPage', 'pixel-manager-for-woocommerce');
      } elseif ( is_cart() ) {
        $PageType = __('CartPage', 'pixel-manager-for-woocommerce');
      } elseif ( is_front_page() ) {
        $PageType = __('HomePage', 'pixel-manager-for-woocommerce');
      } elseif ( is_checkout() && !is_order_received_page() ) {
        $PageType = __('CheckoutPage', 'pixel-manager-for-woocommerce');
      } else if ( is_order_received_page() ) {
        $PageType = __('OrderReceivedPage', 'pixel-manager-for-woocommerce');
      }else{
        $PageType = __('OtherPage', 'pixel-manager-for-woocommerce');        
      }
      ?>
      <script type="text/javascript" data-cfasync="false">
        window.PixelManagerEvent= "<?php echo esc_js($PageType); ?>";
      </script>
      <?php
    }
    /**
     * AJAX call for Facebook API
     **/
    public function pmw_call_facebook_converstion_api(){
      if(isset($this->options['fb_conversion_api']['is_enable']) && $this->options['fb_conversion_api']['is_enable'] ){
        $event_name = isset($_POST['fb_event'])?sanitize_text_field($_POST['fb_event']):"";        
        $event_id = isset($_POST['event_id'])?sanitize_text_field($_POST['event_id']):"";
        $fb_contents = [];
        if($event_name != ""){       
          if(!empty($_POST['prodct_data']) ){
            foreach($_POST['prodct_data'] as $fb_val){
              $fb_contents[] = array(
                "id" => isset($fb_val['id'])?sanitize_text_field($fb_val['id']):"",
                "quantity" => isset($fb_val['quantity'])?sanitize_text_field($fb_val['quantity']):"1",
                "item_price" => isset($fb_val['price'])?sanitize_text_field($fb_val['price']):(isset($fb_val['item_price'])?sanitize_text_field($fb_val['item_price']):"")
              );
            }
          }

          $value = isset($_POST['custom_data']['value'])?sanitize_text_field($_POST['custom_data']['value']):"0";
          $content_type = isset($_POST['custom_data']['content_type'])?sanitize_text_field($_POST['custom_data']['content_type']):"product";

          $content_ids = [];
          if(!empty($_POST['custom_data']['content_ids']) ){
            foreach($_POST['custom_data']['content_ids'] as $fb_val){
              $content_ids[] = sanitize_text_field($fb_val);
            }
          }
          $args =  array(
            "event_name" => $event_name,
            "event_time" => time(),
            "event_id"   => $event_id,
            "event_source_url" => get_permalink(),
            "action_source" => "website",
            "user_data" => $this->pmw_get_facebook_user_data(),
            "contents" => $fb_contents,
            "custom_data" => [ 
              "value" => $value,
              "currency" => get_woocommerce_currency(),
              "content_type" => $content_type,
              "content_ids" => $content_ids
            ]
          );
          $this->pmw_call_fb_conversions_api_events($args, $this->options);
          echo json_encode(array('status' => 'success', 'message' => $event_name));
          exit;
        }
        
      }
    }// pmw_call_facebook_converstion_api

  }
endif;