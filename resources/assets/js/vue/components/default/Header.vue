<template>
   <div>
<section id="hiddenpadding"></section>



<div class="desktop_nav">
   <section id="searchbar_section">
      <!-- Topbar start -->
      <!-- <section id="topbar">
         <div class="container">
            <div class="row">
               <div class="col-md-6 text-left topbarleftside">
                  <ul>
                     <li v-if="site_info.facebook "> <a :href="site_info.facebook" target="__blank"> <i class="fa fa-facebook" aria-hidden="true"></i>  </a> </li>
                     <li v-if="site_info.twitter"> <a :href="site_info.twitter" target="__blank" > <i class="fa fa-twitter" aria-hidden="true"></i> </a> </li>
                     <li v-if="site_info.instagram"> <a :href="site_info.instagram" target="__blank"> <i class="fa fa-instagram" aria-hidden="true"></i> </a> </li>
                     <li v-if="site_info.linkedin"> <a :href="site_info.linkedin"> <i class="fa fa-linkedin" aria-hidden="true"></i> </a> </li>
                     <li v-if="site_info.youtube"> <a :href="site_info.youtube" target="__blank"> <i class="fa fa-youtube-play" aria-hidden="true"></i> </a> </li>
                     <li v-if="site_info.tiktok"> 
                        <a :href="site_info.tiktok" target="__blank"> 
                           <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-tiktok" viewBox="0 0 16 16">
                              <path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3z"></path>
                           </svg>
                        </a> 
                     </li>
                     
                  </ul>
               </div>
               <div class="col-md-6 text-right topbarrightside">
                  <ul>
                     <li v-if="site_info.cnf_phone1"> <a :href="'tel:'+site_info.cnf_phone1" target="__blank"> <i class="fa fa-phone" aria-hidden="true"></i> {{ site_info.cnf_phone1 }} </a> </li>
                  </ul>
               </div>
            </div>
         </div>
      </section> -->
      <!-- Topbar End -->
   </section>


   <!-- Category bar Start -->
   <section id="navbar_section">
      <div class="container">
         <div class="row">
            





            <div class="col-md-12">
               <div class="row">
                  <div class="col-md-2">
                     <div class="main-menu main-menu-first">
                        <ul>
                           <li>
                              <div class="site-logo">
                                 <router-link v-if="site_info.header_logo" :to="{name: 'home'}"><img @error="imageLoadError" :src="baseurl+'/'+site_info.header_logo" alt=""></router-link>
                                 <router-link v-else :to="{name: 'home'}"><img @error="imageLoadError" src="/assets/images/logo.png" alt=""></router-link>
                              </div>
                           </li>
                           <!-- <li class="desktop_sticky_menu_parent">
                              <a> <i class="fa fa-bars" aria-hidden="true"></i> All Category </a>
                           </li> -->
                           <!-- <li class="onebarloaction">
                              <a data-toggle="modal" data-target="#location_modal" href="#" title="Select your area.">  <i class="fa fa-map-marker" aria-hidden="true"></i><span  v-if="site_info.upazila_title" id="location_upazila_title"> {{ site_info.upazila_title }} </span> <span v-else> Location  </span></a>
                           </li> -->
                        </ul>
                     </div>
                  </div>
                  <div class="col-md-5">
                     <!-- search option start -->
                     <form @submit.prevent="searchSubmit()">
                        <div class="row searchbox">
                           <div class="col-md-10">
                              <input type="text" name="" @keyup.prevent="search_suggest()" class="searchContent" id="myInput" :placeholder="$t('Search')">
                           </div>
                           <div class="col-md-2">
                              <div class="searchboxbtn"> <i class="fa fa-search" aria-hidden="true"></i> </div>
                           </div>
                        </div>
                     </form>

                     <div class="search_suggest_wrapper">
                        <div v-if="suggetionProductstatus" class="suggest_cross">x </div>
                        <div class="row">
                           <div class="product_serach_section" v-if="suggetionProductstatus" >
                              <div class="product_search_title">
                                 Products
                              </div>
                              <div class="col-md-12" v-for="(data, index) in suggetionProduct.products" :key="index">
                                 <router-link :to="{ name: 'product', params: {slug: data.slug } }">
                                    <div class="media search_suggest">
                                       <div class="media-left">
                                          <img @error="imageLoadError" v-if="data.default_image" :src="baseurl+'/'+data.default_image" alt="">
                                          <img @error="imageLoadError" v-else :src="baseurl+'/media/notfound.png'" alt="">
                                       </div>
                                       <div class="media-body">
                                          <b class="media-heading">{{ data.title }}</b> 
                                          <div class="now-price">   &#2547;  {{  data.price_after_offer }} <span class="old-price-inline"><del v-if="parseInt(data.price_after_offer.replace(/,/g, ''))  < parseInt(data.price.replace(/,/g, ''))">   &#2547;  {{ data.price }}</del></span></div>
                                       </div>
                                    </div>
                                 </router-link>
                              </div>
                           </div>
                           <div v-else class="product_not_founded">
                              <div class="suggest_cross">x </div> 
                                 <div class="product_serach_section">
                                    <img @error="imageLoadError" src="/images/notfound2.png" alt="">
                                    <!-- <h5>{{ $t('Product Not Found.') }} </h5> -->
                                 </div>
                           </div>

                           <div class="shop_serach_section" v-if="suggetionShops">
                              <div class="product_search_title">
                                 Shops
                              </div>
                              <router-link v-for="(seller, index) in suggetionShops" :key="index" :to="{ name: 'shop', params: {slug: seller.slug } }">  <div class="shops_item"> {{ seller.name }} </div></router-link>
                           </div>

                           <div class="shop_serach_section" v-if="suggetionCategories">
                              <div class="product_search_title">
                                 Categories
                              </div>
                              <router-link v-for="(category, index) in suggetionCategories" :key="index" :to="{name: 'category', params: {slug: category.slug } }">  <div class="shops_item"> {{ category.title }} </div></router-link>
                           </div>
                        </div>
                     </div>
                     <!-- serach option end -->
                  </div>



                  <div class="col-md-5">
                     <!-- <div class="flashsaletop">
                        <ul>
                           <li v-if="site_info.top_offer_banner_status == 1">
                              <span v-if="site_info.top_offer_banner_linktype == 'internal_url'" >
                                 <router-link :to="site_info.top_offer_banner_link">
                                    <img @error="imageLoadError" :src="baseurl+'/'+site_info.top_offer_banner_image" alt="img">
                                 </router-link>
                              </span>
                              <span v-else>
                                 <a target="_blank" :href="site_info.top_offer_banner_link">
                                    <img @error="imageLoadError" :src="baseurl+'/'+site_info.top_offer_banner_image" alt="img">
                                 </a>
                              </span>
                           </li>
                        </ul>
                     </div> -->


                     

                     <div class="user-box">
                        <ul v-if="logged_in_user">
                           <li class="aliExpressdesign dropdown"> 
                              <div class="media dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                 <div class="media-left">
                                    <img @error="imageLoadError" src="/assets/images/icons/qr.png" alt="img">
                                 </div>
                                 <div class="media-body">
                                    <p>Download the <br> Site name app</p>
                                 </div>
                              </div>
                              <div class="dropdown-menu" id="applink">
                                 <div class="applink">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <img @error="imageLoadError" src="/assets/images/icons/qr-code.png" alt="img">
                                       </div>
                                       <div class="col-md-8 pl-0">
                                          <h4>Download the Site Name app</h4>
                                          <p>Scan the QR code to download</p>
                                          <div class="row p-0">
                                             <div class="col-md-6">
                                                <a href="https://play.google.com/store/apps?hl=en" target="_blank" title="Download app store">
                                                <img class="appdownloadsinlge" @error="imageLoadError" src="/images/app-store.png" alt="app">
                                             </a>
                                             </div>
                                             <div class="col-md-6 pl-0">
                                                <a href="https://play.google.com/store/apps?hl=en" target="_blank" title="Download google play store">
                                                   <img class="appdownloadsinlge" @error="imageLoadError" src="/images/google-play.png" alt="google">
                                                </a>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </li>
                           <li class="aliExpressdesign"> 
                              <div class="media userfull">
                                 <div class="media-left">
                                    <img @error="imageLoadError" src="/assets/images/icons/user.png" alt="img">
                                 </div>
                                 <div class="media-body">
                                    <p>Welcome <br>  
                                       <b v-if="logged_in_user.name">{{ logged_in_user.name }}</b> 
                                       <b v-else>{{logged_in_user.phone}}</b>
                                    </p>
                                 </div>
                              </div>
                           </li>
                           <li class="aliExpressdesign"> 
                              <router-link class="nav_login" :to="{ name: 'cart'}" v-if="cartData" title="Go to cart"> 
                                 <div class="media">
                                    <div class="media-left">
                                       <img @error="imageLoadError" src="/assets/images/icons/trolley.png" alt="img">
                                    </div>
                                    <div class="media-body">
                                       <p>
                                          <span v-if="cartData" class="comparenumber">  {{ cartData.total_items }} </span> 
                                          <span v-else  class="comparenumber">  0 </span>
                                          <br>  
                                          <b>Cart</b> 
                                       </p>
                                    </div>
                                 </div>
                              </router-link> 
                           </li>

                           <!-- <li class="notificationfull hover_element">
                              <i class="fa fa-bell" aria-hidden="true">
                              <span v-if="notificationsData.notification_total > 0" class="user-notification">{{ notificationsData.notification_total }}</span></i>
                              <div class="notification-dropdwon-parent">
                                 <h4>{{ $t('Notifications') }} </h4>
                                 <hr>
                                 <div class="notification-dropdwon-child" id="notification_ul">
                                    <ul v-if="notificationsData.notification_total > 0" >
                                       <li v-for="(notify, index) in notificationsData.notification" :key="index" @click.prevent="viewNotification(notify.id,notify.decoded_description)">
                                          <span>{{index+1}}</span> 
                                          <p :title="notify.decoded_description.message">{{  notify.decoded_description.message }}</p>
                                       </li>
                                    </ul>
                                    <ul v-else class="nothing_notify">
                                       <li> <small> {{ $t('No notification found') }}</small> </li>
                                    </ul>
                                 </div>
                              </div>
                           </li> -->
                           <!-- <li class="userfull hover_element"> <i class="fa fa-user" aria-hidden="true"></i> <span>{{logged_in_user.phone}}</span></li> -->
                           <!-- <li class="comparenumberFull hover_element">
                              <router-link :to="{name: 'compare-list'}" title="Go to compare list"> <i class="fa fa-refresh" aria-hidden="true"></i><span  v-if="wishlistVuex" class="comparenumber">  {{ compreVuex.total }} </span> </router-link>
                           </li> -->
                           <!-- <li class="comparenumberFull hover_element">
                              <router-link :to="{name: 'wishlist'}" title="Go to wishlist"> <i class="fa fa-heart-o" aria-hidden="true"></i><span v-if="wishlistVuex" class="comparenumber">  {{ wishlistVuex.total }} </span> </router-link>
                           </li> -->
                           <!-- <li class="comparenumberFull hover_element shoppingnav">
                              <router-link :to="{ name: 'cart'}" v-if="cartData" title="Go to cart"> <i class="fa fa-shopping-cart" aria-hidden="true"></i><span class="comparenumber">  {{ cartData.total_items }} </span> </router-link>
                              <router-link :to="{ name: 'cart'}" v-else title="Go to cart"> <i class="fa fa-shopping-cart" aria-hidden="true"></i><span class="comparenumber">  0 </span> </router-link>
                           </li> -->
      
                           <!-- <li class="language_li">
                              <div class="switch">
                                 <input id="mycheckbox" class="check-toggle check-toggle-round-flat lang_selector" value="1" v-model="lang" @change.prevent="changeLanguage()" type="checkbox">
                                 <label for="mycheckbox"></label>
                                 <span class="on">EN</span>
                                 <span class="off">বাং</span>
                              </div>
                           </li> -->
                        </ul>




                        <ul v-else>
                           <li class="aliExpressdesign dropdown"> 
                              <div class="media dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                 <div class="media-left">
                                    <img @error="imageLoadError" src="/assets/images/icons/qr.png" alt="img">
                                 </div>
                                 <div class="media-body">
                                    <p>Download the <br> Site name app</p>
                                 </div>
                              </div>
                              <div class="dropdown-menu" id="applink">
                                 <div class="applink">
                                    <div class="row">
                                       <div class="col-md-4">
                                          <img @error="imageLoadError" src="/assets/images/icons/qr-code.png" alt="img">
                                       </div>
                                       <div class="col-md-8 pl-0">
                                          <h4>Download the Site Name app</h4>
                                          <p>Scan the QR code to download</p>
                                          <div class="row p-0">
                                             <div class="col-md-6">
                                                <a href="https://play.google.com/store/apps?hl=en" target="_blank" title="Download app store">
                                                <img class="appdownloadsinlge" @error="imageLoadError" src="/images/app-store.png" alt="app">
                                             </a>
                                             </div>
                                             <div class="col-md-6 pl-0">
                                                <a href="https://play.google.com/store/apps?hl=en" target="_blank" title="Download google play store">
                                                   <img class="appdownloadsinlge" @error="imageLoadError" src="/images/google-play.png" alt="google">
                                                </a>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </li>
                           <li class="aliExpressdesign"> 
                              <router-link class="nav_login" :to="{name: 'login'}"> 
                                 <div class="media">
                                    <div class="media-left">
                                       <img @error="imageLoadError" src="/assets/images/icons/user.png" alt="img">
                                    </div>
                                    <div class="media-body">
                                       <p>Welcome <br>  <b>Sign In/Register</b> </p>
                                    </div>
                                 </div>
                              </router-link> 
                           </li>
                           <li class="aliExpressdesign"> 
                              <router-link class="nav_login" :to="{ name: 'cart'}" v-if="cartData" title="Go to cart"> 
                                 <div class="media">
                                    <div class="media-left">
                                       <img @error="imageLoadError" src="/assets/images/icons/trolley.png" alt="img">
                                    </div>
                                    <div class="media-body">
                                       <p>
                                          <span v-if="cartData" class="comparenumber">  {{ cartData.total_items }} </span> 
                                          <span v-else  class="comparenumber">  0 </span>
                                          <br>  
                                          <b>Cart</b> 
                                       </p>
                                    </div>
                                 </div>
                              </router-link> 
                           </li>

                           <!-- <li><router-link class="nav_login" :to="{name: 'login'}">  <i class="fa fa-user-o" aria-hidden="true"></i> <span> {{ $t('Login') }}</span> </router-link> </li> -->
                           <!-- <li class="comparenumberFull hover_element">
                              <router-link :to="{name: 'compare-list'}" title="Go to compare list"> <i class="fa fa-refresh" aria-hidden="true"></i><span  v-if="wishlistVuex" class="comparenumber">  {{ compreVuex.total }} </span> </router-link>
                           </li> -->
                           <!-- <li class="comparenumberFull hover_element">
                              <router-link :to="{name: 'wishlist'}" title="Go to wishlist"> <i class="fa fa-heart-o" aria-hidden="true"></i><span v-if="wishlistVuex" class="comparenumber">  {{ wishlistVuex.total }} </span> </router-link>
                           </li> -->
                           <!-- <li class="comparenumberFull hover_element shoppingnav">
                              <router-link :to="{ name: 'cart'}" v-if="cartData" title="Go to cart"> <i class="fa fa-shopping-cart" aria-hidden="true"></i><span class="comparenumber">  {{ cartData.total_items }} </span> </router-link>
                              <router-link :to="{ name: 'cart'}" v-else title="Go to cart"> <i class="fa fa-shopping-cart" aria-hidden="true"></i><span class="comparenumber">  0 </span> </router-link>
                           </li> -->
                           <!-- <li class="language_li">
                              <div class="switch">
                                 <input id="mycheckbox" class="check-toggle check-toggle-round-flat lang_selector" value="1" v-model="lang" @change.prevent="changeLanguage()" type="checkbox">
                                 <label for="mycheckbox"></label>
                                 <span class="on">EN</span>
                                 <span class="off">বাং</span>
                              </div>
                           </li> -->
                        </ul>
                     </div>




                     <div v-if="logged_in_user" class="user-account">
                        <ul v-if="logged_in_user.user_type == 1">
                           <li>
                              <router-link :to="{name: 'myaccount'}">  <i class="fa fa-id-card-o" aria-hidden="true"></i> <span>{{ $t('My Account') }}</span> </router-link>
                           </li>
                           <li>
                              <router-link :to="{name: 'myorder'}"> <i class="fa fa-cart-arrow-down" aria-hidden="true"></i> <span> {{ $t('My Orders') }}</span> </router-link>
                           </li>
                           <!-- <li>
                              <router-link :to="{name: 'myaddress'}">  <i class="fa fa-truck" aria-hidden="true"></i> <span> {{ $t('My Shipping Information') }}</span> </router-link>
                           </li> -->
                           <li>
                              <router-link :to="{name: 'myavouchers'}">  <i class="fa fa-gift" aria-hidden="true"></i> <span>  {{ $t('Voucher') }} </span> </router-link>
                           </li>
                           <li>
                              <router-link :to="{name: 'changepassword'}"> <i class="fa fa-unlock-alt" aria-hidden="true"></i> <span>{{ $t('Change Password') }}</span> </router-link>
                           </li>
                           <li @click.prevent="Headerlogout()"> <a href="#"> <i class="fa fa-power-off" aria-hidden="true"></i> <span>{{ $t('Logout') }}</span> </a> </li>
                        </ul>
                     </div>

                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <section id="second_navbar">
      <div class="container">
         <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
               <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown_changed">
               <ul class="navbar-nav">
                  <li class="desktop_sticky_menu_parent nav-item2">
                     <a> <i class="fa fa-bars" aria-hidden="true"></i> All Category </a>
                  </li>
                  <li>
                     <div class="col-lg-3 category_class" id="sticky_category">
                        <div class="nav_wrapper border-bottom-8">
                           <nav class="navbar navbar-expand-md navbar-light">
                           <div class="collapse navbar-collapse" id="navbarNavDropdown">
                              <ul class="navbar-nav" id="layer_1">
                                 <li v-for="(category1, index) in categories" :key="index" class="nav-item dropdown layer_1_item">
                                 <span v-if="category1.categories.length > 0">
                                    
                                    <router-link :to="{name: 'category', params: {slug: category1.slug } }" class="nav-link has_layer_2" :data-layertwoparent="category1.id" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                       <img @error="imageLoadError" class="category_nav_img" :src="baseurl+'/'+category1.image" alt="shifa">  {{ category1.title }} <i class="fa fa-chevron-right" aria-hidden="true"></i>
                                    </router-link> 
                                 </span>

                                 <span v-else>
                                    <router-link :to="{name: 'category', params: {slug: category1.slug } }" class="nav-link has_layer_2">
                                       <img @error="imageLoadError" class="category_nav_img" :src="baseurl+'/'+category1.image" alt="shifa"> {{ category1.title }}
                                    </router-link>
                                 </span>

                                 </li>
                              </ul>
                           </div>
                           </nav>
                        </div>

                        <div class="layers_2 every_wrapper" id="layer2_main">
                           <span v-for="(category1, index) in categories" :key="index">
                           <span v-if="category1.categories.length > 0">
                              <ul>
                                 <li v-for="category2 in category1.categories" :key="category2.id" :class="'layer_2_sinlge layertwochild'+category1.id"> 

                                 <span v-if="category2.categories.length > 0">
                                    <router-link :to="{name: 'category', params: {slug: category2.slug } }" class="nav-link has_layer_3" :data-layerthreeparent="category2.id">
                                       <img @error="imageLoadError" class="category_nav_img" :src="baseurl+'/'+category2.image" alt="shifa"> {{ category2.title }}  <i class="fa fa-chevron-right" aria-hidden="true"></i>
                                    </router-link>
                                 </span>

                                 <span v-else>
                                    <router-link :to="{name: 'category', params: {slug: category2.slug } }" class="nav-link has_layer_3">
                                       <img @error="imageLoadError" class="category_nav_img" :src="baseurl+'/'+category2.image" alt="shifa">  {{ category2.title }}
                                    </router-link>
                                 </span>


                                 </li>
                              </ul>
                           </span>
                           </span>
                        </div>

                        <div class="layers_3 every_wrapper" id="layer3_main">
                           <span v-for="(category1, index) in categories" :key="index">
                           <span v-if="category1.categories.length > 0">
                                 <span v-for="category2 in category1.categories" :key="category2.id">
                                 <span v-if="category2.categories.length > 0">
                                    <div class="row cat_with_image">
                                       <div v-for="(category3, index14444) in category2.categories" :key="index14444" :class="'col-md-12 layer_3_sinlge layerthreechild'+category2.id" v-if="index14444 == '0'">
                                          <h4>{{ category2.title }}</h4>
                                          <hr>
                                       </div>
                                       <div v-for="category3 in category2.categories" :key="category3.id" :class="'col-md-3 text-center layer_3_sinlge layerthreechild'+category2.id">
                                          <router-link :to="{name: 'category', params: {slug: category3.slug } }" class="nav-link layer_3_sinlge_link">
                                             <img @error="imageLoadError" :src="baseurl+'/'+category3.image" alt="shifa"> <br> {{ category3.title }}  
                                          </router-link>
                                       </div>
                                    </div>
                                 </span>
                                 </span>
                           </span>
                           </span>
                        </div>
                     </div>
                  </li>
                  <li  v-for="(category1, index) in navbarategories" :key="index" class="nav-item nav-item2"> 
                     <router-link class="nav-link" :to="{name: 'category', params: {slug: category1.slug } }">
                        {{ category1.title }}
                     </router-link>
                  </li>
               </ul>
            </div>
         </nav>
      </div>
   </section>
