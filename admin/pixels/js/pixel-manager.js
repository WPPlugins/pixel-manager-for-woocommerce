window.dataLayer = window.dataLayer || [];
class PMW_PixelManagerJS {
  constructor(options = {}, is_Bindings = true){    
    this.options = {
      esc_tracking: true
    };
    if(options){
      Object.assign(this.options, options);
    }
    this.PixelManagerDataLayer = PixelManagerDataLayer[0]["data"];
    this.PMWEventID = this.PixelManagerDataLayer.event_id;
    this.PixelManagerOptions = PixelManagerOptions;
    if(is_Bindings == true){
      //console.log(this.options);
      this.addEventBindings();
      //GA4
      if(this.isGA3ORGA4Enable()){
        this.ListProductSelectItemEventBindings();
        this.ListProductaddToCartEventBindings(); 
        this.singleProductaddToCartEventBindings();
        this.RemoveToCartClickEventBindings();
        this.CheckoutEventBindings();
      }
    }
    this.LineItemReq = {    
      item_id       : 'id',
      item_name     : 'name',
      item_category : 'category',
      index         : 'listposition',
      //item_brand:'brand',
      item_variant  : 'variant',
      price         : 'price',
      currency      : "currency",
      quantity      : 'quantity',
      item_list_name: 'listname'
    };
    this.is_begin_checkout_fired = false;
    this.is_shipping_fired = false;
    /*var variations = jQuery('.variations_form').data( 'product_variations' );
    var variation = this.get_item_form_items_by_key_val(variations, 'variation_id', 132);*/
  }
  addEventBindings(){
    var add_to_cart_btn = document.querySelectorAll(".add_to_cart_button:not(.product_type_variable), .ajax_add_to_cart, .single_add_to_cart_button");    
    if(add_to_cart_btn.length > 0){
      for (let i = 0; i < add_to_cart_btn.length; i++) {
        add_to_cart_btn[i].addEventListener("click", () => Datahelper.AddToCartClick(event));
      }
    }
    //Remove Cart
    jQuery(document).on("click",".remove", function(event){
      Datahelper.RemoveToCartClick(event);
    });   
  }
  //GA4
  RemoveToCartClickEventBindings(){
    var elements  = document.querySelectorAll("a[href*=\"?remove_item\"]");
    if(elements.length > 0){
      for (var i = 0; i < elements.length; i++) {
        if(elements[i]){
          elements[i].addEventListener("click", () => this.RemoveToCartClick());
        }
      }
    }
  }
  singleProductaddToCartEventBindings(){
    var single_btn = document.querySelectorAll("button[class*='btn-buy-shop'],button[class*='single_add_to_cart_button'], button[class*='add_to_cart']");
    if(single_btn.length > 0){
      single_btn[0].addEventListener("click", () => this.AddToCartClick(event));
    }    
  }
  ListProductaddToCartEventBindings(){
    var elements = document.querySelectorAll("a[href*=add-to-cart]");
    if(elements.length > 0){
      for (var i = 0; i < elements.length; i++) {
        if(elements[i]){
          elements[i].addEventListener("click", () => this.ListAddToCartClick());
        }
      }
    }    
  }
  ListProductSelectItemEventBindings(){
    var elements = document.querySelectorAll("a:not([href*=add-to-cart],.product_type_variable, .product_type_grouped");
    if(elements.length > 0){
      for (var i = 0; i < elements.length; i++) {
        if(elements[i]){
          elements[i].addEventListener("click", () => this.ListSelectItemClick());
        }
      }
    }    
  }
  CheckoutEventBindings(){
    var this_var = this;
    jQuery( document ).on("click", "#place_order", function(event){
      this_var.AddPaymentInfo();
    }); 
    document.addEventListener( 'change', function( e ) {
      let event_target_element = e.target;
      if(!event_target_element){
        return true;
      }
      if(!event_target_element.closest( 'input[name^=shipping_method]' )){
        return true;
      }
      this_var.AddShippingInfo();
    });
  }
  ListSelectItemClick(){
    var this_var =  event.currentTarget;
    var href = this_var.getAttribute( 'href' );
    //console.log(href);
    if(this.PixelManagerDataLayer.hasOwnProperty('product_list')){
      var Item = this.GetProductFromProductListByURL(this.PixelManagerDataLayer.product_list, 'productlink', href);
      var Items = this.GetLineItem(Item, this.LineItemReq);
      var PMWEvent = {
        event: "select_item",
        ecommerce: {
          items: [Items]
        }
      };
      dataLayer.push(PMWEvent);
    }
  }
  AddToCartClick(event){
    if(this.PixelManagerDataLayer.PageType == "ProductDetailView"){
      var ProductType = this.PixelManagerDataLayer.PoductType;
      var Items = [], ProductId = "";
      var Quantity = Number(jQuery('.input-text.qty').val());
      if (!Quantity && Quantity !== 0) Quantity = 1;
      if(ProductType == "simple"){
        ProductId = event.target.getAttribute('value');  
      }else if(ProductType == "variable"){
        /*var variations = jQuery('.variations_form').data( 'product_variations' );*/
        var VariationObj = document.getElementsByName("variation_id");
        if (VariationObj.length > 0) {
          ProductId = VariationObj[0].value;
        }        
      }
      var Product = this.PixelManagerDataLayer.product_single;
      if(Product.hasOwnProperty(ProductId)){
        Product = Product[ProductId];
      }
      Product["quantity"] = Quantity;
      Items = this.GetLineItem(Product, this.LineItemReq);
      var PMWEvent = {
        event: "add_to_cart",
        ecommerce: {
          items: [Items]
        }
      };
      dataLayer.push(PMWEvent);
      //Facebook Conversio API
      if(this.isFacebookConversionAPIEnable()){
        var data = {
          action: "pmw_call_facebook_converstion_api",
          fb_event:"AddToCart",
          event_id:this.PMWEventID+ProductId,
          prodct_data:[{id:Product.id,quantity:Product.quantity, price:Product.price}],
          custom_data :{
            value: Product.price,
            //currency: this.PixelManagerDataLayer.currency,
            content_ids: [ProductId],
            content_type: "product"
          }
        };
        jQuery.ajax({
          type: "POST",
          dataType: "json",
          url:  pmw_f_ajax_url,
          data: data,
          beforeSend: function () {        
          },
          success: function (response) {
            //console.log(response);
          }
        });
      }
      //End Facebook Conversio API
    }
  }
  ListAddToCartClick(){
    var this_var =  event.currentTarget;
    var href = this_var.getAttribute( 'href' );
    var product_id = this.getParameterByName("add-to-cart",href);
    var Item = this.GetProductFromProductList(product_id);
    var Items = this.GetLineItem(Item, this.LineItemReq);
    var PMWEvent = {
      event: "add_to_cart",
      ecommerce: {
        items: [Items]
      }
    };
    dataLayer.push(PMWEvent);
    //Facebook Conversio API
    if(this.isFacebookConversionAPIEnable()){
      var data = {
        action: "pmw_call_facebook_converstion_api",
        fb_event:"AddToCart",
        event_id:this.PMWEventID+product_id,
        prodct_data:[{id:product_id,quantity:Item.quantity, price:Item.price}],
        custom_data :{
          value: Item.price,
          //currency: this.PixelManagerDataLayer.currency,
          content_ids: [product_id],
          content_type: "product"
        }
      };
      jQuery.ajax({
        type: "POST",
        dataType: "json",
        url:  pmw_f_ajax_url,
        data: data,
        beforeSend: function () {        
        },
        success: function (response) {
          //console.log(response);
        }
      });
    }
    //End Facebook Conversio API
  }
  RemoveToCartClick(){
    var anchor = event.target.closest("a");
    if (anchor){
      var href = anchor.getAttribute('href');
      if(href.includes('remove_item')){  
        var product_id = event.target.getAttribute('data-product_id');             
        var Item = this.GetProductFromCartProductList(product_id);
        var Items = this.GetLineItem(Item, this.LineItemReq);
        var PMWEvent = {
          event: "remove_from_cart",
          ecommerce: {
            currency: this.PixelManagerDataLayer.currency,
            value: parseFloat(Items.price*Items.quantity).toFixed(2),
            items: [Items]
          }
        };
        dataLayer.push(PMWEvent);        
      }
    }
  }
  ViewCart(){
    if(this.PixelManagerDataLayer.hasOwnProperty('checkout') && this.PixelManagerDataLayer.checkout.hasOwnProperty('cart_product_list')){
      var Items = this.GetLineItems(this.PixelManagerDataLayer.checkout.cart_product_list, this.LineItemReq);
      var PMWEvent = {
        event: "view_cart",
        ecommerce: {
          currency: this.PixelManagerDataLayer.currency,
          value: this.PixelManagerDataLayer.checkout.cart_total,
          items: Items
        }
      };
      dataLayer.push(PMWEvent);
    }
  }
  BeginCheckout(){
    if(this.is_begin_checkout_fired == false && this.PixelManagerDataLayer.hasOwnProperty('checkout') && this.PixelManagerDataLayer.checkout.hasOwnProperty('cart_product_list')){
      var Items = this.GetLineItems(this.PixelManagerDataLayer.checkout.cart_product_list, this.LineItemReq);
      var PMWEvent = {
        event: "begin_checkout",
        ecommerce: {
          currency: this.PixelManagerDataLayer.currency,
          value: this.PixelManagerDataLayer.checkout.cart_total,
          items: Items
        }
      };
      dataLayer.push(PMWEvent);
      this.is_begin_checkout_fired = true;
    }
  }
  BeginCheckoutFB(){
    if( this.PixelManagerDataLayer.hasOwnProperty('checkout') && this.PixelManagerDataLayer.checkout.hasOwnProperty('cart_product_list')){
     // var Items = this.GetLineItems(this.PixelManagerDataLayer.checkout.cart_product_list, this.LineItemReq);
      var fb_contents = [];
      var fb_content_ids = [], num_items = 0;
      var Items = this.PixelManagerDataLayer.checkout.cart_product_list;
      for(var i_key in Items){
        //console.log(Items[i_key]);
        num_items+=parseInt(Items[i_key].quantity);
        fb_content_ids.push(Items[i_key].id);
        fb_contents.push({"id":Items[i_key].id, "quantity":Items[i_key].quantity, "item_price":Items[i_key].price});
      }
      //Facebook Conversio API
      if(this.isFacebookConversionAPIEnable()){
        var data = {
          action: "pmw_call_facebook_converstion_api",
          fb_event:"InitiateCheckout",
          event_id:this.PMWEventID,
          prodct_data:fb_contents,
          custom_data :{
            value: this.PixelManagerDataLayer.checkout.cart_total,
            //currency: this.PixelManagerDataLayer.currency,
            content_ids: fb_content_ids,
            content_type: "product_group"
          }
        };
        jQuery.ajax({
          type: "POST",
          dataType: "json",
          url:  pmw_f_ajax_url,
          data: data,
          beforeSend: function () {        
          },
          success: function (response) {
            //console.log(response);
          }
        });
      }
      //End Facebook Conversio API
    }
  }
  AddShippingInfo(){
    if(this.is_shipping_fired == false && this.PixelManagerDataLayer.hasOwnProperty('checkout') && this.PixelManagerDataLayer.checkout.hasOwnProperty('cart_product_list')){
      let shipping_tier = '(shipping not found)';
      let shipping_el = document.querySelector( 'input[name^=shipping_method]:checked' );
      if ( !shipping_el ) {
        shipping_el = document.querySelector( 'input[name^=shipping_method]' ); // select the first input element
      }
      if ( shipping_el ) {
        shipping_tier = shipping_el.value;
      }
      var Items = this.GetLineItems(this.PixelManagerDataLayer.checkout.cart_product_list, this.LineItemReq);
      var PMWEvent = {
        event: "add_shipping_info",
        ecommerce: {
          currency: this.PixelManagerDataLayer.currency,
          value: this.PixelManagerDataLayer.checkout.cart_total,
          'shipping_tier': shipping_tier,
          items: Items
        }
      };
      dataLayer.push(PMWEvent);
      this.is_shipping_fired = true;
    }
  }
  AddPaymentInfo(){
    this.BeginCheckout();
    this.AddShippingInfo();
    if(this.PixelManagerDataLayer.hasOwnProperty('checkout') && this.PixelManagerDataLayer.checkout.hasOwnProperty('cart_product_list')){
      var Items = this.GetLineItems(this.PixelManagerDataLayer.checkout.cart_product_list, this.LineItemReq);
      let payment_type = '(payment type not found)';
      let payment_el = document.querySelector( '.payment_methods input:checked' );
      if ( !payment_el ) {
        payment_el = document.querySelector( 'input[name^=payment_method]' ); // select the first input element
      }
      if ( payment_el ) {
        payment_type = payment_el.value;
      }
      var PMWEvent = {
        event: "add_payment_info",
        ecommerce: {
          currency: this.PixelManagerDataLayer.currency,
          value: this.PixelManagerDataLayer.checkout.cart_total,
          payment_type: payment_type,
          items: Items
        }
      };
      dataLayer.push(PMWEvent);
    }
  }
  Purchase(){
    if(this.PixelManagerDataLayer.hasOwnProperty('checkout') && this.PixelManagerDataLayer.checkout.hasOwnProperty('cart_product_list')){
      /*if(this.PixelManagerDataLayer.checkout.hasOwnProperty('enhance_Conversion_user_data')){
        var user_data = this.PixelManagerDataLayer.checkout.enhance_Conversion_user_data;

      }*/
      var Items = this.GetLineItems(this.PixelManagerDataLayer.checkout.cart_product_list, this.LineItemReq);
      var PMWEvent = {
        event: "purchase",
        ecommerce: {
          transaction_id: this.PixelManagerDataLayer.checkout.id,
          currency: this.PixelManagerDataLayer.currency,
          value: this.PixelManagerDataLayer.checkout.total,
          tax: this.PixelManagerDataLayer.checkout.tax,
          shipping: this.PixelManagerDataLayer.checkout.shipping,
          coupon: this.PixelManagerDataLayer.checkout.coupon,
          items: Items
        }
      };
      dataLayer.push(PMWEvent);
    }
  }
  PurchaseFB(){
    if(this.PixelManagerDataLayer.hasOwnProperty('checkout') && this.PixelManagerDataLayer.checkout.hasOwnProperty('cart_product_list')){
     // var Items = this.GetLineItems(this.PixelManagerDataLayer.checkout.cart_product_list, this.LineItemReq);
      var fb_contents = [];
      var fb_content_ids = [], num_items = 0;
      var Items = this.PixelManagerDataLayer.checkout.cart_product_list;
      for(var i_key in Items){
        num_items+=parseInt(Items[i_key].quantity);
        fb_content_ids.push(Items[i_key].id);
        fb_contents.push({"id":Items[i_key].id, "quantity":Items[i_key].quantity, "item_price":Items[i_key].price});
      }
      //Facebook Conversio API
      if(this.isFacebookConversionAPIEnable()){
        var data = {
          action: "pmw_call_facebook_converstion_api",
          fb_event:"Purchase",
          event_id:this.PMWEventID,
          order_id:this.PixelManagerDataLayer.checkout.id,
          prodct_data:fb_contents,
          custom_data :{
            value: this.PixelManagerDataLayer.checkout.total,
            //currency: this.PixelManagerDataLayer.currency,
            content_ids: fb_content_ids,
            content_type: "product_group"
          }
        };
        jQuery.ajax({
          type: "POST",
          dataType: "json",
          url:  pmw_f_ajax_url,
          data: data,
          beforeSend: function () {        
          },
          success: function (response) {
            //console.log(response);
          }
        });
      }
      //End Facebook Conversio API
    }
  }
  ManageEcommerceEvents(PixelManagerDataLayer){
    //view_item_list
    if(PixelManagerDataLayer.hasOwnProperty('product_list')){
      this.ViewItemList(PixelManagerDataLayer.product_list);
    }
    //view_item
    if(PixelManagerDataLayer.hasOwnProperty('product_single')){
      this.ViewItem(PixelManagerDataLayer.product_single);
    }
  }
  ViewItemList(product_list){
    var Items = this.GetLineItems(product_list, this.LineItemReq);
    var temp_item = [];
    if(Object.keys(Items).length > 0){
      Object.keys(Items).forEach(function(KeyVal, index){
        temp_item.push(Items[index]);
        if((index+1) % 6 == 0 || (index+1) >= Object.keys(Items).length){
          var PMWEvent = {
            event: "view_item_list",
            ecommerce: {
              items: temp_item
            }
          };
          temp_item = [];
          dataLayer.push(PMWEvent);
        }
      });
    }
  }
  ViewItem(product_single){
    var ProductType = this.PixelManagerDataLayer.PoductType;
    var ProductId = "";
    //console.log(product_single[Object.keys(product_single)[0]]);
    if(ProductType == "variable"){      
      var VariationObj = document.getElementsByName("variation_id");
      if (VariationObj.length > 0 && VariationObj[0].value > 0) {        
        var ProductId = VariationObj[0].value;        
      }          
    }
    if(ProductId != "" && product_single.hasOwnProperty(ProductId)){
      product_single = product_single[ProductId];
    }else{
      product_single = product_single[Object.keys(product_single)[0]];
    }
    var Items = this.GetLineItem(product_single, this.LineItemReq);
    var PMWEvent = {
      event: "view_item",
      ecommerce: {
        items: [Items]
      }
    };
    dataLayer.push(PMWEvent);
  }
  ViewItemFB(product_single){    
    //Facebook Conversio API
    if(this.isFacebookConversionAPIEnable() && this.PixelManagerDataLayer.PageType == "ProductDetailView"){
      var ProductType = this.PixelManagerDataLayer.PoductType;
      var ProductId = "";
      if(ProductType == "variable"){      
        var VariationObj = document.getElementsByName("variation_id");
        if (VariationObj.length > 0 && VariationObj[0].value > 0) {        
          var ProductId = VariationObj[0].value;        
        }          
      }
      if(ProductId != "" && product_single.hasOwnProperty(ProductId)){
        product_single = product_single[ProductId];
      }else{
        product_single = product_single[Object.keys(product_single)[0]];;
      }
      var data = {
        action: "pmw_call_facebook_converstion_api",
        fb_event:"ViewContent",
        event_id:this.PMWEventID,
        prodct_data:[{id:product_single.id,quantity:product_single.quantity, price:product_single.price}],
        custom_data :{
          value: product_single.price,
          //currency: this.PixelManagerDataLayer.currency,
          content_ids: [product_single.id],
          content_type: "product"
        }
      };
      jQuery.ajax({
        type: "POST",
        dataType: "json",
        url:  pmw_f_ajax_url,
        data: data,
        beforeSend: function () {        
        },
        success: function (response) {
         // console.log(response);
        }
      });
    }
    //End Facebook Conversio API
  }
  IsEmpty(List){
    if(typeof List !== undefined && Object.keys(List).length > 0 ){
      return false;
    }
    return true;
  }
  ConvertArrayToString(value){
    if(Object.keys(value).length > 0){
      return value.join(", ");
    }else{
      return value;
    }
  }
  GetProductFromProductList(product_id){    
     if(this.PixelManagerDataLayer.hasOwnProperty('product_list') && product_id != ""){
      var ProductList = this.PixelManagerDataLayer.product_list;
      if(!this.IsEmpty(ProductList) ){        
        for(var dataLayer_item in ProductList){
          if(ProductList[dataLayer_item].hasOwnProperty('id')){
            var id = ProductList[dataLayer_item].id;
            if(product_id == id){
              return ProductList[dataLayer_item];
            }
          }
        }
      }
    }
  }
  GetProductFromCartProductList(product_id){
    if(this.PixelManagerDataLayer.hasOwnProperty('checkout') && this.PixelManagerDataLayer.checkout.hasOwnProperty('cart_product_list')){
      var ProductList = this.PixelManagerDataLayer.checkout.cart_product_list;
      if(!this.IsEmpty(ProductList) ){        
        for(var dataLayer_item in ProductList){
          if(ProductList[dataLayer_item].hasOwnProperty('id')){
            var id = ProductList[dataLayer_item].id;
            if(product_id == id){
              return ProductList[dataLayer_item];
            }
          }
        }
      }
    }
  }
  /*get_variation_data(obj){
    //console.log(p_attributes);
    var p_v_title = "";
    var variation_data = [];
    if(Object.keys(obj).length >0 ){
      for(var dataLayer_item in obj) {
        if(obj[dataLayer_item].hasOwnProperty("attributes")){
          for(var p_attributes in obj[dataLayer_item]) {
            if(obj[dataLayer_item].hasOwnProperty(p_attributes)){
              p_v_title+=(p_v_title=="")?p_attributes[index]:' | '+p_attributes[index]; 
            }      
          }
          variation_data.push(p_v_title);
        }      
      }
      return variation_data;
    }
  }
  get_item_form_items_by_key_val(obj, key, val){
    if(val != ""){
      if(Object.keys(obj).length >0 ){
        for(var dataLayer_item in obj){
          if(obj[dataLayer_item].hasOwnProperty(key)){
            var map_val = obj[dataLayer_item][key]; 
            if(val == map_val){
              return obj[dataLayer_item];
            }
          }
        }
      }
    }
  }*/

