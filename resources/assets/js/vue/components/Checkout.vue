<template>
    <div>
        <!-- logged_in_user address = {{ logged_in_user.user }} -->
    <div v-if="loading" p-0>
       
        <section v-if="cartData.sub_total > 0" id="cart-page">
            <div class="container custom_container" id="checkoutpage">
                <div class="row cart-page-container checkoupage">
                    <div class="col-12 col-sm-12 col-md-8 col-lg-8 p-0">
                        <div class="cart-calculation">
                            <table  class="table text-left cart_table" width="100%">
                                <thead>
                                    <tr>
                                        <th width="65%">{{ $t('Product Details') }}</th>
                                        <th width="15%"> {{ $t('Price') }}</th>
                                        <th class="text-center" width="5%"> {{ $t('Qty') }}</th>
                                        <th width="15%">Sub Total</th>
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
                                                           
                                                                <div v-if="logged_in_user && cart.product_type != 'digital'" class="select_shipping_options">
                                                                        <ul v-if="cart.shipping_options != 0" class="list-group list-group-horizontal">
                                                                            <li :data-product-id="cart.product_id"  data-shipping-method="free_shipping" :data-shipping-cost="0" :data-qty="cart.qty" v-if="cart.shipping_options.free_shipping == 'on'" class="list-group-item">    &#2547;  0 <br> {{ $t('Free Shipping') }}  <br>  {{ $t('Est. Arrival: Within 7 to 15 days') }} </li>
                                                                            <li :data-product-id="cart.product_id" data-shipping-method="standard_shipping" :data-shipping-cost="cart.shipping_options.standard_shipping" :data-qty="cart.qty" v-if="cart.shipping_options.standard_shipping > 0" class="list-group-item selected_shipping" >   &#2547;  {{ cart.shipping_options.standard_shipping }}  <br>{{ $t('Standard Shipping') }}  <br> {{ $t('Est. Arrival: Within 4 to 7 days') }} </li>
                                                                            <li :data-product-id="cart.product_id" data-shipping-method="express_shipping" :data-shipping-cost="cart.shipping_options.express_shipping" :data-qty="cart.qty" v-if="cart.shipping_options.express_shipping > 0" class="list-group-item">   &#2547;  {{ cart.shipping_options.express_shipping }} <br> {{ $t('Express Shipping') }}  <br> {{ $t('Est. Arrival: Within 1 to 3 days') }} </li>
                                                                        </ul>
                                                                        <ul v-else class="list-group list-group-horizontal">
                                                                            <li :data-product-id="cart.product_id" data-shipping-method="standard_shipping" :data-shipping-cost="150" :data-qty="cart.qty" class="list-group-item selected_shipping">   &#2547;  150 <br> {{ $t('Standard Shipping') }}  <br> {{ $t('Est. Arrival: Within 4 to 7 days') }}</li>
                                                                        </ul>
                                                                </div>
                                                            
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
                                            <div class="table-item">{{ cart.qty }}</div>
                                        </td>
                                        <td style="text-align: center;"> 
                                            &#2547;  {{ Number(cart.price*cart.qty).toFixed(2) }}
                                        </td>
    
                                    </tr>
                                </tbody>
                            </table>
                        </div>
               

                        




                        <div class="cart_page_summary_border">
                            <div class="row">
                                <div class="col-md-7"></div>
                                <div class="col-md-5 payment cart_page_summary">
                                    <div class="payment-calculation checkout_calculation cart_page_calculation">
                                        <h5>{{ $t('Order Summary') }}</h5>
                                        <ul>
                                            <li :data-subtotal-amount="sub_total" class="data_sub_total"> <b> {{ $t('Sub Total') }} </b>  <span v-if="sub_total">    &#2547; &nbsp;{{ sub_total }}</span> <span v-else>    &#2547;  {{ cartData.sub_total }} </span></li>
                                            <li :data-shipping-cost="cartData.shipping_cost" class="shipping_cost_li"> <b>{{ $t('Shipping Cost') }} (+)</b>  <span>   &#2547; &nbsp;<span class="calculatedShipping">{{ cartData.shipping_cost }}</span></span></li>
                                            
                                            <li v-if="coupon_discount.status == 1" class="coupon_discount" :data-coupon-discount="Number(coupon_discount.amount)" > <b> {{ $t('Coupon Discount') }} (-)<br>  ({{coupon_discount.code}}) <a  @click.prevent="removeCoupon()" class="text-danger" href="javascript:void(0)"> {{ $t('Remove') }} </a></b>  <span>   &#2547;  {{ Number(coupon_discount.amount) }}</span></li>
                                            <li data-coupon-discount="0" v-else class="coupon_discount"  > <b>{{ $t('Coupon Discount') }} (-) </b>  <span>   &#2547;  0</span></li>
                                            <li data-voucher-discount="0" class="show_voucher_discount"  ><b> {{ $t('Voucher Discount') }} (-)</b><span class="v_amount">   &#2547;  0</span></li>
                                            <li> <b class="totaprice" id="totalPrice" :data-total-price="sub_total+cartData.shipping_cost" > {{ $t('Total') }} </b>  <span>    &#2547; &nbsp;<span class="calculatedTotal"> {{ finalCalculatedTotal}}</span></span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>






                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4 payment">
                        <h5>{{ $t('Shipping information') }}</h5>
                 
                        <div v-if="logged_in_user && singleAddresStatus && logged_in_user.address != 0" class="address_details checkout_selected_address">
                            <div v-if="singleAddresStatus">
                                <div class="options newaddresssystem">
                                    <div class="row text-left">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input id="mobile_number5" name="mobile_number" type="text" class="form-control checkout_mobile checkout_mobile_auto" :placeholder="$t('Enter Mobile Number')+' *'"> 
                                               <!-- <button type="button" @click.prevent="generateOtp_checkout_page()" class="fa fa-lock btn btn-primary generate_otp_1 order_otp" aria-hidden="true">Send OTP</button> -->
                                            </div>
                                            <div class="validation_error commonerror phone_error">Phone is required.</div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input type="text" name="name5" class="form-control checkout_name" title="Name" :placeholder="$t('Name')+' *'" required>
                                                <!-- <div class="validation_error" v-if="errors.shipping_first_name" v-html="errors.shipping_first_name[0]" /> -->
                                                <div class="validation_error commonerror name_error">Name is required.</div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <textarea name="checkout_address" id="shipping_address5" title="House Address" cols="30" rows="2" class="form-control checkout_address" placeholder="House Address *" required></textarea>
                                                <!-- <div class="validation_error" v-if="errors.shipping_address" v-html="errors.shipping_address[0]" /> -->
                                                <div class="validation_error commonerror address_error">Address is required.</div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <select @change.prevent="getDistrict()" name="division" id="division5" class="form-control checkout_division" required>
                                                        <option disabled>Division *</option>
                                                        <option :selected="singleAddress.shipping_division == 68" value="68">Dhaka</option>
                                                        <option :selected="singleAddress.shipping_division == 36" value="36">Chattogram</option>
                                                        <option :selected="singleAddress.shipping_division == 60" value="60">Rajshahi</option>
                                                        <option :selected="singleAddress.shipping_division == 65" value="65">Khulna</option>
                                                        <option :selected="singleAddress.shipping_division == 66" value="66">Barishal</option>
                                                        <option :selected="singleAddress.shipping_division == 67" value="67">Sylhet</option>
                                                        <option :selected="singleAddress.shipping_division == 69" value="69">Rangpur</option>
                                                        <option :selected="singleAddress.shipping_division == 6175" value="6175">Mymensingh</option>
                                                </select>
                                                <!-- <div class="validation_error" v-if="errors.shipping_division" v-html="errors.shipping_division[0]" /> -->
                                                <div class="validation_error commonerror division_error">Division is required.</div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <select  @change.prevent="getUpazila()" name="district" id="district5" class="form-control checkout_district" required>
                                                    <option>District *</option>
                                                    <option data-removeable="true" v-for="(district,index) in districts" :key="index" :value="district.id">{{district.title}}</option>
                                                    <option v-if="autoselect_district" data-removeable="true" v-for="(district,index) in selected_address.district" :key="index" :value="district.id" :selected="singleAddress.shipping_district == district.id">{{district.title}}</option>
                                                </select>
                                                <!-- <div class="validation_error" v-if="errors.shipping_district" v-html="errors.shipping_district[0]" /> -->
                                                <div class="validation_error commonerror district_error">District is required.</div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <select @change.prevent="addNewAddress()" name="upazila" id="upazila5" class="form-control checkout_upazila" required>
                                                    <option>Upazila *</option>
                                                    <option data-removeable="true" v-for="(upazila,index) in upazilas" :key="index" :value="upazila.id">{{upazila.title}}</option>
                                                    <option v-if="autoselect_upazila" data-removeable="true" v-for="(upazila, index) in selected_address.upazila" :key="index" :value="upazila.id" :selected="singleAddress.shipping_thana == upazila.id">{{upazila.title}}</option>
                                                </select>
                                                <!-- <div class="validation_error" v-if="errors.shipping_thana" v-html="errors.shipping_thana[0]" /> -->
                                                <div class="validation_error commonerror upazila_error">Upazila is required.</div>
                                            </div>
                                        </div>
     
                                        <!-- <div class="col-md-12">
                                            <div class="form-group">
                                                <input type="text" name="otp"  class="form-control checkout_otp"  :placeholder="$t('OTP')+' *'">
                                                <div class="validation_error commonerror otp_error">OTP is required.</div>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div v-else  class="address_details_alt">
                            <div class="col-md-12">
                                    <div class="options newaddresssystem">
                                        <div class="row text-left">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input v-if="logged_in_user" @keyup.prevent="login_by_id()" name="mobile_number" type="text" class="form-control checkout_mobile"  :value="logged_in_user.user.phone" disabled readonly>
                                                    <input v-else @keyup.prevent="login_by_id()" name="mobile_number" type="text" class="form-control checkout_mobile" :placeholder="$t('Enter Mobile Number')+' *'">
                                                   
                                                    <!-- <button type="button" @click.prevent="generateOtp_checkout_page()" class="fa fa-lock btn btn-primary generate_otp_1 order_otp" >Send OTP</button> -->
                                                </div>
                                                <div class="validation_error commonerror phone_error">Phone is required.</div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <input type="text" class="form-control checkout_name" title="Name" :placeholder="$t('Name')+' *'" required>
                                                    <!-- <div class="validation_error" v-if="errors.shipping_first_name" v-html="errors.shipping_first_name[0]" /> -->
                                                    <div class="validation_error commonerror name_error">Name is required.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <textarea name="checkout_address" id="shipping_address5" title="House Address" cols="30" rows="2" class="form-control checkout_address" placeholder="House Address *" required></textarea>
                                                    <!-- <div class="validation_error" v-if="errors.shipping_address" v-html="errors.shipping_address[0]" /> -->
                                                    <div class="validation_error commonerror address_error">Address is required.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <select @change.prevent="getDistrict()" name="division" id="division" class="form-control checkout_division" required title="Division">
                                                            <option value="0">Division *</option>
                                                            <option value="68">Dhaka</option>
                                                            <option value="36">Chattogram</option>
                                                            <option value="60">Rajshahi</option>
                                                            <option value="65">Khulna</option>
                                                            <option value="66">Barishal</option>
                                                            <option value="67">Sylhet</option>
                                                            <option value="69">Rangpur</option>
                                                            <option value="6175">Mymensingh</option>
                                                    </select>
                                                    <!-- <div class="validation_error" v-if="errors.shipping_division" v-html="errors.shipping_division[0]" /> -->
                                                    <div class="validation_error commonerror division_error">Division is required.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <select  @change.prevent="getUpazila()" name="district" id="district" class="form-control checkout_district" required title="District">
                                                        <option value="0">District *</option>
                                                        <option data-removeable="true" v-for="(district,index) in districts" :key="index" :value="district.id">{{district.title}}</option>
                                                    </select>
                                                    <!-- <div class="validation_error" v-if="errors.shipping_district" v-html="errors.shipping_district[0]" /> -->
                                                    <div class="validation_error commonerror district_error">District is required.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <select @change.prevent="addNewAddress()" name="upazila" id="upazila" class="form-control checkout_upazila" required title="Upazila">
                                                            <option value="0">Upazila *</option>
                                                            <option data-removeable="true" v-for="(upazila,index) in upazilas" :key="index" :value="upazila.id">{{upazila.title}}</option>
                                                    </select>
                                                    <!-- <div class="validation_error" v-if="errors.shipping_thana" v-html="errors.shipping_thana[0]" /> -->
                                                    <div class="validation_error commonerror upazila_error">Upazila is required.</div>
                                                </div>
                                            </div>
                                     
    
                                            <!-- <div class="col-md-12">
                                                <div class="form-group">
                                                    <input type="text" name="otp"  class="form-control checkout_otp"  :placeholder="$t('OTP')+' *'">
                                                    <div class="validation_error commonerror otp_error">OTP is required.</div>
                                                </div>
                                            </div> -->
    
    
                                        </div>
                                    </div>
                                
                            </div>
                        </div>
                        <div class="note">
                             <div id="addCouponBlock">
                                <div class="input-group mb-1">
                                    <input id="checkout_couponeCode" type="text" class="form-control" :placeholder="$t('Coupon code')+'..'"  aria-describedby="basic-addon2">
                                    <div class="input-group-append">
                                        <span class="input-group-text text-center d-block" @click.prevent="applyCouponCode()" id="basic-addon2"> {{ $t('Apply') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
    
    
                        <div v-if="collectedVoucher.length" class="collect_voucher_modal">
                            <!-- <p class="mt-1"> {{ $t('Collected Voucher') }}</p> -->
                            <div  v-for="(cv,index) in collectedVoucher" :key="index">
                                <p><input type="hidden" name="collected_voucher" class="collected_voucher_radio" :value="cv.voucher_id" required> 
                                <img @error="imageLoadError" style="width:100%" :src="baseurl+'/'+cv.voucher.banner" alt="">
                                </p>
                            </div>
                        </div>
    
                        <div class="voucher_button mt-1">
                            <ul class="list-group list-group-horizontal">
                                <li v-if="useableVouchers.length" style="width:100%" class="list-group-item">
                                    <a data-toggle="modal" data-target=".use_voucher_modal" href="javascript:void(0)">
                                        <p class="text-center mb-0" id="use_voucher"> {{ $t('Use Voucher') }}</p>
                                    </a> 
                                    
                                </li>
                            </ul>
                        </div>
    
    
                        <div class="paymentmethod mt-1">
                            <!-- <p class="mt-1"> {{ $t('Payment Method') }}</p> -->
                            <ul class="list-group list-group-horizontal selected_payment_chekcout">
                                <li data-payment-method="online_payment" class="list-group-item selected_payment" > 
                                    <p class="text-center mb-0"> <img @error="imageLoadError" src="/images/ssl.png" alt=""> <br><b>{{ $t('Online Payment') }}</b></p>
                                </li>
                                <li data-payment-method="cash_on_delivery" class="list-group-item"> 
                                    <p class="text-center mb-0"> <img @error="imageLoadError" src="/images/cod1.png" alt=""> <br><b> {{ $t('Cash On Delivery') }}</b></p>
                                </li>
                            </ul>
                        </div>

                        <!-- <div class="row">
                            <div class="col-md-12">
                                <div class="form-group"> 
                                    <span v-if="site_info.partial_payment_enable == '1'">
                                        <div class="partial_payment mt-3">
                                            <h5 class="text-uppercase cart_summary_title"> {{ $t('Partial Payment') }} (   &#2547; )</h5>
                                            <input id="partial_payment" @change.prevent="changepartial()" type="number" class="form-control" min="10" :max="finalCalculatedTotal" :placeholder="$t('Amount you want to pay now')+'..'"  aria-describedby="basic-addon2">
                                        </div>
                                    </span>
                                </div>
                            </div>
                        </div> -->

                        <div class="procced-checkout checkout_procced">
                            <ul>
                                <li> <input type="checkbox" value="agree" class="agree"> <small> I agree to the <router-link to="/pages/terms-and-conditions">terms and Conditions</router-link> </small></li>
                                <li> <button class="btn btn-primary site_color1 proceed_to_pay" @click.prevent="proceedToPay()"> Order Place </button> </li>
                                <!-- <li> <router-link :to="{name: 'cart'}" title="Got To Cart">  <button class="btn btn-primary site_color1 proceed_to_pay backtocart">Back To Cart </button> </router-link> </li> -->

                            </ul>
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
                            <div class="col-12 col-sm-12 col-md-8 col-lg-9 pr-0">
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
                            <div class="col-12 col-sm-12 col-md-4 col-lg-3 payment">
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
                        <div class="col-12 col-sm-12 col-md-8 col-lg-8 p-0">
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
                        <div class="col-12 col-sm-12 col-md-4 col-lg-4 payment">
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
    
    
    


    <!-- Login modal start -->
    <a style="display: none;" class="btn btn-primary checkoutlogin" data-toggle="modal" data-target="#loginModal" id="popupLoignModal">loginModal</a>
        <div class="checkoutloginmodal modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"  role="document">
            <div class="modal-content">
                <div class="modal-header border-bottom-0">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="row popup_register_form_row">
                <div class="col-md-12 col-12">
                    <div class="form-title text-center">
                        <h5><b>{{ $t('Please login to continue') }}</b></h5>
                    </div>
                </div>


                    <div class="register-form popup_register_form">

                        <form>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-otp" role="tabpanel" aria-labelledby="pills-otp-tab">
                                    <div class="otp_logins">
                                        <div class="otp_before">
                                            <div class="form-group">
                                                <label for=""> {{ $t('Mobile Number')}} </label>
                                                <input name="mobile_number" type="text" class="form-control mobile_number_login_page mobile_number" :placeholder="$t('Enter Mobile Number')"> 
                                                <button type="button" @click.prevent="PopupGenerateOtp()" class="fa fa-lock btn btn-primary generate_otp_1 login_otp login_otp_popup" aria-hidden="true">{{ $t('Generate OTP') }}</button>
                                            </div>
                                            <div class="form-group popupOtp_login_page_group">
                                                <label for="">{{ $t('OTP') }}</label>
                                                <input type="text" name="otp"  class="form-control popupOtp_login"  :placeholder="$t('OTP')+'..'">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <!-- <input type="submit" class="singin-with-google password_login password_login_popup" value="Sign in"> -->
                                <div class="singin-with-google otp_login otp_login_popup" @click.prevent="PopupOTPSignInCheckout()">Sign in</div>
                            </div>
                            <div class="col-12 col-sm-12 orsignup">
                            <b class="text-black">Don't have an account? <router-link class="close_popups" :to="{name: 'sign-up'}"> {{ $t('Sign up now') }}</router-link></b> 
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
   <!-- Login modal End -->
    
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
                // logged_in_user_address:null,
                // logged_in_user:null,
            }
        },
    
        methods:{
            popupPasswordLoginCheckout(){
                let session_key = localStorage.getItem("session_key");
                let phone = $('.checkout_login_phone').val();
                let password = $('.checkout_login_password').val();
                let formData = new FormData();
                formData.append('phone', phone);
                formData.append('password', password);
                formData.append('session_key', session_key);
                
                if(phone == '' || password == ''){
                    swal({
                    title: "Phone number and password is required.",
                    icon: "error",
                    timer: 3000
                    });
                }else{
                    axios.post(this.$baseUrl+'/api/v1/login', formData).then(response =>{
                        if(response.data.status == 1){
                            localStorage.setItem("token", response.data.token);
                            this.$store.dispatch('loadedUser');
                            this.$store.dispatch('loadedCart');
                            this.$store.dispatch('loadedWishlist');
                            this.$store.dispatch('loadedVoucher');
                            this.$store.dispatch('loadedUsableVoucher');
                            //this.$store.dispatch('loadedCompares');
                            ////this.$store.dispatch('loadedNotifications');
                            $('.close').trigger('click');
                            //  console.log('dispatching in passwor login..!');
                            // this.$router.push({name:'myaccount'});
                            if(response.data.customer && response.data.customer.default_address_id){
                                this.load_single_address(response.data.customer.default_address_id);
                            }

                            this.initChat();
        
                        }else{
                            swal({
                                title: response.data.message,
                                icon: "error",
                                timer: 3000
                            });
                        }
                    }).catch(function(){
                        swal({
                            title: response.data.message,
                            icon: "error",
                            timer: 3000
                        });
                    });
                }
		    },
            PopupOTPSignInCheckout(){
                let session_key = localStorage.getItem("session_key");
                let formData = new FormData();
                formData.append('mobile_number', $('.mobile_number').val());
                    formData.append('otp', $('.popupOtp_login').val());
                    formData.append('session_key', session_key);
                
                    let token = localStorage.getItem("token");
                    let axiosConfig = {
                        headers: {
                            'Content-Type': 'application/json;charset=UTF-8',
                            "Access-Control-Allow-Origin": "*",
                            'Authorization': 'Bearer '+token
                        }
                    }
                    axios.post(this.$baseUrl+'/api/v1/otp-login',formData, axiosConfig).then(response => {
                        if(response.data.status == 1){
                        swal({
                            title: response.data.message,
                            icon: "success",
                            timer: 3000
                        });
                    let user = response.data.customer;
                    this.$store.commit('SET_USER', user);
                    this.$store.commit('SET_AUTHENTICATED', true);
                    localStorage.setItem("auth", true);
                    localStorage.setItem("token", response.data.token);
                    localStorage.setItem("user_id", response.data.customer.id);
                    this.$store.dispatch('loadedUser');
                    this.$store.dispatch('loadedCart');
                    this.$store.dispatch('loadedWishlist');
                    this.$store.dispatch('loadedVoucher');
                    this.$store.dispatch('loadedUsableVoucher');
                    //this.$store.dispatch('loadedCompares');
                    ////this.$store.dispatch('loadedNotifications');
                    // console.log('dispatching in OTP login..!');
                        $('.close').trigger('click');
                        if(response.data.customer.default_address_id){
                            this.load_single_address(user.default_address_id);
                        }
                    // this.$router.push({name:'myaccount'});
                        }else{
                            swal ( "Oops", response.data.message, "error");
                        }
                    });
                },

            changepartial(){
                if($('#partial_payment').val() > this.finalCalculatedTotal){
                    $('#partial_payment').val(this.finalCalculatedTotal);
                }else if($('#partial_payment').val() < 10){
                    $('#partial_payment').val(10);
                }
            },
            loading_method(){
             this.loading = true;
            },
            login_by_id(){
                if(this.logged_in_user && this.logged_in_user != 'undefined'){
                   $arif = null;
                }else{
                    $('.checkout_mobile').val('');
                    $('.checkoutlogin').trigger('click');
                }
                $('.mobile-my-account').hide();

                // let mobile_number = $('.checkout_mobile').val();
                // if(mobile_number.length == 11){
                //     let session_key = localStorage.getItem("session_key");
                //     let formData = new FormData();
                //     formData.append('mobile_number', mobile_number);
                //     formData.append('otp', $('.checkout_otp').val());
                //     formData.append('login_by', 'id');
                //     formData.append('session_key', session_key);
                //     let token = localStorage.getItem("token");
                //     let axiosConfig = {
                //         headers: {
                //             'Content-Type': 'application/json;charset=UTF-8',
                //             "Access-Control-Allow-Origin": "*",
                //             'Authorization': 'Bearer '+token
                //         }
                //     }
                //     axios.post(this.$baseUrl+'/api/v1/otp-login',formData, axiosConfig).then(response => {
                //         if(response.data.status == 1){
                //         let user = response.data.customer;
                //         this.$store.commit('SET_USER', user);
                //         this.$store.commit('SET_AUTHENTICATED', true);
                //         localStorage.setItem("auth", true);
                //         localStorage.setItem("token", response.data.token);
                //         localStorage.setItem("user_id", response.data.customer.id);
                //         this.$store.dispatch('loadedUser');
                //         this.$store.dispatch('loadedCart');
                //         this.$store.dispatch('loadedWishlist');
                //         //this.$store.dispatch('loadedCompares');
                //         //this.$store.dispatch('loadedNotifications');
                //         //this.$router.push({name:'myaccount'});
                //         }
                //     });
                // }else{
                //    console.log('mobile_number=', mobile_number.length);  
                // }
    
            },

            
            generateOtp_checkout_page(){
                let formData = new FormData();
                formData.append('mobile_number', $('.checkout_mobile').val());
                let token = localStorage.getItem("token");
                let axiosConfig = {
                    headers: {
                        'Content-Type': 'application/json;charset=UTF-8',
                        "Access-Control-Allow-Origin": "*",
                        'Authorization': 'Bearer '+token
                    }
                }
                axios.post(this.$baseUrl+'/api/v1/generate-otp',formData, axiosConfig).then(response => {
                    if(response.data.status == 1){
                        swal({
                            title: response.data.message,
                            icon: "success",
                            timer: 3000
                        });
                    }else{
                        swal ( "Oops", response.data.message, "error");
                    }
                });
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
            proceedToPay(){
                let collectedVoucher = '';
                let usedVoucher = '';
                let token = localStorage.getItem("token");
                let axiosConfig = {
                  headers: {
                      'Content-Type': 'application/json;charset=UTF-8',
                      "Access-Control-Allow-Origin": "*",
                      'Authorization': 'Bearer '+token
                  }
                }
                if(this.useableVouchers.length){
                    let isCheckedUsedVoucher = false;
                    jQuery('.useable_vouchers_radio').each(function(key,val){
                        if (jQuery(this).is(':checked')) {
                            isCheckedUsedVoucher = true;
                            usedVoucher = jQuery(this).val();
                        }
                    });
                    // if(!isCheckedUsedVoucher){
                    //     swal ( "Oops" , 'Please select which voucher you want to use!',  "error");
                    //     jQuery('.voucher_button li').addClass('validated_class');
                    //     return true;
                    // }
                }
                let phone = $('.checkout_mobile').val();
                let checkout_name = $('.checkout_name').val();
                let checkout_division = $('.checkout_division').find('option:selected').val();
                let checkout_district = $('.checkout_district').find('option:selected').val();
                let checkout_upazila = $('.checkout_upazila').find('option:selected').val();
                let checkout_address = $('.checkout_address').val();
                let checkout_mobile = $('.checkout_mobile').val();
                // let checkout_otp = $('.checkout_otp').val();
                let payment_method = $('.selected_payment_chekcout .selected_payment').attr('data-payment-method');


                if(phone && checkout_name && checkout_division > 0 && checkout_district > 0 && checkout_upazila > 0 && checkout_address && checkout_mobile.length == 11){
                    if(!this.logged_in_user){ 
                        swal ( "Oops" , 'Please login first.',  "error");
                    }else{ 
                        if(jQuery('.agree').is(':checked')) {
                                let shipping_method  = [];
                                jQuery('.select_shipping_options .selected_shipping').each(function(key,val){
                                    shipping_method[key] = { 
                                        product_id : jQuery(this).attr('data-product-id'),
                                        shipping_method: jQuery(this).attr('data-shipping-method'),
                                        shipping_cost: jQuery(this).attr('data-shipping-cost'),
                                    }
                                });
                                let formData = {
                                    //// note: jQuery('.form_note').val(),
                                    note: null,
                                    coupon: jQuery('#checkout_couponeCode').val(),
                                    collectedVoucher: collectedVoucher,
                                    usedVoucher: usedVoucher,
                                    payment_method : payment_method,
                                    shipping_method : shipping_method,
                                    // checkout_otp:checkout_otp,
                                    partial_payment: jQuery('#partial_payment').val(),
                                }
                                $('.proceed_to_pay').attr('disabled', true);
                                $('.proceed_to_pay').html('<span class="spinner-border spinner-border-sm"></span>');
                                axios.post(this.$baseUrl+'/api/v1/order', formData, axiosConfig).then(response => {
                                    if(response.data.status == 1){
                                        swal({
                                            title: 'Your order has been placed successfully.',
                                            icon: "success",
                                            timer: 3000
                                        }).then(()=>{
                                            $('.proceed_to_pay').attr('disabled', false);
                                            $('.proceed_to_pay').html('Order Place');
                                            this.$store.dispatch('loadedCart');
                                            this.$router.push({name:'orderDetails',params: {id: response.data.invoice.order_id } });
                                        });
                                    }else if( response.data.status == 302){
                                        window.location.href = response.data.url;
                                    }else if( response.data.status == 5){
                                        swal({
                                            title: response.data.message,
                                            icon: "error",
                                            timer: 3000
                                        });
                                        $('.proceed_to_pay').attr('disabled', false);
                                        $('.proceed_to_pay').html('Order Place');
                                    }else{
                                        swal ( "Oops" , 'Order Failed! Please try again later',  "error");
                                        $('.proceed_to_pay').attr('disabled', false);
                                        $('.proceed_to_pay').html('Order Place');
                                    }
                                });
                        }else{
                            swal ( "Oops" , 'Please accept terms and conditions!',  "error");
                        }
                    }
                }else{
                    // swal ( "Oops" , 'Please fillup all star(*) mark shipping information.',  "error");
                    $('.commonerror').hide();
                    if(!phone){ $('.phone_error').show();}
                    if(!checkout_name){ $('.name_error').show();}
                    if(checkout_division < 1){ $('.division_error').show();}
                    if(checkout_district < 1){ $('.district_error').show();}
                    if(checkout_upazila < 1){ $('.upazila_error').show();}
                    if(!checkout_address){ $('.address_error').show();}
                    // if(!checkout_otp){ $('.otp_error').show();}
                    
                }
            },
    
            checkUseableVoucher(){
                let usedVoucher = 0;
                jQuery('.close').trigger('click');
                 jQuery('.useable_vouchers_radio').each(function(key,val){
                    if (jQuery(this).is(':checked')) {
                        usedVoucher = jQuery(this).attr('data-voucher-discount');
                    }
                });
                jQuery('.show_voucher_discount').attr('data-voucher-discount',Number(usedVoucher));
                jQuery('.show_voucher_discount .v_amount').html('   &#2547;  '+usedVoucher);
                this.calculateFinalAmount();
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
            addNewAddress(){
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
                formData.append('shipping_first_name', $('.checkout_name').val());
                formData.append('shipping_division', $('.checkout_division').find('option:selected').val());
                formData.append('shipping_district', $('.checkout_district').find('option:selected').val());
                formData.append('shipping_thana', $('.checkout_upazila').find('option:selected').val());
                formData.append('shipping_union', null);
                formData.append('shipping_postcode', null);
                formData.append('shipping_phone', $('.checkout_mobile').val());
                formData.append('shipping_email', null);
                formData.append('shipping_address', $('.checkout_address').val());
                formData.append('session_key', session_key);
                
    
                axios.post(this.$baseUrl+'/api/v1/create-user-and-address',formData, axiosConfig).then(response => {
                    if(response.data.status == 1){
                        let user = response.data.customer;
                        // this.$store.commit('SET_USER', user);
                        // this.$store.commit('SET_AUTHENTICATED', true);
                        // localStorage.setItem("auth", true);
                        // localStorage.setItem("token", response.data.token);
                        localStorage.setItem("user_id", response.data.customer.id);
                        this.$store.dispatch('loadedUser');
                        this.$store.dispatch('loadedCart');
                        this.$store.dispatch('loadedWishlist');
                        this.load_single_address(response.data.customer.default_address_id);
                        // swal({
                        //     title: 'New address added successfull.',
                        //     icon: "success",
                        //     timer: 3000
                        // });
                    }else{
                        this.errors = null;
                        this.errors = response.data.message;
                    }
                });
            },
            load_single_address($address_id){
                let token = localStorage.getItem("token");
                let axiosConfig = {
                  headers: {
                      'Content-Type': 'application/json;charset=UTF-8',
                      "Access-Control-Allow-Origin": "*",
                      'Authorization': 'Bearer '+token
                  }
                }
                if($address_id){ var add_id = $address_id; }else if(this.logged_in_user){
                    //console.log('this logged_in_user=', this.logged_in_user);
                    var add_id = this.logged_in_user.user.default_address_id;}else{ var add_id = null;}
                    axios.get(this.$baseUrl+'/api/v1/get-single-address/'+add_id, axiosConfig).then(response =>{
                    if(response.data.status > 0){
                        this.selected_Opazila = response.data.singleAddress.shipping_district;
                        setTimeout(function(){
                            $('#division5 option[value="'+response.data.singleAddress.shipping_division+'"]').attr({"selected": true});
                            $('#district5 option[value="'+response.data.singleAddress.shipping_district+'"]').attr({"selected": true});
                            $('#upazila5 option[value="'+response.data.singleAddress.shipping_thana+'"]').attr({"selected": true});
                            $('.checkout_mobile').val(response.data.singleAddress.shipping_phone);
                            $('.checkout_address').val(response.data.singleAddress.shipping_address);
                            $('.checkout_name').val(response.data.singleAddress.shipping_first_name);
                        }, 100);
                        this.singleAddress = response.data.singleAddress;
                        this.selected_address = response.data.selected_address;
                        this.authenticated = true;
                        this.singleAddresStatus = response.data.status;
                    }
                });
            },
            async getDistrict(){
                let id =  jQuery('.checkout_division').find('option:selected').val();
                await axios.get(this.$baseUrl + "/api/v1/get-district/"+id).then((response) => {
                    this.upazilas = {};
                    this.unions = {};
                    this.districts = response.data;
                    this.autoselect_district = false;
                });
            },
            async getUpazila(){
                let id =  jQuery('.checkout_district').find('option:selected').val();
                await axios.get(this.$baseUrl + "/api/v1/get-upazila/"+id).then((response) => {
                    this.unions = {};
                    this.upazilas = response.data;
                    this.autoselect_upazila = false;
                });
            },
            applyCouponCode(){
                let token = localStorage.getItem("token");
                let axiosConfig = {
                    headers: {
                        'Content-Type': 'application/json;charset=UTF-8',
                        "Access-Control-Allow-Origin": "*",
                        'Authorization': 'Bearer '+token
                    }
                }
                let formData = new FormData();
                formData.append('coupon', $('#checkout_couponeCode').val());
                axios.post(this.$baseUrl+'/api/v1/get-coupon-amount', formData,axiosConfig).then(response => {
                    if(response.data.status == 1){
                        this.coupon_discount = response.data;
                        jQuery('.coupon_discount').attr('data-coupon-discount',response.data.amount);
    
                        jQuery('#addCouponBlock').hide();
                        jQuery('.coupon_discount').show();
                        
                          this.calculateFinalAmount();
                        swal({
                            title: response.data.message,
                            icon: "success",
                            timer: 3000
                        });
                    }else{
                        swal ( "Oops", response.data.message, "error");
                    }
                    
                });
            },
            removeCoupon(){
                jQuery('#addCouponBlock').show();
                jQuery('.coupon_discount').hide();
                jQuery('.coupon_discount').attr('data-coupon-discount',0)
                let that = this;
                setTimeout(function(){ 
                    that.calculateFinalAmount();
                 },200);
            },
            updateShippingOption(shipping_method, shipping_cost, rowId){
                let token = localStorage.getItem("token");
                let axiosConfig = {
                    headers: {
                        'Content-Type': 'application/json;charset=UTF-8',
                        "Access-Control-Allow-Origin": "*",
                        'Authorization': 'Bearer '+token
                    }
                }
                let formData = new FormData();
                formData.append('shipping_method', shipping_method);
                formData.append('shipping_cost', shipping_cost);
                formData.append('rowId', rowId);
                axios.post(this.$baseUrl+'/api/v1/update-shipping-option', formData,axiosConfig).then(response =>{
                    if(response.data.status == '1'){
                        this.$store.dispatch('loadedCart');
                        swal({
                            title: "Shipping method updated Successfully.",
                            icon: "success",
                            timer: 3000
                        });
                    }else{
                        swal ( "Oops", response.data.message, "error");
                    }
    
                });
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
                   this.$store.dispatch('loadedVoucher');
                   this.$store.dispatch('loadedUsableVoucher');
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
                var usr = this.$store.getters.getLoadedUser;
                if(usr.status > 0){                    
                    var id = usr.user.default_address_id;
                    if(id){
                        this.load_single_address(id);
                    }
                    // console.log('usrstatus=',usr.status);
                    return usr;
                }else{
                    // console.log('usr=',usr);
                    // console.log('usr.user=',usr.user);
                    //setTimeout(function(){
                    //    $('.checkoutlogin').trigger('click');
                    //}, 5000);
                }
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
            // this.user_info();
            this.scrollToTop();
            const plugin = document.createElement("script");
            plugin.setAttribute( "src",this.$frontendUrl+"/assets/js/parts/cart.js");
            plugin.async = true;
            document.body.appendChild(plugin);
            this.baseurl = this.$baseUrl;
            document.title = "Site Name | Checkout"; 

         
        
            // this.$store.dispatch('loadedUser');
            // this.$store.dispatch('loadedCart');
            // this.getCollectedVoucher();
            // this.getUseableVouchers();
            // this.$store.dispatch('loadedVoucher');
            // this.$store.dispatch('loadedUsableVoucher');
           

            this.loading_method();
        }
      
    }
    </script>
    
    
    
    
    
    