</div>










   <a style="display: none;" class="btn btn-primary" data-toggle="modal" data-target="#loginModal" id="popupLoignModal">loginModal</a>
   <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div v-if="site_infosocial_login == 1" class="modal-dialog modal-dialog-centered login_popup"   role="document">
         <div class="modal-content">
            <div class="modal-header border-bottom-0">
               <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
               </button>
            </div>
            <div class="row">
               <div class="col-md-6 pr-0">
                  <div class="modal-body">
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
                                 <div class="singin-with-google otp_login otp_login_popup last2" @click.prevent="PopupOTPSignIn()">Login</div>
                              </div>
                              <div class="col-12 col-sm-12 orsignup">
                                <b class="text-uppercase">Don't have an account?  <router-link class="close_popups" :to="{name: 'sign-up'}">{{ $t('Sign up now') }}</router-link></b> 
                            </div>
                        </form>
                     </div>

                  </div>
               </div>
             
               <div class="col-md-1 p-0 orLogin">
                  <h5> <b>Or</b> <br> <small> {{ $t('Login With') }}</small> </h5>
               </div>

               <div  class="col-md-5 p-0">
                  <div class="social_login">
                     <ul>
                        <!-- <li class="login_with_facebook"><a href="javascript:void(0)" @click="logInWithFacebook" ><i aria-hidden="true" class="fa fa-facebook"></i>  {{ $t('Login with Facebook') }}  </a></li> -->
                        <li id="googleButtonDiv"  class="login_with_google login_with_google_in_popup">
                           <a href="javascript:void(0)" @click="logInWithGoogleRedirect" ><i aria-hidden="true" class="fa fa-google"></i>{{ $t('Login with Google') }} </a>
                        </li>
                     </ul>
                  </div>
               </div>
           
            </div>
         </div>
      </div>


      <div v-else class="modal-dialog modal-dialog-centered"  role="document">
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
                             <div class="singin-with-google otp_login otp_login_popup last" @click.prevent="PopupOTPSignIn()">Sign in</div>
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