  GetProductFromProductListByURL(prod_obj, key, product_url){
    if(this.IsEmpty(prod_obj)){
      return [];
    }
    if(product_url != ""){      
      for(var dataLayer_item in prod_obj){
        if(prod_obj[dataLayer_item].hasOwnProperty(key)){
          var map_val = prod_obj[dataLayer_item][key]; 
          if(product_url == map_val){
            return prod_obj[dataLayer_item];
          }
        }
      }      
    }
  }
  GetLineItems( ProductList, LineItemReq, PixelName = null ){
    if(this.IsEmpty(ProductList)){
      return [];
    }
    var this_var = this;
    var ProductItems = [];
    if(Object.keys(ProductList).length > 0){
      Object.keys(ProductList).forEach(function(KeyVal, index){        
        if(ProductList.hasOwnProperty(KeyVal)){
          var Item = ProductList[KeyVal];
          var NewItem = this_var.GetLineItem(Item, LineItemReq, PixelName);
          if(Object.keys(NewItem).length > 0){
            ProductItems.push( NewItem );
          }
        }        
      });      
    }
    return ProductItems;
  }
  GetLineItem( Product, LineItemReq, PixelName = null){
    if(this.IsEmpty(Product)){
      return [];
    }
    var ProductItem = {};
    if(Object.keys(LineItemReq).length > 0){
      Object.keys(LineItemReq).forEach(function(KeyVal, index){
        var ItemKey = LineItemReq[KeyVal];
        if(Product.hasOwnProperty(ItemKey)){
          if(KeyVal == "item_category"){
            Object.keys(Product[ItemKey]).forEach(function(c_KeyVal, c_index){
              if(c_KeyVal == 0 ){
                ProductItem[KeyVal] = Product[ItemKey][c_index];
              }else{
                ProductItem[KeyVal+(c_index+1)] = Product[ItemKey][c_index];
              }
            });
          }else if(Product[ItemKey] != '' && Product[ItemKey] != null && Product[ItemKey] != 'undefined' ){
            ProductItem[KeyVal] = Product[ItemKey];
          }
        }
      });
      /*if(PixelName == "Tiktok"){
        ProductItem['currency'] = DataLayer.currency;
      }*/
    }
    return ProductItem;    
  }
  getParameterByName(name, url = window.location.href){
    name = name.replace(/[\[\]]/g, '\\$&');
    var regex = new RegExp('[?&]' + name + '(=([^&#]*)|&|#|$)'),
        results = regex.exec(url);
    if (!results) return null;
    if (!results[2]) return '';
    return decodeURIComponent(results[2].replace(/\+/g, ' '));
  }
  isFacebookConversionAPIEnable(){
    if(this.PixelManagerOptions.hasOwnProperty("fb_conversion_api") && this.PixelManagerOptions.fb_conversion_api.is_enable && this.PixelManagerOptions.fb_conversion_api.api_token != ""){
      return true;
    }else{
      return false;
    }
  }
  isGA3ORGA4Enable(){
    if(this.PixelManagerOptions.hasOwnProperty("google_analytics_3_pixel") && this.PixelManagerOptions.google_analytics_3_pixel.is_enable ){
      return true;
    }else if(this.PixelManagerOptions.hasOwnProperty("google_analytics_4_pixel") && this.PixelManagerOptions.google_analytics_4_pixel.is_enable ){
      return true;
    }else{
      return false;
    }
  }
}