<template>
    <div>
    <div v-if="loading" p-0>
       
        <section v-if="cartData.sub_total > 0" id="cart-page">
            <div class="container custom_container">   
                <div class="cart-page-container">
                    <div class="row">
						<div class="col-md-1"></div>
						<div class="col-md-10">
							<div class="cart-calculation">
								<table  class="table text-left cart_table" width="100%">
									<thead>
										<tr>
											<th width="50%">{{ $t('Product Details') }}</th>
											<th width="15%"> {{ $t('Price') }}</th>
											<th class="text-center" width="15%"> {{ $t('Qty') }}</th>
											<th class="text-center" width="10%"> {{ $t('Sub Total') }}</th>
											<th width="10%">Remove</th>
										</tr>
									</thead>
								
								
									<tbody v-for="(cartgroup, index) in cartData.cart" :key="index">
										
										<tr class="group_header mb-3">
											<td colspan="7">
												<small> {{ $t('Shipped by') }} : <b> <router-link class="text-dark" :to="{ name: 'shop', params: {slug: cartgroup.shop_info.shop_slug } }" >{{cartgroup.shop_info.shop_name}}</router-link></b></small>
											</td>
										</tr> 
		
										<tr v-for="(cart, index) in cartgroup.items" :key="index" class="cart_product_group">
										
											<td> 
												<div class="table-item">
														<div class="media">
															<img @error="imageLoadError"  class="mr-3 product-cart-img" :src="baseurl+'/'+cart.product.default_image" alt="">
															<div class="media-body checkout_page_products">
																<h5 class="mt-0"> <router-link :to="{ name: 'product', params: {slug: cart.product.slug } }"> {{ cart.product.title }} </router-link></h5>
																<span  v-if="logged_in_user && cart.product_type == 'variable'">
																	<p class="mb-0 text-capitalize font-13" v-for="(vOption,key) in cart.variable_options" :key="key"> <b>{{key}}</b> : {{vOption}}</p>
																</span>
																<span  v-if="cart.product_type == 'digital'">
																	<p v-if="cart.variable_options" class="mb-0 text-capitalize font-13"> <b>{{ $t('Contact Number') }}</b> : {{cart.variable_options}}</p>
																</span>
															</div>
														</div>
		
												</div> 
											</td>
											<td> <div class="table-item">   &#2547;  {{ cart.price }}</div> </td>
											<td class="text-center" > 
												<!-- <div class="table-item">{{ cart.qty }}</div> -->
												<div class="left_side_cart_qty">
												<div class="table-item">
													<div class="full-quantity">
														<button @click.prevent="updateQty(cart.row_id, -1)" class="cart_minus_btn"> <div class="crt cart-minus"> - </div> </button> 
														<div class="crt cart-qty"> <input :id="'Product'+index" type="text" :data-catQty="cart.qty" class="cart-qty-input" readonly :value="cart.qty" :data-rowid="cart.row_id" :data-productid="cart.product_id" :data-userid="cart.user_id"> </div>
														<button @click.prevent="updateQty(cart.row_id, 1)" class="cart_minus_btn"><div class="crt cart-plus" > + </div></button> 
													</div>
												</div>
											</div>
											</td>
											<td style="text-align: center">
												&#2547;  {{ Number(cart.price*cart.qty).toFixed(2) }}
											</td>
											<td style="text-align: right;"> 
												<div class="table-item product-remove addagain" :id="'cart_'+cart.row_id" @click.prevent="removeItem(cart.row_id)">
														<i class="fa fa-trash"></i>
												</div> 
											</td>
		
										</tr>
									</tbody>
								</table>
							</div>
						</div>
						<div class="col-md-1"></div>
                    </div>
					<div class="cart_page_summary_border">
						<div class="row">
							<div class="col-md-7"></div>
							<div class="col-md-4 payment cart_page_summary">
								<div class="payment-calculation checkout_calculation cart_page_calculation">
									<h5>{{ $t('Order Summary') }}</h5>
									<ul>
										<li :data-subtotal-amount="sub_total" class="data_sub_total"> <b> {{ $t('Sub Total') }} </b>  <span v-if="sub_total">    &#2547; &nbsp;{{ sub_total }}</span> <span v-else>    &#2547;  {{ cartData.sub_total }} </span></li>
									
									</ul>
								</div>
								<div class="procced-checkout checkout_procced">
									<ul>
										<router-link :to="{ name: 'checkout'}" v-if="cartData" title="Go to Checkout"><li> <button class="btn btn-primary site_color1 proceed_to_pay"> Checkout </button> </li> </router-link>
									</ul>
								</div>
							</div>
							<div class="col-md-1"></div>
						</div>
					</div>
                </div>
            </div>
        </section>
        <section v-else  id="cart-page-shimmer">
            <div class="container custom_container">
                <div class="row">
                    <div v-if="cartData.sub_total == 0 || cartData.status == 0" class="col-md-12">
                        <p> <img @error="imageLoadError" src="/images/notfound2.png" alt="">  </p>
                        <h4> {{ $t('No product in cart') }} ! </h4>
                        <p> <router-link :to="{name:'products'}"> {{ $t('Continue shopping') }} </router-link></p>
                    </div>
                    <div v-else class="col-md-12 simar_lodding">
						
						<div class="container custom_container">
							<div class="row cart-page-container">
								<div class="col-md-1"></div>
								<div class="col-12 col-sm-10 col-md-10 col-lg-10">
									<div class="row shoping-cart-text">
										<div class="col-12 col-sm-12 col-md-12">
		
											<div class="shimmer">
												<div class="h_3 w_10 ml_10 mt_5"></div>
											</div>
		
										</div>
									</div>
									<div class="cart-calculation">
										<table  class="table text-left cart_table" width="100%">
											<thead>
												<tr>
													<th width="5%"> <div class="shimmer"><div class="h_2 w_5"></div></div> </th>
													<th width="60%"></th>
													<th width="5%"> </th>
													<th width="5%"> </th>
													<th width="20%">  <div class="shimmer"><div class="h_2 w_5"></div></div> </th>
													<th width="5%" style="text-align: right;">  <div class="shimmer"><div class="h_2 w_5"></div></div></th>
												</tr>
											</thead>
											<tbody>
												<tr class="group_header mb-3">
													<td colspan="7">
														<small><div class="shimmer"><div class="h_2 w_7"></div></div>  </small>
													</td>
												</tr> 
												<tr class="cart_product_group">
													<td> 
														<div class="product-cart-img">
															<div class="shimmer"><div class="h_10 w_6 mr_5"></div></div>  
														</div> 
													</td>
													<td> 
														<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
														<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
														<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
													</td>
													<td> </td>
													<td> </td>
													<td> <div class="shimmer"><div class="h_3 w_5"></div></div> </td>
													<td> <div class="shimmer"><div class="h_3 w_5"></div></div></td>
												</tr>
		
												<tr class="group_header mb-3">
													<td colspan="7">
														<small><div class="shimmer"><div class="h_2 w_7"></div></div>  </small>
													</td>
												</tr> 
												<tr class="cart_product_group">
													<td> 
														<div class="product-cart-img">
															<div class="shimmer"><div class="h_10 w_6 mr_5"></div></div>  
														</div> 
													</td>
													<td> 
														<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
														<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
														<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
													</td>
													<td> </td>
													<td> </td>
													<td> <div class="shimmer"><div class="h_3 w_5"></div></div> </td>
													<td> <div class="shimmer"><div class="h_3 w_5"></div></div></td>
												</tr>
												<tr class="group_header mb-3">
													<td colspan="7">
														<small><div class="shimmer"><div class="h_2 w_7"></div></div>  </small>
													</td>
												</tr> 
												<tr class="cart_product_group">
													<td> 
														<div class="product-cart-img">
															<div class="shimmer"><div class="h_10 w_6 mr_5"></div></div>  
														</div> 
													</td>
													<td> 
														<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
														<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
														<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
													</td>
													<td> </td>
													<td> </td>
													<td> <div class="shimmer"><div class="h_3 w_5"></div></div> </td>
													<td> <div class="shimmer"><div class="h_3 w_5"></div></div></td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
								<div class="col-md-1"></div>
							</div>
						</div>
    
                    </div>
                </div>
            </div>
        </section>
    
    
    
    </div>
    
    <div v-else>
    <section id="cart-page-shimmer">
        <div class="container custom_container">
            <div class="row">
                <div v-if="cartData.sub_total == 0 || cartData.status == 0" class="col-md-12">
                    <p> <img @error="imageLoadError" src="/images/notfound2.png" alt="">  </p>
                    <h4> {{ $t('No product in cart') }} ! </h4>
                    <p> <router-link :to="{name:'products'}"> {{ $t('Continue shopping') }} </router-link></p>
                </div>
                <div v-else class="col-md-12 simar_lodding">
                
                <div class="container custom_container">
                    <div class="row cart-page-container">
						<div class="row">
							<div class="col-md-2"></div>
							<div class="col-md-8">
								<div class="row shoping-cart-text">
									<div class="col-12 col-sm-12 col-md-12">
		
										<div class="shimmer">
											<div class="h_3 w_10 ml_10 mt_5"></div>
										</div>
		
									</div>
								</div>
								<div class="cart-calculation">
									<table  class="table text-left cart_table" width="100%">
										<thead>
											<tr>
												<th width="5%"> <div class="shimmer"><div class="h_2 w_5"></div></div> </th>
												<th width="60%"></th>
												<th width="5%"> </th>
												<th width="5%"> </th>
												<th width="20%">  <div class="shimmer"><div class="h_2 w_5"></div></div> </th>
												<th width="5%" style="text-align: right;">  <div class="shimmer"><div class="h_2 w_5"></div></div></th>
											</tr>
										</thead>
										<tbody>
											<tr class="group_header mb-3">
												<td colspan="7">
													<small><div class="shimmer"><div class="h_2 w_7"></div></div>  </small>
												</td>
											</tr> 
											<tr class="cart_product_group">
												<td> 
													<div class="product-cart-img">
														<div class="shimmer"><div class="h_10 w_6 mr_5"></div></div>  
													</div> 
												</td>
												<td> 
													<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
													<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
													<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
												</td>
												<td> </td>
												<td> </td>
												<td> <div class="shimmer"><div class="h_3 w_5"></div></div> </td>
												<td> <div class="shimmer"><div class="h_3 w_5"></div></div></td>
											</tr>
		
											<tr class="group_header mb-3">
												<td colspan="7">
													<small><div class="shimmer"><div class="h_2 w_7"></div></div>  </small>
												</td>
											</tr> 
											<tr class="cart_product_group">
												<td> 
													<div class="product-cart-img">
														<div class="shimmer"><div class="h_10 w_6 mr_5"></div></div>  
													</div> 
												</td>
												<td> 
													<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
													<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
													<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
												</td>
												<td> </td>
												<td> </td>
												<td> <div class="shimmer"><div class="h_3 w_5"></div></div> </td>
												<td> <div class="shimmer"><div class="h_3 w_5"></div></div></td>
											</tr>
											<tr class="group_header mb-3">
												<td colspan="7">
													<small><div class="shimmer"><div class="h_2 w_7"></div></div>  </small>
												</td>
											</tr> 
											<tr class="cart_product_group">
												<td> 
													<div class="product-cart-img">
														<div class="shimmer"><div class="h_10 w_6 mr_5"></div></div>  
													</div> 
												</td>
												<td> 
													<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
													<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
													<div class="shimmer"><div class="h_10 w_6 mr_5 f_left"></div></div>  
												</td>
												<td> </td>
												<td> </td>
												<td> <div class="shimmer"><div class="h_3 w_5"></div></div> </td>
												<td> <div class="shimmer"><div class="h_3 w_5"></div></div></td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
							<div class="col-md-2"></div>
						</div>
                        



						<div class="row">
							<div class="col-md-7"></div>
							<div class="col-md-5 payment">
								<div class="note">
									<div class="shimmer"><div class="h_2 w_48per mb_5"></div></div>
								</div>
								<div class="payment-calculation">
									<ul>
										<li> <div class="shimmer"><div class="h_10 w_100per mb_5"></div></div> </li>
										<li> <div class="shimmer"><div class="h_7 w_100per mb_10"></div></div> </li>
										<li>  <div class="shimmer"><div class="h_3 w_100per mb_5"></div></div> </li>
										<li>  <div class="shimmer"><div class="h_3 w_100per mb_10"></div></div> </li>
										<li>  <div class="shimmer"><div class="h_3 w_48per mb_10"></div></div> </li>
										<li> 
										<div class="shimmer"> 
											<div class="h_7 w_48per f_left"></div>
											<div class="h_7 w_48per f_right mb_10"></div>
										</div> 
										</li>
										<li><div class="shimmer"><div class="h_2 w_100per mb_5"></div></div> </li>
										<li><div class="shimmer"><div class="h_2 w_100per mb_5"></div></div> </li>
										<li><div class="shimmer"><div class="h_2 w_100per mb_5"></div></div> </li>
										<li><div class="shimmer"><div class="h_2 w_100per mb_5"></div></div> </li>
									</ul>
								</div>
								<div class="procced-checkout">
									<ul>
										<li>  <div class="shimmer"><div class="h_3 w_100per mb_10"></div></div> </li>
									</ul>    
								</div>
							</div>
						</div>



                    </div>
                </div>
    
                </div>
            </div>
        </div>
    </section>
    </div>
    
    
    
    
    
    <div v-if="useableVouchers.length" class="modal fade use_voucher_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
            
            <form @submit.prevent="checkUseableVoucher">
                <div class="modal-header border-bottom-0 abs_right ">
                    <button type="button" class="close custom_close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            
                <div class="modal-body">
                    <h3 class="text-center"> {{ $t('Use Voucher') }} </h3>
                   
                    <p class="text-center"> {{ $t('Please select the voucher') }}</p>
                    <div class="row">
                        <div  class="col-md-6" v-for="(cv,index) in useableVouchers" :key="index">
                            <p><input type="radio" name="useable_vouchers" class="useable_vouchers_radio" :data-voucher-discount="Number(cv.voucher.amount)" :value="cv.voucher_id" required> <img @error="imageLoadError" style="width:80%" :src="baseurl+'/'+cv.voucher.banner" alt=""></p>
                        </div>
                    </div>
                </div>
    
                <div class="modal-footer border-top-0 ">
                    <p class="text-right"><button type="submit" class="btn btn-dark"> {{ $t('Apply') }} </button></p>
                </div>
            </form>
    
        </div>
      </div>
    </div>
    
    
    
    
    </div>
    </template>
    
    
    <script>
    import axios from 'axios'
    
    export default {
        props: ["site_info"],
        data(){
            return{
                loading:false,
                carts:'',
                baseurl:'',
                sub_total:'',
                agree:false,
                note:'',
                coupon_discount:{},
                cartCount:'',
                addresses: {},
                districts:{},
                upazilas:{},
                unions:{},
                errors:{},
                errors: [],
                finalCalculatedTotal:0,
                singleAddress:'',
                selected_address:'',
                selected_Opazila:null,
                authenticated: false,
                autoselect_district:true,
                autoselect_upazila:true,
                autoselect_union:true,
                singleAddresStatus:null,
                address_id:null,
            }
        },
    
        methods:{
            loading_method(){
             this.loading = true;
            },
            updateQty($rowId, $update){
              let token = localStorage.getItem("token");
              let session_key = localStorage.getItem("session_key");
              let axiosConfig = {
                headers: {
                  'Content-Type': 'application/json;charset=UTF-8',
                  "Access-Control-Allow-Origin": "*",
                  'Authorization': 'Bearer '+token
                }
              }
              let formData = new FormData();
              formData.append('rowId', $rowId);
              formData.append('update', $update);
              formData.append('session_key', session_key);
              axios.post(this.$baseUrl+'/api/v1/update-qty', formData,axiosConfig).then(response =>{
                if(response.data.status == '1'){
                  this.$store.dispatch('loadedCart');
                }else{
                  swal ( "Oops", response.data.message, "error");
                }
              });
            },
         
     
    
            calculateFinalAmount(){
                    let subTotal = Number(jQuery('.data_sub_total').attr('data-subtotal-amount'));
                    let shippingCost = Number(jQuery('.shipping_cost_li').attr('data-shipping-cost'));
                    let couponAmount = jQuery('.coupon_discount').attr('data-coupon-discount') ? Number(jQuery('.coupon_discount').attr('data-coupon-discount')) : 0;
                    let voucherAmount = jQuery('.show_voucher_discount').attr('data-voucher-discount') ? Number(jQuery('.show_voucher_discount').attr('data-voucher-discount')) : 0;
                    //console.log('subTotal :'+subTotal+',couponAmount:'+couponAmount+',voucherAmount:'+voucherAmount+',shippingCost: '+shippingCost);
                    this.finalCalculatedTotal = (subTotal+shippingCost) - (couponAmount+voucherAmount);
                    $('.calculatedTotal').text(this.finalCalculatedTotal);
    
            },
            imageLoadError(event){
                event.target.src = "/images/notfound.png";
            },
            removeItem($row_id){
                $('#cart_'+$row_id).html('<i class="fa fa-spinner fa-spin text-danger"></i>');
                let session_key = localStorage.getItem("session_key");
                   let token = localStorage.getItem("token");
                   let axiosConfig = {
                     headers: {
                         'Content-Type': 'application/json;charset=UTF-8',
                         "Access-Control-Allow-Origin": "*",
                         'Authorization': 'Bearer '+token
                     }
                   }
                   let formData = new FormData();
                   formData.append('row_id', $row_id);
					formData.append('session_key', session_key);
					axios.post(this.$baseUrl+'/api/v1/remove-cart-item',formData,axiosConfig).then(response =>{
						if(response.data.status == 1){
							this.$store.dispatch('loadedCart');
							$('#cart_'+$row_id).html('');
							$('.addagain').html('<i class="fa fa-trash"></i>');
						}else{
							swal ("Oops" ,response.data.message,  "error");
						}
					});
               },
            scrollToTop() {
                window.scrollTo(0,0);
            }
    
            
    
        },
        computed:{
            logged_in_user(){
                let usr = this.$store.getters.getLoadedUser.user
                if(usr){
                    //this.load_single_address(usr.default_address_id);
                    return this.$store.getters.getLoadedUser.user;
                }
            },
            user(){
              return this.$store.getters.getLoadedUser.id;
            },
   
            collectedVoucher(){
                return this.$store.getters.getLoadedVocher;
            },
            useableVouchers(){
                return this.$store.getters.getLoadedUseableVocher;
            },
    
            cartData(){
                this.sub_total = this.$store.getters.getLoadedCart.sub_total;
                this.finalCalculatedTotal =  this.sub_total+this.$store.getters.getLoadedCart.shipping_cost
                return this.$store.getters.getLoadedCart; 
            },
    
        },
    
        mounted(){
            this.$store.dispatch('loadedUser');
            this.$store.dispatch('loadedCart');
            this.scrollToTop();
            const plugin = document.createElement("script");
            plugin.setAttribute( "src",this.$frontendUrl+"/assets/js/parts/cart.js");
            plugin.async = true;
            document.body.appendChild(plugin);
            this.baseurl = this.$baseUrl;
            document.title = "Site Name | Cart"; 
            this.loading_method();
        }
      
    }
    </script>
    
    
    
    
    
    