<!--Mobile menu start-->
<div class="mobile_nav mobile_nav_third" v-if="categoryLoading && categories.length > 0" >
   <div class="container custom_container">
      <div class="row">

         <div class="mobile-categories">
            <!-- <div class="categories-close">
               <i class="fa fa-times" aria-hidden="true"></i>
            </div> -->
            <div class="categories_text"> 
               <b> {{ $t('Categories') }} </b>
               <div class="categories-close"> <i class="fa fa-times" aria-hidden="true"></i>  </div>
            </div>
            <div id="mobile_menu">
               <div class="row hidden_in_mobile">
                  <div class="col-6"><p class="text-left cat_tt">Categories </p></div>
                  <div class="col-6"><p class="text-right cat_cc"> <i class="fa fa-close"></i> </p></div>
               </div>
               <ul class="mdn-accordion blue-accordion-theme"  id="layer_0">
                  <li v-for="(category1, index) in categories" :key="index" class="sub-level" v-if="category1.categories.length > 0" >
                     
                     <input class="accordion-toggle" type="checkbox" :name ="'group-'+index" :id="'group-'+index">
                     <router-link  class="close_mobile_nav accordion-title link_title" :to="{name: 'category', params: {slug: category1.slug } }">{{ category1.title }}</router-link>
                     <label class="accordion-title link_level" :for="'group-'+index"> </label>
                  


                     <ul id="layer_1">
                        <li v-for="category2 in category1.categories" :key="category2.id" v-if="category2.categories.length > 0" class="sub-level">
                           <input class="accordion-toggle" type="checkbox" :name ="'sub-group-'+category2.id" :id="'sub-group-'+category2.id">
                           <!-- <label class="accordion-title" :for="'sub-group-'+category2.id">{{ category2.title }}</label> -->

                           <router-link  class="close_mobile_nav accordion-title link_title" :to="{name: 'category', params: {slug: category2.slug } }">{{ category2.title }}</router-link>
                           <label class="accordion-title link_level" :for="'sub-group-'+category2.id"> </label>


                           <ul id="layer_2">
                              <li v-for="category3 in category2.categories" :key="category3.id" v-if="category3.categories.length > 0" class="sub-level">
                                 <input class="accordion-toggle" type="checkbox" :name ="'sub-group-level-'+category3.id" :id="'sub-group-level-'+category3.id">
                                 <!-- <label class="accordion-title" :for="'sub-group-level-'+category3.id">{{ category3.title }}</label> -->
                                 <router-link  class="close_mobile_nav accordion-title link_title" :to="{name: 'category', params: {slug: category3.slug } }">{{ category3.title }}</router-link>
                                 <label class="accordion-title link_level" :for="'sub-group-level-'+category3.id"> </label>


                                 <ul id="layer_3">
                                    <li v-for="category4 in category3.categories" :key="category4.id" >
                                       <router-link :to="{name: 'category', params: {slug: category4.slug } }">{{ category4.title }}</router-link>
                                    </li>
                                 </ul>
                              </li>
                              <li v-else>
                                 <router-link class="close_mobile_nav width100" :to="{name: 'category', params: {slug: category3.slug } }" >{{ category3.title }} </router-link>
                              </li>
                           </ul>
                        </li>
                        <li v-else>
                           <router-link class="close_mobile_nav width100" :to="{name: 'category', params: {slug: category2.slug } }" >{{ category2.title }} </router-link>
                        </li>
                     </ul>
                  </li>
                  <li v-else>
                     <router-link class="close_mobile_nav width100" :to="{name: 'category', params: {slug: category1.slug } }">{{ category1.title }}</router-link>
                  </li>
               </ul>
            </div>
         </div>


         <div class="mobile-main-menu">
            <div class="main-menu-close">
               <i class="fa fa-times" aria-hidden="true"></i>
            </div>
            <ul>
               <li class="main-menu-text"> <b> {{ $t('Main menu') }}</b></li>
               <li v-for="(navbar, index) in navbars" :key="index" v-if="navbar.status == '1'">
                  <span v-if="navbar.link_type == 'Internal'" >
                     <router-link :to="{name: navbar.link}">  {{ navbar.title }} </router-link>
                  </span>
                  <span v-else>
                     <a target="_blank" :href="navbar.link">{{ navbar.title }}</a>
                  </span>
               </li>




               <li>
                  <div class="switch">
                     <input id="mycheckbox" class="check-toggle check-toggle-round-flat lang_selector" value="1" v-model="lang" @change.prevent="changeLanguage()" type="checkbox">
                     <label for="mycheckbox"></label>
                     <span class="on">EN</span>
                     <span class="off">বাং</span>
                  </div>
               </li>
            </ul>
         </div>

         <div class="col-md-12 search_in">
            <div class="row">
               <div class="col-12  col-sm-12 col-md-12 aroggonav">
                  <div class="row"> 
                     <div class="col-6 col-sm-6 col-md-6">
                           <div class="aroggonavlogo">
                              <router-link v-if="site_info.header_logo" :to="{name: 'home'}"><img @error="imageLoadError" :src="baseurl+'/'+site_info.header_logo" alt=""></router-link>
                              <router-link v-else :to="{name: 'home'}"><img @error="imageLoadError" src="/assets/images/logo.png" alt=""></router-link>
                           </div>
                     </div>
                     <div class="col-6 col-sm-6 col-md-6">
                        <div class="messager_icon">
                           <ul class="shoppingnavtop">
                              <li> 
                                 <a title="Go to Messanger"> 
                                    <img class="mobile_top" id="mobile_topmessanger" @error="imageLoadError" src="/assets/images/icons/social.png" alt="img">
                                 </a>
                              </li>
                              <li class="shoppingnav">
                                 <router-link :to="{ name: 'cart'}"  v-if="cartData" title="Go to cart"> 
                                    <img class="mobile_top" @error="imageLoadError" src="/assets/images/icons/trolley.png" alt="img"><span class="mobile-note-count mnc">{{ cartData.total_items }}</span> 
                                 </router-link>
                                 <router-link :to="{ name: 'cart'}" v-else title="Go to cart"> 
                                    <img class="mobile_top" @error="imageLoadError" src="/assets/images/icons/trolley.png" alt="img"><span class="mobile-note-count mnc">0</span>
                                 </router-link>
                              </li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-12  col-sm-12 col-md-12">
                  <!-- <div class="categories-bars-btn">
                     <img class="mobile_top" @error="imageLoadError" src="/assets/images/icons/menu.png" alt="img">
                  </div> -->
                  <!-- <router-link :to="{name: 'home'}"><img class="mtoplogo" @error="imageLoadError" :src="baseurl+'/'+site_info.header_logo" alt=""></router-link> -->
                  <div class="right_search">
                     <form @submit.prevent="mobile_searh_searchSubmit()">
                        <input type="text" class="mobile_search_input mobileSearchContent" @keyup.prevent="mobile_search_suggest()" :placeholder="$t('Search for product..')">
                        <button class="mobile_search_button" @click="mobile_searh_searchSubmit()">
                              <i class="fa fa-search" aria-hidden="true" ></i>
                        </button>
                     </form>
                  </div>

               </div>

               <!-- <div class="col col-sm-6 col-md-6">
                  <ul class="shoppingnavtop">
                     <li> 
                        <router-link :to="{ name: 'myaccount'}" title="Go to My Account"> 
                           <img class="mobile_top" @error="imageLoadError" src="/assets/images/icons/user.png" alt="img">
                        </router-link>
                     </li>
                     <li class="shoppingnav">
                        <router-link :to="{ name: 'cart'}"  v-if="cartData" title="Go to cart"> 
                           <img class="mobile_top" @error="imageLoadError" src="/assets/images/icons/trolley.png" alt="img"><span class="mobile-note-count mnc">{{ cartData.total_items }}</span> 
                        </router-link>
                        <router-link :to="{ name: 'cart'}" v-else title="Go to cart"> 
                           <img class="mobile_top" @error="imageLoadError" src="/assets/images/icons/trolley.png" alt="img"><span class="mobile-note-count mnc">0</span>
                        </router-link>
                     </li>
                  </ul>
               </div> -->



            </div>
         </div> 
      </div>
      <div class="row">
         <div class="col-md-12">
               <!-- <form @submit.prevent="mobile_searh_searchSubmit()">
                  <input type="text" class="mobile_search_input mobileSearchContent" @keyup.prevent="mobile_search_suggest()" :placeholder="$t('Search...')">
                  <button class="mobile_search_button" @click="mobile_searh_searchSubmit()">
                        <i class="fa fa-search" aria-hidden="true" ></i>
                  </button>
               </form> -->


               <div class="mobile_search_suggest_wrapper">
                  <div v-if="suggetionProductstatus" class="mobile_suggest_cross"> x</div>
                  <div class="row">
                     <div class="product_serach_section" v-if="suggetionProductstatus" >
                        <div class="product_search_title">
                           Products
                        </div>
                        <div class="col-md-12" v-for="(data, index) in suggetionProduct.products" :key="index">
                           <router-link :to="{ name: 'product', params: {slug: data.slug } }">
                              <div class="media search_suggest mobile_search_suggest_media">
                                 <div class="media-left">
                                    <img @error="imageLoadError" v-if="data.default_image" :src="baseurl+'/'+data.default_image" alt="">
                                    <img @error="imageLoadError" v-else :src="baseurl+'/media/notfound.png'" alt="">
                                 </div>
                                 <div class="media-body">
                                    <b class="media-heading">{{ data.title }}</b> 
                                    <div class="now-price">   &#2547;  {{  data.price_after_offer }} <span class="old-price-inline"><del v-if="parseInt(data.price_after_offer.replace(/,/g, ''))  < parseInt(data.price.replace(/,/g, ''))">   &#2547;  {{ data.price }}</del></span></div>
                                 </div>
                              </div>
                           </router-link>
                        </div>
                     </div>

                     <div class="shop_serach_section" v-if="suggetionShops">
                        <div class="product_search_title">
                           Shops
                        </div>
                        <router-link v-for="(seller, index) in suggetionShops" :key="index" :to="{ name: 'shop', params: {slug: seller.slug } }">  <div class="shops_item"> {{ seller.name }} </div></router-link>
                     </div>
                     <div class="shop_serach_section" v-if="suggetionCategories">
                        <div class="product_search_title">
                           Categories
                        </div>
                        <router-link v-for="(category, index) in suggetionCategories" :key="index" :to="{name: 'category', params: {slug: category.slug } }">  <div class="shops_item"> {{ category.title }} </div></router-link>
                     </div>
                  </div>
               </div>
            </div>

      </div>
   </div>
</div>
<!--Mobile menu end-->






<!-- <router-link :to="{ name: 'cart'}" title="Go to cart">
   <div class="left_cart_icon ui-widget-content">
      <p class="carticon"> <i class="fa fa-shopping-bag" aria-hidden="true"></i> </p>
      <p  class="cartitemscount">
         <span class="count_item1" v-if="cartData.total_items > 0">  {{ cartData.total_items }} Items</span>
         <span class="count_item1" v-else>0 Items</span>
      </p>
      <p class="cartitemstotal" v-if="cartData.sub_total">   &#2547;  {{ cartData.sub_total }}</p>
      <p class="cartitemstotal"  v-else>   &#2547;  0</p>
   </div>
</router-link> -->

 
</div>
</template>
<script>
   import Vue from 'vue';
   import Form from 'vform'
   import axios from 'axios'
   import {bus} from '../../app.js'
   import jquery from '../../../../../../public/assets/js/jquery.js';
   
   export default {
      props: ["site_info", "navbars", "site_infosocial_login", 'categories', 'categoryLoading'],
     data(){
       return{
         static_pages:'',
         userLoged:null,
         cartItem:[],
         cartLocalStorage:[],
         baseurl:'',
   	    carts:'',
         sub_total:'',
         compareList:'',
         notification:'',
         offer_title:'',
         suggetionProduct:'',
         suggetionShops:'',
         suggetionCategories:'',
        //  useableVouchers:'',
        //  collectedVoucher:'',
         StorageLanguade:'',
         lang:'',
         loading:false,
         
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
         suggetionProductstatus:false,
         navbarategories:[],
         catloading:false,
       }
     },
       
     methods: {
         load_navbar_categories(){
            axios.get(this.$baseUrl+'/api/v1/get-navbar-categories').then(response => {
               this.navbarategories = response.data;
               this.catloading = true;
            });
         },
           async getLocationDistrict(){
               let id =  jQuery('.location_division').find('option:selected').val();
               await axios.get(this.$baseUrl + "/api/v1/get-district/"+id).then((response) => {
                   this.upazilas = {};
                   this.unions = {};
                   this.districts = response.data;
               });
           },
           
           async getLocationUpazila(){
               let id =  jQuery('.location_district').find('option:selected').val();
               await axios.get(this.$baseUrl + "/api/v1/get-upazila/"+id).then((response) => {
                       this.unions = {};
                       this.upazilas = response.data;
                   });
            },
            async getLocationUnion(){
               let id =  jQuery('.location_upazail').find('option:selected').val();
               await axios.get(this.$baseUrl + "/api/v1/get-union/"+id).then((response) => {
                  this.unions = response.data;
               });
           },


         removeLocation(){
               localStorage.setItem("upazail_id", null);
               window.location.reload();
         },
         location_submit(){
            let division_id = jQuery('.location_division').find('option:selected').val();
            let district_id = jQuery('.location_district').find('option:selected').val();
            let upazail_id = jQuery('.location_upazail').find('option:selected').val();
            if(isNaN(division_id)){
               swal( "Sorry" ,  'Select division first.',  "error" );
            }else if(isNaN(district_id)){
               swal( "Sorry" ,  'Select district first.',  "error" );
            }else if(isNaN(upazail_id)){
               swal( "Sorry" ,  'Select upazila.',  "error" );
            }else{
               localStorage.setItem("upazail_id", upazail_id);
               window.location.reload();
            }
         },

        load_static_pages(){
            axios.get(this.$baseUrl+'/api/v1/get-static-pages').then(response => {
                this.static_pages = response.data;
            });
        },


          async logInWithFacebook() {
               let that = this;
   
               await this.loadFacebookSDK(document, "script", "facebook-jssdk");
               await this.initFacebook();
               window.FB.login(function(response) {
                   if(response.status == 'connected'){
                       if (response.authResponse) {
                           axios.post('https://api.shifa.com/api/v1/social-login/facebook', response.authResponse).then(function(result){
                               localStorage.setItem("token", result.data.token);
                               that.$store.dispatch('loadedUser');
                               that.$store.dispatch('loadedCart');
                               //that.$store.dispatch('loadedCompares');
                               //that.$store.dispatch('loadedNotifications');
                               that.$router.push({name:'myaccount'});
                           }).catch(function(e){
                               swal ( "Oops" ,  e,  "error" );
                           });
   
                       } else {
                           swal ( "Oops" ,  'Sorry! Facebook does\'t provide authentication for this user.',  "error" );
                       }
                   }else{
                       swal ( "Oops" ,  'Sorry! Facebook login service is currently unavailable. Please try again later!',  "error" );
                   }
               });
               return false;
           },
           async initFacebook() {
               window.fbAsyncInit = function() {
                   window.FB.init({
                   appId: "761135615074146",
                   cookie: true,
                   version: "v13.0"
                   });
               };
           },
           async loadFacebookSDK(d, s, id) {
               var js,
                   fjs = d.getElementsByTagName(s)[0];
               if (d.getElementById(id)) {
                   return;
               }
               js = d.createElement(s);
               js.id = id;
               js.src = "https://connect.facebook.net/en_US/sdk.js";
               fjs.parentNode.insertBefore(js, fjs);
           },
   
   
           //Google Login
           async logInWithGoogle() {
                   let that = this;
                   window.onload = function () {
                       google.accounts.id.initialize({
                           client_id: "1039913683906-og43eb2rie21hp489ai5ii6ciijvmri7.apps.googleusercontent.com",
                           callback: function handleCredentialResponse(response) {
                                   if (response.credential) {
                                       axios.post('https://api.shifa.com/api/v1/social-login/google', {token:response.credential}).then(function(result){
                                           localStorage.setItem("token", result.data.token);
                                           that.$store.dispatch('loadedUser');
                                           that.$store.dispatch('loadedCart');
                                           //that.$store.dispatch('loadedCompares');
                                           //that.$store.dispatch('loadedNotifications');
                                           that.$router.push({name:'myaccount'});
   
                                       }).catch(function(e){
                                           swal ( "Oops" ,  e,  "error" );
                                       });
   
                                   } else {
                                       swal ( "Oops" ,  'Sorry! Google does\'t provide authentication for this user.',  "error" );
                                   }
                           }
                       });
                       google.accounts.id.renderButton(
                           document.getElementById("googleButtonDiv"),
                           { theme: "filled_blue", size: "large",width:'320',text:'continue_with' }  // customization attributes
                       );
                       google.accounts.id.prompt(); // also display the One Tap dialog
                   }
               },
           logInWithGoogleRedirect(){
               this.$router.go(this.$router.currentRoute);
           },
   
   
   
       load_promotional_offer_title(){
           axios.get(this.$baseUrl+'/api/v1/get-promotion-title').then(response => {
             this.offer_title = response.data;
           });
       },
   
       changeLanguage(){
         if(this.lang){
           localStorage.setItem("lang", 'bn');
          // this.$i18n.locale = localStorage.getItem("lang");
           this.$router.go();
         }else{
           localStorage.setItem("lang", 'en');
           //this.$i18n.locale = localStorage.getItem("lang");
           this.$router.go();
         }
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
   
       viewNotification(notification_id,notification){
           let token = localStorage.getItem("token");
           let axiosConfig = {
             headers: {
               'Content-Type': 'application/json;charset=UTF-8',
               "Access-Control-Allow-Origin": "*",
               'Authorization': 'Bearer '+token
             }
           }
           axios.post(this.$baseUrl+'/api/v1/view-notification', {notification_id:notification_id}, axiosConfig).then(response => {
             if(response.data.status == 1){
               ////this.$store.dispatch('loadedNotifications');

               if(notification.type == 'order'){
                  this.$router.push({name: 'orderDetails', params: {id: notification.order_id } });
               }else if(notification.type == 'deal'){
                  this.$router.push({ name: 'flashdeal', params: {slug: notification.deal_slug } });
               }else if(notification.type == 'cart'){
                  jQuery('.left_cart_icon').trigger('click');
               }

               
             }else{
               swal("Sorry" , response.data.message,  "error" );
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


		popupPasswordLogin(){
            let session_key = localStorage.getItem("session_key");
			let phone = $('.phone').val();
			let password = $('.password').val();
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
                        //this.$store.dispatch('loadedCompares');
                        ////this.$store.dispatch('loadedNotifications');
                         $('.close').trigger('click');
                        //  console.log('dispatching in passwor login..!');
                        // this.$router.push({name:'myaccount'});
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

      PopupOTPSignIn(){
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
               //this.$store.dispatch('loadedCompares');
               ////this.$store.dispatch('loadedNotifications');
               // console.log('dispatching in OTP login..!');
                $('.close').trigger('click');
               // this.$router.push({name:'myaccount'});
				}else{
					swal ( "Oops", response.data.message, "error");
				}
			});
        },

        PopupGenerateOtp(){
            let formData = new FormData();
			   formData.append('mobile_number', $('.mobile_number').val());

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



       imageLoadError(event){
             event.target.src = "/images/notfound.png";
       },
   
      mobile_searh_searchSubmit(){
         let content = $('.mobile_search_input').val();
  
         if(content){
           this.$router.push({
             name:'search',
             params: { content: content}
           });
         }else{
           this.$router.push({name:'products'});
         }
      },
   
      searchSubmit(){
         let content = $('.searchContent').val();
  
         if(content){
           this.$router.push({
             name:'search',
             params: { content: content}
           });
         }else{
           this.$router.push({name:'products'});
         }
      },


      Headerlogout(){
         // const response = await axios.get('/api/Headerlogout');
         this.$store.commit('SET_AUTHENTICATED', false);
         this.$store.commit('LOADED_USER', []);
         this.$store.commit('LOADED_CART', []);
         this.$store.commit('LOADED_COMPARE', []);
         this.$store.commit('LOADED_NOTIFICATIONS', []);
         localStorage.removeItem("auth");
         localStorage.removeItem("cart");
         localStorage.removeItem("token");
         localStorage.removeItem("userID");
         localStorage.removeItem("userName");
         this.$store.dispatch('loadedUser');
         this.$store.dispatch('loadedCart');
         //this.$store.dispatch('loadedCompares');
         ////this.$store.dispatch('loadedNotifications');
         this.$store.dispatch('loadedVoucher');
         this.$store.dispatch('loadedUsableVoucher');

         localStorage.setItem("token", false);
         this.$router.push({name:'login'});
       },


   
      search_suggest(){
         $('.product_not_founded').css({'display':'block'});

         $('.search_suggest_wrapper').show();
         let searchContent = $('.searchContent').val();

         if(searchContent.length > 0){
            axios.get(this.$baseUrl+'/api/v1/get-search-suggetion/'+searchContent+'?upazila_id='+localStorage.getItem('upazail_id')).then(response => {
             this.suggetionProduct = response.data;
             if(response.data.status == 1){
               $('.search_suggest_wrapper').show();
               this.suggetionProductstatus = true;localStorage.setItem("suggetionProductstatus", true);
             }else{
               this.suggetionProductstatus = false;localStorage.setItem("suggetionProductstatus", false);
               $('.search_suggest_wrapper').show();
               $('.product_not_founded').show();

             }
             this.suggetionShops = response.data.shops;
             this.suggetionCategories = response.data.categories;
           });
         }else{
            $('.search_suggest_wrapper').hide();
            $('.product_not_founded').hide();
            
         }
      },

      mobile_search_suggest(){
         $('.mobile_search_suggest_wrapper').show();
         let searchContent = $('.mobileSearchContent').val();

         if(searchContent.length > 2){
           axios.get(this.$baseUrl+'/api/v1/get-search-suggetion/'+searchContent+'?upazila_id='+localStorage.getItem('upazail_id')).then(response => {
             this.suggetionProduct = response.data;
             if(response.data.status == 1){
               $('.mobile_search_suggest_wrapper').show();
               this.suggetionProductstatus = true;
               localStorage.setItem("suggetionProductstatus", true);

             }else{
               this.suggetionProductstatus = false;
               localStorage.setItem("suggetionProductstatus", false);

               $('.mobile_search_suggest_wrapper').show();
             }
             this.suggetionShops = response.data.shops;
             this.suggetionCategories = response.data.categories;
           });
         }else{
           $('.mobile_search_suggest_wrapper').hide();
         }
      },


       scrollToTop(){
         window.scrollTo(0,0);
       },
   
       loading_method(){
   		 this.loading = true;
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
   
               if(jQuery('.required_addtess').attr('data-required-address') == 'true'){
                   swal ( "Oops" , 'Please select your default shipping address!',  "error");
                   return true;
               }

               if(jQuery('#delivery_date').val() == ''){
                  swal ( "Oops" , 'Please select delivery date!',  "error");
                  return true;
               }

               if(jQuery('#delivery_time').val() == ''){
                  swal ( "Oops" , 'Please select delivery time!',  "error");
                  return true;
               }

               if(jQuery('.required_addtess').attr('data-required-login') == 'true'){
                   jQuery('#popupLoignModal').trigger('click');
                   return true;
               }
   
               if(this.useableVouchers.length){
                   let isCheckedUsedVoucher = false;
                   jQuery('.useable_vouchers_radio').each(function(key,val){
                       if (jQuery(this).is(':checked')) {
                           isCheckedUsedVoucher = true;
                           usedVoucher = jQuery(this).val();
                       }
                   });
                   if(!isCheckedUsedVoucher){
                       swal ( "Oops" , 'Please select which voucher you want to use!',  "error");
                       jQuery('.voucher_button li').addClass('validated_class');
                       return true;
                   }
               }
   
               if (jQuery('.agree').is(':checked')) {
   
                       let shipping_method  = [];
   
                       jQuery('.select_shipping_options .selected_shipping').each(function(key,val){
                           shipping_method[key] = { 
                               product_id : jQuery(this).attr('data-product-id'),
                               shipping_method: jQuery(this).attr('data-shipping-method'),
                               shipping_cost: jQuery(this).attr('data-shipping-cost'),
                           }
                       });
   
                       let formData = {
                           note: jQuery('.form_note').val(),
                           delivery_date_time: jQuery('#delivery_date').val()+' '+jQuery('#delivery_time').val(),
                           coupon: jQuery('#couponeCode').val(),
                           partial_payment: jQuery('#partial_payment').val(),
                           collectedVoucher: collectedVoucher,
                           usedVoucher: usedVoucher,
                           payment_method : jQuery('.paymentmethod .selected_payment').attr('data-payment-method'),
                           shipping_method : shipping_method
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
                                   $('.proceed_to_pay').html('Proceed To Pay');
                                   $('.cart_close').trigger('click');
                                   
                                   this.$store.dispatch('loadedCart');
                                   this.$router.push({name:'orderDetails',params: {id: response.data.invoice.order_id } });
                               });
                           }else if(response.data.status == 2){
                               swal({
                                   title: response.data.message,
                                   icon: "error",
                                   timer: 4000
                               }).then(()=>{
                                   $('.proceed_to_pay').attr('disabled', false);
                                   $('.proceed_to_pay').html('Proceed To Pay');
                                   this.$store.dispatch('loadedCart');
                               });
                           }else if( response.data.status == 302){
                               window.location.href = response.data.url;
                           }else if(response.data.status == 0){
                               swal({
                                   title: response.data.message,
                                   html:true,
                                   icon: "error",
                                   timer: 10000
                               }).then(()=>{
                                   $('.proceed_to_pay').attr('disabled', false);
                                   $('.proceed_to_pay').html('Proceed To Pay');
                               });
                           }else{
                               swal ( "Oops" , 'Order Failed! Please try again later',  "error");
                           }
                       });
               }else{
                   swal ( "Oops" , 'Please accept terms and conditions!',  "error");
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
               calculateShipping();
           },
         imageLoadError(event){
   			event.target.src = "/images/notfound.png";
   		},
         addNewAddress(){
               let token = localStorage.getItem("token");
               let axiosConfig = {
                   headers: {
                       'Content-Type': 'application/json;charset=UTF-8',
                       "Access-Control-Allow-Origin": "*",
                       'Authorization': 'Bearer '+token
                   }
               }
               let formData = new FormData();
               formData.append('shipping_first_name', $('.shipping_first_name0').val());
               formData.append('shipping_division', $('#division0').find('option:selected').val());
               formData.append('shipping_district', $('#district0').find('option:selected').val());
               formData.append('shipping_thana', $('#upazila0').find('option:selected').val());
               formData.append('shipping_union', $('#union0').find('option:selected').val());
               formData.append('shipping_postcode', $('.popup_post_code0').val());
               formData.append('shipping_phone', $('.popup_phone0').val());
               formData.append('shipping_email', $('.shipping_email0').val());
               formData.append('shipping_address', $('.shipping_address0').val());
   
               axios.post(this.$baseUrl+'/api/v1/add-new-address', formData, axiosConfig).then(response => {
                   if(response.data.status == 1){
                       swal({
                           title: 'New address added successfull.',
                           icon: "success",
                           timer: 3000
                       });
                       this.$store.dispatch('loadedUser');
                       jQuery('a[href="#home"]').trigger('click');
                   }else{
                       this.errors = response.data.message;
                   }
               });
           },
           change_address(address_id,pickpoint){
   			let token = localStorage.getItem("token");
   			let axiosConfig = {
   				headers: {
   					'Content-Type': 'application/json;charset=UTF-8',
   					"Access-Control-Allow-Origin": "*",
   					'Authorization': 'Bearer '+token
   				}
   			}
   			let formData = new FormData();
   			formData.append('address_id', address_id);
   			formData.append('pickpoint', pickpoint);

               axios.post(this.$baseUrl+'/api/v1/update-default-address', formData, axiosConfig).then(response => {
   				if(response.data.status == 1){
                       this.$store.dispatch('loadedCart');
                       this.$store.dispatch('loadedUser');
                       jQuery('.close').trigger('click');   
                  }else{
                       swal ( "Please check" ,  response.data.message,  "error");
                   }
   			});
           },
       
   
   
           async getDistrict(){
               let id =  jQuery('#division0').find('option:selected').val();
               await axios.get(this.$baseUrl + "/api/v1/get-district/"+id).then((response) => {
                   this.upazilas = {};
                   this.unions = {};
                   this.districts = response.data;
               });
           },
           
           async getUpazila(){
               let id =  jQuery('#district0').find('option:selected').val();
               await axios.get(this.$baseUrl + "/api/v1/get-upazila/"+id).then((response) => {
                       this.unions = {};
                       this.upazilas = response.data;
                   });
            },
            async getUnion(){
               let id =  jQuery('#upazila0').find('option:selected').val();
               await axios.get(this.$baseUrl + "/api/v1/get-union/"+id).then((response) => {
                  this.unions = response.data;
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
   			formData.append('coupon', $('#couponeCode').val());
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

         save_search_content(){
            let that = this;
            var typingTimer;
            var doneTypingInterval = 5000; 
            $('#myInput').keyup(function(){
               clearTimeout(typingTimer);
               if ($('#myInput').val()) {
                  typingTimer = setTimeout(doneTyping, doneTypingInterval);
               }
            });
            function doneTyping(){
               let token = localStorage.getItem("token");
               let axiosConfig = {
                  headers: {
                     'Content-Type': 'application/json;charset=UTF-8',
                     "Access-Control-Allow-Origin": "*",
                     'Authorization': 'Bearer '+token
                  }
               }
               let session_key = localStorage.getItem("session_key");
               let formData = new FormData();
               formData.append('searchContent', $('#myInput').val());
               formData.append('session_key', session_key);
               let inpt =  $('#myInput').val();
               if(inpt.length > 2){
                  axios.post(that.$baseUrl+'/api/v1/save-what-user-search', formData, axiosConfig).then(response =>{
                     console.log(response.data);
                  });
               }
            }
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

         showCheckoutSection(){
            this.calculateFinalAmount();
            this.$store.dispatch('loadedVoucher');
            this.$store.dispatch('loadedUsableVoucher');
         },

         requestForQuatation(){
            jQuery(this).attr('disabled');
   			let token = localStorage.getItem("token");
   			let axiosConfig = {
   				headers: {
   					'Content-Type': 'application/json;charset=UTF-8',
   					"Access-Control-Allow-Origin": "*",
   					'Authorization': 'Bearer '+token
   				}
   			}
   			axios.post(this.$baseUrl+'/api/v1/request-for-quatation','',axiosConfig).then(response =>{
   				if(response.data.status == '1'){
   					this.$store.dispatch('loadedCart');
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
     },

     updated(){
         $('.reload_calculation').trigger('click');
      },
   
     computed:{
         compreVuex(){
            return this.$store.getters.getLoadedCompare;
         },
         wishlistVuex(){
            return this.$store.getters.getLoadedWishlist;
         },
         user(){
            return this.$store.getters.getLoadedUser.user;
         },
         logged_in_user(){
            return this.$store.getters.getLoadedUser.user;
         },
         // notificationsData(){
         //    return this.$store.getters.getLoadedNotifications;
         // },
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
         logged_in_user_address(){
               let x = this.$store.getters.getLoadedUser.address;
               let res = 0;
               if(x != undefined){
                  if(x.length != 0){
                        res = this.$store.getters.getLoadedUser.address;
                  }
               }
               return res;
         },
         pickpoint_address(){
               let x = this.$store.getters.getLoadedUser.pickpoints;
               let res = 0;
               if(x != undefined){
                  if(x.length != 0){
                        res = this.$store.getters.getLoadedUser.pickpoints;
                  }
               }
               return res;
         },
         selected_pickpoint(){
            let x = this.$store.getters.getLoadedUser.selected_pickpoint;
               let res = 0;
               if(x != undefined){
                  if(x.length != 0){
                        res = this.$store.getters.getLoadedUser.selected_pickpoint;
                  }
               }
               return res;
         },
     },
      watch:{
       $route(to, from){
         $('.search_suggest_wrapper').hide();
         $('.mobile_search_suggest_wrapper').hide();
         $('.mobile-my-account').hide();
         
         this.scrollToTop();
         $('#php').val();
         $('#password').val();
         if(this.$route.name == 'home'){
        
         }
      }
     },
     mounted(){
      this.load_navbar_categories();
      var upazail_id = localStorage.getItem("upazail_id");
      if(!upazail_id || upazail_id == 'null'){
         window.onload = function () {
            OpenBootstrapPopup();
         };
         function OpenBootstrapPopup() {
            $("#location_modal").modal('show');
         }
      }


      ////this.$store.dispatch('loadedNotifications');
      this.$store.dispatch('loadedWishlist');
      this.save_search_content();
      this.scrollToTop();

      // const plugin = document.createElement("script");
      // plugin.setAttribute( "src",this.$frontendUrl+"/assets/js/custom.js");
      // plugin.async = true;
      // document.body.appendChild(plugin);

      this.$i18n.locale = localStorage.getItem("lang");
      if(localStorage.getItem("lang") == 'bn'){
         $( ".lang_selector" ).prop( "checked", true );
         $('body').addClass('bangla');
      }

  
      $(document).on('click','.close_popups',function(){
         $('.cart_close,.close').trigger('click');
      });
      
      //this.load_categories();
      this.baseurl = this.$baseUrl;
      //this.load_promotional_offer_title();
      this.loading_method();
      this.load_static_pages();

     },
   }
</script>